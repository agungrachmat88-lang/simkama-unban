<?php
declare(strict_types=1);
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
$router=require dirname(__DIR__).'/bootstrap.php';
$checks=0;$failures=0;
$check=static function(bool $condition,string $label)use(&$checks,&$failures):void{$checks++;echo($condition?'[PASS] ':'[FAIL] ').$label.PHP_EOL;if(!$condition)$failures++;};
$_SERVER['REQUEST_METHOD']='gEt';$_SERVER['REQUEST_URI']='/health/?probe=1';
$request=Request::fromGlobals();
$check($request->method==='GET' && $request->path==='/health','request method and path normalized; query removed; trailing slash trimmed');
$_SERVER['REQUEST_METHOD']='GET';$_SERVER['REQUEST_URI']='https://invalid.example/admin?x=1';
$request=Request::fromGlobals();
$check($request->path==='/admin','absolute-form URI path parsed without query');
$health=$router->dispatch(new Request('GET','/health'));
$check($health->headers['Cache-Control']==='no-store','health response disables caching');
$check(str_contains($health->headers['Content-Type'],'application/json'),'health response uses JSON content type');
$public=$router->dispatch(new Request('GET','/'));
$check(($public->headers['X-Content-Type-Options']??'')==='nosniff','public response sets nosniff');
$admin=$router->dispatch(new Request('GET','/admin'));
$check($admin->status===503 && $admin->headers['Cache-Control']==='no-store','admin route fails closed and is non-cacheable');
$postAdmin=$router->dispatch(new Request('POST','/admin'));
$check($postAdmin->status===404,'non-GET admin method has no registered route');
$badRouteRejected=false;
try{(new Router())->add('GET','admin',static fn(Request $r):Response=>new Response());}catch(InvalidArgumentException){$badRouteRejected=true;}
$check($badRouteRejected,'router rejects route without leading slash');
$badMethodRejected=false;
try{(new Router())->add('GET/POST','/x',static fn(Request $r):Response=>new Response());}catch(InvalidArgumentException){$badMethodRejected=true;}
$check($badMethodRejected,'router rejects malformed HTTP method');
printf('RESULT checks=%d failures=%d'.PHP_EOL,$checks,$failures);
exit($failures===0?0:1);
