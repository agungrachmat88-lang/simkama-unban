<?php
declare(strict_types=1);
$root = dirname(__DIR__, 3);
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'simkama_e2e'),
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: 'rootpass',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
);
$migrations = [
    $root . '/reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql',
    $root . '/reconstruction/rb03-18/migrations/RB03-18-BP001-REQUEST-DELTA.sql',
    $root . '/reconstruction/rb03-21/migrations/RB03-21-USER-STUDENT-BINDING-DELTA.sql',
];
foreach ($migrations as $file) {
    $sql = file_get_contents($file);
    if (!is_string($sql) || $sql === '') throw new RuntimeException('Missing SQL input: ' . $file);
    $pdo->exec($sql);
}
$password = 'Synthetic-RB031!';
$accountNames = ['student','binding_creator','binding_verifier','workflow_verifier','reviewer'];
$users = [];
foreach ($accountNames as $name) {
    $username = 'rb031.' . $name;
    $stmt = $pdo->prepare("INSERT INTO iam_pengguna(username,email,password_hash,status_akun,mahasiswa_id) VALUES(?,NULL,?,'ACTIVE',NULL)");
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    $users[$name] = (int)$pdo->lastInsertId();
}
$pdo->prepare("INSERT INTO mahasiswa_identitas(identifier_resmi,sumber_identitas,verified_at) VALUES('SYNTH-RB031-001','CI_FIXTURE',NOW())")->execute();
$studentId = (int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa_profil(mahasiswa_id,nama_tampil,email) VALUES(?,?,?)")->execute([$studentId,'Nama Asli Sintetis','original.rb031@example.test']);
$permissionCodes = [
    'IAM.STUDENT_BINDING.CREATE',
    'IAM.STUDENT_BINDING.VERIFY',
    'BP001.REQUEST.CREATE_SELF',
    'BP001.REQUEST.CREATE',
    'BP001.REQUEST.SUBMIT',
    'BP001.REQUEST.VERIFY',
    'BP001.REQUEST.REVIEW',
];
$permissionIds = [];
foreach ($permissionCodes as $code) {
    $stmt = $pdo->prepare('SELECT id FROM iam_permission WHERE kode_permission=? LIMIT 1');
    $stmt->execute([$code]);
    $id = $stmt->fetchColumn();
    if ($id === false) {
        $insert = $pdo->prepare("INSERT INTO iam_permission(kode_permission,nama_permission,domain) VALUES(?,?,'RB03-31-CI')");
        $insert->execute([$code,$code]);
        $id = $pdo->lastInsertId();
    }
    $permissionIds[$code] = (int)$id;
}
$roleMap = [
    'student' => ['BP001.REQUEST.CREATE_SELF','BP001.REQUEST.CREATE','BP001.REQUEST.SUBMIT'],
    'binding_creator' => ['IAM.STUDENT_BINDING.CREATE'],
    'binding_verifier' => ['IAM.STUDENT_BINDING.VERIFY'],
    'workflow_verifier' => ['BP001.REQUEST.VERIFY'],
    'reviewer' => ['BP001.REQUEST.REVIEW'],
];
foreach ($roleMap as $account => $codes) {
    $roleCode = 'CI_RB031_' . strtoupper($account);
    $stmt = $pdo->prepare('INSERT INTO iam_peran(kode_peran,nama_peran,status_aktif) VALUES(?,?,1)');
    $stmt->execute([$roleCode,$roleCode]);
    $roleId = (int)$pdo->lastInsertId();
    foreach ($codes as $code) {
        $pdo->prepare('INSERT INTO iam_role_permission(role_id,permission_id) VALUES(?,?)')->execute([$roleId,$permissionIds[$code]]);
    }
    $assigner = $account === 'reviewer' ? $users['binding_creator'] : $users['reviewer'];
    $pdo->prepare("INSERT INTO iam_penugasan_peran(user_id,role_id,periode_mulai,status_penugasan,assigned_by_user_id) VALUES(?,?,DATE_SUB(NOW(),INTERVAL 1 DAY),'ACTIVE',?)")
        ->execute([$users[$account],$roleId,$assigner]);
    $assignmentId = (int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO iam_cakupan_data(user_role_assignment_id,scope_type,scope_ref_type,scope_ref_id,valid_from) VALUES(?,'STUDENT','MAHASISWA',?,DATE_SUB(NOW(),INTERVAL 1 DAY))")
        ->execute([$assignmentId,$studentId]);
}
$fixtures = [
    'student_user_id' => $users['student'],
    'binding_creator_user_id' => $users['binding_creator'],
    'binding_verifier_user_id' => $users['binding_verifier'],
    'workflow_verifier_user_id' => $users['workflow_verifier'],
    'reviewer_user_id' => $users['reviewer'],
    'student_id' => $studentId,
    'engine' => getenv('DB_ENGINE') ?: 'unknown',
];
@mkdir($root . '/dist/rb03-31', 0775, true);
file_put_contents($root . '/dist/rb03-31/fixtures.json', json_encode($fixtures, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
$metrics = [
    'tables' => (int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn(),
    'columns' => (int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn(),
    'foreign_keys' => (int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn(),
];
echo json_encode(['work_id'=>'P65-RB.03-31','engine'=>$fixtures['engine'],'metrics'=>$metrics,'synthetic_users'=>count($users),'student_identity_created'=>true,'production_approved'=>false], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
