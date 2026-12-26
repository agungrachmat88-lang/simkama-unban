<?php
declare(strict_types=1);

use Simkama\Http\AuthHttpController;
use Simkama\Http\BindingHttpController;
use Simkama\Http\Bp001HttpController;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Simkama\Cms\CmsPageHttpController;
use Simkama\Cms004\CmsPublicPageController;
use Simkama\Cms006\CmsEditorialPublicController;
use Simkama\Cms007\CmsEventHttpController;
use Simkama\Cms007\CmsEventPublicController;
use Simkama\Cms007\CmsEventService;
use Simkama\Cms008\CmsScholarshipHttpController;
use Simkama\Cms008\CmsScholarshipPublicController;
use Simkama\Cms008\CmsScholarshipService;
use Simkama\Cms\CmsPageService;
use Simkama\Cms009\CmsFaqPublicController;
use Simkama\Cms010\CmsNavigationHttpController;
use Simkama\Cms011\CmsSeoPublicController;

$root=dirname(__DIR__,3);
require_once $root.'/reconstruction/rb03-28/bootstrap.php';

function simkamaBrandPublicHtml(string $html):string
{
    if (stripos($html,'<html')===false) return $html;
    header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'",true);
    $logo='<img class="unban-logo" src="/assets/logo-universitas-bandung.webp" alt="Logo Universitas Bandung">';
    $html=str_replace('<span class="seal">UB</span>',$logo,$html);
    $html=str_replace('<a class="back" href="/">← Kembali ke Portal</a>','<div class="public-nav-links" aria-label="Navigasi utama"><a href="/">Beranda</a><a href="/news">Berita</a><a href="/announcements">Pengumuman</a><a href="/agenda">Agenda</a><a href="/beasiswa">Beasiswa</a><a href="/faq">FAQ</a></div>',$html);
    $styles='.unban-logo{display:block;width:48px;height:58px;object-fit:contain;flex:0 0 auto;background:#fff}.public-nav-links{display:flex;align-items:center;justify-content:flex-end;gap:clamp(9px,1.5vw,18px);flex-wrap:wrap}.public-nav-links a{color:#17365d;text-decoration:none;font-size:11px;font-weight:700;white-space:nowrap}.public-nav-links a:hover,.public-nav-links a:focus-visible{color:#1769d2;text-decoration:underline}@media(max-width:760px){.nav{align-items:center;flex-wrap:wrap;padding:10px 0}.public-nav-links{width:100%;justify-content:flex-start;gap:8px 14px;padding:8px 0 12px}.public-nav-links a{font-size:10px}.unban-logo{width:40px;height:48px}}';
    $html=str_replace('</style>',$styles.'</style>',$html);
    return $html;
}
ob_start('simkamaBrandPublicHtml');


function simkamaControllers():?array
{
    $host=getenv('DB_HOST');$name=getenv('DB_NAME');$user=getenv('DB_USER');
    $appOrigin=getenv('APP_ORIGIN');$fingerprintKey=getenv('LOGIN_FINGERPRINT_KEY');
    if(!is_string($host)||$host===''||!is_string($name)||$name===''||!is_string($user)||$user===''||!is_string($appOrigin)||!is_string($fingerprintKey)||strlen($fingerprintKey)<32)return null;
    $port=getenv('DB_PORT')?:'3306';$password=getenv('DB_PASSWORD')?:'';
    if(!ctype_digit((string)$port)||(int)$port<1||(int)$port>65535)return null;
    if(!preg_match('/^[A-Za-z0-9_]+$/D',$name))return null;
    $pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$password,[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false,
        PDO::ATTR_TIMEOUT=>8
    ]);
    return [AuthHttpController::fromPdo($pdo,$appOrigin,$fingerprintKey),BindingHttpController::fromPdo($pdo),Bp001HttpController::fromPdo($pdo),CmsPageHttpController::fromPdo($pdo),CmsPublicPageController::fromPdo($pdo),new CmsEditorialPublicController(CmsPageService::fromPdo($pdo),static function(int $pageId)use($pdo):array{$q=$pdo->prepare('SELECT seo_title,seo_description,canonical_path,robots_index,robots_follow FROM cms_page_seo WHERE page_id=:id LIMIT 1');$q->execute(['id'=>$pageId]);return $q->fetch(PDO::FETCH_ASSOC)?:[];}),CmsEventHttpController::fromPdo($pdo),new CmsEventPublicController(CmsEventService::fromPdo($pdo)),CmsScholarshipHttpController::fromPdo($pdo),new CmsScholarshipPublicController(CmsScholarshipService::fromPdo($pdo)),new CmsFaqPublicController(static fn(array $filters):array=>CmsPageService::fromPdo($pdo)->publicFaqList($filters)),CmsNavigationHttpController::fromPdo($pdo,$appOrigin,array_values(array_filter(array_map('trim',explode(',',(string)(getenv('CMS_NAVIGATION_EXTERNAL_HOSTS')?:'')))))),CmsSeoPublicController::fromPdo($pdo),$pdo];
}

