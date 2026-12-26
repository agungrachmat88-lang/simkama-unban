<?php
declare(strict_types=1);

require_once __DIR__.'/../../rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../rb03-16/src/AuditLogger.php';
require_once __DIR__.'/../../rb03-16/src/AuthorizationService.php';
require_once __DIR__.'/../src/GalleryPermissionGuard.php';
require_once __DIR__.'/../src/GalleryMediaSafety.php';
require_once __DIR__.'/../src/GalleryUploadService.php';
require_once __DIR__.'/../src/GalleryAdminService.php';
require_once __DIR__.'/../src/GalleryService.php';

use Simkama\F02\GalleryService;
use Simkama\F02\GalleryAdminService;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;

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
$insertDoc->execute(['owner'=>0,'hash'=>$hash,'scan'=>'CLEAN']);$docClean=(int)$pdo->lastInsertId();
$insertDoc->execute(['owner'=>0,'hash'=>$hash,'scan'=>'PENDING']);$docPending=(int)$pdo->lastInsertId();
$pdo->exec("INSERT INTO dokumen_lampiran(owner_type,owner_id,original_name,storage_key,mime_type,size_bytes,checksum_sha256,classification,scan_status,uploaded_by_user_id) VALUES ('GALERI_FOTO',0,'internal.webp','".str_repeat('d',48).".webp','image/webp',4,'".$hash."','INTERNAL','CLEAN',1)");
$docInternal=(int)$pdo->lastInsertId();
$insertPhoto=$pdo->prepare("INSERT INTO galeri_foto(public_id,slug,kategori_id,dokumen_lampiran_id,judul,tanggal_kegiatan,deskripsi,alt_text,publication_status,sort_order,published_at,unpublished_at,created_by_user_id,updated_by_user_id,created_at,updated_at) VALUES (:public,:slug,:category,:doc,:title,'2026-12-20','Deskripsi kegiatan','Mahasiswa mengikuti kegiatan kampus','PUBLISHED',:sort,UTC_TIMESTAMP(),NULL,1,1,UTC_TIMESTAMP(),UTC_TIMESTAMP())");
$insertPhoto->execute(['public'=>str_repeat('b',32),'slug'=>'kegiatan-kampus-2026','category'=>$category,'doc'=>$docClean,'title'=>'Kegiatan Kampus 2026','sort'=>1]);
$photoId=(int)$pdo->lastInsertId();
$pdo->prepare("UPDATE dokumen_lampiran SET owner_id=:id WHERE id=:doc")->execute(['id'=>$photoId,'doc'=>$docClean]);
$insertPhoto->execute(['public'=>str_repeat('c',32),'slug'=>'foto-pending-scan','category'=>$category,'doc'=>$docPending,'title'=>'Tidak boleh tampil','sort'=>2]);
$pendingId=(int)$pdo->lastInsertId();
$pdo->prepare("UPDATE dokumen_lampiran SET owner_id=:id WHERE id=:doc")->execute(['id'=>$pendingId,'doc'=>$docPending]);
$insertPhoto->execute(['public'=>str_repeat('d',32),'slug'=>'foto-internal','category'=>$category,'doc'=>$docInternal,'title'=>'Tidak untuk publik','sort'=>3]);
$internalId=(int)$pdo->lastInsertId();
$pdo->prepare("UPDATE dokumen_lampiran SET owner_id=:id WHERE id=:doc")->execute(['id'=>$internalId,'doc'=>$docInternal]);

// Isolated test grants only: Super Admin and another role both have permission rows,
// but only Super Admin with exact active GLOBAL_TECHNICAL scope may administer gallery.
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) SELECT 1,id FROM iam_permission");
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) SELECT 2,id FROM iam_permission");
$pdo->exec("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES (2,1,UTC_TIMESTAMP(),'ACTIVE',2),(3,2,UTC_TIMESTAMP(),'ACTIVE',2),(4,1,UTC_TIMESTAMP(),'ACTIVE',2),(5,1,UTC_TIMESTAMP(),'ACTIVE',2),(5,2,UTC_TIMESTAMP(),'ACTIVE',2)");
$assignmentRows=$pdo->query("SELECT a.id,a.user_id,r.kode_peran FROM iam_penugasan_peran a JOIN iam_peran r ON r.id=a.role_id ORDER BY a.id")->fetchAll(PDO::FETCH_ASSOC);
$assignmentIds=[];
foreach($assignmentRows as $row)$assignmentIds[$row['user_id'].'|'.$row['kode_peran']]=(int)$row['id'];
foreach([2=>'SUPER_ADMIN',3=>'OPERATOR_ORMAWA',5=>'OPERATOR_ORMAWA'] as $userId=>$roleCode){
    $pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES (:id,'GLOBAL_TECHNICAL','GLOBAL_TECHNICAL',1,UTC_TIMESTAMP())")->execute(['id'=>$assignmentIds[$userId.'|'.$roleCode]]);
}

