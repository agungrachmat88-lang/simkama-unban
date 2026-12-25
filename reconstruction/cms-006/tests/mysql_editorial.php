<?php
declare(strict_types=1);

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms006_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach(['security_audit_log','iam_auth_session','cms_content_revision','cms_page','iam_cakupan_data','iam_penugasan_peran','iam_role_permission','iam_permission','iam_peran','iam_pengguna'] as $table)$pdo->exec("DROP TABLE IF EXISTS {$table}");
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$ddl=[
"CREATE TABLE iam_pengguna(id BIGINT UNSIGNED PRIMARY KEY,username VARCHAR(100) NOT NULL,email VARCHAR(254),password_hash VARCHAR(255) NOT NULL,status_akun VARCHAR(40) NOT NULL,last_login_at DATETIME NULL,mahasiswa_id BIGINT UNSIGNED NULL) ENGINE=InnoDB",
"CREATE TABLE iam_peran(id BIGINT UNSIGNED PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),deskripsi TEXT,status_aktif TINYINT) ENGINE=InnoDB",
"CREATE TABLE iam_permission(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_permission VARCHAR(100) NOT NULL UNIQUE,nama_permission VARCHAR(150),domain VARCHAR(60)) ENGINE=InnoDB",
"CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED,permission_id BIGINT UNSIGNED,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB",
"CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED,role_id BIGINT UNSIGNED,periode_mulai DATETIME,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30),assigned_by_user_id BIGINT UNSIGNED) ENGINE=InnoDB",
"CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED,scope_type VARCHAR(40),scope_ref_type VARCHAR(60),scope_ref_id BIGINT UNSIGNED,valid_from DATETIME,valid_until DATETIME NULL) ENGINE=InnoDB",
"CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,seo_title VARCHAR(200) NULL,seo_description VARCHAR(320) NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB",
"CREATE TABLE cms_content_revision(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,page_id BIGINT UNSIGNED NOT NULL,version_no INT UNSIGNED NOT NULL,slug_snapshot VARCHAR(220) NOT NULL,title_snapshot VARCHAR(200) NOT NULL,seo_title_snapshot VARCHAR(200) NULL,seo_description_snapshot VARCHAR(320) NULL,body_snapshot LONGTEXT NOT NULL,status_snapshot VARCHAR(30) NOT NULL,changed_by_user_id BIGINT UNSIGNED NOT NULL,change_note VARCHAR(500),created_at DATETIME NOT NULL,UNIQUE KEY uq_page_version(page_id,version_no)) ENGINE=InnoDB",
"CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL) ENGINE=InnoDB"
];
foreach($ddl as $sql)$pdo->exec($sql);

$migration=file_get_contents(__DIR__.'/../migrations/20261225_cms006_news_announcements.sql');
if(!is_string($migration))throw new RuntimeException('CMS-006 migration file missing.');
$statements=preg_split('/;\s*(?:\r?\n|$)/',$migration)?:[];
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
$columns=$pdo->query("SELECT column_name FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name IN ('cms_page','cms_content_revision')")->fetchAll(PDO::FETCH_COLUMN);
if(!in_array('category',$columns,true)||!in_array('category_snapshot',$columns,true))throw new RuntimeException('CMS-006 category columns missing after idempotent migration.');
$permissionCount=(int)$pdo->query("SELECT COUNT(*) FROM iam_permission WHERE kode_permission LIKE 'CMS_NEWS_%' OR kode_permission LIKE 'CMS_ANNOUNCEMENT_%'")->fetchColumn();
$roleGrantCount=(int)$pdo->query('SELECT COUNT(*) FROM iam_role_permission')->fetchColumn();
if($permissionCount!==10||$roleGrantCount!==0)throw new RuntimeException("Migration idempotence/least privilege mismatch: permissions={$permissionCount}; role grants={$roleGrantCount}.");

