<?php
declare(strict_types=1);

use Simkama\Security\AuditLogger;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthenticationService;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Simkama\Security\CsrfRejected;
use Simkama\Security\LoginThrottle;
use Simkama\Security\SessionManager;
use Simkama\Security\UsernameCanonicalizer;

$root=dirname(__DIR__,3);
require __DIR__.'/../src/Exceptions.php';
foreach (['UsernameCanonicalizer','AuditLogger','LoginThrottle','SessionManager','AuthenticationService','AuthorizationService','SecureCookie'] as $file) {
    require __DIR__.'/../src/'.$file.'.php';
}
$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'simkama_rb03_16_test');
$pdo=new PDO($dsn,getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false
]);
$base=file_get_contents(__DIR__.'/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql');
$fk=file_get_contents(__DIR__.'/../../rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql');
$identity=file_get_contents(__DIR__.'/../../rb03-15/migrations/RB03-15-IDENTITY-CMS-DELTA.sql');
$security=file_get_contents(__DIR__.'/../migrations/RB03-16-IAM-SECURITY-DELTA.sql');
if($base===false||$fk===false||$identity===false||$security===false)throw new RuntimeException('Migration input missing.');
$pdo->exec($base);$pdo->exec($fk);$pdo->exec($identity);$pdo->exec($security);
$assert=static function(bool $ok,string $message):void{if(!$ok)throw new RuntimeException($message);};
$rejects=static function(callable $fn,string $message):void{try{$fn();}catch(Throwable $e){return;}throw new RuntimeException($message);};
$ip='192.0.2.10';$key=str_repeat('k',48);
$audit=new AuditLogger($pdo);$throttle=new LoginThrottle($pdo,$key);$sessions=new SessionManager($pdo,$audit);
$auth=new AuthenticationService($pdo,$sessions,$throttle,$audit);$rbac=new AuthorizationService($pdo);
$assert(UsernameCanonicalizer::normalize('  TEST.Admin-16 ')==='test.admin-16','Username normalization failed.');
$rejects(fn()=>UsernameCanonicalizer::normalize('ab'),'Short username accepted.');
$password='Correct-Horse-16!';$hash=password_hash($password,PASSWORD_DEFAULT);
$ins=$pdo->prepare("INSERT INTO iam_pengguna(username,email,password_hash,status_akun) VALUES(?,?,?,'ACTIVE')");
$ins->execute(['test.admin-16',null,$hash]);$userId=(int)$pdo->lastInsertId();
$login=$auth->login(' TEST.ADMIN-16 ',$password,$ip);
$principal=$sessions->authenticate($login['session']['session_token'],$ip);
$assert($principal!==null && $principal['user_id']===$userId,'Valid session did not authenticate.');
$assert(!array_key_exists('csrf_token_hash',$principal),'CSRF hash leaked into authentication principal.');
$sessions->assertCsrf($principal,$login['session']['csrf_token']);
$rejects(fn()=>$sessions->assertCsrf($principal,str_repeat('0',64)),'Invalid CSRF token accepted.');
$assert($pdo->query("SELECT COUNT(*) FROM iam_auth_session WHERE user_id={$userId} AND session_token_hash='".hash('sha256',$login['session']['session_token'])."' AND csrf_token_hash='".hash('sha256',$login['session']['csrf_token'])."'")->fetchColumn()==1,'Raw session/CSRF tokens were not stored as hashes only.');
$sessions->revoke($principal,$ip);
$assert($sessions->authenticate($login['session']['session_token'],$ip)===null,'Revoked session remained valid.');
$rejects(fn()=>$auth->login('test.admin-16','wrong-password',$ip),'Invalid password accepted.');
$rejects(fn()=>$auth->login('unknown.user.16','wrong-password',$ip),'Unknown account was accepted.');
$pdo->prepare("INSERT INTO iam_pengguna(username,password_hash,status_akun) VALUES('inactive.user.16',?,'DISABLED')")->execute([$hash]);
$rejects(fn()=>$auth->login('inactive.user.16',$password,$ip),'Inactive account was accepted.');
$pdo->prepare("INSERT INTO iam_pengguna(username,password_hash,status_akun) VALUES('locked.user.16',?,'ACTIVE')")->execute([$hash]);
for($i=0;$i<5;$i++)$rejects(fn()=>$auth->login('locked.user.16','wrong-password','198.51.100.16'),'Wrong password was not rejected.');
$rejects(fn()=>$auth->login('locked.user.16',$password,'198.51.100.17'),'Identity rate limit was bypassed by changing IP.');
for($i=0;$i<5;$i++)$rejects(fn()=>$auth->login('unknown.ip.16','wrong-password','198.51.100.18'),'IP bucket wrong password was not rejected.');
$rejects(fn()=>$auth->login('test.admin-16',$password,'198.51.100.18'),'IP rate limit was bypassed with a different account.');
$pdo->prepare("INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES('TEST_ROLE_16','Test Role',1)")->execute();$roleId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_permission(kode_permission,nama_permission,domain) VALUES('TEST.PERMISSION.16','Test Permission','TEST')")->execute();$permissionId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)")->execute([$roleId,$permissionId]);
$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE',?)")->execute([$userId,$roleId,$userId]);
$assignmentId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'UNIT','FAKULTAS',77,DATE_SUB(NOW(),INTERVAL 1 DAY))")->execute([$assignmentId]);
$assert($rbac->allows($userId,'TEST.PERMISSION.16','UNIT','FAKULTAS',77),'Exact active permission and scope not granted.');
$assert(!$rbac->allows($userId,'TEST.PERMISSION.16','UNIT','FAKULTAS',78),'Out-of-scope access was allowed.');
$assert(!$rbac->allows($userId,'UNREGISTERED.PERMISSION','UNIT','FAKULTAS',77),'Unknown permission was allowed.');
$rejects(fn()=>$rbac->assertDifferentActor($userId,$userId),'Self-approval was allowed.');
$rbac->assertDifferentActor($userId+1,$userId);
$events=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE actor_user_id={$userId} AND event_code IN ('AUTH_SESSION_CREATED','AUTH_LOGIN_SUCCESS','AUTH_SESSION_REVOKED')")->fetchColumn();
$assert($events>=3,'Authentication audit events missing.');
$throttleRows=(int)$pdo->query("SELECT COUNT(*) FROM iam_login_throttle WHERE failure_count>=5 AND blocked_until>NOW()")->fetchColumn();
$assert($throttleRows>=1,'Throttle buckets did not enforce the block window.');
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn();
$fks=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn();
$indexes=(int)$pdo->query("SELECT COUNT(DISTINCT CONCAT(table_name,':',index_name)) FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name<>'PRIMARY'")->fetchColumn();
$result=[
 'work_id'=>'P65-RB.03-16','status'=>'PASS — IAM authentication/session/RBAC foundation disposable runtime',
 'dbms_version'=>(string)$pdo->query('SELECT VERSION()')->fetchColumn(),
 'inventory'=>['tables'=>$tables,'columns'=>$columns,'foreign_keys'=>$fks,'secondary_indexes'=>$indexes],
 'assertions'=>[
 'canonical_username'=>true,'invalid_username_rejected'=>true,'valid_password_login'=>true,
 'session_token_hash_only'=>true,'csrf_token_hash_only'=>true,'valid_session_authentication'=>true,
 'invalid_csrf_rejected'=>true,'session_revocation'=>true,'invalid_password_rejected'=>true,'unknown_account_rejected'=>true,'inactive_account_rejected'=>true,
 'identity_rate_limit'=>true,'ip_rate_limit'=>true,'active_role_permission_scope_granted'=>true,
 'out_of_scope_denied'=>true,'unknown_permission_denied'=>true,'self_approval_denied'=>true,
 'authentication_audit_events'=>true,'throttle_block_window'=>true
 ],
 'limitations'=>[
 'Disposable CI only; no production or InfinityFree runtime.',
 'No institutional role, permission, scope, delegation or account is seeded in the release; tests use isolated synthetic fixtures only.',
 'Delegation is not honored by this foundation; until separately verified and implemented, delegated authority is denied.',
 'No password reset, MFA, email login, account recovery, or external identity provider.',
 'No complete controller/UI integration or workflow BP-001 execution.'
 ]
];
@mkdir(__DIR__.'/../../../dist',0777,true);
file_put_contents(__DIR__.'/../../../dist/RB03-16-'.(getenv('DB_ENGINE')?:'engine').'-verification.json',json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),PHP_EOL;
