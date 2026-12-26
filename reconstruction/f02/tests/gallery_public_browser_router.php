<?php
declare(strict_types=1);
require_once __DIR__.'/../../rb03-28/bootstrap.php';
require_once __DIR__.'/../src/GalleryPublicController.php';

use Simkama\F02\GalleryPublicController;
use Simkama\Http\HttpRequest;

$request=HttpRequest::fromGlobals();
if($request->path==='/'||$request->path==='/index.html'){
    header('Content-Type: text/html; charset=utf-8');
    readfile(dirname(__DIR__,3).'/index.html');
    return;
}
if(str_starts_with($request->path,'/assets/'))return false;

$imagePath=sys_get_temp_dir().'/simkama-f02-p05-browser-preview.webp';
if(!is_file($imagePath)){
    $bytes=base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEAAUAmJaQAA3AA/v89WAAAAA==',true);
    if(!is_string($bytes))throw new RuntimeException('Invalid WebP browser fixture.');
    file_put_contents($imagePath,$bytes);
}
$photos=[
 ['public_id'=>str_repeat('a',32),'slug'=>'workshop-mahasiswa','judul'=>'Workshop Mahasiswa','tanggal_kegiatan'=>'2026-12-20','alt_text'=>'Mahasiswa mengikuti workshop di kampus','kategori_nama'=>'Workshop','deskripsi'=>'Kegiatan pengembangan kompetensi mahasiswa.'],
 ['public_id'=>str_repeat('b',32),'slug'=>'bakti-sosial','judul'=>'Bakti Sosial','tanggal_kegiatan'=>'2026-12-18','alt_text'=>'Mahasiswa mengikuti kegiatan bakti sosial','kategori_nama'=>'Pengabdian','deskripsi'=>'Kegiatan sosial mahasiswa.']
];
$controller=new GalleryPublicController(
 static function(array $filters)use($photos):array{
  $items=$photos;
  $category=(string)($filters['category']??'');
  if($category!=='')$items=array_values(array_filter($items,static fn(array $p):bool=>($category==='workshop'&&$p['kategori_nama']==='Workshop')||($category==='pengabdian'&&$p['kategori_nama']==='Pengabdian')));
  $page=max(1,(int)($filters['page']??1));
  return ['items'=>$items,'categories'=>[['slug'=>'workshop','nama'=>'Workshop','photo_count'=>1],['slug'=>'pengabdian','nama'=>'Pengabdian','photo_count'=>1]],'selected_category'=>$category,'page'=>$page,'page_count'=>1];
 },
 static function(string $slug)use($photos):?array{foreach($photos as $p)if($p['slug']===$slug)return $p;return null;},
 static fn(string $id):?array=>in_array($id,[str_repeat('a',32),str_repeat('b',32)],true)?['path'=>$imagePath,'mime_type'=>'image/webp','size_bytes'=>filesize($imagePath)]:null
);
$controller->handle($request)->send();
