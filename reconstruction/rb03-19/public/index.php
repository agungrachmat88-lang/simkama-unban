<?php
declare(strict_types=1);

use Simkama\Http\AuthHttpController;
use Simkama\Http\BindingHttpController;
use Simkama\Http\Bp001HttpController;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;

$root=dirname(__DIR__,3);
require_once $root.'/reconstruction/rb03-16/src/Exceptions.php';
spl_autoload_register(static function(string $class)use($root):void{
    $maps=[
        'Simkama\\Http\\'=>$root.'/reconstruction/rb03-19/src/',
        'Simkama\\BP001\\'=>$root.'/reconstruction/rb03-18/src/',
        'Simkama\\Identity\\'=>$root.'/reconstruction/rb03-21/src/',
        'Simkama\\Security\\'=>$root.'/reconstruction/rb03-16/src/'
    ];
    foreach($maps as $prefix=>$directory){
        if(str_starts_with($class,$prefix)){
            $file=$directory.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
            if(is_file($file))require_once $file;
            return;
        }
    }
});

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
    return [AuthHttpController::fromPdo($pdo,$appOrigin,$fingerprintKey),BindingHttpController::fromPdo($pdo),Bp001HttpController::fromPdo($pdo)];
}

try{
    $controllers=simkamaControllers();
    if(!$controllers){HttpResponse::json(503,['error'=>'service_unavailable'])->send();}
    $request=HttpRequest::fromGlobals();
    if(str_starts_with($request->path,'/api/v1/auth/'))$controllers[0]->handle($request)->send();
    if(str_starts_with($request->path,'/api/v1/identity-bindings')||$request->path==='/api/v1/student-data-requests/self')$controllers[1]->handle($request)->send();
    $controllers[2]->handle($request)->send();
}catch(Throwable $e){
    HttpResponse::json(503,['error'=>'service_unavailable'])->send();
}
