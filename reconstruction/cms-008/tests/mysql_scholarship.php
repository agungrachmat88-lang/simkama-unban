<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageValidation;
use Simkama\Cms008\CmsScholarshipService;
use Simkama\Cms008\CmsScholarshipPublicController;
use Simkama\Http\HttpRequest;
use Simkama\Security\AuthorizationDenied;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms008_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach(['cms_scholarship_revision','cms_scholarship_detail','security_audit_log','cms_content_revision','cms_page','iam_cakupan_data','iam_penugasan_peran','iam_role_permission','iam_permission','iam_peran','iam_pengguna'] as $table)$pdo->exec("DROP TABLE IF EXISTS {$table}");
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

$migration=file_get_contents(__DIR__.'/../migrations/20261225_cms008_scholarship_information.sql');
if(!is_string($migration))throw new RuntimeException('CMS-008 migration missing.');
$statements=preg_split('/;\s*(?:\r?\n|$)/',$migration)?:[];
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
$permissions=$pdo->query("SELECT kode_permission FROM iam_permission WHERE kode_permission LIKE 'CMS_SCHOLARSHIP_%' ORDER BY kode_permission")->fetchAll(PDO::FETCH_COLUMN);
if(count($permissions)!==5)throw new RuntimeException('CMS-008 permission migration is not idempotent.');
if((int)$pdo->query('SELECT COUNT(*) FROM iam_role_permission')->fetchColumn()!==0)throw new RuntimeException('CMS-008 migration must not grant role permissions.');
$tables=$pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('cms_scholarship_detail','cms_scholarship_revision')")->fetchAll(PDO::FETCH_COLUMN);
if(count($tables)!==2)throw new RuntimeException('CMS-008 scholarship tables missing.');

$pdo->exec("INSERT INTO iam_pengguna(id,username,password_hash,status_akun) VALUES(1,'scholarship-author','x','ACTIVE'),(2,'scholarship-publisher','x','ACTIVE'),(3,'unassigned','x','ACTIVE'),(4,'scholarship-reader','x','ACTIVE'),(5,'wrong-scope','x','ACTIVE')");
$pdo->exec("INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES(1,'SCHOLARSHIP_EDITOR','Scholarship editor',1),(2,'SCHOLARSHIP_READER','Scholarship reader',1)");
$codes=$pdo->query("SELECT kode_permission,id FROM iam_permission WHERE kode_permission LIKE 'CMS_SCHOLARSHIP_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
foreach([1,2] as $uid){$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,1,NOW(),'ACTIVE',1)");$q->execute([$uid]);$aid=(int)$pdo->lastInsertId();$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$aid]);}
$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(4,2,NOW(),'ACTIVE',1)");$q->execute();$readerAssignment=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$readerAssignment]);
$q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(5,1,NOW(),'ACTIVE',1)");$q->execute();$wrongScopeAssignment=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'UNIT','UNIT',99,NOW())")->execute([$wrongScopeAssignment]);
$grant=$pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)');
foreach($codes as $code=>$id)$grant->execute([1,(int)$id]);
$grant->execute([2,(int)$codes['CMS_SCHOLARSHIP_READ']]);

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
$service=CmsScholarshipService::fromPdo($pdo);
$zone=new DateTimeZone('Asia/Jakarta');$today=new DateTimeImmutable('today',$zone);
$base=['slug'=>'beasiswa-unggulan','title'=>'Beasiswa Unggulan','seo_title'=>'SEO Beasiswa awal','seo_description'=>'Deskripsi beasiswa awal','summary'=>'Informasi peluang beasiswa','body'=>"Persyaratan resmi tersedia pada tautan penyedia.\n<script>alert(1)</script>",'category'=>'Nasional','provider_name'=>'Penyedia Resmi','eligibility_summary'=>"Mahasiswa aktif.\nPersyaratan mengikuti ketentuan penyedia.",'required_documents_summary'=>'Dokumen mengikuti panduan resmi.','opening_date'=>$today->modify('+7 days')->format('Y-m-d'),'closing_date'=>$today->modify('+30 days')->format('Y-m-d'),'official_source_url'=>'https://example.org/beasiswa','public_contact'=>'beasiswa@example.org','source_verified_at'=>$today->format('Y-m-d'),'valid_until'=>null];

