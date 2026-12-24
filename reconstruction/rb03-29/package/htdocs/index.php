<?php
declare(strict_types=1);
$application = __DIR__ . '/_simkama_private/reconstruction/rb03-19/public/index.php';
if (!is_file($application)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    echo '{"error":"service_unavailable"}';
    exit;
}
require $application;
