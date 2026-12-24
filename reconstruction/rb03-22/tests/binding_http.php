<?php
declare(strict_types=1);

use Simkama\Http\BindingHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Identity\StudentBindingUnavailable;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Simkama\BP001\WorkflowConflict;
use Simkama\BP001\WorkflowValidation;

$root=dirname(__DIR__,3);
require $root.'/reconstruction/rb03-19/src/HttpRequest.php';
require $root.'/reconstruction/rb03-19/src/HttpResponse.php';
require $root.'/reconstruction/rb03-16/src/Exceptions.php';
require $root.'/reconstruction/rb03-18/src/StudentDataRequestService.php';
require $root.'/reconstruction/rb03-21/src/StudentBindingResolver.php';
require __DIR__.'/../src/BindingHttpController.php';

$checks=[];$assert=static function(bool $ok,string $name)use(&$checks):void{$checks[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-22 assertion failed: '.$name);};
$lastAction=null;$lastArgs=null;$csrfCalls=0;$mode='ok';
$controller=new BindingHttpController(
 static fn(?string $token):?array=>$token==='valid-session'?['user_id'=>41,'session_id'=>7001]:null,
 static function(array $principal,?string $csrf)use(&$csrfCalls):void{$csrfCalls++;if($csrf!=='valid-csrf')throw new CsrfRejected('csrf internal');},
 static function(string $action,array $args)use(&$lastAction,&$lastArgs,&$mode):mixed{
  $lastAction=$action;$lastArgs=$args;
  if($mode==='forbidden')throw new AuthorizationDenied('secret auth');
  if($mode==='unavailable')throw new StudentBindingUnavailable('binding private detail');
  if($mode==='conflict')throw new WorkflowConflict('stale internal');
  if($mode==='validation')throw new WorkflowValidation('private validation');
  if($mode==='explode')throw new RuntimeException('SQL PASSWORD SECRET');
  return $action==='self_create'?901:true;
 }
);
$cookie=['__Host-simkama_session'=>'valid-session'];
$headers=['content-type'=>'application/json','x-csrf-token'=>'valid-csrf','idempotency-key'=>'rb0322-idempotency-0001'];
$req=static fn(string $method,string $path,array $cookies=[],array $h=[],string $body=''):HttpRequest=>new HttpRequest($method,$path,$h,$cookies,$body);
$selfBody=json_encode(['changes'=>['nama_tampil'=>'Synthetic Self'],'reason'=>'Permohonan koreksi profil akun mahasiswa sintetis.','actor_id'=>999,'role'=>'SUPERADMIN','scope_id'=>999],JSON_THROW_ON_ERROR);
$res=$controller->handle($req('POST','/api/v1/student-data-requests/self',[], $headers,$selfBody));
$assert($res->status===401,'Missing session rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/self',$cookie,['content-type'=>'application/json','idempotency-key'=>'rb0322-idempotency-0001'],$selfBody));
$assert($res->status===403,'Missing CSRF rejected');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/self',$cookie,$headers,$selfBody));
$assert($res->status===201&&$lastAction==='self_create','Verified self-service route invokes facade');
$payload=json_decode($res->body,true);
$assert($payload['request_id']===901&&$payload['status']==='DRAFT','Self-service response returns request ID and DRAFT');
$assert($lastArgs['actor_id']===41&&!array_key_exists('student_id',$lastArgs),'Actor comes from session and no client student ID reaches facade');
$assert(!isset($lastArgs['role'])&&!isset($lastArgs['scope_id']),'Client role and scope fields are ignored');
$res=$controller->handle($req('POST','/api/v1/student-data-requests/self',$cookie,$headers,'{"student_id":123,"changes":{"nama_tampil":"x"},"reason":"reason long enough for test"}'));
$assert($res->status===422,'Self-service explicitly rejects client-supplied student_id');
$res=$controller->handle($req('POST','/api/v1/identity-bindings',$cookie,$headers,'{"user_id":52,"student_id":123,"actor_id":999,"role":"ROOT"}'));
$assert($res->status===200&&$lastAction==='binding_create','Staff binding-create route dispatches manager');
$assert($lastArgs['actor_id']===41&&$lastArgs['user_id']===52&&$lastArgs['student_id']===123&&!isset($lastArgs['role']),'Staff actor is session-derived and target IDs are explicit');
$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/verify',$cookie,$headers,'{"source_code":"OFFICIAL_SIS","source_reference":"SYNTH-REF"}'));
$assert($res->status===200&&$lastAction==='binding_verify'&&$lastArgs['binding_id']===77,'Binding verify route dispatches with path ID');
$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/revoke',$cookie,$headers,'{"reason":"Alasan pencabutan binding sintetis yang cukup panjang."}'));
$assert($res->status===200&&$lastAction==='binding_revoke'&&$lastArgs['binding_id']===77,'Binding revoke route dispatches with path ID');
$res=$controller->handle($req('POST','/api/v1/identity-bindings/0/verify',$cookie,$headers,'{"source_code":"OFFICIAL_SIS","source_reference":"SYNTH"}'));
$assert($res->status===404,'Invalid binding ID rejected');
$res=$controller->handle($req('GET','/api/v1/identity-bindings',$cookie,$headers,'{}'));
$assert($res->status===404,'GET state mutation route rejected');
$res=$controller->handle($req('POST','/api/v1/unknown',$cookie,$headers,'{}'));
$assert($res->status===404,'Unknown route rejected');
$res=$controller->handle($req('POST','/api/v1/identity-bindings',$cookie,['content-type'=>'application/json','x-csrf-token'=>'valid-csrf'],'{"user_id":1}'));
$assert($res->status===422,'Missing staff target IDs rejected');
$res=$controller->handle($req('POST','/api/v1/identity-bindings',$cookie,['content-type'=>'text/plain','x-csrf-token'=>'valid-csrf'],'{}'));
$assert($res->status===422,'Non-JSON body rejected');
$res=$controller->handle($req('POST','/api/v1/identity-bindings',$cookie,$headers,'{bad'));
$assert($res->status===422,'Malformed JSON rejected');
$res=$controller->handle($req('POST','/api/v1/identity-bindings',$cookie,$headers,str_repeat('x',16385)));
$assert($res->status===422,'Body above 16 KiB rejected');
$mode='forbidden';$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/verify',$cookie,$headers,'{"source_code":"OFFICIAL_SIS","source_reference":"SYNTH"}'));
$assert($res->status===403,'Exact-scope authorization denial mapped to 403');
$mode='unavailable';$res=$controller->handle($req('POST','/api/v1/student-data-requests/self',$cookie,$headers,$selfBody));
$assert($res->status===403,'Missing/unverified binding denies self-service');
$mode='conflict';$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/revoke',$cookie,$headers,'{"reason":"Alasan pencabutan binding sintetis yang cukup panjang."}'));
$assert($res->status===409,'Binding conflict mapped to 409');
$mode='validation';$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/revoke',$cookie,$headers,'{"reason":"x"}'));
$assert($res->status===422,'Service validation mapped to 422');
$mode='explode';$res=$controller->handle($req('POST','/api/v1/identity-bindings/77/revoke',$cookie,$headers,'{"reason":"Alasan pencabutan binding sintetis yang cukup panjang."}'));
$assert($res->status===500&&!str_contains($res->body,'SQL PASSWORD SECRET'),'Internal error is generic and redacted');
$assert(($res->headers['Cache-Control']??'')==='no-store, private'&&($res->headers['X-Content-Type-Options']??'')==='nosniff','Responses are no-store and nosniff');
$assert($csrfCalls>=12,'CSRF callback is applied across all authenticated mutations');
$failed=array_filter($checks,static fn($x)=>$x['result']!=='PASS');
$out=['work_id'=>'P65-RB.03-22','assertions'=>$checks,'passed'=>count($checks)-count($failed),'failed'=>count($failed),'synthetic_only'=>true,'production_approved'=>false];
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
