# P65-RB.03-22 — BP-001 Self-Service and Staff Binding HTTP API Verification Report

Work ID: P65-RB.03-22
Change Request: GOV-CR-008
Version: 1.0
Date: 2026-12-24
Provenance: NEWLY_RECONSTRUCTED
Decision: ACCEPTED / CLOSED — authenticated HTTP integration and synthetic API contract tests, with dual-engine persistence regression only. NOT production approved.

## 1. Delivered
- BindingHttpController exposes POST /api/v1/student-data-requests/self, POST /api/v1/identity-bindings, POST /api/v1/identity-bindings/{id}/verify and POST /api/v1/identity-bindings/{id}/revoke.
- All routes require __Host-simkama_session and X-CSRF-Token.
- Actor ID is derived only from authenticated SessionManager principal.
- Self-service explicitly rejects client-supplied student_id and calls StudentSelfServiceRequestFacade; the facade resolves student ID only from a current VERIFIED binding.
- Staff create/verify/revoke delegates to RB03-21 StudentBindingManager, which enforces distinct permissions, exact scope, active target account, verified student identity and verifier SoD.
- Client actor_id, role, permission and scope fields are ignored.
- Request body limited to 16 KiB, application/json object only, strict IDs, generic error mapping and no-store/nosniff.
- Shared public entry point routes the new API endpoints to BindingHttpController.

## 2. Dual-engine CI
GitHub Actions run 51597802253 completed SUCCESS on commit 6ab310c40e9231f0cf460eedd2d2486834a4ef65.

| Check | MySQL 8.0.46 | MariaDB 10.11.20 |
| --- | ---: | ---: |
| PHP 8.4 syntax checks | PASS | PASS |
| RB03-21 persistence regression | 24/24 PASS | 24/24 PASS |
| RB03-22 HTTP assertions | 25/25 PASS | 25/25 PASS |
| Failed assertions | 0 | 0 |

RB03-21 persistence regression reproduced 69 tables, 540 columns, 84 FKs and 182 secondary indexes on each engine.

Evidence artifacts:
- MySQL artifact 17772218034; ZIP SHA-256 3ed5b82cd8bfd53cced67717cedd28f5f974d16793dd02d5c6c218fcaa255bd2.
- MariaDB artifact 17772742555; ZIP SHA-256 d71db1f5441f47d040809fbcf2636a80c7d37b9152e422fc678df6a1cdd755df.

## 3. HTTP assertions (25/25 PASS on each engine)
1. Missing session rejected.
2. Missing CSRF rejected.
3. Verified self-service route invokes facade.
4. Self-service response returns request ID and DRAFT.
5. Actor comes from session and no client student ID reaches facade.
6. Client role and scope fields are ignored.
7. Self-service explicitly rejects client-supplied student_id.
8. Staff binding-create route dispatches manager.
9. Staff actor is session-derived and target IDs are explicit.
10. Binding verify route dispatches with path ID.
11. Binding revoke route dispatches with path ID.
12. Invalid binding ID rejected.
13. GET state mutation route rejected.
14. Unknown route rejected.
15. Missing staff target IDs rejected.
16. Non-JSON body rejected.
17. Malformed JSON rejected.
18. Body above 16 KiB rejected.
19. Exact-scope authorization denial mapped to 403.
20. Missing/unverified binding denies self-service.
21. Binding conflict mapped to 409.
22. Service validation mapped to 422.
23. Internal error is generic and redacted.
24. Responses are no-store and nosniff.
25. CSRF callback is applied across all authenticated mutations.

## 4. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Self-service and staff routes implemented | PASS |
| AC02 | Session-cookie authentication required | PASS |
| AC03 | CSRF required on every route | PASS |
| AC04 | Actor ID derived only from session principal | PASS |
| AC05 | Self-service student ID derived from verified binding | PASS |
| AC06 | Client-supplied student_id explicitly rejected on self-service | PASS |
| AC07 | Staff target IDs validated and exact-scope authorized | PASS |
| AC08 | Distinct staff/self permission and verifier SoD delegated to RB03-21 | PASS |
| AC09 | Missing/unverified/expired/revoked binding fails closed | PASS |
| AC10 | Body size/content type/JSON/ID validation enforced | PASS |
| AC11 | Generic 401/403/404/409/422/500 responses | PASS |
| AC12 | No state-changing GET; no-store/nosniff | PASS |
| AC13 | MySQL/MariaDB persistence regression passes 24/24 each | PASS |
| AC14 | HTTP contract passes 25/25 each; SHA evidence archived | PASS |
| AC15 | GitHub/Dropbox source, report, evidence and MPR reconciled | PASS |

Result: 15/15 acceptance criteria PASS within the defined synthetic technical scope.

## 5. Scope limitations
- HTTP tests use injected synthetic session/CSRF/service callbacks; they do not establish a live browser session.
- The dual-engine regression re-executes RB03-21 binding persistence tests; the new HTTP controller is validated with synthetic callback tests.
- No official user/student binding, institutional account/role/permission seed, real student data, production database or hosting was used.
- The university's official source ownership, verifier mandate, and institutional identity data remain PENDING_EXTERNAL_VERIFICATION. This does not block synthetic testing but prohibits production binding or use until verified.
- No student UI, production deployment or official data mutation is included.

## 6. Internal acceptance
P65-RB.03-22 is ACCEPTED / CLOSED for authenticated HTTP integration of self-service request creation and staff binding lifecycle routes, including synthetic security tests and dual-engine service regression. No production or official identity data was used.

Parent P65-RB.03 remains IN PROGRESS / OPEN. No production deployment is approved.

## 7. Archive references
- GitHub source: https://github.com/agungrachmat88-lang/simkama-unban/tree/main/reconstruction/rb03-22
- GitHub controller: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-22/src/BindingHttpController.php
- GitHub tests: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-22/tests/binding_http.php
- GitHub workflow: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/.github/workflows/rb03-22-binding-api.yml
- GitHub runtime JSON: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-22/RB03-22-dual-engine-http-verification.json
- GitHub SHA list: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-22/RB03-22-source-sha256.txt
- Dropbox design: id:bGi8Yah1SZ0AAAAAAAAAqA, revision 1
- Dropbox source/evidence archive: id:bGi8Yah1SZ0AAAAAAAAAqg, revision 2
- Dropbox report: id:bGi8Yah1SZ0AAAAAAAAArA, revision 1
