<?php
declare(strict_types=1);

namespace Simkama\F02;

use Closure;
use PDO;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Security\SessionManager;
use Simkama\Security\AuthenticationDenied;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\CsrfRejected;
use Simkama\Security\AuditLogger;
use Simkama\F02\GalleryUploadRateLimited;
use Simkama\Security\AuthorizationService;
use RuntimeException;
use Throwable;

final class GalleryAdminController
{
    private const COOKIE='__Host-simkama_session';
    private Closure $authenticate;
    private Closure $assertCsrf;
    private GalleryAdminService $admin;
    private GalleryService $gallery;
    private ?GalleryUploadService $uploads=null;
    private string $storageRoot;
    private string $appOrigin;

    public function __construct(private readonly PDO $pdo, string $appOrigin, string $fingerprintKey, string $storageRoot, string $clamSocket)
    {
        $audit=new AuditLogger($pdo);$sessions=new SessionManager($pdo,$audit);
        $this->authenticate=Closure::fromCallable(static function(?string $token) use($sessions):?array{return $sessions->authenticate($token);});
        $this->assertCsrf=Closure::fromCallable(static function(array $principal,?string $csrf)use($sessions):void{$sessions->assertCsrf($principal,$csrf);});
        $this->admin=GalleryAdminService::fromPdo($pdo);
        $this->gallery=new GalleryService($pdo,new AuditLogger($pdo));
        $this->storageRoot=$storageRoot;
        if($clamSocket!==''&&$storageRoot!=='')$this->uploads=new GalleryUploadService($pdo,$audit,new GalleryImageValidator(),new ClamAvInstreamScanner($clamSocket),$storageRoot);
        $this->appOrigin=$appOrigin;
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if(!str_starts_with($request->path,'/api/v1/cms/gallery'))return HttpResponse::json(404,['error'=>'not_found']);
        if(in_array($request->method,['POST','PUT','DELETE'],true)&&!$this->validOrigin($request->header('origin')))return HttpResponse::json(403,['error'=>'origin_rejected']);
        try{
            $cookie=$request->cookies[self::COOKIE]??null;
            $principal=($this->authenticate)(is_string($cookie)?$cookie:null);
            if(!is_array($principal)||!is_int($principal['user_id']??null)||$principal['user_id']<1)return HttpResponse::json(401,['error'=>'authentication_required']);
            $actor=$principal['user_id'];
            if($request->method==='GET')return $this->read($request,$actor);
            ($this->assertCsrf)($principal,$request->header('x-csrf-token'));
            if($request->method==='POST'&&$request->path==='/api/v1/cms/gallery/categories'){
                $id=$this->admin->saveCategory($actor,$this->decodeBody($request));
                return HttpResponse::json(201,['id'=>$id,'status'=>'ACTIVE']);
            }
            if($request->method==='PUT'&&preg_match('#^/api/v1/cms/gallery/categories/([1-9][0-9]{0,17})$#D',$request->path,$m)){
                $id=(int)$m[1];$this->admin->saveCategory($actor,$this->decodeBody($request),$id);return HttpResponse::json(200,['ok'=>true,'id'=>$id]);
            }
            if($request->method==='PUT'&&preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})$#D',$request->path,$m)){
                $id=(int)$m[1];$this->admin->updatePhoto($actor,$id,$this->decodeBody($request));return HttpResponse::json(200,['ok'=>true]);
            }
            if($request->method==='DELETE'&&preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})$#D',$request->path,$m)){
                $this->admin->deletePhoto($actor,(int)$m[1]);return HttpResponse::json(200,['ok'=>true,'deleted'=>true]);
            }
            if($request->method==='POST'&&preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})/(publish|unpublish)$#D',$request->path,$m)){
                $id=(int)$m[1];$status=$m[2]==='publish'?'PUBLISHED':'UNPUBLISHED';
                (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actor,'CMS_GALLERY_PUBLISH');
                $this->gallery->setPublicationStatus($id,$actor,$status,'Admin publication action');
                return HttpResponse::json(200,['ok'=>true,'status'=>$status]);
            }
            if($request->method==='POST'&&$request->path==='/api/v1/cms/gallery/reorder'){
                $body=$this->decodeBody($request);$ids=$body['ordered_ids']??null;
                if(!is_array($ids))throw new RuntimeException('Invalid order payload.');
                $this->admin->reorder($actor,$ids);return HttpResponse::json(200,['ok'=>true]);
            }
            if($request->method==='POST'&&$request->path==='/api/v1/cms/gallery/upload'){
                (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actor,'CMS_GALLERY_MEDIA_UPLOAD');
                $file=$_FILES['photo']??null;
                if(!is_array($file)||($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)return HttpResponse::json(422,['error'=>'invalid_upload']);
                $body=$_POST;
                if($this->uploads===null)return HttpResponse::json(503,['error'=>'media_scanner_unavailable']);
                $id=$this->uploads->upload($file,$actor,(int)($body['kategori_id']??0),(string)($body['judul']??''),(string)($body['tanggal_kegiatan']??''),(string)($body['deskripsi']??''),(string)($body['alt_text']??''));
                return HttpResponse::json(201,['photo_id'=>$id,'status'=>'DRAFT']);
            }
            return HttpResponse::json(404,['error'=>'not_found']);
        }catch(AuthenticationDenied $e){return HttpResponse::json(401,['error'=>'authentication_required']);}
        catch(CsrfRejected $e){return HttpResponse::json(403,['error'=>'csrf_rejected']);}
        catch(AuthorizationDenied $e){return HttpResponse::json(403,['error'=>'forbidden']);}
        catch(\InvalidArgumentException|\JsonException $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(GalleryUploadRateLimited $e){return HttpResponse::json(429,['error'=>'rate_limited']);}
        catch(RuntimeException $e){return HttpResponse::json(422,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function read(HttpRequest $request,int $actor):HttpResponse
    {
        if(preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})/image$#D',$request->path,$m)){
            $root=$this->storageRoot;
            if($root==='')return HttpResponse::json(503,['error'=>'service_unavailable']);
            $image=$this->admin->resolvePreviewImage($actor,(int)$m[1],$root);
            if(!is_array($image))return HttpResponse::json(404,['error'=>'not_found']);
            $bytes=file_get_contents($image['path']);
            if(!is_string($bytes)||strlen($bytes)!==(int)$image['size_bytes'])return HttpResponse::json(404,['error'=>'not_found']);
            return new HttpResponse(200,['Content-Type'=>'image/webp','Content-Length'=>(string)strlen($bytes),'Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff',"Content-Security-Policy"=>"default-src 'none'; sandbox"],$bytes);
        }
        if($request->path==='/api/v1/cms/gallery/categories')return HttpResponse::json(200,['items'=>$this->admin->listCategories($actor)]);
        if($request->path==='/api/v1/cms/gallery/photos')return HttpResponse::json(200,$this->admin->listPhotos($actor,$request->query));
        if(preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})/preview$#D',$request->path,$m))return HttpResponse::json(200,$this->admin->preview($actor,(int)$m[1]));
        if(preg_match('#^/api/v1/cms/gallery/photos/([1-9][0-9]{0,17})/history$#D',$request->path,$m)){
            (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actor,'CMS_GALLERY_READ');
            $q=$this->pdo->prepare("SELECT event_code,event_at,metadata FROM security_audit_log WHERE object_type='GALERI_FOTO' AND object_id=:id ORDER BY event_at DESC,id DESC LIMIT 100");
            $q->execute(['id'=>(int)$m[1]]);return HttpResponse::json(200,['items'=>$q->fetchAll(PDO::FETCH_ASSOC)]);
        }
        return HttpResponse::json(404,['error'=>'not_found']);
    }

    private function decodeBody(HttpRequest $request):array
    {
        if(strlen($request->body)>110000)throw new RuntimeException('Body too large.');
        $type=strtolower(trim(explode(';',$request->header('content-type')??'')[0]));
        if($type!=='application/json')throw new RuntimeException('JSON required.');
        $data=json_decode($request->body,true,20,JSON_THROW_ON_ERROR);
        if(!is_array($data)||array_is_list($data))throw new RuntimeException('JSON object required.');
        return $data;
    }

    private function validOrigin(?string $origin):bool
    {
        if($origin===null||$this->appOrigin===''||$origin!==$this->appOrigin)return false;
        $expected=parse_url($this->appOrigin);$actual=parse_url($origin);
        if(!is_array($expected)||!is_array($actual)||($expected['scheme']??null)!=='https'||($actual['scheme']??null)!=='https')return false;
        foreach(['user','pass','query','fragment'] as $part)if(isset($expected[$part])||isset($actual[$part]))return false;
        return ($expected['path']??'')===''&&isset($expected['host'],$actual['host'])
            && strtolower((string)$expected['host'])===strtolower((string)$actual['host'])
            && ($expected['port']??443)===($actual['port']??443);
    }
}
