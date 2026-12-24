# RB03-14 — FK Hardening Delta v1.0

Status: PROPOSAL / TEST-CANDIDATE ONLY. Not production approved.
Provenance: NEWLY_RECONSTRUCTED delta derived from accepted RB03-04 schema gap findings and verified consolidated DB v1.0 SQL.

## Scope
Adds eight foreign-key constraints to existing actor/period references where target tables and matching BIGINT UNSIGNED identifiers exist:
- mahasiswa_riwayat_akademik.periode_id → ref_periode_akademik.id
- iam_penugasan_peran.assigned_by_user_id → iam_pengguna.id
- mahasiswa_profil.updated_by_user_id → iam_pengguna.id
- workflow_tugas.assigned_user_id → iam_pengguna.id
- workflow_tugas.assigned_role_id → iam_peran.id
- workflow_tugas.created_by_user_id → iam_pengguna.id
- workflow_keputusan.decision_by_user_id → iam_pengguna.id
- workflow_riwayat_status.changed_by_user_id → iam_pengguna.id

All use ON UPDATE RESTRICT / ON DELETE RESTRICT to preserve audit and referential history. Nullable references remain nullable; null is allowed, invalid non-null IDs are rejected.

## Excluded / unresolved
- Polymorphic object_type/object_id, owner_type/owner_id, subject_ref_type/subject_ref_id and scope_ref_type/scope_ref_id cannot be protected by a single conventional FK. Enforce allowlists, target existence, ownership/scope checks and audit in application services.
- Username/email uniqueness remains undecided; no unique constraint is added until issuer, scope, normalization, collation and lifecycle are defined.
- Institutional authority, role assignment, academic status and official master data remain unverified; default-deny remains mandatory.
- CMS-001/002 persistence gaps require separate CMS domain model; no CMS tables are added here.
- The untyped validation checksum mismatch remains unresolved.

## Safe execution boundary
Migration is one-time and intentionally non-idempotent. Apply only after base v1.0 import into an empty disposable schema and preflight confirming none of the eight constraints already exists. Never run on production. Candidate schema remains NOT FROZEN / NOT EXECUTED.