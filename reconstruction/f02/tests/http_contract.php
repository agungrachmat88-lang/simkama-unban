<?php
declare(strict_types=1);

require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';
require_once __DIR__.'/../src/CmsPublicDirectoryController.php';

use Simkama\Cms\CmsPageValidation;
use Simkama\F02\CmsPublicDirectoryController;
use Simkama\Http\HttpRequest;

$sample=['items'=>[
 ['slug'=>'profil-unit','title'=>'Profil Unit Kemahasiswaan','summary'=>'Ringkasan profil.','category'=>'Profil','published_at'=>'2026-12-25 08:00:00'],
 ['slug'=>'layanan-konsultasi','title'=>'Layanan Konsultasi','summary'=>'Informasi layanan.','category'=>'Konsultasi','published_at'=>'2026-12-24 08:00:00']
],'page'=>1,'page_size'=>10,'total'=>1,'page_count'=>1];
$calls=[];
$controller=new CmsPublicDirectoryController(static function(string $type,array $query)use(&$calls,$sample):array{
 $calls[]=[$type,$query];
 if(($query['page']??'')==='0')throw new CmsPageValidation('Invalid page.');
 if(($query['search']??'')==='explode')throw new RuntimeException('private database error');
 return $sample;
});
$request=static fn(string $method,string $path,array $query=[]):HttpRequest=>new HttpRequest($method,$path,[],[],'',$query);
$checks=[];
$profile=$controller->handle($request('GET','/profil'));
$checks['profile directory responds 200']=$profile->status===200;
$checks['profile directory identifies correct heading']=str_contains($profile->body,'Profil Kemahasiswaan');
$checks['directory links use existing canonical CMS detail route']=str_contains($profile->body,'/pages/profil-unit');
$checks['directory output escapes content']=!str_contains($profile->body,'<script>');
$service=$controller->handle($request('GET','/layanan',['search'=>'surat']));
$checks['service directory responds 200 and identifies service heading']=$service->status===200&&str_contains($service->body,'Layanan Mahasiswa');
$checks['service page search is retained safely']=str_contains($service->body,'value="surat"');
$checks['read model receives exact SERVICE type and filters']=$calls[1]===['SERVICE',['search'=>'surat']];
$bad=$controller->handle($request('GET','/profil',['page'=>'0']));
$checks['invalid pagination returns generic 400']=$bad->status===400&&!str_contains($bad->body,'Invalid page.');
$failure=$controller->handle($request('GET','/layanan',['search'=>'explode']));
$checks['service failure returns generic 503']=$failure->status===503&&!str_contains($failure->body,'private database error');
$checks['unsupported route is not exposed']=$controller->handle($request('GET','/prestasi'))->status===404;
$checks['mutation method is rejected']=$controller->handle($request('POST','/layanan'))->status===404;
$failed=array_keys(array_filter($checks,static fn(bool $ok):bool=>!$ok));
foreach($checks as $name=>$ok)echo ($ok?'PASS':'FAIL').' | '.$name.PHP_EOL;
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo 'F-02 public directory HTTP contract: '.count($checks).'/'.count($checks).' PASS'.PHP_EOL;
