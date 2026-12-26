<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/GalleryMediaSafety.php';

use Simkama\\F02\\ClamAvInstreamScanner;
use Simkama\\F02\\GalleryImageValidator;
use Simkama\\F02\\GalleryScanResult;

function check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$tmp = tempnam(sys_get_temp_dir(), 'simkama-gallery-');
if (!is_string($tmp)) throw new RuntimeException('Cannot create test file.');
try {
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p1sAAAAASUVORK5CYII=', true);
    if (!is_string($png)) throw new RuntimeException('Invalid test fixture.');
    file_put_contents($tmp, $png);

    $validator = new GalleryImageValidator();
    $meta = $validator->inspect($tmp, 'test.png');
    check($meta['mime_type'] === 'image/png', 'PNG MIME validation failed.');
    check($meta['width'] === 1 && $meta['height'] === 1, 'PNG dimensions validation failed.');

    $mismatchRejected = false;
    try { $validator->inspect($tmp, 'test.jpg'); } catch (RuntimeException $e) { $mismatchRejected = true; }
    check($mismatchRejected, 'Extension/MIME mismatch was not rejected.');

    $clam = new ClamAvInstreamScanner('unix:///nonexistent/simkama-clamd.sock', 1);
    check($clam->scan($tmp)->status === GalleryScanResult::ERROR, 'Unavailable scanner did not fail closed.');

    echo "F02-P05 gallery media safety tests PASS\\n";
} finally {
    @unlink($tmp);
}
