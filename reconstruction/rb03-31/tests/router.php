<?php
declare(strict_types=1);
$repoRoot = dirname(__DIR__, 3);
$docroot = realpath($repoRoot . '/dist/rb03-29/htdocs');
if ($docroot === false) {
    http_response_code(503);
    echo 'package-not-built';
    return true;
}
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($path, '/_simkama_private')) {
    http_response_code(403);
    echo 'private-path-denied';
    return true;
}
if (preg_match('/\.php$/i', $path) && $path !== '/index.php') {
    http_response_code(403);
    echo 'non-entry-php-denied';
    return true;
}
$static = realpath($docroot . $path);
if ($path !== '/' && $static !== false && str_starts_with($static, $docroot . DIRECTORY_SEPARATOR) && is_file($static)) {
    return false;
}
require $docroot . '/index.php';
return true;
