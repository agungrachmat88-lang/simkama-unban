<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/rb03-28/bootstrap.php';
use Simkama\\F02\\AchievementDirectoryService;
$pdo=new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST'),getenv('DB_PORT')?:'3306',getenv('DB_NAME')),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
// IAM users 1..3 are seeded by the preceding ORMAWA integration contract.
$pdo->exec("INSERT INTO mahasiswa_prestasi(id,mahasiswa_id,nama_prestasi,level_prestasi,penyelenggara,tanggal_prestasi,status_verifikasi,bukti_dokumen_id) VALUES
 (1,9001,'Juara Inovasi','Nasional','Penyelenggara A','2026-01-10','VERIFIED',777),
 (2,9002,'Pending Consent','Regional','Penyelenggara B','2026-02-10','VERIFIED',778),
 (3,9003,'Unverified Source','Nasional','Penyelenggara C','2026-03-10','PENDING',779),
 (4,9004,'Expired Award','Nasional','Penyelenggara D','2026-04-10','VERIFIED',780),
 (5,9005,'Withdrawn Award','Nasional','Penyelenggara E','2026-05-10','VERIFIED',781)");
$pdo->exec("INSERT INTO mahasiswa_prestasi_publication(prestasi_id,public_slug,public_summary,evidence_review_status,evidence_verified_by_user_id,evidence_verified_at,disclosure_status,consent_ref,consent_version,consent_approved_by_user_id,consent_approved_at,publication_status,published_by_user_id,published_at,valid_until,withdrawn_at) VALUES
 (1,'juara-inovasi','Ringkasan publik', 'VERIFIED',1,UTC_TIMESTAMP(),'APPROVED','CONSENT-1','v1',2,UTC_TIMESTAMP(),'PUBLISHED',3,UTC_TIMESTAMP(),NULL,NULL),
 (2,'pending-consent',NULL,'VERIFIED',1,UTC_TIMESTAMP(),'PENDING',NULL,NULL,NULL,NULL,'PUBLISHED',3,UTC_TIMESTAMP(),NULL,NULL),
 (3,'unverified-source',NULL,'VERIFIED',1,UTC_TIMESTAMP(),'APPROVED','CONSENT-3','v1',2,UTC_TIMESTAMP(),'PUBLISHED',3,UTC_TIMESTAMP(),NULL,NULL),
 (4,'expired-award',NULL,'VERIFIED',1,UTC_TIMESTAMP(),'APPROVED','CONSENT-4','v1',2,UTC_TIMESTAMP(),'PUBLISHED',3,UTC_TIMESTAMP(),DATE_SUB(UTC_TIMESTAMP(),INTERVAL 1 DAY),NULL),
 (5,'withdrawn-award',NULL,'VERIFIED',1,UTC_TIMESTAMP(),'APPROVED','CONSENT-5','v1',2,UTC_TIMESTAMP(),'PUBLISHED',3,UTC_TIMESTAMP(),NULL,UTC_TIMESTAMP())");
$s=new AchievementDirectoryService($pdo);$r=$s->publicList();
if($r['total']!==1||count($r['items'])!==1||$r['items'][0]['public_slug']!=='juara-inovasi')throw new RuntimeException('Published-only gate failed.');
$detail=$s->publicDetail('juara-inovasi');if(!$detail||isset($detail['mahasiswa_id'])||isset($detail['bukti_dokumen_id']))throw new RuntimeException('Public projection leaked identity/evidence.');
foreach(['pending-consent','unverified-source','expired-award','withdrawn-award'] as $slug)if($s->publicDetail($slug)!==null)throw new RuntimeException('Ineligible record visible: '.$slug);
try{$s->publicDetail('bad/slug');throw new RuntimeException('Invalid slug accepted.');}catch(InvalidArgumentException $e){}
try{$s->publicList(['page'=>10001]);throw new RuntimeException('Unbounded page accepted.');}catch(InvalidArgumentException $e){}
echo "F02-P04 MySQL positive/negative eligibility tests PASS\\n";
