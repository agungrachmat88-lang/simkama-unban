<?php
declare(strict_types=1);

require __DIR__ . '/../src/Domain/Identity/UsernamePolicy.php';
require __DIR__ . '/../src/Domain/Reference/PolymorphicReferenceGuard.php';
require __DIR__ . '/../src/Domain/Content/CmsNavigationTargetPolicy.php';

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'simkama_rb03_15_test');
$pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
]);
$base = file_get_contents(__DIR__ . '/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql');
$fk = file_get_contents(__DIR__ . '/../../rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql');
$delta = file_get_contents(__DIR__ . '/../migrations/RB03-15-IDENTITY-CMS-DELTA.sql');
$preflight = file_get_contents(__DIR__ . '/../migrations/RB03-15-USERNAME-PREFLIGHT.sql');
if ($base === false || $fk === false || $delta === false || $preflight === false) throw new RuntimeException('Required SQL input is missing.');
$pdo->exec($base);
$pdo->exec($fk);
$pdo->exec($delta);
$assert = static function (bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
};
$rejects = static function (callable $fn, string $message): void {
    try { $fn(); } catch (Throwable $e) { return; }
    throw new RuntimeException($message);
};

$normalized = UsernamePolicy::normalize('  Admin.Test-01  ');
$assert($normalized === 'admin.test-01', 'Username normalization failed.');
$rejects(fn() => UsernamePolicy::normalize('ab'), 'Short username was accepted.');
$rejects(fn() => UsernamePolicy::normalize('admin name'), 'Username containing whitespace was accepted.');
$rejects(fn() => UsernamePolicy::normalize('Ädmin'), 'Non-ASCII username was accepted.');

$pdo->exec("INSERT INTO iam_pengguna (username,password_hash,status_akun,email) VALUES ('" . $normalized . "','not-a-real-hash','ACTIVE','shared@example.test')");
$userId = (int) $pdo->lastInsertId();
$rejects(fn() => $pdo->exec("INSERT INTO iam_pengguna (username,password_hash,status_akun,email) VALUES ('admin.test-01','not-a-real-hash','ACTIVE','shared@example.test')"), 'Duplicate canonical username was not rejected by UNIQUE.');
// Same email is intentionally permitted because email is contact metadata, not login identity.
$pdo->exec("INSERT INTO iam_pengguna (username,password_hash,status_akun,email) VALUES ('admin.test-02','not-a-real-hash','ACTIVE','shared@example.test')");
$assert((int) $pdo->query("SELECT COUNT(*) FROM iam_pengguna WHERE email='shared@example.test'")->fetchColumn() === 2, 'Shared contact email policy unexpectedly enforced uniqueness.');
$invalidCanonical = (int)$pdo->query("SELECT COUNT(*) FROM iam_pengguna WHERE username <> LOWER(TRIM(username)) OR username REGEXP '[^a-z0-9._-]' OR CHAR_LENGTH(username)<3 OR CHAR_LENGTH(username)>100")->fetchColumn();
$canonicalDuplicates = (int)$pdo->query("SELECT COUNT(*) FROM (SELECT LOWER(TRIM(username)) AS canonical_username FROM iam_pengguna GROUP BY LOWER(TRIM(username)) HAVING COUNT(*)>1) d")->fetchColumn();
$assert($invalidCanonical === 0 && $canonicalDuplicates === 0, 'Username preflight did not return clean results on canonical test fixtures.');

$now = date('Y-m-d H:i:s');
$page = $pdo->prepare("INSERT INTO cms_page (slug,title,summary,body,page_type,status,author_user_id,created_at,updated_at) VALUES ('rb03-15-test-page','Test Page','Summary','Safe body','INFORMATION','DRAFT',?,?,?)");
$page->execute([$userId,$now,$now]);
$pageId = (int) $pdo->lastInsertId();
$pdo->prepare("INSERT INTO cms_content_revision (page_id,version_no,slug_snapshot,title_snapshot,body_snapshot,status_snapshot,changed_by_user_id,created_at) VALUES (?,1,'rb03-15-test-page','Test Page','Safe body','DRAFT',?,?)")->execute([$pageId,$userId,$now]);
$pdo->exec("INSERT INTO cms_navigation (nav_code,name,status,created_at,updated_at) VALUES ('MAIN','Main Navigation','ACTIVE','{$now}','{$now}')");
$navId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO cms_navigation_item (navigation_id,page_id,label,target_type,target_value,sort_order,is_visible) VALUES (?,?,'Test Page','PAGE',NULL,1,1)")->execute([$navId,$pageId]);
$pdo->exec("INSERT INTO cms_faq_category (name,slug,sort_order,is_active) VALUES ('General','general',1,1)");
$categoryId=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO cms_faq (category_id,question,answer,sort_order,status,published_at,author_user_id) VALUES (?,'Test question','Test answer',1,'DRAFT',NULL,?)")->execute([$categoryId,$userId]);
$rejects(fn() => $pdo->exec("INSERT INTO cms_page (slug,title,body,page_type,status,author_user_id,created_at,updated_at) VALUES ('rb03-15-test-page','Duplicate','Body','INFORMATION','DRAFT',{$userId},'{$now}','{$now}')"), 'Duplicate CMS page slug was not rejected.');
$rejects(fn() => $pdo->exec("INSERT INTO cms_content_revision (page_id,version_no,slug_snapshot,title_snapshot,body_snapshot,status_snapshot,changed_by_user_id,created_at) VALUES ({$pageId},1,'rb03-15-test-page','Duplicate','Body','DRAFT',{$userId},'{$now}')"), 'Duplicate CMS revision number was not rejected.');

