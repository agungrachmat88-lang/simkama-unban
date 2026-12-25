<?php
declare(strict_types=1);

require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';
require_once __DIR__.'/../src/CmsFaqPublicController.php';

use Simkama\Cms\CmsPageValidation;
use Simkama\Cms009\CmsFaqPublicController;
use Simkama\Http\HttpRequest;

$sample=['items'=>[
 ['slug'=>'faq-pengajuan-surat','title'=>'Bagaimana mengajukan surat?','summary'=>'&lt;script&gt;alert(1)&lt;/script&gt;','category'=>'Administrasi','published_at'=>'2026-12-25 08:00:00'],
 ['slug'=>'faq-beasiswa','title'=>'Kapan beasiswa dibuka?','summary'=>'Lihat informasi resmi.','category'=>'Beasiswa','published_at'=>'2026-12-24 08:00:00']
],'page'=>1,'page_size'=>10,'total'=>2,'page_count'=>1];
$queries=[];
$controller=new CmsFaqPublicController(static function(array $query)use(&$queries,$sample):array{
 $queries[]=$query;
 if(($query['page']??null)==='0')throw new CmsPageValidation('Invalid pagination.');
 if(($query['search']??'')==='explode')throw new RuntimeException('database private details');
 return $sample;
});
$request=static fn(string $method,string $path,array $query=[]):HttpRequest=>new HttpRequest($method,$path,[],[],'',$query);
$checks=[];
$html=$controller->handle($request('GET','/faq'));
$checks['public FAQ directory returns 200']=$html->status===200;
$checks['FAQ directory lists questions and canonical page links']=str_contains($html->body,'Bagaimana mengajukan surat?')&&str_contains($html->body,'/pages/faq-pengajuan-surat');
$checks['FAQ category and summary are rendered']=str_contains($html->body,'Administrasi')&&str_contains($html->body,'&amp;lt;script&amp;gt;');
$checks['FAQ output escapes untrusted content']=!str_contains($html->body,'<script>')&&str_contains($html->body,'&amp;lt;script&amp;gt;');
$api=$controller->handle($request('GET','/api/v1/public/faq',['category'=>'Administrasi']));
$payload=json_decode($api->body,true);
$checks['public FAQ JSON endpoint returns safe list and metadata']=$api->status===200&&is_array($payload)&&$payload['total']===2&&$payload['items'][0]['slug']==='faq-pengajuan-surat';
$checks['JSON response omits internal IDs and audit fields']=!str_contains($api->body,'author_user_id')&&!str_contains($api->body,'revision_id')&&!str_contains($api->body,'audit');
$checks['query filters are passed to bounded service']=$queries[1]===['category'=>'Administrasi'];
$bad=$controller->handle($request('GET','/faq',['page'=>'0']));
$checks['invalid query parameters return generic 400']=$bad->status===400&&!str_contains($bad->body,'Invalid pagination');
$failure=$controller->handle($request('GET','/faq',['search'=>'explode']));
$checks['service errors return generic 503 without internal details']=$failure->status===503&&!str_contains($failure->body,'database private details');
$badApi=$controller->handle($request('GET','/api/v1/public/faq',['page'=>'0']));
$checks['invalid JSON API query returns generic error']=$badApi->status===400&&json_decode($badApi->body,true)['error']==='invalid_request';
$checks['unsupported method is rejected']=$controller->handle($request('POST','/faq'))->status===404;
$checks['unknown path is rejected']=$controller->handle($request('GET','/faq/faq-pengajuan-surat'))->status===404;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
foreach($checks as $name=>$ok)echo ($ok?'PASS':'FAIL').' | '.$name.PHP_EOL;
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo 'CMS-009 HTTP contract: '.count($checks).'/'.count($checks).' PASS'.PHP_EOL;
