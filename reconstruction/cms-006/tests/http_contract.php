<?php
declare(strict_types=1);

use Simkama\Cms\CmsPageHttpController;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms004\CmsPublicPageController;
use Simkama\Http\HttpRequest;
use Simkama\Security\CsrfRejected;

require_once __DIR__.'/../../../reconstruction/rb03-28/bootstrap.php';

$checks=[];
$assert=static function(bool $ok,string $name)use(&$checks):void{$checks[$name]=$ok;};
$token=str_repeat('a',64);$csrf=str_repeat('b',64);
$principal=['user_id'=>7,'session_id'=>99,'username'=>'editor','expires_in'=>3600];
$seen=[];
$cms=new CmsPageHttpController(
 static fn(?string $value):?array=>$value===$token?$principal:null,
 static function(array $p,?string $value)use($csrf):void{if($value!==$csrf)throw new CsrfRejected('invalid');},
 static function(string $action,array $args)use(&$seen):mixed{
  $seen[]=['action'=>$action,'args'=>$args];
  return match($action){
   'public_list'=>['items'=>[['slug'=>'berita-uji','title'=>'Berita Uji','summary'=>'Ringkasan','category'=>'Akademik','page_type'=>$args['type'],'published_at'=>'2026-12-25 08:00:00']],'page'=>2,'page_size'=>10,'total'=>11,'page_count'=>2],
   'public_detail'=>['slug'=>$args['slug'],'title'=>'Detail','body'=>'Isi aman','page_type'=>$args['type'],'category'=>'Akademik','status'=>'PUBLISHED'],
   'list'=>['items'=>[],'page'=>1,'page_size'=>20,'total'=>0,'page_count'=>0],
   default=>throw new RuntimeException('Unexpected action')
  };
 },
 'https://simkama.test'
);
$origin=['origin'=>'https://simkama.test'];
$r=$cms->handle(new HttpRequest('GET','/api/v1/public/news',[],[],'',['page'=>'2','category'=>'Akademik']));
$data=json_decode($r->body,true);
$assert($r->status===200&&$data['items'][0]['page_type']==='NEWS'&&$data['page']===2,'Public news list API route and filters');
$r=$cms->handle(new HttpRequest('GET','/api/v1/public/announcements',[],[],'',['page'=>'1']));
$data=json_decode($r->body,true);
$assert($r->status===200&&$data['items'][0]['page_type']==='ANNOUNCEMENT','Public announcements list API route');
$r=$cms->handle(new HttpRequest('GET','/api/v1/public/news/berita-uji'));
$data=json_decode($r->body,true);
$assert($r->status===200&&$data['page_type']==='NEWS','Public news detail API route');
$r=$cms->handle(new HttpRequest('GET','/api/v1/public/announcements/berita-uji'));
$data=json_decode($r->body,true);
$assert($r->status===200&&$data['page_type']==='ANNOUNCEMENT','Public announcement detail type binding');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages',$origin,['__Host-simkama_session'=>$token],'',['page_type'=>'NEWS']));
$assert($r->status===200&&end($seen)['args']['filters']['page_type']==='NEWS','Authenticated editorial admin list passes type filter');
$r=$cms->handle(new HttpRequest('GET','/api/v1/cms/pages',$origin,[],'',['page_type'=>'NEWS']));
$assert($r->status===401,'Editorial admin list requires authenticated session');

$news=['slug'=>'berita-uji','title'=>'Berita <script>alert(1)</script>','summary'=>'Ringkasan <img src=x>','body'=>"Baris satu\n<script>alert(2)</script>",'page_type'=>'NEWS','category'=>'Akademik','status'=>'PUBLISHED','published_at'=>'2026-12-25 08:00:00'];
$public=new CmsPublicPageController(
 static function(string $slug,?string $type=null)use($news):array{
  if($slug!=='berita-uji'||$type!=='NEWS')throw new CmsPageNotFound();
  return $news;
 },
 static function(string $type,array $filters):array{
  if($type!=='NEWS')throw new CmsPageNotFound();
  return ['items'=>[['slug'=>'berita-uji','title'=>'Berita <script>alert(1)</script>','summary'=>'Ringkasan <img src=x>','category'=>'Akademik','published_at'=>'2026-12-25 08:00:00']],'page'=>1,'page_size'=>10,'total'=>1,'page_count'=>1];
 }
);
$r=$public->handle(new HttpRequest('GET','/news',[],[], '',['search'=>'berita','category'=>'Akademik']));
$assert($r->status===200&&str_contains($r->body,'/news/berita-uji')&&str_contains($r->body,'Akademik'),'Public news HTML listing');
$assert(!str_contains($r->body,'<script>')&&str_contains($r->body,'&lt;script&gt;')&&!str_contains($r->body,'<img'),'Public listing output escaping');
$r=$public->handle(new HttpRequest('GET','/news/berita-uji'));
$assert($r->status===200&&str_contains($r->body,'&lt;script&gt;alert(1)&lt;/script&gt;')&&!str_contains($r->body,'<script>'),'Public news HTML detail escaping');
$r=$public->handle(new HttpRequest('GET','/announcements/berita-uji'));
$assert($r->status===404,'News slug cannot be rendered as announcement');
$r=$public->handle(new HttpRequest('GET','/announcements'));
$assert($r->status===404,'Wrong-type listing is not exposed by the news-only fixture');
$assert(str_contains($public->handle(new HttpRequest('GET','/news'))->headers['Content-Security-Policy'],"form-action 'self'"),'Public search form has same-origin CSP');
$front=file_get_contents(__DIR__.'/../../../reconstruction/rb03-19/public/index.php');
$assert(is_string($front)&&str_contains($front,"\$request->path==='/news'")&&str_contains($front,"/api/v1/public/announcements"),'Front controller dispatches editorial public routes');

$passed=count(array_filter($checks));$failed=count($checks)-$passed;
foreach($checks as $name=>$pass)echo ($pass?'PASS':'FAIL').' | '.$name.PHP_EOL;
echo "CMS-006 HTTP/public rendering contract: {$passed}/".count($checks)." PASS".PHP_EOL;
if($failed>0)exit(1);
