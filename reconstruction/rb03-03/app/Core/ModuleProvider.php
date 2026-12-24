<?php
declare(strict_types=1);
namespace App\Core;
interface ModuleProvider { public function register(Router $router): void; }
