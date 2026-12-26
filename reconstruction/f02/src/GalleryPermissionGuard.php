<?php
declare(strict_types=1);

namespace Simkama\F02;

use PDO;
use Simkama\Security\AuthorizationDenied;

/** The exact same active SUPER_ADMIN assignment must own permission and GLOBAL_TECHNICAL scope. */
final class GalleryPermissionGuard
{
    public function __construct(private readonly PDO $pdo) {}

    public function requireSuperAdmin(int $actorId,string $permission): void
    {
        if($actorId<1||!preg_match('/^CMS_GALLERY_[A-Z_]{2,60}$/D',$permission))throw new AuthorizationDenied('Gallery permission is invalid.');
        $q=$this->pdo->prepare("SELECT 1
          FROM iam_penugasan_peran a
          JOIN iam_peran r ON r.id=a.role_id AND r.status_aktif=1
          JOIN iam_role_permission rp ON rp.role_id=r.id
          JOIN iam_permission p ON p.id=rp.permission_id
          JOIN iam_cakupan_data s ON s.user_role_assignment_id=a.id
          WHERE a.user_id=:user AND r.kode_peran='SUPER_ADMIN'
            AND a.status_penugasan='ACTIVE' AND a.periode_mulai<=NOW()
            AND (a.periode_selesai IS NULL OR a.periode_selesai>NOW())
            AND p.kode_permission=:permission
            AND s.scope_type='GLOBAL_TECHNICAL' AND s.scope_ref_type='GLOBAL_TECHNICAL' AND s.scope_ref_id=1
            AND s.valid_from<=NOW() AND (s.valid_until IS NULL OR s.valid_until>NOW())
          LIMIT 1");
        $q->execute(['user'=>$actorId,'permission'=>$permission]);
        if($q->fetchColumn()===false)throw new AuthorizationDenied('An active Super Admin assignment with the exact gallery permission and GLOBAL_TECHNICAL scope is required.');
    }
}
