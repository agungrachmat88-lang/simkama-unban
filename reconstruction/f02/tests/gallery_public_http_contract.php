<?php
declare(strict_types=1);

require_once __DIR__.'/../../rb03-28/bootstrap.php';
require_once __DIR__.'/../src/GalleryPublicController.php';

use Simkama\F02\GalleryPublicController;
use Simkama\Http\HttpRequest;

$checks=0;
$assert=static function(bool $ok,string $message)use(&$checks):void{if(!$ok)throw new RuntimeException($message);$checks++;};
$photo=['public_id'=>str_repeat('a',32),'slug'=>'kegiatan-mahasiswa','judul'=>'Kegiatan Mahasiswa','tanggal_kegiatan'=>'2026-12-20','alt_text'=>'Foto kegiatan mahasiswa','kategori_nama'=>'Workshop','deskripsi'=>'Kegiatan kampus.'];
$controller=new GalleryPublicController(
 static fn(array $filters):array=>['items'=>[$photo],'categories'=>[['slug'=>'workshop','nama'=>'Workshop','photo_count'=>1]],'selected_category'=>$filters['category']??''],
 static fn(string $slug):?array=>$slug==='kegiatan-mahasiswa'?$photo:null,
 static fn(string $id):?array=>$id===str_repeat('a',32)?['path'=>__FILE__,'mime_type'=>'image/webp','size_bytes'=>filesize(__FILE__)]:null
);
$r=$controller->handle(new HttpRequest('GET','/galeri'));
$assert($r->status===200,'Gallery index failed.');
$assert(str_contains($r->body,'Galeri Kegiatan Mahasiswa'),'Gallery heading missing.');
$assert(str_contains($r->body,'/galeri?category=workshop'),'Category filter link missing.');
$assert(str_contains($r->body,'/media/galeri/'.str_repeat('a',32)),'Opaque image URL missing.');
$r=$controller->handle(new HttpRequest('GET','/api/v1/public/gallery'));
$api=json_decode($r->body,true);
$assert($r->status===200&&is_array($api)&&$api['items'][0]['slug']==='kegiatan-mahasiswa','Public homepage gallery API failed.');
$r=$controller->handle(new HttpRequest('GET','/galeri',[''],[],'', ['category'=>'workshop']));
$assert($r->status===200&&str_contains($r->body,'aria-current="true"'),'Category filter selection not reflected.');
$r=$controller->handle(new HttpRequest('GET','/galeri/kegiatan-mahasiswa'));
$assert($r->status===200&&str_contains($r->body,'Foto kegiatan mahasiswa'),'Gallery detail failed.');
$r=$controller->handle(new HttpRequest('GET','/galeri/tidak-ada'));
$assert($r->status===404,'Unknown gallery detail did not return 404.');
$r=$controller->handle(new HttpRequest('POST','/galeri'));
$assert($r->status===404,'Non-GET gallery request was accepted.');
$r=$controller->handle(new HttpRequest('GET','/media/galeri/'.str_repeat('a',32)));
$assert($r->status===200&&$r->headers['Content-Type']==='image/webp','Gated media response failed.');
echo "F02-P05 public gallery HTTP contract: {$checks}/8 assertions PASS\n";
