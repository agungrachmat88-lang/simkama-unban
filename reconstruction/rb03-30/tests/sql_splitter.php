<?php
declare(strict_types=1);
require_once __DIR__ . '/../testing_schema_bootstrap.php';
$input = "-- comment;\nCREATE TABLE `a` (v VARCHAR(20) DEFAULT 'a;b');\nSET @x=1; /* ; ignored */\nINSERT INTO t VALUES(\"x;y\");";
$parts = simkamaSplitSqlStatements($input);
if (count($parts) !== 3) { fwrite(STDERR, "FAIL: expected 3 statements, got " . count($parts) . "\n"); exit(1); }
if (!str_contains($parts[0], "'a;b'") || !str_contains($parts[2], '"x;y"')) { fwrite(STDERR, "FAIL: quoted semicolon was split\n"); exit(1); }
echo "PASS | SQL splitter preserves quoted semicolons and ignores comments\n";
