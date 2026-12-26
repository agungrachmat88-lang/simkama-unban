<?php
declare(strict_types=1);

require_once __DIR__ . '/../../rb03-19/src/HttpRequest.php';
require_once __DIR__ . '/../../rb03-19/src/HttpResponse.php';
require_once __DIR__ . '/../src/CmsSeoPublicController.php';

use Simkama\Cms011\CmsSeoPublicController;
use Simkama\Http\HttpRequest;

$host = getenv('DB_HOST') ?: '127.0.0.1';
$name = getenv('DB_NAME') ?: 'simkama_cms011_test';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$port = getenv('DB_PORT') ?: '3306';
$pdo = new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
$pdo->exec('DROP TABLE IF EXISTS cms_page_seo');
$pdo->exec('DROP TABLE IF EXISTS cms_page');
$pdo->exec('DROP TABLE IF EXISTS iam_pengguna');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
$pdo->exec("CREATE TABLE iam_pengguna(id BIGINT UNSIGNED NOT NULL PRIMARY KEY) ENGINE=InnoDB");
$pdo->exec("INSERT INTO iam_pengguna(id) VALUES(1)");
$pdo->exec("CREATE TABLE cms_page(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 slug VARCHAR(220) NOT NULL UNIQUE,
 page_type VARCHAR(40) NOT NULL,
 status VARCHAR(30) NOT NULL,
 published_at DATETIME NULL,
 valid_until DATETIME NULL,
 updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$migration = file_get_contents(__DIR__ . '/../migrations/001_cms_page_seo.sql');
if (!is_string($migration)) throw new RuntimeException('Cannot read CMS-011 migration.');
$pdo->exec($migration);

$insert = $pdo->prepare('INSERT INTO cms_page(slug,page_type,status,published_at,valid_until,updated_at) VALUES(?,?,?,?,?,NOW())');
$insert->execute(['public-page','GENERAL','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$insert->execute(['draft-page','GENERAL','DRAFT',null,null]);
$insert->execute(['expired-page','GENERAL','PUBLISHED',date('Y-m-d H:i:s', time()-7200),date('Y-m-d H:i:s', time()-3600)]);
$insert->execute(['future-page','NEWS','PUBLISHED',date('Y-m-d H:i:s', time()+3600),null]);
$insert->execute(['published-news','NEWS','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$insert->execute(['noindex-page','FAQ','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$pdo->exec("INSERT INTO cms_page_seo(page_id,canonical_path,robots_index,robots_follow,updated_by_user_id,updated_at) SELECT id,'/public/canonical-page',1,1,1,NOW() FROM cms_page WHERE slug='public-page'");
$pdo->exec("INSERT INTO cms_page_seo(page_id,robots_index,robots_follow,updated_by_user_id,updated_at) SELECT id,0,1,1,NOW() FROM cms_page WHERE slug='noindex-page'");

putenv('PUBLIC_CANONICAL_ORIGIN=https://simkama.example.ac.id');
$controller = CmsSeoPublicController::fromPdo($pdo);
$checks = [];
$map = $controller->handle(new HttpRequest('GET','/sitemap.xml'));
$checks['sitemap returns XML'] = $map->status === 200 && str_contains($map->headers['Content-Type'],'application/xml');
$checks['sitemap contains currently published page'] = str_contains($map->body,'https://simkama.example.ac.id/public/canonical-page');
$checks['sitemap uses editorial route mapping'] = str_contains($map->body,'https://simkama.example.ac.id/news/published-news');
$checks['sitemap excludes draft'] = !str_contains($map->body,'draft-page');
$checks['sitemap excludes expired'] = !str_contains($map->body,'expired-page');
$checks['sitemap excludes future publication'] = !str_contains($map->body,'future-page');
$checks['sitemap excludes noindex'] = !str_contains($map->body,'noindex-page');
$robots = $controller->handle(new HttpRequest('GET','/robots.txt'));
$checks['robots disallows private and API paths'] = $robots->status === 200 && str_contains($robots->body,'Disallow: /api/') && str_contains($robots->body,'Disallow: /_simkama_private/');
$checks['robots advertises canonical sitemap'] = str_contains($robots->body,'Sitemap: https://simkama.example.ac.id/sitemap.xml');
$checks['non-GET methods rejected'] = $controller->handle(new HttpRequest('POST','/sitemap.xml'))->status === 405;
putenv('PUBLIC_CANONICAL_ORIGIN=http://untrusted.example');
$invalid = CmsSeoPublicController::fromPdo($pdo)->handle(new HttpRequest('GET','/robots.txt'));
$checks['non-HTTPS canonical origin fails closed'] = $invalid->status === 503;
foreach ($checks as $name=>$pass) echo ($pass?'PASS':'FAIL').' | '.$name.PHP_EOL;
$passed=count(array_filter($checks));$failed=count($checks)-$passed;
echo "CMS-011 MySQL SEO/indexing: {$passed}/".count($checks)." PASS".PHP_EOL;
exit($failed===0?0:1);
