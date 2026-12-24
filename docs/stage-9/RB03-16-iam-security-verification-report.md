# P65-RB.03-16 — IAM Authentication, Session, RBAC and Security Audit Foundation Verification Report

Work ID: P65-RB.03-16
Change Request: GOV-CR-002
Version: 1.0
Date: 2026-12-24
Tested commit: 01a5a9fe367973a8231623aa9ef3c22408fe93dd
GitHub Actions run: 51577090471 — SUCCESS
Decision: ACCEPTED / CLOSED — candidate foundation and disposable dual-engine verification only. Not production approved.

## 1. Scope and provenance

NEWLY_RECONSTRUCTED PHP 8.4 IAM foundation based on accepted RB03-02, RB03-03, RB03-04, P65-RB.02 implementation contract and consolidated DB v1.0 + RB03-14 + RB03-15. It is not original P64 v1.2/P65 v1.1 source or Database Master v1.1.

## 2. Delivered components

- UsernameCanonicalizer: same canonical username policy as RB03-15.
- AuthenticationService: password_verify/password_needs_rehash, generic errors, inactive/unknown account denial and dummy hash verification for unknown-account timing resistance.
- LoginThrottle: independent identity and IP buckets, HMAC fingerprints only, five failures in 15 minutes blocks the relevant bucket for 15 minutes.
- SessionManager: random 256-bit bearer/CSRF tokens, only SHA-256 hashes persisted, active account/session check, eight-hour absolute expiry, last-seen update, CSRF verification and revocation.
- SecureCookie: requires HTTPS; issues __Host-simkama_session with Secure, HttpOnly, Path=/ and SameSite=Lax.
- AuthorizationService: exact active assignment + active role + role_permission + exact time-valid scope required; no role-label shortcut, implicit global scope or delegation bypass.
- SoD guard: denies same requester and reviewer/approver.
- AuditLogger: reuses security_audit_log; allowlisted metadata excludes credentials and bearer/CSRF tokens.
- RB03-16-IAM-SECURITY-DELTA.sql: adds csrf_token_hash and iam_login_throttle; non-idempotent candidate migration only.

## 3. Dual-engine runtime results

Both GitHub Actions matrix jobs completed successfully and uploaded evidence.

| Metric | MySQL | MariaDB |
| --- | ---: | ---: |
| Exact engine version | 8.0.46 | 10.11.20-MariaDB-ubu2204 |
| Tables | 65 | 65 |
| Columns | 492 | 492 |
| Foreign keys | 73 | 73 |
| Secondary indexes | 169 | 169 |
| Assertions | 19/19 PASS | 19/19 PASS |

The 19 verified assertions cover:
1. canonical username normalization;
2. invalid username rejected;
3. valid password login;
4. bearer token stored as hash only;
5. CSRF token stored as hash only;
6. valid session authentication;
7. CSRF hash is not exposed in principal;
8. invalid CSRF rejected;
9. revoked session rejected;
10. invalid password rejected;
11. unknown account rejected;
12. inactive account rejected;
13. identity rate limit enforced even after IP changes;
14. IP rate limit enforced across accounts;
15. exact active permission and scope granted;
16. out-of-scope access denied;
17. unknown permission denied;
18. self-review/self-approval denied;
19. authentication/session audit events and throttle block window persisted.

## 4. CI artifact and checksum evidence

Workflow run: 51577090471
Tested commit: 01a5a9fe367973a8231623aa9ef3c22408fe93dd

MySQL:
- Actions artifact ID: 17764473801
- ZIP SHA-256: eb173bf6cc2efd7927ec750bb57e9363272c6766c7b97a40c0e328ee9e73f919
- Runtime JSON SHA-256: 8f4ac918e402190cccd368a95faf0accef1eb5b41d2108249b07383fbd69e0f7
- Dropbox JSON file ID: id:bGi8Yah1SZ0AAAAAAAAAZQ
- Dropbox ZIP file ID: id:bGi8Yah1SZ0AAAAAAAAAZw

