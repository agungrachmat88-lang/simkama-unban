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

$root=dirname(__DIR__,3);
require_once $root.'/reconstruction/rb03-28/bootstrap.php';

$simkamaRequestPath=parse_url((string)($_SERVER['REQUEST_URI']??'/'),PHP_URL_PATH);
if($simkamaRequestPath==='/_ops/testing-schema-bootstrap'){
    require_once $root.'/reconstruction/rb03-30/testing_schema_bootstrap.php';
    simkamaTestingSchemaBootstrap();
    exit;
}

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
    return [AuthHttpController::fromPdo($pdo,$appOrigin,$fingerprintKey),BindingHttpController::fromPdo($pdo),Bp001HttpController::fromPdo($pdo),CmsPageHttpController::fromPdo($pdo),CmsPublicPageController::fromPdo($pdo),new CmsEditorialPublicController(CmsPageService::fromPdo($pdo)),CmsEventHttpController::fromPdo($pdo),new CmsEventPublicController(CmsEventService::fromPdo($pdo)),CmsScholarshipHttpController::fromPdo($pdo),new CmsScholarshipPublicController(CmsScholarshipService::fromPdo($pdo)),new CmsFaqPublicController(static fn(array $filters):array=>CmsPageService::fromPdo($pdo)->publicFaqList($filters)),CmsNavigationHttpController::fromPdo($pdo,$appOrigin,array_values(array_filter(array_map('trim',explode(',',(string)(getenv('CMS_NAVIGATION_EXTERNAL_HOSTS')?:''))))))];
}

try{
    $controllers=simkamaControllers();
    if(!$controllers){HttpResponse::json(503,['error'=>'service_unavailable'])->send();}
    $request=HttpRequest::fromGlobals();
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
