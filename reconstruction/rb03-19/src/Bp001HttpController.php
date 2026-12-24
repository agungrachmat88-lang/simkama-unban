<?php
declare(strict_types=1);
namespace Simkama\Http;

use PDO;
use Simkama\BP001\StudentDataRequestService;
use Simkama\BP001\WorkflowConflict;
use Simkama\BP001\WorkflowValidation;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Simkama\Security\CsrfRejected;
use Simkama\Security\SessionManager;
use Throwable;

final class Bp001HttpController
{
    private const MAX_BODY_BYTES=16384;
    private const SESSION_COOKIE='__Host-simkama_session';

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
        $service=new StudentDataRequestService($pdo,$authorization,$audit);
        return new self(
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);},
            static function(string $action,array $args)use($service):mixed{
                return match($action){
                    'create'=>$service->createDraft($args['actor_id'],$args['student_id'],$args['changes'],$args['reason'],$args['idempotency_key']),
                    'submit'=>$service->submit($args['actor_id'],$args['request_id'],$args['expected_version']),
                    'verification_start'=>$service->beginVerification($args['actor_id'],$args['request_id'],$args['expected_version']),
                    'revision'=>$service->requestRevision($args['actor_id'],$args['request_id'],$args['expected_version'],$args['reason']),
                    'resubmit'=>$service->resubmit($args['actor_id'],$args['request_id'],$args['expected_version'],$args['changes'],$args['reason']),
                    'verification_complete'=>$service->completeVerification($args['actor_id'],$args['request_id'],$args['expected_version'],$args['basis_ref']),
                    'hold'=>$service->holdForAuthority($args['actor_id'],$args['request_id'],$args['expected_version'],$args['reason']),
                    default=>throw new \LogicException('Unknown service action')
                };
            }
        );
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='POST')return HttpResponse::json(404,['error'=>'not_found']);
        $route=$this->resolve($request->path);
        if($route===null)return HttpResponse::json(404,['error'=>'not_found']);
        $token=$request->cookies[self::SESSION_COOKIE]??null;
        try{
            $principal=($this->authenticate)(is_string($token)?$token:null);
            if(!is_array($principal)||!isset($principal['user_id'])||!is_int($principal['user_id'])||$principal['user_id']<1)return HttpResponse::json(401,['error'=>'authentication_required']);
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            $payload=$this->decodeBody($request);
            $args=['actor_id'=>$principal['user_id'],'request_id'=>$route['id']??null,'expected_version'=>$payload['expected_version']??null];
            $action=$route['action'];
            if($action==='create'){
                $studentId=$payload['student_id']??null;
                if(!is_int($studentId)||$studentId<1)throw new WorkflowValidation('Invalid student reference.');
                $changes=$payload['changes']??null;
                if(!is_array($changes))throw new WorkflowValidation('Invalid changes.');
                $reason=$payload['reason']??null;
                if(!is_string($reason))throw new WorkflowValidation('Invalid reason.');
                $key=$request->header('idempotency-key');
                if(!is_string($key))throw new WorkflowValidation('Missing idempotency key.');
                $args+=['student_id'=>$studentId,'changes'=>$changes,'reason'=>$reason,'idempotency_key'=>$key];
            }else{
                if(!is_int($args['expected_version'])||$args['expected_version']<1)throw new WorkflowValidation('Invalid expected version.');
                if(in_array($action,['revision','resubmit','hold'],true)){
                    if(!is_string($payload['reason']??null))throw new WorkflowValidation('Invalid reason.');
                    $args['reason']=$payload['reason'];
                }
                if($action==='resubmit'){
                    if(!is_array($payload['changes']??null))throw new WorkflowValidation('Invalid changes.');
                    $args['changes']=$payload['changes'];
                }
                if($action==='verification_complete'){
                    if(!is_string($payload['basis_ref']??null))throw new WorkflowValidation('Invalid verification basis.');
                    $args['basis_ref']=$payload['basis_ref'];
                }
            }
            $result=($this->invoke)($action,$args);
            return HttpResponse::json($action==='create'?201:200,$action==='create'?['request_id'=>$result,'status'=>'DRAFT']:['ok'=>true]);
        }catch(AuthenticationDenied $e){return HttpResponse::json(401,['error'=>'authentication_required']);}
        catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(AuthorizationDenied $e){return HttpResponse::json(403,['error'=>'forbidden']);}
        catch(WorkflowConflict $e){return HttpResponse::json(409,['error'=>'conflict']);}
        catch(WorkflowValidation $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(500,['error'=>'internal_error']);}
    }

    private function resolve(string $path):?array
    {
        if($path==='/api/v1/student-data-requests')return ['action'=>'create'];
        if(!preg_match('#^/api/v1/student-data-requests/([1-9][0-9]{0,17})/(submit|verification/start|revision|resubmit|verification/complete|hold)$#D',$path,$m))return null;
        $id=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if($id===false)return null;
        $action=match($m[2]){
            'submit'=>'submit','verification/start'=>'verification_start','revision'=>'revision','resubmit'=>'resubmit','verification/complete'=>'verification_complete','hold'=>'hold',default=>null
        };
        return $action===null?null:['action'=>$action,'id'=>$id];
    }

    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>self::MAX_BODY_BYTES)throw new WorkflowValidation('Request body too large.');
        $contentType=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($contentType!=='application/json')throw new WorkflowValidation('Content-Type must be application/json.');
        try{$data=json_decode($request->body,true,32,JSON_THROW_ON_ERROR);}catch(Throwable $e){throw new WorkflowValidation('Invalid JSON.');}
        if(!is_array($data)||array_is_list($data))throw new WorkflowValidation('JSON object required.');
        return $data;
    }
}
