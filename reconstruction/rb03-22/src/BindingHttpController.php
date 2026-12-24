<?php
declare(strict_types=1);

namespace Simkama\Http;

use PDO;
use PDOException;
use Simkama\BP001\StudentDataRequestService;
use Simkama\BP001\WorkflowConflict;
use Simkama\BP001\WorkflowValidation;
use Simkama\Identity\StudentBindingManager;
use Simkama\Identity\StudentBindingResolver;
use Simkama\Identity\StudentBindingUnavailable;
use Simkama\Identity\StudentSelfServiceRequestFacade;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Simkama\Security\CsrfRejected;
use Simkama\Security\SessionManager;
use Throwable;

final class BindingHttpController
{
    private const COOKIE='__Host-simkama_session';
    private const MAX_BODY_BYTES=16384;

    /** @param callable(?string):?array $authenticate @param callable(array,?string):void $assertCsrf @param callable(string,array):mixed $invoke */
    public function __construct(
        private readonly mixed $authenticate,
        private readonly mixed $assertCsrf,
        private readonly mixed $invoke
    ) {}

    public static function fromPdo(PDO $pdo):self
    {
        $audit=new AuditLogger($pdo);
        $sessions=new SessionManager($pdo,$audit);
        $authorization=new AuthorizationService($pdo);
        $manager=new StudentBindingManager($pdo,$authorization,$audit);
        $resolver=new StudentBindingResolver($pdo,$authorization);
        $requests=new StudentDataRequestService($pdo,$authorization,$audit);
        $facade=new StudentSelfServiceRequestFacade($resolver,$requests);
        return new self(
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static function(string $action,array $args)use($manager,$facade):mixed{
                return match($action){
                    'self_create'=>$facade->createDraft($args['actor_id'],$args['changes'],$args['reason'],$args['idempotency_key']),
                    'binding_create'=>$manager->createPending($args['actor_id'],$args['user_id'],$args['student_id']),
                    'binding_verify'=>$manager->verify($args['actor_id'],$args['binding_id'],$args['source_code'],$args['source_reference']),
                    'binding_revoke'=>$manager->revoke($args['actor_id'],$args['binding_id'],$args['reason']),
                    default=>throw new \LogicException('Unknown binding HTTP action')
                };
            }
        );
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='POST')return HttpResponse::json(404,['error'=>'not_found']);
        $route=$this->resolve($request->path);
        if($route===null)return HttpResponse::json(404,['error'=>'not_found']);
        try{
            $token=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($token)?$token:null);
            if(!is_array($principal)||!is_int($principal['user_id']??null)||$principal['user_id']<1)return HttpResponse::json(401,['error'=>'authentication_required']);
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            $body=$this->decodeBody($request);
            $args=['actor_id'=>$principal['user_id']];
            $action=$route['action'];
            if($action==='self_create'){
                if(array_key_exists('student_id',$body))throw new WorkflowValidation('Student ID must be derived from verified binding.');
                if(!is_array($body['changes']??null)||!is_string($body['reason']??null))throw new WorkflowValidation('Invalid request.');
                $key=$request->header('idempotency-key');
                if(!is_string($key))throw new WorkflowValidation('Idempotency key required.');
                $args+=['changes'=>$body['changes'],'reason'=>$body['reason'],'idempotency_key'=>$key];
            }elseif($action==='binding_create'){
                if(!is_int($body['user_id']??null)||$body['user_id']<1||!is_int($body['student_id']??null)||$body['student_id']<1)throw new WorkflowValidation('Invalid binding target.');
                $args+=['user_id'=>$body['user_id'],'student_id'=>$body['student_id']];
            }elseif($action==='binding_verify'){
                if(!is_string($body['source_code']??null)||!is_string($body['source_reference']??null))throw new WorkflowValidation('Verification evidence required.');
                $args+=['source_code'=>$body['source_code'],'source_reference'=>$body['source_reference']];
            }elseif($action==='binding_revoke'){
                if(!is_string($body['reason']??null))throw new WorkflowValidation('Revocation reason required.');
                $args['reason']=$body['reason'];
            }
            if(isset($route['binding_id']))$args['binding_id']=$route['binding_id'];
            $result=($this->invoke)($action,$args);
            return HttpResponse::json($action==='self_create'?201:200,$action==='self_create'?['request_id'=>$result,'status'=>'DRAFT']:['ok'=>true]);
        }catch(AuthenticationDenied $e){return HttpResponse::json(401,['error'=>'authentication_required']);}
        catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(AuthorizationDenied|StudentBindingUnavailable $e){return HttpResponse::json(403,['error'=>'forbidden']);}
        catch(WorkflowConflict $e){return HttpResponse::json(409,['error'=>'conflict']);}
        catch(PDOException $e){return HttpResponse::json(409,['error'=>'conflict']);}
        catch(WorkflowValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(500,['error'=>'internal_error']);}
    }

    private function resolve(string $path):?array
    {
        if($path==='/api/v1/student-data-requests/self')return ['action'=>'self_create'];
        if($path==='/api/v1/identity-bindings')return ['action'=>'binding_create'];
        if(preg_match('#^/api/v1/identity-bindings/([1-9][0-9]{0,17})/(verify|revoke)$#D',$path,$m)){
            $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if($id===false)return null;
            return ['action'=>$m[2]==='verify'?'binding_verify':'binding_revoke','binding_id'=>$id];
        }
        return null;
    }

    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>self::MAX_BODY_BYTES)throw new WorkflowValidation('Request body too large.');
        $contentType=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($contentType!=='application/json')throw new WorkflowValidation('JSON required.');
        try{$data=json_decode($request->body,true,24,JSON_THROW_ON_ERROR);}catch(Throwable $e){throw new WorkflowValidation('Malformed JSON.');}
        if(!is_array($data)||array_is_list($data))throw new WorkflowValidation('JSON object required.');
        return $data;
    }
}
