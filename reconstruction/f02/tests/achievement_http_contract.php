<?php
declare(strict_types=1);
require_once __DIR__.'/../../rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../src/AchievementDirectoryController.php';
use Simkama\F02\AchievementDirectoryController;
use Simkama\Http\HttpRequest;
$controller=new AchievementDirectoryController(
 static fn(array $f):array=>['items'=>[],'page'=>1,'page_count'=>0],
 static fn(string $slug):?array=>null
);
$make=static fn(string $method,string $path,array $query=[]):HttpRequest=>new HttpRequest($method,$path,[],[],'',$query);
$r=$controller->handle($make('GET','/prestasi'));
if($r->status!==200||!str_contains($r->body,'Belum ada prestasi'))throw new RuntimeException('Empty state contract failed.');
if(($r->headers['X-Content-Type-Options']??'')!=='nosniff'||!isset($r->headers['Content-Security-Policy']))throw new RuntimeException('Security headers missing.');
$d=$controller->handle($make('GET','/prestasi/not-found'));if($d->status!==404)throw new RuntimeException('Detail 404 contract failed.');
$b=$controller->handle($make('POST','/prestasi'));if($b->status!==404)throw new RuntimeException('Non-GET method not blocked.');
echo "F02-P04 HTTP contract PASS\n";
