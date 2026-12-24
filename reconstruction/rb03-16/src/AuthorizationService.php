<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;

final class AuthorizationService
{
    public function __construct(private readonly PDO $pdo) {}

    /**
     * Exact active assignment + role permission + exact active data scope are all required.
     * No role-name shortcut, implicit global scope, or unverified delegation is accepted.
     */
    public function allows(int $userId, string $permissionCode, string $scopeType, string $scopeRefType, int $scopeRefId): bool
    {
        if ($userId < 1 || $scopeRefId < 1
            || !preg_match('/^[A-Z0-9_.:-]{2,100}$/D',$permissionCode)
            || !preg_match('/^[A-Z0-9_]{2,40}$/D',$scopeType)
            || !preg_match('/^[A-Z0-9_]{2,60}$/D',$scopeRefType)) return false;

        $stmt=$this->pdo->prepare(
            "SELECT 1
             FROM iam_penugasan_peran a
             JOIN iam_peran r ON r.id=a.role_id AND r.status_aktif=1
             JOIN iam_role_permission rp ON rp.role_id=r.id
             JOIN iam_permission p ON p.id=rp.permission_id
             JOIN iam_cakupan_data s ON s.user_role_assignment_id=a.id
             WHERE a.user_id=:user AND a.status_penugasan='ACTIVE'
               AND a.periode_mulai<=NOW() AND (a.periode_selesai IS NULL OR a.periode_selesai>NOW())
               AND p.kode_permission=:permission
               AND s.scope_type=:scope_type AND s.scope_ref_type=:scope_ref_type
               AND s.scope_ref_id=:scope_ref_id
               AND s.valid_from<=NOW() AND (s.valid_until IS NULL OR s.valid_until>NOW())
             LIMIT 1"
        );
        $stmt->execute(['user'=>$userId,'permission'=>$permissionCode,'scope_type'=>$scopeType,'scope_ref_type'=>$scopeRefType,'scope_ref_id'=>$scopeRefId]);
        return $stmt->fetchColumn()!==false;
    }

    public function require(int $userId, string $permissionCode, string $scopeType, string $scopeRefType, int $scopeRefId): void
    {
        if (!$this->allows($userId,$permissionCode,$scopeType,$scopeRefType,$scopeRefId)) {
            throw new AuthorizationDenied('Permission or active data scope not granted.');
        }
    }

    /** Separation-of-duties guard for review/approval actions. */
    public function assertDifferentActor(int $actorUserId, int $requesterUserId): void
    {
        if ($actorUserId < 1 || $requesterUserId < 1 || $actorUserId === $requesterUserId) {
            throw new AuthorizationDenied('The requester cannot review or approve their own request.');
        }
    }
}
