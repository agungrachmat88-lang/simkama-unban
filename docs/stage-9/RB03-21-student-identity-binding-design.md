# P65-RB.03-21 — Verified User-to-Student Identity Binding and Self-Service Scope Guard

Work ID: P65-RB.03-21
Change Request: GOV-CR-007
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Provenance: NEWLY_RECONSTRUCTED

## 1. Evidence and baseline
The accepted RB03-17 candidate contains nullable iam_pengguna.mahasiswa_id but no enforced FK/unique binding in the table definition. The field has no verified source, verification actor, verification reference or lifecycle evidence. It is therefore LEGACY_UNVERIFIED and MUST NOT be trusted, backfilled, or used for self-service authorization. mahasiswa_identitas includes identifier_resmi, sumber_identitas and verified_at. Existing IAM assignments and exact data scopes are still required for authorization.

## 2. Binding model
Add a separate authoritative binding table rather than promoting the unverified legacy column:
- iam_pengguna_mahasiswa_binding: one row per IAM user and one student identity, unique user_id and unique mahasiswa_id; statuses PENDING, VERIFIED, REVOKED; source_code, source_reference, verified_by_user_id, verified_at, valid_from, valid_until, created_by_user_id, created_at, updated_at, revoked_at and revocation_reason.
- iam_pengguna_mahasiswa_binding_history: append-only event snapshots with binding_id, event_code, previous/new status, actor, source reference, event time and JSON snapshot.

A binding resolves only when status=VERIFIED, verified_at and verified_by_user_id are present, source_code/reference are non-empty, valid_from<=NOW(), valid_until is null or future, revoked_at is null, and the linked mahasiswa_identitas.verified_at is non-null. No automatic migration from iam_pengguna.mahasiswa_id.

## 3. Uniqueness and lifecycle
- Unique user_id and unique mahasiswa_id prevent ambiguous one-to-many/many-to-one identity links.
- Rebinding requires a controlled update/revoke and append-only history; never silently overwrite.
- PENDING and REVOKED bindings never authorize self-service.
- Expired bindings fail closed; they require a new verified lifecycle action.
- All create/verify/revoke operations must write history and audit atomically.
- No official binding is created by this work; tests use synthetic fixture data only.

## 4. Authorization contract
Self-service BP001 must resolve the student ID from the authenticated principal's verified binding; the browser must not submit student_id. It must require a distinct permission BP001.REQUEST.CREATE_SELF plus exact STUDENT/MAHASISWA scope for the resolved student. Staff-assisted create remains a separate operation requiring BP001.REQUEST.CREATE and an explicit target student within the actor's exact scope. Client actor/role/permission/scope values are never trusted.
- Missing, pending, expired, revoked, unverified-source or conflicting binding => deny.
- The existing iam_pengguna.mahasiswa_id column is explicitly ignored until a separately accepted provenance migration reconciles it.

## 5. Migration and service scope
Additive candidate-only migration for the two binding tables and foreign keys/indexes. Add a read-only StudentBindingResolver and a fail-closed self-service guard. No production DDL, institutional role/permission seeds, or student data updates.

## 6. Tests
Disposable MySQL 8.0 and MariaDB 10.11 tests verify:
- schema import, expected tables/FKs/unique indexes;
- one user cannot bind to multiple students;
- one student cannot bind to multiple users;
- PENDING/REVOKED/expired/unverified-source/missing-verifier bindings do not resolve;
- VERIFIED/current binding resolves exact student;
- missing or invalid student identity verification denies;
- legacy iam_pengguna.mahasiswa_id is ignored;
- browser-supplied student_id cannot override resolved identity;
- self-service and staff permission codes are not interchangeable;
- audit/history atomicity and fail-closed behavior;
- no institutional rows seeded beyond synthetic fixtures.

## 7. Acceptance
AC01–AC15: provenance decision, additive schema, unique one-to-one constraints, FK integrity, lifecycle validation, resolver fail-closed, exact scope, distinct self/staff permission, client ID spoof prevention, legacy column isolation, history/audit, dual-engine tests, source/checksum manifest, dual archive/read-back and MPR reconciliation.

## 8. Exclusions
No official account/student mapping, no production data backfill, no account provisioning, no official authority decision, no UI integration, no password reset/MFA, no production deployment. University-owned identity source and verifier authority remain PENDING_EXTERNAL_VERIFICATION; this does not block synthetic technical work.
