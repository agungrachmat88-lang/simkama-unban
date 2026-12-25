<?php
declare(strict_types=1);

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';

$pdo->exec("CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL UNIQUE,title VARCHAR(200) NOT NULL,seo_title VARCHAR(200) NULL,seo_description VARCHAR(320) NULL,summary VARCHAR(500),body LONGTEXT NOT NULL,page_type VARCHAR(40) NOT NULL,category VARCHAR(80) NULL,status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',author_user_id BIGINT UNSIGNED NOT NULL,reviewer_user_id BIGINT UNSIGNED NULL,published_at DATETIME NULL,valid_until DATETIME NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB");
$insert=$pdo->prepare('INSERT INTO cms_page(slug,title,summary,body,page_type,status,author_user_id,reviewer_user_id,published_at,valid_until,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())');
$insert->execute(['public-page','Halaman Publik','Ringkasan','Isi publik','GENERAL','PUBLISHED',1,2,date('Y-m-d H:i:s',time()-3600),null]);
$publicId=(int)$pdo->lastInsertId();
$pdo->prepare('UPDATE cms_page SET seo_title=?,seo_description=? WHERE id=?')->execute(['SEO & <Publik>','Deskripsi "aman" & <teks>',$publicId]);
putenv('PUBLIC_CANONICAL_ORIGIN=https://canonical.example.edu');
$insert->execute(['draft-page','Draft Rahasia','Jangan tampil','Isi draft','GENERAL','DRAFT',1,null,null,null]);
$insert->execute(['expired-page','Kedaluwarsa','Jangan tampil','Isi lama','GENERAL','PUBLISHED',1,2,'2026-12-20 10:00:00','2026-12-21 10:00:00']);
$insert->execute(['future-page','Belum Terbit','Jangan tampil','Isi masa depan','GENERAL','PUBLISHED',1,2,'2099-12-20 10:00:00',null]);
$insert->execute(['unpublished-page','Belum Dipublikasikan','Jangan tampil','Isi unpublished','GENERAL','ARCHIVED',1,2,date('Y-m-d H:i:s',time()-3600),null]);
$insert->execute(['http-page','Halaman HTTP','Ringkasan HTTP','Konten <script>alert(1)</script>','GENERAL','PUBLISHED',1,2,date('Y-m-d H:i:s',time()-3600),null]);

$controller=\Simkama\Cms004\CmsPublicPageController::fromPdo($pdo);
$checks=[];
$req=static fn(string $slug)=>$controller->handle(new \Simkama\Http\HttpRequest('GET','/pages/'.$slug));
$ok=$req('public-page');
$checks['published page resolves via accepted CMS service']=$ok->status===200&&str_contains($ok->body,'Halaman Publik')&&str_contains($ok->body,'Dipublikasikan');
$checks['SEO title and description are escaped and rendered']=$ok->status===200&&str_contains($ok->body,'<title>SEO &amp; &lt;Publik&gt; | SIMKAMA UNBAN</title>')&&str_contains($ok->body,'name="description" content="Deskripsi &quot;aman&quot; &amp; &lt;teks&gt;"');
$checks['canonical URL uses configured HTTPS origin']=$ok->status===200&&str_contains($ok->body,'href="https://canonical.example.edu/pages/public-page"');
foreach(['draft-page','expired-page','future-page','unpublished-page','missing-page'] as $slug){$response=$req($slug);$checks[$slug.' is not disclosed']=$response->status===404&&!str_contains($response->body,'Jangan tampil')&&!str_contains($response->body,'Isi lama');}
$pdo->prepare("UPDATE cms_page SET valid_until='2000-01-01 00:00:00' WHERE id=?")->execute([$publicId]);
$checks['page that expires is hidden on subsequent request']=$req('public-page')->status===404;
foreach($checks as $label=>$pass)echo ($pass?'PASS':'FAIL').' | '.$label.PHP_EOL;
$passed=count(array_filter($checks));$failed=count($checks)-$passed;
echo "CMS-004 MySQL published-only rendering: {$passed}/".count($checks)." PASS".PHP_EOL;
if($failed>0)exit(1);
