<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;
use RuntimeException;

final class AuditLogger
{
    public function __construct(private readonly PDO $pdo) {}

    public function record(?int $actorId, string $eventCode, ?string $objectType = null, ?int $objectId = null, array $metadata = [], ?string $ip = null): void
    {
        if (!preg_match('/^[A-Z0-9_]{3,100}$/D', $eventCode)) {
            throw new RuntimeException('Invalid audit event code.');
        }
        $allowed = ['reason', 'session_id', 'permission_code', 'scope_type', 'scope_ref_type', 'scope_ref_id'];
        $safe = array_intersect_key($metadata, array_flip($allowed));
        $ipBinary = $ip !== null ? @inet_pton($ip) : false;
        $stmt = $this->pdo->prepare(
            'INSERT INTO security_audit_log (actor_user_id,event_code,object_type,object_id,event_at,ip_address,metadata)
             VALUES (:actor,:event,:type,:object,NOW(),:ip,:metadata)'
        );
        $stmt->bindValue(':actor', $actorId, $actorId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':event', $eventCode);
        $stmt->bindValue(':type', $objectType, $objectType === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':object', $objectId, $objectId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':ip', $ipBinary === false ? null : $ipBinary, $ipBinary === false ? PDO::PARAM_NULL : PDO::PARAM_LOB);
        $stmt->bindValue(':metadata', json_encode($safe, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        $stmt->execute();
    }
}
