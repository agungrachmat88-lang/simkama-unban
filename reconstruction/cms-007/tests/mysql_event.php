<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageValidation;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms007\CmsEventService;
use Simkama\Cms007\CmsEventPublicController;
use Simkama\Http\HttpRequest;
use Simkama\Security\AuthorizationDenied;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms007_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach(['cms_event_revision','cms_event_detail','security_audit_log','cms_content_revision','cms_page','iam_cakupan_data','iam_penugasan_peran','iam_role_permission','iam_permission','iam_peran','iam_pengguna'] as $table)$pdo->exec("DROP TABLE IF EXISTS {$table}");
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$ddl=[
"CREATE TABLE iam_pengguna(id BIGINT UNSIGNED PRIMARY KEY,username VARCHAR(100) NOT NULL,email VARCHAR(254),password_hash VARCHAR(255) NOT NULL,status_akun VARCHAR(40) NOT NULL,last_login_at DATETIME NULL,mahasiswa_id BIGINT UNSIGNED NULL) ENGINE=InnoDB",
"CREATE TABLE iam_peran(id BIGINT UNSIGNED PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),deskripsi TEXT,status_aktif TINYINT) ENGINE=InnoDB",
"CREATE TABLE iam_permission(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_permission VARCHAR(100) NOT NULL UNIQUE,nama_permission VARCHAR(150),domain VARCHAR(60)) ENGINE=InnoDB",
"CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED,permission_id BIGINT UNSIGNED,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB",
"CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED,role_id BIGINT UNSIGNED,periode_mulai DATETIME,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30),assigned_by_user_id BIGINT UNSIGNED) ENGINE=InnoDB",
"CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED,scope_type VARCHAR(40),scope_ref_type VARCHAR(60),scope_ref_id BIGINT UNSIGNED,valid_from DATETIME,valid_until DATETIME NULL) ENGINE=InnoDB",
"CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,seo_title VARCHAR(200) NULL,seo_description VARCHAR(320) NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB",
"CREATE TABLE cms_content_revision(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,page_id BIGINT UNSIGNED NOT NULL,version_no INT UNSIGNED NOT NULL,slug_snapshot VARCHAR(220) NOT NULL,title_snapshot VARCHAR(200) NOT NULL,seo_title_snapshot VARCHAR(200) NULL,seo_description_snapshot VARCHAR(320) NULL,category_snapshot VARCHAR(80) NULL,body_snapshot LONGTEXT NOT NULL,status_snapshot VARCHAR(30) NOT NULL,changed_by_user_id BIGINT UNSIGNED NOT NULL,change_note VARCHAR(500),created_at DATETIME NOT NULL,UNIQUE KEY uq_page_version(page_id,version_no)) ENGINE=InnoDB",
"CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL) ENGINE=InnoDB"
];
foreach($ddl as $sql)$pdo->exec($sql);

$migration=file_get_contents(__DIR__.'/../migrations/20261225_cms007_event_information.sql');
if(!is_string($migration))throw new RuntimeException('CMS-007 migration missing.');
$statements=preg_split('/;\s*(?:\r?\n|$)/',$migration)?:[];
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
$permissions=$pdo->query("SELECT kode_permission FROM iam_permission WHERE kode_permission LIKE 'CMS_EVENT_%' ORDER BY kode_permission")->fetchAll(PDO::FETCH_COLUMN);
if(count($permissions)!==5)throw new RuntimeException('CMS-007 permission migration is not idempotent.');
if((int)$pdo->query('SELECT COUNT(*) FROM iam_role_permission')->fetchColumn()!==0)throw new RuntimeException('CMS-007 migration must not grant role permissions.');
$tables=$pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('cms_event_detail','cms_event_revision')")->fetchAll(PDO::FETCH_COLUMN);
if(count($tables)!==2)throw new RuntimeException('CMS-007 event tables missing.');

