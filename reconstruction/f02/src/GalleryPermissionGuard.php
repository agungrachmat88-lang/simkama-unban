<?php
declare(strict_types=1);

namespace Simkama\F02;

use PDO;
use Simkama\Security\AuthorizationService;
use Simkama\Security\AuthorizationDenied;

/** Gallery mutations and private previews are reserved for the exact active SUPER_ADMIN role. */
final class GalleryPermissionGuard
{
    private AuthorizationService $authorization;
    public function __construct(private readonly PDO $pdo)
    {
        $this->authorization=new AuthorizationService($pdo);
    }

    public function requireSuperAdmin(int $actorId,string $permission): void
    {
        $this->authorization->require($actorId,$permission,'SYSTEM','SYSTEM',1);
        $q=$this->pdo->prepare("SELECT 1 FROM iam_penugasan_peran a
          JOIN iam_peran r ON r.id=a.role_id AND r.status_aktif=1
          WHERE a.user_id=:user AND r.kode_peran='SUPER_ADMIN'
            AND a.status_penugasan='ACTIVE' AND a.periode_mulai<=NOW()
            AND (a.periode_selesai IS NULL OR a.periode_selesai>NOW()) LIMIT 1");
        $q->execute(['user'=>$actorId]);
        if($q->fetchColumn()===false)throw new AuthorizationDenied('Gallery administration is reserved for Super Admin.');
    }
}
