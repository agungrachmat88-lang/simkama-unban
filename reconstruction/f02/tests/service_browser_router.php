<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../../reconstruction/rb03-16/src/Exceptions.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';
require_once __DIR__.'/../src/CmsPublicDirectoryController.php';

use Simkama\F02\CmsPublicDirectoryController;
use Simkama\Http\HttpRequest;

$request=HttpRequest::fromGlobals();
$services=[
 ['slug'=>'panduan-surat-mahasiswa','title'=>'Panduan Surat Mahasiswa','summary'=>'Informasi persyaratan dan prosedur pengajuan surat yang telah diverifikasi.','category'=>'Administrasi'],
 ['slug'=>'konsultasi-kemahasiswaan','title'=>'Konsultasi Kemahasiswaan','summary'=>'Informasi kanal konsultasi resmi setelah diverifikasi pemilik layanan.','category'=>'Konsultasi']
];
$controller=new CmsPublicDirectoryController(static function(string $type,array $filters)use($services):array{
 if($type!=='SERVICE')return ['items'=>[],'page'=>1,'page_size'=>10,'total'=>0,'page_count'=>0];
 $items=$services;
 $search=trim((string)($filters['search']??''));
 if($search!=='')$items=array_values(array_filter($items,static fn(array $item):bool=>stripos($item['title'].' '.$item['summary'].' '.$item['category'],$search)!==false));
 return ['items'=>$items,'page'=>1,'page_size'=>10,'total'=>count($items),'page_count'=>$items?1:0];
});
$controller->handle($request)->send();
