<?php
declare(strict_types=1);

require_once __DIR__.'/../src/GalleryMediaSafety.php';

use Simkama\F02\ClamAvInstreamScanner;
use Simkama\F02\GalleryScanResult;

$scanner=new ClamAvInstreamScanner(getenv('CLAMD_SOCKET')?:'tcp://127.0.0.1:3310',5,1024*1024);
$clean=tempnam(sys_get_temp_dir(),'simkama-clam-clean-');
$infected=tempnam(sys_get_temp_dir(),'simkama-clam-eicar-');
if(!is_string($clean)||!is_string($infected))throw new RuntimeException('Cannot create scanner fixtures.');
try{
 file_put_contents($clean,"SIMKAMA gallery scanner integration clean fixture\n");
 file_put_contents($infected,'X5O!P%@AP[4\\PZX54(P^)7CC)7}$EICAR-STANDARD-ANTIVIRUS-TEST-FILE!$H+H*');
 $cleanResult=null;
 for($i=0;$i<90;$i++){
  $cleanResult=$scanner->scan($clean);
  if($cleanResult->status!==GalleryScanResult::ERROR)break;
  usleep(1000000);
 }
 if(!$cleanResult||$cleanResult->status!==GalleryScanResult::CLEAN)throw new RuntimeException('ClamAV did not confirm the clean fixture.');
 $infectedResult=$scanner->scan($infected);
 if($infectedResult->status!==GalleryScanResult::INFECTED)throw new RuntimeException('ClamAV did not detect the EICAR test signature.');
 echo "F02-P05 ClamAV INSTREAM clean and EICAR detection integration PASS\n";
}finally{@unlink($clean);@unlink($infected);}
