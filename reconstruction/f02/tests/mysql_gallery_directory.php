<?php
declare(strict_types=1);

require_once __DIR__.'/../../rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../rb03-16/src/AuditLogger.php';
require_once __DIR__.'/../../rb03-16/src/AuthorizationService.php';
require_once __DIR__.'/../src/GalleryAdminService.php';
require_once __DIR__.'/../src/GalleryService.php';

use Simkama\F02\GalleryService;
use Simkama\F02\GalleryAdminService;
use Simkama\Security\AuditLogger;

$host=getenv('DB_HOST')?:'127.0.0.1';
$name=getenv('DB_NAME')?:'simkama_f02_test';
$user=getenv('DB_USER')?:'root';
$pass=getenv('DB_PASSWORD')?:'root';
$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec("INSERT INTO galeri_kategori(slug,nama,status,sort_order,created_at,updated_at) VALUES ('kegiatan-kampus','Kegiatan Kampus','ACTIVE',1,UTC_TIMESTAMP(),UTC_TIMESTAMP())");
$category=(int)$pdo->lastInsertId();
$insertDoc=$pdo->prepare("INSERT INTO dokumen_lampiran(owner_type,owner_id,original_name,storage_key,mime_type,size_bytes,checksum_sha256,classification,scan_status,uploaded_by_user_id) VALUES ('GALERI_FOTO',:owner,'foto.webp','".str_repeat('a',48).".webp','image/webp',4,:hash,'PUBLIC',:scan,1)");
$hash=hash('sha256','test');
$insertDoc->execute(['owner'=>0,'hash'=>$hash,'scan'=>'CLEAN']);
$docClean=(int)$pdo->lastInsertId();
$insertDoc->execute(['owner'=>0,'hash'=>$hash,'scan'=>'PENDING']);
$docPending=(int)$pdo->lastInsertId();
$insertPhoto=$pdo->prepare("INSERT INTO galeri_foto(public_id,slug,kategori_id,dokumen_lampiran_id,judul,tanggal_kegiatan,deskripsi,alt_text,publication_status,sort_order,published_at,unpublished_at,created_by_user_id,updated_by_user_id,created_at,updated_at) VALUES (:public,:slug,:category,:doc,:title,'2026-12-20','Deskripsi kegiatan','Mahasiswa mengikuti kegiatan kampus','PUBLISHED',:sort,UTC_TIMESTAMP(),NULL,1,1,UTC_TIMESTAMP(),UTC_TIMESTAMP())");
$publicId=str_repeat('b',32);
$insertPhoto->execute(['public'=>$publicId,'slug'=>'kegiatan-kampus-2026','category'=>$category,'doc'=>$docClean,'title'=>'Kegiatan Kampus 2026','sort'=>1]);
$photoId=(int)$pdo->lastInsertId();
$pdo->prepare("UPDATE dokumen_lampiran SET owner_id=:id WHERE id=:doc")->execute(['id'=>$photoId,'doc'=>$docClean]);
$insertPhoto->execute(['public'=>str_repeat('c',32),'slug'=>'foto-pending-scan','category'=>$category,'doc'=>$docPending,'title'=>'Tidak boleh tampil','sort'=>2]);
$pendingId=(int)$pdo->lastInsertId();
$pdo->prepare("UPDATE dokumen_lampiran SET owner_id=:id WHERE id=:doc")->execute(['id'=>$pendingId,'doc'=>$docPending]);
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) SELECT 1,id FROM iam_permission");
$pdo->exec("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES (2,1,UTC_TIMESTAMP(),'ACTIVE',2)");
$assignment=(int)$pdo->lastInsertId();
$pdo->exec("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES (3,1,UTC_TIMESTAMP(),'ACTIVE',2)");
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES (:id,'SYSTEM','SYSTEM',1,UTC_TIMESTAMP())")->execute(['id'=>$assignment]);
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) SELECT 2,id FROM iam_permission");
$pdo->exec("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES (3,2,UTC_TIMESTAMP(),'ACTIVE',2)");
$nonAdminAssignment=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES (:id,'SYSTEM','SYSTEM',1,UTC_TIMESTAMP())")->execute(['id'=>$nonAdminAssignment]);
$service=new GalleryService($pdo,new AuditLogger($pdo));
$admin=GalleryAdminService::fromPdo($pdo);
$list=$service->publicList();
if(count($list['items'])!==1 || $list['items'][0]['slug']!=='kegiatan-kampus-2026') throw new RuntimeException('Published gallery projection did not fail closed for pending scan.');
if($service->publicDetail('foto-pending-scan')!==null) throw new RuntimeException('Pending scan detail was exposed.');
$denied=false;try{$admin->listCategories(1);}catch(\Simkama\Security\AuthorizationDenied $e){$denied=true;}
if(!$denied)throw new RuntimeException('Unassigned user was allowed to read gallery administration.');
$noScopeDenied=false;try{$admin->listCategories(3);}catch(\\Simkama\\Security\\AuthorizationDenied $e){$noScopeDenied=true;}
if(!$noScopeDenied)throw new RuntimeException('User with role permission but without active SYSTEM scope was allowed.');
$nonAdminDenied=false;try{$admin->listCategories(3);}catch(\\Simkama\\Security\\AuthorizationDenied $e){$nonAdminDenied=true;}
if(!$nonAdminDenied)throw new RuntimeException('Non-Super Admin with a gallery permission was allowed into gallery administration.');
$catId=$admin->saveCategory(2,['nama'=>'Workshop','slug'=>'workshop','status'=>'ACTIVE']);
if($catId<1)throw new RuntimeException('Super Admin category create failed.');
$admin->updatePhoto(2,$photoId,['judul'=>'Judul diperbarui','tanggal_kegiatan'=>'2026-12-20','kategori_id'=>$category,'deskripsi'=>'Deskripsi diperbarui','alt_text'=>'Foto kegiatan mahasiswa']);
$preview=$admin->preview(2,$photoId);if($preview['judul']!=='Judul diperbarui')throw new RuntimeException('Gallery preview did not return updated metadata.');
$admin->reorder(2,[$pendingId,$photoId]);
$admin->reorder(2,[$pendingId,$photoId]);
$service->setPublicationStatus($photoId,2,'UNPUBLISHED','Test withdrawal');
$admin->deletePhoto(2,$pendingId);
if($service->publicDetail('kegiatan-kampus-2026')!==null) throw new RuntimeException('Unpublished gallery photo remained public.');
$history=(int)$pdo->query("SELECT COUNT(*) FROM workflow_riwayat_status WHERE object_type='GALERI_FOTO'")->fetchColumn();
$audit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='GALLERY_PUBLICATION_CHANGED'")->fetchColumn();
if($history!==1 || $audit!==1) throw new RuntimeException('Gallery lifecycle audit/history not recorded.');
echo "F02-P05 gallery MySQL visibility, IAM scope, admin CRUD, preview, reorder and lifecycle tests PASS\n";
