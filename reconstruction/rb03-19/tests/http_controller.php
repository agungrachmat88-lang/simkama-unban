<?php
declare(strict_types=1);

use Simkama\Http\Bp001HttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Simkama\BP001\WorkflowConflict;
use Simkama\BP001\WorkflowValidation;

require __DIR__.'/../src/HttpRequest.php';
require __DIR__.'/../src/HttpResponse.php';
require __DIR__.'/../src/Bp001HttpController.php';
require dirname(__DIR__,2).'/rb03-18/src/StudentDataRequestService.php';
require dirname(__DIR__,2).'/rb03-16/src/Exceptions.php';

$checks=[];
$assert=static function(bool $ok,string $name)use(&$checks):void{$checks[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-19 assertion failed: '.$name);};
$lastArgs=null;$lastAction=null;$csrfCalls=0;$authCalls=0;$mode='ok';
$controller=new Bp001HttpController(
 static function(?string $token)use(&$authCalls):?array{$authCalls++;return $token==='valid-session'?['user_id'=>41,'username'=>'synthetic.actor','session_id'=>9001]:null;},
 static function(array $principal,?string $csrf)use(&$csrfCalls):void{$csrfCalls++;if($csrf!=='valid-csrf')throw new CsrfRejected('rejected');},
 static function(string $action,array $args)use(&$lastArgs,&$lastAction,&$mode):mixed{
  $lastArgs=$args;$lastAction=$action;
  if($mode==='conflict')throw new WorkflowConflict('internal stale detail');
  if($mode==='forbidden')throw new AuthorizationDenied('internal authorization detail');
  if($mode==='validation')throw new WorkflowValidation('internal validation detail');
  if($mode==='explode')throw new RuntimeException('SECRET SQL PASSWORD MUST NOT LEAK');
  return $action==='create'?777:true;
 }
);
$cookie=['__Host-simkama_session'=>'valid-session'];
$headers=['content-type'=>'application/json','x-csrf-token'=>'valid-csrf','idempotency-key'=>'rb0319-idempotency-0001'];
$validBody=json_encode(['student_id'=>123,'changes'=>['nama_tampil'=>'Synthetic'], 'reason'=>'Alasan koreksi data yang cukup panjang.','actor_id'=>999,'user_id'=>998,'role'=>'SUPERADMIN','scope_id'=>999],JSON_THROW_ON_ERROR);
$req=static fn(string $method,string $path,array $cookies=[],array $h=[],string $body=''):HttpRequest=>new HttpRequest($method,$path,$h,$cookies,$body);

$res=$controller->handle($req('POST','/api/v1/student-data-requests',[], $headers,$validBody));
$assert($res->status===401,'Missing session cookie rejected with 401');
$assert($authCalls===1,'Session authenticator invoked for missing cookie');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',['__Host-simkama_session'=>'tampered'], $headers,$validBody));
$assert($res->status===401,'Invalid session token rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,['content-type'=>'application/json','idempotency-key'=>'rb0319-idempotency-0001'],$validBody));
$assert($res->status===403,'Missing CSRF token rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,$headers,$validBody));
$assert($res->status===201,'Valid authenticated and CSRF-protected draft accepted');
$payload=json_decode($res->body,true);
$assert($payload['request_id']===777&&$payload['status']==='DRAFT','Create response returns request ID and DRAFT state');
$assert($lastArgs['actor_id']===41,'Actor ID comes from authenticated principal, not request body');
$assert(!isset($lastArgs['user_id'])&&!isset($lastArgs['role'])&&!isset($lastArgs['scope_id']),'Client-supplied identity/role/scope are ignored');
$assert($lastAction==='create'&&$lastArgs['student_id']===123,'Create route dispatches correct service action');
$res=$controller->handle($req('GET','/api/v1/student-data-requests',$cookie,$headers,$validBody));
$assert($res->status===404,'No state-changing GET route exists');
$res=$controller->handle($req('POST','/api/v1/unknown',$cookie,$headers,$validBody));
$assert($res->status===404,'Unknown endpoint returns 404');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/0/submit',$cookie,$headers,'{"expected_version":1}'));
$assert($res->status===404,'Zero/invalid request ID is rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,$headers,'{"expected_version":2}'));
$assert($res->status===200&&$lastAction==='submit'&&$lastArgs['actor_id']===41&&$lastArgs['request_id']===12&&$lastArgs['expected_version']===2,'Submit endpoint passes server actor and validated route/version');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,['content-type'=>'application/json'],$validBody));
$assert($res->status===403,'CSRF is required on each mutation endpoint');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,['content-type'=>'text/plain','x-csrf-token'=>'valid-csrf','idempotency-key'=>'rb0319-idempotency-0001'],$validBody));
$assert($res->status===422,'Non-JSON content type rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,$headers,'{invalid'));
$assert($res->status===422,'Malformed JSON rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,$headers,str_repeat('x',16385)));
$assert($res->status===422,'Body above 16 KiB rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,$headers,'[]'));
$assert($res->status===422,'JSON array rejected when object is required');
$res=$controller->handle($req('POST','/api/v1/student-data-requests',$cookie,['content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],$validBody));
$assert($res->status===422,'Missing idempotency key rejected');
$mode='conflict';$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,$headers,'{"expected_version":2}'));
$assert($res->status===409,'Workflow conflict mapped to 409');
$mode='forbidden';$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,$headers,'{"expected_version":2}'));
$assert($res->status===403,'Authorization denial mapped to 403');
$mode='validation';$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,$headers,'{"expected_version":2}'));
$assert($res->status===422,'Service validation mapped to 422');
$mode='explode';$res=$controller->handle($req('POST','/api/v1/student-data-requests/12/submit',$cookie,$headers,'{"expected_version":2}'));
$assert($res->status===500&&!str_contains($res->body,'SECRET SQL PASSWORD'),'Unexpected exception maps to generic 500 without leaking internals');
$assert(($res->headers['Cache-Control']??'')==='no-store, private','Responses are explicitly non-cacheable');
$assert(($res->headers['X-Content-Type-Options']??'')==='nosniff','JSON response sets nosniff');
$assert($csrfCalls>=8,'CSRF callback is invoked on all authenticated mutation requests');
$failed=array_filter($checks,static fn($x)=>$x['result']!=='PASS');
$out=['work_id'=>'P65-RB.03-19','assertions'=>$checks,'passed'=>count($checks)-count($failed),'failed'=>count($failed),'synthetic_only'=>true,'production_approved'=>false];
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
