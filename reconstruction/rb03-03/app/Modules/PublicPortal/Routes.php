<?php
declare(strict_types=1);
namespace App\Modules\PublicPortal;
use App\Core\ModuleProvider;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
final class Routes implements ModuleProvider
{
    public function register(Router $router): void
    {
        $router->add('GET','/',static fn(Request $request):Response=>new Response(200,['Content-Type'=>'text/html; charset=utf-8','X-Content-Type-Options'=>'nosniff'],'<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SIMKAMA UNBAN</title><main><h1>SIMKAMA UNBAN</h1><p>Kerangka aplikasi tersedia. Konten publik akan diaktifkan setelah model data dan sumber konten disahkan.</p></main></html>'));
        $router->add('GET','/health',static fn(Request $request):Response=>new Response(200,['Content-Type'=>'application/json; charset=utf-8','Cache-Control'=>'no-store'],'{"status":"ok","application":"simkama-unban","mode":"scaffold"}'));
    }
}
