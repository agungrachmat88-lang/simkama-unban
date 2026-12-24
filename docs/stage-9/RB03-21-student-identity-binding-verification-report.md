# P65-RB.03-21 — Verified User-to-Student Identity Binding Verification Report

Work ID: P65-RB.03-21
Change Request: GOV-CR-007
Version: 1.0
Date: 2026-12-24
Provenance: NEWLY_RECONSTRUCTED
Decision: ACCEPTED / CLOSED — additive binding model, lifecycle service, resolver, self-service guard and disposable dual-engine verification only. NOT production approved.

## 1. Baseline decision
The accepted RB03-17 candidate contains nullable iam_pengguna.mahasiswa_id without enforced FK/unique binding, verification actor, verification reference or lifecycle evidence. This legacy field is classified LEGACY_UNVERIFIED and is not read by the resolver, not backfilled and not used for self-service authorization.

A separate one-to-one binding model is introduced:
- iam_pengguna_mahasiswa_binding — one IAM user to one student identity; unique user_id and mahasiswa_id; PENDING/VERIFIED/REVOKED lifecycle; source, verifier, verification time, validity and revocation fields.
- iam_pengguna_mahasiswa_binding_history — append-only lifecycle events with actor, event, prior/new state, source reference and JSON snapshot.

## 2. Implemented controls
- StudentBindingManager creates PENDING bindings, verifies with an approved source code and distinct verifier, and revokes with reason.
- Every lifecycle operation runs in a transaction and writes history plus security audit atomically.
- A verifier cannot verify a binding they created.
- Verification requires active target account and already-verified mahasiswa_identitas record.
- StudentBindingResolver resolves only current VERIFIED bindings with active user and verifier, non-empty approved source/reference, verified student identity, valid dates and no revocation.
- StudentSelfServiceRequestFacade does not accept student_id from the browser; it derives the ID from the authenticated user's verified binding.
- Self-service requires both BP001.REQUEST.CREATE_SELF and exact-scope BP001.REQUEST.CREATE for the same bound student; staff permission alone does not satisfy self-service.
- The existing iam_pengguna.mahasiswa_id field is ignored.

## 3. Dual-engine verification
GitHub Actions run 51596360480 completed SUCCESS on commit 68c1abf0ea6b5402a8c50b876a17413e0ef28728.

| Metric | MySQL | MariaDB |
| --- | ---: | ---: |
| Engine version | 8.0.46 | 10.11.20-MariaDB-ubu2204 |
| Tables | 69 | 69 |
| Columns | 540 | 540 |
| Foreign keys | 84 | 84 |
| Secondary indexes | 182 | 182 |
| Assertions | 24/24 PASS | 24/24 PASS |
| Failed assertions | 0 | 0 |

## 4. Assertion coverage (24/24 PASS on each engine)
1. 69 tables after identity binding delta.
2. 540 columns after identity binding delta.
3. 84 foreign keys after identity binding delta.
4. 182 physical secondary indexes after identity binding delta.
5. Binding and append-only history tables exist.
6. All six identity-binding foreign keys exist.
7. Legacy iam_pengguna.mahasiswa_id alone never authorizes self-service.
8. Unverified student identity cannot be bound even with verifier scope.
9. PENDING binding does not resolve.
10. Binding creator cannot verify own binding.
11. Unapproved verification source rejected.
12. Audit failure rolls back binding verification and history atomically.
13. VERIFIED active binding resolves exact student identity.
14. Self-service requires distinct permission and exact bound student scope.
15. Staff permission alone does not satisfy self-service binding.
16. Legacy student ID does not replace verified binding.
17. Exact-scope guard denies binding to a student outside creator scope.
18. One IAM user cannot be bound to a second student.
19. One student cannot be bound to a second IAM user.
20. Expired binding fails closed.
21. REVOKED binding fails closed.
22. Create, verify and revoke lifecycle events are preserved.
23. Binding lifecycle events are audited.
24. Self-service facade denies after binding revoked.

