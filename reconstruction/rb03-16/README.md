# P65-RB.03-16 — IAM Authentication, Session, RBAC and Security Audit Foundation

Status: NEWLY_RECONSTRUCTED / DISPOSABLE TEST CANDIDATE. Not production approved.
Parent: P65-RB.03 (IN PROGRESS); Pekerjaan 65 remains OPEN.

## Scope
This work establishes a minimal server-side IAM security foundation that can be integrated later:
- canonical username handling and password verification using PHP password_hash/password_verify;
- uniform credential failure responses with a dummy password-hash verification path for unknown accounts to reduce username-enumeration timing differences;
- independent identity and IP throttling using keyed HMAC fingerprints;
- opaque 256-bit bearer sessions; only SHA-256 token hashes are persisted;
- one-time CSRF token delivery and server-side hash validation;
- eight-hour absolute session expiry, active-account check, last-seen update and explicit revocation;
- HTTPS-only __Host- secure, HttpOnly, SameSite=Lax session cookie helper;
- permission evaluation requiring an active role assignment, active role, exact permission and exact time-valid data scope;
- explicit SoD guard preventing self-review/self-approval;
- audit records for login/session events without passwords, bearer tokens, CSRF tokens, or raw usernames in metadata.

## Deny-by-default rules
- Role labels alone never grant access.
- A matching active assignment, role-permission mapping and exact active scope are all required.
- No implicit GLOBAL scope exists.
- Delegation is not honored by this foundation; until separately verified and implemented, delegated authority is denied.
- Missing/inactive account, missing permission, missing/expired scope, invalid session, revoked session, invalid CSRF, or unverified authority rejects.
- No roles, permissions, assignments, scopes, user accounts, or institutional data are seeded in the migration.
- Test fixtures are synthetic and exist only in disposable CI databases.

## Migration
`migrations/RB03-16-IAM-SECURITY-DELTA.sql` adds nullable `csrf_token_hash` to `iam_auth_session` and creates `iam_login_throttle`. It is non-idempotent and must be applied only after exact base v1.0 + RB03-14 + RB03-15 in a new disposable schema. Existing sessions without CSRF hashes are rejected and must reauthenticate. Never apply to production.

## Integration contract
The classes are intentionally framework-neutral and are not yet wired to the RB03-03 route scaffold or public/admin controllers. Controllers must:
1. obtain the session bearer only from the Secure/HttpOnly cookie;
2. call SessionManager::authenticate on every protected request;
3. call assertCsrf for state-changing browser requests;
4. call AuthorizationService::require with the exact permission and exact scope for every protected operation;
5. call assertDifferentActor for review/approval and retain workflow-specific SoD checks;
6. use SecureCookie only after HTTPS is established;
7. never use client-provided role names, scope IDs, object IDs, or hidden UI controls as authorization evidence.

## Configuration
- Provide LOGIN_FINGERPRINT_KEY as a random secret of at least 32 bytes, stored only in server-side environment/configuration.
- Never commit real secrets.
- Require HTTPS in all deployed environments.
- Password reset, MFA, email login, account recovery, external identity provider, delegation, idle timeout, and full UI/controller integration are out of scope.

## Verification
GitHub Actions workflow `.github/workflows/rb03-16-iam-security.yml` imports base v1.0, RB03-14, RB03-15 and RB03-16 into disposable MySQL 8.0 and MariaDB 10.11 services and executes integration assertions. CI artifacts are temporary evidence; durable JSON/ZIP copies must be archived to Dropbox and indexed in the MPR before closure.
