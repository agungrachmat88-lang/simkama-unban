<?php
declare(strict_types=1);
namespace App\Core;
final class Router
{
    /** @var array<string,array<string,callable(Request):Response>> */
    private array $routes=[];
    public function add(string $method,string $path,callable $handler): void
    {
        $method=strtoupper($method);
        if(!preg_match('/^[A-Z]+$/',$method)||$path===''||$path[0]!=='/') throw new \InvalidArgumentException('Invalid route definition');
        if(isset($this->routes[$method][$path])) throw new \LogicException('Duplicate route: '.$method.' '.$path);
        $this->routes[$method][$path]=$handler;
    }
    public function dispatch(Request $request): Response
    {
        $handler=$this->routes[$request->method][$request->path]??null;
        return $handler===null?new Response(404,['Content-Type'=>'text/plain; charset=utf-8'],'Not Found'):$handler($request);
    }
    /** @return list<string> */
    public function registeredRoutes(): array
    {
        $items=[];
        foreach($this->routes as $method=>$routes) foreach(array_keys($routes) as $path) $items[]=$method.' '.$path;
        sort($items);
        return $items;
    }
}
