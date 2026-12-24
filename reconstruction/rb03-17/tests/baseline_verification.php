<?php
declare(strict_types=1);

$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'simkama_rb03_17_test');
$pdo=new PDO($dsn,getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false
]);
$assertions=[];
$assert=static function(bool $ok,string $name)use(&$assertions):void{$assertions[]=['name'=>$name,'result'=>$ok?'PASS':'FAIL'];if(!$ok)throw new RuntimeException('RB03-17 assertion failed: '.$name);};
$sql=file_get_contents(__DIR__.'/../source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql');
if($sql===false)throw new RuntimeException('Consolidated candidate SQL missing.');
$pdo->exec($sql);
$schema=$pdo->query('SELECT DATABASE()')->fetchColumn();
$engine=$pdo->query('SELECT VERSION()')->fetchColumn();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE'")->fetchColumn();
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()")->fetchColumn();
$fks=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema=DATABASE() AND constraint_type='FOREIGN KEY'")->fetchColumn();
$indexes=(int)$pdo->query("SELECT COUNT(*) FROM (SELECT DISTINCT table_name,index_name FROM information_schema.statistics WHERE table_schema=DATABASE() AND index_name<>'PRIMARY') x")->fetchColumn();
$assert($tables===65,'65 base tables created from the consolidated candidate');
$assert($columns===492,'492 columns created from the consolidated candidate');
$assert($fks===73,'73 foreign keys created from the consolidated candidate');
$assert($indexes===169,'169 secondary indexes created from the consolidated candidate');
$required=[
 'iam_pengguna','iam_peran','iam_permission','iam_role_permission','iam_penugasan_peran',
 'iam_cakupan_data','iam_auth_session','iam_login_throttle','security_audit_log',
 'cms_navigation','cms_navigation_item','cms_site_setting','workflow_riwayat_status',
 'workflow_riwayat_keputusan','mahasiswa_profil','mahasiswa_riwayat_akademik'
];
$present=$pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');
foreach($required as $table){$present->execute([$table]);$assert((int)$present->fetchColumn()===1,'Required table exists: '.$table);}
$unique=$pdo->query("SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='iam_pengguna' AND index_name='UQ_IAM_PENGGUNA_USERNAME' AND non_unique=0")->fetchColumn();
$assert((int)$unique>0,'Canonical username unique index exists');
$fk=$pdo->query("SELECT COUNT(*) FROM information_schema.referential_constraints WHERE constraint_schema=DATABASE() AND constraint_name='FK_WORKFLOW_KEPUTUSAN_DECISION_BY_USER_ID'")->fetchColumn();
$assert((int)$fk===1,'RB03-14 workflow decision actor FK exists');
$csrf=$pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='iam_auth_session' AND column_name='csrf_token_hash'")->fetchColumn();
$assert((int)$csrf===1,'RB03-16 CSRF hash column exists');
$throttle=$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='iam_login_throttle'")->fetchColumn();
$assert((int)$throttle===1,'RB03-16 identity/IP throttle table exists');
$failed=array_filter($assertions,static fn($a)=>$a['result']!=='PASS');
$out=[
 'work_id'=>'P65-RB.03-17','release'=>'SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0',
 'provenance'=>'NEWLY_RECONSTRUCTED','production_approved'=>false,
 'database'=>$schema,'engine_version'=>$engine,
 'metrics'=>['tables'=>$tables,'columns'=>$columns,'foreign_keys'=>$fks,'secondary_indexes'=>$indexes],
 'assertions'=>$assertions,'passed'=>count($assertions)-count($failed),'failed'=>count($failed)
];
@mkdir(__DIR__.'/../../../../dist',0775,true);
file_put_contents(__DIR__.'/../../../../dist/RB03-17-'.(getenv('DB_ENGINE')?:'unknown').'-verification.json',json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
