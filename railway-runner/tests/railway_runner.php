<?php
declare(strict_types=1);

require_once __DIR__ . '/../runner_lib.php';

function fail(string $message, int $code = 1): never
{
    fwrite(STDERR, "[FAIL] {$message}\\n");
    exit($code);
}
function pass(string $message): void
{
    fwrite(STDOUT, "[PASS] {$message}\\n");
}

if (!extension_loaded('pdo_mysql')) {
    fail('pdo_mysql extension is missing');
}
pass('pdo_mysql extension loaded');

try {
    $config = validateRunnerConfig([
        'DB_HOST' => getenv('DB_HOST') ?: '',
        'DB_PORT' => getenv('DB_PORT') ?: '3306',
        'DB_NAME' => getenv('DB_NAME') ?: '',
        'DB_USER' => getenv('DB_USER') ?: '',
        'DB_PASSWORD' => getenv('DB_PASSWORD') === false ? null : getenv('DB_PASSWORD'),
        'EXPECTED_MYSQL_MAJOR' => getenv('EXPECTED_MYSQL_MAJOR') ?: '8',
    ]);
} catch (InvalidArgumentException $e) {
    fail($e->getMessage());
}

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['port'],
    $config['name']
);

try {
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 8,
    ]);
} catch (Throwable $e) {
    // Do not print exception messages: they may expose hostnames or connection details.
    fail('Private MySQL connection failed (' . get_class($e) . ')');
}
pass('Private MySQL connection established');

$server = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
if (!mysqlVersionMatchesExpectedMajor($server, $config['expectedMajor'])) {
    fail(sprintf(
        'Unexpected MySQL major version; expected %d.x, received %s',
        $config['expectedMajor'],
        $server
    ));
}
pass('MySQL server major version matches EXPECTED_MYSQL_MAJOR: ' . $server);

$db = (string)$pdo->query('SELECT DATABASE()')->fetchColumn();
if ($db !== $config['name']) {
    fail('Connected database does not match DB_NAME');
}
pass('Database selected: ' . $db);

$tables = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'")->fetchColumn();
$fks = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.referential_constraints WHERE constraint_schema = DATABASE()")->fetchColumn();
$pks = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE constraint_schema = DATABASE() AND constraint_type = 'PRIMARY KEY'")->fetchColumn();
printf("[INFO] base_tables=%d foreign_key_constraints=%d primary_key_constraints=%d\\n", $tables, $fks, $pks);
if ($tables < 1) {
    fail('No base tables found in target database');
}
pass('Schema inventory query completed');

// Diagnostic only: canonical table names must be approved against the recovered schema baseline.
$diagnosticNames = ['users', 'roles', 'permissions', 'user_roles', 'role_permissions', 'iam_sessions'];
$existing = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
$missing = array_values(array_diff($diagnosticNames, $existing));
if ($missing) {
    printf("[WARN] Diagnostic table-name candidates not found: %s\\n", implode(', ', $missing));
    fwrite(STDOUT, "[INFO] Diagnostic only; this is not a schema acceptance failure. Reconcile names with the approved DDL before RBAC tests.\\n");
} else {
    pass('Diagnostic identity/RBAC table-name candidates found');
}
pass('Runner completed; no schema mutations performed');