$service=new GalleryService($pdo,new AuditLogger($pdo));
$admin=GalleryAdminService::fromPdo($pdo);
// Storage boundary matrix: unknown webroot, filesystem root, webroot descendants and weak permissions all fail closed.
$privateRoot=sys_get_temp_dir().'/simkama-gallery-private-'.bin2hex(random_bytes(6));
if(!mkdir($privateRoot,0700,true))throw new RuntimeException('Cannot create private-root test fixture.');
$mediaKey=str_repeat('e',48).'.webp';
$mediaBytes='private-gallery-fixture';
file_put_contents($privateRoot.DIRECTORY_SEPARATOR.$mediaKey,$mediaBytes);
$pdo->prepare("UPDATE dokumen_lampiran SET storage_key=:key,size_bytes=:size,checksum_sha256=:hash WHERE id=:id")->execute(['key'=>$mediaKey,'size'=>strlen($mediaBytes),'hash'=>hash('sha256',$mediaBytes),'id'=>$docClean]);
$originalDocumentRoot=$_SERVER['DOCUMENT_ROOT']??null;
$uploadForRoot=static fn(string $path): \Simkama\F02\GalleryUploadService => new \Simkama\F02\GalleryUploadService($pdo,new AuditLogger($pdo),new \Simkama\F02\GalleryImageValidator(),new \Simkama\F02\ClamAvInstreamScanner('unix:///nonexistent/simkama-clamd.sock',1),$path);
$invokeRoot=static function(\Simkama\F02\GalleryUploadService $upload): string {
    $method=new ReflectionMethod($upload,'preparePrivateRoot');$method->setAccessible(true);
    return (string)$method->invoke($upload);
};
unset($_SERVER['DOCUMENT_ROOT']);
if($service->resolvePublicImage(str_repeat('b',32),$privateRoot)!==null)throw new RuntimeException('Public media resolution did not fail closed when DOCUMENT_ROOT was unavailable.');
if($admin->resolvePreviewImage(2,$photoId,$privateRoot)!==null)throw new RuntimeException('Admin preview did not fail closed when DOCUMENT_ROOT was unavailable.');
$missingRootRejected=false;try{$invokeRoot($uploadForRoot($privateRoot));}catch(ReflectionException|RuntimeException $e){$missingRootRejected=true;}
if(!$missingRootRejected)throw new RuntimeException('Upload storage preparation did not fail closed when DOCUMENT_ROOT was unavailable.');
$uploadErrorRejected=false;
try{$uploadForRoot($privateRoot)->upload(['error'=>UPLOAD_ERR_PARTIAL,'tmp_name'=>'','name'=>'partial.png'],2,$category,'Partial upload','2026-12-20','','Alt');}catch(RuntimeException $e){$uploadErrorRejected=true;}
if(!$uploadErrorRejected)throw new RuntimeException('Upload service accepted a PHP upload error other than UPLOAD_ERR_OK.');

$docRootFixture=sys_get_temp_dir().'/simkama-gallery-webroot-'.bin2hex(random_bytes(6));
if(!mkdir($docRootFixture,0700,true))throw new RuntimeException('Cannot create document-root fixture.');
$_SERVER['DOCUMENT_ROOT']=$docRootFixture;
$resolved=$service->resolvePublicImage(str_repeat('b',32),$privateRoot);
if(!is_array($resolved)||$resolved['path']!==$privateRoot.DIRECTORY_SEPARATOR.$mediaKey)throw new RuntimeException('Valid owner-only private storage outside document root was not resolvable.');
$previewResolved=$admin->resolvePreviewImage(2,$photoId,$privateRoot);
if(!is_array($previewResolved)||$previewResolved['path']!==$privateRoot.DIRECTORY_SEPARATOR.$mediaKey)throw new RuntimeException('Valid owner-only private preview storage was not resolvable.');

