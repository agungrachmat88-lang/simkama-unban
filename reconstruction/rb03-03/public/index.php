<?php
declare(strict_types=1);
use App\Core\Request;
$router=require dirname(__DIR__).'/bootstrap.php';
$router->dispatch(Request::fromGlobals())->send();
