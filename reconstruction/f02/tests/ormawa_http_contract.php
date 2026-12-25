<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../src/OrmawaDirectoryController.php';
use Simkama\F02\OrmawaDirectoryController;
use Simkama\Http\HttpRequest;
$sample=['items'=>[['entity_type'=>'ORMAWA','entity_code'=>'ORG-CI-A','name'=>'Fixture Organization','category'=>'Organisasi','summary'=>'Approved summary','published_at'=>'2026-12-25 00:00:00']], 'page'=>1,'page_size'=>10,'total'=>1,'page_count'=>1];
$calls=[];
$controller=new OrmawaDirectoryController(
 static function(array $filters)use(&$calls,$sample):array{$calls[]=$filters;return $sample;},
 static function(string $type,string $code)use(&$calls):?array{$calls[]=[$type,$code];if($type==='ORMAWA'&&$code==='ORG-CI-A')return ['entity_type'=>'ORMAWA','entity_code'=>$code,'name'=>'Fixture Organization','category'=>'Organisasi','summary'=>'Approved summary','description'=>'Public approved description'];return null;}
);
$request=static fn(string $method,string $path,array $query=[]):HttpRequest=>new HttpRequest($method,$path,[],[],'',$query);
$checks=[];
$list=$controller->handle($request('GET','/organisasi'));
$checks['directory returns 200']=$list->status===200;
$checks['directory title is present']=str_contains($list->body,'Organisasi &amp; UKM');
$checks['listing links use canonical same-route detail query']=str_contains($list->body,'/organisasi?type=ORMAWA&amp;code=ORG-CI-A');
$emptyController=new OrmawaDirectoryController(static fn(array $filters):array=>['items'=>[],'page'=>1,'page_size'=>10,'total'=>0,'page_count'=>0],static fn(string $type,string $code):?array=>null);\n$empty=$emptyController->handle($request('GET','/organisasi'));\n$checks['empty state explains verification and approval gate']=str_contains($empty->body,'div class="empty"')&&str_contains($empty->body,'diverifikasi dan disetujui');\n$checks['empty state does not fabricate organization records']=!str_contains($empty->body,'Fixture Organization');
$checks['filter passes ORMAWA type']=$controller->handle($request('GET','/organisasi',['type'=>'ORMAWA']))->status===200&&$calls[1]['type']==='ORMAWA';
$detail=$controller->handle($request('GET','/organisasi',['type'=>'ORMAWA','code'=>'ORG-CI-A']));
$checks['detail displays approved public summary and description']=$detail->status===200&&str_contains($detail->body,'Public approved description');
$missing=$controller->handle($request('GET','/organisasi',['type'=>'UKM','code'=>'NO-SUCH-CODE']));
$checks['unavailable detail is 404 and does not disclose data']=$missing->status===404&&!str_contains($missing->body,'Fixture Organization');
$invalid=$controller->handle($request('GET','/organisasi',['type'=>'ADMIN']));
$checks['invalid type returns generic 400']=$invalid->status===400&&!str_contains($invalid->body,'Invalid directory type');
$checks['unsupported route is not exposed']=$controller->handle($request('GET','/prestasi'))->status===404;
$checks['mutation method is rejected']=$controller->handle($request('POST','/organisasi'))->status===404;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
foreach($checks as $name=>$ok)echo ($ok?'PASS':'FAIL').' | '.$name.PHP_EOL;
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo 'F02-P03 HTTP contract: '.count($checks).'/'.count($checks).' PASS'.PHP_EOL;
