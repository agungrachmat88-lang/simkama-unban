# P65-RB.03-22 — BP-001 Self-Service and Staff Binding HTTP API Integration

Work ID: P65-RB.03-22
Change Request: GOV-CR-008
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Provenance: NEWLY_RECONSTRUCTED

## 1. Objective
Expose only the accepted RB03-21 binding manager/resolver/self-service facade and RB03-18 BP001 request service through an authenticated server-side HTTP boundary.

## 2. Routes
- POST /api/v1/student-data-requests/self — self-service draft; no student_id accepted; target student is derived from authenticated user's verified binding.
- POST /api/v1/identity-bindings — staff creates PENDING binding; body contains target user_id and student_id only.
- POST /api/v1/identity-bindings/{id}/verify — staff verifies using source_code and source_reference.
- POST /api/v1/identity-bindings/{id}/revoke — staff revokes with reason.

## 3. Security
- Every route requires __Host-simkama_session and X-CSRF-Token.
- Actor ID comes only from SessionManager principal.
- Client actor_id, role, permission and scope fields are ignored.
- Self-service explicitly rejects any supplied student_id; facade resolves it from a current VERIFIED binding.
- Staff binding create/verify/revoke delegates exact-scope permissions and verifier SoD to RB03-21 manager.
- Request body <= 16 KiB; application/json object only; strict positive IDs.
- Generic errors; no SQL or internal detail; no state-changing GET; no CORS wildcard; no-store/nosniff.
- Missing/unverified/expired/revoked/conflicting binding denies self-service.

## 4. Tests
Synthetic HTTP tests verify missing session, missing CSRF, spoofed actor, student_id rejection on self route, successful facade invocation with authenticated actor and no student ID, staff create/verify/revoke dispatch, invalid IDs/body/content type, exact route behavior, authorization denial, binding-unavailable denial, conflict mapping and internal error redaction. Dual-engine CI reruns RB03-21 service integration suite on MySQL 8.0 and MariaDB 10.11 alongside the HTTP suite.

## 5. Acceptance
AC01–AC15: routes, cookie auth, CSRF, server actor, self ID derivation, client-ID rejection, staff target ID handling, exact permission/scope delegation, SoD, fail-closed binding, strict body validation, generic errors, dual-engine service regression, source/checksum dual archive and MPR reconciliation.

## 6. Exclusions
No official binding seeds, no real student/account data, no production database/hosting, no student UI, no institutional permission/role seed, no official data mutation. University authority remains PENDING_EXTERNAL_VERIFICATION.
