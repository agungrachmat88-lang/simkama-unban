# P65-RB.03-19 — BP-001/WF-001 HTTP Application Integration Design

Work ID: P65-RB.03-19
Change Request: GOV-CR-005
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Provenance: NEWLY_RECONSTRUCTED
Parent: P65-RB.03

## 1. Objective
Integrate the accepted RB03-18 profile-correction service with a server-side HTTP boundary without changing the original RB03-03 scaffold or production configuration. All tests use synthetic principals and disposable environments.

## 2. Endpoint contract
- POST /api/v1/student-data-requests — create draft.
- POST /api/v1/student-data-requests/{id}/submit
- POST /api/v1/student-data-requests/{id}/verification/start
- POST /api/v1/student-data-requests/{id}/revision
- POST /api/v1/student-data-requests/{id}/resubmit
- POST /api/v1/student-data-requests/{id}/verification/complete
- POST /api/v1/student-data-requests/{id}/hold

All mutation endpoints require an authenticated session and CSRF validation. The session bearer is read only from the __Host-simkama_session cookie; the CSRF token is read from X-CSRF-Token. Actor identity is derived only from the authenticated server-side principal. Any actor_id, user_id, role, permission or scope field in JSON is ignored and never used for authorization.

## 3. Service composition
The production-facing factory composes RB03-16 SessionManager, AuthorizationService and AuditLogger with the RB03-18 StudentDataRequestService using PDO. No client-side authorization is trusted. The service continues to enforce exact permission, active assignment, exact STUDENT/MAHASISWA scope, requester-only action and SoD.

## 4. HTTP safety
- JSON request body maximum 16 KiB; application/json only.
- Strict positive integer path IDs and expected_version.
- Generic error messages; no exception text, SQL details, token or secrets in responses.
- 401 unauthenticated, 403 CSRF/authorization denied, 404 unknown route, 409 stale/idempotency conflict, 422 validation error, 500 generic internal error.
- No cache on protected responses.
- No CORS wildcard, no credential reflection, no state-changing GET.
- No login endpoint in this slice; authentication is provided by existing RB03-16 session issuance and secure-cookie policy.
- HTTPS enforcement remains in SecureCookie at session issuance; local CI tests use injected synthetic auth callbacks and never issue browser cookies.

## 5. Tests
Test HTTP controller with injected deterministic fake authenticators and service callbacks:
- missing/invalid session rejected;
- missing/invalid CSRF rejected;
- valid request accepted;
- client-supplied actor_id ignored;
- actor always comes from authenticated principal;
- invalid JSON/content type/oversized body rejected;
- invalid path ID/version rejected;
- unknown endpoint returns 404;
- service authorization errors map to 403;
- stale/idempotency conflicts map to 409;
- validation errors map to 422;
- internal exceptions do not leak details;
- no official profile mutation is performed by the HTTP layer.

## 6. Acceptance
AC01–AC15: route contract, cookie-only bearer, session validation, CSRF on all mutations, server-derived actor, strict JSON/body bounds, path/version validation, generic errors, fail-closed authz, no state-changing GET, no secret/error leakage, service composition, deterministic HTTP tests, syntax/CI, dual archive and MPR reconciliation.

## 7. Exclusions
No production deployment, public login UI, student self-service frontend, file upload, email, external academic system, official master data update, APPROVED/REJECTED transition, institutional role/permission seed, or university authority assumption.
