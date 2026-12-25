<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageService;
use Simkama\Cms\CmsPageValidation;
use Simkama\Http\AuthHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Simkama\Security\SessionManager;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
$ddl=[
"CREATE TABLE iam_pengguna(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,username VARCHAR(100) NOT NULL,email VARCHAR(254),password_hash VARCHAR(255) NOT NULL,status_akun VARCHAR(40) NOT NULL,last_login_at DATETIME NULL,mahasiswa_id BIGINT UNSIGNED NULL) ENGINE=InnoDB",
"CREATE TABLE iam_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),deskripsi TEXT,status_aktif TINYINT) ENGINE=InnoDB",
"CREATE TABLE iam_permission(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_permission VARCHAR(100) NOT NULL,nama_permission VARCHAR(150),domain VARCHAR(60),deskripsi TEXT) ENGINE=InnoDB",
"CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED,permission_id BIGINT UNSIGNED,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB",
"CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED,role_id BIGINT UNSIGNED,periode_mulai DATETIME,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30),assigned_by_user_id BIGINT UNSIGNED) ENGINE=InnoDB",
"CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED,scope_type VARCHAR(40),scope_ref_type VARCHAR(60),scope_ref_id BIGINT UNSIGNED,valid_from DATETIME,valid_until DATETIME NULL) ENGINE=InnoDB",
"CREATE TABLE iam_auth_session(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,session_token_hash CHAR(64) NOT NULL,csrf_token_hash CHAR(64) NOT NULL,created_at DATETIME NOT NULL,last_seen_at DATETIME NOT NULL,expires_at DATETIME NOT NULL,revoked_at DATETIME NULL,revoke_reason VARCHAR(60) NULL,KEY ix_session_token(session_token_hash),KEY ix_session_user(user_id)) ENGINE=InnoDB",
"CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL) ENGINE=InnoDB",
"CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,seo_title VARCHAR(200) NULL,seo_description VARCHAR(320) NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB",
"CREATE TABLE cms_content_revision(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,page_id BIGINT UNSIGNED NOT NULL,version_no INT UNSIGNED NOT NULL,slug_snapshot VARCHAR(220) NOT NULL,title_snapshot VARCHAR(200) NOT NULL,seo_title_snapshot VARCHAR(200) NULL,seo_description_snapshot VARCHAR(320) NULL,category_snapshot VARCHAR(80) NULL,body_snapshot LONGTEXT NOT NULL,status_snapshot VARCHAR(30) NOT NULL,changed_by_user_id BIGINT UNSIGNED NOT NULL,change_note VARCHAR(500),created_at DATETIME NOT NULL,UNIQUE KEY uq_page_version(page_id,version_no)) ENGINE=InnoDB"
];
foreach($ddl as $sql)$pdo->exec($sql);
$migration=file_get_contents(__DIR__.'/../migrations/CMS-005-CSRF-GRACE-DELTA.sql');
if($migration===false)throw new RuntimeException('CMS-005 CSRF migration missing.');
$pdo->exec($migration);
$assertions=0;
$assert=static function(bool $ok,string $message)use(&$assertions):void{if(!$ok)throw new RuntimeException($message);$assertions++;};
$rejects=static function(callable $fn,string $message)use(&$assertions):void{try{$fn();}catch(Throwable $e){$assertions++;return;}throw new RuntimeException($message);};

