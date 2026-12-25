<?php
declare(strict_types=1);

/**
 * One-time testing-only schema bootstrap. Called only through the front controller.
 * Creates a separate empty schema; never modifies the existing DB_NAME schema.
 */
function simkamaSplitSqlStatements(string $sql): array
{
    $statements = [];
    $buffer = '';
    $quote = null;
    $lineComment = false;
    $blockComment = false;
    $length = strlen($sql);

    for ($i = 0; $i < $length; $i++) {
        $ch = $sql[$i];
        $next = $i + 1 < $length ? $sql[$i + 1] : '';

        if ($lineComment) {
            if ($ch === "\n") { $lineComment = false; $buffer .= "\n"; }
            continue;
        }
        if ($blockComment) {
            if ($ch === '*' && $next === '/') { $blockComment = false; $i++; }
            continue;
        }
        if ($quote !== null) {
            $buffer .= $ch;
            if ($ch === '\\' && $quote !== '`' && $i + 1 < $length) {
                $buffer .= $sql[++$i];
                continue;
            }
            if ($ch === $quote) {
                if ($next === $quote) { $buffer .= $sql[++$i]; continue; }
                $quote = null;
            }
            continue;
        }
        if ($ch === '-' && $next === '-' && ($i + 2 >= $length || ctype_space($sql[$i + 2]))) {
            $lineComment = true; $i++; continue;
        }
        if ($ch === '#') { $lineComment = true; continue; }
        if ($ch === '/' && $next === '*') { $blockComment = true; $i++; continue; }
        if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; $buffer .= $ch; continue; }
        if ($ch === ';') {
            $statement = trim($buffer);
            if ($statement !== '') $statements[] = $statement;
            $buffer = '';
            continue;
        }
        $buffer .= $ch;
    }
    if ($quote !== null || $blockComment) throw new RuntimeException('Unterminated SQL quote or comment.');
    $tail = trim($buffer);
    if ($tail !== '') $statements[] = $tail;
    return $statements;
}

function simkamaTestingSchemaBootstrap(): never
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');

    $token = getenv('SIMKAMA_TEST_SCHEMA_BOOTSTRAP_TOKEN') ?: '';
    $provided = $_SERVER['HTTP_X_SIMKAMA_BOOTSTRAP_TOKEN'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || strlen($token) < 48 || !is_string($provided) || !hash_equals($token, $provided)) {
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        return;
    }

    $host = getenv('DB_HOST') ?: '';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: '';
    $password = getenv('DB_PASSWORD') ?: '';
    $schema = 'simkama_canonical_test_20261225';
    if ($host === '' || $user === '' || !ctype_digit((string)$port) || (int)$port < 1 || (int)$port > 65535) {
        http_response_code(503);
        echo json_encode(['error' => 'database_configuration_invalid']);
        return;
    }

    try {
        $server = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10,
        ]);
        $exists = $server->prepare('SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name=:schema');
        $exists->execute(['schema' => $schema]);
        if ((int)$exists->fetchColumn() !== 0) {
            http_response_code(409);
            echo json_encode(['error' => 'target_schema_already_exists', 'schema' => $schema]);
            return;
        }

        $server->exec("CREATE DATABASE `{$schema}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO("mysql:host={$host};port={$port};dbname={$schema};charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10,
        ]);

        $migrationPath = __DIR__ . '/migrations/20261225_simkama_canonical_test.sql';
        $sql = file_get_contents($migrationPath);
        if (!is_string($sql) || $sql === '') throw new RuntimeException('Migration bundle missing or empty.');
        $statements = simkamaSplitSqlStatements($sql);
        foreach ($statements as $index => $statement) {
            try {
                $pdo->exec($statement);
            } catch (Throwable $e) {
                error_log('[SIMKAMA_SCHEMA_BOOTSTRAP] statement=' . ($index + 1) . ' total=' . count($statements) . ' sqlstate=' . $e->getCode() . ' error=' . $e->getMessage());
                throw new RuntimeException('Schema migration failed at statement ' . ($index + 1) . '.', 0, $e);
            }
        }

        $required = [
            'iam_pengguna','iam_peran','iam_permission','iam_role_permission','iam_penugasan_peran',
            'iam_cakupan_data','iam_auth_session','iam_login_throttle','iam_auth_session_csrf_grace',
            'cms_page','cms_content_revision','cms_navigation','cms_navigation_item',
            'cms_event_detail','cms_scholarship_detail','bp001_permintaan_data',
            'bp001_permintaan_versi','iam_pengguna_mahasiswa_binding','iam_pengguna_mahasiswa_binding_history'
        ];
        $check = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=:table');
        $missing = [];
        foreach ($required as $table) {
            $check->execute(['table' => $table]);
            if ((int)$check->fetchColumn() !== 1) $missing[] = $table;
        }
        if ($missing) throw new RuntimeException('Required tables missing after migration: ' . implode(',', $missing));

        $pdo->exec("CREATE TABLE simkama_bootstrap_meta (id TINYINT UNSIGNED NOT NULL PRIMARY KEY, bundle_sha256 CHAR(64) NOT NULL, applied_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $meta = $pdo->prepare('INSERT INTO simkama_bootstrap_meta(id,bundle_sha256,applied_at) VALUES(1,:hash,NOW())');
        $meta->execute(['hash' => hash('sha256', $sql)]);
        $count = (int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
        error_log('[SIMKAMA_SCHEMA_BOOTSTRAP] success schema=' . $schema . ' statements=' . count($statements) . ' tables=' . $count);
        http_response_code(200);
        echo json_encode(['status' => 'created', 'schema' => $schema, 'statements' => count($statements), 'tables' => $count, 'bundle_sha256' => hash('sha256', $sql)]);
    } catch (Throwable $e) {
        error_log('[SIMKAMA_SCHEMA_BOOTSTRAP] failed class=' . get_class($e) . ' code=' . $e->getCode() . ' message=' . $e->getMessage());
        http_response_code(503);
        echo json_encode(['error' => 'schema_bootstrap_failed']);
    }
}
