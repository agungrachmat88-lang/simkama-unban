<?php
declare(strict_types=1);
namespace Simkama\Http;

final class HttpResponse
{
    public function __construct(public readonly int $status,public readonly array $headers,public readonly string $body){}
    public static function json(int $status,array $payload):self
    {
        return new self($status,['Content-Type'=>'application/json; charset=utf-8','Cache-Control'=>'no-store, private','X-Content-Type-Options'=>'nosniff'],json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));
    }
    public function send():never
    {
        http_response_code($this->status);
        foreach($this->headers as $name=>$value)header($name.': '.$value);
        echo $this->body;
        exit;
    }
}
