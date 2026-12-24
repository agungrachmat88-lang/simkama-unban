<?php
declare(strict_types=1);
use App\Core\Request;
use App\Core\Response;
$router=require dirname(__DIR__).'/bootstrap.php';
$checks=0;$failures=0;
$check=static function(bool $condition,string $label)use(&$checks,&$failures):void{$checks++;echo($condition?'[PASS] ':'[FAIL] ').$label.PHP_EOL;if(!$condition)$failures++;};
$check($router->dispatch(new Request('GET','/health'))->status===200,'health route registered');
$check($router->dispatch(new Request('GET','/'))->status===200,'public root route registered');
$check($router->dispatch(new Request('GET','/admin'))->status===503,'admin route remains disabled fail-closed');
$check($router->dispatch(new Request('GET','/unknown'))->status===404,'unknown route returns 404');
$check(in_array('GET /health',$router->registeredRoutes(),true),'route inventory is deterministic');
$duplicateRejected=false;
try{$router->add('GET','/health',static fn(Request $r):Response=>new Response());}catch(LogicException){$duplicateRejected=true;}
$check($duplicateRejected,'duplicate route registration rejected');
printf('RESULT checks=%d failures=%d'.PHP_EOL,$checks,$failures);
exit($failures===0?0:1);
