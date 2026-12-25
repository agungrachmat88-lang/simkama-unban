<?php
declare(strict_types=1);

require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../src/CmsEventHttpController.php';

use Simkama\Cms007\CmsEventHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\CsrfRejected;

$actions=[];
$controller=new CmsEventHttpController(
 static fn(?string $token):?array=>$token==='valid'?['user_id'=>9]:null,
 static function(array $principal,?string $csrf):void{if($csrf!=='csrf-ok')throw new CsrfRejected('internal detail');},
 static function(string $action,array $args)use(&$actions):mixed{$actions[]=$action;return match($action){'create'=>81,'public_list'=>['items'=>[],'total'=>0],'public_detail'=>['slug'=>$args['slug'],'page_type'=>'EVENT'],default=>['action'=>$action,'id'=>$args['id']??null,'status'=>'DRAFT']};},
 'https://simkama.test'
);
$headers=['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>'csrf-ok'];
$request=static fn(string $method,string $path,array $h=[],array $cookies=[],string $body='',array $query=[]):HttpRequest=>new HttpRequest($method,$path,$h,$cookies,$body,$query);
$checks=[];
$checks['unauthenticated event list rejected']=$controller->handle($request('GET','/api/v1/cms/events'))->status===401;
$checks['authenticated event list read']=$controller->handle($request('GET','/api/v1/cms/events',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated event detail read']=$controller->handle($request('GET','/api/v1/cms/events/81',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated protected event preview']=$controller->handle($request('GET','/api/v1/cms/events/81/preview',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['missing Origin rejected']=$controller->handle($request('POST','/api/v1/cms/events',['content-type'=>'application/json'],['__Host-simkama_session'=>'valid'],'{}'))->status===403;
$checks['valid Origin and CSRF allow event draft create']=$controller->handle($request('POST','/api/v1/cms/events',$headers,['__Host-simkama_session'=>'valid'],'{}'))->status===201;
$badHeaders=$headers;$badHeaders['x-csrf-token']='bad';
$checks['bad CSRF rejected']=$controller->handle($request('POST','/api/v1/cms/events',$badHeaders,['__Host-simkama_session'=>'valid'],'{}'))->status===403;
$create=$controller->handle($request('POST','/api/v1/cms/events',$headers,['__Host-simkama_session'=>'valid'],'{"title":"Event"}'));
$checks['event draft create returns id']=$create->status===201&&json_decode($create->body,true)['event_id']===81;
$checks['event draft update protected']=$controller->handle($request('PUT','/api/v1/cms/events/81',$headers,['__Host-simkama_session'=>'valid'],'{"title":"Updated"}'))->status===200;
$checks['event publish protected']=$controller->handle($request('POST','/api/v1/cms/events/81/publish',$headers,['__Host-simkama_session'=>'valid'],'{}'))->status===200;
$checks['public agenda list requires no session']=$controller->handle($request('GET','/api/v1/public/agenda',[],[], '',['period'=>'upcoming']))->status===200;
$checks['public agenda detail requires no session']=$controller->handle($request('GET','/api/v1/public/agenda/seminar-informatika'))->status===200;
$checks['malformed event slug rejected']=$controller->handle($request('GET','/api/v1/public/agenda/%2e%2e'))->status===404;
$checks['unsupported method rejected']=$controller->handle($request('DELETE','/api/v1/cms/events/81'))->status===404;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
foreach($checks as $name=>$ok)echo ($ok?'PASS':'FAIL').' | '.$name.PHP_EOL;
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo 'CMS-007 HTTP contract: '.count($checks).'/'.count($checks).' PASS'.PHP_EOL;
