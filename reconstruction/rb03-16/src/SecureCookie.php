<?php
declare(strict_types=1);

namespace Simkama\Security;

use RuntimeException;

final class SecureCookie
{
    public static function issue(string $token, int $expiresIn): void
    {
        if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS']==='' || $_SERVER['HTTPS']==='off') {
            throw new RuntimeException('Authentication cookies require HTTPS.');
        }
        setcookie('__Host-simkama_session',$token,[
            'expires'=>time()+$expiresIn,
            'path'=>'/',
            'secure'=>true,
            'httponly'=>true,
            'samesite'=>'Lax'
        ]);
    }

    public static function clear(): void
    {
        if (!headers_sent()) {
            setcookie('__Host-simkama_session','',[
                'expires'=>1,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Lax'
            ]);
        }
    }
}
