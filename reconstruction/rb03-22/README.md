# P65-RB.03-22 — BP001 Self-Service and Staff Binding HTTP API

Status: ACCEPTED / CLOSED — NEWLY_RECONSTRUCTED provenance; scope limited to synthetic HTTP integration and verification.
Change Request: GOV-CR-008.
Production approved: NO.

## Routes
- POST /api/v1/student-data-requests/self: self-service draft; browser must not send student_id. Server resolves the active VERIFIED binding from authenticated session principal.
- POST /api/v1/identity-bindings: staff creates PENDING binding with explicit target user_id and student_id.
- POST /api/v1/identity-bindings/{id}/verify: staff verifies with source_code and source_reference.
- POST /api/v1/identity-bindings/{id}/revoke: staff revokes with reason.

Every route requires the secure session cookie and CSRF token. Actor is derived from session. Exact scope, permissions and SoD remain enforced by RB03-21 manager/resolver and RB03-18 service. The HTTP layer never trusts client actor/role/permission/scope values.

## Tests
- Synthetic HTTP contract suite: php reconstruction/rb03-22/tests/binding_http.php
- Dual-engine CI re-runs RB03-21 DB integration tests on MySQL 8.0 and MariaDB 10.11 plus RB03-22 HTTP assertions.

## Exclusions
No official binding seed, real student data, production database/hosting, institutional role/permission seed or official master-data mutation.
