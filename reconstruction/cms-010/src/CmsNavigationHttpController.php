<?php
declare(strict_types=1);

namespace Simkama\Cms010;

use PDO;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Throwable;

final class CmsNavigationHttpController
{
    private const COOKIE='__Host-simkama_session';

    public function __construct(
        private readonly CmsNavigationService $service,
        private readonly mixed $authenticate,
        private readonly mixed $assertCsrf,
        private readonly string $appOrigin
    ) {}

    public static function fromPdo(PDO $pdo,string $appOrigin,array $externalHostAllowlist=[]): self
    {
        $sessions=new \Simkama\Security\SessionManager($pdo,new \Simkama\Security\AuditLogger($pdo));
        return new self(
            CmsNavigationService::fromPdo($pdo,$externalHostAllowlist),
            static fn(?string $token):?array=>$sessions->authenticate($token),
            static function(array $principal,?string $token)use($sessions):void{$sessions->assertCsrf($principal,$token);},
            $appOrigin
        );
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method==='GET' && $request->path==='/api/v1/public/navigation') {
            try { return HttpResponse::json(200,$this->service->publicNavigation()); }
            catch (Throwable) { return HttpResponse::json(503,['error'=>'service_unavailable']); }
        }

        if ($request->path==='/api/v1/cms/navigation' && $request->method==='GET') {
            try {
                $principal=$this->principal($request);
                return HttpResponse::json(200,$this->service->listForAdmin((int)$principal['user_id']));
            } catch (AuthorizationDenied $e) { return HttpResponse::json(403,['error'=>'forbidden']); }
            catch (Throwable $e) { return $this->authError($e); }
        }

        $itemId=null;
        if (preg_match('#^/api/v1/cms/navigation/items/([1-9][0-9]{0,17})$#D',$request->path,$m)) {
            $parsed=filter_var($m[1],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if ($parsed===false) return HttpResponse::json(404,['error'=>'not_found']);
            $itemId=(int)$parsed;
        }
        $isCreate=$request->method==='POST' && $request->path==='/api/v1/cms/navigation/items';
        $isUpdate=$request->method==='PUT' && $itemId!==null;
        if (!$isCreate && !$isUpdate) return HttpResponse::json(404,['error'=>'not_found']);

        try {
            if (!$this->validOrigin($request->header('origin'))) return HttpResponse::json(403,['error'=>'origin_rejected']);
            $principal=$this->principal($request);
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            $input=$this->decodeBody($request);
            if ($isUpdate) {
                if (isset($input['id']) && (string)$input['id']!==(string)$itemId) return HttpResponse::json(422,['error'=>'invalid_request']);
                $input['id']=$itemId;
            }
            $id=$this->service->saveItem((int)$principal['user_id'],$input,$this->clientIp());
            return HttpResponse::json($isCreate?201:200,['item_id'=>$id]);
        } catch (CsrfRejected $e) { return HttpResponse::json(403,['error'=>'csrf_rejected']); }
        catch (AuthorizationDenied $e) { return HttpResponse::json(403,['error'=>'forbidden']); }
        catch (CmsNavigationValidation $e) { return HttpResponse::json(422,['error'=>'invalid_request']); }
        catch (CmsNavigationNotFound $e) { return HttpResponse::json(404,['error'=>'not_found']); }
        catch (Throwable $e) { return $this->authError($e); }
    }

    private function principal(HttpRequest $request): array
    {
        $token=$request->cookies[self::COOKIE]??null;
        $principal=($this->authenticate)(is_string($token)?$token:null);
        if (!is_array($principal) || !is_int($principal['user_id']??null)) throw new \RuntimeException('authentication_required');
        return $principal;
    }

    private function decodeBody(HttpRequest $request): array
    {
        if (strlen($request->body)>8192) throw new CmsNavigationValidation('Request body too large.');
        $type=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if ($type!=='application/json') throw new CmsNavigationValidation('JSON required.');
        try { $data=json_decode($request->body,true,16,JSON_THROW_ON_ERROR); }
        catch (Throwable) { throw new CmsNavigationValidation('Malformed JSON.'); }
        if (!is_array($data) || array_is_list($data)) throw new CmsNavigationValidation('JSON object required.');
        return $data;
    }

    private function validOrigin(?string $origin): bool
    {
        if ($origin===null || $this->appOrigin==='' || $origin!==$this->appOrigin) return false;
        $expected=parse_url($this->appOrigin);$actual=parse_url($origin);
        if (!is_array($expected)||!is_array($actual)||($expected['scheme']??null)!=='https'||($actual['scheme']??null)!=='https') return false;
        foreach (['user','pass','query','fragment'] as $part) if (isset($expected[$part])||isset($actual[$part])) return false;
        if (($expected['path']??'')!=='' || !isset($expected['host'],$actual['host'])) return false;
        return strtolower((string)$expected['host'])===strtolower((string)$actual['host']) && (int)($expected['port']??443)===(int)($actual['port']??443);
    }

    private function clientIp(): ?string
    {
        $ip=(string)($_SERVER['REMOTE_ADDR']??'');
        return filter_var($ip,FILTER_VALIDATE_IP)!==false?$ip:null;
    }

    private function authError(Throwable $e): HttpResponse
    {
        return $e->getMessage()==='authentication_required'
            ? HttpResponse::json(401,['error'=>'authentication_required'])
            : HttpResponse::json(503,['error'=>'service_unavailable']);
    }
}