## 5. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Legacy iam_pengguna.mahasiswa_id formally treated as unverified and ignored | PASS |
| AC02 | Additive binding and history tables imported on MySQL/MariaDB | PASS |
| AC03 | One-to-one unique user/student constraints enforced | PASS |
| AC04 | All six foreign keys enforced | PASS |
| AC05 | PENDING/VERIFIED/REVOKED lifecycle and provenance fields implemented | PASS |
| AC06 | Verification requires active target account, verified student identity, allowed source, reference and distinct verifier | PASS |
| AC07 | Resolver fails closed for pending/expired/revoked/unverified/missing evidence | PASS |
| AC08 | Exact-scope permission required for binding management | PASS |
| AC09 | Self-service requires distinct CREATE_SELF and exact CREATE permission for resolved student | PASS |
| AC10 | Browser/client student_id is not accepted by self-service facade | PASS |
| AC11 | Binding history and security audit are atomic; forced audit failure rolls back | PASS |
| AC12 | One-to-one uniqueness and out-of-scope denial tested | PASS |
| AC13 | MySQL 8.0.46 and MariaDB 10.11.20 each pass 24/24 assertions | PASS |
| AC14 | Source, runtime JSON and SHA-256 evidence archived in GitHub/Dropbox | PASS |
| AC15 | GitHub/Dropbox report, artifacts, change request and MPR reconciled | PASS |

Result: 15/15 acceptance criteria PASS within the defined synthetic technical scope.

## 6. External verification and limitations
- No official user-to-student binding is seeded, asserted or backfilled.
- No real student identity or production account was accessed.
- The binding verifier's actual university mandate, official source ownership, source-code selection, retention policy and operational authority remain PENDING_EXTERNAL_VERIFICATION.
- Source codes OFFICIAL_SIS, REGISTRAR_RECORD and AUTHORIZED_MANUAL are controlled technical enumerations only; they do not assert that any specific source or officer has been approved by the university.
- No production database, hosting, institutional role/permission seed or live account was used.
- No password reset, MFA or UI flow is included.

This external verification boundary does not block the synthetic technical work. Until university evidence is provided and verified by authorized personnel, no real binding can be created or resolved in production.

## 7. Internal acceptance decision
P65-RB.03-21 is ACCEPTED / CLOSED for the additive one-to-one binding schema, transactional lifecycle manager, fail-closed resolver, self-service guard and disposable dual-engine test scope. No official identity mapping or production data was changed.

Parent P65-RB.03 remains IN PROGRESS / OPEN. No production deployment is approved.

## 8. Evidence and archives
- GitHub source: https://github.com/agungrachmat88-lang/simkama-unban/tree/main/reconstruction/rb03-21
- GitHub migration: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-21/migrations/RB03-21-USER-STUDENT-BINDING-DELTA.sql
- GitHub resolver: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-21/src/StudentBindingResolver.php
- GitHub manager: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-21/src/StudentBindingManager.php
- GitHub facade: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-21/src/StudentSelfServiceRequestFacade.php
- GitHub tests: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-21/tests/identity_binding.php
- GitHub CI: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/.github/workflows/rb03-21-identity-binding.yml
- GitHub verification JSON: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-21/RB03-21-dual-engine-verification.json
- GitHub SHA list: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-21/RB03-21-source-sha256.txt
- Dropbox design: id:bGi8Yah1SZ0AAAAAAAAAoA, revision 1
- Dropbox source/evidence archive: id:bGi8Yah1SZ0AAAAAAAAAog, revision 3
- Dropbox report: id:bGi8Yah1SZ0AAAAAAAAApA, revision 1

CI artifacts:
- MySQL artifact 17772139755; ZIP SHA-256 e244b5ca1fb314faaea85f13b10805e31a3174712bcd0c21eea3656be2070ea8.
- MariaDB artifact 17773270014; ZIP SHA-256 87e478225679b0d0c03147982674a673f7618843c592374e40cbf156bab1b453.
- Both Actions artifacts expire 2027-03-24; durable JSON/checksum files are separately stored in GitHub and Dropbox source snapshot.
