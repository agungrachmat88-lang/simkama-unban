<?php
declare(strict_types=1);
require dirname(__DIR__).'/bootstrap.php';
$checks=0;$failures=0;
$check=static function(bool $condition,string $label)use(&$checks,&$failures):void{$checks++;echo($condition?'[PASS] ':'[FAIL] ').$label.PHP_EOL;if(!$condition)$failures++;};
$identity=App\Modules\Identity\ModuleBoundary::class;
$content=App\Modules\Content\ModuleBoundary::class;
$media=App\Modules\Media\ModuleBoundary::class;
$student=App\Modules\StudentServices\ModuleBoundary::class;
$check($identity::DEFAULT_POLICY==='DENY','identity boundary defaults to deny');
$check(in_array('separation_of_duties',$identity::RESPONSIBILITIES,true),'identity boundary declares separation of duties');
$check(in_array('PUBLISHED',$content::PUBLICATION_STATES,true) && in_array('REVISION_REQUIRED',$content::PUBLICATION_STATES,true),'content lifecycle boundary includes publication/revision states');
$check(in_array('file_validation',$media::RESPONSIBILITIES,true),'media boundary declares file validation responsibility');
$check(str_contains($student::RULE,'CMS consumes approved public projections only'),'student services owns transactions; CMS consumes projections');
$config=require dirname(__DIR__).'/config/app.example.php';
$check(($config['app']['debug']??true)===false,'example config disables debug by default');
$check(!isset($config['database']) && !isset($config['app']['password']),'example config contains no database credentials');
printf('RESULT checks=%d failures=%d'.PHP_EOL,$checks,$failures);
exit($failures===0?0:1);
