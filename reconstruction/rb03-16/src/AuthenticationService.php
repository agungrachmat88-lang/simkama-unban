<?php
declare(strict_types=1);

namespace Simkama\Security;

use PDO;
use RuntimeException;

final class AuthenticationService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly SessionManager $sessions,
        private readonly LoginThrottle $throttle,
        private readonly AuditLogger $audit
    ) {}

    public function login(string $username, string $password, string $ip): array
    {
        try {
            $canonical=UsernameCanonicalizer::normalize($username);
            $this->throttle->assertAllowed($canonical,$ip);
        } catch (\Throwable $e) {
            $this->audit->record(null,'AUTH_LOGIN_DENIED',null,null,['reason'=>'THROTTLED_OR_INVALID_INPUT'],$ip);
            throw new AuthenticationDenied('Invalid credentials or authentication temporarily unavailable.');
        }

        $stmt=$this->pdo->prepare("SELECT id,username,password_hash,status_akun FROM iam_pengguna WHERE username=:username LIMIT 1");
        $stmt->execute(['username'=>$canonical]);
        $user=$stmt->fetch(PDO::FETCH_ASSOC);
        // Keep unknown/inactive account failure work comparable to a real password check.
        $dummyHash='$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $passwordValid=$user ? password_verify($password,(string)$user['password_hash']) : password_verify($password,$dummyHash);
        if (!$user || $user['status_akun']!=='ACTIVE' || !$passwordValid) {
            $this->throttle->recordFailure($canonical,$ip);
            $this->audit->record(null,'AUTH_LOGIN_FAILED',null,null,['reason'=>'INVALID_CREDENTIALS'],$ip);
            throw new AuthenticationDenied('Invalid credentials or authentication temporarily unavailable.');
        }

        if (password_needs_rehash((string)$user['password_hash'],PASSWORD_DEFAULT)) {
            $rehash=$this->pdo->prepare('UPDATE iam_pengguna SET password_hash=:hash WHERE id=:id');
            $rehash->execute(['hash'=>password_hash($password,PASSWORD_DEFAULT),'id'=>$user['id']]);
        }
        $this->throttle->clearIdentityFailure($canonical);
        $session=$this->sessions->create((int)$user['id'],$ip);
        $this->pdo->prepare('UPDATE iam_pengguna SET last_login_at=NOW() WHERE id=:id')->execute(['id'=>$user['id']]);
        $this->audit->record((int)$user['id'],'AUTH_LOGIN_SUCCESS',null,null,[],$ip);
        unset($user['password_hash']);
        return ['principal'=>['user_id'=>(int)$user['id'],'username'=>(string)$user['username']], 'session'=>$session];
    }
}