$bad=$base;$bad['provider_name']='   ';$blankProvider=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$blankProvider=true;}if(!$blankProvider)throw new RuntimeException('Whitespace-only provider name was accepted.');
$bad=$base;$bad['provider_name']='';$invalidProvider=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$invalidProvider=true;}if(!$invalidProvider)throw new RuntimeException('Empty provider name was accepted.');
$bad=$base;$bad['official_source_url']='http://example.org/beasiswa';$invalidUrl=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$invalidUrl=true;}if(!$invalidUrl)throw new RuntimeException('Non-HTTPS official source URL was accepted.');
$bad=$base;$bad['official_source_url']='https://user:pass@example.org/beasiswa';$credentialsDenied=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$credentialsDenied=true;}if(!$credentialsDenied)throw new RuntimeException('URL with embedded credentials was accepted.');
$bad=$base;$bad['source_verified_at']=$today->modify('+1 day')->format('Y-m-d');$futureVerified=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$futureVerified=true;}if(!$futureVerified)throw new RuntimeException('Future source verification date was accepted.');
$bad=$base;$bad['source_verified_at']=null;$missingVerified=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$missingVerified=true;}if(!$missingVerified)throw new RuntimeException('Missing source verification date was accepted.');
$bad=$base;$bad['closing_date']=$today->modify('+2 days')->format('Y-m-d');$bad['opening_date']=$today->modify('+3 days')->format('Y-m-d');$invalidWindow=false;try{$service->createDraft(1,$bad);}catch(CmsPageValidation $e){$invalidWindow=true;}if(!$invalidWindow)throw new RuntimeException('Invalid scholarship date window was accepted.');
$denied=false;try{$service->createDraft(3,$base);}catch(AuthorizationDenied $e){$denied=true;}if(!$denied)throw new RuntimeException('Unassigned actor created scholarship.');

$id=$service->createDraft(1,$base);$detail=$service->detailForAdmin(1,$id);
if($detail['page_type']!=='SCHOLARSHIP'||$detail['scholarship_state']!=='UPCOMING'||$detail['provider_name']!=='Penyedia Resmi')throw new RuntimeException('Scholarship draft detail or derived state failed.');
if($service->listForAdmin(1)['total']!==1)throw new RuntimeException('Admin scholarship list failed.');
$preview=$service->preview(1,$id);if($preview['status']!=='DRAFT'||$preview['official_source_url']!==$base['official_source_url']||$preview['seo_title']!==$base['seo_title']||$preview['seo_description']!==$base['seo_description'])throw new RuntimeException('Protected scholarship preview failed.');
$updated=$base;$updated['provider_name']='Penyedia Resmi Terverifikasi';$updated['seo_title']='SEO Beasiswa diperbarui';$updated['seo_description']='Deskripsi beasiswa diperbarui';$updated['page_type']='EVENT';$service->updateDraft(1,$id,$updated);
$detail=$service->detailForAdmin(1,$id);if($detail['provider_name']!=='Penyedia Resmi Terverifikasi'||$detail['page_type']!=='SCHOLARSHIP')throw new RuntimeException('Scholarship metadata update or immutable type failed.');
$readerDenied=false;try{$service->updateDraft(4,$id,$updated);}catch(AuthorizationDenied $e){$readerDenied=true;}if(!$readerDenied)throw new RuntimeException('Read-only scholarship actor edited draft.');
$previewDenied=false;try{$service->preview(4,$id);}catch(AuthorizationDenied $e){$previewDenied=true;}if(!$previewDenied)throw new RuntimeException('Read-only actor received scholarship preview without PREVIEW permission.');
$scopeDenied=false;try{$service->detailForAdmin(5,$id);}catch(AuthorizationDenied $e){$scopeDenied=true;}if(!$scopeDenied)throw new RuntimeException('Wrong-scope actor read scholarship detail.');
$selfPublishDenied=false;try{$service->publish(1,$id);}catch(AuthorizationDenied $e){$selfPublishDenied=true;}if(!$selfPublishDenied)throw new RuntimeException('Scholarship author self-published.');
$service->publish(2,$id);
$public=$service->publicList(['period'=>'active']);
if($public['total']!==1||$public['items'][0]['slug']!=='beasiswa-unggulan'||$public['items'][0]['status']!=='PUBLISHED'||$public['items'][0]['scholarship_state']!=='UPCOMING')throw new RuntimeException('Public active scholarship list failed.');
$publicDetail=$service->publicBySlug('beasiswa-unggulan');
if($publicDetail['status']!=='PUBLISHED'||$publicDetail['scholarship_state']!=='UPCOMING'||$publicDetail['provider_name']!=='Penyedia Resmi Terverifikasi'||$publicDetail['seo_title']!==$updated['seo_title']||$publicDetail['seo_description']!==$updated['seo_description'])throw new RuntimeException('Public scholarship detail failed.');

