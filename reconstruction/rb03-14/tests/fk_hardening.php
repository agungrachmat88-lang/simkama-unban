<?php
declare(strict_types=1);
$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'simkama_rb03_14_test');
$pdo=new PDO($dsn,getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::MYSQL_ATTR_MULTI_STATEMENTS=>true
]);
$base=file_get_contents(__DIR__.'/../../rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql');
$delta=file_get_contents(__DIR__.'/../migrations/RB03-14-FK-HARDENING-DELTA.sql');
if($base===false||$delta===false)throw new RuntimeException('Required SQL input missing');
$pdo->exec($base);
$pdo->exec($delta);
$pdo->query('SELECT 1')->fetchColumn();
$count=static fn(PDO $pdo,string $q):int=>(int)$pdo->query($q)->fetchColumn();
$version=(string)$pdo->query('SELECT VERSION()')->fetchColumn();
$fkCount=$count($pdo,"SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'");
$expectedNames=[
'FK_MAHASISWA_RIWAYAT_AKADEMIK_PERIODE_ID',
'FK_IAM_PENUGASAN_PERAN_ASSIGNED_BY_USER_ID',
'FK_MAHASISWA_PROFIL_UPDATED_BY_USER_ID',
'FK_WORKFLOW_TUGAS_ASSIGNED_USER_ID',
'FK_WORKFLOW_TUGAS_ASSIGNED_ROLE_ID',
'FK_WORKFLOW_TUGAS_CREATED_BY_USER_ID',
'FK_WORKFLOW_KEPUTUSAN_DECISION_BY_USER_ID',
'FK_WORKFLOW_RIWAYAT_STATUS_CHANGED_BY_USER_ID'
];
$stmt=$pdo->prepare("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY' AND constraint_name=?");
$missing=[];
foreach($expectedNames as $name){$stmt->execute([$name]);if((int)$stmt->fetchColumn()!==1)$missing[]=$name;}
if($fkCount!==61||$missing)throw new RuntimeException('FK migration metadata mismatch: total='.$fkCount.' missing='.json_encode($missing));
$pdo->exec("INSERT INTO iam_pengguna (username,password_hash,status_akun) VALUES ('rb03_14_test_user','not-a-real-password-hash','ACTIVE')");
$userId=(int)$pdo->lastInsertId();
$pdo->exec("INSERT INTO iam_peran (kode_peran,nama_peran,status_aktif) VALUES ('RB03_14_TEST_ROLE','RB03-14 test role',1)");
$roleId=(int)$pdo->lastInsertId();
$insert=$pdo->prepare("INSERT INTO workflow_tugas (object_type,object_id,assigned_user_id,assigned_role_id,status_tugas,created_by_user_id) VALUES ('RB03_14_TEST',1,?,?, 'OPEN',?)");
$insert->execute([$userId,$roleId,$userId]);
$validPass=true;
$expectReject=static function(callable $fn,string $label):void{try{$fn();}catch(PDOException $e){return;}throw new RuntimeException($label.' was not rejected by FK');};
$expectReject(fn()=>$insert->execute([999999999999,$roleId,$userId]),'invalid assigned_user_id');
$expectReject(fn()=>$insert->execute([$userId,999999999999,$userId]),'invalid assigned_role_id');
$expectReject(fn()=>$insert->execute([$userId,$roleId,999999999999]),'invalid created_by_user_id');
$result=[
 'work_id'=>'P65-RB.03-14',
 'status'=>'PASS — FK hardening delta applied in disposable test database',
 'dbms_version'=>$version,
 'database'=>getenv('DB_NAME'),
 'foreign_key_count_before'=>53,
 'foreign_key_count_after'=>$fkCount,
 'added_constraints'=>$expectedNames,
 'checks'=>['base_ddl_import'=>true,'migration_import'=>true,'all_8_constraints_present'=>true,'valid_workflow_actor_insert'=>$validPass,'invalid_assigned_user_rejected'=>true,'invalid_assigned_role_rejected'=>true,'invalid_creator_rejected'=>true],
 'limitations'=>['Disposable CI only; not production or InfinityFree.','Does not resolve username/email uniqueness, polymorphic references, CMS persistence, institutional authority or original checksum provenance.','Candidate schema remains NOT FROZEN / NOT EXECUTED for production.']
];
$out=__DIR__.'/../../../dist/RB03-14-'.(getenv('DB_ENGINE')?:'engine').'-verification.json';
@mkdir(dirname($out),0777,true);
file_put_contents($out,json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),PHP_EOL;
