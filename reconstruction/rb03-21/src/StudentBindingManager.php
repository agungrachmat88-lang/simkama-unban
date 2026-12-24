<?php
declare(strict_types=1);

namespace Simkama\Identity;

use PDO;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationService;
use Simkama\Security\AuthorizationDenied;

final class StudentBindingManager
{
    private const SOURCE_CODES=['OFFICIAL_SIS','REGISTRAR_RECORD','AUTHORIZED_MANUAL'];

    public function __construct(
        private readonly PDO $pdo,
        private readonly AuthorizationService $authorization,
        private readonly AuditLogger $audit
    ) {}

    public function createPending(int $actorId,int $userId,int $studentId):int
    {
        if($actorId<1||$userId<1||$studentId<1)throw new StudentBindingUnavailable('Invalid binding reference.');
        return $this->transaction(function()use($actorId,$userId,$studentId):int{
            $this->authorization->require($actorId,'IAM.STUDENT_BINDING.CREATE','STUDENT','MAHASISWA',$studentId);
            $user=$this->pdo->prepare("SELECT id FROM iam_pengguna WHERE id=:id AND status_akun='ACTIVE' FOR UPDATE");
            $user->execute(['id'=>$userId]);
            if(!$user->fetchColumn())throw new StudentBindingUnavailable('Target account is not active.');
            $student=$this->pdo->prepare('SELECT id FROM mahasiswa_identitas WHERE id=:id FOR UPDATE');
            $student->execute(['id'=>$studentId]);
            if(!$student->fetchColumn())throw new StudentBindingUnavailable('Student identity does not exist.');
            $stmt=$this->pdo->prepare("INSERT INTO iam_pengguna_mahasiswa_binding
                (user_id,mahasiswa_id,binding_status,valid_from,created_by_user_id,created_at,updated_at)
                VALUES(:user,:student,'PENDING',NOW(),:actor,NOW(),NOW())");
            $stmt->execute(['user'=>$userId,'student'=>$studentId,'actor'=>$actorId]);
            $id=(int)$this->pdo->lastInsertId();
            $this->history($id,'BINDING_CREATED',null,'PENDING',$actorId,null,['user_id'=>$userId,'mahasiswa_id'=>$studentId]);
            $this->audit->record($actorId,'STUDENT_BINDING_CREATED','iam_pengguna_mahasiswa_binding',$id,['scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>$studentId]);
            return $id;
        });
    }

    public function verify(int $actorId,int $bindingId,string $sourceCode,string $sourceReference):void
    {
        if(!in_array($sourceCode,self::SOURCE_CODES,true)||trim($sourceReference)===''||strlen($sourceReference)>255)throw new StudentBindingUnavailable('Verification evidence is invalid.');
        $this->transaction(function()use($actorId,$bindingId,$sourceCode,$sourceReference):void{
            $row=$this->lock($bindingId);
            $studentId=(int)$row['mahasiswa_id'];
            $this->authorization->require($actorId,'IAM.STUDENT_BINDING.VERIFY','STUDENT','MAHASISWA',$studentId);
            if((int)$row['created_by_user_id']===$actorId)throw new AuthorizationDenied('Binding creator cannot verify the same binding.');
            if($row['binding_status']!=='PENDING')throw new StudentBindingUnavailable('Only pending bindings can be verified.');
            $target=$this->pdo->prepare("SELECT status_akun FROM iam_pengguna WHERE id=:id");$target->execute(['id'=>(int)$row['user_id']]);
            if($target->fetchColumn()!=='ACTIVE')throw new StudentBindingUnavailable('Target account is not active.');
            $student=$this->pdo->prepare('SELECT verified_at FROM mahasiswa_identitas WHERE id=:id');
            $student->execute(['id'=>$studentId]);
            $verifiedAt=$student->fetchColumn();
            if($verifiedAt===false||$verifiedAt===null)throw new StudentBindingUnavailable('Official student identity verification is absent.');
            $u=$this->pdo->prepare("UPDATE iam_pengguna_mahasiswa_binding SET binding_status='VERIFIED',source_code=:source,source_reference=:reference,verified_by_user_id=:actor,verified_at=NOW(),valid_from=NOW(),updated_at=NOW(),revoked_at=NULL,revocation_reason=NULL WHERE id=:id AND binding_status='PENDING'");
            $u->execute(['source'=>$sourceCode,'reference'=>$sourceReference,'actor'=>$actorId,'id'=>$bindingId]);
            if($u->rowCount()!==1)throw new StudentBindingUnavailable('Binding state changed concurrently.');
            $this->history($bindingId,'BINDING_VERIFIED','PENDING','VERIFIED',$actorId,$sourceReference,['source_code'=>$sourceCode]);
            $this->audit->record($actorId,'STUDENT_BINDING_VERIFIED','iam_pengguna_mahasiswa_binding',$bindingId,['scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>$studentId]);
        });
    }

    public function revoke(int $actorId,int $bindingId,string $reason):void
    {
        if(strlen(trim($reason))<20||strlen($reason)>500)throw new StudentBindingUnavailable('A revocation reason is required.');
        $this->transaction(function()use($actorId,$bindingId,$reason):void{
            $row=$this->lock($bindingId);
            $studentId=(int)$row['mahasiswa_id'];
            $this->authorization->require($actorId,'IAM.STUDENT_BINDING.REVOKE','STUDENT','MAHASISWA',$studentId);
            if($row['binding_status']==='REVOKED')throw new StudentBindingUnavailable('Binding is already revoked.');
            $u=$this->pdo->prepare("UPDATE iam_pengguna_mahasiswa_binding SET binding_status='REVOKED',revoked_at=NOW(),revocation_reason=:reason,updated_at=NOW() WHERE id=:id AND binding_status=:status");
            $u->execute(['reason'=>$reason,'id'=>$bindingId,'status'=>$row['binding_status']]);
            if($u->rowCount()!==1)throw new StudentBindingUnavailable('Binding state changed concurrently.');
            $this->history($bindingId,'BINDING_REVOKED',(string)$row['binding_status'],'REVOKED',$actorId,null,['reason_present'=>true]);
            $this->audit->record($actorId,'STUDENT_BINDING_REVOKED','iam_pengguna_mahasiswa_binding',$bindingId,['reason'=>'provided','scope_type'=>'STUDENT','scope_ref_type'=>'MAHASISWA','scope_ref_id'=>$studentId]);
        });
    }

    private function lock(int $id):array
    {
        $stmt=$this->pdo->prepare('SELECT * FROM iam_pengguna_mahasiswa_binding WHERE id=:id FOR UPDATE');
        $stmt->execute(['id'=>$id]);$row=$stmt->fetch(PDO::FETCH_ASSOC);
        if(!$row)throw new StudentBindingUnavailable('Binding not found.');
        return $row;
    }

    private function history(int $id,string $event,?string $from,string $to,int $actor,?string $reference,array $snapshot):void
    {
        $stmt=$this->pdo->prepare('INSERT INTO iam_pengguna_mahasiswa_binding_history(binding_id,event_code,previous_status,new_status,actor_user_id,source_reference,event_at,snapshot) VALUES(:id,:event,:from,:to,:actor,:reference,NOW(),:snapshot)');
        $stmt->execute(['id'=>$id,'event'=>$event,'from'=>$from,'to'=>$to,'actor'=>$actor,'reference'=>$reference,'snapshot'=>json_encode($snapshot,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES)]);
    }

    private function transaction(callable $fn):mixed
    {
        $this->pdo->beginTransaction();
        try{$result=$fn();$this->pdo->commit();return $result;}
        catch(\Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }
}
