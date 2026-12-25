<?php
declare(strict_types=1);

require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../src/CmsScholarshipHttpController.php';

use Simkama\Cms008\CmsScholarshipHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\CsrfRejected;

$actions=[];
$controller=new CmsScholarshipHttpController(
 static fn(?string $token):?array=>$token==='valid'?['user_id'=>9]:null,
 static function(array $principal,?string $csrf):void{if($csrf!=='csrf-ok')throw new CsrfRejected('internal detail');},
 static function(string $action,array $args)use(&$actions):mixed{$actions[]=$action;return match($action){'create'=>91,'public_list'=>['items'=>[],'total'=>0,'period'=>'active'],'public_detail'=>['slug'=>$args['slug'],'page_type'=>'SCHOLARSHIP'],default=>['action'=>$action,'id'=>$args['id']??null,'status'=>'DRAFT']};},
 'https://simkama.test'
);
$headers=['origin'=>'https://simkama.test','content-type'=>'application/json','x-csrf-token'=>'csrf-ok'];
$request=static fn(string $method,string $path,array $h=[],array $cookies=[],string $body='',array $query=[]):HttpRequest=>new HttpRequest($method,$path,$h,$cookies,$body,$query);
$checks=[];
$checks['unauthenticated scholarship list rejected']=$controller->handle($request('GET','/api/v1/cms/scholarships'))->status===401;
$checks['authenticated scholarship list read']=$controller->handle($request('GET','/api/v1/cms/scholarships',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated scholarship detail read']=$controller->handle($request('GET','/api/v1/cms/scholarships/91',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['authenticated protected scholarship preview']=$controller->handle($request('GET','/api/v1/cms/scholarships/91/preview',[],['__Host-simkama_session'=>'valid']))->status===200;
$checks['missing Origin rejected']=$controller->handle($request('POST','/api/v1/cms/scholarships',['content-type'=>'application/json'],['__Host-simkama_session'=>'valid'],'{}'))->status===403;
$checks['valid Origin and CSRF allow scholarship draft create']=$controller->handle($request('POST','/api/v1/cms/scholarships',$headers,['__Host-simkama_session'=>'valid'],'{}'))->status===201;
$badHeaders=$headers;$badHeaders['x-csrf-token']='bad';
$checks['bad CSRF rejected']=$controller->handle($request('POST','/api/v1/cms/scholarships',$badHeaders,['__Host-simkama_session'=>'valid'],'{}'))->status===403;
$create=$controller->handle($request('POST','/api/v1/cms/scholarships',$headers,['__Host-simkama_session'=>'valid'],'{"title":"Scholarship"}'));
$checks['scholarship draft create returns id']=$create->status===201&&json_decode($create->body,true)['scholarship_id']===91;
$checks['scholarship draft update protected']=$controller->handle($request('PUT','/api/v1/cms/scholarships/91',$headers,['__Host-simkama_session'=>'valid'],'{"title":"Updated"}'))->status===200;
$checks['scholarship publish protected']=$controller->handle($request('POST','/api/v1/cms/scholarships/91/publish',$headers,['__Host-simkama_session'=>'valid'],'{}'))->status===200;
$checks['public scholarship list requires no session']=$controller->handle($request('GET','/api/v1/public/scholarships',[],[], '',['period'=>'active']))->status===200;
$checks['public scholarship detail requires no session']=$controller->handle($request('GET','/api/v1/public/scholarships/beasiswa-unggulan'))->status===200;
$checks['malformed scholarship slug rejected']=$controller->handle($request('GET','/api/v1/public/scholarships/%2e%2e'))->status===404;
$checks['unsupported method rejected']=$controller->handle($request('DELETE','/api/v1/cms/scholarships/91'))->status===404;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
foreach($checks as $name=>$ok)echo ($ok?'PASS':'FAIL').' | '.$name.PHP_EOL;
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo 'CMS-008 HTTP contract: '.count($checks).'/'.count($checks).' PASS'.PHP_EOL;
