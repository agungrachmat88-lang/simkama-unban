<?php
declare(strict_types=1);

use Simkama\Http\AuthHttpController;
use Simkama\Http\HttpRequest;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\CsrfRejected;

require dirname(__DIR__,2).'/rb03-19/src/HttpRequest.php';
require dirname(__DIR__,2).'/rb03-19/src/HttpResponse.php';
require dirname(__DIR__,2).'/rb03-20/src/AuthHttpController.php';
require dirname(__DIR__,2).'/rb03-16/src/Exceptions.php';
require dirname(__DIR__,2).'/rb03-16/src/SecureCookie.php';

$checks=[];$assert=static function(bool $ok,string $name)use(&$checks):void{$checks[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-20 assertion failed: '.$name);};
$loginMode='ok';$logoutMode='ok';$issued=[];$revoked=[];$cleared=0;$authCalls=0;$csrfCalls=0;
$controller=new AuthHttpController(
 static function(string $username,string $password,string $ip)use(&$loginMode):array{
  if($loginMode==='denied')throw new AuthenticationDenied('username existence must not leak');
  if($loginMode==='explode')throw new RuntimeException('SECRET DATABASE PASSWORD');
  return ['principal'=>['user_id'=>41,'username'=>'synthetic.actor'],'session'=>['session_token'=>'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','csrf_token'=>'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb','expires_in'=>28800,'session_id'=>9001]];
 },
 static function(?string $token)use(&$authCalls,&$logoutMode):?array{$authCalls++;if($logoutMode==='invalid'||$token!=='synthetic-session')return null;return ['user_id'=>41,'username'=>'synthetic.actor','session_id'=>9001];},
 static function(array $principal,?string $csrf)use(&$csrfCalls,&$logoutMode):void{$csrfCalls++;if($logoutMode==='badcsrf'||$csrf!=='csrf-valid')throw new CsrfRejected('internal csrf detail');},
 static function(array $principal,string $ip):array{return ['csrf_token'=>'cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc','expires_in'=>3600];},
 static fn(array $principal):array=>['dashboard_view'=>true,'page_read'=>true,'page_create'=>false,'page_edit'=>true,'page_preview'=>true,'page_publish'=>false],
 static function(array $principal)use(&$revoked):void{$revoked[]=$principal['session_id'];},
 static function(string $token,int $expires)use(&$issued):void{$issued[]=['token'=>$token,'expires'=>$expires];},
 static function()use(&$cleared):void{$cleared++;},
 'https://simkama.example.test'
);
$headers=['origin'=>'https://simkama.example.test','content-type'=>'application/json'];
$req=static fn(string $method,string $path,array $cookies=[],array $h=[],string $body=''):HttpRequest=>new HttpRequest($method,$path,$h,$cookies,$body);
$body=json_encode(['username'=>'synthetic.actor','password'=>'synthetic-password'],JSON_THROW_ON_ERROR);
$res=$controller->handle($req('POST','/api/v1/auth/login',[],['content-type'=>'application/json'],$body));
$assert($res->status===403,'Missing Origin rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[],['origin'=>'http://simkama.example.test','content-type'=>'application/json'],$body));
$assert($res->status===403,'Insecure HTTP Origin rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[],['origin'=>'https://attacker.example.test','content-type'=>'application/json'],$body));
$assert($res->status===403,'Cross-origin login rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[],['origin'=>'https://simkama.example.test/path','content-type'=>'application/json'],$body));
$assert($res->status===403,'Origin containing path rejected');
$res=$controller->handle($req('GET','/api/v1/auth/login',[], $headers,$body));
$assert($res->status===404,'GET login endpoint rejected');
$res=$controller->handle($req('POST','/api/v1/auth/unknown',[], $headers,$body));
$assert($res->status===404,'Unknown auth endpoint rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[],['origin'=>$headers['origin'],'content-type'=>'text/plain'],$body));
$assert($res->status===422,'Non-JSON login body rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,'{bad'));
$assert($res->status===422,'Malformed login JSON rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,str_repeat('x',8193)));
$assert($res->status===422,'Login body above 8 KiB rejected');
$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,'{}'));
$assert($res->status===422,'Missing credentials rejected');
$loginMode='denied';$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,$body));
$assert($res->status===401&&$res->body==='{"error":"invalid_credentials_or_temporarily_unavailable"}','Credential failure is generic and does not reveal account existence');
$loginMode='ok';$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,$body));
$payload=json_decode($res->body,true);
$assert($res->status===200&&$payload['authenticated']===true,'Valid login returns authenticated state');
$assert($payload['csrf_token']==='bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb'&&$payload['expires_in']===28800,'CSRF token and expiry delivered once');
$assert(count($issued)===1&&$issued[0]['token']==='aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'&&$issued[0]['expires']===28800,'Session bearer sent only to secure-cookie issuer');
$assert(!str_contains($res->body,'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa')&&!str_contains($res->body,'session_token'),'Bearer token never returned in JSON');
$logoutHeaders=['origin'=>$headers['origin'],'content-type'=>'application/json','x-csrf-token'=>'csrf-valid'];
$res=$controller->handle($req('POST','/api/v1/auth/session',['__Host-simkama_session'=>'synthetic-session'], $headers,'{}'));
$sessionPayload=json_decode($res->body,true);
$assert($res->status===200&&$sessionPayload['authenticated']===true&&$sessionPayload['user']['username']==='synthetic.actor','Session bootstrap rehydrates principal and returns rotated CSRF');
$assert($sessionPayload['csrf_token']==='cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc'&&!str_contains($res->body,'synthetic-session'),'Session bootstrap never exposes bearer token');
$assert(($sessionPayload['capabilities']['dashboard_view']??false)===true&&($sessionPayload['capabilities']['page_create']??true)===false,'Session bootstrap returns server-derived permission capabilities');
$res=$controller->handle($req('POST','/api/v1/auth/session',[], $headers,'{}'));
$assert($res->status===401,'Session bootstrap without cookie rejected');
$res=$controller->handle($req('POST','/api/v1/auth/logout',[], $logoutHeaders,'{}'));
$assert($res->status===401,'Logout without session cookie rejected');
$logoutMode='invalid';$res=$controller->handle($req('POST','/api/v1/auth/logout',['__Host-simkama_session'=>'bad'], $logoutHeaders,'{}'));
$assert($res->status===401,'Logout with invalid session rejected');
$logoutMode='badcsrf';$res=$controller->handle($req('POST','/api/v1/auth/logout',['__Host-simkama_session'=>'synthetic-session'], $logoutHeaders,'{}'));
$assert($res->status===403,'Logout without valid CSRF rejected');
$logoutMode='ok';$res=$controller->handle($req('POST','/api/v1/auth/logout',['__Host-simkama_session'=>'synthetic-session'], $logoutHeaders,'{}'));
$assert($res->status===200&&$revoked===[9001]&&$cleared===1,'Valid logout revokes server session and clears cookie');
$assert(!str_contains($res->body,'synthetic-session'),'Logout response does not expose bearer token');
$loginMode='explode';$res=$controller->handle($req('POST','/api/v1/auth/login',[], $headers,$body));
$assert($res->status===503&&!str_contains($res->body,'SECRET DATABASE PASSWORD'),'Internal login failure is generic');
$assert(($res->headers['Cache-Control']??'')==='no-store, private'&&($res->headers['X-Content-Type-Options']??'')==='nosniff','Auth responses are no-store and nosniff');
$httpsBefore=$_SERVER['HTTPS']??null;unset($_SERVER['HTTPS']);$httpsDenied=false;try{Simkama\Security\SecureCookie::issue('synthetic-token',60);}catch(RuntimeException $e){$httpsDenied=true;}if($httpsBefore!==null)$_SERVER['HTTPS']=$httpsBefore;
$assert($httpsDenied,'SecureCookie refuses to issue authentication cookies without HTTPS');
$assert($csrfCalls===2&&$authCalls===6,'Logout always authenticates session and validates CSRF before revoke; session bootstrap authenticates cookie');
$failed=array_filter($checks,static fn($x)=>$x['result']!=='PASS');
$out=['work_id'=>'P65-RB.03-20','assertions'=>$checks,'passed'=>count($checks)-count($failed),'failed'=>count($failed),'synthetic_only'=>true,'production_approved'=>false];
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
