<?php
declare(strict_types=1);
$repoRoot = dirname(__DIR__, 3);
$bootstrap = $repoRoot . '/dist/rb03-29/htdocs/_simkama_private/reconstruction/rb03-28/bootstrap.php';
if (!is_file($bootstrap)) throw new RuntimeException('Packaged bootstrap is missing.');
require_once $bootstrap;
$privateRoot = realpath(SIMKAMA_ROOT);
if ($privateRoot === false) throw new RuntimeException('Private package root is missing.');
$classes = [
 'Simkama\Http\AuthHttpController','Simkama\Http\BindingHttpController','Simkama\Http\Bp001HttpController',
 'Simkama\Http\HttpRequest','Simkama\BP001\StudentDataRequestService',
 'Simkama\Identity\StudentBindingManager','Simkama\Identity\StudentBindingResolver',
 'Simkama\Identity\StudentSelfServiceRequestFacade','Simkama\Security\AuthenticationService',
 'Simkama\Security\AuthorizationService','Simkama\Security\AuditLogger',
 'Simkama\Cms004\CmsPublicPageController','Simkama\Security\SessionManager','Simkama\Security\LoginThrottle','Simkama\Security\SecureCookie'
];
foreach ($classes as $class) {
 if (!class_exists($class)) throw new RuntimeException('Packaged class failed to autoload: '.$class);
 $file=(new ReflectionClass($class))->getFileName();
 $realFile=is_string($file)?realpath($file):false;
 if ($realFile===false||!str_starts_with($realFile,$privateRoot.DIRECTORY_SEPARATOR)) {
  throw new RuntimeException('Class escaped private subtree: '.$class.' file='.var_export($realFile,true).' private='.$privateRoot);
 }
}
$public=file_get_contents($repoRoot.'/dist/rb03-29/htdocs/index.php');
if (!is_string($public)||str_contains($public,'DB_PASSWORD')||str_contains($public,'LOGIN_FINGERPRINT_KEY')) throw new RuntimeException('Public entry point contains configuration material.');
echo json_encode(['work_id'=>'P65-RB.03-29','provenance'=>'NEWLY_RECONSTRUCTED','production_approved'=>false,'classes_verified'=>count($classes),'all_sources_inside_private_subtree'=>true,'public_entrypoint_has_no_credentials'=>true],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;
