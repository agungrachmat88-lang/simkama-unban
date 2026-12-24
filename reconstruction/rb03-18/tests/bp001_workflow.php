<?php
declare(strict_types=1);

use Simkama\BP001\StudentDataRequestService;
use Simkama\BP001\WorkflowConflict;
use Simkama\BP001\WorkflowValidation;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;

$root=dirname(__DIR__,3);
require $root.'/reconstruction/rb03-16/src/Exceptions.php';
require $root.'/reconstruction/rb03-16/src/AuthorizationService.php';
require $root.'/reconstruction/rb03-16/src/AuditLogger.php';
require __DIR__.'/../src/StudentDataRequestService.php';
$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'simkama_rb03_18_test');
$pdo=new PDO($dsn,getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false
]);
$assertions=[];
$assert=static function(bool $ok,string $name)use(&$assertions):void{$assertions[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-18 assertion failed: '.$name);};
$throws=static function(callable $fn,string $class,string $name)use($assert):void{try{$fn();}catch(Throwable $e){$assert($e instanceof $class,$name);return;}$assert(false,$name);};
$base=file_get_contents($root.'/reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql');
$delta=file_get_contents(__DIR__.'/../migrations/RB03-18-BP001-REQUEST-DELTA.sql');
if($base===false||$delta===false)throw new RuntimeException('RB03-18 migration input missing.');
$pdo->exec($base);$pdo->exec($delta);
$engine=(string)$pdo->query('SELECT VERSION()')->fetchColumn();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn();
$fks=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn();
$indexes=(int)$pdo->query("SELECT COUNT(*) FROM (SELECT DISTINCT table_name,index_name FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name<>'PRIMARY') x")->fetchColumn();
echo 'RB03-18 schema metrics: tables='.$tables.' columns='.$columns.' fks='.$fks.' indexes='.$indexes.PHP_EOL;
$assert($tables===67,'67 tables after BP001 request/version delta');
$assert($columns===516,'516 columns after BP001 request/version delta');
$assert($fks===78,'78 foreign keys after BP001 request/version delta');
$assert($indexes===175,'175 secondary indexes including two FK-support indexes created by the engines');
$assert((int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('bp001_permintaan_data','bp001_permintaan_versi')")->fetchColumn()===2,'BP001 request and immutable version tables exist');
$assert((int)$pdo->query("SELECT COUNT(*) FROM information_schema.referential_constraints WHERE constraint_schema=DATABASE() AND constraint_name IN ('FK_BP001_REQUEST_STUDENT','FK_BP001_REQUEST_REQUESTER','FK_BP001_REQUEST_VERIFIER','FK_BP001_VERSION_REQUEST','FK_BP001_VERSION_ACTOR')")->fetchColumn()===5,'All five BP001 foreign keys exist');

$users=[];
for($i=1;$i<=4;$i++){
 $pdo->prepare("INSERT INTO iam_pengguna(username,email,password_hash,status_akun) VALUES(?,NULL,?,'ACTIVE')")->execute(['rb0318.user'.$i,password_hash('Synthetic-Only-18!',PASSWORD_DEFAULT)]);
 $users[$i]=(int)$pdo->lastInsertId();
}
$pdo->prepare("INSERT INTO mahasiswa_identitas(identifier_resmi,sumber_identitas,verified_at) VALUES('SYNTHETIC-18','CI_FIXTURE',NOW())")->execute();
$studentId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa_profil(mahasiswa_id,nama_tampil,email) VALUES(?,?,?)")->execute([$studentId,'Synthetic Original','original@example.test']);
$permissions=['BP001.REQUEST.CREATE','BP001.REQUEST.SUBMIT','BP001.REQUEST.RESUBMIT','BP001.REQUEST.VERIFY','BP001.REQUEST.REVIEW'];
$permissionIds=[];
foreach($permissions as $code){$pdo->prepare("INSERT INTO iam_permission(kode_permission,nama_permission,domain) VALUES(?,?,'BP001')")->execute([$code,$code]);$permissionIds[$code]=(int)$pdo->lastInsertId();}
$grant=static function(int $userId,array $codes,int $scopeId)use($pdo,$users,$permissionIds):void{
 $roleCode='TEST_RB0318_'.$userId;
 $pdo->prepare("INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES(?,?,1)")->execute([$roleCode,$roleCode]);
 $roleId=(int)$pdo->lastInsertId();
 foreach($codes as $code)$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)')->execute([$roleId,$permissionIds[$code]]);
 $pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE',?)")->execute([$userId,$roleId,$users[1]]);
 $assignmentId=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'STUDENT','MAHASISWA',?,DATE_SUB(NOW(),INTERVAL 1 DAY))")->execute([$assignmentId,$scopeId]);
};
$grant($users[1],['BP001.REQUEST.CREATE','BP001.REQUEST.SUBMIT','BP001.REQUEST.RESUBMIT','BP001.REQUEST.VERIFY'],$studentId);
$grant($users[2],['BP001.REQUEST.VERIFY'],$studentId);
$grant($users[3],['BP001.REQUEST.REVIEW'],$studentId);
$grant($users[4],['BP001.REQUEST.CREATE'],$studentId+999);
$authz=new AuthorizationService($pdo);$audit=new AuditLogger($pdo);
$service=new StudentDataRequestService($pdo,$authz,$audit);
$reason='Pemohon meminta koreksi profil dengan alasan administrasi yang dapat ditelusuri.';
$changes=['nama_tampil'=>'Synthetic Updated','email'=>'updated@example.test'];
$throws(fn()=>$service->createDraft($users[1],$studentId,['status_akademik'=>'ACTIVE'],$reason,'rb03-18-idempotency-0001'),WorkflowValidation::class,'Academic status field is excluded from profile correction.');
$throws(fn()=>$service->createDraft($users[4],$studentId,$changes,$reason,'rb03-18-idempotency-0002'),AuthorizationDenied::class,'Out-of-scope actor cannot create request.');
$requestId=$service->createDraft($users[1],$studentId,$changes,$reason,'rb03-18-idempotency-0003');
$replayId=$service->createDraft($users[1],$studentId,$changes,$reason,'rb03-18-idempotency-0003');
$assert($requestId===$replayId,'Same idempotency key and payload returns original request.');
$throws(fn()=>$service->createDraft($users[1],$studentId,['nama_tampil'=>'Different Name'],$reason,'rb03-18-idempotency-0003'),WorkflowConflict::class,'Same idempotency key with changed payload conflicts.');
$service->submit($users[1],$requestId,1);
$throws(fn()=>$service->submit($users[1],$requestId,1),WorkflowConflict::class,'Stale version submission is rejected.');
$throws(fn()=>$service->beginVerification($users[1],$requestId,2),AuthorizationDenied::class,'Requester cannot verify own request.');
$service->beginVerification($users[2],$requestId,2);
$service->requestRevision($users[2],$requestId,3,'Mohon lampirkan bukti pendukung yang belum tersedia pada pengajuan.');
$service->resubmit($users[1],$requestId,4,['nama_tampil'=>'Synthetic Corrected','email'=>'corrected@example.test'],'Pemohon memperbaiki data sesuai permintaan verifikator.');
$versions=(int)$pdo->query("SELECT COUNT(*) FROM bp001_permintaan_versi WHERE request_id=".$requestId)->fetchColumn();
$assert($versions===2,'Resubmission preserves both immutable request versions.');
$service->beginVerification($users[2],$requestId,5);
$service->completeVerification($users[2],$requestId,6,'CI_FIXTURE:VERIFICATION_BASIS_18');
$service->holdForAuthority($users[3],$requestId,7,'Kewenangan formal perubahan data belum diverifikasi oleh universitas.');
$state=$pdo->prepare('SELECT status,row_version,current_revision_no FROM bp001_permintaan_data WHERE id=?');$state->execute([$requestId]);$row=$state->fetch();
$assert($row['status']==='ON_HOLD'&&(int)$row['row_version']===8&&(int)$row['current_revision_no']===2,'Unverified formal authority safely results in ON_HOLD.');
$profile=$pdo->prepare('SELECT nama_tampil,email FROM mahasiswa_profil WHERE mahasiswa_id=?');$profile->execute([$studentId]);$profileRow=$profile->fetch();
$assert($profileRow['nama_tampil']==='Synthetic Original'&&$profileRow['email']==='original@example.test','No official/master profile data is mutated by request workflow.');
$history=(int)$pdo->query("SELECT COUNT(*) FROM workflow_riwayat_status WHERE object_type='BP001_REQUEST' AND object_id=".$requestId)->fetchColumn();
$assert($history===7,'All seven state transitions are durably recorded.');
$auditCount=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE object_type='BP001_REQUEST' AND object_id=".$requestId)->fetchColumn();
$assert($auditCount===8,'Draft creation and all seven transitions are audited.');

$rollbackId=$service->createDraft($users[1],$studentId,['telepon'=>'081200000018'],$reason,'rb03-18-idempotency-rollback');
$pdo->exec("CREATE TRIGGER rb03_18_fail_audit BEFORE INSERT ON security_audit_log FOR EACH ROW BEGIN IF NEW.event_code='BP001_REQUEST_SUBMITTED' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='forced audit failure'; END IF; END");
$failed=false;try{$service->submit($users[1],$rollbackId,1);}catch(Throwable $e){$failed=true;}
$pdo->exec('DROP TRIGGER rb03_18_fail_audit');
$check=$pdo->prepare('SELECT status,row_version FROM bp001_permintaan_data WHERE id=?');$check->execute([$rollbackId]);$rollbackRow=$check->fetch();
$rollbackHistory=(int)$pdo->query("SELECT COUNT(*) FROM workflow_riwayat_status WHERE object_type='BP001_REQUEST' AND object_id=".$rollbackId)->fetchColumn();
$assert($failed&&$rollbackRow['status']==='DRAFT'&&(int)$rollbackRow['row_version']===1&&$rollbackHistory===0,'Audit failure rolls back request state and workflow history atomically.');
$service->submit($users[1],$rollbackId,1);
$assert(true,'Request can submit after the audit-failure trigger is removed.');

$failedAssertions=array_filter($assertions,static fn($a)=>$a['result']!=='PASS');
$out=[
 'work_id'=>'P65-RB.03-18','engine_version'=>$engine,'provenance'=>'NEWLY_RECONSTRUCTED',
 'production_approved'=>false,'metrics'=>['tables'=>$tables,'columns'=>$columns,'foreign_keys'=>$fks,'secondary_indexes'=>$indexes],
 'assertions'=>$assertions,'passed'=>count($assertions)-count($failedAssertions),'failed'=>count($failedAssertions),
 'workflow_final_state'=>$row['status'],'request_versions'=>$versions,'history_events'=>$history,'audit_events'=>$auditCount
];
@mkdir(__DIR__.'/../../../dist',0775,true);
file_put_contents(__DIR__.'/../../../dist/RB03-18-'.(getenv('DB_ENGINE')?:'unknown').'-verification.json',json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failedAssertions)exit(1);
