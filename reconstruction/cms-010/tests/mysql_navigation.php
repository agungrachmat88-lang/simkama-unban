<?php
declare(strict_types=1);

use Simkama\Cms010\CmsNavigationHttpController;
use Simkama\Cms010\CmsNavigationService;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Simkama\Http\HttpRequest;

$host=getenv('DB_HOST')?:'127.0.0.1';$name=getenv('DB_NAME')?:'simkama_cms010_test';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASSWORD')?:'root';$port=getenv('DB_PORT')?:'3306';
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';

$ddl=[
"CREATE TABLE iam_permission(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_permission VARCHAR(100) NOT NULL UNIQUE)",
"CREATE TABLE iam_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kode_peran VARCHAR(60),nama_peran VARCHAR(120),status_aktif TINYINT NOT NULL)",
"CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED NOT NULL,permission_id BIGINT UNSIGNED NOT NULL,PRIMARY KEY(role_id,permission_id))",
"CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,role_id BIGINT UNSIGNED NOT NULL,periode_mulai DATETIME NOT NULL,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30) NOT NULL)",
"CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED NOT NULL,scope_type VARCHAR(40) NOT NULL,scope_ref_type VARCHAR(60) NOT NULL,scope_ref_id BIGINT UNSIGNED NOT NULL,valid_from DATETIME NOT NULL,valid_until DATETIME NULL)",
"CREATE TABLE security_audit_log(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,actor_user_id BIGINT UNSIGNED NULL,event_code VARCHAR(100) NOT NULL,object_type VARCHAR(60),object_id BIGINT UNSIGNED,event_at DATETIME NOT NULL,ip_address VARBINARY(16),metadata JSON NULL)",
"CREATE TABLE cms_page(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,slug VARCHAR(220) NOT NULL UNIQUE,page_type VARCHAR(40) NOT NULL,status VARCHAR(30) NOT NULL,published_at DATETIME NULL,valid_until DATETIME NULL)",
"CREATE TABLE cms_navigation(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,nav_code VARCHAR(60) NOT NULL UNIQUE,name VARCHAR(120) NOT NULL,status VARCHAR(20) NOT NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL)",
"CREATE TABLE cms_navigation_item(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,navigation_id BIGINT UNSIGNED NOT NULL,parent_item_id BIGINT UNSIGNED NULL,page_id BIGINT UNSIGNED NULL,label VARCHAR(120) NOT NULL,target_type VARCHAR(20) NOT NULL,target_value VARCHAR(500) NULL,sort_order INT NOT NULL DEFAULT 0,is_visible TINYINT(1) NOT NULL DEFAULT 1,KEY ix_nav_order(navigation_id,parent_item_id,sort_order))"
];
foreach($ddl as $sql)$pdo->exec($sql);
$checks=0;
$assert=static function(bool $ok,string $message)use(&$checks):void{if(!$ok)throw new RuntimeException($message);$checks++;};
$rejects=static function(callable $fn,string $message)use(&$checks):void{try{$fn();}catch(Throwable){$checks++;return;}throw new RuntimeException($message);};

$pdo->exec("INSERT INTO iam_permission(kode_permission) VALUES('CMS_NAVIGATION_READ'),('CMS_NAVIGATION_MANAGE')");
$pdo->exec("INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES('NAV_MANAGER','Navigation manager',1),('NAV_READER','Navigation reader',1),('NAV_NONE','No navigation access',1)");
$roles=$pdo->query('SELECT id FROM iam_peran ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
$permissions=$pdo->query('SELECT kode_permission,id FROM iam_permission')->fetchAll(PDO::FETCH_KEY_PAIR);
$pdo->exec("INSERT INTO iam_role_permission(role_id,permission_id) VALUES(".(int)$roles[0].",".(int)$permissions['CMS_NAVIGATION_READ']."),(".(int)$roles[0].",".(int)$permissions['CMS_NAVIGATION_MANAGE']."),(".(int)$roles[1].",".(int)$permissions['CMS_NAVIGATION_READ'].")");
foreach([101,102,103] as $i=>$userId){
 $q=$pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE')");
 $q->execute([$userId,(int)$roles[$i]]);$assignment=(int)$pdo->lastInsertId();
 $s=$pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'SYSTEM','SYSTEM',1,DATE_SUB(NOW(),INTERVAL 1 DAY))");
 $s->execute([$assignment]);
}
$pdo->exec("INSERT INTO cms_page(slug,page_type,status,published_at,valid_until) VALUES('public-profile','PROFILE','PUBLISHED',DATE_SUB(NOW(),INTERVAL 1 DAY),NULL),('draft-profile','PROFILE','DRAFT',NULL,NULL),('expired-profile','PROFILE','PUBLISHED',DATE_SUB(NOW(),INTERVAL 2 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY))");
$published=(int)$pdo->query("SELECT id FROM cms_page WHERE slug='public-profile'")->fetchColumn();
$draft=(int)$pdo->query("SELECT id FROM cms_page WHERE slug='draft-profile'")->fetchColumn();
$expired=(int)$pdo->query("SELECT id FROM cms_page WHERE slug='expired-profile'")->fetchColumn();

