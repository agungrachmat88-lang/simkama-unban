<?php
declare(strict_types=1);

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST') ?: '127.0.0.1',
    getenv('DB_PORT') ?: '3306',
    getenv('DB_NAME') ?: 'simkama_rb03_12_test'
);
$pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
]);

$sqlPath = __DIR__ . '/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql';
$sql = file_get_contents($sqlPath);
if ($sql === false) {
    throw new RuntimeException('Cannot read candidate SQL source');
}
$pdo->exec($sql);
$pdo->query('SELECT 1')->fetchColumn();

$schema = $pdo->query('SELECT DATABASE()')->fetchColumn();
$version = $pdo->query('SELECT VERSION()')->fetchColumn();
$count = static function (PDO $pdo, string $query): int {
    return (int) $pdo->query($query)->fetchColumn();
};
$tables = $count($pdo, "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'");
$columns = $count($pdo, "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE()");
$primaryKeys = $count($pdo, "SELECT COUNT(DISTINCT table_name) FROM information_schema.table_constraints WHERE table_schema = DATABASE() AND constraint_type = 'PRIMARY KEY'");
$foreignKeys = $count($pdo, "SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema = DATABASE() AND constraint_type = 'FOREIGN KEY'");
$indexes = $count($pdo, "SELECT COUNT(DISTINCT CONCAT(table_name, ':', index_name)) FROM information_schema.statistics WHERE table_schema = DATABASE() AND index_name <> 'PRIMARY'");
$indexRows = $pdo->query("SELECT DISTINCT table_name, index_name FROM information_schema.statistics WHERE table_schema = DATABASE() AND index_name <> 'PRIMARY' ORDER BY table_name, index_name")->fetchAll();
preg_match_all('/(?:CREATE\\s+(?:UNIQUE\\s+)?INDEX|(?:UNIQUE\\s+)?(?:KEY|INDEX))\\s+`([^`]+)`/i', $sql, $declaredMatches);
$declaredIndexNames = array_values(array_unique($declaredMatches[1]));
$extraEngineIndexes = array_values(array_filter($indexRows, static function (array $row) use ($declaredIndexNames): bool {\n    $name = $row['INDEX_NAME'] ?? $row['index_name'] ?? '';\n    return !in_array($name, $declaredIndexNames, true);\n}));

$expected = ['tables' => 56, 'columns' => 415, 'primary_keys' => 56, 'foreign_keys' => 53, 'indexes' => 141];
$actual = ['tables' => $tables, 'columns' => $columns, 'primary_keys' => $primaryKeys, 'foreign_keys' => $foreignKeys, 'indexes' => $indexes];
if ($actual !== $expected) {
    throw new RuntimeException('Metadata inventory mismatch: ' . json_encode(['expected' => $expected, 'actual' => $actual]));
}

$pdo->exec("INSERT INTO iam_pengguna (username, password_hash, status_akun) VALUES ('rb03_12_test_user', 'not-a-real-password-hash', 'ACTIVE')");
$userId = (int) $pdo->lastInsertId();
$token = str_repeat('a', 64);
$insertSession = $pdo->prepare('INSERT INTO iam_auth_session (user_id, session_token_hash, created_at, last_seen_at) VALUES (?, ?, NOW(), NOW())');
$insertSession->execute([$userId, $token]);
$validFkPass = true;

$invalidFkRejected = false;
try {
    $insertSession->execute([4294967295, str_repeat('b', 64)]);
} catch (PDOException $e) {
    $invalidFkRejected = true;
}
if (!$invalidFkRejected) {
    throw new RuntimeException('Invalid iam_auth_session.user_id was not rejected by FK');
}

$duplicateUniqueRejected = false;
try {
    $insertSession->execute([$userId, $token]);
} catch (PDOException $e) {
    $duplicateUniqueRejected = true;
}
if (!$duplicateUniqueRejected) {
    throw new RuntimeException('Duplicate session token was not rejected by UNIQUE constraint');
}

$result = [
    'work_id' => 'P65-RB.03-12',
    'status' => 'PASS — disposable MySQL 8.0 runtime import and smoke tests',
    'dbms_version' => $version,
    'database' => $schema,
    'metadata_inventory' => $actual,
    'expected_inventory' => $expected,
    'declared_secondary_indexes' => count($declaredIndexNames),
    'additional_engine_indexes' => count($extraEngineIndexes),
    'additional_engine_index_details' => $extraEngineIndexes,
    'checks' => [
        'ddl_import' => true,
        'fk_valid_insert' => $validFkPass,
        'fk_invalid_insert_rejected' => $invalidFkRejected,
        'unique_session_token_duplicate_rejected' => $duplicateUniqueRejected,
    ],
    'limitations' => [
        'Disposable CI MySQL only; not production or InfinityFree.',
        'No app integration, all-domain CRUD, authentication flow, RBAC authorization, or workflow E2E tests.',
        'This validates consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql, not the unrecovered Database Master v1.1.',
    ],
];
$out = __DIR__ . '/../../../dist/RB03-12-mysql-runtime-verification.json';
@mkdir(dirname($out), 0777, true);
file_put_contents($out, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL);
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
