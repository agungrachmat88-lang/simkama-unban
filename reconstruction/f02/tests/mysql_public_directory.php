<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageService;
use Simkama\Cms\CmsPageValidation;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_f02_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('DROP TABLE IF EXISTS cms_page');
$pdo->exec("CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL,author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB");
$insert=$pdo->prepare('INSERT INTO cms_page(slug,title,summary,body,page_type,category,status,author_user_id,published_at,valid_until,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())');
$rows=[
 ['profile-public','Profil terpublikasi','Ringkasan profil.','Isi profil.','PROFILE','Profil','PUBLISHED','2026-12-20 10:00:00',null],
 ['service-public','Layanan surat','Informasi layanan surat.','Isi layanan.','SERVICE','Administrasi','PUBLISHED','2026-12-19 10:00:00',null],
 ['profile-draft','Profil draft','Tidak tampil.','Draft.','PROFILE','Profil','DRAFT',null,null],
 ['service-expired','Layanan kedaluwarsa','Tidak tampil.','Expired.','SERVICE','Administrasi','PUBLISHED','2026-12-01 10:00:00','2000-01-01 00:00:00'],
 ['news-public','Berita','Bukan direktori ini.','News.','NEWS','Berita','PUBLISHED','2026-12-21 10:00:00',null],
 ['service-future','Layanan belum tayang','Tidak tampil.','Future.','SERVICE','Administrasi','PUBLISHED','2999-12-01 10:00:00',null]
];
foreach($rows as $r)$insert->execute([$r[0],$r[1],$r[2],$r[3],$r[4],$r[5],$r[6],1,$r[7],$r[8]]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
$service=CmsPageService::fromPdo($pdo);
$profile=$service->publicDirectoryList('PROFILE');
if($profile['total']!==1||$profile['items'][0]['slug']!=='profile-public')throw new RuntimeException('PROFILE directory exposed draft, expired, future or wrong-type records.');
$services=$service->publicDirectoryList('SERVICE');
if($services['total']!==1||$services['items'][0]['slug']!=='service-public')throw new RuntimeException('SERVICE directory exposed draft, expired, future or wrong-type records.');
$search=$service->publicDirectoryList('SERVICE',['search'=>'surat']);
if($search['total']!==1||$search['items'][0]['slug']!=='service-public')throw new RuntimeException('SERVICE search failed.');
$pagination=$service->publicDirectoryList('SERVICE',['page'=>1,'page_size'=>1]);
if($pagination['page_count']!==1||count($pagination['items'])!==1)throw new RuntimeException('SERVICE pagination failed.');
$bad=false;try{$service->publicDirectoryList('FAQ');}catch(Throwable $e){$bad=true;}if(!$bad)throw new RuntimeException('Unsupported public directory type accepted.');
$invalid=false;try{$service->publicDirectoryList('PROFILE',['page'=>0]);}catch(CmsPageValidation $e){$invalid=true;}if(!$invalid)throw new RuntimeException('Invalid pagination accepted.');
echo "F-02 MySQL public directory integration: PROFILE/SERVICE type isolation, published-only, expiry/future exclusion, search, pagination and type allowlist PASS.\n";