$service=CmsNavigationService::fromPdo($pdo);
$rejects(fn()=>$service->listForAdmin(103),'User without read permission was allowed.');
$assert($service->listForAdmin(102)===['navigation'=>null,'items'=>[]],'Reader should receive empty navigation before first item.');
$root=$service->saveItem(101,['label'=>'Beranda','target_type'=>'ROUTE','target_value'=>'/','sort_order'=>0,'is_visible'=>true]);
$child=$service->saveItem(101,['label'=>'Profil','target_type'=>'PAGE','page_id'=>$published,'parent_item_id'=>$root,'sort_order'=>1,'is_visible'=>true]);
$public=$service->publicNavigation();
$assert(count($public['items'])===1&&$public['items'][0]['label']==='Beranda','Public root navigation was not returned.');
$assert(count($public['items'][0]['children'])===1&&$public['items'][0]['children'][0]['href']==='/pages/public-profile','Published page target did not resolve to canonical page URL.');
$admin=$service->listForAdmin(102);
$assert(count($admin['items'])===2&&$admin['items'][1]['target_valid']===true,'Admin read model is incomplete.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Private','target_type'=>'ROUTE','target_value'=>'/admin','is_visible'=>true]),'Private route was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Unknown','target_type'=>'ROUTE','target_value'=>'/unknown','is_visible'=>true]),'Unknown route was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Draft','target_type'=>'PAGE','page_id'=>$draft,'is_visible'=>true]),'Draft page target was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Expired','target_type'=>'PAGE','page_id'=>$expired,'is_visible'=>true]),'Expired page target was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Duplicate','target_type'=>'ROUTE','target_value'=>'/news','is_visible'=>true]),'Duplicate root label was accepted after case folding.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Beranda','target_type'=>'ROUTE','target_value'=>'/news','is_visible'=>true]),'Duplicate root label was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Cycle','target_type'=>'ROUTE','target_value'=>'/news','parent_item_id'=>$child,'is_visible'=>true]),'Third hierarchy level was accepted.');
$rejects(fn()=>$service->saveItem(101,['id'=>$root,'label'=>'Cycle','target_type'=>'ROUTE','target_value'=>'/news','parent_item_id'=>$child,'is_visible'=>true]),'Parent-child cycle was accepted.');
$pdo->exec("INSERT INTO cms_navigation(nav_code,name,status,created_at,updated_at) VALUES('OTHER','Other','ACTIVE',NOW(),NOW())");
$other=(int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO cms_navigation_item(navigation_id,label,target_type,target_value) VALUES(?,'Other parent','ROUTE','/news')")->execute([$other]);
$otherParent=(int)$pdo->lastInsertId();
$rejects(fn()=>$service->saveItem(101,['label'=>'Cross','target_type'=>'ROUTE','target_value'=>'/news','parent_item_id'=>$otherParent,'is_visible'=>true]),'Cross-navigation parent was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'External','target_type'=>'EXTERNAL','target_value'=>'https://example.org/path','is_visible'=>true]),'External URL accepted without an explicit host allowlist.');
$allowlisted=CmsNavigationService::fromPdo($pdo,['example.org']);
$external=$allowlisted->saveItem(101,['label'=>'External','target_type'=>'EXTERNAL','target_value'=>'https://example.org/path','is_visible'=>true,'sort_order'=>10]);
$rejects(fn()=>$allowlisted->saveItem(101,['label'=>'Credential URL','target_type'=>'EXTERNAL','target_value'=>'https://user@example.org/path','is_visible'=>true]),'External URL with userinfo was accepted.');
$rejects(fn()=>$allowlisted->saveItem(101,['label'=>'Unsafe','target_type'=>'EXTERNAL','target_value'=>'javascript:alert(1)','is_visible'=>true]),'Unsafe scheme was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Bad visibility','target_type'=>'ROUTE','target_value'=>'/news','is_visible'=>'yes']),'Non-boolean visibility was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Bad sort','target_type'=>'ROUTE','target_value'=>'/news','sort_order'=>1001,'is_visible'=>true]),'Unbounded sort order was accepted.');
$rejects(fn()=>$service->saveItem(101,['label'=>'Extra','target_type'=>'ROUTE','target_value'=>'/news','is_visible'=>true,'unexpected'=>'x']),'Unexpected input field was accepted.');
$service->saveItem(101,['id'=>$root,'label'=>'Beranda','target_type'=>'ROUTE','target_value'=>'/','sort_order'=>0,'is_visible'=>false]);
$public=$service->publicNavigation();
$assert($public['items']===[],'Hidden parent or its child was exposed publicly.');
$service->saveItem(101,['id'=>$root,'label'=>'Beranda','target_type'=>'ROUTE','target_value'=>'/','sort_order'=>0,'is_visible'=>true]);
$assert((int)$pdo->query("SELECT COUNT(*) FROM security_audit_log WHERE event_code IN ('CMS_NAVIGATION_ITEM_CREATED','CMS_NAVIGATION_ITEM_UPDATED')")->fetchColumn()>=5,'Navigation mutations were not audited.');
$assert($external>0,'Allowlisted external destination could not be stored.');

