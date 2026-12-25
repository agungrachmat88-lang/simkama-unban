<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageService;
use Simkama\Cms\CmsPageValidation;
use Simkama\Cms009\CmsFaqPublicController;
use Simkama\Http\HttpRequest;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms009_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec('DROP TABLE IF EXISTS cms_page');
$pdo->exec("CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL,author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB");
$insert=$pdo->prepare('INSERT INTO cms_page(slug,title,summary,body,page_type,category,status,author_user_id,published_at,valid_until,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())');
$rows=[
 ['faq-surat','Bagaimana mengajukan surat?','Ajukan melalui portal.','Jawaban surat.','FAQ','Administrasi','PUBLISHED','2026-12-20 10:00:00',null],
 ['faq-beasiswa','Kapan beasiswa dibuka?','Lihat informasi resmi.','Jawaban beasiswa.','FAQ','Beasiswa','PUBLISHED','2026-12-19 10:00:00',null],
 ['faq-draft','FAQ draft rahasia','Tidak boleh tampil.','Draft body.','FAQ','Administrasi','DRAFT',null,null],
 ['faq-expired','FAQ kedaluwarsa','Tidak boleh tampil.','Expired body.','FAQ','Administrasi','PUBLISHED','2026-12-01 10:00:00','2000-01-01 00:00:00'],
 ['news-published','Berita non-FAQ','Jangan tampil.','News body.','NEWS','Administrasi','PUBLISHED','2026-12-21 10:00:00',null],
 ['faq-future','FAQ belum tayang','Tidak boleh tampil.','Future body.','FAQ','Administrasi','PUBLISHED','2999-12-01 10:00:00',null]
];
foreach($rows as $row)$insert->execute([$row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6],1,$row[7],$row[8]]);

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';

$service=CmsPageService::fromPdo($pdo);
$all=$service->publicFaqList();
if($all['total']!==2||count($all['items'])!==2)throw new RuntimeException('FAQ list exposed draft, expired, future or non-FAQ content.');
if(array_filter($all['items'],static fn($item)=>!in_array($item['slug'],['faq-surat','faq-beasiswa'],true)))throw new RuntimeException('FAQ list returned an unexpected content type.');
$category=$service->publicFaqList(['category'=>'Administrasi']);
if($category['total']!==1||$category['items'][0]['slug']!=='faq-surat')throw new RuntimeException('FAQ exact category filter failed.');
$search=$service->publicFaqList(['search'=>'beasiswa']);
if($search['total']!==1||$search['items'][0]['slug']!=='faq-beasiswa')throw new RuntimeException('FAQ bounded search failed.');
$pagination=$service->publicFaqList(['page'=>1,'page_size'=>1]);
if($pagination['total']!==2||$pagination['page_count']!==2||count($pagination['items'])!==1)throw new RuntimeException('FAQ pagination failed.');
$bad=false;try{$service->publicFaqList(['page'=>0]);}catch(CmsPageValidation $e){$bad=true;}if(!$bad)throw new RuntimeException('Invalid FAQ pagination was accepted.');
$badSize=false;try{$service->publicFaqList(['page_size'=>51]);}catch(CmsPageValidation $e){$badSize=true;}if(!$badSize)throw new RuntimeException('Unbounded FAQ page size was accepted.');
$controller=new CmsFaqPublicController(static fn(array $filters):array=>$service->publicFaqList($filters));
$html=$controller->handle(new HttpRequest('GET','/faq'));
if($html->status!==200||!str_contains($html->body,'Bagaimana mengajukan surat?')||!str_contains($html->body,'/pages/faq-surat'))throw new RuntimeException('FAQ HTML route did not render canonical detail links.');
$api=$controller->handle(new HttpRequest('GET','/api/v1/public/faq'));
$payload=json_decode($api->body,true);
if($api->status!==200||!is_array($payload)||$payload['total']!==2||!isset($payload['items'][0]['slug']))throw new RuntimeException('FAQ public JSON API contract failed.');
if(str_contains($api->body,'author_user_id')||str_contains($api->body,'revision_id')||str_contains($api->body,'audit'))throw new RuntimeException('FAQ public JSON API exposed internal fields.');
echo "CMS-009 MySQL public FAQ integration: published-only filtering, expiry/future exclusion, type isolation, search, category, pagination, HTML and JSON routes PASS.\n";
