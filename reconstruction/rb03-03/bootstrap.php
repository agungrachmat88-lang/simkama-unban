<?php
declare(strict_types=1);
use App\Core\Router;
use App\Modules\Admin\Routes as AdminRoutes;
use App\Modules\PublicPortal\Routes as PublicPortalRoutes;
spl_autoload_register(static function(string $class):void {
    $prefix='App\\';
    if(!str_starts_with($class,$prefix)) return;
    $relative=substr($class,strlen($prefix));
    $file=__DIR__.'/app/'.str_replace('\\','/',$relative).'.php';
    if(is_file($file)) require $file;
});
date_default_timezone_set('Asia/Jakarta');
$router=new Router();
(new PublicPortalRoutes())->register($router);
(new AdminRoutes())->register($router);
return $router;
