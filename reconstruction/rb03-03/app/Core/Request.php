<?php
declare(strict_types=1);
namespace App\Core;
final class Request
{
    public function __construct(public readonly string $method, public readonly string $path) {}
    public static function fromGlobals(): self
    {
        $method=strtoupper((string)($_SERVER['REQUEST_METHOD']??'GET'));
        $uri=(string)($_SERVER['REQUEST_URI']??'/');
        $path=parse_url($uri,PHP_URL_PATH);
        if(!is_string($path)||$path==='') $path='/';
        $path='/'.trim($path,'/');
        if($path!=='/') $path=rtrim($path,'/');
        return new self($method,$path);
    }
}
