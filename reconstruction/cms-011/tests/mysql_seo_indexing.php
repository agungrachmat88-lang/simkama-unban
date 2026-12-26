<?php
declare(strict_types=1);

require_once __DIR__ . '/../../rb03-19/src/HttpRequest.php';
require_once __DIR__ . '/../../rb03-19/src/HttpResponse.php';
require_once __DIR__ . '/../src/CmsSeoPublicController.php';
require_once __DIR__ . '/../../rb03-16/src/Exceptions.php';
require_once __DIR__ . '/../../rb03-16/src/AuthorizationService.php';
require_once __DIR__ . '/../../rb03-16/src/AuditLogger.php';
require_once __DIR__ . '/../../cms-003/src/CmsPageService.php';
require_once __DIR__ . '/../src/CmsSeoService.php';

use Simkama\Cms011\CmsSeoService;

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
$pdo->exec('DROP TABLE IF EXISTS cms_content_revision');
$pdo->exec('DROP TABLE IF EXISTS cms_page');
$pdo->exec('DROP TABLE IF EXISTS security_audit_log');
$pdo->exec('DROP TABLE IF EXISTS iam_cakupan_data');
$pdo->exec('DROP TABLE IF EXISTS iam_penugasan_peran');
$pdo->exec('DROP TABLE IF EXISTS iam_role_permission');
$pdo->exec('DROP TABLE IF EXISTS iam_permission');
$pdo->exec('DROP TABLE IF EXISTS iam_peran');
$pdo->exec('DROP TABLE IF EXISTS iam_pengguna');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
$pdo->exec("CREATE TABLE iam_pengguna(id BIGINT UNSIGNED NOT NULL PRIMARY KEY) ENGINE=InnoDB");
$pdo->exec("INSERT INTO iam_pengguna(id) VALUES(1)");
$pdo->exec("CREATE TABLE iam_peran(id BIGINT UNSIGNED PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),deskripsi TEXT,status_aktif TINYINT) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE iam_permission(id BIGINT UNSIGNED PRIMARY KEY,kode_permission VARCHAR(100),nama_permission VARCHAR(150),domain VARCHAR(60),deskripsi TEXT) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED,permission_id BIGINT UNSIGNED,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED,role_id BIGINT UNSIGNED,periode_mulai DATETIME,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30),assigned_by_user_id BIGINT UNSIGNED) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED,scope_type VARCHAR(40),scope_ref_type VARCHAR(60),scope_ref_id BIGINT UNSIGNED,valid_from DATETIME,valid_until DATETIME NULL) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL) ENGINE=InnoDB");
$pdo->exec("INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES(1,'CMS_EDITOR','CMS editor',1)");
$pdo->exec("INSERT INTO iam_permission(id,kode_permission,nama_permission,domain) VALUES(1,'CMS_PAGE_EDIT','Edit CMS page','CMS')");
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) VALUES(1,1)");
$pdo->exec("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(1,1,NOW(),'ACTIVE',1)");
$assignmentId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,NOW())")->execute([$assignmentId]);
$pdo->exec("CREATE TABLE cms_page(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 slug VARCHAR(220) NOT NULL UNIQUE,
 title VARCHAR(200) NOT NULL DEFAULT '',
 category VARCHAR(80) NULL,
 body LONGTEXT NOT NULL,
 author_user_id BIGINT UNSIGNED NOT NULL DEFAULT 1,
 page_type VARCHAR(40) NOT NULL,
 status VARCHAR(30) NOT NULL,
 published_at DATETIME NULL,
 valid_until DATETIME NULL,
 updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS cms_content_revision(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 page_id BIGINT UNSIGNED NOT NULL,
 version_no INT UNSIGNED NOT NULL,
 slug_snapshot VARCHAR(220) NOT NULL,
 title_snapshot VARCHAR(200) NOT NULL,
 category_snapshot VARCHAR(80) NULL,
 body_snapshot LONGTEXT NOT NULL,
 status_snapshot VARCHAR(30) NOT NULL,
 changed_by_user_id BIGINT UNSIGNED NOT NULL,
 change_note VARCHAR(500) NULL,
 created_at DATETIME NOT NULL,
 UNIQUE KEY uq_page_version(page_id,version_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$migration = file_get_contents(__DIR__ . '/../migrations/001_cms_page_seo.sql');
if (!is_string($migration)) throw new RuntimeException('Cannot read CMS-011 migration.');
$pdo->exec($migration);
$revisionMigration = file_get_contents(__DIR__ . '/../migrations/002_cms_seo_revision_snapshots.sql');
if (!is_string($revisionMigration)) throw new RuntimeException('Cannot read CMS-011 revision migration.');
$pdo->exec($revisionMigration);

$insert = $pdo->prepare('INSERT INTO cms_page(slug,title,body,author_user_id,page_type,status,published_at,valid_until,updated_at) VALUES(?,?,?,?,?,?,?,?,NOW())');
$insert->execute(['public-page','Public Page','Public body',1,'GENERAL','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$insert->execute(['draft-page','Draft Page','Draft body',1,'GENERAL','DRAFT',null,null]);
$insert->execute(['expired-page','Expired Page','Expired body',1,'GENERAL','PUBLISHED',date('Y-m-d H:i:s', time()-7200),date('Y-m-d H:i:s', time()-3600)]);
$insert->execute(['future-page','Future Page','Future body',1,'NEWS','PUBLISHED',date('Y-m-d H:i:s', time()+3600),null]);
$insert->execute(['published-news','Published News','News body',1,'NEWS','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$insert->execute(['noindex-page','Noindex Page','Noindex body',1,'FAQ','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$insert->execute(['service-page','Service Page','Original body',1,'GENERAL','PUBLISHED',date('Y-m-d H:i:s', time()-3600),null]);
$servicePageId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,category_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at) VALUES(?,1,?,'Service Page',NULL,'Original body','PUBLISHED',1,'Initial content',NOW())")->execute([$servicePageId,'service-page']);
$seoService=CmsSeoService::fromPdo($pdo);
$seoService->save(1,$servicePageId,['seo_title'=>'Service SEO Title','seo_description'=>'Service SEO Description','canonical_path'=>'/pages/service-page','robots_index'=>false,'robots_follow'=>true]);
$serviceRevision=$pdo->query("SELECT version_no,seo_title_snapshot,seo_description_snapshot,canonical_path_snapshot,robots_index_snapshot,robots_follow_snapshot FROM cms_content_revision WHERE page_id=".(int)$servicePageId." ORDER BY version_no DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$checksService = is_array($serviceRevision) && (int)$serviceRevision['version_no']===2 && $serviceRevision['seo_title_snapshot']==='Service SEO Title' && $serviceRevision['seo_description_snapshot']==='Service SEO Description' && $serviceRevision['canonical_path_snapshot']==='/pages/service-page' && (int)$serviceRevision['robots_index_snapshot']===0 && (int)$serviceRevision['robots_follow_snapshot']===1;
$serviceAudit=(int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code='CMS_PAGE_SEO_UPDATED' AND object_id=".(int)$servicePageId)->fetchColumn();
$pdo->exec("INSERT INTO cms_page_seo(page_id,seo_title,seo_description,canonical_path,robots_index,robots_follow,updated_by_user_id,updated_at) SELECT id,'Public SEO Title','Public SEO Description','/public/canonical-page',1,1,1,NOW() FROM cms_page WHERE slug='public-page'");
$pdo->exec("INSERT INTO cms_page_seo(page_id,robots_index,robots_follow,updated_by_user_id,updated_at) SELECT id,0,1,1,NOW() FROM cms_page WHERE slug='noindex-page'");
$pdo->exec("INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,category_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at,seo_title_snapshot,seo_description_snapshot,canonical_path_snapshot,robots_index_snapshot,robots_follow_snapshot)
 SELECT p.id,1,p.slug,p.slug,NULL,'body',p.status,1,'SEO metadata updated',NOW(),s.seo_title,s.seo_description,s.canonical_path,s.robots_index,s.robots_follow
 FROM cms_page p JOIN cms_page_seo s ON s.page_id=p.id WHERE p.slug='public-page'");


putenv('PUBLIC_CANONICAL_ORIGIN=https://simkama.example.ac.id');
$controller = CmsSeoPublicController::fromPdo($pdo);
$checks = [];
$checks['CmsSeoService persists SEO metadata in the existing revision stream'] = $checksService;
$checks['CmsSeoService writes a matching audit event'] = $serviceAudit === 1;
$map = $controller->handle(new HttpRequest('GET','/sitemap.xml'));
$checks['sitemap returns XML'] = $map->status === 200 && str_contains($map->headers['Content-Type'],'application/xml');
$revisionColumns = $pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='cms_content_revision' AND column_name IN ('seo_title_snapshot','seo_description_snapshot','canonical_path_snapshot','robots_index_snapshot','robots_follow_snapshot')")->fetchColumn();
$checks['revision migration adds all five SEO snapshot fields'] = (int)$revisionColumns === 5;
$revision = $pdo->query("SELECT seo_title_snapshot,seo_description_snapshot,canonical_path_snapshot,robots_index_snapshot,robots_follow_snapshot FROM cms_content_revision WHERE page_id=(SELECT id FROM cms_page WHERE slug='public-page') AND version_no=1")->fetch(PDO::FETCH_ASSOC);
$checks['revision snapshot retains SEO metadata and robots directives'] = is_array($revision) && $revision['seo_title_snapshot'] === 'Public SEO Title' && $revision['seo_description_snapshot'] === 'Public SEO Description' && $revision['canonical_path_snapshot'] === '/public/canonical-page' && (int)$revision['robots_index_snapshot'] === 1 && (int)$revision['robots_follow_snapshot'] === 1;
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
