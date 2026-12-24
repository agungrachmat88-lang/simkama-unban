# P65-RB.03-20 — Authentication and Session HTTP Verification Report

Work ID: P65-RB.03-20
Change Request: GOV-CR-006
Version: 1.0
Date: 2026-12-24
Provenance: NEWLY_RECONSTRUCTED
Decision: ACCEPTED / CLOSED — authentication/session HTTP boundary and synthetic contract tests only. NOT production approved.

## 1. Delivered
- AuthHttpController exposes POST /api/v1/auth/login and POST /api/v1/auth/logout.
- Login validates exact configured HTTPS APP_ORIGIN and application/json credentials.
- Credential verification and identity/IP throttling delegate to RB03-16 AuthenticationService/LoginThrottle.
- Successful login sends the opaque bearer token only to the SecureCookie issuer; response JSON contains authenticated=true, one-time CSRF token and expiry only.
- Bearer and CSRF tokens must each be 64-character lowercase hex strings; expiry is positive and no more than eight hours.
- Logout requires a valid __Host-simkama_session cookie, validates CSRF, revokes the session through SessionManager and clears the cookie.
- Missing/wrong Origin, HTTP Origin, malformed origin, unknown routes and GET requests fail closed.
- JSON body is limited to 8 KiB; generic errors do not disclose account existence or SQL/internal detail.
- Shared RB03-19 public entry point routes /api/v1/auth/* to AuthHttpController and other BP001 requests to Bp001HttpController; PDO and security environment settings are mandatory, otherwise generic 503.

## 2. Final CI verification
GitHub Actions run 51594295651 completed successfully on commit b7abeac298d3b995acaf94a9624445b4e94d35fa.
- PHP 8.4 syntax checks: PASS.
- Synthetic authentication/session HTTP assertions: 24/24 PASS; 0 FAIL.
- Evidence artifact ID: 17770559166.
- ZIP SHA-256: ba0690d618b1181054ed608f0c26a90dca04886615efc419f7dfceafd1f2ee24.
- Runtime JSON and source checksum list archived in GitHub and Dropbox source snapshot revision 4.

## 3. Assertions (24/24 PASS)
1. Missing Origin rejected.
2. Insecure HTTP Origin rejected.
3. Cross-origin login rejected.
4. Origin containing path rejected.
5. GET login endpoint rejected.
6. Unknown auth endpoint rejected.
7. Non-JSON login body rejected.
8. Malformed login JSON rejected.
9. Login body above 8 KiB rejected.
10. Missing credentials rejected.
11. Credential failure generic; account existence not revealed.
12. Valid login returns authenticated state.
13. CSRF token and expiry delivered once.
14. Session bearer sent only to secure-cookie issuer.
15. Bearer token never returned in JSON.
16. Logout without session cookie rejected.
17. Logout with invalid session rejected.
18. Logout without valid CSRF rejected.
19. Valid logout revokes server session and clears cookie.
20. Logout response does not expose bearer token.
21. Internal login failure is generic.
22. Auth responses are no-store and nosniff.
23. SecureCookie refuses to issue authentication cookies without HTTPS.
24. Logout authenticates session and validates CSRF before revocation.

## 4. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Exact HTTPS APP_ORIGIN required for login/logout | PASS |
| AC02 | Insecure/missing/cross-origin requests rejected | PASS |
| AC03 | Credential verification delegates to RB03-16 AuthenticationService | PASS — source-level composition |
| AC04 | Rate limiting delegates to RB03-16 LoginThrottle | PASS — source-level composition |
| AC05 | Bearer token is only issued via __Host- Secure/HttpOnly cookie helper | PASS |
| AC06 | Bearer token never appears in JSON/URL | PASS |
| AC07 | CSRF token delivered once and validated for logout | PASS |
| AC08 | Logout revokes server-side session and clears cookie | PASS |
| AC09 | Session/CSRF token formats and expiry validated | PASS |
| AC10 | JSON content type/object and 8 KiB body bound enforced | PASS |
| AC11 | Generic authentication failure and internal errors | PASS |
| AC12 | No state-changing GET; unknown routes fail closed | PASS |
| AC13 | PHP 8.4 syntax and 24/24 synthetic assertions PASS | PASS |
| AC14 | Runtime JSON and source SHA-256 evidence archived | PASS |
| AC15 | GitHub/Dropbox source, report, evidence and MPR records reconciled | PASS |

Result: 15/15 acceptance criteria PASS within the defined scope.

## 5. Scope limitations
- Tests use injected synthetic authentication/session/cookie callbacks. They do not establish a live browser session, real password verification, or live LoginThrottle database behavior.
- RB03-16 already implements AuthenticationService, LoginThrottle, SessionManager and SecureCookie; this work wires those services but does not repeat the underlying MySQL/MariaDB integration tests.
- No production credentials, real user accounts, institutional account/role seeds, production database, hosting or student data were used.
- Password reset, MFA, external identity provider, account provisioning and official university authorization remain out of scope.
- University authority and institutional data ownership remain PENDING_EXTERNAL_VERIFICATION. This does not block synthetic technical testing; it prohibits production use until separately verified.

## 6. Internal acceptance decision
P65-RB.03-20 is ACCEPTED / CLOSED for the login/logout HTTP boundary, exact-origin guard, secure-cookie issuance contract, CSRF-protected session revocation and synthetic CI test scope. No production credential, live account, official data, production database or hosting was used.

Parent P65-RB.03 remains IN PROGRESS / OPEN. No production deployment is approved.

## 7. Archive references
- GitHub source: https://github.com/agungrachmat88-lang/simkama-unban/tree/main/reconstruction/rb03-20
- GitHub controller: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-20/src/AuthHttpController.php
- GitHub tests: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-20/tests/auth_http.php
- GitHub workflow: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/.github/workflows/rb03-20-auth-http.yml
- GitHub evidence JSON: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-20/RB03-20-auth-verification.json
- GitHub checksums: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-20/RB03-20-source-sha256.txt
- Dropbox design: id:bGi8Yah1SZ0AAAAAAAAAmA, revision 1
- Dropbox source/evidence archive: id:bGi8Yah1SZ0AAAAAAAAAmg, revision 4
- Dropbox report: id:bGi8Yah1SZ0AAAAAAAAAnA, revision 1
