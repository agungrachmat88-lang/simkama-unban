<?php
declare(strict_types=1);
namespace Simkama\Http;

final class HttpRequest
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $headers=[],
        public readonly array $cookies=[],
        public readonly string $body='',
        public readonly array $query=[]
    ) {}

    public static function fromGlobals(): self
    {
        $headers=function_exists('getallheaders')?getallheaders():[];
        $normalized=[];
        foreach($headers as $name=>$value)$normalized[strtolower((string)$name)]=(string)$value;
        $uri=(string)($_SERVER['REQUEST_URI']??'/');
        $path=parse_url($uri,PHP_URL_PATH);
        if(!is_string($path)||$path===''||strlen($path)>2048)$path='/';
        $path='/'.trim($path,'/');
        if($path!=='/')$path=rtrim($path,'/');
        $queryString=parse_url($uri,PHP_URL_QUERY);$query=[];if(is_string($queryString))parse_str($queryString,$query);
        return new self(strtoupper((string)($_SERVER['REQUEST_METHOD']??'GET')),$path,$normalized,$_COOKIE??[],(string)file_get_contents('php://input',false,null,0,16385),$query);
    }

    public function header(string $name):?string
    {
        $value=$this->headers[strtolower($name)]??null;
        return is_string($value)?$value:null;
    }
}
