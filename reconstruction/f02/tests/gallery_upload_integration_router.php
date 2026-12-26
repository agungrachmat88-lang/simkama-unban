<?php
declare(strict_types=1);

$root=dirname(__DIR__,3);
require_once $root.'/reconstruction/rb03-28/bootstrap.php';
require_once $root.'/reconstruction/f02/src/GalleryMediaSafety.php';


$host=getenv('DB_HOST')?:'127.0.0.1';
$name=getenv('DB_NAME')?:'simkama_f02_test';
$user=getenv('DB_USER')?:'root';
$pass=getenv('DB_PASSWORD')?:'root';
$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false
]);
$request=\Simkama\Http\HttpRequest::fromGlobals();
$storage=(string)(getenv('GALLERY_PRIVATE_STORAGE')?:'');
$origin=(string)(getenv('APP_ORIGIN')?:'https://simkama.test');
$key=(string)(getenv('LOGIN_FINGERPRINT_KEY')?:str_repeat('k',64));
$clam=(string)(getenv('GALLERY_CLAMD_SOCKET')?:'');

if($request->method==='GET'&&$request->path==='/test/ready'){
 \Simkama\Http\HttpResponse::json(200,['ready'=>true])->send();
}
if($request->method==='GET'&&$request->path==='/test/stats'){
 $count=(int)$pdo->query("SELECT COUNT(*) FROM dokumen_lampiran WHERE owner_type='GALERI_FOTO'")->fetchColumn();
 $files=0;
 if($storage!==''&&is_dir($storage))foreach(scandir($storage)?:[] as $entry)if($entry!=='.'&&$entry!=='..'&&is_file($storage.DIRECTORY_SEPARATOR.$entry))$files++;
 \Simkama\Http\HttpResponse::json(200,['document_count'=>$count,'private_file_count'=>$files])->send();
}
if($request->method==='GET'&&$request->path==='/test/session'){
 $userId=(int)($request->query['user_id']??0);
 $tokens=(new \Simkama\Security\SessionManager($pdo,new \Simkama\Security\AuditLogger($pdo)))->create($userId,'127.0.0.1');
 \Simkama\Http\HttpResponse::json(200,$tokens)->send();
}
if($request->method==='GET'&&$request->path==='/test/png'){
 if(!function_exists('imagecreatetruecolor')||!function_exists('imagepng'))\Simkama\Http\HttpResponse::json(503,['error'=>'gd_unavailable'])->send();
 $image=imagecreatetruecolor(2,2);
 imagefilledrectangle($image,0,0,1,1,imagecolorallocate($image,35,95,170));
 ob_start();imagepng($image);$bytes=(string)ob_get_clean();imagedestroy($image);
 header('Content-Type: image/png');header('Content-Length: '.strlen($bytes));echo $bytes;exit;
}
if($request->method==='GET'&&$request->path==='/test/verify'){
 $id=(int)($request->query['photo_id']??0);
 $q=$pdo->prepare("SELECT f.public_id,f.publication_status,d.classification,d.scan_status,d.mime_type,d.size_bytes,d.checksum_sha256,d.storage_key
  FROM galeri_foto f JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id WHERE f.id=:id AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id");
 $q->execute(['id'=>$id]);$row=$q->fetch(PDO::FETCH_ASSOC);
 if(!$row)\Simkama\Http\HttpResponse::json(404,['error'=>'not_found'])->send();
 $rootPath=realpath($storage);$docRoot=isset($_SERVER['DOCUMENT_ROOT'])?realpath((string)$_SERVER['DOCUMENT_ROOT']):false;
 $path=$rootPath!==false?realpath($rootPath.DIRECTORY_SEPARATOR.(string)$row['storage_key']):false;
 $exists=$path!==false&&is_file($path)&&is_readable($path);
 $hash=$exists?hash_file('sha256',$path):false;
 $mode=$exists?(fileperms($path)&0777):0;
 $outside=$exists&&$docRoot!==false&&!str_starts_with($path,$docRoot.DIRECTORY_SEPARATOR);
 \Simkama\Http\HttpResponse::json(200,[
  'public_id'=>$row['public_id'],'publication_status'=>$row['publication_status'],
  'classification'=>$row['classification'],'scan_status'=>$row['scan_status'],
  'mime_type'=>$row['mime_type'],'size_bytes'=>(int)$row['size_bytes'],
  'file_exists'=>$exists,'outside_webroot'=>$outside,'mode'=>$mode,
  'checksum_valid'=>is_string($hash)&&hash_equals((string)$row['checksum_sha256'],$hash),
  'scan_clean_events'=>(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE actor_user_id=2 AND event_code='GALLERY_MEDIA_SCAN_CLEAN'")->fetchColumn()
 ])->send();
}
if(str_starts_with($request->path,'/api/v1/cms/gallery')){
 $controller=new \Simkama\F02\GalleryAdminController($pdo,$origin,$key,$storage,$clam);
 $controller->handle($request)->send();
}
if($request->path==='/api/v1/public/gallery'||$request->path==='/galeri'||str_starts_with($request->path,'/galeri/')||preg_match('#^/media/galeri/[a-f0-9]{32}$#D',$request->path)){
 $service=new \Simkama\F02\GalleryService($pdo,new \Simkama\Security\AuditLogger($pdo));
 $controller=new \Simkama\F02\GalleryPublicController(
  static fn(array $filters):array=>$service->publicList($filters),
  static fn(string $slug):?array=>$service->publicDetail($slug),
  static fn(string $id):?array=>$service->resolvePublicImage($id,$storage)
 );
 $controller->handle($request)->send();
}
\Simkama\Http\HttpResponse::json(404,['error'=>'not_found'])->send();
