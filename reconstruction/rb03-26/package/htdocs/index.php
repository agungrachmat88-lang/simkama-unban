<?php
declare(strict_types=1);

/*
 * Minimal boundary proof only. The production front controller must be
 * integrated separately and must keep all application source under the
 * denied private prefix.
 */
$privateBootstrap = __DIR__ . '/_simkama_private/bootstrap.php';
if (!is_file($privateBootstrap)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo '{"error":"service_unavailable"}';
    exit;
}
$result = require $privateBootstrap;
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
echo json_encode(['status' => $result], JSON_THROW_ON_ERROR);
