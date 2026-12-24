<?php
declare(strict_types=1);
$root = dirname(__DIR__, 3);
$fixtures = json_decode((string)file_get_contents($root.'/dist/rb03-31/fixtures.json'), true, 16, JSON_THROW_ON_ERROR);
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'simkama_e2e'),
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: 'rootpass',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
);
$action = $argv[1] ?? 'result';
if ($action === 'binding_id') {
    $stmt=$pdo->prepare('SELECT id FROM iam_pengguna_mahasiswa_binding WHERE user_id=? AND mahasiswa_id=?');
    $stmt->execute([$fixtures['student_user_id'],$fixtures['student_id']]);
    $id=$stmt->fetchColumn();
    if (!$id) throw new RuntimeException('Binding record was not created.');
    echo (string)$id . PHP_EOL;
    exit;
}
$requestId = filter_var($argv[2] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($requestId === false) throw new RuntimeException('A valid request ID is required.');
$stmt=$pdo->prepare('SELECT id,mahasiswa_id,requester_user_id,status,row_version,current_revision_no FROM bp001_permintaan_data WHERE id=?');
$stmt->execute([$requestId]);
$request=$stmt->fetch();
if (!$request) throw new RuntimeException('BP001 request not found.');
$stmt=$pdo->prepare('SELECT binding_status,created_by_user_id,verified_by_user_id,source_code FROM iam_pengguna_mahasiswa_binding WHERE user_id=? AND mahasiswa_id=?');
$stmt->execute([$fixtures['student_user_id'],$fixtures['student_id']]);
$binding=$stmt->fetch();
$stmt=$pdo->prepare("SELECT changed_by_user_id FROM workflow_riwayat_status WHERE object_type='BP001_REQUEST' AND object_id=? ORDER BY id");
$stmt->execute([$requestId]);
$actors=array_map('intval',$stmt->fetchAll(PDO::FETCH_COLUMN));
$historyCount=count($actors);
$stmt=$pdo->prepare("SELECT COUNT(*) FROM security_audit_log WHERE object_type='BP001_REQUEST' AND object_id=?");
$stmt->execute([$requestId]);
$auditCount=(int)$stmt->fetchColumn();
$stmt=$pdo->prepare('SELECT nama_tampil,email FROM mahasiswa_profil WHERE mahasiswa_id=?');
$stmt->execute([$fixtures['student_id']]);
$profile=$stmt->fetch();
$uniqueActors=array_values(array_unique($actors));
$expectedActors=[$fixtures['student_user_id'],$fixtures['workflow_verifier_user_id'],$fixtures['reviewer_user_id']];
sort($uniqueActors);sort($expectedActors);
$checks=[
 'request_status_on_hold'=>($request['status']==='ON_HOLD'),
 'requester_is_authenticated_student'=>((int)$request['requester_user_id']===$fixtures['student_user_id']),
 'student_identity_matches_verified_binding'=>((int)$request['mahasiswa_id']===$fixtures['student_id']),
 'four_workflow_transitions_recorded'=>($historyCount===4),
 'five_audit_events_recorded'=>($auditCount===5),
 'actors_are_session_derived'=>($uniqueActors===$expectedActors),
 'binding_verified'=>is_array($binding)&&$binding['binding_status']==='VERIFIED'&&(int)$binding['created_by_user_id']===$fixtures['binding_creator_user_id']&&(int)$binding['verified_by_user_id']===$fixtures['binding_verifier_user_id']&&$binding['source_code']==='OFFICIAL_SIS',
 'official_profile_not_mutated'=>is_array($profile)&&$profile['nama_tampil']==='Nama Asli Sintetis'&&$profile['email']==='original.rb031@example.test',
 'request_version_consistent'=>((int)$request['row_version']===5&&(int)$request['current_revision_no']===1),
];
$failed=array_keys(array_filter($checks,static fn($v)=>$v!==true));
$out=['work_id'=>'P65-RB.03-31','engine'=>$fixtures['engine'],'request'=>$request,'binding'=>$binding,'workflow_actor_ids'=>$uniqueActors,'history_events'=>$historyCount,'audit_events'=>$auditCount,'checks'=>$checks,'passed'=>count($checks)-count($failed),'failed'=>count($failed),'production_approved'=>false];
@mkdir($root.'/dist/rb03-31',0775,true);
file_put_contents($root.'/dist/rb03-31/'.strtolower($fixtures['engine']).'-e2e-result.json',json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
