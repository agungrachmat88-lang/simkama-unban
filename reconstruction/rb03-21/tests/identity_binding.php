<?php
declare(strict_types=1);

use Simkama\Identity\StudentBindingManager;
use Simkama\Identity\StudentBindingResolver;
use Simkama\Identity\StudentBindingUnavailable;
use Simkama\Identity\StudentSelfServiceRequestFacade;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Simkama\BP001\StudentDataRequestService;
use Simkama\BP001\WorkflowConflict;

$root=dirname(__DIR__,3);
require $root.'/reconstruction/rb03-16/src/Exceptions.php';
require $root.'/reconstruction/rb03-16/src/AuthorizationService.php';
require $root.'/reconstruction/rb03-16/src/AuditLogger.php';
require $root.'/reconstruction/rb03-18/src/StudentDataRequestService.php';
require __DIR__.'/../src/StudentBindingResolver.php';
require __DIR__.'/../src/StudentBindingManager.php';
require __DIR__.'/../src/StudentSelfServiceRequestFacade.php';

$pdo=new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'simkama_rb03_21_test'),getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false
]);
$assertions=[];$assert=static function(bool $ok,string $name)use(&$assertions):void{$assertions[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-21 assertion failed: '.$name);};
$throws=static function(callable $fn,string $class,string $name)use($assert):void{try{$fn();}catch(Throwable $e){$assert($e instanceof $class,$name);return;}$assert(false,$name);};
$base=file_get_contents($root.'/reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql');
$bpDelta=file_get_contents($root.'/reconstruction/rb03-18/migrations/RB03-18-BP001-REQUEST-DELTA.sql');
$bindingDelta=file_get_contents(__DIR__.'/../migrations/RB03-21-USER-STUDENT-BINDING-DELTA.sql');
if($base===false||$bpDelta===false||$bindingDelta===false)throw new RuntimeException('Required migration input missing.');
$pdo->exec($base);$pdo->exec($bpDelta);$pdo->exec($bindingDelta);
$engine=(string)$pdo->query('SELECT VERSION()')->fetchColumn();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn();
$fks=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn();
$indexes=(int)$pdo->query("SELECT COUNT(*) FROM (SELECT DISTINCT table_name,index_name FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name<>'PRIMARY') x")->fetchColumn();
echo "RB03-21 schema metrics: tables=$tables columns=$columns fks=$fks indexes=$indexes".PHP_EOL;
$assert($tables===69,'69 tables after identity binding delta');
$assert($columns===540,'540 columns after identity binding delta');
$assert($fks===84,'84 foreign keys after identity binding delta');
$assert($indexes===182,'182 physical secondary indexes after identity binding delta');
$assert((int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('iam_pengguna_mahasiswa_binding','iam_pengguna_mahasiswa_binding_history')")->fetchColumn()===2,'Binding and append-only history tables exist');
$assert((int)$pdo->query("SELECT COUNT(*) FROM information_schema.referential_constraints WHERE constraint_schema=DATABASE() AND constraint_name IN ('FK_IAM_STUDENT_BINDING_USER','FK_IAM_STUDENT_BINDING_STUDENT','FK_IAM_STUDENT_BINDING_VERIFIER','FK_IAM_STUDENT_BINDING_CREATOR','FK_IAM_BINDING_HISTORY_BINDING','FK_IAM_BINDING_HISTORY_ACTOR')")->fetchColumn()===6,'All six identity-binding foreign keys exist');

$users=[];
for($i=1;$i<=5;$i++){
 $pdo->prepare("INSERT INTO iam_pengguna(username,email,password_hash,status_akun,mahasiswa_id) VALUES(?,NULL,?,'ACTIVE',NULL)")->execute(['rb0321.user'.$i,password_hash('Synthetic-RB0321!',PASSWORD_DEFAULT)]);
 $users[$i]=(int)$pdo->lastInsertId();
}
$pdo->prepare("INSERT INTO mahasiswa_identitas(identifier_resmi,sumber_identitas,verified_at) VALUES('SYNTH-21-01','CI_FIXTURE',NOW())")->execute();$student1=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa_identitas(identifier_resmi,sumber_identitas,verified_at) VALUES('SYNTH-21-02','CI_FIXTURE',NULL)")->execute();$student2=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa_identitas(identifier_resmi,sumber_identitas,verified_at) VALUES('SYNTH-21-03','CI_FIXTURE',NOW())")->execute();$student3=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa_profil(mahasiswa_id,nama_tampil,email) VALUES(?,?,?)")->execute([$student1,'Synthetic Student 21','student21@example.test']);

$codes=['IAM.STUDENT_BINDING.CREATE','IAM.STUDENT_BINDING.VERIFY','IAM.STUDENT_BINDING.REVOKE','BP001.REQUEST.CREATE_SELF','BP001.REQUEST.CREATE'];
$permissionIds=[];
foreach($codes as $code){$pdo->prepare("INSERT INTO iam_permission(kode_permission,nama_permission,domain) VALUES(?,?,'RB03-21')")->execute([$code,$code]);$permissionIds[$code]=(int)$pdo->lastInsertId();}
$grant=static function(int $userId,array $codes,int $scopeStudent)use($pdo,$users,$permissionIds):void{
 $roleCode='TEST_RB0321_'.$userId;
 $pdo->prepare("INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES(?,?,1)")->execute([$roleCode,$roleCode]);$roleId=(int)$pdo->lastInsertId();
 foreach($codes as $code)$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)')->execute([$roleId,$permissionIds[$code]]);
 $pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE',?)")->execute([$userId,$roleId,$users[1]]);$assignment=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'STUDENT','MAHASISWA',?,DATE_SUB(NOW(),INTERVAL 1 DAY))")->execute([$assignment,$scopeStudent]);
};
$grant($users[1],['IAM.STUDENT_BINDING.CREATE','IAM.STUDENT_BINDING.REVOKE'],$student1);
$actorAssignment=(int)$pdo->query('SELECT id FROM iam_penugasan_peran WHERE user_id='.$users[1].' ORDER BY id DESC LIMIT 1')->fetchColumn();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'STUDENT','MAHASISWA',?,DATE_SUB(NOW(),INTERVAL 1 DAY))")->execute([$actorAssignment,$student2]);
$grant($users[2],['IAM.STUDENT_BINDING.VERIFY','IAM.STUDENT_BINDING.REVOKE'],$student1);
$verifierAssignment=(int)$pdo->query('SELECT id FROM iam_penugasan_peran WHERE user_id='.$users[2].' ORDER BY id DESC LIMIT 1')->fetchColumn();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'STUDENT','MAHASISWA',?,DATE_SUB(NOW(),INTERVAL 1 DAY))")->execute([$verifierAssignment,$student2]);
$grant($users[3],['BP001.REQUEST.CREATE_SELF','BP001.REQUEST.CREATE'],$student1);
$grant($users[4],['BP001.REQUEST.CREATE'],$student1);
$grant($users[5],['BP001.REQUEST.CREATE_SELF','BP001.REQUEST.CREATE'],$student1);
$authz=new AuthorizationService($pdo);$audit=new AuditLogger($pdo);
$manager=new StudentBindingManager($pdo,$authz,$audit);
$resolver=new StudentBindingResolver($pdo,$authz);
$requests=new StudentDataRequestService($pdo,$authz,$audit);
$facade=new StudentSelfServiceRequestFacade($resolver,$requests);

