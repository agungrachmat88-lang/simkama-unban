# P65-RB.03-18 — BP-001/WF-001 Profile-Correction Vertical Slice Verification and Acceptance Report

Work ID: P65-RB.03-18
Change Request: GOV-CR-004
Version: 1.0
Date: 2026-12-24
Provenance: NEWLY_RECONSTRUCTED
Decision: ACCEPTED / CLOSED — service-level vertical slice and disposable dual-engine test scope only. NOT production approved.

## 1. Executive result

The BP-001/WF-001 profile-correction vertical slice was implemented and passed 19/19 integration assertions on each engine:
- MySQL 8.0.46
- MariaDB 10.11.20-MariaDB-ubu2204

Both GitHub Actions matrix jobs completed successfully in run 51586621014. PHP syntax checks, candidate import, additive migration, workflow assertions, source checksums and evidence upload all passed.

## 2. Delivered implementation

- Non-idempotent migration adds bp001_permintaan_data and bp001_permintaan_versi.
- StudentDataRequestService supports DRAFT, SUBMITTED, UNDER_VERIFICATION, REVISION_REQUIRED, RESUBMITTED, UNDER_REVIEW and ON_HOLD.
- Immutable numbered request snapshots preserve earlier submissions.
- Idempotency key is stored only as SHA-256 hash; same key/same payload replays original request, changed payload conflicts.
- row_version provides optimistic concurrency and stale-write conflict.
- Exact permission, active role assignment and STUDENT/MAHASISWA scope are checked through RB03-16 AuthorizationService.
- Requester-only submit/resubmit and Separation-of-Duties are enforced.
- Workflow history and security audit are written atomically with the request transition.
- Audit metadata records reason presence, not free-text content.
- Missing formal authority transitions the request to ON_HOLD.
- Profile correction payload allows only nama_tampil, email, telepon and alamat_ringkas.

## 3. Explicitly excluded behavior

- No APPROVED or REJECTED transition is implemented.
- No official academic status, official identifier, faculty/program-study assignment or institutional master data is changed.
- No production database, InfinityFree hosting, external academic source or student personal data was accessed.
- No institutional role, permission, account, scope or student data is seeded outside synthetic CI fixtures.
- No UI/controller integration, browser testing, evidence-file upload, external integration, password reset or MFA is claimed.
- The service caller must pass actor ID derived from a validated server-side session principal; client-supplied actor/scope/role values are not trusted.

## 4. Physical schema results

The RB03-17 candidate plus RB03-18 delta produced the same physical metadata on both engines:

| Metric | MySQL | MariaDB |
| --- | ---: | ---: |
| Version | 8.0.46 | 10.11.20-MariaDB-ubu2204 |
| Tables | 67 | 67 |
| Columns | 516 | 516 |
| Foreign keys | 78 | 78 |
| Secondary indexes | 175 | 175 |
| Assertions | 19/19 PASS | 19/19 PASS |

The migration declares four secondary indexes; each engine also creates two supporting indexes for foreign-key columns not otherwise indexed, producing six additional physical secondary indexes over RB03-17.

## 5. Runtime assertions

The 19 assertions verify:
1. 67 tables;
2. 516 columns;
3. 78 foreign keys;
4. 175 physical secondary indexes;
5. request and immutable version tables;
6. all five BP001 foreign keys;
7. academic-status fields are excluded;
8. out-of-scope actor cannot create;
9. same idempotency key/payload returns the original request;
10. changed payload with same key conflicts;
11. stale row version is rejected;
12. requester cannot verify own request;
13. resubmission preserves two immutable versions;
14. unverified formal authority results in ON_HOLD;
15. official profile/master data remains unchanged;
16. seven workflow transitions are recorded;
17. draft creation and all transitions are audited;
18. forced audit failure rolls back request state and workflow history;
19. request succeeds after audit failure injection is removed.

Final synthetic workflow state: ON_HOLD.
Request versions: 2.
Workflow history events: 7.
Audit events: 8.
Failed assertions: 0 on both engines.

## 6. CI and durable evidence

GitHub Actions:
- Run ID: 51586621014
- Tested commit: 459177e0a55fb6bd4f5bad1180355e2c98f0212d
- Workflow: .github/workflows/rb03-18-bp001-workflow.yml