$pdo->exec("INSERT INTO iam_pengguna(username,password_hash,status_akun) VALUES('cms.author','x','ACTIVE'),('cms.reviewer','x','ACTIVE'),('cms.unscoped','x','ACTIVE')");
$users=$pdo->query('SELECT id FROM iam_pengguna ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
[$author,$reviewer,$unscoped]=array_map('intval',$users);
$pdo->exec("INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES('CMS_EDITOR_TEST','CMS editor test',1),('CMS_REVIEWER_TEST','CMS reviewer test',1),('CMS_UNSCOPED_TEST','CMS unscoped test',1)");
$roles=$pdo->query('SELECT id FROM iam_peran ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
[$editorRole,$reviewerRole,$unscopedRole]=array_map('intval',$roles);
$codes=['CMS_DASHBOARD_VIEW','CMS_PAGE_READ','CMS_PAGE_CREATE','CMS_PAGE_EDIT','CMS_PAGE_PREVIEW','CMS_PAGE_PUBLISH'];
foreach($codes as $code){$q=$pdo->prepare('INSERT INTO iam_permission(kode_permission,nama_permission,domain) VALUES(?,?,?)');$q->execute([$code,$code,'CMS']);}
$permissionRows=$pdo->query('SELECT kode_permission,id FROM iam_permission')->fetchAll(PDO::FETCH_KEY_PAIR);
$assign=static function(int $userId,int $roleId,bool $withScope)use($pdo):void{
 $q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE',?)");
 $q->execute([$userId,$roleId,$userId]);$id=(int)$pdo->lastInsertId();
 if($withScope){$s=$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,DATE_SUB(NOW(),INTERVAL 1 DAY))");$s->execute([$id]);}
};
$assign($author,$editorRole,true);$assign($reviewer,$reviewerRole,true);$assign($unscoped,$unscopedRole,false);
$grant=static function(int $roleId,array $permissionCodes)use($pdo,$permissionRows):void{
 $q=$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)');
 foreach($permissionCodes as $code)$q->execute([$roleId,(int)$permissionRows[$code]]);
};
$grant($editorRole,['CMS_DASHBOARD_VIEW','CMS_PAGE_READ','CMS_PAGE_CREATE','CMS_PAGE_EDIT','CMS_PAGE_PREVIEW']);
$grant($reviewerRole,['CMS_DASHBOARD_VIEW','CMS_PAGE_READ','CMS_PAGE_PREVIEW','CMS_PAGE_PUBLISH']);
$grant($unscopedRole,['CMS_PAGE_READ']);

$audit=new AuditLogger($pdo);$sessions=new SessionManager($pdo,$audit);
$created=$sessions->create($author,'127.0.0.1');
$principal=$sessions->authenticate($created['session_token'],'127.0.0.1');
$assert(is_array($principal)&&$principal['user_id']===$author,'Created session did not authenticate.');
$sessions->assertCsrf($principal,$created['csrf_token']);
$rotated=$sessions->rotateCsrf($principal,'127.0.0.1');
$sessions->assertCsrf($principal,$rotated);
$sessions->assertCsrf($principal,$created['csrf_token']);
$rotatedAgain=$sessions->rotateCsrf($principal,'127.0.0.1');
$sessions->assertCsrf($principal,$rotatedAgain);
$sessions->assertCsrf($principal,$rotated);
$assert((int)$pdo->query('SELECT COUNT(*) FROM iam_auth_session_csrf_grace')->fetchColumn()===2,'Previous CSRF hashes were not retained in grace window.');
$storedHash=$pdo->query('SELECT csrf_token_hash FROM iam_auth_session WHERE id='.(int)$principal['session_id'])->fetchColumn();
$assert(is_string($storedHash)&&hash_equals($storedHash,hash('sha256',$rotatedAgain)),'Raw CSRF token was persisted instead of a one-way hash.');

$controller=AuthHttpController::fromPdo($pdo,'https://simkama.test',str_repeat('k',48));
$sessionResponse=$controller->handle(new HttpRequest('POST','/api/v1/auth/session',['origin'=>'https://simkama.test'],['__Host-simkama_session'=>$created['session_token']],''));
$sessionData=json_decode($sessionResponse->body,true);
$assert($sessionResponse->status===200&&$sessionData['authenticated']===true,'Cookie-only session bootstrap failed.');
$assert($sessionData['permissions']['CMS_PAGE_CREATE']===true&&$sessionData['permissions']['CMS_PAGE_PUBLISH']===false,'Session permissions do not reflect exact assigned role.');
$assert(!array_key_exists('session_token',$sessionData)&&!str_contains($sessionResponse->body,$created['session_token']),'Session bootstrap leaked bearer token.');
$sessions->assertCsrf($principal,$sessionData['csrf_token']);
$pdo->exec('UPDATE iam_auth_session_csrf_grace SET valid_until=DATE_SUB(NOW(),INTERVAL 1 SECOND)');
$rejects(fn()=>$sessions->assertCsrf($principal,$created['csrf_token']),'Expired CSRF grace token was accepted.');
$expired=$sessions->create($reviewer,'127.0.0.1');
$expire=$pdo->prepare('UPDATE iam_auth_session SET expires_at=DATE_SUB(NOW(),INTERVAL 1 SECOND) WHERE session_token_hash=:hash');
$expire->execute(['hash'=>hash('sha256',$expired['session_token'])]);
$assert($sessions->authenticate($expired['session_token'],'127.0.0.1')===null,'Expired session remained valid.');
$assert((int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='AUTH_CSRF_ROTATED'")->fetchColumn()===3,'CSRF rotation audit events missing.');
$unscopedDenied=false;
try{(new AuthorizationService($pdo))->require($unscoped,'CMS_PAGE_READ','SYSTEM','SYSTEM',1);}catch(AuthorizationDenied $e){$unscopedDenied=true;}
$assert($unscopedDenied,'Permission without active data scope was accepted.');

$service=CmsPageService::fromPdo($pdo);
$make=static function(string $slug,string $title,?string $until=null)use($service,$author):int{
 return $service->createDraft($author,['slug'=>$slug,'title'=>$title,'summary'=>'Ringkasan '.$title,'body'=>'Isi teks '.$title,'page_type'=>'GENERAL','valid_until'=>$until]);
};
$draftA=$make('alpha-page','Alpha Page');
$draftB=$make('beta-page','Beta Page');
$publishedId=$make('published-page','Published Page',date('Y-m-d H:i:s',time()+3*86400));
$service->publish($reviewer,$publishedId);
$pdo->exec("INSERT INTO cms_page(slug,title,body,page_type,status,author_user_id,published_at,valid_until,created_at,updated_at) VALUES('expired-published','Expired Published','Expired','GENERAL','PUBLISHED',{$author},NOW(),DATE_SUB(NOW(),INTERVAL 1 DAY),NOW(),NOW())");
$pdo->exec("INSERT INTO cms_page(slug,title,body,page_type,status,author_user_id,created_at,updated_at) VALUES('archived-page','Archived Page','Archive','GENERAL','ARCHIVED',{$author},NOW(),NOW())");
$list=$service->listForAdmin($author,['page'=>'1','page_size'=>'1']);
$assert($list['total']===4&&count($list['items'])===1&&$list['page_count']===4,'Page list pagination/count failed.');
$drafts=$service->listForAdmin($author,['status'=>'DRAFT','page_size'=>'50']);
$assert($drafts['total']===2,'Draft status filter failed.');
$publishedRows=$service->listForAdmin($author,['status'=>'PUBLISHED']);
$assert($publishedRows['total']===2,'Published status filter did not preserve published-but-expired admin records.');
$search=$service->listForAdmin($author,['search'=>'Alpha']);
$assert($search['total']===1&&$search['items'][0]['slug']==='alpha-page','Page title/slug search failed.');
$detail=$service->detailForAdmin($author,$draftA);
$assert($detail['body']==='Isi teks Alpha Page'&&!array_key_exists('author_user_id',$detail),'Page detail leaked internal actor metadata or lost body.');
$dashboard=$service->dashboardSummary($author);
$assert($dashboard===['draft_count'=>2,'published_count'=>1,'expiring_soon_count'=>1],'Dashboard counts do not reflect actual CMS records.');
$rejects(fn()=>$service->listForAdmin($author,['status'=>'ARCHIVED']),'Unsupported status filter was accepted.');
$rejects(fn()=>$service->listForAdmin($author,['page_size'=>'1000']),'Unbounded page size was accepted.');
$rejects(fn()=>$service->listForAdmin($unscoped,['page'=>'1']),'Unscoped user read page list.');
$rejects(fn()=>$service->detailForAdmin($unscoped,$draftA),'Unscoped user read page detail.');
$rejects(fn()=>$service->dashboardSummary($unscoped),'Unscoped user read dashboard.');

$sessions->revoke($principal,'127.0.0.1');
$assert($sessions->authenticate($created['session_token'],'127.0.0.1')===null,'Revoked session remained valid.');
$assert((int)$pdo->query('SELECT COUNT(*) FROM iam_auth_session_csrf_grace')->fetchColumn()===0,'Revoked session retained CSRF grace hashes.');
$assert((int)$pdo->query('SELECT COUNT(*) FROM cms_content_revision')->fetchColumn()===4,'Unexpected CMS revision count.');
$assert((int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='CMS_PAGE_PUBLISHED'")->fetchColumn()===1,'CMS publication audit missing.');
echo "CMS-005 MySQL admin workspace integration: {$assertions}/25 assertions PASS; CSRF grace cleared on revoke; pages=4; dashboard draft=2,published=1,expiring=1\n";
