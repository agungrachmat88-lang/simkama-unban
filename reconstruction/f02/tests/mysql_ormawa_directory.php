<?php
declare(strict_types=1);

require_once __DIR__ . '/../../rb03-28/bootstrap.php';
// Explicitly load the P03 service in this isolated integration test. The
// production bootstrap remains the application autoload authority.
require_once __DIR__ . '/../src/OrmawaDirectoryService.php';

use Simkama\F02\OrmawaDirectoryService;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_f02_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('INSERT IGNORE INTO iam_pengguna(id) VALUES(1),(2),(3)');
$pdo->exec("INSERT INTO ormawa_organisasi(id,kode_organisasi,nama,jenis,status_organisasi) VALUES
 (10,'ORG-CI-A','Fixture Organisasi Aktif','Organisasi','AKTIF'),
 (11,'ORG-CI-I','Fixture Organisasi Nonaktif','Organisasi','NONAKTIF'),
 (12,'ORG-CI-D','Fixture Organisasi Draft','Organisasi','AKTIF')");
$pdo->exec("INSERT INTO ormawa_ukm(id,kode_ukm,nama,bidang,status_ukm,organisasi_id) VALUES
 (20,'UKM-CI-A','Fixture UKM Aktif','Seni','AKTIF',10),
 (21,'UKM-CI-E','Fixture UKM Expired','Seni','AKTIF',10)");
$now=gmdate('Y-m-d H:i:s');
$insert=$pdo->prepare("INSERT INTO ormawa_public_profile(organisasi_id,ukm_id,public_summary,public_description,verification_status,disclosure_approved,publication_status,verified_by_user_id,verified_at,disclosure_approved_by_user_id,disclosure_approved_at,published_by_user_id,published_at,valid_until,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$insert->execute([10,null,'Ringkasan uji CI','Deskripsi uji CI','VERIFIED',1,'PUBLISHED',1,$now,2,$now,3,$now,null,$now,$now]);
$insert->execute([11,null,'Nonaktif tidak boleh tampil','Uji status nonaktif','VERIFIED',1,'PUBLISHED',1,$now,2,$now,3,$now,null,$now,$now]);
$insert->execute([null,20,'Ringkasan UKM uji','Deskripsi UKM uji','VERIFIED',1,'PUBLISHED',1,$now,2,$now,3,$now,null,$now,$now]);
$insert->execute([12,null,'Draft tidak tampil','Draft uji','PENDING',0,'DRAFT',null,null,null,null,null,null,null,$now,$now]);
$insert->execute([null,21,'Expired tidak tampil','Expired uji','VERIFIED',1,'PUBLISHED',1,$now,2,$now,3,'2020-01-01 00:00:00',$now,$now,$now]);
$service=new OrmawaDirectoryService($pdo);
$all=$service->publicList();
if($all['total']!==2)throw new RuntimeException('Directory must expose only active, verified, disclosure-approved, currently published profiles.');
$org=$service->publicList(['type'=>'ORMAWA']);
if($org['total']!==1||$org['items'][0]['entity_code']!=='ORG-CI-A')throw new RuntimeException('ORMAWA type filter exposed incorrect records.');
$ukm=$service->publicList(['type'=>'UKM']);
if($ukm['total']!==1||$ukm['items'][0]['entity_code']!=='UKM-CI-A')throw new RuntimeException('UKM type filter failed.');
$search=$service->publicList(['search'=>'Fixture UKM']);
if($search['total']!==1||$search['items'][0]['entity_type']!=='UKM')throw new RuntimeException('Published-only search failed.');
$detail=$service->publicDetail('UKM','UKM-CI-A');
if(!$detail||$detail['name']!=='Fixture UKM Aktif'||$detail['description']!=='Deskripsi UKM uji')throw new RuntimeException('Public detail read failed.');
if($service->publicDetail('ORMAWA','ORG-CI-I')!==null)throw new RuntimeException('Inactive organization detail must be hidden.');
if($service->publicDetail('ORMAWA','ORG-CI-A')===null)throw new RuntimeException('Published organization detail missing.');
$invalid=false;try{$service->publicList(['type'=>'PRIVATE']);}catch(InvalidArgumentException $e){$invalid=true;}if(!$invalid)throw new RuntimeException('Unsupported directory type accepted.');
$invalid=false;try{$service->publicList(['page'=>0]);}catch(InvalidArgumentException $e){$invalid=true;}if(!$invalid)throw new RuntimeException('Invalid pagination accepted.');
// Database-level integrity: the public-profile metadata cannot be published or disclosed without independent evidence.
$expectConstraintFailure=static function(callable $operation,string $message):void{
    try{$operation();}catch(PDOException $e){return;}
    throw new RuntimeException($message);
};
$pdo->exec("INSERT INTO ormawa_organisasi(id,kode_organisasi,nama,jenis,status_organisasi) VALUES(13,'ORG-CI-CHECK','Fixture Constraint Check','Organisasi','AKTIF')");
$expectConstraintFailure(static function()use($pdo,$now):void{
    $q=$pdo->prepare("INSERT INTO ormawa_public_profile(organisasi_id,ukm_id,verification_status,disclosure_approved,publication_status,created_at,updated_at) VALUES(NULL,NULL,'PENDING',0,'DRAFT',?,?)");
    $q->execute([$now,$now]);
},'Public profile must reference exactly one canonical subject.');
$expectConstraintFailure(static function()use($pdo,$now):void{
    $q=$pdo->prepare("INSERT INTO ormawa_public_profile(organisasi_id,ukm_id,verification_status,disclosure_approved,verified_by_user_id,verified_at,disclosure_approved_by_user_id,disclosure_approved_at,publication_status,created_at,updated_at) VALUES(13,NULL,'VERIFIED',1,1,?,1,?,'DRAFT',?,?)");
    $q->execute([$now,$now,$now,$now]);
},'Verifier and disclosure approver must be different users.');
$expectConstraintFailure(static function()use($pdo,$now):void{
    $q=$pdo->prepare("INSERT INTO ormawa_public_profile(organisasi_id,ukm_id,verification_status,disclosure_approved,publication_status,published_by_user_id,published_at,created_at,updated_at) VALUES(13,NULL,'PENDING',0,'PUBLISHED',3,?,?,?)");
    $q->execute([$now,$now,$now]);
},'A profile cannot be published before verification and disclosure approval.');
$page=$service->publicList(['page'=>1,'page_size'=>1]);
if($page['total']!==2||count($page['items'])!==1||$page['page_count']!==2)throw new RuntimeException('Bounded pagination contract failed.');
echo "F02-P03 MySQL integration PASS: active-only, verification, disclosure approval, publication window, type filter, search, detail, inactive suppression and input bounds. Synthetic records are confined to disposable CI schema.\n";
