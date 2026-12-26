<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/GalleryMediaSafety.php';

use Simkama\F02\ClamAvInstreamScanner;
use Simkama\F02\GalleryImageValidator;
use Simkama\F02\GalleryScanResult;

function check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$tmp = tempnam(sys_get_temp_dir(), 'simkama-gallery-');
if (!is_string($tmp)) throw new RuntimeException('Cannot create test file.');
try {
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
        throw new RuntimeException('GD with PNG support is required for gallery media tests.');
    }
    $fixtureImage = imagecreatetruecolor(2, 2);
    if ($fixtureImage === false) throw new RuntimeException('Cannot create valid PNG fixture.');
    imagefilledrectangle($fixtureImage, 0, 0, 1, 1, imagecolorallocate($fixtureImage, 30, 90, 160));
    if (!imagepng($fixtureImage, $tmp)) {
        imagedestroy($fixtureImage);
        throw new RuntimeException('Cannot encode valid PNG fixture.');
    }
    imagedestroy($fixtureImage);

    $validator = new GalleryImageValidator();
    $meta = $validator->inspect($tmp, 'test.png');
    check($meta['mime_type'] === 'image/png', 'PNG MIME validation failed.');
    check($meta['width'] === 2 && $meta['height'] === 2, 'PNG dimensions validation failed.');

    if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
        throw new RuntimeException('GD with WebP support is required for gallery upload sanitization.');
    }
    $sanitized = tempnam(sys_get_temp_dir(), 'simkama-gallery-webp-');
    if (!is_string($sanitized)) throw new RuntimeException('Cannot create sanitized image fixture.');
    try {
        $validator->sanitizeToWebp($tmp, $sanitized);
        $webp = $validator->inspect($sanitized, 'sanitized.webp');
        check($webp['mime_type'] === 'image/webp', 'Sanitized image is not WebP.');
        check($webp['width'] === 2 && $webp['height'] === 2, 'Sanitized image dimensions changed unexpectedly.');
    } finally { @unlink($sanitized); }

    $mismatchRejected = false;
    try { $validator->inspect($tmp, 'test.jpg'); } catch (RuntimeException $e) { $mismatchRejected = true; }
    check($mismatchRejected, 'Extension/MIME mismatch was not rejected.');

    $unsupportedRejected = false;
    try { $validator->inspect($tmp, 'test.svg'); } catch (RuntimeException $e) { $unsupportedRejected = true; }
    check($unsupportedRejected, 'Active SVG upload was not rejected.');

    $corrupt = tempnam(sys_get_temp_dir(), 'simkama-gallery-corrupt-');
    if (!is_string($corrupt)) throw new RuntimeException('Cannot create corrupt test file.');
    try {
        file_put_contents($corrupt, 'not-an-image');
        $corruptRejected = false;
        try { $validator->inspect($corrupt, 'corrupt.png'); } catch (RuntimeException $e) { $corruptRejected = true; }
        check($corruptRejected, 'Corrupt raster image was not rejected.');
    } finally { @unlink($corrupt); }

    $oversize = tempnam(sys_get_temp_dir(), 'simkama-gallery-large-');
    if (!is_string($oversize)) throw new RuntimeException('Cannot create oversized test file.');
    try {
        $handle = fopen($oversize, 'wb');
        if (!is_resource($handle)) throw new RuntimeException('Cannot write oversized fixture.');
        for ($i=0; $i<9; $i++) fwrite($handle, str_repeat('x', 1024*1024));
        fclose($handle);
        $oversizeRejected = false;
        try { $validator->inspect($oversize, 'large.png'); } catch (RuntimeException $e) { $oversizeRejected = true; }
        check($oversizeRejected, 'Oversized image was not rejected.');
    } finally { @unlink($oversize); }

    $clam = new ClamAvInstreamScanner('unix:///nonexistent/simkama-clamd.sock', 1);
    check($clam->scan($tmp)->status === GalleryScanResult::ERROR, 'Unavailable scanner did not fail closed.');

    echo "F02-P05 gallery media safety MIME, extension, corruption, size, WebP sanitization and fail-closed scanner tests PASS\n";
} finally {
    @unlink($tmp);
}
