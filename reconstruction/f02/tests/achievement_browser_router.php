<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../src/AchievementDirectoryController.php';
use Simkama\\F02\\AchievementDirectoryController;
use Simkama\\Http\\HttpRequest;
$uri=(string)($_SERVER['REQUEST_URI']??'/');
$path=parse_url($uri,PHP_URL_PATH);
if(!is_string($path)||$path==='')$path='/';
$request=new HttpRequest(strtoupper((string)($_SERVER['REQUEST_METHOD']??'GET')),$path,[],$_COOKIE??[],'',$_GET??[]);
$records=[
 ['public_slug'=>'juara-inovasi-nasional','nama_prestasi'=>'Juara Inovasi Nasional','level_prestasi'=>'Nasional','penyelenggara'=>'Penyelenggara Uji A','tanggal_prestasi'=>'2026-10-12','public_summary'=>'Ringkasan publik yang tidak memuat identitas mahasiswa.'],
 ['public_slug'=>'finalis-kompetisi-digital','nama_prestasi'=>'Finalis Kompetisi Digital','level_prestasi'=>'Regional','penyelenggara'=>'Penyelenggara Uji B','tanggal_prestasi'=>'2026-09-08','public_summary'=>'Ringkasan publik kedua.']
];
$controller=new AchievementDirectoryController(
 static function(array $filters)use($records):array{
  $items=$records;$search=trim((string)($filters['search']??''));
  if($search!=='')$items=array_values(array_filter($items,static fn(array $x):bool=>stripos(implode(' ',$x),$search)!==false));
  return ['items'=>$items,'page'=>1,'page_size'=>10,'total'=>count($items),'page_count'=>$items?1:0];
 },
 static function(string $slug)use($records):?array{foreach($records as $x)if($x['public_slug']===$slug)return $x;return null;}
);
$controller->handle($request)->send();