$insideRoot=$docRootFixture.'/nested-private';
if(!mkdir($insideRoot,0700,true))throw new RuntimeException('Cannot create nested storage fixture.');
file_put_contents($insideRoot.DIRECTORY_SEPARATOR.$mediaKey,$mediaBytes);
if($service->resolvePublicImage(str_repeat('b',32),$insideRoot)!==null)throw new RuntimeException('Public resolver accepted storage beneath DOCUMENT_ROOT.');
if($admin->resolvePreviewImage(2,$photoId,$insideRoot)!==null)throw new RuntimeException('Admin preview accepted storage beneath DOCUMENT_ROOT.');
$insideRejected=false;try{$invokeRoot($uploadForRoot($insideRoot));}catch(ReflectionException|RuntimeException $e){$insideRejected=true;}
if(!$insideRejected)throw new RuntimeException('Upload storage preparation accepted a directory beneath DOCUMENT_ROOT.');

$insecureRoot=sys_get_temp_dir().'/simkama-gallery-insecure-'.bin2hex(random_bytes(6));
if(!mkdir($insecureRoot,0755,true))throw new RuntimeException('Cannot create insecure storage fixture.');
file_put_contents($insecureRoot.DIRECTORY_SEPARATOR.$mediaKey,$mediaBytes);
if($service->resolvePublicImage(str_repeat('b',32),$insecureRoot)!==null)throw new RuntimeException('Public resolver accepted group/world-accessible storage.');
if($admin->resolvePreviewImage(2,$photoId,$insecureRoot)!==null)throw new RuntimeException('Admin preview accepted group/world-accessible storage.');
$insecureRejected=false;try{$invokeRoot($uploadForRoot($insecureRoot));}catch(ReflectionException|RuntimeException $e){$insecureRejected=true;}
if(!$insecureRejected)throw new RuntimeException('Upload storage preparation accepted weak directory permissions.');
if((fileperms($insecureRoot)&0077)!==0055)throw new RuntimeException('Upload preparation changed permissions on a pre-existing insecure directory.');
$symlinkRoot=sys_get_temp_dir().'/simkama-gallery-symlink-'.bin2hex(random_bytes(6));
if(!symlink($privateRoot,$symlinkRoot))throw new RuntimeException('Cannot create private-storage symlink fixture.');
if($service->resolvePublicImage(str_repeat('b',32),$symlinkRoot)!==null)throw new RuntimeException('Public resolver accepted a symlinked private storage root.');
if($service->resolvePublicImage(str_repeat('b',32),$symlinkRoot.DIRECTORY_SEPARATOR)!==null)throw new RuntimeException('Public resolver accepted a trailing-slash symlinked private storage root.');
if($admin->resolvePreviewImage(2,$photoId,$symlinkRoot)!==null)throw new RuntimeException('Admin preview accepted a symlinked private storage root.');
$symlinkRejected=false;try{$invokeRoot($uploadForRoot($symlinkRoot));}catch(ReflectionException|RuntimeException $e){$symlinkRejected=true;}
if(!$symlinkRejected)throw new RuntimeException('Upload storage preparation accepted a symlinked private storage root.');
@unlink($symlinkRoot);
$filesystemRootRejected=false;try{$invokeRoot($uploadForRoot(DIRECTORY_SEPARATOR));}catch(ReflectionException|RuntimeException $e){$filesystemRootRejected=true;}
if(!$filesystemRootRejected)throw new RuntimeException('Upload storage preparation accepted filesystem root.');

if($originalDocumentRoot!==null)$_SERVER['DOCUMENT_ROOT']=$originalDocumentRoot;else unset($_SERVER['DOCUMENT_ROOT']);
@unlink($privateRoot.DIRECTORY_SEPARATOR.$mediaKey);@rmdir($privateRoot);
@unlink($insideRoot.DIRECTORY_SEPARATOR.$mediaKey);@rmdir($insideRoot);@rmdir($docRootFixture);
@unlink($insecureRoot.DIRECTORY_SEPARATOR.$mediaKey);@rmdir($insecureRoot);
$pdo->prepare("UPDATE dokumen_lampiran SET storage_key=:key,size_bytes=4,checksum_sha256=:hash WHERE id=:id")->execute(['key'=>str_repeat('a',48).'.webp','hash'=>hash('sha256','test'),'id'=>$docClean]);

$list=$service->publicList();
if(count($list['items'])!==1||$list['items'][0]['slug']!=='kegiatan-kampus-2026')throw new RuntimeException('Published gallery projection did not fail closed for pending scan.');
if($service->publicDetail('foto-pending-scan')!==null)throw new RuntimeException('Pending scan detail was exposed.');
if($service->publicDetail('foto-internal')!==null)throw new RuntimeException('Internal gallery media was exposed.');
$pdo->prepare("UPDATE dokumen_lampiran SET storage_key='../etc/passwd' WHERE id=:id")->execute(['id'=>$docClean]);
if($service->resolvePublicImage(str_repeat('b',32),sys_get_temp_dir())!==null)throw new RuntimeException('Path traversal media key was accepted.');
$pdo->prepare("UPDATE dokumen_lampiran SET storage_key=:key WHERE id=:id")->execute(['key'=>str_repeat('a',48).'.webp','id'=>$docClean]);

