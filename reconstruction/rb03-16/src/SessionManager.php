<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;
use RuntimeException;

final class SessionManager
{
    private const SESSION_TTL_SECONDS = 28800;

    public function __construct(private readonly PDO $pdo, private readonly AuditLogger $audit) {}

    /** Returns raw bearer and CSRF tokens exactly once; only hashes are persisted. */
    public function create(int $userId, ?string $ip = null): array
    {
        $bearer = bin2hex(random_bytes(32));
        $csrf = bin2hex(random_bytes(32));
        $stmt = $this->pdo->prepare(
            'INSERT INTO iam_auth_session (user_id,session_token_hash,csrf_token_hash,created_at,last_seen_at,expires_at,revoked_at,revoke_reason)
             VALUES (:user,:token,:csrf,NOW(),NOW(),DATE_ADD(NOW(), INTERVAL 8 HOUR),NULL,NULL)'
        );
        $stmt->execute([
            'user'=>$userId,
            'token'=>hash('sha256',$bearer),
            'csrf'=>hash('sha256',$csrf)
        ]);
        $sessionId=(int)$this->pdo->lastInsertId();
        $this->audit->record($userId,'AUTH_SESSION_CREATED','iam_auth_session',$sessionId,[], $ip);
        return ['session_token'=>$bearer,'csrf_token'=>$csrf,'expires_in'=>self::SESSION_TTL_SECONDS,'session_id'=>$sessionId];
    }

    public function authenticate(?string $bearer, ?string $ip = null): ?array
    {
        if (!is_string($bearer) || !preg_match('/^[a-f0-9]{64}$/D',$bearer)) return null;
        $stmt=$this->pdo->prepare(
            "SELECT s.id AS session_id,s.user_id,s.csrf_token_hash,u.username
             FROM iam_auth_session s JOIN iam_pengguna u ON u.id=s.user_id
             WHERE s.session_token_hash=:token AND s.revoked_at IS NULL AND s.expires_at>NOW()
               AND s.csrf_token_hash IS NOT NULL AND u.status_akun='ACTIVE' LIMIT 1"
        );
        $stmt->execute(['token'=>hash('sha256',$bearer)]);
        $row=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $touch=$this->pdo->prepare('UPDATE iam_auth_session SET last_seen_at=NOW() WHERE id=:id');
        $touch->execute(['id'=>$row['session_id']]);
        return ['user_id'=>(int)$row['user_id'],'username'=>(string)$row['username'],'session_id'=>(int)$row['session_id']];
    }

    public function assertCsrf(array $principal, ?string $csrf): void
    {
        if (!is_string($csrf) || !preg_match('/^[a-f0-9]{64}$/D',$csrf)) {
            throw new CsrfRejected('CSRF validation failed.');
        }
        $stmt=$this->pdo->prepare('SELECT csrf_token_hash FROM iam_auth_session WHERE id=:id AND user_id=:user AND revoked_at IS NULL AND expires_at>NOW()');
        $stmt->execute(['id'=>$principal['session_id'],'user'=>$principal['user_id']]);
        $stored=$stmt->fetchColumn();
        if (!is_string($stored) || !hash_equals($stored,hash('sha256',$csrf))) {
            throw new CsrfRejected('CSRF validation failed.');
        }
    }

    /** Rotate the one-time CSRF secret for an already authenticated same-origin session. */
    public function rotateCsrf(array $principal, ?string $ip = null): array
    {
        $userId=(int)($principal['user_id']??0);
        $sessionId=(int)($principal['session_id']??0);
        if($userId<1||$sessionId<1)throw new CsrfRejected('Session is not valid.');

        $csrf=bin2hex(random_bytes(32));
        $stmt=$this->pdo->prepare(
            'UPDATE iam_auth_session SET csrf_token_hash=:csrf,last_seen_at=NOW()
             WHERE id=:id AND user_id=:user AND revoked_at IS NULL AND expires_at>NOW()'
        );
        $stmt->execute(['csrf'=>hash('sha256',$csrf),'id'=>$sessionId,'user'=>$userId]);
        if($stmt->rowCount()!==1)throw new CsrfRejected('Session is not valid.');

        $this->audit->record($userId,'AUTH_CSRF_ROTATED','iam_auth_session',$sessionId,[], $ip);
        $expiry=$this->pdo->prepare('SELECT GREATEST(0,TIMESTAMPDIFF(SECOND,NOW(),expires_at)) FROM iam_auth_session WHERE id=:id AND user_id=:user');
        $expiry->execute(['id'=>$sessionId,'user'=>$userId]);
        $expires=(int)$expiry->fetchColumn();
        if($expires<1)throw new CsrfRejected('Session is not valid.');
        return ['csrf_token'=>$csrf,'expires_in'=>$expires];
    }

    public function revoke(array $principal, ?string $ip = null): void
    {
        $stmt=$this->pdo->prepare('UPDATE iam_auth_session SET revoked_at=NOW(),revoke_reason=:reason WHERE id=:id AND revoked_at IS NULL');
        $stmt->execute(['reason'=>'USER_LOGOUT','id'=>$principal['session_id']]);
        $this->audit->record((int)$principal['user_id'],'AUTH_SESSION_REVOKED','iam_auth_session',(int)$principal['session_id'],[], $ip);
    }
}