MySQL:
- Actions artifact ID: 17767124906
- ZIP SHA-256: ba283d56f5f82320c40d7c621b466463a99e71a81703bce16069a82d4df9bfd8
- Runtime JSON SHA-256: 609fcf8bf50a44bec97e8c1af308fc99380e1c87279330763276ba143601b0c2
- Dropbox ZIP: id:bGi8Yah1SZ0AAAAAAAAAgg
- Dropbox JSON: id:bGi8Yah1SZ0AAAAAAAAAhA
- Dropbox SHA list: id:bGi8Yah1SZ0AAAAAAAAAhg

MariaDB:
- Actions artifact ID: 17768800493
- ZIP SHA-256: 263659ae0db1309db2a810f0ffe2455f6fb88d9744f9b09265e778c243bbd081
- Runtime JSON SHA-256: 7b5706780c3cf820116dc9a104bc139ab961aeebac9801521ce6c04cde1bef86
- Dropbox ZIP: id:bGi8Yah1SZ0AAAAAAAAAgw
- Dropbox JSON: id:bGi8Yah1SZ0AAAAAAAAAhQ
- Dropbox SHA list: id:bGi8Yah1SZ0AAAAAAAAAhw

## 7. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Additive migration imports on MySQL and MariaDB | PASS |
| AC02 | 67/516/78/175 physical schema metrics match on both engines | PASS |
| AC03 | Request and immutable version tables and five FKs exist | PASS |
| AC04 | Only allowlisted profile fields accepted | PASS |
| AC05 | Exact permission and active data scope enforced | PASS |
| AC06 | Requester-only submit/resubmit and SoD enforced | PASS |
| AC07 | Idempotency replay and altered-payload conflict | PASS |
| AC08 | Optimistic concurrency rejects stale versions | PASS |
| AC09 | Revision/resubmission preserves immutable versions | PASS |
| AC10 | Verification basis and ON_HOLD authority guard enforced | PASS |
| AC11 | Workflow history and audit persist atomically | PASS |
| AC12 | Forced audit failure rolls back request and history | PASS |
| AC13 | Official profile and academic status remain unchanged | PASS |
| AC14 | GitHub/Dropbox source, report, manifest and CI evidence archived/read back | PASS |
| AC15 | No production execution or institutional seed data | PASS |

Result: 15/15 acceptance criteria PASS.

## 8. External verification and production status

Official university authority, student-to-account linkage, institutional role assignments, organizational scopes, academic-source ownership, data classification and retention rules remain PENDING_EXTERNAL_VERIFICATION by authorized university personnel.

This does not prevent the completed technical vertical slice from being accepted in its defined synthetic test scope. It does prevent formal approval/rejection, official academic status changes, production master-data mutation and production deployment until the relevant university evidence is verified.

## 9. Internal acceptance decision

P65-RB.03-18 is ACCEPTED / CLOSED for the service-level BP-001/WF-001 profile-correction vertical slice and disposable dual-engine integration test scope. No official data or institutional authority was changed or fabricated.

Parent P65-RB.03 remains IN PROGRESS / OPEN. The next Work ID is not started by this acceptance.

## 10. Archive locations

- GitHub source: https://github.com/agungrachmat88-lang/simkama-unban/tree/main/reconstruction/rb03-18
- GitHub migration: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-18/migrations/RB03-18-BP001-REQUEST-DELTA.sql
- GitHub service: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-18/src/StudentDataRequestService.php
- GitHub tests: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-18/tests/bp001_workflow.php
- GitHub workflow: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/.github/workflows/rb03-18-bp001-workflow.yml
- GitHub manifest: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-18/P65-RB03-18-BP001-vertical-slice-manifest.json
- Dropbox design: id:bGi8Yah1SZ0AAAAAAAAAfg, revision 2
- Dropbox source snapshot: id:bGi8Yah1SZ0AAAAAAAAAgA, revision 6
- Dropbox report: id:bGi8Yah1SZ0AAAAAAAAAiA, revision 1
- Dropbox manifest: id:bGi8Yah1SZ0AAAAAAAAAig, revision 1
