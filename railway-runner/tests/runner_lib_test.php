<?php
declare(strict_types=1);
require_once __DIR__ . '/../runner_lib.php';

$passed = 0;
$failed = 0;
function check(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}\\n";
    }
}
function baseConfig(): array
{
    return ['DB_HOST'=>'mysql.internal','DB_PORT'=>'3306','DB_NAME'=>'simkama_test','DB_USER'=>'tester','DB_PASSWORD'=>'test-secret','EXPECTED_MYSQL_MAJOR'=>'8'];
}

$config = validateRunnerConfig(baseConfig());
check($config['expectedMajor'] === 8, 'expected major parsed');
check($config['port'] === 3306, 'port normalized to integer');
check(mysqlVersionMatchesExpectedMajor('8.4.2', 8), 'matching MySQL major accepted');
check(!mysqlVersionMatchesExpectedMajor('5.7.44', 8), 'mismatching MySQL major rejected');
check(!mysqlVersionMatchesExpectedMajor('MariaDB 10.11.6', 10), 'non-numeric-prefixed version rejected');

$bad = baseConfig(); $bad['EXPECTED_MYSQL_MAJOR'] = '0';
try { validateRunnerConfig($bad); check(false, 'zero expected major rejected'); } catch (InvalidArgumentException) { check(true, 'zero expected major rejected'); }
$bad = baseConfig(); $bad['DB_NAME'] = 'test;host=evil';
try { validateRunnerConfig($bad); check(false, 'DSN delimiter in DB name rejected'); } catch (InvalidArgumentException) { check(true, 'DSN delimiter in DB name rejected'); }
$bad = baseConfig(); $bad['DB_PORT'] = '65536';
try { validateRunnerConfig($bad); check(false, 'out-of-range port rejected'); } catch (InvalidArgumentException) { check(true, 'out-of-range port rejected'); }

printf("RESULT passed=%d failed=%d\\n", $passed, $failed);
exit($failed === 0 ? 0 : 1);
