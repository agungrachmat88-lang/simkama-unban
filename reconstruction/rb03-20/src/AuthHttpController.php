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
    private const SCOPE_TYPE='SYSTEM';
    private const SCOPE_REF_TYPE='SYSTEM';
    private const SCOPE_REF_ID=1;

    /** @param callable(string,string,string):array $login @param callable(?string):?array $authenticate @param callable(array,?string):void $assertCsrf @param callable(array):void $revoke @param callable(string,int):void $issueCookie @param callable():void $clearCookie @param callable(array,string):string|null $refreshCsrf @param callable(int):array|null $effectivePermissions */
    public function __construct(
        private readonly mixed $login,
        private readonly mixed $authenticate,
        private readonly mixed $assertCsrf,
        private readonly mixed $revoke,
        private readonly mixed $issueCookie,
        private readonly mixed $clearCookie,
        private readonly string $appOrigin,
        private readonly mixed $refreshCsrf=null,
        private readonly mixed $effectivePermissions=null
    ) {}

    public static function fromPdo(PDO $pdo,string $appOrigin,string $fingerprintKey):self
    {
        $audit=new AuditLogger($pdo);
        $sessions=new SessionManager($pdo,$audit);
        $throttle=new LoginThrottle($pdo,$fingerprintKey);
        $auth=new AuthenticationService($pdo,$sessions,$throttle,$audit);
        $authorization=new AuthorizationService($pdo);
        return new self(
            static fn(string $username,string $password,string $ip):array=>$auth->login($username,$password,$ip),
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static function(array $principal)use($sessions):void{$sessions->revoke($principal);},
            static function(string $token,int $expires):void{SecureCookie::issue($token,$expires);},
            static function():void{SecureCookie::clear();},
            $appOrigin,
            static fn(array $principal,string $ip):string=>$sessions->rotateCsrf($principal,$ip),
            static function(int $userId)use($authorization):array{
                $permissions=[];
                foreach(['CMS_DASHBOARD_VIEW','CMS_NAVIGATION_READ','CMS_NAVIGATION_MANAGE','CMS_PAGE_READ','CMS_PAGE_CREATE','CMS_PAGE_EDIT','CMS_PAGE_PREVIEW','CMS_PAGE_PUBLISH','CMS_NEWS_READ','CMS_NEWS_CREATE','CMS_NEWS_EDIT','CMS_NEWS_PREVIEW','CMS_NEWS_PUBLISH','CMS_ANNOUNCEMENT_READ','CMS_ANNOUNCEMENT_CREATE','CMS_ANNOUNCEMENT_EDIT','CMS_ANNOUNCEMENT_PREVIEW','CMS_ANNOUNCEMENT_PUBLISH','CMS_EVENT_READ','CMS_EVENT_CREATE','CMS_EVENT_EDIT','CMS_EVENT_PREVIEW','CMS_EVENT_PUBLISH','CMS_SCHOLARSHIP_READ','CMS_SCHOLARSHIP_CREATE','CMS_SCHOLARSHIP_EDIT','CMS_SCHOLARSHIP_PREVIEW','CMS_SCHOLARSHIP_PUBLISH','CMS_GALLERY_READ','CMS_GALLERY_CREATE','CMS_GALLERY_EDIT','CMS_GALLERY_DELETE','CMS_GALLERY_PREVIEW','CMS_GALLERY_PUBLISH','CMS_GALLERY_MEDIA_UPLOAD','CMS_GALLERY_REORDER'] as $code){
                    $permissions[$code]=$authorization->allows($userId,$code,self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
                }
                return $permissions;
            }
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

    /** Same-origin, cookie-only rehydration. No bearer token is ever returned. */
    private function sessionRequest(HttpRequest $request):HttpResponse
    {
        try{
            if($request->body!=='')return HttpResponse::json(422,['error'=>'invalid_request']);
            if(!is_callable($this->refreshCsrf)||!is_callable($this->effectivePermissions))return HttpResponse::json(503,['error'=>'service_unavailable']);
            $token=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($token)?$token:null);
            if(!is_array($principal)||!is_int($principal['user_id']??null)||!is_int($principal['session_id']??null))return HttpResponse::json(401,['error'=>'authentication_required']);
            $csrf=($this->refreshCsrf)($principal,$this->clientIp());
            $permissions=($this->effectivePermissions)($principal['user_id']);
            $expires=(int)($principal['expires_in']??0);
            if(!is_string($csrf)||!preg_match('/^[a-f0-9]{64}$/D',$csrf)||!is_array($permissions)||$expires<1||$expires>28800)return HttpResponse::json(503,['error'=>'service_unavailable']);
            foreach($permissions as $code=>$allowed){
                if(!is_string($code)||!preg_match('/^[A-Z0-9_]{2,100}$/D',$code)||!is_bool($allowed))return HttpResponse::json(503,['error'=>'service_unavailable']);
            }
            return HttpResponse::json(200,[
                'authenticated'=>true,
                'username'=>(string)($principal['username']??''),
                'csrf_token'=>$csrf,
                'expires_in'=>$expires,
                'permissions'=>$permissions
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
