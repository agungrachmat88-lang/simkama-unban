<?php
declare(strict_types=1);

/**
 * SIMKAMA reconstructed integration bootstrap.
 * Provenance: NEWLY_RECONSTRUCTED under P65-RB.03-28 / GOV-CR-015.
 * No Composer or Node.js runtime is required.
 */
(static function (): void {
    $simkamaRoot = dirname(__DIR__, 2);
    if (!defined('SIMKAMA_ROOT')) {
        define('SIMKAMA_ROOT', $simkamaRoot);
    }

    require_once SIMKAMA_ROOT . '/reconstruction/rb03-16/src/Exceptions.php';

    $exact = [
        'Simkama\\Http\\AuthHttpController' => SIMKAMA_ROOT . '/reconstruction/rb03-20/src/AuthHttpController.php',
        'Simkama\\Http\\BindingHttpController' => SIMKAMA_ROOT . '/reconstruction/rb03-22/src/BindingHttpController.php',
        'Simkama\\Cms\\CmsPageService' => SIMKAMA_ROOT . '/reconstruction/cms-003/src/CmsPageService.php',
        'Simkama\\Cms009\\CmsFaqPublicController' => SIMKAMA_ROOT . '/reconstruction/cms-009/src/CmsFaqPublicController.php',
        'Simkama\\Cms\\CmsPageValidation' => SIMKAMA_ROOT . '/reconstruction/cms-003/src/CmsPageService.php',
        'Simkama\\Cms\\CmsPageNotFound' => SIMKAMA_ROOT . '/reconstruction/cms-003/src/CmsPageService.php',
        'Simkama\\Cms\\CmsPageConflict' => SIMKAMA_ROOT . '/reconstruction/cms-003/src/CmsPageService.php',
    ];

    $prefixes = [
        'Simkama\\F02\\' => SIMKAMA_ROOT . '/reconstruction/f02/src/',
        'Simkama\\Cms009\\' => SIMKAMA_ROOT . '/reconstruction/cms-009/src/',
        'Simkama\\Cms011\\' => SIMKAMA_ROOT . '/reconstruction/cms-011/src/',
        'Simkama\\Cms010\\' => SIMKAMA_ROOT . '/reconstruction/cms-010/src/',
        'Simkama\\Cms008\\' => SIMKAMA_ROOT . '/reconstruction/cms-008/src/',
        'Simkama\\Cms007\\' => SIMKAMA_ROOT . '/reconstruction/cms-007/src/',
        'Simkama\\Cms006\\' => SIMKAMA_ROOT . '/reconstruction/cms-006/src/',
        'Simkama\\Cms004\\' => SIMKAMA_ROOT . '/reconstruction/cms-004/src/',
        'Simkama\\Cms\\' => SIMKAMA_ROOT . '/reconstruction/cms-003/src/',
        'Simkama\\Http\\' => SIMKAMA_ROOT . '/reconstruction/rb03-19/src/',
        'Simkama\\BP001\\' => SIMKAMA_ROOT . '/reconstruction/rb03-18/src/',
        'Simkama\\Identity\\' => SIMKAMA_ROOT . '/reconstruction/rb03-21/src/',
        'Simkama\\Security\\' => SIMKAMA_ROOT . '/reconstruction/rb03-16/src/',
    ];

    spl_autoload_register(static function (string $class) use ($exact, $prefixes): void {
        if (isset($exact[$class])) {
            require_once $exact[$class];
            return;
        }

        foreach ($prefixes as $prefix => $directory) {
            if (!str_starts_with($class, $prefix)) {
                continue;
            }

            $relative = substr($class, strlen($prefix));
            if ($relative === '' || !preg_match('/^[A-Za-z0-9_\\\\]+$/D', $relative)) {
                return;
            }

            $file = $directory . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
            return;
        }
    });
})();
