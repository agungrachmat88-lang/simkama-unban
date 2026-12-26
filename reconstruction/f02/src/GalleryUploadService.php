<?php
declare(strict_types=1);

namespace Simkama\F02;

require_once __DIR__ . '/GalleryMediaSafety.php';

use PDO;
use RuntimeException;
use Throwable;
use Simkama\Security\AuditLogger;

/**
 * Upload transaction for a pre-authorized Super Admin request.
 * Caller MUST authenticate, validate CSRF, and authorize CMS_GALLERY_MEDIA_UPLOAD
 * against the required scope before invoking upload().
 */
final class GalleryUploadService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly AuditLogger $audit,
        private readonly GalleryImageValidator $validator,
        private readonly GalleryMalwareScanner $scanner,
        private readonly string $privateStorageRoot
    ) {}

    public function upload(array $file, int $actorId, int $categoryId, string $title, string $date, string $description, string $altText): int
    {
        (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actorId,'CMS_GALLERY_MEDIA_UPLOAD');
        $lockName='simkama-gallery-upload-'.$actorId;
        $lock=$this->pdo->prepare('SELECT GET_LOCK(:name,0)');
        $lock->execute(['name'=>$lockName]);
        if((int)$lock->fetchColumn()!==1)throw new GalleryUploadRateLimited('Gallery upload request limit reached.');
        try {
            $attempts=$this->pdo->prepare("SELECT COUNT(*) FROM security_audit_log WHERE actor_user_id=:actor AND event_code='GALLERY_UPLOAD_ATTEMPTED' AND event_at>=DATE_SUB(NOW(),INTERVAL 15 MINUTE)");
            $attempts->execute(['actor'=>$actorId]);
            if((int)$attempts->fetchColumn()>=5){
                $this->audit->record($actorId,'GALLERY_UPLOAD_RATE_LIMITED','GALLERY_UPLOAD',null,['reason'=>'Five upload attempts within fifteen minutes']);
                throw new GalleryUploadRateLimited('Gallery upload request limit reached.');
            }
            $this->audit->record($actorId,'GALLERY_UPLOAD_ATTEMPTED','GALLERY_UPLOAD',null,['reason'=>'Gallery upload request received']);
        if ($actorId < 1 || $categoryId < 1 || ($file['error'] ?? null) !== UPLOAD_ERR_OK
            || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name']) || !is_string($file['name'] ?? null)) {
            throw new RuntimeException('Invalid upload request.');
        }
        $title = trim($title); $altText = trim($altText); $description = trim($description);
        if ($title === '' || mb_strlen($title) > 180 || $altText === '' || mb_strlen($altText) > 250 || mb_strlen($description) > 5000
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            throw new RuntimeException('Invalid gallery metadata.');
        }
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$dt || $dt->format('Y-m-d') !== $date) throw new RuntimeException('Invalid activity date.');

        $meta = $this->validator->inspect($file['tmp_name'], $file['name']);
        $sourceScan=$this->scanner->scan($file['tmp_name']);
        if ($sourceScan->status !== GalleryScanResult::CLEAN) {
            $this->audit->record($actorId,'GALLERY_MEDIA_SCAN_FAILED','GALLERY_UPLOAD',null,['reason'=>'Source image scan did not return CLEAN']);
            throw new RuntimeException('Source image did not pass malware scanning.');
        }
        $this->audit->record($actorId,'GALLERY_MEDIA_SCAN_CLEAN','GALLERY_UPLOAD',null,['reason'=>'Source image passed ClamAV INSTREAM']);
        $root = $this->preparePrivateRoot();
        $staging = tempnam($root, '.gallery-stage-');
        if (!is_string($staging)) throw new RuntimeException('Cannot create private staging file.');
        $finalPath = null;
        try {
            $this->validator->sanitizeToWebp($file['tmp_name'], $staging);
            $sanitizedScan=$this->scanner->scan($staging);
            if ($sanitizedScan->status !== GalleryScanResult::CLEAN) {
                $this->audit->record($actorId,'GALLERY_MEDIA_SCAN_FAILED','GALLERY_UPLOAD',null,['reason'=>'Sanitized image scan did not return CLEAN']);
                throw new RuntimeException('Sanitized image did not pass malware scanning.');
            }
            $this->audit->record($actorId,'GALLERY_MEDIA_SCAN_CLEAN','GALLERY_UPLOAD',null,['reason'=>'Sanitized WebP passed ClamAV INSTREAM']);
            $size = filesize($staging); $hash = hash_file('sha256', $staging);
            if (!is_int($size) || $size < 1 || $size > GalleryImageValidator::MAX_BYTES || !is_string($hash)) {
                throw new RuntimeException('Sanitized image metadata invalid.');
            }
            $key = bin2hex(random_bytes(24)) . '.webp';
            $finalPath = $root . DIRECTORY_SEPARATOR . $key;
            if (!rename($staging, $finalPath)) throw new RuntimeException('Cannot commit private media file.');
            @chmod($finalPath, 0600);

            $this->pdo->beginTransaction();
            $cat = $this->pdo->prepare("SELECT 1 FROM galeri_kategori WHERE id=:id AND status='ACTIVE' FOR UPDATE");
            $cat->execute(['id'=>$categoryId]);
            if ($cat->fetchColumn() === false) throw new RuntimeException('Gallery category unavailable.');

            $doc = $this->pdo->prepare("INSERT INTO dokumen_lampiran
                (owner_type,owner_id,original_name,storage_key,mime_type,size_bytes,checksum_sha256,classification,scan_status,uploaded_by_user_id)
                VALUES ('GALERI_FOTO',0,:name,:key,'image/webp',:size,:hash,'INTERNAL','CLEAN',:actor)");
            $doc->execute(['name'=>substr(basename($file['name']),0,255),'key'=>$key,'size'=>$size,'hash'=>$hash,'actor'=>$actorId]);
            $docId = (int)$this->pdo->lastInsertId();
            $publicId = bin2hex(random_bytes(16));
            $slugBase = $this->slug($title);
            $slug = substr($slugBase,0,100).'-'.substr($publicId,0,12);
            $photo = $this->pdo->prepare("INSERT INTO galeri_foto
                (public_id,slug,kategori_id,dokumen_lampiran_id,judul,tanggal_kegiatan,deskripsi,alt_text,publication_status,sort_order,published_at,unpublished_at,created_by_user_id,updated_by_user_id,created_at,updated_at)
                VALUES (:public,:slug,:category,:doc,:title,:date,:description,:alt,'DRAFT',0,NULL,NULL,:actor,:actor,UTC_TIMESTAMP(),UTC_TIMESTAMP())");
            $photo->execute(['public'=>$publicId,'slug'=>$slug,'category'=>$categoryId,'doc'=>$docId,'title'=>$title,'date'=>$date,'description'=>$description,'alt'=>$altText,'actor'=>$actorId]);
            $photoId = (int)$this->pdo->lastInsertId();
            $this->pdo->prepare('UPDATE dokumen_lampiran SET owner_id=:owner WHERE id=:id')->execute(['owner'=>$photoId,'id'=>$docId]);
            $this->audit->record($actorId,'GALLERY_MEDIA_UPLOADED','GALERI_FOTO',$photoId,['reason'=>'Upload sanitized and malware-scanned']);
            $this->pdo->commit();
            return $photoId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            if (is_string($finalPath) && is_file($finalPath)) @unlink($finalPath);
            throw $e;
        } finally {
            if (is_file($staging)) @unlink($staging);
        }
        } finally {
            try{$release=$this->pdo->prepare('SELECT RELEASE_LOCK(:name)');$release->execute(['name'=>$lockName]);}catch(Throwable $ignored){}
        }
    }

    private function preparePrivateRoot(): string
    {
        if ($this->privateStorageRoot === '' || !str_starts_with($this->privateStorageRoot, DIRECTORY_SEPARATOR)
            || is_link(rtrim($this->privateStorageRoot, DIRECTORY_SEPARATOR) ?: DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('Private media root must be an absolute, non-symlink path.');
        }
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string)$_SERVER['DOCUMENT_ROOT']) : false;
        if ($docRoot === false || !is_dir($docRoot)) {
            throw new RuntimeException('Document root cannot be resolved; private storage cannot be verified.');
        }
        if (!file_exists($this->privateStorageRoot)
            && !@mkdir($this->privateStorageRoot, 0700, true)
            && !is_dir($this->privateStorageRoot)) {
            throw new RuntimeException('Private media directory unavailable.');
        }
        if (!is_dir($this->privateStorageRoot) || is_link($this->privateStorageRoot)) {
            throw new RuntimeException('Private media path must be a dedicated directory, not a symlink.');
        }
        $root = realpath($this->privateStorageRoot);
        if ($root === false || $root === DIRECTORY_SEPARATOR || $root === $docRoot
            || str_starts_with($root . DIRECTORY_SEPARATOR, rtrim($docRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('Private media directory must be outside the document root and filesystem root.');
        }
        $permissions = @fileperms($root);
        if (!is_int($permissions) || ($permissions & 0077) !== 0 || ($permissions & 0700) !== 0700 || !is_readable($root) || !is_writable($root) || !is_executable($root)) {
            throw new RuntimeException('Private media directory must be writable and restricted to its owner (0700 or stricter).');
        }
        return $root;
    }

    private function slug(string $value): string
    {
        $value = iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value) ?: $value;
        $value = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$value) ?? '', '-'));
        return $value !== '' ? $value : 'kegiatan';
    }
}
