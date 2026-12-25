<?php
declare(strict_types=1);

use Simkama\Cms011\CmsSeoService;
use Simkama\Cms011\CmsSeoHttpController;
use Simkama\Http\HttpRequest;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'cms011_http_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'cms011_test_password';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$pdo->exec("CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) NOT NULL,title VARCHAR(200) NOT NULL,summary VARCHAR(500) NULL,body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL,author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE cms_content_revision(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,page_id BIGINT UNSIGNED NOT NULL,version_no INT UNSIGNED NOT NULL,slug_snapshot VARCHAR(220) NOT NULL,title_snapshot VARCHAR(200) NOT NULL,category_snapshot VARCHAR(80) NULL,body_snapshot LONGTEXT NOT NULL,status_snapshot VARCHAR(30) NOT NULL,changed_by_user_id BIGINT UNSIGNED NOT NULL,change_note VARCHAR(500),created_at DATETIME NOT NULL) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE cms_event_detail(page_id BIGINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE cms_scholarship_detail(page_id BIGINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB");
$migration=file_get_contents(__DIR__.'/../migrations/20261225_cms011_seo_metadata.sql');
if(!is_string($migration))throw new RuntimeException('CMS-011 migration missing.');
$migration=preg_replace('/^--.*(?:\r?\n|$)/m','',$migration)??$migration;
$statements=preg_split('/;\s*/',$migration)?:[];
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
foreach($statements as $statement)if(trim($statement)!=='')$pdo->exec(trim($statement));
$insert=$pdo->prepare("INSERT INTO cms_page(slug,title,seo_title,seo_description,summary,body,page_type,status,author_user_id,published_at,valid_until,created_at,updated_at) VALUES(?,?,?,?,?,?,? ,?,1,?,?,NOW(),NOW())");
$rows=[
 ['page-valid','Halaman valid','SEO title valid','SEO description valid','Ringkasan valid','Konten','GENERAL','PUBLISHED',date('Y-m-d H:i:s',time()-3600),null],
 ['news-valid','Berita valid',null,null,'Ringkasan berita','Konten','NEWS','PUBLISHED',date('Y-m-d H:i:s',time()-1800),null],
 ['announce-valid','Pengumuman valid',null,null,'Ringkasan pengumuman','Konten','ANNOUNCEMENT','PUBLISHED',date('Y-m-d H:i:s',time()-1700),null],
 ['event-valid','Agenda valid',null,null,'Ringkasan agenda','Konten','EVENT','PUBLISHED',date('Y-m-d H:i:s',time()-1600),null],
 ['scholarship-valid','Beasiswa valid',null,null,'Ringkasan beasiswa','Konten','SCHOLARSHIP','PUBLISHED',date('Y-m-d H:i:s',time()-1500),null],
 ['faq-valid','FAQ valid',null,null,'Ringkasan FAQ','Konten','FAQ','PUBLISHED',date('Y-m-d H:i:s',time()-1400),null],
 ['draft-hidden','Draft','SEO','Deskripsi','Ringkasan','Konten','GENERAL','DRAFT',null,null],
 ['future-hidden','Masa depan','SEO','Deskripsi','Ringkasan','Konten','GENERAL','PUBLISHED',date('Y-m-d H:i:s',time()+3600),null],
 ['expired-hidden','Kedaluwarsa','SEO','Deskripsi','Ringkasan','Konten','GENERAL','PUBLISHED',date('Y-m-d H:i:s',time()-7200),date('Y-m-d H:i:s',time()-3600)],
 ['unsupported-hidden','Private','SEO','Deskripsi','Ringkasan','Konten','PRIVATE','PUBLISHED',date('Y-m-d H:i:s',time()-3600),null],
 ['bad slug!','Slug invalid','SEO','Deskripsi','Ringkasan','Konten','GENERAL','PUBLISHED',date('Y-m-d H:i:s',time()-3600),null],
 ['event-orphan','Agenda tanpa detail','SEO','Deskripsi','Ringkasan','Konten','EVENT','PUBLISHED',date('Y-m-d H:i:s',time()-3600),null],
 ['scholarship-orphan','Beasiswa tanpa detail','SEO','Deskripsi','Ringkasan','Konten','SCHOLARSHIP','PUBLISHED',date('Y-m-d H:i:s',time()-3600),null],
];
foreach($rows as $r)$insert->execute([$r[0],$r[1],$r[2],$r[3],$r[4],$r[5],$r[6],$r[7],$r[8],$r[9]]);
$eventId=(int)$pdo->query("SELECT id FROM cms_page WHERE slug='event-valid'")->fetchColumn();$pdo->prepare('INSERT INTO cms_event_detail(page_id) VALUES(?)')->execute([$eventId]);
$scholarshipId=(int)$pdo->query("SELECT id FROM cms_page WHERE slug='scholarship-valid'")->fetchColumn();$pdo->prepare('INSERT INTO cms_scholarship_detail(page_id) VALUES(?)')->execute([$scholarshipId]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
$service=new CmsSeoService($pdo);
$entries=$service->publicEntries();
$paths=array_column($entries,'path');
$expected=['/pages/page-valid','/news/news-valid','/announcements/announce-valid','/agenda/event-valid','/beasiswa/scholarship-valid','/pages/faq-valid'];
sort($paths);sort($expected);
if($paths!==$expected)throw new RuntimeException('Sitemap route allowlist or publication-window filtering failed: '.json_encode($paths));
$origin='https://canonical.example.edu';
$controller=new CmsSeoHttpController($service,$origin);
$response=$controller->handle(new HttpRequest('GET','/sitemap.xml',['host'=>'evil.example']));
if($response->status!==200||!str_contains($response->body,'https://canonical.example.edu/pages/page-valid')||str_contains($response->body,'evil.example')||str_contains($response->body,'draft-hidden')||str_contains($response->body,'future-hidden')||str_contains($response->body,'expired-hidden')||str_contains($response->body,'unsupported-hidden')||str_contains($response->body,'event-orphan')||str_contains($response->body,'scholarship-orphan')||str_contains($response->body,'?page='))throw new RuntimeException('Sitemap HTTP response, canonical origin or exclusions failed.');
if(!str_contains($response->body,'<lastmod>'))throw new RuntimeException('Sitemap lastmod missing.');
$robots=$controller->handle(new HttpRequest('GET','/robots.txt'));
if($robots->status!==200||!str_contains($robots->body,'Sitemap: https://canonical.example.edu/sitemap.xml')||!str_contains($robots->body,'Disallow: /admin')||!str_contains($robots->body,'Disallow: /api/')||!str_contains($robots->body,'Disallow: /_simkama_private/'))throw new RuntimeException('Robots policy contract failed.');
$badOrigin=(new CmsSeoHttpController($service,'http://invalid.example'))->handle(new HttpRequest('GET','/sitemap.xml'));
if($badOrigin->status!==503)throw new RuntimeException('Invalid canonical origin did not fail closed.');
echo "CMS-011 MySQL sitemap/robots integration: 6 routes allowlisted; draft/future/expired/private/invalid-slug exclusions, Host-header independence, lastmod and robots PASS.\n";
