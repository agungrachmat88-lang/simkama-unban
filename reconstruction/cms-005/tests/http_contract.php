<?php
declare(strict_types=1);

use Simkama\Http\AuthHttpController;
use Simkama\Http\CmsPageHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';
require_once __DIR__.'/../../../reconstruction/cms-003/src/CmsPageHttpController.php';

$checks=0;
$assert=static function(bool $ok,string $message)use(&$checks):void{if(!$ok)throw new RuntimeException($message);$checks++;};
$token=str_repeat('a',64);$csrf=str_repeat('b',64);$newCsrf=str_repeat('c',64);
$principal=['user_id'=>7,'session_id'=>91,'username'=>'cms.editor','expires_in'=>7200];
$refreshCount=0;$cleared=false;$issued=null;
$auth=new AuthHttpController(
 static fn(string $u,string $p,string $ip):array=>['session'=>['session_token'=>$token,'csrf_token'=>$csrf,'expires_in'=>7200]],
 static fn(?string $bearer):?array=>$bearer===$token?$principal:null,
 static function(array $p,?string $provided)use($csrf):void{if($provided!==$csrf)throw new CsrfRejected('invalid');},
 static function(array $p):void{},
 static function(string $value,int $expires)use(&$issued):void{$issued=[$value,$expires];},
 static function()use(&$cleared):void{$cleared=true;},
 'https://simkama.test',
 static function(array $p,string $ip)use(&$refreshCount,$newCsrf):string{$refreshCount++;return $newCsrf;},
 static fn(int $user):array=>['CMS_DASHBOARD_VIEW'=>true,'CMS_PAGE_READ'=>true,'CMS_PAGE_CREATE'=>true,'CMS_PAGE_EDIT'=>true,'CMS_PAGE_PREVIEW'=>true,'CMS_PAGE_PUBLISH'=>false]
);
$origin=['origin'=>'https://simkama.test'];
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/session',$origin,[],''));$assert($r->status===401,'Cookie-less session bootstrap was accepted.');
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/session',['origin'=>'https://evil.test'],['__Host-simkama_session'=>$token],''));$assert($r->status===403,'Cross-origin session bootstrap was accepted.');
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/session',$origin,['__Host-simkama_session'=>$token],''));$data=json_decode($r->body,true);
$assert($r->status===200&&$data['authenticated']===true,'Valid cookie session did not rehydrate.');
$assert($data['csrf_token']===$newCsrf&&$refreshCount===1,'CSRF token was not rotated.');
$assert($data['username']==='cms.editor'&&$data['expires_in']===7200,'Session identity/expiry missing.');
$assert($data['permissions']['CMS_PAGE_READ']===true&&$data['permissions']['CMS_PAGE_PUBLISH']===false,'Effective permission flags mismatch.');
$assert(!array_key_exists('session_token',$data)&&!str_contains($r->body,$token),'Bearer token leaked from session bootstrap.');
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/session',$origin,['__Host-simkama_session'=>$token],'{}'));$assert($r->status===422,'Session bootstrap accepted an unexpected body.');
$r=$auth->handle(new HttpRequest('GET','/api/v1/auth/session',$origin,['__Host-simkama_session'=>$token],''));$assert($r->status===404,'Session bootstrap accepted a non-POST method.');
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/logout',['origin'=>'https://simkama.test','x-csrf-token'=>str_repeat('0',64)],['__Host-simkama_session'=>$token],'{}'));$assert($r->status===403,'Logout accepted invalid CSRF.');
$r=$auth->handle(new HttpRequest('POST','/api/v1/auth/logout',['origin'=>'https://simkama.test','x-csrf-token'=>$csrf],['__Host-simkama_session'=>$token],'{}'));$assert($r->status===200&&$cleared,'Valid logout did not clear cookie.');

$cms=new CmsPageHttpController(
 static fn(?string $bearer):?array=>$bearer===$token?$principal:null,
 static function(array $p,?string $provided)use($csrf):void{if($provided!==$csrf)throw new CsrfRejected('invalid');},
 static function(string $action,array $args)use($token):mixed{
  if($action==='list'){if($args['actor_id']!==7)throw new AuthorizationDenied('denied');return ['items'=>[],'page'=>$args['filters']['page']??'1','page_size'=>20,'total'=>0,'page_count'=>0];}
  if($action==='dashboard')return ['draft_count'=>2,'published_count'=>3,'expiring_soon_count'=>1];
  if($action==='create')return 45;
  if($action==='detail')return ['id'=>$args['id'],'title'=>'Detail'];
  if($action==='preview')return ['id'=>$args['id'],'title'=>'Preview','body'=>'<script>inert</script>','status'=>'DRAFT'];
  if($action==='public')return ['slug'=>$args['slug'],'status'=>'PUBLISHED'];
  throw new RuntimeException('unexpected action');
 },
 'https://simkama.test'
);
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages',$origin,['__Host-simkama_session'=>$token],'',['page'=>'2','page_size'=>'10']));$data=json_decode($r->body,true);
$assert($r->status===200&&$data['page']==='2','Protected page list route failed or query was dropped.');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/dashboard',$origin,['__Host-simkama_session'=>$token],''));$data=json_decode($r->body,true);
$assert($r->status===200&&$data['published_count']===3,'Dashboard route failed.');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages/23',$origin,['__Host-simkama_session'=>$token],''));$data=json_decode($r->body,true);
$assert($r->status===200&&$data['id']===23,'Page detail route failed.');
$largeBody=json_encode(['title'=>'Large body','slug'=>'large-body','body'=>str_repeat('x',20000),'page_type'=>'GENERAL'],JSON_THROW_ON_ERROR);
$r=$cms->handle(new HttpRequest('POST','/api/v1/cms/pages',['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>$csrf],['__Host-simkama_session'=>$token],$largeBody));$data=json_decode($r->body,true);
$assert($r->status===201&&$data['page_id']===45,'CMS editor request body above 16 KiB was rejected or truncated.');
$frontController=file_get_contents(__DIR__.'/../../../reconstruction/rb03-19/public/index.php');
$assert(is_string($frontController)&&str_contains($frontController,"\$request->path==='/api/v1/cms/dashboard'"),'Front controller does not dispatch dashboard endpoint to CMS controller.');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages/0',$origin,['__Host-simkama_session'=>$token],''));$assert($r->status===404,'Invalid page identifier route was accepted.');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages',$origin,[],'',['page'=>'1']));$assert($r->status===401,'Unauthenticated page list was accepted.');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages/23/preview',$origin,['__Host-simkama_session'=>$token],''));$assert($r->status===200,'CMS-003 preview route regressed.');

echo "CMS-005 HTTP contract: {$checks}/16 assertions PASS\n";
