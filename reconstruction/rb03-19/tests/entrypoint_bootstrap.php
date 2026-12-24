<?php
declare(strict_types=1);

$entrypoint=dirname(__DIR__).'/public/index.php';
$root=dirname(__DIR__,3);
$required=[
    'reconstruction/rb03-16/src/Exceptions.php',
    'reconstruction/rb03-20/src/AuthHttpController.php',
    'reconstruction/rb03-21/src/StudentBindingManager.php',
    'reconstruction/rb03-22/src/BindingHttpController.php',
    'reconstruction/rb03-18/src/Bp001HttpController.php',
    'reconstruction/rb03-19/src/HttpRequest.php',
    'reconstruction/rb03-19/src/HttpResponse.php',
];
$checks=[];
$checks[]=['name'=>'Entry point exists','pass'=>is_file($entrypoint)];
$checks[]=['name'=>'Resolved root is project root','pass'=>is_file($root.'/project-governance/master-project-register.md')];
$checks[]=['name'=>'Root is not nested in rb03-19','pass'=>basename($root)!=='rb03-19'];
foreach($required as $path)$checks[]=['name'=>'Include exists: '.$path,'pass'=>is_file($root.'/'.$path)];
$source=file_get_contents($entrypoint);
$checks[]=['name'=>'Entry point uses three-level root resolution','pass'=>str_contains($source,'$root=dirname(__DIR__,3);')];
$checks[]=['name'=>'Fail-closed service unavailable response preserved','pass'=>str_contains($source,"['error'=>'service_unavailable']")];
$checks[]=['name'=>'Auth, binding and BP001 controller composition preserved','pass'=>str_contains($source,'AuthHttpController::fromPdo')&&str_contains($source,'BindingHttpController::fromPdo')&&str_contains($source,'Bp001HttpController::fromPdo')];
$failed=array_filter($checks,static fn(array $c):bool=>!$c['pass']);
$out=['work_id'=>'P65-RB.03-23','passed'=>count($checks)-count($failed),'failed'=>count($failed),'checks'=>$checks,'production_test'=>false];
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
if($failed)exit(1);
