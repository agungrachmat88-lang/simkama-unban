<?php
declare(strict_types=1);

final class UsernamePolicy
{
    public static function normalize(string $username): string
    {
        $value = strtolower(trim($username, " \t\n\r\0\x0B"));
        if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,99}$/D', $value)) {
            throw new InvalidArgumentException('Username must be 3-100 lowercase ASCII letters, digits, dot, underscore or hyphen, starting with a letter or digit.');
        }
        return $value;
    }
}