$pdo->exec("INSERT INTO iam_pengguna(id,username,password_hash,status_akun) VALUES(1,'news-author','x','ACTIVE'),(2,'news-publisher','x','ACTIVE'),(3,'unassigned','x','ACTIVE'),(4,'news-only','x','ACTIVE')");
$pdo->exec("INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES(1,'CMS_EDITORIAL_ALL','Editorial all',1),(2,'CMS_NEWS_ONLY','News only',1)");
$allCodes=$pdo->query("SELECT kode_permission,id FROM iam_permission WHERE kode_permission LIKE 'CMS_NEWS_%' OR kode_permission LIKE 'CMS_ANNOUNCEMENT_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
foreach([1,2] as $uid){
 $q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,1,NOW(),'ACTIVE',1)");$q->execute([$uid]);$aid=(int)$pdo->lastInsertId();
 $q=$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())");$q->execute([$aid]);
}
$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(4,2,NOW(),'ACTIVE',1)");$q->execute();$newsOnlyAid=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$newsOnlyAid]);
$newsCodes=['CMS_NEWS_READ','CMS_NEWS_CREATE','CMS_NEWS_EDIT','CMS_NEWS_PREVIEW','CMS_NEWS_PUBLISH'];
$insert=$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)');
foreach($allCodes as $code=>$id)if(in_array($code,$newsCodes,true))$insert->execute([2,(int)$id]);
foreach($allCodes as $id)$insert->execute([1,(int)$id]);

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
use Simkama\Cms\CmsPageService;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageValidation;
use Simkama\Security\AuthorizationDenied;
use Simkama\Cms006\CmsEditorialPublicController;
use Simkama\Http\HttpRequest;