$guard = new PolymorphicReferenceGuard($pdo);
$guard->assertRecordExists('halaman_cms', $pageId);
$navigationPolicy = new CmsNavigationTargetPolicy($guard, ['unban.ac.id']);
$navigationPolicy->assertValid('PAGE', $pageId, null);
$navigationPolicy->assertValid('ROUTE', null, '/informasi');
$navigationPolicy->assertValid('EXTERNAL', null, 'https://unban.ac.id/kemahasiswaan');
$rejects(fn() => $navigationPolicy->assertValid('ROUTE', null, 'https://evil.example'), 'Arbitrary route/URL was accepted as an internal route.');
$rejects(fn() => $navigationPolicy->assertValid('EXTERNAL', null, 'http://unban.ac.id'), 'Non-HTTPS external destination was accepted.');
$rejects(fn() => $navigationPolicy->assertValid('EXTERNAL', null, 'https://evil.example'), 'Non-allowlisted external host was accepted.');
$pdo->prepare("INSERT INTO cms_site_setting (setting_key,value_text,is_public,updated_by_user_id,updated_at) VALUES ('site_title','SIMKAMA UNBAN',1,?,?)")->execute([$userId,$now]);
// Scope existence is tested only when an authorized institutional master row exists; no fake master data is seeded.
$rejects(fn() => $guard->assertRecordExists('arbitrary_table', 1), 'Unknown polymorphic type was accepted.');
$rejects(fn() => $guard->assertRecordExists('halaman_cms', 999999999), 'Missing polymorphic target was accepted.');
$rejects(fn() => $guard->assertRecordExists('halaman_cms', '1 OR 1=1'), 'Injected polymorphic ID was accepted.');

$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn();
$fks=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn();
$assert($tables === 64, 'Expected 64 total tables after eight CMS tables; got '.$tables);
$assert($fks === 73, 'Expected 73 total FKs after RB03-14 and CMS actor/content FKs; got '.$fks);
$indexes=(int)$pdo->query("SELECT COUNT(DISTINCT CONCAT(table_name,':',index_name)) FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name <> 'PRIMARY'")->fetchColumn();
$result=[
 'work_id'=>'P65-RB.03-15',
 'status'=>'PASS — identity/CMS migration and guard tests in disposable database',
 'dbms_version'=>(string)$pdo->query('SELECT VERSION()')->fetchColumn(),
 'inventory'=>['tables'=>$tables,'columns'=>$columns,'foreign_keys'=>$fks,'secondary_indexes'=>$indexes],
 'checks'=>[
  'base_and_rb03_14_import'=>true,
  'username_normalization'=>true,
  'invalid_username_rejected'=>true,
  'duplicate_username_rejected'=>true,
  'username_preflight_clean_fixture'=>true,
  'shared_contact_email_allowed'=>true,
  'cms_page_revision_navigation_faq_persistence'=>true,
  'duplicate_page_slug_rejected'=>true,
  'duplicate_page_version_rejected'=>true,
  'allowlisted_polymorphic_reference'=>true,
  'unknown_type_rejected'=>true,
  'missing_target_rejected'=>true,
  'injection_id_rejected'=>true,
  'navigation_page_route_external_policy'=>true,
  'unknown_route_and_unapproved_external_host_rejected'=>true,
  'cms_site_setting_persistence'=>true
 ],
 'new_integrity_manifest'=>[
  'base_schema_sha256'=>hash_file('sha256',__DIR__.'/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql'),
  'rb03_14_fk_delta_sha256'=>hash_file('sha256',__DIR__.'/../../rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql'),
  'rb03_15_identity_cms_delta_sha256'=>hash_file('sha256',__DIR__.'/../migrations/RB03-15-IDENTITY-CMS-DELTA.sql'),
  'username_preflight_sha256'=>hash_file('sha256',__DIR__.'/../migrations/RB03-15-USERNAME-PREFLIGHT.sql'),
  'username_policy_sha256'=>hash_file('sha256',__DIR__.'/../src/Domain/Identity/UsernamePolicy.php'),
  'polymorphic_guard_sha256'=>hash_file('sha256',__DIR__.'/../src/Domain/Reference/PolymorphicReferenceGuard.php'),
  'cms_navigation_policy_sha256'=>hash_file('sha256',__DIR__.'/../src/Domain/Content/CmsNavigationTargetPolicy.php'),
  'cms_navigation_policy_sha256'=>hash_file('sha256',__DIR__.'/../src/Domain/Content/CmsNavigationTargetPolicy.php')
 ],
 'limitations'=>[
  'Disposable CI only; no production or InfinityFree execution.',
  'No full UI/controller integration, publication workflow, media scanning integration, or authorization/SoD test.',
  'No official institutional master data or role assignments seeded.',
  'Email remains non-unique and not a login/recovery identifier pending verified identity policy.',
  'Historical embedded checksum remains untrusted/unresolved; it is not used as an integrity anchor.'
 ]
];
$out=__DIR__.'/../../../dist/RB03-15-'.(getenv('DB_ENGINE')?:'engine').'-verification.json';
@mkdir(dirname($out),0777,true);
file_put_contents($out,json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),PHP_EOL;
