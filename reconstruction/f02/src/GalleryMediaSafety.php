<?php
declare(strict_types=1);

namespace Simkama\F02;

use RuntimeException;

/**
 * Fail-closed ClamAV INSTREAM adapter.
 * A missing/unreachable daemon is an ERROR, never a CLEAN result.
 */
final class GalleryScanResult
{
    public const CLEAN = 'CLEAN';
    public const INFECTED = 'INFECTED';
    public const ERROR = 'ERROR';

    private function __construct(public readonly string $status, public readonly string $signature = '') {}

    public static function clean(): self { return new self(self::CLEAN); }
    public static function infected(string $signature): self { return new self(self::INFECTED, substr($signature, 0, 160)); }
    public static function error(): self { return new self(self::ERROR); }
}

interface GalleryMalwareScanner
{
    public function scan(string $absolutePath): GalleryScanResult;
}

final class ClamAvInstreamScanner implements GalleryMalwareScanner
{
    public function __construct(
        private readonly string $socketAddress,
        private readonly int $timeoutSeconds = 8,
        private readonly int $maxBytes = 8388608
    ) {
        if ($socketAddress === '' || $timeoutSeconds < 1 || $timeoutSeconds > 30 || $maxBytes < 1) {
            throw new RuntimeException('Invalid malware scanner configuration.');
        }
    }

    public function scan(string $absolutePath): GalleryScanResult
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath)) return GalleryScanResult::error();
        $size = filesize($absolutePath);
        if (!is_int($size) || $size < 1 || $size > $this->maxBytes) return GalleryScanResult::error();

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client($this->socketAddress, $errno, $errstr, $this->timeoutSeconds, STREAM_CLIENT_CONNECT);
        if (!is_resource($socket)) return GalleryScanResult::error();

        try {
            stream_set_timeout($socket, $this->timeoutSeconds);
            if (!$this->writeAll($socket, "zINSTREAM\0")) return GalleryScanResult::error();
            $handle = @fopen($absolutePath, 'rb');
            if (!is_resource($handle)) return GalleryScanResult::error();

            try {
                while (!feof($handle)) {
                    $chunk = fread($handle, 65536);
                    if ($chunk === false) return GalleryScanResult::error();
                    if ($chunk === '') break;
                    $frame = pack('N', strlen($chunk)) . $chunk;
                    if (!$this->writeAll($socket, $frame)) return GalleryScanResult::error();
                }
            } finally {
                fclose($handle);
            }

            if (!$this->writeAll($socket, pack('N', 0))) return GalleryScanResult::error();
            $response = '';
            while (!feof($socket) && strlen($response) < 512) {
                $part = fread($socket, 512 - strlen($response));
                if ($part === false || $part === '') break;
                $response .= $part;
                if (str_contains($response, "\0")) break;
            }
            $meta = stream_get_meta_data($socket);
            if (($meta['timed_out'] ?? false) || $response === '') return GalleryScanResult::error();
            $response = trim(str_replace("\0", '', $response));

            if (preg_match('/^stream: OK$/D', $response)) return GalleryScanResult::clean();
            if (preg_match('/^stream: (.+) FOUND$/D', $response, $m)) return GalleryScanResult::infected($m[1]);
            return GalleryScanResult::error();
        } finally {
            fclose($socket);
        }
    }

    private function writeAll($socket, string $data): bool
    {
        $offset = 0;
        $length = strlen($data);
        while ($offset < $length) {
            $written = @fwrite($socket, substr($data, $offset));
            if (!is_int($written) || $written < 1) return false;
            $offset += $written;
        }
        return true;
    }
}

final class GalleryUploadRateLimited extends RuntimeException {}

/**
 * Validation helper shared by the upload endpoint and tests.
 * Decoding/re-encoding is sanitization, not a substitute for malware scanning.
 */
final class GalleryImageValidator
{
    public const MAX_BYTES = 8388608;
    public const MAX_WIDTH = 6000;
    public const MAX_HEIGHT = 6000;
    public const MAX_PIXELS = 8000000;

    public function inspect(string $temporaryPath, string $clientName): array
    {
        if (!is_file($temporaryPath) || !is_readable($temporaryPath)) {
            throw new RuntimeException('Upload file unavailable.');
        }
        $size = filesize($temporaryPath);
        if (!is_int($size) || $size < 1 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Image size is outside the allowed range.');
        }

        $extension = strtolower(pathinfo($clientName, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw new RuntimeException('Unsupported image extension.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($temporaryPath);
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!is_string($mime) || !in_array($mime, $allowed, true)) {
            throw new RuntimeException('Unsupported actual image MIME type.');
        }

        $extensionMatches = match ($mime) {
            'image/jpeg' => in_array($extension, ['jpg', 'jpeg'], true),
            'image/png' => $extension === 'png',
            'image/webp' => $extension === 'webp',
            default => false,
        };
        if (!$extensionMatches) throw new RuntimeException('Image extension does not match its content.');

        $dimensions = @getimagesize($temporaryPath);
        if (!is_array($dimensions) || !isset($dimensions[0], $dimensions[1], $dimensions['mime'])) {
            throw new RuntimeException('Image cannot be decoded.');
        }
        $width = (int)$dimensions[0];
        $height = (int)$dimensions[1];
        if ($width < 1 || $height < 1 || $width > self::MAX_WIDTH || $height > self::MAX_HEIGHT || $width * $height > self::MAX_PIXELS) {
            throw new RuntimeException('Image dimensions exceed the allowed range.');
        }

        return ['size_bytes' => $size, 'mime_type' => $mime, 'width' => $width, 'height' => $height];
    }

    public function sanitizeToWebp(string $sourcePath, string $destinationPath): void
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
            throw new RuntimeException('Image sanitization capability is unavailable.');
        }
        $bytes = @file_get_contents($sourcePath);
        if (!is_string($bytes)) throw new RuntimeException('Image read failed.');
        $image = @imagecreatefromstring($bytes);
        if ($image === false) throw new RuntimeException('Image decode failed.');
        try {
            if (!@imagewebp($image, $destinationPath, 85) || !is_file($destinationPath) || filesize($destinationPath) < 1) {
                throw new RuntimeException('Image sanitization failed.');
            }
        } finally {
            imagedestroy($image);
        }
    }
}
