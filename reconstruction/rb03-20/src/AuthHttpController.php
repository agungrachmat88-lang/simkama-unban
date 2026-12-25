<?php
declare(strict_types=1);
namespace Simkama\Http;

use PDO;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthenticationService;
use Simkama\Security\AuthorizationService;
use Simkama\Security\CsrfRejected;
use Simkama\Security\LoginThrottle;
use Simkama\Security\SecureCookie;
use Simkama\Security\SessionManager;
use Throwable;

final class AuthHttpController
{
    private const COOKIE='__Host-simkama_session';
    private const MAX_BODY_BYTES=8192;

    /** @param callable(string,string,string):array $login @param callable(?string):?array $authenticate @param callable(array,?string):void $assertCsrf @param callable(array):void $revoke @param callable(string,int):void $issueCookie @param callable():void $clearCookie */
    public function __construct(
        private readonly mixed $login,
        private readonly mixed $authenticate,
        private readonly mixed $assertCsrf,
        private readonly mixed $rotateCsrf,
        private readonly mixed $capabilities,
        private readonly mixed $revoke,
        private readonly mixed $issueCookie,
        private readonly mixed $clearCookie,
        private readonly string $appOrigin
    ) {}

    public static function fromPdo(PDO $pdo,string $appOrigin,string $fingerprintKey):self
    {
        $audit=new AuditLogger($pdo);
        $sessions=new SessionManager($pdo,$audit);
        $throttle=new LoginThrottle($pdo,$fingerprintKey);
        $authorization=new AuthorizationService($pdo);
        $auth=new AuthenticationService($pdo,$sessions,$throttle,$audit);
        return new self(
            static fn(string $username,string $password,string $ip):array=>$auth->login($username,$password,$ip),
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static fn(array $principal,string $ip):array=>$sessions->rotateCsrf($principal,$ip),
            static function(array $principal)use($authorization):array{
                $id=(int)$principal['user_id'];
                $allows=static fn(string $code):bool=>$authorization->allows($id,$code,'SYSTEM','SYSTEM',1);
                return ['dashboard_view'=>$allows('CMS_DASHBOARD_VIEW'),'page_read'=>$allows('CMS_PAGE_READ'),'page_create'=>$allows('CMS_PAGE_CREATE'),'page_edit'=>$allows('CMS_PAGE_EDIT'),'page_preview'=>$allows('CMS_PAGE_PREVIEW'),'page_publish'=>$allows('CMS_PAGE_PUBLISH')];
            },
            static function(array $principal)use($sessions):void{$sessions->revoke($principal);},
            static function(string $token,int $expires):void{SecureCookie::issue($token,$expires);},
            static function():void{SecureCookie::clear();},
            $appOrigin
        );
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='POST')return HttpResponse::json(404,['error'=>'not_found']);
        if(!$this->validOrigin($request->header('origin')))return HttpResponse::json(403,['error'=>'origin_rejected']);
        if($request->path==='/api/v1/auth/login')return $this->loginRequest($request);
        if($request->path==='/api/v1/auth/session')return $this->sessionRequest($request);
        if($request->path==='/api/v1/auth/logout')return $this->logoutRequest($request);
        return HttpResponse::json(404,['error'=>'not_found']);
    }

    private function loginRequest(HttpRequest $request):HttpResponse
    {
        try{
            $body=$this->decodeBody($request);
            $username=$body['username']??null;$password=$body['password']??null;
            if(!is_string($username)||$username===''||strlen($username)>254||!is_string($password)||$password===''||strlen($password)>1024)return HttpResponse::json(422,['error'=>'invalid_request']);
            $ip=$this->clientIp();
            $result=($this->login)($username,$password,$ip);
            $session=$result['session']??null;
            if(!is_array($session)||!is_string($session['session_token']??null)||!preg_match('/^[a-f0-9]{64}$/D',$session['session_token'])||!is_string($session['csrf_token']??null)||!preg_match('/^[a-f0-9]{64}$/D',$session['csrf_token'])||!is_int($session['expires_in']??null)||$session['expires_in']<1||$session['expires_in']>28800)return HttpResponse::json(503,['error'=>'service_unavailable']);
            ($this->issueCookie)($session['session_token'],$session['expires_in']);
            return HttpResponse::json(200,['authenticated'=>true,'csrf_token'=>$session['csrf_token'],'expires_in'=>$session['expires_in']]);
        }catch(AuthenticationDenied $e){return HttpResponse::json(401,['error'=>'invalid_credentials_or_temporarily_unavailable']);}
        catch(\InvalidArgumentException|\JsonException $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function sessionRequest(HttpRequest $request):HttpResponse
    {
        try{
            $token=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($token)?$token:null);
            if(!is_array($principal)||!isset($principal['user_id'],$principal['session_id'])||!is_string($principal['username']??null))return HttpResponse::json(401,['error'=>'authentication_required']);
            $rotated=($this->rotateCsrf)($principal,$this->clientIp());
            $capabilities=($this->capabilities)($principal);
            if(!is_array($capabilities))return HttpResponse::json(503,['error'=>'service_unavailable']);\n            $capabilities=($this->capabilities)($principal);\n            if(!is_array($capabilities))return HttpResponse::json(503,['error'=>'service_unavailable']);
            if(!is_array($rotated)||!is_string($rotated['csrf_token']??null)||!preg_match('/^[a-f0-9]{64}$/D',$rotated['csrf_token'])||!is_int($rotated['expires_in']??null)||$rotated['expires_in']<1)return HttpResponse::json(503,['error'=>'service_unavailable']);
            return HttpResponse::json(200,[
                'authenticated'=>true,
                'user'=>['id'=>(int)$principal['user_id'],'username'=>$principal['username']],
                'csrf_token'=>$rotated['csrf_token'],
                'expires_in'=>$rotated['expires_in'],
                'capabilities'=>$capabilities
            ]);
        }catch(CsrfRejected $e){return HttpResponse::json(401,['error'=>'authentication_required']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function logoutRequest(HttpRequest $request):HttpResponse
    {
        try{
            $token=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($token)?$token:null);
            if(!is_array($principal)||!isset($principal['user_id'],$principal['session_id']))return HttpResponse::json(401,['error'=>'authentication_required']);
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            ($this->revoke)($principal);
            ($this->clearCookie)();
            return HttpResponse::json(200,['authenticated'=>false]);
        }catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(\InvalidArgumentException|\JsonException $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function validOrigin(?string $origin):bool
    {
        if($origin===null||$this->appOrigin===''||strlen($this->appOrigin)>255)return false;
        $expected=parse_url($this->appOrigin);
        $actual=parse_url($origin);
        if(!is_array($expected)||!is_array($actual))return false;
        if(($expected['scheme']??null)!=='https'||($actual['scheme']??null)!=='https')return false;
        foreach(['user','pass','query','fragment'] as $part)if(isset($expected[$part])||isset($actual[$part]))return false;
        if(isset($expected['path'])&&$expected['path']!=='')return false;
        if(!isset($expected['host'],$actual['host']))return false;
        $expectedPort=$expected['port']??443;$actualPort=$actual['port']??443;
        return strtolower((string)$expected['host'])===strtolower((string)$actual['host'])&&(int)$expectedPort===(int)$actualPort
            && $origin===$this->appOrigin;
    }

    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>self::MAX_BODY_BYTES)throw new \InvalidArgumentException('Body too large.');
        $contentType=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($contentType!=='application/json')throw new \InvalidArgumentException('JSON required.');
        $data=json_decode($request->body,true,16,JSON_THROW_ON_ERROR);
        if(!is_array($data)||array_is_list($data))throw new \InvalidArgumentException('JSON object required.');
        return $data;
    }

    private function clientIp():string
    {
        $ip=(string)($_SERVER['REMOTE_ADDR']??'');
        return filter_var($ip,FILTER_VALIDATE_IP)!==false?$ip:'127.0.0.1';
    }
}
