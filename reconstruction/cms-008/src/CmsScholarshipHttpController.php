<?php
declare(strict_types=1);

namespace Simkama\Cms007;

use PDO;
use PDOException;
use Simkama\Cms\CmsPageConflict;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageValidation;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Security\AuditLogger;
use Simkama\Security\SessionManager;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Throwable;

final class CmsScholarshipHttpController
{
    private const COOKIE='__Host-simkama_session';
    public function __construct(private readonly mixed $authenticate,private readonly mixed $assertCsrf,private readonly mixed $invoke,private readonly string $appOrigin='') {}

    public static function fromPdo(PDO $pdo):self
    {
        $sessions=new SessionManager($pdo,new AuditLogger($pdo));
        $service=CmsScholarshipService::fromPdo($pdo);
        return new self(
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static function(string $action,array $args)use($service):mixed{
                return match($action){
                    'list'=>$service->listForAdmin($args['actor_id'],$args['filters']),
                    'detail'=>$service->detailForAdmin($args['actor_id'],$args['id']),
                    'preview'=>$service->preview($args['actor_id'],$args['id']),
                    'create'=>$service->createDraft($args['actor_id'],$args['input'],$args['ip']),
                    'update'=>$service->updateDraft($args['actor_id'],$args['id'],$args['input'],$args['ip']),
                    'publish'=>$service->publish($args['actor_id'],$args['id'],$args['ip']),
                    'public_list'=>$service->publicList($args['filters']),
                    'public_detail'=>$service->publicBySlug($args['slug']),
                    default=>throw new \LogicException('Unknown scholarship action')
                };
            },
            (string)(getenv('APP_ORIGIN')?:'')
        );
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        $route=$this->resolve($request->method,$request->path);
        if($route===null)return HttpResponse::json(404,['error'=>'not_found']);
        if(in_array($route['action'],['public_list','public_detail'],true)){
            try{
                $data=$route['action']==='public_list'
                    ?($this->invoke)('public_list',['filters'=>$request->query])
                    :($this->invoke)('public_detail',['slug'=>$route['slug']]);
                return HttpResponse::json(200,$data);
            }catch(CmsPageNotFound $e){return HttpResponse::json(404,['error'=>'not_found']);}
            catch(CmsPageValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
            catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
        }
        if(in_array($request->method,['POST','PUT'],true)&&!$this->validOrigin($request->header('origin')))return HttpResponse::json(403,['error'=>'origin_rejected']);
        try{
            $cookie=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($cookie)?$cookie:null);
            if(!is_array($principal)||!is_int($principal['user_id']??null)||$principal['user_id']<1)return HttpResponse::json(401,['error'=>'authentication_required']);
            if($route['action']==='list')return HttpResponse::json(200,($this->invoke)('list',['actor_id'=>$principal['user_id'],'filters'=>$request->query]));
            if($route['action']==='detail')return HttpResponse::json(200,($this->invoke)('detail',['actor_id'=>$principal['user_id'],'id'=>$route['id']]));
            if($route['action']==='preview')return HttpResponse::json(200,($this->invoke)('preview',['actor_id'=>$principal['user_id'],'id'=>$route['id']]));
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            $input=$this->decodeBody($request);
            $args=['actor_id'=>$principal['user_id'],'input'=>$input,'id'=>$route['id']??null,'ip'=>$this->clientIp()];
            if($route['action']==='create')return HttpResponse::json(201,['scholarship_id'=>($this->invoke)('create',$args),'status'=>'DRAFT']);
            if($route['action']==='update')($this->invoke)('update',$args);
            if($route['action']==='publish')($this->invoke)('publish',$args);
            return HttpResponse::json(200,['ok'=>true]);
        }catch(AuthorizationDenied $e){return HttpResponse::json(403,['error'=>'forbidden']);}
        catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(CmsPageNotFound $e){return HttpResponse::json(404,['error'=>'not_found']);}
        catch(CmsPageConflict $e){return HttpResponse::json(409,['error'=>'conflict']);}
        catch(CmsPageValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(PDOException $e){$conflict=(string)$e->getCode()==='23000';return HttpResponse::json($conflict?409:503,['error'=>$conflict?'conflict':'service_unavailable']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function resolve(string $method,string $path):?array
    {
        if($method==='GET'&&$path==='/api/v1/public/scholarships')return ['action'=>'public_list'];
        if($method==='GET'&&preg_match('#^/api/v1/public/scholarships/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$path,$m))return ['action'=>'public_detail','slug'=>$m[1]];
        if($method==='GET'&&$path==='/api/v1/cms/scholarships')return ['action'=>'list'];
        if($method==='POST'&&$path==='/api/v1/cms/scholarships')return ['action'=>'create'];
        if(preg_match('#^/api/v1/cms/scholarships/([1-9][0-9]{0,17})(?:/(preview|publish))?$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($id===false)return null;
            $suffix=$m[2]??'';
            if($method==='GET'&&$suffix==='')return ['action'=>'detail','id'=>$id];
            if($method==='GET'&&$suffix==='preview')return ['action'=>'preview','id'=>$id];
            if($method==='PUT'&&$suffix==='')return ['action'=>'update','id'=>$id];
            if($method==='POST'&&$suffix==='publish')return ['action'=>'publish','id'=>$id];
        }
        return null;
    }

    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>110000)throw new CmsPageValidation('Request body too large.');
        $type=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($type!=='application/json')throw new CmsPageValidation('JSON required.');
        try{$data=json_decode($request->body,true,24,JSON_THROW_ON_ERROR);}catch(Throwable $e){throw new CmsPageValidation('Malformed JSON.');}
        $raw=trim($request->body);if(!is_array($data)||$raw===''||$raw[0]!=='{'||($data!==[]&&array_is_list($data)))throw new CmsPageValidation('JSON object required.');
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