$service=CmsPageService::fromPdo($pdo);
$news=['slug'=>'berita-digital-unban','title'=>'Berita Digital UNBAN','seo_title'=>'SEO berita awal','seo_description'=>'Deskripsi berita awal','summary'=>'Ringkasan <img src=x onerror=alert(1)>','body'=>"Isi berita biasa\n<script>alert(1)</script>",'page_type'=>'NEWS','category'=>'Akademik'];
$announcement=['slug'=>'pengumuman-beasiswa','title'=>'Pengumuman Beasiswa','seo_title'=>'SEO pengumuman','seo_description'=>'Deskripsi pengumuman','summary'=>'Info beasiswa','body'=>'Isi pengumuman biasa','page_type'=>'ANNOUNCEMENT','category'=>'Beasiswa'];
$newsId=$service->createDraft(1,$news);
$announcementId=$service->createDraft(1,$announcement);
if($service->publicListByType('NEWS')['total']!==0)throw new RuntimeException('Draft news leaked into public list.');
$news2=$news;$news2['slug']='berita-kedua';$news2['title']='Berita Kedua';$news2['category']='Kegiatan';$news2['summary']='Ringkasan kedua';$news2['body']='Isi berita kedua';$news2Id=$service->createDraft(1,$news2);
$news3=$news;$news3['slug']='berita-ketiga';$news3['title']='Berita Ketiga';$news3['category']='Akademik';$news3['summary']='Ringkasan ketiga';$news3['body']='Isi berita ketiga';$news3Id=$service->createDraft(1,$news3);
if($newsId<1||$announcementId<1)throw new RuntimeException('Editorial draft creation failed.');
$denied=false;try{$service->createDraft(3,$news);}catch(AuthorizationDenied $e){$denied=true;}if(!$denied)throw new RuntimeException('Unassigned user created news.');
$newsOnly=$service->listForAdmin(4,['page_type'=>'NEWS']);
if($newsOnly['total']!==3||array_filter($newsOnly['items'],static fn($item)=>$item['page_type']!=='NEWS'))throw new RuntimeException('NEWS scoped list mismatch.');
$newsCategory=$service->listForAdmin(4,['page_type'=>'NEWS','category'=>'Akademik']);
if($newsCategory['total']!==2||array_filter($newsCategory['items'],static fn($item)=>$item['category']!=='Akademik'))throw new RuntimeException('NEWS admin category filter mismatch.');
$newsCategoryEmpty=$service->listForAdmin(4,['page_type'=>'NEWS','category'=>'Beasiswa']);
if($newsCategoryEmpty['total']!==0)throw new RuntimeException('NEWS category filter leaked another category.');
$crossDenied=false;try{$service->listForAdmin(4,['page_type'=>'ANNOUNCEMENT']);}catch(AuthorizationDenied $e){$crossDenied=true;}if(!$crossDenied)throw new RuntimeException('News-only user read announcements.');
$detailDenied=false;try{$service->detailForAdmin(4,$announcementId);}catch(AuthorizationDenied $e){$detailDenied=true;}if(!$detailDenied)throw new RuntimeException('News-only user read announcement detail.');
$news['category']='Kemahasiswaan';$news['seo_title']='SEO berita diperbarui';$news['seo_description']='Deskripsi berita diperbarui';$service->updateDraft(1,$newsId,$news);
$detail=$service->detailForAdmin(1,$newsId);
if($detail['category']!=='Kemahasiswaan'||$detail['page_type']!=='NEWS')throw new RuntimeException('Category update/detail failed.');
$typeDenied=false;$wrongType=$news;$wrongType['page_type']='ANNOUNCEMENT';try{$service->updateDraft(1,$newsId,$wrongType);}catch(CmsPageValidation $e){$typeDenied=true;}if(!$typeDenied)throw new RuntimeException('Content type changed after creation.');
$preview=$service->preview(1,$newsId);if($preview['category']!=='Kemahasiswaan'||$preview['status']!=='DRAFT'||$preview['seo_title']!==$news['seo_title']||$preview['seo_description']!==$news['seo_description'])throw new RuntimeException('Protected news preview failed.');
$previewDenied=false;try{$service->preview(4,$announcementId);}catch(AuthorizationDenied $e){$previewDenied=true;}if(!$previewDenied)throw new RuntimeException('News-only user previewed announcement.');
$selfPublishDenied=false;try{$service->publish(1,$newsId);}catch(AuthorizationDenied $e){$selfPublishDenied=true;}if(!$selfPublishDenied)throw new RuntimeException('Editorial author self-published.');
$service->publish(2,$newsId);$service->publish(2,$news2Id);$service->publish(2,$news3Id);$service->publish(2,$announcementId);
$publicNews=$service->publicListByType('NEWS',['category'=>'Kemahasiswaan','page'=>1,'page_size'=>10]);
$publicAnnouncements=$service->publicListByType('ANNOUNCEMENT',['category'=>'Beasiswa']);
if($publicNews['total']!==1||$publicNews['items'][0]['slug']!=='berita-digital-unban')throw new RuntimeException('Public news category/list failed.');
if($publicAnnouncements['total']!==1||$publicAnnouncements['items'][0]['slug']!=='pengumuman-beasiswa')throw new RuntimeException('Public announcement list failed.');
$pageOne=$service->publicListByType('NEWS',['page'=>1,'page_size'=>1]);
if($pageOne['total']!==3||$pageOne['page_count']!==3||count($pageOne['items'])!==1)throw new RuntimeException('Public news pagination bounds/count failed.');
$publicDetail=$service->publicByTypeAndSlug('NEWS','berita-digital-unban');
if($publicDetail['category']!=='Kemahasiswaan'||$publicDetail['status']!=='PUBLISHED'||empty($publicDetail['published_at'])||$publicDetail['seo_title']!==$news['seo_title']||$publicDetail['seo_description']!==$news['seo_description'])throw new RuntimeException('Public news detail failed.');
putenv('PUBLIC_CANONICAL_ORIGIN=https://canonical.example.edu');
$publicController=new CmsEditorialPublicController($service);
$listResponse=$publicController->handle(new HttpRequest('GET','/news',[],[],'',['category'=>'Kemahasiswaan']));
if($listResponse->status!==200||!str_contains($listResponse->body,'Berita Digital UNBAN')||!str_contains($listResponse->body,'&lt;img'))throw new RuntimeException('Public /news list route or summary escaping failed.');
$detailResponse=$publicController->handle(new HttpRequest('GET','/news/berita-digital-unban'));
if($detailResponse->status!==200||!str_contains($detailResponse->body,'Berita Digital UNBAN')||!str_contains($detailResponse->body,'&lt;script&gt;')||str_contains($detailResponse->body,'<script>')||!str_contains($detailResponse->body,'<title>SEO berita diperbarui | SIMKAMA UNBAN</title>')||!str_contains($detailResponse->body,'name="description" content="Deskripsi berita diperbarui"')||!str_contains($detailResponse->body,'href="https://canonical.example.edu/news/berita-digital-unban"'))throw new RuntimeException('Public /news/{slug} route or XSS escaping failed.');
$announcementResponse=$publicController->handle(new HttpRequest('GET','/announcements/pengumuman-beasiswa'));
if($announcementResponse->status!==200||!str_contains($announcementResponse->body,'Pengumuman Beasiswa'))throw new RuntimeException('Public /announcements/{slug} route failed.');
$crossRoute=$publicController->handle(new HttpRequest('GET','/news/pengumuman-beasiswa'));
if($crossRoute->status!==404)throw new RuntimeException('Public news route exposed announcement content.');
$badFilter=$publicController->handle(new HttpRequest('GET','/news',[],[],'',['page'=>'0']));
if($badFilter->status!==400)throw new RuntimeException('Invalid public filter did not return a generic 400.');
$typeMismatch=false;try{$service->publicByTypeAndSlug('NEWS','pengumuman-beasiswa');}catch(CmsPageNotFound $e){$typeMismatch=true;}if(!$typeMismatch)throw new RuntimeException('Public route crossed content types.');
$pdo->exec("UPDATE cms_page SET valid_until='2000-01-01 00:00:00' WHERE id=".(int)$newsId);
if($service->publicListByType('NEWS')['total']!==2)throw new RuntimeException('Expired news remained public.');
$expiredDetail=false;try{$service->publicByTypeAndSlug('NEWS','berita-digital-unban');}catch(CmsPageNotFound $e){$expiredDetail=true;}if(!$expiredDetail)throw new RuntimeException('Expired news detail remained public.');
$revisions=$pdo->prepare('SELECT category_snapshot,status_snapshot,seo_title_snapshot,seo_description_snapshot FROM cms_content_revision WHERE page_id=:id ORDER BY version_no');$revisions->execute(['id'=>$newsId]);$rows=$revisions->fetchAll();
if(count($rows)!==3||$rows[0]['category_snapshot']!=='Akademik'||$rows[1]['category_snapshot']!=='Kemahasiswaan'||$rows[2]['status_snapshot']!=='PUBLISHED'||$rows[0]['seo_title_snapshot']!=='SEO berita awal'||$rows[1]['seo_title_snapshot']!=='SEO berita diperbarui'||$rows[2]['seo_description_snapshot']!=='Deskripsi berita diperbarui')throw new RuntimeException('Category revision snapshots mismatch.');
$auditNews=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code LIKE 'CMS_NEWS_%'")->fetchColumn();
$auditAnnouncement=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code LIKE 'CMS_ANNOUNCEMENT_%'")->fetchColumn();
if($auditNews!==7||$auditAnnouncement!==2)throw new RuntimeException("Editorial audit event counts mismatch: news={$auditNews}, announcement={$auditAnnouncement}.");
echo "CMS-006 MySQL editorial integration: migration idempotence, RBAC isolation, lifecycle, type isolation, category snapshots, public filtering and audit PASS.\n";
