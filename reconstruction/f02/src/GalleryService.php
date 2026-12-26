<?php
declare(strict_types=1);

namespace Simkama\F02;

use PDO;
use RuntimeException;
use InvalidArgumentException;
use Simkama\Security\AuditLogger;

/** Gallery metadata and public projection; dokumen_lampiran is the only file registry. */
final class GalleryService
{
    public function __construct(private readonly PDO $pdo, private readonly AuditLogger $audit) {}

    public function publicList(array $filters = []): array
    {
        $page = $this->positiveInt($filters['page'] ?? 1, 1, 10000);
        $size = $this->positiveInt($filters['page_size'] ?? 12, 1, 48);
        $category = $filters['category'] ?? '';
        if (!is_string($category) || strlen($category) > 100) throw new InvalidArgumentException('Invalid category.');
        $where = " WHERE f.publication_status='PUBLISHED' AND f.published_at<=UTC_TIMESTAMP()
          AND f.unpublished_at IS NULL AND c.status='ACTIVE'
          AND d.classification='PUBLIC' AND d.scan_status='CLEAN'
          AND d.mime_type IN ('image/jpeg','image/png','image/webp')
          AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id";
        $params = [];
        if ($category !== '') {
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $category)) throw new InvalidArgumentException('Invalid category.');
            $where .= ' AND c.slug=:category';
            $params['category'] = $category;
        }
        $base = ' FROM galeri_foto f JOIN galeri_kategori c ON c.id=f.kategori_id
          JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id' . $where;
        $count = $this->pdo->prepare('SELECT COUNT(*)' . $base);
        foreach ($params as $key => $value) $count->bindValue(':'.$key, $value, PDO::PARAM_STR);
        $count->execute();
        $total = (int)$count->fetchColumn();

        $sql = "SELECT f.public_id,f.slug,f.judul,f.tanggal_kegiatan,f.deskripsi,f.alt_text,
          c.slug AS kategori_slug,c.nama AS kategori_nama
          " . $base . " ORDER BY f.sort_order ASC,f.tanggal_kegiatan DESC,f.id DESC
          LIMIT :lim OFFSET :off";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) $stmt->bindValue(':'.$key, $value, PDO::PARAM_STR);
        $stmt->bindValue(':lim', $size, PDO::PARAM_INT);
        $stmt->bindValue(':off', ($page - 1) * $size, PDO::PARAM_INT);
        $stmt->execute();
        $categoryQuery=$this->pdo->query("SELECT c.slug,c.nama,COUNT(f.id) AS photo_count
          FROM galeri_kategori c JOIN galeri_foto f ON f.kategori_id=c.id
          JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
          WHERE c.status='ACTIVE' AND f.publication_status='PUBLISHED' AND f.published_at<=UTC_TIMESTAMP()
            AND f.unpublished_at IS NULL AND d.classification='PUBLIC' AND d.scan_status='CLEAN'
            AND d.mime_type IN ('image/jpeg','image/png','image/webp')
            AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id
          GROUP BY c.id,c.slug,c.nama ORDER BY c.sort_order,c.nama");
        return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'categories'=>$categoryQuery->fetchAll(PDO::FETCH_ASSOC),
            'selected_category'=>$category, 'page' => $page, 'page_size' => $size,
            'total' => $total, 'page_count' => (int)ceil($total / $size)];
    }

    public function publicDetail(string $slug): ?array
    {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug) || strlen($slug) > 140) {
            throw new InvalidArgumentException('Invalid gallery slug.');
        }
        $stmt = $this->pdo->prepare("SELECT f.public_id,f.slug,f.judul,f.tanggal_kegiatan,f.deskripsi,f.alt_text,
            c.slug AS kategori_slug,c.nama AS kategori_nama
          FROM galeri_foto f JOIN galeri_kategori c ON c.id=f.kategori_id
          JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
          WHERE f.slug=:slug AND f.publication_status='PUBLISHED' AND f.published_at<=UTC_TIMESTAMP()
            AND f.unpublished_at IS NULL AND c.status='ACTIVE'
            AND d.classification='PUBLIC' AND d.scan_status='CLEAN'
            AND d.mime_type IN ('image/jpeg','image/png','image/webp')
            AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    /** Resolve opaque public ID to a private path only after every publication/media gate passes. */
    public function resolvePublicImage(string $publicId, string $privateStorageRoot): ?array
    {
        if (!preg_match('/^[a-f0-9]{32}$/D', $publicId)) return null;
        $stmt = $this->pdo->prepare("SELECT d.storage_key,d.mime_type,d.size_bytes,d.checksum_sha256
          FROM galeri_foto f JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
          JOIN galeri_kategori c ON c.id=f.kategori_id
          WHERE f.public_id=:id AND f.publication_status='PUBLISHED' AND f.published_at<=UTC_TIMESTAMP()
            AND f.unpublished_at IS NULL AND c.status='ACTIVE'
            AND d.classification='PUBLIC' AND d.scan_status='CLEAN'
            AND d.mime_type IN ('image/jpeg','image/png','image/webp')
            AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id LIMIT 1");
        $stmt->execute(['id' => $publicId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) return null;
        $key = (string)$row['storage_key'];
        if (!preg_match('/^[a-f0-9]{48}\.webp$/D', $key)) return null;
        if ($privateStorageRoot === '' || is_link(rtrim($privateStorageRoot, DIRECTORY_SEPARATOR) ?: DIRECTORY_SEPARATOR)) return null;
        $root = realpath($privateStorageRoot);
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string)$_SERVER['DOCUMENT_ROOT']) : false;
        if ($root === false || $docRoot === false || $root === DIRECTORY_SEPARATOR || $root === $docRoot
            || str_starts_with($root . DIRECTORY_SEPARATOR, rtrim($docRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)) return null;
        $permissions = @fileperms($root);
        if (!is_int($permissions) || ($permissions & 0077) !== 0) return null;
        $path = realpath($root . DIRECTORY_SEPARATOR . $key);
        if ($path === false || !str_starts_with($path, $root . DIRECTORY_SEPARATOR) || !is_file($path) || !is_readable($path)) return null;
        $size = filesize($path);
        $hash = hash_file('sha256', $path);
        if (!is_int($size) || $size !== (int)$row['size_bytes'] || !is_string($hash) || !hash_equals((string)$row['checksum_sha256'], $hash)) return null;
        return ['path' => $path, 'mime_type' => 'image/webp', 'size_bytes' => $size];
    }

    /** Lifecycle transitions record both workflow history and the existing security audit log. */
    public function setPublicationStatus(int $photoId, int $actorId, string $status, ?string $reason = null): void
    {
        if ($photoId < 1 || $actorId < 1 || !in_array($status, ['PUBLISHED','UNPUBLISHED','DRAFT'], true)) {
            throw new InvalidArgumentException('Invalid gallery lifecycle request.');
        }
        (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actorId,'CMS_GALLERY_PUBLISH');
        $this->pdo->beginTransaction();
        try {
            $lock = $this->pdo->prepare('SELECT publication_status FROM galeri_foto WHERE id=:id FOR UPDATE');
            $lock->execute(['id' => $photoId]);
            $old = $lock->fetchColumn();
            if (!is_string($old)) throw new RuntimeException('Gallery photo not found.');
            if ($status === 'PUBLISHED') {
                $media = $this->pdo->prepare("SELECT 1 FROM galeri_foto f JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
                  JOIN galeri_kategori c ON c.id=f.kategori_id
                  WHERE f.id=:id AND c.status='ACTIVE' AND d.scan_status='CLEAN'
                    AND d.mime_type IN ('image/jpeg','image/png','image/webp')
                    AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id");
                $media->execute(['id' => $photoId]);
                if ($media->fetchColumn() === false) throw new RuntimeException('Gallery media is not approved for public publication.');
            }
            $update = $this->pdo->prepare("UPDATE galeri_foto SET publication_status=:status,
                published_at=CASE WHEN :status2='PUBLISHED' THEN COALESCE(published_at,UTC_TIMESTAMP()) ELSE published_at END,
                unpublished_at=CASE WHEN :status3='UNPUBLISHED' THEN UTC_TIMESTAMP() ELSE NULL END,
                updated_by_user_id=:actor,updated_at=UTC_TIMESTAMP() WHERE id=:id");
            $update->execute(['status'=>$status,'status2'=>$status,'status3'=>$status,'actor'=>$actorId,'id'=>$photoId]);
            $classification=$status==='PUBLISHED'?'PUBLIC':'INTERNAL';
            $mediaClassification=$this->pdo->prepare("UPDATE dokumen_lampiran d JOIN galeri_foto f ON f.dokumen_lampiran_id=d.id
              SET d.classification=:classification WHERE f.id=:id AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id AND d.scan_status='CLEAN'");
            $mediaClassification->execute(['classification'=>$classification,'id'=>$photoId]);
            if($mediaClassification->rowCount()!==1)throw new RuntimeException('Gallery media classification could not be updated safely.');
            $history = $this->pdo->prepare("INSERT INTO workflow_riwayat_status
                (object_type,object_id,from_status,to_status,changed_by_user_id,changed_at,reason)
                VALUES ('GALERI_FOTO',:id,:old,:new,:actor,UTC_TIMESTAMP(),:reason)");
            $history->execute(['id'=>$photoId,'old'=>$old,'new'=>$status,'actor'=>$actorId,'reason'=>$reason]);
            $this->audit->record($actorId, 'GALLERY_PUBLICATION_CHANGED', 'GALERI_FOTO', $photoId,
                ['reason'=>$reason]);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    private function positiveInt(mixed $value, int $min, int $max): int
    {
        if (is_string($value) && preg_match('/^[0-9]{1,6}$/D', $value)) $value = (int)$value;
        if (!is_int($value) || $value < $min || $value > $max) throw new InvalidArgumentException('Invalid pagination.');
        return $value;
    }
}