$past=$base;$past['slug']='beasiswa-lampau';$past['title']='Beasiswa Lampau';$past['opening_date']=$today->modify('-30 days')->format('Y-m-d');$past['closing_date']=$today->modify('-2 days')->format('Y-m-d');$pastId=$service->createDraft(1,$past);$service->publish(2,$pastId);
$undated=$base;$undated['slug']='beasiswa-tanggal-belum-ada';$undated['title']='Beasiswa Tanggal Belum Ada';$undated['opening_date']=null;$undated['closing_date']=null;$undatedId=$service->createDraft(1,$undated);$service->publish(2,$undatedId);
$open=$base;$open['slug']='beasiswa-sedang-dibuka';$open['title']='Beasiswa Sedang Dibuka';$open['opening_date']=$today->modify('-2 days')->format('Y-m-d');$open['closing_date']=$today->modify('+3 days')->format('Y-m-d');$openId=$service->createDraft(1,$open);$service->publish(2,$openId);
$closed=$service->publicList(['period'=>'closed']);if($closed['total']!==1||$closed['items'][0]['scholarship_state']!=='CLOSED')throw new RuntimeException('Closed scholarship archive failed.');
$all=$service->publicList(['period'=>'all']);if($all['total']!==4)throw new RuntimeException('All scholarship period listing failed.');
$allStates=array_column($all['items'],'scholarship_state');if(!in_array('OPEN',$allStates,true)||!in_array('DATE_NOT_PUBLISHED',$allStates,true))throw new RuntimeException('Derived OPEN/DATE_NOT_PUBLISHED states failed.');

$expired=$base;$expired['slug']='beasiswa-kedaluwarsa';$expired['title']='Beasiswa Kedaluwarsa';$expired['valid_until']=$today->modify('-1 day')->format('Y-m-d').' 00:00:00';$expiredId=$service->createDraft(1,$expired);$expiryDenied=false;try{$service->publish(2,$expiredId);}catch(CmsPageValidation $e){$expiryDenied=true;}if(!$expiryDenied)throw new RuntimeException('Expired scholarship draft was published.');

$history=$pdo->prepare('SELECT r.version_no,r.status_snapshot,r.seo_title_snapshot,r.seo_description_snapshot,s.provider_name,s.source_verified_at FROM cms_content_revision r JOIN cms_scholarship_revision s ON s.content_revision_id=r.id WHERE r.page_id=:id ORDER BY r.version_no');$history->execute(['id'=>$id]);$revisions=$history->fetchAll();
if(count($revisions)!==3||$revisions[0]['provider_name']!=='Penyedia Resmi'||$revisions[1]['provider_name']!=='Penyedia Resmi Terverifikasi'||$revisions[2]['status_snapshot']!=='PUBLISHED'||$revisions[0]['seo_title_snapshot']!=='SEO Beasiswa awal'||$revisions[1]['seo_title_snapshot']!=='SEO Beasiswa diperbarui'||$revisions[2]['seo_description_snapshot']!=='Deskripsi beasiswa diperbarui')throw new RuntimeException('Scholarship revision snapshots are inconsistent.');
putenv('PUBLIC_CANONICAL_ORIGIN=https://canonical.example.edu');
$publicController=new CmsScholarshipPublicController($service);
$html=$publicController->handle(new HttpRequest('GET','/beasiswa/beasiswa-unggulan'));
if($html->status!==200||!str_contains($html->body,'Beasiswa Unggulan')||!str_contains($html->body,'&lt;script&gt;')||str_contains($html->body,'<script>')||!str_contains($html->body,'rel="noopener noreferrer"')||!str_contains($html->body,'<title>SEO Beasiswa diperbarui | SIMKAMA UNBAN</title>')||!str_contains($html->body,'name="description" content="Deskripsi beasiswa diperbarui"')||!str_contains($html->body,'href="https://canonical.example.edu/beasiswa/beasiswa-unggulan"'))throw new RuntimeException('Public scholarship detail rendering or escaping failed.');
$listHtml=$publicController->handle(new HttpRequest('GET','/beasiswa',[],[],'',['period'=>'active']));
if($listHtml->status!==200||!str_contains($listHtml->body,'Beasiswa Unggulan'))throw new RuntimeException('Public scholarship listing route failed.');
$missing=$publicController->handle(new HttpRequest('GET','/beasiswa/not-published'));
if($missing->status!==404)throw new RuntimeException('Missing scholarship route did not return generic 404.');
$audit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code LIKE 'CMS_SCHOLARSHIP_%'")->fetchColumn();
if($audit!==10)throw new RuntimeException('Scholarship lifecycle audit count mismatch: '.$audit);
echo "CMS-008 MySQL scholarship integration: migration idempotence, no role grants, least privilege, exact-scope RBAC, lifecycle, immutable type, revisions, expiry, HTTPS source, verification date, derived status and safe public listing PASS.\n";