$controller=new CmsNavigationHttpController(
 $service,
 static fn(?string $token):?array=>match($token){'manager'=>['user_id'=>101],'reader'=>['user_id'=>102],default=>null},
 static function(array $principal,?string $token):void{if($token!=='valid-csrf')throw new CsrfRejected('invalid');},
 'https://simkama.test'
);
$r=$controller->handle(new HttpRequest('GET','/api/v1/public/navigation',[],[],''));$assert($r->status===200,'Public navigation endpoint failed.');
$r=$controller->handle(new HttpRequest('GET','/api/v1/cms/navigation',[],[],''));$assert($r->status===401,'Unauthenticated admin read was accepted.');
$r=$controller->handle(new HttpRequest('GET','/api/v1/cms/navigation',[],['__Host-simkama_session'=>'reader'],''));$assert($r->status===200,'Authorized admin read failed.');
$r=$controller->handle(new HttpRequest('POST','/api/v1/cms/navigation/items',['origin'=>'https://evil.test','content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],['__Host-simkama_session'=>'manager'],'{"label":"Bad Origin","target_type":"ROUTE","target_value":"/news","is_visible":true}'));$assert($r->status===403,'Cross-origin mutation was accepted.');
$r=$controller->handle(new HttpRequest('POST','/api/v1/cms/navigation/items',['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>'wrong'],['__Host-simkama_session'=>'manager'],'{"label":"Bad CSRF","target_type":"ROUTE","target_value":"/news","is_visible":true}'));$assert($r->status===403,'Invalid CSRF mutation was accepted.');
$r=$controller->handle(new HttpRequest('POST','/api/v1/cms/navigation/items',['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],['__Host-simkama_session'=>'reader'],'{"label":"Read only","target_type":"ROUTE","target_value":"/news","is_visible":true}'));$assert($r->status===403,'Read-only principal was allowed to mutate navigation.');
$r=$controller->handle(new HttpRequest('POST','/api/v1/cms/navigation/items',['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],['__Host-simkama_session'=>'manager'],'{"label":"Kontak","target_type":"ROUTE","target_value":"/faq","is_visible":true}'));$assert($r->status===201,'Authorized navigation mutation failed.');
echo "CMS-010 navigation MySQL/HTTP integration: {$checks}/".($checks)." assertions PASS; routes, page windows, external allowlist, hierarchy, permissions, CSRF, Origin and audit verified\n";
