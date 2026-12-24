<?php
declare(strict_types=1);
namespace App\Modules\Admin;
use App\Core\ModuleProvider;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
final class Routes implements ModuleProvider
{
    public function register(Router $router): void
    {
        // Fail closed until authentication, session, RBAC and audit services are implemented.
        $router->add('GET','/admin',static fn(Request $request):Response=>new Response(503,['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store'],'Admin workspace is not enabled: authentication and authorization are not implemented.'));
    }
}
