<?php
declare(strict_types=1);
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../src/OrmawaDirectoryController.php';

use Simkama\F02\OrmawaDirectoryController;
use Simkama\Http\HttpRequest;

$request=HttpRequest::fromGlobals();
$fixtures=[
 ['entity_type'=>'ORMAWA','entity_code'=>'ORG-CI-A','name'=>'Fixture Organisasi Mahasiswa','category'=>'Organisasi','summary'=>'Ringkasan publik terverifikasi','published_at'=>'2026-12-25 00:00:00'],
 ['entity_type'=>'UKM','entity_code'=>'UKM-CI-A','name'=>'Fixture Unit Kegiatan Mahasiswa','category'=>'Seni dan Budaya','summary'=>'Profil publik UKM terverifikasi','published_at'=>'2026-12-25 00:00:00']
];
$controller=new OrmawaDirectoryController(
 static function(array $filters)use($fixtures):array{
  $items=$fixtures;
  if(($filters['type']??'ALL')!=='ALL')$items=array_values(array_filter($items,static fn(array $row):bool=>$row['entity_type']===$filters['type']));
  $search=trim((string)($filters['search']??''));
  if($search!=='')$items=array_values(array_filter($items,static fn(array $row):bool=>stripos($row['name'].' '.$row['summary'].' '.$row['category'],$search)!==false));
  return ['items'=>$items,'page'=>1,'page_size'=>10,'total'=>count($items),'page_count'=>$items?1:0];
 },
 static function(string $type,string $code)use($fixtures):?array{
  foreach($fixtures as $row)if($row['entity_type']===$type&&$row['entity_code']===$code)return $row+['description'=>'Deskripsi publik yang telah disetujui untuk pengujian browser.'];
  return null;
 }
);
$controller->handle($request)->send();
