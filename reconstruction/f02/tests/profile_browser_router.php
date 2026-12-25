<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';
require_once __DIR__.'/../src/CmsPublicDirectoryController.php';

use Simkama\\F02\\CmsPublicDirectoryController;
use Simkama\\Http\\HttpRequest;

$request=HttpRequest::fromGlobals();
$profiles=[
 ['slug'=>'profil-kemahasiswaan','title'=>'Profil Kemahasiswaan','summary'=>'Informasi kemahasiswaan yang telah disetujui untuk publikasi.','category'=>'Profil'],
 ['slug'=>'tata-kelola-kemahasiswaan','title'=>'Tata Kelola Kemahasiswaan','summary'=>'Informasi tata kelola yang disetujui untuk publikasi.','category'=>'Tata Kelola']
];
$controller=new CmsPublicDirectoryController(static function(string $type,array $filters)use($profiles):array{
 if($type!=='PROFILE')return ['items'=>[],'page'=>1,'page_count'=>0];
 $items=$profiles;
 $search=trim((string)($filters['search']??''));
 if($search!=='')$items=array_values(array_filter($items,static fn(array $item):bool=>stripos($item['title'].' '.$item['summary'].' '.$item['category'],$search)!==false));
 return ['items'=>$items,'page'=>1,'page_size'=>10,'total'=>count($items),'page_count'=>$items?1:0];
});
$controller->handle($request)->send();
