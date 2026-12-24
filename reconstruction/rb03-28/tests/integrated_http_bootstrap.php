<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

use Simkama\\Http\\AuthHttpController;
use Simkama\\Http\\BindingHttpController;
use Simkama\\Http\\Bp001HttpController;
use Simkama\\Http\\HttpRequest;
use Simkama\\BP001\\StudentDataRequestService;
use Simkama\\Identity\\StudentBindingManager;
use Simkama\\Identity\\StudentBindingResolver;
use Simkama\\Identity\\StudentSelfServiceRequestFacade;
use Simkama\\Security\\AuthenticationService;
use Simkama\\Security\\AuthorizationService;
use Simkama\\Security\\AuditLogger;
use Simkama\\Security\\SessionManager;
use Simkama\\Security\\LoginThrottle;
use Simkama\\Security\\SecureCookie;

$checks = [];
$check = static function (bool $ok, string $name) use (&$checks): void {
    $checks[] = ['name' => $name, 'result' => $ok ? 'PASS' : 'FAIL'];
    if (!$ok) {
        throw new RuntimeException('RB03-28 failed: ' . $name);
    }
};

$classes = [
    AuthHttpController::class => 'reconstruction/rb03-20/src/AuthHttpController.php',
    BindingHttpController::class => 'reconstruction/rb03-22/src/BindingHttpController.php',
    Bp001HttpController::class => 'reconstruction/rb03-19/src/Bp001HttpController.php',
    HttpRequest::class => 'reconstruction/rb03-19/src/HttpRequest.php',
    StudentDataRequestService::class => 'reconstruction/rb03-18/src/StudentDataRequestService.php',
    StudentBindingManager::class => 'reconstruction/rb03-21/src/StudentBindingManager.php',
    StudentBindingResolver::class => 'reconstruction/rb03-21/src/StudentBindingResolver.php',
    StudentSelfServiceRequestFacade::class => 'reconstruction/rb03-21/src/StudentSelfServiceRequestFacade.php',
    AuthenticationService::class => 'reconstruction/rb03-16/src/AuthenticationService.php',
    AuthorizationService::class => 'reconstruction/rb03-16/src/AuthorizationService.php',
    AuditLogger::class => 'reconstruction/rb03-16/src/AuditLogger.php',
    SessionManager::class => 'reconstruction/rb03-16/src/SessionManager.php',
    LoginThrottle::class => 'reconstruction/rb03-16/src/LoginThrottle.php',
    SecureCookie::class => 'reconstruction/rb03-16/src/SecureCookie.php',
];

foreach ($classes as $class => $expectedRelativePath) {
    $check(class_exists($class), 'Class autoloads: ' . $class);
    $actual = (new ReflectionClass($class))->getFileName();
    $expected = SIMKAMA_ROOT . '/' . $expectedRelativePath;
    $check($actual === $expected, 'Class resolves to owning work-item source: ' . $class);
}

$auth = new AuthHttpController(
    static fn(string $username, string $password, string $ip): array => [
        'session' => [
            'session_token' => str_repeat('a', 64),
            'csrf_token' => str_repeat('b', 64),
            'expires_in' => 3600,
        ],
    ],
    static fn(?string $token): ?array => null,
    static function (array $principal, ?string $csrf): void {},
    static function (array $principal): void {},
    static function (string $token, int $expires): void {},
    static function (): void {},
    'https://simkama.example'
);
$login = $auth->handle(new HttpRequest(
    'POST',
    '/api/v1/auth/login',
    ['origin' => 'https://simkama.example', 'content-type' => 'application/json'],
    [],
    json_encode(['username' => 'synthetic-user', 'password' => 'synthetic-password'], JSON_THROW_ON_ERROR)
));
$check($login->status === 200, 'Auth controller is executable through integrated bootstrap');

$binding = new BindingHttpController(
    static fn(?string $token): ?array => null,
    static function (array $principal, ?string $csrf): void {},
    static fn(string $action, array $args): mixed => null
);
$bindingResponse = $binding->handle(new HttpRequest(
    'POST',
    '/api/v1/identity-bindings',
    ['content-type' => 'application/json'],
    [],
    '{}'
));
$check($bindingResponse->status === 401, 'Binding controller is routed and fails closed without a session');

$bp001 = new Bp001HttpController(
    static fn(?string $token): ?array => null,
    static function (array $principal, ?string $csrf): void {},
    static fn(string $action, array $args): mixed => null
);
$bp001Response = $bp001->handle(new HttpRequest(
    'POST',
    '/api/v1/student-data-requests',
    ['content-type' => 'application/json'],
    [],
    '{}'
));
$check($bp001Response->status === 401, 'BP-001 controller is routed and fails closed without a session');

echo json_encode([
    'work_id' => 'P65-RB.03-28',
    'provenance' => 'NEWLY_RECONSTRUCTED',
    'production_approved' => false,
    'checks' => $checks,
    'passed' => count($checks),
    'failed' => 0,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
