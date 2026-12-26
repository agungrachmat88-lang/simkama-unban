<?php
declare(strict_types=1);

require_once __DIR__ . '/../../rb03-16/src/Exceptions.php';
require_once __DIR__ . '/../../cms-003/src/CmsPageService.php';
require_once __DIR__ . '/../../cms-003/src/CmsPageHttpController.php';
require_once __DIR__ . '/../../rb03-19/src/HttpRequest.php';
require_once __DIR__ . '/../../rb03-19/src/HttpResponse.php';

use Simkama\\Cms\\CmsPageHttpController;
use Simkama\\Http\\HttpRequest;

$called = null;
$controller = new CmsPageHttpController(
    static fn(?string $token): ?array => $token === 'valid-session' ? ['user_id'=>9] : null,
    static function(array $principal, ?string $csrf): void {
        if ($csrf !== 'valid-csrf') throw new \\Simkama\\Security\\CsrfRejected('csrf');
    },
    static function(string $action, array $args) use (&$called): mixed {
        $called = ['action'=>$action,'args'=>$args];
        return null;
    },
    'https://simkama.example.ac.id'
);
$headers = ['origin'=>'https://simkama.example.ac.id','content-type'=>'application/json','x-csrf-token'=>'valid-csrf'];
$body = json_encode(['seo_title'=>'SEO title','seo_description'=>'SEO description','canonical_path'=>'/pages/example','robots_index'=>true,'robots_follow'=>true], JSON_THROW_ON_ERROR);
$request = new HttpRequest('PUT','/api/v1/cms/pages/44/seo',$headers,['__Host-simkama_session'=>'valid-session'],$body);
$response = $controller->handle($request);
$checks = [];
$checks['SEO update route accepted with session, origin and CSRF'] = $response->status === 200;
$checks['SEO update delegates exact page id and actor'] = is_array($called) && $called['action'] === 'seo_save' && $called['args']['id'] === 44 && $called['args']['actor_id'] === 9;
$checks['SEO update payload is forwarded'] = is_array($called) && ($called['args']['input']['seo_title'] ?? null) === 'SEO title';
$badOrigin = $controller->handle(new HttpRequest('PUT','/api/v1/cms/pages/44/seo',['origin'=>'https://attacker.example','content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],['__Host-simkama_session'=>'valid-session'],$body));
$checks['cross-origin SEO update rejected'] = $badOrigin->status === 403;
$unauthenticated = $controller->handle(new HttpRequest('PUT','/api/v1/cms/pages/44/seo',$headers,['__Host-simkama_session'=>'bad-session'],$body));
$checks['unauthenticated SEO update rejected'] = $unauthenticated->status === 401;
foreach ($checks as $name=>$pass) echo ($pass?'PASS':'FAIL').' | '.$name.PHP_EOL;
$passed=count(array_filter($checks));$failed=count($checks)-$passed;
echo "CMS-011 SEO HTTP route: {$passed}/".count($checks)." PASS".PHP_EOL;
exit($failed===0?0:1);
