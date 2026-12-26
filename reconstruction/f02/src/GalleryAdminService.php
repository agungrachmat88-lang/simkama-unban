<?php
declare(strict_types=1);

namespace Simkama\F02;

use PDO;
use RuntimeException;
use Simkama\Security\AuthorizationService;
use Simkama\Security\AuditLogger;

/** Super Admin/admin workspace operations. Exact CMS permission + GLOBAL_TECHNICAL scope required. */
final class GalleryAdminService
{
    public function __construct(private readonly PDO $pdo, private readonly AuditLogger $audit) {}
    public static function fromPdo(PDO $pdo): self { return new self($pdo,new AuditLogger($pdo)); }

    public function listCategories(int $actor): array
    {
        $this->allow($actor,'CMS_GALLERY_READ');
        return $this->pdo->query("SELECT id,slug,nama,deskripsi,status,sort_order FROM galeri_kategori ORDER BY sort_order,id")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveCategory(int $actor, array $input, ?int $id=null): int
    {
        $this->allow($actor,$id===null?'CMS_GALLERY_CREATE':'CMS_GALLERY_EDIT');
        $name=trim((string)($input['nama']??'')); $desc=$input['deskripsi']??null;
        if($name===''||mb_strlen($name)>120||($desc!==null&&(!is_string($desc)||mb_strlen($desc)>500))) throw new RuntimeException('Invalid gallery category.');
        $slug=$this->slug((string)($input['slug']??$name));
        $status=$input['status']??'ACTIVE'; if(!in_array($status,['ACTIVE','INACTIVE'],true)) throw new RuntimeException('Invalid category status.');
        $sort=(int)($input['sort_order']??0);if($sort<0||$sort>100000)throw new RuntimeException('Invalid category order.');
        if($id===null){
            $q=$this->pdo->prepare("INSERT INTO galeri_kategori(slug,nama,deskripsi,status,sort_order,created_at,updated_at) VALUES(:slug,:name,:description,:status,:sort,NOW(),NOW())");
            $q->execute(['slug'=>$slug,'name'=>$name,'description'=>$desc,'status'=>$status,'sort'=>$sort]);
            $id=(int)$this->pdo->lastInsertId(); $event='GALLERY_CATEGORY_CREATED';
        }else{
            $q=$this->pdo->prepare("UPDATE galeri_kategori SET slug=:slug,nama=:name,deskripsi=:description,status=:status,sort_order=:sort,updated_at=NOW() WHERE id=:id");
            $q->execute(['slug'=>$slug,'name'=>$name,'description'=>$desc,'status'=>$status,'sort'=>$sort,'id'=>$id]);
            if($q->rowCount()===0 && !$this->exists('galeri_kategori',$id)) throw new RuntimeException('Category not found.');
            $event='GALLERY_CATEGORY_UPDATED';
        }
        $this->audit->record($actor,$event,'galeri_kategori',$id,['reason'=>'Category metadata changed']);
        return $id;
    }

    public function listPhotos(int $actor, array $filters=[]): array
    {
        $this->allow($actor,'CMS_GALLERY_READ');
        $status=$filters['status']??'';
        if(!in_array($status,['','DRAFT','PUBLISHED','UNPUBLISHED','DELETED'],true)) throw new RuntimeException('Invalid gallery status filter.');
        $where=$status===''?"f.publication_status<>'DELETED'":'f.publication_status=:status';
        $q=$this->pdo->prepare("SELECT f.id,f.public_id,f.slug,f.judul,f.tanggal_kegiatan,f.deskripsi,f.alt_text,f.publication_status,f.sort_order,f.kategori_id,c.nama AS kategori_nama,d.scan_status,d.classification FROM galeri_foto f JOIN galeri_kategori c ON c.id=f.kategori_id JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id WHERE {$where} ORDER BY f.sort_order,f.tanggal_kegiatan DESC,f.id DESC LIMIT 200");
        if($status!=='')$q->execute(['status'=>$status]); else $q->execute();
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePhoto(int $actor, int $id, array $input): void
    {
        $this->allow($actor,'CMS_GALLERY_EDIT');
        if($id<1) throw new RuntimeException('Invalid photo id.');
        $title=trim((string)($input['judul']??'')); $alt=trim((string)($input['alt_text']??''));
        $date=(string)($input['tanggal_kegiatan']??''); $category=(int)($input['kategori_id']??0);
        $desc=$input['deskripsi']??null;
        $parsedDate=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        if($title===''||mb_strlen($title)>180||$alt===''||mb_strlen($alt)>250||$category<1||!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/D',$date)||!$parsedDate||$parsedDate->format('Y-m-d')!==$date||($desc!==null&&(!is_string($desc)||mb_strlen($desc)>5000))) throw new RuntimeException('Invalid gallery photo metadata.');
        $activeCategory=$this->pdo->prepare("SELECT 1 FROM galeri_kategori WHERE id=:id AND status='ACTIVE'");$activeCategory->execute(['id'=>$category]);if($activeCategory->fetchColumn()===false)throw new RuntimeException('Active gallery category required.');
        $q=$this->pdo->prepare("UPDATE galeri_foto SET judul=:title,tanggal_kegiatan=:date,kategori_id=:category,deskripsi=:description,alt_text=:alt,updated_by_user_id=:actor,updated_at=NOW() WHERE id=:id AND publication_status<>'DELETED'");
        $q->execute(['title'=>$title,'date'=>$date,'category'=>$category,'description'=>$desc,'alt'=>$alt,'actor'=>$actor,'id'=>$id]);
        if($q->rowCount()===0&&!$this->exists('galeri_foto',$id)) throw new RuntimeException('Gallery photo not found.');
        $this->audit->record($actor,'GALLERY_PHOTO_UPDATED','GALERI_FOTO',$id,['reason'=>'Photo metadata edited']);
    }

    public function reorder(int $actor, array $orderedIds): void
    {
        $this->allow($actor,'CMS_GALLERY_REORDER');
        if(count($orderedIds)<1||count($orderedIds)>200||count(array_unique($orderedIds))!==count($orderedIds)) throw new RuntimeException('Invalid gallery ordering.');
        $this->pdo->beginTransaction();
        try{
            $all=$this->pdo->query("SELECT id FROM galeri_foto WHERE publication_status<>'DELETED' ORDER BY id FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
            if(count($all)>200)throw new RuntimeException('Gallery ordering is limited to 200 active photos per operation.');
            $expected=array_map('intval',$all);
            $provided=array_map('intval',$orderedIds);
            sort($expected);sort($provided);
            if($expected!==$provided)throw new RuntimeException('Gallery ordering must include every active photo exactly once.');
            $exists=$this->pdo->prepare("SELECT 1 FROM galeri_foto WHERE id=:id AND publication_status<>'DELETED'");
            $update=$this->pdo->prepare("UPDATE galeri_foto SET sort_order=:sort,updated_by_user_id=:actor,updated_at=NOW() WHERE id=:id AND publication_status<>'DELETED'");
            foreach(array_values($orderedIds) as $index=>$id){
                if(!is_int($id)||$id<1)throw new RuntimeException('Invalid gallery id.');
                $exists->execute(['id'=>$id]);if($exists->fetchColumn()===false)throw new RuntimeException('Gallery ordering contains unavailable item.');
                $update->execute(['sort'=>$index+1,'actor'=>$actor,'id'=>$id]);
            }
            $this->audit->record($actor,'GALLERY_PHOTO_REORDERED','GALERI_FOTO',null,['reason'=>'Gallery order changed']);
            $this->pdo->commit();
        }catch(\Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function deletePhoto(int $actor, int $id): void
    {
        $this->allow($actor,'CMS_GALLERY_DELETE');
        $this->pdo->beginTransaction();
        try {
            $lock=$this->pdo->prepare("SELECT f.publication_status,d.id AS document_id FROM galeri_foto f
              JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
              WHERE f.id=:id AND f.publication_status<>'DELETED'
                AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id FOR UPDATE");
            $lock->execute(['id'=>$id]);
            $row=$lock->fetch(PDO::FETCH_ASSOC);
            if(!is_array($row)||!is_string($row['publication_status']??null))throw new RuntimeException('Gallery photo not found or already deleted.');
            $old=$row['publication_status'];$documentId=(int)$row['document_id'];
            $q=$this->pdo->prepare("UPDATE galeri_foto SET publication_status='DELETED',unpublished_at=UTC_TIMESTAMP(),
              updated_by_user_id=:actor,updated_at=UTC_TIMESTAMP() WHERE id=:id AND publication_status<>'DELETED'");
            $q->execute(['actor'=>$actor,'id'=>$id]);
            if($q->rowCount()!==1)throw new RuntimeException('Gallery photo could not be deleted safely.');
            $doc=$this->pdo->prepare("UPDATE dokumen_lampiran SET classification='INTERNAL'
              WHERE id=:doc AND owner_type='GALERI_FOTO' AND owner_id=:photo");
            $doc->execute(['doc'=>$documentId,'photo'=>$id]);
            $verify=$this->pdo->prepare("SELECT 1 FROM dokumen_lampiran
              WHERE id=:doc AND owner_type='GALERI_FOTO' AND owner_id=:photo AND classification='INTERNAL'");
            $verify->execute(['doc'=>$documentId,'photo'=>$id]);
            if($verify->fetchColumn()===false)throw new RuntimeException('Gallery media could not be withdrawn safely.');
            $history=$this->pdo->prepare("INSERT INTO workflow_riwayat_status
              (object_type,object_id,from_status,to_status,changed_by_user_id,changed_at,reason)
              VALUES ('GALERI_FOTO',:id,:old,'DELETED',:actor,UTC_TIMESTAMP(),'Logical delete; canonical media retained')");
            $history->execute(['id'=>$id,'old'=>$old,'actor'=>$actor]);
            $this->audit->record($actor,'GALLERY_PHOTO_DELETED','GALERI_FOTO',$id,['reason'=>'Logical delete; canonical media retained for retention policy']);
            $this->pdo->commit();
        }catch(\Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function preview(int $actor, int $id): array
    {
        $this->allow($actor,'CMS_GALLERY_PREVIEW');
        $q=$this->pdo->prepare("SELECT f.id,f.public_id,f.slug,f.judul,f.tanggal_kegiatan,f.deskripsi,f.alt_text,f.publication_status,c.nama AS kategori_nama,d.scan_status,d.classification FROM galeri_foto f JOIN galeri_kategori c ON c.id=f.kategori_id JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id WHERE f.id=:id AND f.publication_status<>'DELETED'");
        $q->execute(['id'=>$id]);$row=$q->fetch(PDO::FETCH_ASSOC);
        if(!$row)throw new RuntimeException('Gallery photo not found.');
        $this->audit->record($actor,'GALLERY_PHOTO_PREVIEWED','GALERI_FOTO',$id,['reason'=>'Admin metadata preview opened']);
        return $row;
    }

    public function resolvePreviewImage(int $actor,int $photoId,string $privateRoot): ?array
    {
        $this->allow($actor,'CMS_GALLERY_PREVIEW');
        if($photoId<1)return null;
        $q=$this->pdo->prepare("SELECT d.storage_key,d.mime_type,d.size_bytes,d.checksum_sha256,d.scan_status
          FROM galeri_foto f JOIN dokumen_lampiran d ON d.id=f.dokumen_lampiran_id
          WHERE f.id=:id AND f.publication_status<>'DELETED' AND d.owner_type='GALERI_FOTO' AND d.owner_id=f.id
            AND d.scan_status='CLEAN' AND d.mime_type='image/webp' LIMIT 1");
        $q->execute(['id'=>$photoId]);$row=$q->fetch(PDO::FETCH_ASSOC);if(!$row)return null;
        $key=(string)$row['storage_key'];if(!preg_match('/^[a-f0-9]{48}\\.webp$/D',$key))return null;
        if($privateRoot===''||is_link(rtrim($privateRoot,DIRECTORY_SEPARATOR)?:DIRECTORY_SEPARATOR))return null;
        $root=realpath($privateRoot);$docRoot=isset($_SERVER['DOCUMENT_ROOT'])?realpath((string)$_SERVER['DOCUMENT_ROOT']):false;
        if($root===false||$docRoot===false||$root===DIRECTORY_SEPARATOR||$root===$docRoot||str_starts_with($root.DIRECTORY_SEPARATOR,rtrim($docRoot,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR))return null;
        $permissions=@fileperms($root);if(!is_int($permissions)||($permissions&0077)!==0)return null;
        $path=realpath($root.DIRECTORY_SEPARATOR.$key);
        if($path===false||!str_starts_with($path,$root.DIRECTORY_SEPARATOR)||!is_file($path)||!is_readable($path))return null;
        $size=filesize($path);$hash=hash_file('sha256',$path);
        if(!is_int($size)||$size!==(int)$row['size_bytes']||!is_string($hash)||!hash_equals((string)$row['checksum_sha256'],$hash))return null;
        $this->audit->record($actor,'GALLERY_MEDIA_PREVIEWED','GALERI_FOTO',$photoId,['reason'=>'Admin private media preview opened']);
        return ['path'=>$path,'mime_type'=>'image/webp','size_bytes'=>$size];
    }

    private function allow(int $actor,string $permission): void
    {
        (new GalleryPermissionGuard($this->pdo))->requireSuperAdmin($actor,$permission);
    }
    private function exists(string $table,int $id): bool
    {
        if(!in_array($table,['galeri_kategori','galeri_foto'],true))return false;
        $q=$this->pdo->prepare("SELECT 1 FROM {$table} WHERE id=:id");$q->execute(['id'=>$id]);return $q->fetchColumn()!==false;
    }
    private function slug(string $value): string
    {
        $value=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value)?:$value;
        $value=strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$value)??'','-'));
        if($value===''||strlen($value)>100)throw new RuntimeException('Invalid category slug.');
        return $value;
    }
}
