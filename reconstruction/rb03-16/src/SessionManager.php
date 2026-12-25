<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class SessionManager
{
    private const SESSION_TTL_SECONDS = 28800;
    private const CSRF_GRACE_SECONDS = 600;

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
            "SELECT s.id AS session_id,s.user_id,s.csrf_token_hash,u.username,
                    GREATEST(0,TIMESTAMPDIFF(SECOND,NOW(),s.expires_at)) AS expires_in
             FROM iam_auth_session s JOIN iam_pengguna u ON u.id=s.user_id
             WHERE s.session_token_hash=:token AND s.revoked_at IS NULL AND s.expires_at>NOW()
               AND s.csrf_token_hash IS NOT NULL AND u.status_akun='ACTIVE' LIMIT 1"
        );
        $stmt->execute(['token'=>hash('sha256',$bearer)]);
        $row=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $touch=$this->pdo->prepare('UPDATE iam_auth_session SET last_seen_at=NOW() WHERE id=:id');
        $touch->execute(['id'=>$row['session_id']]);
        return [
            'user_id'=>(int)$row['user_id'],
            'username'=>(string)$row['username'],
            'session_id'=>(int)$row['session_id'],
            'expires_in'=>(int)$row['expires_in']
        ];
    }

    public function assertCsrf(array $principal, ?string $csrf): void
    {
        if (!is_string($csrf) || !preg_match('/^[a-f0-9]{64}$/D',$csrf)) {
            throw new CsrfRejected('CSRF validation failed.');
        }
        $hash=hash('sha256',$csrf);
        $stmt=$this->pdo->prepare('SELECT csrf_token_hash FROM iam_auth_session WHERE id=:id AND user_id=:user AND revoked_at IS NULL AND expires_at>NOW()');
        $stmt->execute(['id'=>$principal['session_id'],'user'=>$principal['user_id']]);
        $stored=$stmt->fetchColumn();
        if (is_string($stored) && hash_equals($stored,$hash)) return;

        // The grace table is introduced by CMS-005's candidate migration. If it
        // is not installed, legacy current-token validation still works and
        // every non-current token fails closed.
        try {
            $grace=$this->pdo->prepare(
                'SELECT 1 FROM iam_auth_session_csrf_grace g
                 JOIN iam_auth_session s ON s.id=g.session_id
                 WHERE g.session_id=:id AND g.csrf_token_hash=:hash
                   AND g.valid_until>NOW() AND s.user_id=:user
                   AND s.revoked_at IS NULL AND s.expires_at>NOW() LIMIT 1'
            );
            $grace->execute(['id'=>$principal['session_id'],'hash'=>$hash,'user'=>$principal['user_id']]);
            if ($grace->fetchColumn()!==false) return;
        } catch (PDOException $e) {
            // Missing migration must not bypass CSRF validation.
        }
        throw new CsrfRejected('CSRF validation failed.');
    }

    /**
     * Rotate the in-memory CSRF secret for an authenticated cookie session.
     * Only the new hash is current; the previous hash remains valid for ten
     * minutes so multiple open tabs can finish in-flight actions safely.
     */
    public function rotateCsrf(array $principal, ?string $ip = null): string
    {
        if (!isset($principal['user_id'],$principal['session_id'])
            || !is_int($principal['user_id']) || !is_int($principal['session_id'])
            || $principal['user_id']<1 || $principal['session_id']<1) {
            throw new CsrfRejected('Session is not valid.');
        }
        $csrf=bin2hex(random_bytes(32));
        $this->pdo->beginTransaction();
        try {
            $lock=$this->pdo->prepare(
                'SELECT csrf_token_hash FROM iam_auth_session
                 WHERE id=:id AND user_id=:user AND revoked_at IS NULL AND expires_at>NOW()
                 FOR UPDATE'
            );
            $lock->execute(['id'=>$principal['session_id'],'user'=>$principal['user_id']]);
            $oldHash=$lock->fetchColumn();
            if (!is_string($oldHash) || !preg_match('/^[a-f0-9]{64}$/D',$oldHash)) {
                throw new CsrfRejected('Session is not valid.');
            }
            $delete=$this->pdo->prepare('DELETE FROM iam_auth_session_csrf_grace WHERE session_id=:id AND valid_until<=NOW()');
            $delete->execute(['id'=>$principal['session_id']]);
            $insert=$this->pdo->prepare(
                'INSERT INTO iam_auth_session_csrf_grace(session_id,csrf_token_hash,valid_until,created_at)
                 VALUES(:id,:hash,DATE_ADD(NOW(),INTERVAL 10 MINUTE),NOW())'
            );
            $insert->execute(['id'=>$principal['session_id'],'hash'=>$oldHash]);
            // Bound grace history per session so repeated reloads cannot grow
            // the auxiliary table without limit. Keep the ten newest hashes.
            $prune=$this->pdo->prepare(
                'DELETE FROM iam_auth_session_csrf_grace
                 WHERE session_id=:session
                   AND id NOT IN (
                     SELECT id FROM (
                       SELECT id FROM iam_auth_session_csrf_grace
                       WHERE session_id=:keep_session
                       ORDER BY created_at DESC,id DESC LIMIT 10
                     ) AS recent_hashes
                   )'
            );
            $prune->execute(['session'=>$principal['session_id'],'keep_session'=>$principal['session_id']]);
            $update=$this->pdo->prepare(
                'UPDATE iam_auth_session SET csrf_token_hash=:hash,last_seen_at=NOW()
                 WHERE id=:id AND user_id=:user AND revoked_at IS NULL AND expires_at>NOW()'
            );
            $update->execute(['hash'=>hash('sha256',$csrf),'id'=>$principal['session_id'],'user'=>$principal['user_id']]);
            if ($update->rowCount()!==1) throw new CsrfRejected('Session is not valid.');
            $this->audit->record($principal['user_id'],'AUTH_CSRF_ROTATED','iam_auth_session',$principal['session_id'],['session_id'=>$principal['session_id']],$ip);
            $this->pdo->commit();
            return $csrf;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function revoke(array $principal, ?string $ip = null): void
    {
        $stmt=$this->pdo->prepare('UPDATE iam_auth_session SET revoked_at=NOW(),revoke_reason=:reason WHERE id=:id AND revoked_at IS NULL');
        $stmt->execute(['reason'=>'USER_LOGOUT','id'=>$principal['session_id']]);
        // Revocation already makes every CSRF hash unusable. Remove grace
        // hashes as hygiene when the CMS-005 candidate migration is installed.
        try {
            $cleanup=$this->pdo->prepare('DELETE FROM iam_auth_session_csrf_grace WHERE session_id=:id');
            $cleanup->execute(['id'=>$principal['session_id']]);
        } catch (PDOException $e) {
            $missingTable=(string)$e->getCode()==='42S02'||(int)($e->errorInfo[1]??0)===1146;
            if (!$missingTable) throw $e;
        }
        $this->audit->record((int)$principal['user_id'],'AUTH_SESSION_REVOKED','iam_auth_session',(int)$principal['session_id'],[], $ip);
    }
}
