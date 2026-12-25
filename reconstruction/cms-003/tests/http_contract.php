<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../src/CmsPageHttpController.php';

use Simkama\Cms\CmsPageHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\CsrfRejected;

$controller=new CmsPageHttpController(
    static fn(?string $token):?array=>$token==='valid'?['user_id'=>7]:null,
    static function(array $principal,?string $csrf):void { if($csrf!=='csrf-ok') throw new CsrfRejected('csrf'); },
    static fn(string $action,array $args):mixed=>['action'=>$action,'id'=>$args['id']??null,'status'=>$action==='public'?'PUBLISHED':'OK'],
    'https://simkama.test'
);
$checks=[];
$checks['unauthenticated create']=$controller->handle(new HttpRequest('POST','/api/v1/cms/pages',['content-type'=>'application/json','origin'=>'https://simkama.test'],[], '{"slug":"about","title":"About","body":"Text"}'))->status===401;
$checks['missing origin rejected']=$controller->handle(new HttpRequest('POST','/api/v1/cms/pages',['content-type'=>'application/json'],['__Host-simkama_session'=>'valid'], '{"slug":"about","title":"About","body":"Text"}'))->status===403;
$checks['foreign origin rejected']=$controller->handle(new HttpRequest('POST','/api/v1/cms/pages',['content-type'=>'application/json','origin'=>'https://evil.test','x-csrf-token'=>'csrf-ok'],['__Host-simkama_session'=>'valid'], '{"slug":"about","title":"About","body":"Text"}'))->status===403;
$checks['invalid csrf rejected']=$controller->handle(new HttpRequest('POST','/api/v1/cms/pages',['content-type'=>'application/json','origin'=>'https://simkama.test','x-csrf-token'=>'bad'],['__Host-simkama_session'=>'valid'], '{"slug":"about","title":"About","body":"Text"}'))->status===403;
$checks['public published read']=$controller->handle(new HttpRequest('GET','/api/v1/public/pages/about'))->status===200;
$checks['unauthenticated page list rejected']=$controller->handle(new HttpRequest('GET','/api/v1/cms/pages'))->status===401;
$checks['authenticated page list read without CSRF']=$controller->handle(new HttpRequest('GET','/api/v1/cms/pages',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated page detail read']=$controller->handle(new HttpRequest('GET','/api/v1/cms/pages/41',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated protected preview read']=$controller->handle(new HttpRequest('GET','/api/v1/cms/pages/41/preview',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated dashboard read']=$controller->handle(new HttpRequest('GET','/api/v1/cms/dashboard',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['unsupported CMS method rejected']=$controller->handle(new HttpRequest('DELETE','/api/v1/cms/pages'))->status===404;
$checks['malformed public route rejected']=$controller->handle(new HttpRequest('GET','/api/v1/public/pages/%2e%2e'))->status===404;
$checks['authenticated draft creation']=$controller->handle(new HttpRequest('POST','/api/v1/cms/pages',['content-type'=>'application/json','x-csrf-token'=>'csrf-ok','origin'=>'https://simkama.test'],['__Host-simkama_session'=>'valid'], '{"slug":"about","title":"About","body":"Plain text"}'))->status===201;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
if($failed){fwrite(STDERR,"FAIL: ".implode(', ',$failed)."\n");exit(1);}
echo 'CMS-003 HTTP contract: '.count($checks).'/'.count($checks)." PASS\n";