try{
    $controllers=simkamaControllers();
    if(!$controllers){HttpResponse::json(503,['error'=>'service_unavailable'])->send();}
    $request=HttpRequest::fromGlobals();
    if($request->path==='/robots.txt'||$request->path==='/sitemap.xml')$controllers[12]->handle($request)->send();
    if($request->path==='/profil'||$request->path==='/layanan'){
        $directory=new CmsPublicDirectoryController(static fn(string $type,array $filters):array=>CmsPageService::fromPdo($controllers[13])->publicDirectoryList($type,$filters));
        $directory->handle($request)->send();
    }
    if($request->path==='/prestasi'||str_starts_with($request->path,'/prestasi/')){
        $achievementService=new AchievementDirectoryService($controllers[13]);
        $achievementController=new AchievementDirectoryController(
            static fn(array $filters):array=>$achievementService->publicList($filters),
            static fn(string $slug):?array=>$achievementService->publicDetail($slug)
        );
        $achievementController->handle($request)->send();
    }
    if(str_starts_with($request->path,'/api/v1/cms/gallery')){
        $galleryStorage=getenv('GALLERY_PRIVATE_STORAGE');
        $clamSocket=getenv('GALLERY_CLAMD_SOCKET');
        $fingerprintKey=getenv('LOGIN_FINGERPRINT_KEY');
        if(!is_string($fingerprintKey)||strlen($fingerprintKey)<32){
            HttpResponse::json(503,['error'=>'service_unavailable'])->send();
        }
        require_once $root.'/reconstruction/f02/src/GalleryMediaSafety.php';
        $adminController=new GalleryAdminController($controllers[13],(string)(getenv('APP_ORIGIN')?:''),$fingerprintKey,is_string($galleryStorage)?$galleryStorage:'',is_string($clamSocket)?$clamSocket:'');
        $adminController->handle($request)->send();
    }
    if($request->path==='/api/v1/public/gallery'||$request->path==='/galeri'||str_starts_with($request->path,'/galeri/')||preg_match('#^/media/galeri/[a-f0-9]{32}$#D',$request->path)){
        $storageRoot=getenv('GALLERY_PRIVATE_STORAGE');
        // The directory and detail pages remain available even when media storage is not configured.
        // Image resolution itself fails closed until a private absolute storage root is available.
        if(!is_string($storageRoot)||!str_starts_with($storageRoot,DIRECTORY_SEPARATOR))$storageRoot='';
        $galleryService=new GalleryService($controllers[13],new AuditLogger($controllers[13]));
        $galleryController=new GalleryPublicController(
            static fn(array $filters):array=>$galleryService->publicList($filters),
            static fn(string $slug):?array=>$galleryService->publicDetail($slug),
            static fn(string $id):?array=>$galleryService->resolvePublicImage($id,$storageRoot)
        );
        $galleryController->handle($request)->send();
    }
    if($request->path==='/organisasi'){
        $directoryService=new OrmawaDirectoryService($controllers[13]);
        $directory=new OrmawaDirectoryController(
            static fn(array $filters):array=>$directoryService->publicList($filters),
            static fn(string $type,string $code):?array=>$directoryService->publicDetail($type,$code)
        );
        $directory->handle($request)->send();
    }
    if($request->path==='/news'||$request->path==='/announcements'||str_starts_with($request->path,'/news/')||str_starts_with($request->path,'/announcements/'))$controllers[5]->handle($request)->send();
    if($request->path==='/agenda'||str_starts_with($request->path,'/agenda/'))$controllers[7]->handle($request)->send();
    if($request->path==='/beasiswa'||str_starts_with($request->path,'/beasiswa/'))$controllers[9]->handle($request)->send();
    if($request->path==='/faq'||$request->path==='/api/v1/public/faq')$controllers[10]->handle($request)->send();
    if(str_starts_with($request->path,'/pages/'))$controllers[4]->handle($request)->send();
    if($request->path==='/api/v1/cms/navigation'||str_starts_with($request->path,'/api/v1/cms/navigation/')||$request->path==='/api/v1/public/navigation')$controllers[11]->handle($request)->send();
    if(str_starts_with($request->path,'/api/v1/auth/'))$controllers[0]->handle($request)->send();
    if(str_starts_with($request->path,'/api/v1/identity-bindings')||$request->path==='/api/v1/student-data-requests/self')$controllers[1]->handle($request)->send();
    if(str_starts_with($request->path,'/api/v1/cms/events')||str_starts_with($request->path,'/api/v1/public/agenda'))$controllers[6]->handle($request)->send();
    if(str_starts_with($request->path,'/api/v1/cms/scholarships')||str_starts_with($request->path,'/api/v1/public/scholarships'))$controllers[8]->handle($request)->send();
    if($request->path==='/api/v1/cms/dashboard'||str_starts_with($request->path,'/api/v1/cms/pages')||str_starts_with($request->path,'/api/v1/public/pages/'))$controllers[3]->handle($request)->send();
    $controllers[2]->handle($request)->send();
}catch(Throwable $e){
    $message=preg_replace('/(password|passwd|pwd)(\\s*[=:]\\s*)\\S+/i','$1$2[redacted]',$e->getMessage());
    error_log('[SIMKAMA_RUNTIME] class='.get_class($e).' code='.$e->getCode().' message='.substr((string)$message,0,500));
    HttpResponse::json(503,['error'=>'service_unavailable'])->send();
}
