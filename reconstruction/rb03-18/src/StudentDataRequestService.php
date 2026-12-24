<?php
declare(strict_types=1);

namespace Simkama\BP001;

use PDO;
use RuntimeException;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;

final class WorkflowConflict extends RuntimeException {}
final class WorkflowValidation extends RuntimeException {}

final class StudentDataRequestService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly AuthorizationService $authorization,
        private readonly AuditLogger $audit
    ) {}

    /** Actor ID must come from the authenticated server-side session principal. */
    public function createDraft(int $actorId, int $studentId, array $changes, string $reason, string $idempotencyKey): int
    {
        $this->requireReason($reason);
        $payload=$this->normalizeChanges($changes);
        if (!preg_match('/^[A-Za-z0-9._:-]{16,128}$/D',$idempotencyKey)) {
            throw new WorkflowValidation('A valid idempotency key is required.');
        }
        $keyHash=hash('sha256',$idempotencyKey);
        $payloadHash=hash('sha256',json_encode(['type'=>'PROFILE_CORRECTION','changes'=>$payload,'reason'=>$reason],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        return $this->transaction(function()use($actorId,$studentId,$payload,$reason,$keyHash,$payloadHash):int{
            $this->authorization->require($actorId,'bp001.request.create','STUDENT','MAHASISWA',$studentId);
            $existing=$this->pdo->prepare('SELECT id,payload_hash FROM bp001_permintaan_data WHERE requester_user_id=:actor AND idempotency_key_hash=:key FOR UPDATE');
            $existing->execute(['actor'=>$actorId,'key'=>$keyHash]);
            $row=$existing->fetch(PDO::FETCH_ASSOC);
            if($row){
                if(!hash_equals((string)$row['payload_hash'],$payloadHash)) throw new WorkflowConflict('Idempotency key was already used with a different payload.');
                return (int)$row['id'];
            }
            $stmt=$this->pdo->prepare("INSERT INTO bp001_permintaan_data
                (mahasiswa_id,requester_user_id,request_type,requested_changes,status,request_reason,idempotency_key_hash,payload_hash,row_version,current_revision_no,created_at,updated_at)
                VALUES(:student,:actor,'PROFILE_CORRECTION',:changes,'DRAFT',:reason,:key,:hash,1,1,NOW(),NOW())");
            $stmt->execute(['student'=>$studentId,'actor'=>$actorId,'changes'=>json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),'reason'=>$reason,'key'=>$keyHash,'hash'=>$payloadHash]);
            $id=(int)$this->pdo->lastInsertId();
            $v=$this->pdo->prepare('INSERT INTO bp001_permintaan_versi(request_id,version_no,requested_changes,reason,created_by_user_id,created_at) VALUES(:id,1,:changes,:reason,:actor,NOW())');
            $v->execute(['id'=>$id,'changes'=>json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),'reason'=>$reason,'actor'=>$actorId]);
            $this->audit->record($actorId,'BP001_REQUEST_DRAFT_CREATED','BP001_REQUEST',$id,['reason'=>'provided','scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>$studentId]);
            return $id;
        });
    }

    public function submit(int $actorId,int $requestId,int $expectedVersion): void
    {
        $this->transition($actorId,$requestId,$expectedVersion,'bp001.request.submit',['DRAFT'],'SUBMITTED',null,false,'',[],true);
    }

    public function beginVerification(int $actorId,int $requestId,int $expectedVersion): void
    {
        $this->transition($actorId,$requestId,$expectedVersion,'bp001.request.verify',['SUBMITTED','RESUBMITTED'],'UNDER_VERIFICATION',null,true);
    }

    public function requestRevision(int $actorId,int $requestId,int $expectedVersion,string $reason): void
    {
        $this->requireReason($reason);
        $this->transition($actorId,$requestId,$expectedVersion,'bp001.request.verify',['UNDER_VERIFICATION'],'REVISION_REQUIRED',$reason,true);
    }

    public function resubmit(int $actorId,int $requestId,int $expectedVersion,array $changes,string $reason): void
    {
        $this->requireReason($reason);
        $payload=$this->normalizeChanges($changes);
        $this->transaction(function()use($actorId,$requestId,$expectedVersion,$payload,$reason):void{
            $row=$this->lockRequest($requestId);
            $this->authorization->require($actorId,'bp001.request.resubmit','STUDENT','MAHASISWA',(int)$row['mahasiswa_id']);
            if((int)$row['requester_user_id']!==$actorId) throw new AuthorizationDenied('Only the original requester may resubmit.');
            $this->assertVersion($row,$expectedVersion,'REVISION_REQUIRED');
            $next=(int)$row['current_revision_no']+1;
            $json=json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
            $hash=hash('sha256',json_encode(['type'=>'PROFILE_CORRECTION','changes'=>$payload,'reason'=>$reason],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
            $u=$this->pdo->prepare("UPDATE bp001_permintaan_data SET requested_changes=:changes,payload_hash=:hash,current_revision_no=:revision,status='RESUBMITTED',row_version=row_version+1,updated_at=NOW()
                WHERE id=:id AND row_version=:version AND status='REVISION_REQUIRED'");
            $u->execute(['changes'=>$json,'hash'=>$hash,'revision'=>$next,'id'=>$requestId,'version'=>$expectedVersion]);
            if($u->rowCount()!==1) throw new WorkflowConflict('Concurrent update detected; reload the request.');
            $v=$this->pdo->prepare('INSERT INTO bp001_permintaan_versi(request_id,version_no,requested_changes,reason,created_by_user_id,created_at) VALUES(:id,:revision,:changes,:reason,:actor,NOW())');
            $v->execute(['id'=>$requestId,'revision'=>$next,'changes'=>$json,'reason'=>$reason,'actor'=>$actorId]);
            $this->history($requestId,'REVISION_REQUIRED','RESUBMITTED',$actorId,$reason);
            $this->audit->record($actorId,'BP001_REQUEST_RESUBMITTED','BP001_REQUEST',$requestId,['reason'=>$reason,'scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>(int)$row['mahasiswa_id']]);
        });
    }

    public function completeVerification(int $actorId,int $requestId,int $expectedVersion,string $basisRef): void
    {
        if($basisRef===''||strlen($basisRef)>150) throw new WorkflowValidation('Verification basis reference is required.');
        $this->transition($actorId,$requestId,$expectedVersion,'bp001.request.verify',['UNDER_VERIFICATION'],'UNDER_REVIEW',null,true,
            ',verification_basis_ref=:basis,verified_by_user_id=:actor,verified_at=NOW()',['basis'=>$basisRef,'actor'=>$actorId]);
    }

    /** Formal authority is deliberately not guessed; unresolved mandate moves the request to ON_HOLD. */
    public function holdForAuthority(int $actorId,int $requestId,int $expectedVersion,string $reason): void
    {
        $this->requireReason($reason);
        $this->transition($actorId,$requestId,$expectedVersion,'bp001.request.review',['UNDER_REVIEW'],'ON_HOLD',$reason,true,
            ',hold_reason=:hold',['hold'=>$reason]);
    }

    private function transition(int $actorId,int $requestId,int $expectedVersion,string $permission,array $from,string $to,?string $reason,bool $differentActor=false,string $extraSql='',array $extraParams=[],bool $requesterOnly=false):void
    {
        $this->transaction(function()use($actorId,$requestId,$expectedVersion,$permission,$from,$to,$reason,$differentActor,$extraSql,$extraParams,$requesterOnly):void{
            $row=$this->lockRequest($requestId);
            $studentId=(int)$row['mahasiswa_id'];
            $this->authorization->require($actorId,$permission,'STUDENT','MAHASISWA',$studentId);
            if($requesterOnly && (int)$row['requester_user_id']!==$actorId) throw new AuthorizationDenied('Only the original requester may submit this request.');
            if($differentActor) $this->authorization->assertDifferentActor($actorId,(int)$row['requester_user_id']);
            $this->assertVersion($row,$expectedVersion,(string)$row['status'],$from);
            $params=['to'=>$to,'id'=>$requestId,'version'=>$expectedVersion,'from'=>(string)$row['status']];
            $params+=$extraParams;
            $u=$this->pdo->prepare("UPDATE bp001_permintaan_data SET status=:to,row_version=row_version+1,updated_at=NOW(){$extraSql} WHERE id=:id AND row_version=:version AND status=:from");
            $u->execute($params);
            if($u->rowCount()!==1) throw new WorkflowConflict('Concurrent update detected; reload the request.');
            $this->history($requestId,(string)$row['status'],$to,$actorId,$reason);
            $this->audit->record($actorId,'BP001_REQUEST_'.strtoupper($to),'BP001_REQUEST',$requestId,['reason'=>$reason!==null?'provided':'','scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>$studentId]);
        });
    }

    private function lockRequest(int $id):array
    {
        $stmt=$this->pdo->prepare('SELECT * FROM bp001_permintaan_data WHERE id=:id FOR UPDATE');
        $stmt->execute(['id'=>$id]);
        $row=$stmt->fetch(PDO::FETCH_ASSOC);
        if(!$row) throw new WorkflowValidation('Request not found.');
        return $row;
    }

    private function assertVersion(array $row,int $expected,string $status,array $allowedStatuses=[]):void
    {
        if((int)$row['row_version']!==$expected) throw new WorkflowConflict('Stale request version.');
        $states=$allowedStatuses?:[$status];
        if(!in_array((string)$row['status'],$states,true)) throw new WorkflowConflict('Request state does not allow this transition.');
    }

    private function history(int $id,?string $from,string $to,int $actor,?string $reason):void
    {
        $stmt=$this->pdo->prepare('INSERT INTO workflow_riwayat_status(object_type,object_id,from_status,to_status,changed_by_user_id,changed_at,reason) VALUES(\'BP001_REQUEST\',:id,:from,:to,:actor,NOW(),:reason)');
        $stmt->execute(['id'=>$id,'from'=>$from,'to'=>$to,'actor'=>$actor,'reason'=>$reason]);
    }

    private function normalizeChanges(array $changes):array
    {
        $allowed=['nama_tampil','email','telepon','alamat_ringkas'];
        if(!$changes||array_diff(array_keys($changes),$allowed)) throw new WorkflowValidation('Only approved profile-correction fields may be requested.');
        $out=[];
        foreach($changes as $key=>$value){
            if($value!==null&&!is_string($value)) throw new WorkflowValidation('Profile values must be strings or null.');
            if($key==='nama_tampil'){
                $v=trim((string)$value);if($v===''||strlen($v)>200)throw new WorkflowValidation('Display name is required and limited to 200 bytes.');$out[$key]=$v;
            }elseif($key==='email'){
                $v=$value===null?null:trim($value);if($v!==null&&($v!==''&&!filter_var($v,FILTER_VALIDATE_EMAIL)))throw new WorkflowValidation('Email format is invalid.');if($v!==null&&strlen($v)>254)throw new WorkflowValidation('Email is too long.');$out[$key]=$v===''?null:$v;
            }elseif($key==='telepon'){
                $v=$value===null?null:trim($value);if($v!==null&&strlen($v)>40)throw new WorkflowValidation('Phone value is too long.');$out[$key]=$v===''?null:$v;
            }else{
                $v=$value===null?null:trim($value);if($v!==null&&strlen($v)>5000)throw new WorkflowValidation('Address summary is too long.');$out[$key]=$v===''?null:$v;
            }
        }
        ksort($out);
        return $out;
    }

    private function requireReason(string $reason):void
    {
        if(strlen(trim($reason))<20||strlen($reason)>1000) throw new WorkflowValidation('A reason of 20–1000 characters is required.');
    }

    private function transaction(callable $fn):mixed
    {
        $this->pdo->beginTransaction();
        try{$result=$fn();$this->pdo->commit();return $result;}
        catch(\Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }
}
