# P65-RB.03-21 — Verified User-to-Student Identity Binding

Status: IN PROGRESS — NEWLY_RECONSTRUCTED.
Change Request: GOV-CR-007.
Production approved: NO.

## Key decision
The nullable iam_pengguna.mahasiswa_id field in the accepted candidate is LEGACY_UNVERIFIED. This work does not backfill or trust it. A separate one-to-one binding table with provenance, verifier, status, validity and append-only history is authoritative.

## Lifecycle
PENDING -> VERIFIED -> REVOKED.
Only VERIFIED bindings with active user, verified student identity, approved source code, verifier, source reference, valid dates and no revocation resolve. Pending, expired, revoked, unverified or conflicting bindings fail closed.

## Self-service
The browser does not supply student_id. StudentBindingResolver derives it from the authenticated user's verified binding and requires distinct BP001.REQUEST.CREATE_SELF plus exact BP001.REQUEST.CREATE permissions scoped to that same student. The facade passes only the resolved student ID to RB03-18 service.

## Migration and tests
Apply the additive migration only after RB03-17 baseline and RB03-18 BP001 delta in disposable MySQL/MariaDB.
Run:
php reconstruction/rb03-21/tests/identity_binding.php

## Exclusions
No official account/student mapping, no institutional seed data, no production DB/hosting, no official data mutation. University verification remains external.
