<?php
declare(strict_types=1);

namespace Simkama\Cms;

use PDO;
use Simkama\Cms011\CmsSeoService;
use PDOException;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Security\AuditLogger;
use Simkama\Security\SessionManager;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Throwable;

final class CmsPageHttpController
{
    private const COOKIE='__Host-simkama_session';
    public function __construct(private readonly mixed $authenticate,private readonly mixed $assertCsrf,private readonly mixed $invoke,private readonly string $appOrigin='') {}
    public static function fromPdo(PDO $pdo):self
    {
        $audit=new AuditLogger($pdo);$sessions=new SessionManager($pdo,$audit);$service=CmsPageService::fromPdo($pdo);$seo=CmsSeoService::fromPdo($pdo);
        return new self(
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static function(string $action,array $args)use($service,$seo):mixed {
                return match($action){
                    'create'=>$service->createDraft($args['actor_id'],$args['input'],$args['ip']),
                    'update'=>$service->updateDraft($args['actor_id'],$args['id'],$args['input'],$args['ip']),
                    'publish'=>$service->publish($args['actor_id'],$args['id'],$args['ip']),
                    'preview'=>$service->preview($args['actor_id'],$args['id']),
                    'public'=>$service->publicBySlug($args['slug']),
                    'public_list'=>$service->publicListByType($args['type'],$args['filters']),
                    'public_detail'=>$service->publicByTypeAndSlug($args['type'],$args['slug']),
                    'list'=>$service->listForAdmin($args['actor_id'],$args['filters']),
                    'detail'=>$service->detailForAdmin($args['actor_id'],$args['id']),
                    'dashboard'=>$service->dashboardSummary($args['actor_id']),
                    'seo_save'=>$seo->save($args['actor_id'],$args['id'],$args['input'],$args['ip']),
                    default=>throw new \LogicException('Unknown CMS action')
                };
            },
            (string)(getenv('APP_ORIGIN') ?: '')
        );
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        $route=$this->resolve($request->method,$request->path);
        if($route===null)return HttpResponse::json(404,['error'=>'not_found']);
        if(in_array($route['action'],['public','public_list','public_detail'],true)){
            try{
                $args=match($route['action']){
                    'public'=>['slug'=>$route['slug']],
                    'public_list'=>['type'=>$route['type'],'filters'=>$request->query],
                    'public_detail'=>['type'=>$route['type'],'slug'=>$route['slug']],
                };
                return HttpResponse::json(200,($this->invoke)($route['action'],$args));
            }catch(CmsPageNotFound $e){return HttpResponse::json(404,['error'=>'not_found']);}
            catch(CmsPageValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
            catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
        }
        if(in_array($request->method,['POST','PUT'],true)&&!$this->validOrigin($request->header('origin')))return HttpResponse::json(403,['error'=>'origin_rejected']);
        try{
            $cookie=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($cookie)?$cookie:null);
            if(!is_array($principal)||!is_int($principal['user_id']??null)||$principal['user_id']<1)return HttpResponse::json(401,['error'=>'authentication_required']);
            if($route['action']==='preview'){
                return HttpResponse::json(200,($this->invoke)('preview',['actor_id'=>$principal['user_id'],'id'=>$route['id']]));
            }
            if($route['action']==='dashboard'){
                return HttpResponse::json(200,($this->invoke)('dashboard',['actor_id'=>$principal['user_id']]));
            }
            if($route['action']==='list'){
                return HttpResponse::json(200,($this->invoke)('list',['actor_id'=>$principal['user_id'],'filters'=>$request->query]));
            }
            if($route['action']==='detail'){
                return HttpResponse::json(200,($this->invoke)('detail',['actor_id'=>$principal['user_id'],'id'=>$route['id']]));
            }
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            $input=$this->decodeBody($request);
            $args=['actor_id'=>$principal['user_id'],'input'=>$input,'id'=>$route['id']??null,'ip'=>$this->clientIp()];
            if($route['action']==='create')return HttpResponse::json(201,['page_id'=>($this->invoke)('create',$args),'status'=>'DRAFT']);
            if($route['action']==='update')($this->invoke)('update',$args);
            if($route['action']==='publish')($this->invoke)('publish',$args);
            if($route['action']==='seo_save')($this->invoke)('seo_save',$args);
            return HttpResponse::json(200,['ok'=>true]);
        }catch(AuthenticationDenied $e){return HttpResponse::json(401,['error'=>'authentication_required']);}
        catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(AuthorizationDenied $e){return HttpResponse::json(403,['error'=>'forbidden']);}
        catch(CmsPageNotFound $e){return HttpResponse::json(404,['error'=>'not_found']);}
        catch(CmsPageConflict $e){return HttpResponse::json(409,['error'=>'conflict']);}
        catch(PDOException $e){$conflict=(string)$e->getCode()==='23000';return HttpResponse::json($conflict?409:503,['error'=>$conflict?'conflict':'service_unavailable']);}
        catch(CmsPageValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(\\InvalidArgumentException $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function resolve(string $method,string $path):?array
    {
        if($method==='GET'&&preg_match('#^/api/v1/public/pages/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$path,$m))return ['action'=>'public','slug'=>$m[1]];
        if($method==='GET'&&preg_match('#^/api/v1/public/(news|announcements)$#D',$path,$m))return ['action'=>'public_list','type'=>$m[1]==='news'?'NEWS':'ANNOUNCEMENT'];
        if($method==='GET'&&preg_match('#^/api/v1/public/(news|announcements)/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$path,$m))return ['action'=>'public_detail','type'=>$m[1]==='news'?'NEWS':'ANNOUNCEMENT','slug'=>$m[2]];
        if($method==='GET'&&$path==='/api/v1/cms/dashboard')return ['action'=>'dashboard'];
        if($method==='GET'&&$path==='/api/v1/cms/pages')return ['action'=>'list'];
        if($method==='GET'&&preg_match('#^/api/v1/cms/pages/([1-9][0-9]{0,17})$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($id!==false)return ['action'=>'detail','id'=>$id];
        }
        if($method==='POST'&&$path==='/api/v1/cms/pages')return ['action'=>'create'];
        if(preg_match('#^/api/v1/cms/pages/([1-9][0-9]{0,17})/(preview|publish)$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($id===false)return null;
            if($method==='GET'&&$m[2]==='preview')return ['action'=>'preview','id'=>$id];
            if($method==='POST'&&$m[2]==='publish')return ['action'=>'publish','id'=>$id];
        }
        if($method==='PUT'&&preg_match('#^/api/v1/cms/pages/([1-9][0-9]{0,17})/seo$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($id!==false)return ['action'=>'seo_save','id'=>$id];
        }
        if($method==='PUT'&&preg_match('#^/api/v1/cms/pages/([1-9][0-9]{0,17})$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($id!==false)return ['action'=>'update','id'=>$id];
        }
        return null;
    }
    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>110000)throw new CmsPageValidation('Request body too large.');
        $type=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($type!=='application/json')throw new CmsPageValidation('JSON required.');
        try{$data=json_decode($request->body,true,24,JSON_THROW_ON_ERROR);}catch(Throwable $e){throw new CmsPageValidation('Malformed JSON.');}
        if(!is_array($data)||array_is_list($data))throw new CmsPageValidation('JSON object required.');
        return $data;
    }
    private function validOrigin(?string $origin):bool
    {
        if($origin===null||$this->appOrigin===''||$origin!==$this->appOrigin)return false;
        $expected=parse_url($this->appOrigin);$actual=parse_url($origin);
        if(!is_array($expected)||!is_array($actual)||($expected['scheme']??null)!=='https'||($actual['scheme']??null)!=='https')return false;
        foreach(['user','pass','query','fragment'] as $part)if(isset($expected[$part])||isset($actual[$part]))return false;
        if(($expected['path']??'')!==''||!isset($expected['host'],$actual['host']))return false;
        return strtolower((string)$expected['host'])===strtolower((string)$actual['host'])&&($expected['port']??443)===($actual['port']??443);
    }
    private function clientIp():?string
    {
        $ip=(string)($_SERVER['REMOTE_ADDR']??'');return filter_var($ip,FILTER_VALIDATE_IP)!==false?$ip:null;
    }
}
