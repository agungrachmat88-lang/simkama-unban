<?php
declare(strict_types=1);

function fail(string $message, int $code = 1): never {
    fwrite(STDERR, "[FAIL] {$message}\n");
    exit($code);
}
function pass(string $message): void {
    fwrite(STDOUT, "[PASS] {$message}\n");
}

if (!extension_loaded('pdo_mysql')) fail('pdo_mysql extension is missing');
pass('pdo_mysql extension loaded');

$host = getenv('DB_HOST') ?: '';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: '';
$user = getenv('DB_USER') ?: '';
$password = getenv('DB_PASSWORD');
if ($host === '' || $name === '' || $user === '' || $password === false || $password === '') {
    fail('Required DB environment variables are missing');
}
if (!preg_match('/^[A-Za-z0-9._-]+$/', $host) || !ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) {
    fail('DB host or port has invalid format');
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 8,
    ]);
} catch (Throwable $e) {
    fail('Private MySQL connection failed: ' . get_class($e));
}
pass('Private MySQL connection established');

$server = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
if (!preg_match('/^8\./', $server)) fail('Unexpected MySQL version: ' . $server);
pass('MySQL server version: ' . $server);

$db = (string)$pdo->query('SELECT DATABASE()')->fetchColumn();
if ($db !== $name) fail('Connected database does not match DB_NAME');
pass('Database selected: ' . $db);

$tables = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'")->fetchColumn();
$fks = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.referential_constraints WHERE constraint_schema = DATABASE()")->fetchColumn();
$pks = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE constraint_schema = DATABASE() AND constraint_type = 'PRIMARY KEY'")->fetchColumn();

printf("[INFO] base_tables=%d foreign_key_constraints=%d primary_key_constraints=%d\n", $tables, $fks, $pks);
if ($tables < 1) fail('No base tables found in target database');
pass('Schema inventory query completed');

$required = ['users','roles','permissions','user_roles','role_permissions','iam_sessions'];
$existing = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
$missing = array_values(array_diff($required, $existing));
if ($missing) {
    printf("[WARN] table-name spot-check not satisfied: %s\n", implode(', ', $missing));
    printf("[INFO] Diagnostic only; reconcile names with canonical Stage 4 DDL. No schema change performed.\n");
} else {
    pass('Identity/RBAC table-name spot-check');
}
pass('Runner completed; no schema mutations performed');