$pdo->prepare('UPDATE iam_pengguna SET mahasiswa_id=? WHERE id=?')->execute([$student1,$users[5]]);
$throws(fn()=>$resolver->resolveVerifiedStudentId($users[5]),StudentBindingUnavailable::class,'Legacy iam_pengguna.mahasiswa_id alone never authorizes self-service');
$unverifiedBinding=$manager->createPending($users[1],$users[5],$student2);
$throws(fn()=>$manager->verify($users[2],$unverifiedBinding,'OFFICIAL_SIS','SYNTH-UNVERIFIED-21'),StudentBindingUnavailable::class,'Unverified student identity cannot be bound even with verifier scope');
$binding=$manager->createPending($users[1],$users[3],$student1);
$throws(fn()=>$resolver->resolveVerifiedStudentId($users[3]),StudentBindingUnavailable::class,'PENDING binding does not resolve');
$throws(fn()=>$manager->verify($users[1],$binding,'OFFICIAL_SIS','SYNTH-REF-21'),AuthorizationDenied::class,'Binding creator cannot verify own binding');
$throws(fn()=>$manager->verify($users[2],$binding,'UNTRUSTED_SOURCE','SYNTH-REF-21'),StudentBindingUnavailable::class,'Unapproved verification source rejected');
$pdo->exec("CREATE TRIGGER rb03_21_fail_audit BEFORE INSERT ON security_audit_log FOR EACH ROW BEGIN IF NEW.event_code='STUDENT_BINDING_VERIFIED' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='forced binding audit failure'; END IF; END");
$auditFailed=false;try{$manager->verify($users[2],$binding,'OFFICIAL_SIS','SYNTH-REF-21');}catch(Throwable $e){$auditFailed=true;}
$pdo->exec('DROP TRIGGER rb03_21_fail_audit');
$state=$pdo->prepare('SELECT binding_status FROM iam_pengguna_mahasiswa_binding WHERE id=?');$state->execute([$binding]);$stateValue=$state->fetchColumn();
$historyBeforeVerify=(int)$pdo->query('SELECT COUNT(*) FROM iam_pengguna_mahasiswa_binding_history WHERE binding_id='.$binding)->fetchColumn();
$assert($auditFailed&&$stateValue==='PENDING'&&$historyBeforeVerify===1,'Audit failure rolls back binding verification and history atomically');
$manager->verify($users[2],$binding,'OFFICIAL_SIS','SYNTH-REF-21');
$assert($resolver->resolveVerifiedStudentId($users[3])===$student1,'VERIFIED active binding resolves exact student identity');
$assert($resolver->resolveForSelfService($users[3])===$student1,'Self-service requires distinct permission and exact bound student scope');
$throws(fn()=>$resolver->resolveForSelfService($users[4]),StudentBindingUnavailable::class,'Staff permission alone does not satisfy self-service binding');
$throws(fn()=>$resolver->resolveForSelfService($users[5]),StudentBindingUnavailable::class,'Legacy student ID does not replace verified binding');
$throws(fn()=>$manager->createPending($users[1],$users[5],$student3),AuthorizationDenied::class,'Exact-scope guard denies binding to a student outside creator scope');
$throws(fn()=>$manager->createPending($users[1],$users[3],$student2),PDOException::class,'One IAM user cannot be bound to a second student');
$throws(fn()=>$manager->createPending($users[1],$users[4],$student1),PDOException::class,'One student cannot be bound to a second IAM user');
$pdo->prepare('UPDATE iam_pengguna_mahasiswa_binding SET valid_until=DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE id=?')->execute([$binding]);
$throws(fn()=>$resolver->resolveVerifiedStudentId($users[3]),StudentBindingUnavailable::class,'Expired binding fails closed');
$pdo->prepare('UPDATE iam_pengguna_mahasiswa_binding SET valid_until=NULL WHERE id=?')->execute([$binding]);
$manager->revoke($users[2],$binding,'Binding dicabut karena proses verifikasi ulang diperlukan.');
$throws(fn()=>$resolver->resolveVerifiedStudentId($users[3]),StudentBindingUnavailable::class,'REVOKED binding fails closed');
$history=(int)$pdo->query('SELECT COUNT(*) FROM iam_pengguna_mahasiswa_binding_history WHERE binding_id='.$binding)->fetchColumn();
$assert($history===3,'Create, verify and revoke lifecycle events are preserved');
$auditCount=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE object_type='iam_pengguna_mahasiswa_binding' AND object_id=".$binding)->fetchColumn();
$assert($auditCount===3,'Binding lifecycle events are audited');
$throws(fn()=>$facade->createDraft($users[3],['nama_tampil'=>'Synthetic Changed'],'Alasan koreksi data profil mahasiswa sintetis.','rb0321-self-service-0001'),StudentBindingUnavailable::class,'Self-service facade denies after binding revoked');
$failed=array_filter($assertions,static fn($x)=>$x['result']!=='PASS');
$out=['work_id'=>'P65-RB.03-21','engine_version'=>$engine,'metrics'=>['tables'=>$tables,'columns'=>$columns,'foreign_keys'=>$fks,'secondary_indexes'=>$indexes],'assertions'=>$assertions,'passed'=>count($assertions)-count($failed),'failed'=>count($failed),'synthetic_only'=>true,'production_approved'=>false];
@mkdir(__DIR__.'/../../../dist',0775,true);
file_put_contents(__DIR__.'/../../../dist/RB03-21-'.(getenv('DB_ENGINE')?:'unknown').'-verification.json',json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
