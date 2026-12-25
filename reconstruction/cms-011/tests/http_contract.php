<?php
declare(strict_types=1);
require_once __DIR__.'/../src/CmsSeoHttpController.php';

use Simkama\Cms011\CmsSeoHttpController;

$cases = [
    'https origin accepted' => CmsSeoHttpController::validOrigin('https://simkama.unban.ac.id'),
    'https origin with port accepted' => CmsSeoHttpController::validOrigin('https://simkama.unban.ac.id:8443'),
    'http origin rejected' => !CmsSeoHttpController::validOrigin('http://simkama.unban.ac.id'),
    'path rejected' => !CmsSeoHttpController::validOrigin('https://simkama.unban.ac.id/path'),
    'query rejected' => !CmsSeoHttpController::validOrigin('https://simkama.unban.ac.id?x=1'),
    'userinfo rejected' => !CmsSeoHttpController::validOrigin('https://user@simkama.unban.ac.id'),
    'valid fully-qualified host accepted' => CmsSeoHttpController::validOrigin('https://canonical.example.edu'),
    'empty hostname label rejected' => !CmsSeoHttpController::validOrigin('https://canonical..example.edu'),
    'single-label host rejected' => !CmsSeoHttpController::validOrigin('https://localhost'),
    'invalid hostname label rejected' => !CmsSeoHttpController::validOrigin('https://-bad.example.edu'),
    'port overflow rejected' => !CmsSeoHttpController::validOrigin('https://canonical.example.edu:65536'),
    'header newline injection rejected' => !CmsSeoHttpController::validOrigin("https://simkama.unban.ac.id\r\nX-Injected: yes"),
    'empty origin rejected' => !CmsSeoHttpController::validOrigin(''),
];
$failed=array_keys(array_filter($cases,static fn(bool $ok):bool=>!$ok));
if($failed){fwrite(STDERR,'FAIL: '.implode(', ',$failed)."\n");exit(1);}
echo 'CMS-011 canonical-origin contract: '.count($cases).'/'.count($cases)." PASS\n";