$pdo->exec("INSERT INTO iam_pengguna(id,username,password_hash,status_akun) VALUES(1,'event-author','x','ACTIVE'),(2,'event-publisher','x','ACTIVE'),(3,'unassigned','x','ACTIVE'),(4,'event-reader','x','ACTIVE'),(5,'wrong-scope','x','ACTIVE')");
$pdo->exec("INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES(1,'EVENT_EDITOR','Event editor',1),(2,'EVENT_READER','Event reader',1)");
$codes=$pdo->query("SELECT kode_permission,id FROM iam_permission WHERE kode_permission LIKE 'CMS_EVENT_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
foreach([1,2] as $uid){
 $q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,1,NOW(),'ACTIVE',1)");$q->execute([$uid]);$aid=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$aid]);
}
$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(4,2,NOW(),'ACTIVE',1)");$q->execute();$readerAssignment=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$readerAssignment]);
$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(5,1,NOW(),'ACTIVE',1)");$q->execute();$wrongScopeAssignment=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'UNIT','UNIT',99,NOW())")->execute([$wrongScopeAssignment]);
$grant=$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)');
foreach($codes as $code=>$id)$grant->execute([1,(int)$id]);
$grant->execute([2,(int)$codes['CMS_EVENT_READ']]);

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
$service=CmsEventService::fromPdo($pdo);
$zone=new DateTimeZone('Asia/Jakarta');
$start=(new DateTimeImmutable('now',$zone))->modify('+2 days')->setTime(10,0);
$end=$start->modify('+2 hours');
$event=['slug'=>'seminar-informatika','title'=>'Seminar Informatika','seo_title'=>'SEO Seminar awal','seo_description'=>'Deskripsi seminar awal','summary'=>'Agenda akademik','body'=>"Konten kegiatan aman\n<script>alert(1)</script>",'category'=>'Seminar','event_start_at'=>$start->format('Y-m-d\TH:i'),'event_end_at'=>$end->format('Y-m-d\TH:i'),'venue'=>'Auditorium Universitas Bandung','organizer'=>'Program Studi Informatika','registration_url'=>'https://example.org/registration','contact_display'=>'kemahasiswaan@example.org','valid_until'=>null];

$invalid=false;$bad=$event;$bad['event_end_at']=$start->modify('-1 hour')->format('Y-m-d\TH:i');try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$invalid=true;}if(!$invalid)throw new RuntimeException('Invalid event chronology was accepted.');
$invalidUrl=false;$bad=$event;$bad['registration_url']='http://example.org/register';try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$invalidUrl=true;}if(!$invalidUrl)throw new RuntimeException('Non-HTTPS registration URL was accepted.');
$denied=false;try{$service->createDraft(3,$event);}catch(AuthorizationDenied $e){$denied=true;}if(!$denied)throw new RuntimeException('Unassigned actor created event.');
$id=$service->createDraft(1,$event);
$detail=$service->detailForAdmin(1,$id);
if($detail['page_type']!=='EVENT'||$detail['event_state']!=='UPCOMING'||$detail['venue']!=='Auditorium Universitas Bandung')throw new RuntimeException('Event draft detail or local timezone normalization failed.');
if($service->listForAdmin(1)['total']!==1)throw new RuntimeException('Admin event list failed.');
$preview=$service->preview(1,$id);if($preview['status']!=='DRAFT'||$preview['registration_url']!==$event['registration_url']||$preview['seo_title']!==$event['seo_title']||$preview['seo_description']!==$event['seo_description'])throw new RuntimeException('Protected event preview failed.');
$event['venue']='Aula Utama';$event['seo_title']='SEO Seminar diperbarui';$event['seo_description']='Deskripsi seminar diperbarui';$event['page_type']='GENERAL';$service->updateDraft(1,$id,$event);
if($service->detailForAdmin(1,$id)['venue']!=='Aula Utama'||$service->detailForAdmin(1,$id)['page_type']!=='EVENT')throw new RuntimeException('Event metadata update or immutable type failed.');
$readerDenied=false;try{$service->updateDraft(4,$id,$event);}catch(AuthorizationDenied $e){$readerDenied=true;}if(!$readerDenied)throw new RuntimeException('Read-only event actor edited draft.');
$previewDenied=false;try{$service->preview(4,$id);}catch(AuthorizationDenied $e){$previewDenied=true;}if(!$previewDenied)throw new RuntimeException('Read-only event actor received preview without EVENT_PREVIEW.');
$scopeDenied=false;try{$service->detailForAdmin(5,$id);}catch(AuthorizationDenied $e){$scopeDenied=true;}if(!$scopeDenied)throw new RuntimeException('Wrong data scope received event read access.');
$selfPublishDenied=false;try{$service->publish(1,$id);}catch(AuthorizationDenied $e){$selfPublishDenied=true;}if(!$selfPublishDenied)throw new RuntimeException('Event author self-published.');
$service->publish(2,$id);
$public=$service->publicList(['period'=>'upcoming']);
if($public['total']!==1||$public['items'][0]['slug']!=='seminar-informatika'||$public['items'][0]['status']!=='PUBLISHED')throw new RuntimeException('Upcoming public agenda list failed.');
$publicDetail=$service->publicBySlug('seminar-informatika');
if($publicDetail['status']!=='PUBLISHED'||$publicDetail['event_state']!=='UPCOMING'||$publicDetail['venue']!=='Aula Utama'||$publicDetail['seo_title']!==$event['seo_title']||$publicDetail['seo_description']!==$event['seo_description'])throw new RuntimeException('Public event detail failed.');

