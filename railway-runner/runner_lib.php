<?php
declare(strict_types=1);

/** Validate non-secret runner settings before constructing a PDO DSN. */
function validateRunnerConfig(array $config): array
{
    $host = (string)($config['DB_HOST'] ?? '');
    $port = (string)($config['DB_PORT'] ?? '3306');
    $name = (string)($config['DB_NAME'] ?? '');
    $user = (string)($config['DB_USER'] ?? '');
    $password = $config['DB_PASSWORD'] ?? null;
    $expectedMajor = (string)($config['EXPECTED_MYSQL_MAJOR'] ?? '8');

    if ($host === '' || $name === '' || $user === '' || !is_string($password) || $password === '') {
        throw new InvalidArgumentException('Required DB environment variables are missing');
    }
    if (!preg_match('/^[A-Za-z0-9._-]+$/', $host)) {
        throw new InvalidArgumentException('DB_HOST has invalid format');
    }
    if (!ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) {
        throw new InvalidArgumentException('DB_PORT has invalid format');
    }
    // Restrict the schema identifier to avoid PDO DSN delimiter injection.
    if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
        throw new InvalidArgumentException('DB_NAME has invalid format');
    }
    if (!ctype_digit($expectedMajor) || (int)$expectedMajor < 1 || (int)$expectedMajor > 99) {
        throw new InvalidArgumentException('EXPECTED_MYSQL_MAJOR must be a positive major version');
    }

    return [
        'host' => $host,
        'port' => (int)$port,
        'name' => $name,
        'user' => $user,
        'password' => $password,
        'expectedMajor' => (int)$expectedMajor,
    ];
}

function mysqlVersionMatchesExpectedMajor(string $serverVersion, int $expectedMajor): bool
{
    if (!preg_match('/^(\\d+)\\./', $serverVersion, $matches)) {
        return false;
    }
    return (int)$matches[1] === $expectedMajor;
}
