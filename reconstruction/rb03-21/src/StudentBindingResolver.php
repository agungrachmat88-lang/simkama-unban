<?php
declare(strict_types=1);

namespace Simkama\Identity;

use PDO;
use RuntimeException;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;

final class StudentBindingUnavailable extends RuntimeException {}

final class StudentBindingResolver
{
    private const SOURCE_CODES=['OFFICIAL_SIS','REGISTRAR_RECORD','AUTHORIZED_MANUAL'];

    public function __construct(private readonly PDO $pdo,private readonly AuthorizationService $authorization) {}

    /** Resolve only a currently verified, one-to-one binding. Never reads legacy iam_pengguna.mahasiswa_id. */
    public function resolveVerifiedStudentId(int $userId):int
    {
        if($userId<1)throw new StudentBindingUnavailable('Verified student binding unavailable.');
        $stmt=$this->pdo->prepare(
            "SELECT b.mahasiswa_id
             FROM iam_pengguna_mahasiswa_binding b
             JOIN iam_pengguna u ON u.id=b.user_id AND u.status_akun='ACTIVE'
             JOIN iam_pengguna v ON v.id=b.verified_by_user_id AND v.status_akun='ACTIVE'
             JOIN mahasiswa_identitas m ON m.id=b.mahasiswa_id AND m.verified_at IS NOT NULL
             WHERE b.user_id=:user
               AND b.binding_status='VERIFIED'
               AND b.verified_at IS NOT NULL
               AND b.verified_by_user_id IS NOT NULL
               AND b.verified_by_user_id<>b.user_id
               AND b.source_code IN ('OFFICIAL_SIS','REGISTRAR_RECORD','AUTHORIZED_MANUAL')
               AND b.source_reference IS NOT NULL AND TRIM(b.source_reference)<>''
               AND b.valid_from<=NOW()
               AND (b.valid_until IS NULL OR b.valid_until>NOW())
               AND b.revoked_at IS NULL
             LIMIT 2"
        );
        $stmt->execute(['user'=>$userId]);
        $rows=$stmt->fetchAll(PDO::FETCH_COLUMN);
        if(count($rows)!==1||(int)$rows[0]<1)throw new StudentBindingUnavailable('Verified student binding unavailable.');
        return (int)$rows[0];
    }

    /** Self-service requires a verified binding and two distinct permissions; the client never supplies student_id. */
    public function resolveForSelfService(int $userId):int
    {
        $studentId=$this->resolveVerifiedStudentId($userId);
        $this->authorization->require($userId,'BP001.REQUEST.CREATE_SELF','STUDENT','MAHASISWA',$studentId);
        // Existing RB03-18 service also requires the staff-capable base create permission.
        $this->authorization->require($userId,'BP001.REQUEST.CREATE','STUDENT','MAHASISWA',$studentId);
        return $studentId;
    }
}
