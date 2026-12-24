<?php
declare(strict_types=1);

namespace Simkama\Security;

use InvalidArgumentException;

final class UsernameCanonicalizer
{
    public static function normalize(string $username): string
    {
        $value = strtolower(trim($username, " \t\n\r\0\x0B"));
        if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,99}$/D', $value)) {
            throw new InvalidArgumentException('Invalid username format.');
        }
        return $value;
    }
}
