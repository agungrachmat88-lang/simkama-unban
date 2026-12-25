<?php
declare(strict_types=1);
$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
use Simkama\Cms\CmsPageService;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageConflict;
use Simkama\Cms\CmsPageValidation;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\SessionManager;
use Simkama\Security\AuditLogger;
use Simkama\Security\CsrfRejected;
use Simkama\Security\AuthorizationService;

$ddl=[
"CREATE TABLE iam_pengguna(id BIGINT UNSIGNED PRIMARY KEY,username VARCHAR(100) NOT NULL,email VARCHAR(254),password_hash VARCHAR(255) NOT NULL,status_akun VARCHAR(40) NOT NULL,last_login_at DATETIME NULL,mahasiswa_id BIGINT UNSIGNED NULL) ENGINE=InnoDB",
"CREATE TABLE iam_peran(id BIGINT UNSIGNED PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),deskripsi TEXT,status_aktif TINYINT) ENGINE=InnoDB",
"CREATE TABLE iam_permission(id BIGINT UNSIGNED PRIMARY KEY,kode_permission VARCHAR(100),nama_permission VARCHAR(150),domain VARCHAR(60),deskripsi TEXT) ENGINE=InnoDB",
"CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED,permission_id BIGINT UNSIGNED,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB",
"CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED,role_id BIGINT UNSIGNED,periode_mulai DATETIME,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30),assigned_by_user_id BIGINT UNSIGNED) ENGINE=InnoDB",
"CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED,scope_type VARCHAR(40),scope_ref_type VARCHAR(60),scope_ref_id BIGINT UNSIGNED,valid_from DATETIME,valid_until DATETIME NULL) ENGINE=InnoDB",
"CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB",
"CREATE TABLE cms_content_revision(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,page_id BIGINT UNSIGNED NOT NULL,version_no INT UNSIGNED NOT NULL,slug_snapshot VARCHAR(220) NOT NULL,title_snapshot VARCHAR(200) NOT NULL,body_snapshot LONGTEXT NOT NULL,status_snapshot VARCHAR(30) NOT NULL,changed_by_user_id BIGINT UNSIGNED NOT NULL,change_note VARCHAR(500),created_at DATETIME NOT NULL,UNIQUE KEY uq_page_version(page_id,version_no)) ENGINE=InnoDB",
"CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL) ENGINE=InnoDB",
"CREATE TABLE iam_auth_session(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,session_token_hash CHAR(64) NOT NULL UNIQUE,csrf_token_hash CHAR(64) NOT NULL,created_at DATETIME NOT NULL,last_seen_at DATETIME NOT NULL,expires_at DATETIME NOT NULL,revoked_at DATETIME NULL,revoke_reason VARCHAR(100) NULL) ENGINE=InnoDB"
];
foreach($ddl as $sql)$pdo->exec($sql);
$pdo->exec("INSERT INTO iam_pengguna(id,username,password_hash,status_akun) VALUES(1,'author','x','ACTIVE'),(2,'reviewer','x','ACTIVE'),(3,'unassigned','x','ACTIVE')");
$pdo->exec("INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES(1,'CMS_TEST','CMS test role',1)");
$codes=['CMS_PAGE_CREATE','CMS_PAGE_EDIT','CMS_PAGE_PREVIEW','CMS_PAGE_PUBLISH','CMS_PAGE_READ','CMS_DASHBOARD_VIEW'];
foreach($codes as $i=>$code){$q=$pdo->prepare('INSERT INTO iam_permission(id,kode_permission,nama_permission,domain) VALUES(?,?,?,?)');$q->execute([$i+1,$code,$code,'CMS']);$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(1,?)')->execute([$i+1]);}
foreach([1,2] as $uid){$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,1,NOW(),'ACTIVE',1)");$q->execute([$uid]);$aid=(int)$pdo->lastInsertId();$q=$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())");$q->execute([$aid]);}
$authorization=new AuthorizationService($pdo);
if(!$authorization->allows(1,'CMS_PAGE_READ','SYSTEM','SYSTEM',1)||!$authorization->allows(1,'CMS_DASHBOARD_VIEW','SYSTEM','SYSTEM',1))throw new RuntimeException('Synthetic CMS read permissions were not resolved.');
if($authorization->allows(3,'CMS_PAGE_READ','SYSTEM','SYSTEM',1)||$authorization->allows(3,'CMS_DASHBOARD_VIEW','SYSTEM','SYSTEM',1))throw new RuntimeException('Unassigned user received CMS read capability.');
$sessions=new SessionManager($pdo,new AuditLogger($pdo));
$bearer=str_repeat('a',64);$oldCsrf=str_repeat('b',64);
$q=$pdo->prepare('INSERT INTO iam_auth_session(user_id,session_token_hash,csrf_token_hash,created_at,last_seen_at,expires_at) VALUES(?,?,?,NOW(),NOW(),DATE_ADD(NOW(),INTERVAL 1 HOUR))');
$q->execute([1,hash('sha256',$bearer),hash('sha256',$oldCsrf)]);
$principal=$sessions->authenticate($bearer);
if(!is_array($principal)||$principal['user_id']!==1)throw new RuntimeException('Synthetic session did not authenticate.');
$rotated=$sessions->rotateCsrf($principal);
if(!preg_match('/^[a-f0-9]{64}$/D',$rotated['csrf_token'])||$rotated['expires_in']<1)throw new RuntimeException('Session bootstrap did not issue a valid rotated CSRF token.');
$oldRejected=false;try{$sessions->assertCsrf($principal,$oldCsrf);}catch(CsrfRejected $e){$oldRejected=true;}if(!$oldRejected)throw new RuntimeException('Previous CSRF token remained valid after rotation.');
$sessions->assertCsrf($principal,$rotated['csrf_token']);
$sessions->revoke($principal);
if($sessions->authenticate($bearer)!==null)throw new RuntimeException('Revoked session remained active.');
$service=CmsPageService::fromPdo($pdo);
$input=['slug'=>'tentang-simkama','title'=>'Tentang SIMKAMA','summary'=>'Informasi portal','body'=>'Konten teks biasa','page_type'=>'GENERAL'];
$id=$service->createDraft(1,$input);if($id<1)throw new RuntimeException('Draft ID was not persisted.');
$denied=false;try{$service->createDraft(3,$input);}catch(AuthorizationDenied $e){$denied=true;}if(!$denied)throw new RuntimeException('Unassigned user bypassed authorization.');
try{$service->publicBySlug('tentang-simkama');throw new RuntimeException('Draft leaked publicly.');}catch(CmsPageNotFound $e){}
$input['title']='Tentang SIMKAMA UNBAN';$service->updateDraft(1,$id,$input);
$preview=$service->preview(1,$id);if($preview['status']!=='DRAFT'||$preview['title']!==$input['title'])throw new RuntimeException('Preview mismatch.');
$previewDenied=false;try{$service->preview(3,$id);}catch(AuthorizationDenied $e){$previewDenied=true;}if(!$previewDenied)throw new RuntimeException('Unassigned user bypassed preview authorization.');
try{$service->publish(1,$id);throw new RuntimeException('Author self-published.');}catch(AuthorizationDenied $e){}
$service->publish(2,$id);
$public=$service->publicBySlug('tentang-simkama');if($public['status']!=='PUBLISHED'||$public['title']!==$input['title'])throw new RuntimeException('Published read model mismatch.');
$pdo->prepare('UPDATE cms_page SET valid_until=\'2000-01-01 00:00:00\' WHERE id=?')->execute([$id]);
try{$service->publicBySlug('tentang-simkama');throw new RuntimeException('Expired published page was publicly visible.');}catch(CmsPageNotFound $e){}
try{$service->updateDraft(1,$id,$input);throw new RuntimeException('Published page was editable as draft.');}catch(CmsPageConflict $e){}
$expired=$input;$expired['slug']='expired-page';$expired['title']='Expired Page';$expired['valid_until']='2000-01-01 00:00:00';$expiredId=$service->createDraft(1,$expired);
$draftList=$service->listPages(1,['status'=>'DRAFT','page'=>1,'per_page'=>10]);
if($draftList['total']!==1||count($draftList['items'])!==1||$draftList['items'][0]['id']!==$expiredId)throw new RuntimeException('Protected draft list/filter/pagination mismatch.');
$detail=$service->getPage(1,$expiredId);
if($detail['id']!==$expiredId||$detail['body']!==$expired['body']||$detail['status']!=='DRAFT')throw new RuntimeException('Protected page detail mismatch.');
$dashboard=$service->dashboard(1);
if($dashboard!==['draft_count'=>1,'published_count'=>1,'expiring_soon_count'=>0])throw new RuntimeException('Dashboard metrics mismatch: '.json_encode($dashboard));
$listDenied=false;try{$service->listPages(3);}catch(AuthorizationDenied $e){$listDenied=true;}if(!$listDenied)throw new RuntimeException('Unassigned user bypassed page list read.');
$detailDenied=false;try{$service->getPage(3,$expiredId);}catch(AuthorizationDenied $e){$detailDenied=true;}if(!$detailDenied)throw new RuntimeException('Unassigned user bypassed page detail read.');
$dashboardDenied=false;try{$service->dashboard(3);}catch(AuthorizationDenied $e){$dashboardDenied=true;}if(!$dashboardDenied)throw new RuntimeException('Unassigned user bypassed dashboard read.');
try{$service->publish(2,$expiredId);throw new RuntimeException('Expired page was published.');}catch(CmsPageValidation $e){}
try{$service->publicBySlug('expired-page');throw new RuntimeException('Expired draft was publicly visible.');}catch(CmsPageNotFound $e){}
$revisions=(int)$pdo->query('SELECT COUNT(*) FROM cms_content_revision')->fetchColumn();
$audits=(int)$pdo->query('SELECT COUNT(*) FROM security_audit_log')->fetchColumn();
$states=$pdo->query('SELECT status_snapshot FROM cms_content_revision WHERE page_id='.(int)$id.' ORDER BY version_no')->fetchAll(PDO::FETCH_COLUMN);
$events=array_map('intval',$pdo->query('SELECT event_code,COUNT(*) AS total FROM security_audit_log GROUP BY event_code')->fetchAll(PDO::FETCH_KEY_PAIR));
if($revisions!==4||$audits!==6)throw new RuntimeException("Unexpected evidence counts revisions={$revisions}, audits={$audits}.");
if($states!==['DRAFT','DRAFT','PUBLISHED'])throw new RuntimeException('Revision status history mismatch.');
if(($events['CMS_PAGE_DRAFT_CREATED']??0)!==2||($events['CMS_PAGE_DRAFT_UPDATED']??0)!==1||($events['CMS_PAGE_PUBLISHED']??0)!==1)throw new RuntimeException('Audit event codes mismatch.');
echo "CMS-003/005 MySQL integration: lifecycle 18/18 plus session rotation/revocation and read-model checks PASS; revisions=4; audit_events=6\n";