foreach([1,3,4,5] as $deniedUser){
    $denied=false;try{$admin->listCategories($deniedUser);}catch(AuthorizationDenied $e){$denied=true;}
    if(!$denied)throw new RuntimeException('Gallery admin access was granted to a user without the exact Super Admin role and active GLOBAL_TECHNICAL scope.');
}
$catId=$admin->saveCategory(2,['nama'=>'Workshop','slug'=>'workshop','status'=>'ACTIVE']);
if($catId<1)throw new RuntimeException('Super Admin category create failed.');
$admin->updatePhoto(2,$photoId,['judul'=>'Judul diperbarui','tanggal_kegiatan'=>'2026-12-20','kategori_id'=>$category,'deskripsi'=>'Deskripsi diperbarui','alt_text'=>'Foto kegiatan mahasiswa']);
$preview=$admin->preview(2,$photoId);if($preview['judul']!=='Judul diperbarui')throw new RuntimeException('Gallery preview did not return updated metadata.');
if($preview['deskripsi']!=='Deskripsi diperbarui')throw new RuntimeException('Gallery edit projection lost the existing description.');
$inactiveCategory=$admin->saveCategory(2,['nama'=>'Arsip','slug'=>'arsip','status'=>'INACTIVE']);
$inactiveRejected=false;try{$admin->updatePhoto(2,$photoId,['judul'=>'Invalid category','tanggal_kegiatan'=>'2026-12-20','kategori_id'=>$inactiveCategory,'deskripsi'=>'','alt_text'=>'Foto kegiatan mahasiswa']);}catch(RuntimeException $e){$inactiveRejected=true;}
if(!$inactiveRejected)throw new RuntimeException('Gallery photo was allowed to reference an inactive category.');
$admin->reorder(2,[$pendingId,$photoId,$internalId]);
$admin->reorder(2,[$pendingId,$photoId,$internalId]);
$service->setPublicationStatus($photoId,2,'UNPUBLISHED','Test withdrawal');
$admin->deletePhoto(2,$photoId);
$activeAfterDelete=$admin->listPhotos(2,['status'=>'']);
$deletedAfterDelete=$admin->listPhotos(2,['status'=>'DELETED']);
// GalleryAdminService::listPhotos returns a plain row list; the HTTP controller exposes that same list.
$activeIds=array_map(static fn(array $p):int=>(int)$p['id'],$activeAfterDelete);
$deletedIds=array_map(static fn(array $p):int=>(int)$p['id'],$deletedAfterDelete);
if(in_array($photoId,$activeIds,true))throw new RuntimeException('Default admin list must exclude logically deleted gallery photos.');
if(!in_array($photoId,$deletedIds,true))throw new RuntimeException('Deleted gallery photos must remain visible under the explicit DELETED filter.');
$partialOrderRejected=false;
try{$admin->reorder(2,[$pendingId]);}catch(RuntimeException $e){$partialOrderRejected=true;}
if(!$partialOrderRejected)throw new RuntimeException('Partial gallery reorder must be rejected to prevent duplicate or inconsistent sort positions.');
if($service->publicDetail('kegiatan-kampus-2026')!==null)throw new RuntimeException('Unpublished gallery photo remained public.');
$classification=$pdo->query("SELECT d.classification FROM dokumen_lampiran d WHERE d.id=".(int)$docClean)->fetchColumn();
if($classification!=='INTERNAL')throw new RuntimeException('Unpublished gallery media remained classified as PUBLIC.');
$history=(int)$pdo->query("SELECT COUNT(*) FROM workflow_riwayat_status WHERE object_type='GALERI_FOTO'")->fetchColumn();
$audit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='GALLERY_PUBLICATION_CHANGED'")->fetchColumn();
$deletedAudit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='GALLERY_PHOTO_DELETED'")->fetchColumn();
$previewAudit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code IN ('GALLERY_PHOTO_PREVIEWED','GALLERY_MEDIA_PREVIEWED')")->fetchColumn();
if($history!==2||$audit!==1||$deletedAudit!==1||$previewAudit<1)throw new RuntimeException('Gallery lifecycle, preview audit or history not recorded.');
echo "F02-P05 gallery MySQL published-only, Super Admin role, exact scope, CRUD, preview, reorder and audit tests PASS\n";