MariaDB:
- Actions artifact ID: 17764930865
- ZIP SHA-256: b72ed27d0a5d34f116396254e19f1aa82ef825f7dc8a250be1cc3e2aea236947
- Runtime JSON SHA-256: 7856ca63374d5f120c951db678cb74661eb02a8f5b6a2c1aa3a5aefec057335e
- Dropbox JSON file ID: id:bGi8Yah1SZ0AAAAAAAAAZg
- Dropbox ZIP file ID: id:bGi8Yah1SZ0AAAAAAAAAaA

Independent manifest:
- GitHub: release-packages/RB03-16/RB03-16-integrity-manifest.json
- Dropbox: /SIMKAMA-UNBAN-RB03-16-integrity-manifest.json
- SHA-256: 805b241e30f8aaf1397b924d45525ed89df0b649b6b78ce306b832444ac6dad6

## 5. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Username canonicalization consistent with RB03-15 | PASS |
| AC02 | Password verification, rehash, generic errors, unknown/inactive denial | PASS |
| AC03 | Independent identity and IP throttling with block windows | PASS |
| AC04 | Random bearer and CSRF tokens; only hashes persisted | PASS |
| AC05 | Active/unexpired session resolution and revocation | PASS |
| AC06 | CSRF verification; stored CSRF hash not exposed in principal | PASS |
| AC07 | HTTPS-only Secure/HttpOnly/SameSite cookie helper | PASS by code inspection; not browser-executed |
| AC08 | Exact active assignment, role, permission and scope required | PASS |
| AC09 | Out-of-scope and unknown permissions deny | PASS |
| AC10 | SoD self-review/self-approval guard | PASS |
| AC11 | Audit events reuse security_audit_log without secrets | PASS |
| AC12 | MySQL 8.0.46 migration/import and 19 assertions | PASS |
| AC13 | MariaDB 10.11.20 migration/import and 19 assertions | PASS |
| AC14 | GitHub and Dropbox source/design/report/manifest/evidence archives read back | PASS |
| AC15 | No production execution, institutional data seeding or BP-001 completion claim | PASS |

## 6. Limitations and non-claims

- Disposable CI only; no production or InfinityFree runtime.
- No institutional role, permission, scope, delegation or account is seeded; tests use synthetic fixtures only.
- Delegation is denied until separately verified and implemented.
- No password reset, MFA, email login, account recovery, external identity provider, idle timeout or session concurrency policy.
- No complete controller/UI integration, route middleware integration, or BP-001 workflow execution.
- SecureCookie policy was code-inspected; no real browser/cookie transport test was performed.
- Candidate schema remains NOT FROZEN / NOT APPROVED FOR PRODUCTION.
- Parent P65-RB.03 remains IN PROGRESS / OPEN. P65-RB.03-05 remains BLOCKED until all independent prerequisites are evidenced. RB03-16 alone does not resolve original source recovery, institutional authority or full workflow readiness.

## 7. Internal acceptance decision

P65-RB.03-16 is ACCEPTED / CLOSED for the IAM authentication/session/CSRF/throttling/exact-scope authorization/SoD/audit foundation candidate and disposable MySQL/MariaDB verification.

No production database, student data or official institutional authority was changed or fabricated. No subsequent sub-work is started by this closure.

## 8. Archive locations

- GitHub source: https://github.com/agungrachmat88-lang/simkama-unban/tree/main/reconstruction/rb03-16
- GitHub design: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-16/README.md
- GitHub report: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/docs/stage-9/RB03-16-iam-security-verification-report.md
- GitHub manifest: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-16/RB03-16-integrity-manifest.json
- Dropbox design Paper: id:bGi8Yah1SZ0AAAAAAAAAYQ, revision 1.
- Dropbox source archive Paper: id:bGi8Yah1SZ0AAAAAAAAAYw, revision 1.
- Dropbox report Paper: id:bGi8Yah1SZ0AAAAAAAAAag, revision 1.
- Dropbox manifest and runtime JSON/ZIP files are indexed by file IDs above.