$pastStart=(new DateTimeImmutable('now',$zone))->modify('-3 days')->setTime(10,0);$pastEnd=$pastStart->modify('+1 hour');
$past=$event;$past['slug']='seminar-lampau';$past['title']='Seminar Lampau';$past['event_start_at']=$pastStart->format('Y-m-d\TH:i');$past['event_end_at']=$pastEnd->format('Y-m-d\TH:i');$past['registration_url']=null;
$pastId=$service->createDraft(1,$past);$service->publish(2,$pastId);
$archive=$service->publicList(['period'=>'past']);
if($archive['total']!==1||$archive['items'][0]['slug']!=='seminar-lampau'||$archive['items'][0]['event_state']!=='PAST'||$archive['items'][0]['status']!=='PUBLISHED')throw new RuntimeException('Past event archive failed.');
$crossDenied=false;try{$service->detailForAdmin(3,$id);}catch(AuthorizationDenied $e){$crossDenied=true;}if(!$crossDenied)throw new RuntimeException('Unassigned actor read event detail.');
$revisions=$pdo->prepare('SELECT r.version_no,r.status_snapshot,r.seo_title_snapshot,r.seo_description_snapshot,er.venue,er.event_start_at_utc FROM cms_content_revision r JOIN cms_event_revision er ON er.content_revision_id=r.id WHERE r.page_id=:id ORDER BY r.version_no');$revisions->execute(['id'=>$id]);$history=$revisions->fetchAll();
if(count($history)!==3||$history[0]['venue']!=='Auditorium Universitas Bandung'||$history[1]['venue']!=='Aula Utama'||$history[2]['status_snapshot']!=='PUBLISHED'||$history[0]['seo_title_snapshot']!=='SEO Seminar awal'||$history[1]['seo_title_snapshot']!=='SEO Seminar diperbarui'||$history[2]['seo_description_snapshot']!=='Deskripsi seminar diperbarui')throw new RuntimeException('Event metadata revision snapshots are inconsistent.');
putenv('PUBLIC_CANONICAL_ORIGIN=https://canonical.example.edu');
$publicController=new CmsEventPublicController($service);
$html=$publicController->handle(new HttpRequest('GET','/agenda/seminar-informatika'));
if($html->status!==200||!str_contains($html->body,'Seminar Informatika')||!str_contains($html->body,'&lt;script&gt;')||str_contains($html->body,'<script>')||!str_contains($html->body,'rel="noopener noreferrer"')||!str_contains($html->body,'<title>SEO Seminar diperbarui | SIMKAMA UNBAN</title>')||!str_contains($html->body,'name="description" content="Deskripsi seminar diperbarui"')||!str_contains($html->body,'href="https://canonical.example.edu/agenda/seminar-informatika"'))throw new RuntimeException('Public agenda detail rendering or escaping failed.');
$listHtml=$publicController->handle(new HttpRequest('GET','/agenda',[],[],'',['period'=>'upcoming']));
if($listHtml->status!==200||!str_contains($listHtml->body,'Seminar Informatika'))throw new RuntimeException('Public agenda list route failed.');
$missing=$publicController->handle(new HttpRequest('GET','/agenda/not-published'));
if($missing->status!==404)throw new RuntimeException('Missing event route did not return generic 404.');
$expired=$event;$expired['slug']='agenda-kedaluwarsa';$expired['title']='Agenda Kedaluwarsa';$expired['valid_until']='2000-01-01 00:00:00';$expiredId=$service->createDraft(1,$expired);$expiryDenied=false;try{$service->publish(2,$expiredId);}catch(CmsPageValidation $e){$expiryDenied=true;}if(!$expiryDenied)throw new RuntimeException('Expired event draft was published.');
$audit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code LIKE 'CMS_EVENT_%'")->fetchColumn();
if($audit!==6)throw new RuntimeException('Event lifecycle audit count mismatch: '.$audit);
echo "CMS-007 MySQL event integration: migration idempotence, least privilege, event lifecycle, exact-scope RBAC, revision snapshots, expiry, public agenda ordering, timezone and XSS safety PASS.\n";
