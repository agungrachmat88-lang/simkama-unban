# P65-RB.03-18 — BP-001/WF-001 Profile-Correction Vertical Slice

Status: IN PROGRESS — NEWLY_RECONSTRUCTED test candidate.
Change Request: GOV-CR-004.
Parent baseline: SIMKAMA-DB-CANDIDATE-RB03-17 v1.0.0 (accepted candidate; not original historical DB Master v1.1).

## Scope
This vertical slice implements only profile-correction requests:
- DRAFT, SUBMITTED, UNDER_VERIFICATION, REVISION_REQUIRED, RESUBMITTED, UNDER_REVIEW and ON_HOLD.
- Immutable request version history.
- Idempotent draft creation using a SHA-256 hash of the client idempotency key.
- Optimistic concurrency using row_version.
- Exact permission + active assignment + exact STUDENT/MAHASISWA scope through the accepted RB03-16 AuthorizationService.
- Separation-of-duties: requester cannot verify/review their own request.
- Atomic workflow history and security audit writes; audit failure rolls back the request transition.
- Formal authority absence moves the request to ON_HOLD.

## Explicit exclusions
- No APPROVED or REJECTED transition is implemented; formal university authority is not verified.
- No academic status changes, official master-data mutation, student self-service controller/UI, external academic-system integration, file evidence upload, or production deployment.
- No institutional account, role, permission, scope or student data seeds. Tests use synthetic fixtures only.
- Request payload permits only nama_tampil, email, telepon and alamat_ringkas; academic status and official identity fields are excluded.

## Service integration contract
The caller must derive actorUserId from the validated server-side session principal. Never accept actor ID, scope, role or permission from a client payload. Permission and exact data scope are checked inside the transaction for every mutation.

## Migration
Apply RB03-18-BP001-REQUEST-DELTA.sql only after the exact RB03-17 candidate in a new empty disposable database. The migration is non-idempotent and is not approved for production.

## Tests
GitHub Actions workflow .github/workflows/rb03-18-bp001-workflow.yml runs on MySQL 8.0 and MariaDB 10.11. The test suite verifies schema metrics, exact-scope denial, idempotency replay/conflict, requester-only submission, SoD, revision/resubmission version preservation, verification, ON_HOLD, no master-data mutation, audit/history, and atomic rollback on audit failure.
