<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;
use RuntimeException;

final class LoginThrottle
{
    private const WINDOW_SECONDS = 900;
    private const MAX_FAILURES = 5;
    private const BLOCK_SECONDS = 900;

    public function __construct(private readonly PDO $pdo, private readonly string $fingerprintKey)
    {
        if (strlen($fingerprintKey) < 32) {
            throw new RuntimeException('LOGIN_FINGERPRINT_KEY must contain at least 32 bytes.');
        }
    }

    public function assertAllowed(string $username, string $ip): void
    {
        foreach ($this->buckets($username, $ip) as [$type, $hash]) {
            $stmt = $this->pdo->prepare('SELECT blocked_until FROM iam_login_throttle WHERE bucket_type=:type AND bucket_hash=:hash');
            $stmt->execute(['type'=>$type,'hash'=>$hash]);
            $blocked = $stmt->fetchColumn();
            if (is_string($blocked) && strtotime($blocked) > time()) {
                throw new AuthenticationDenied('Authentication temporarily unavailable.');
            }
        }
    }

    public function recordFailure(string $username, string $ip): void
    {
        foreach ($this->buckets($username, $ip) as [$type, $hash]) {
            $this->pdo->beginTransaction();
            try {
                $insert = $this->pdo->prepare(
                    'INSERT IGNORE INTO iam_login_throttle (bucket_type,bucket_hash,failure_count,window_started_at,blocked_until,updated_at)
                     VALUES (:type,:hash,0,NOW(),NULL,NOW())'
                );
                $insert->execute(['type'=>$type,'hash'=>$hash]);
                $select = $this->pdo->prepare('SELECT failure_count,window_started_at FROM iam_login_throttle WHERE bucket_type=:type AND bucket_hash=:hash FOR UPDATE');
                $select->execute(['type'=>$type,'hash'=>$hash]);
                $row = $select->fetch(PDO::FETCH_ASSOC);
                if (!$row) throw new RuntimeException('Throttle bucket could not be locked.');
                $windowStart = strtotime((string)$row['window_started_at']);
                $count = $windowStart < time() - self::WINDOW_SECONDS ? 1 : ((int)$row['failure_count'] + 1);
                $blockedUntil = $count >= self::MAX_FAILURES ? date('Y-m-d H:i:s', time() + self::BLOCK_SECONDS) : null;
                $update = $this->pdo->prepare(
                    'UPDATE iam_login_throttle SET failure_count=:count,window_started_at=:window,blocked_until=:blocked,updated_at=NOW()
                     WHERE bucket_type=:type AND bucket_hash=:hash'
                );
                $update->execute([
                    'count'=>$count,
                    'window'=>$count === 1 ? date('Y-m-d H:i:s') : $row['window_started_at'],
                    'blocked'=>$blockedUntil,
                    'type'=>$type,
                    'hash'=>$hash
                ]);
                $this->pdo->commit();
            } catch (\Throwable $e) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                throw $e;
            }
        }
    }

    public function clearIdentityFailure(string $username): void
    {
        $hash = $this->fingerprint('IDENTITY', UsernameCanonicalizer::normalize($username));
        $stmt = $this->pdo->prepare("DELETE FROM iam_login_throttle WHERE bucket_type='IDENTITY' AND bucket_hash=:hash");
        $stmt->execute(['hash'=>$hash]);
    }

    private function buckets(string $username, string $ip): array
    {
        $canonical = UsernameCanonicalizer::normalize($username);
        if (@inet_pton($ip) === false) throw new AuthenticationDenied('Authentication temporarily unavailable.');
        return [
            ['IDENTITY', $this->fingerprint('IDENTITY', $canonical)],
            ['IP', $this->fingerprint('IP', $ip)]
        ];
    }

    private function fingerprint(string $type, string $value): string
    {
        return hash_hmac('sha256', $type . ':' . $value, $this->fingerprintKey);
    }
}
