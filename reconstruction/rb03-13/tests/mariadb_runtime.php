<?php
declare(strict_types=1);

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'simkama_rb03_13_test');
$pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
]);
$sqlPath = __DIR__ . '/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql';
$sql = file_get_contents($sqlPath);
if ($sql === false) throw new RuntimeException('Cannot read candidate SQL source');
$pdo->exec($sql);
$pdo->query('SELECT 1')->fetchColumn();
$count = static fn(PDO $pdo, string $query): int => (int) $pdo->query($query)->fetchColumn();
$version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
$inventory = [
 'tables'=>$count($pdo,"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'"),
 'columns'=>$count($pdo,"SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()"),
 'primary_keys'=>$count($pdo,"SELECT COUNT(DISTINCT table_name) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='PRIMARY KEY'"),
 'foreign_keys'=>$count($pdo,"SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'"),
 'indexes'=>$count($pdo,"SELECT COUNT(DISTINCT CONCAT(table_name, ':', index_name)) FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name <> 'PRIMARY'")
];
$expected=['tables'=>56,'columns'=>415,'primary_keys'=>56,'foreign_keys'=>53];
foreach($expected as $k=>$v) if($inventory[$k]!==$v) throw new RuntimeException("MariaDB metadata mismatch for $k: expected $v, got ".$inventory[$k]);
if($inventory['indexes']<90) throw new RuntimeException('MariaDB exposes fewer secondary indexes than the 90 declared by the candidate SQL');
$pdo->exec("INSERT INTO iam_pengguna (username, password_hash, status_akun) VALUES ('rb03_13_test_user', 'not-a-real-password-hash', 'ACTIVE')");
$userId=(int)$pdo->lastInsertId();
$token=str_repeat('c',64);
$insert=$pdo->prepare('INSERT INTO iam_auth_session (user_id, session_token_hash, created_at, last_seen_at) VALUES (?, ?, NOW(), NOW())');
$insert->execute([$userId,$token]);
$invalidFkRejected=false;
try{$insert->execute([4294967295,str_repeat('d',64)]);}catch(PDOException $e){$invalidFkRejected=true;}
if(!$invalidFkRejected)throw new RuntimeException('MariaDB did not reject invalid iam_auth_session.user_id');
$duplicateRejected=false;
try{$insert->execute([$userId,$token]);}catch(PDOException $e){$duplicateRejected=true;}
if(!$duplicateRejected)throw new RuntimeException('MariaDB did not reject duplicate session_token_hash');
$result=[
 'work_id'=>'P65-RB.03-13',
 'status'=>'PASS — disposable MariaDB runtime import and smoke tests',
 'dbms_version'=>$version,
 'database'=>getenv('DB_NAME'),
 'metadata_inventory'=>$inventory,
 'expected_core_inventory'=>$expected,
 'checks'=>['ddl_import'=>true,'valid_fk_insert'=>true,'invalid_fk_rejected'=>$invalidFkRejected,'duplicate_unique_rejected'=>$duplicateRejected],
 'limitations'=>['Disposable CI MariaDB only; not production or InfinityFree.','No app integration, all-domain CRUD, authentication flow, RBAC authorization, or workflow E2E tests.','Validates consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql, not unrecovered Database Master v1.1.']
];
$out=__DIR__.'/../../../dist/RB03-13-mariadb-runtime-verification.json';
@mkdir(dirname($out),0777,true);
file_put_contents($out,json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),PHP_EOL;
