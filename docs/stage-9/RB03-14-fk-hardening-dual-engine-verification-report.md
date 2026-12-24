# P65-RB.03-14 — Foreign-Key Hardening Delta and Dual-Engine Verification

Work ID: P65-RB.03-14
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — migration design and disposable dual-engine verification only; no production application.

## 1. Objective
Prepare an additive FK hardening delta for missing actor/period references identified in RB03-04 and verify it against the consolidated v1.0 candidate on disposable MySQL and MariaDB services. The delta is NEWLY_RECONSTRUCTED and does not alter or replace the v1.0 source SQL.

## 2. Eight proposed constraints
| # | Child column | Parent key | Policy |
| ---: | --- | --- | --- |
| 1 | mahasiswa_riwayat_akademik.periode_id | ref_periode_akademik.id | RESTRICT / RESTRICT |
| 2 | iam_penugasan_peran.assigned_by_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
| 3 | mahasiswa_profil.updated_by_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
| 4 | workflow_tugas.assigned_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
| 5 | workflow_tugas.assigned_role_id | iam_peran.id | RESTRICT / RESTRICT |
| 6 | workflow_tugas.created_by_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
| 7 | workflow_keputusan.decision_by_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
| 8 | workflow_riwayat_status.changed_by_user_id | iam_pengguna.id | RESTRICT / RESTRICT |
Nullable references remain nullable. RESTRICT is used to preserve referential and audit history.

## 3. Dual-engine test results
| Test | MySQL 8.0.46 | MariaDB 10.11.20 |
| --- | --- | --- |
| Base v1.0 DDL import | PASS | PASS |
| FK hardening delta import | PASS | PASS |
| Total FK count 53 → 61 | PASS | PASS |
| All eight named constraints present | PASS | PASS |
| Valid workflow actor insert | PASS | PASS |
| Invalid assigned_user_id rejected | PASS | PASS |
| Invalid assigned_role_id rejected | PASS | PASS |
| Invalid created_by_user_id rejected | PASS | PASS |

## 4. Evidence and workflow
- Workflow: RB03-14 FK hardening delta dual-engine verification.
- Run ID: 51571841275.
- MySQL job: 159392181564; artifact ID 17762311571; digest sha256:86baf90ec4d63d3e81aad1306944408dfa3b8979886cb9758fe9b0ac65779471.
- MariaDB job: 159392181848; artifact ID 17762168230; digest sha256:e6759383e702e623e9977298f7fd1fd8857c3cd16a46894a2c35fdc3692e34ee.
- Dropbox SQL migration: file ID id:bGi8Yah1SZ0AAAAAAAAAUA; Dropbox README: file ID id:bGi8Yah1SZ0AAAAAAAAAUQ.
- Dropbox MySQL result JSON: id:bGi8Yah1SZ0AAAAAAAAATA; MariaDB result JSON: id:bGi8Yah1SZ0AAAAAAAAATQ.
- Dropbox MySQL CI ZIP: id:bGi8Yah1SZ0AAAAAAAAATg; MariaDB CI ZIP: id:bGi8Yah1SZ0AAAAAAAAATw.

## 5. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Eight constraints defined with explicit provenance and RESTRICT policy | PASS |
| AC02 | No change to accepted v1.0 base SQL | PASS |
| AC03 | MySQL 8.0.46 base and delta import | PASS |
| AC04 | MariaDB 10.11.20 base and delta import | PASS |
| AC05 | FK count increases from 53 to 61 and all eight constraints exist | PASS |
| AC06 | Valid/invalid workflow actor and role references tested | PASS |
| AC07 | MySQL/MariaDB evidence archived in GitHub and Dropbox | PASS |
| AC08 | No production execution or schema-freeze claim | PASS |

## 6. Findings deliberately not changed
- Username/email uniqueness remains unresolved; no unique index added.
- Polymorphic references (workflow object, case subject, document owner, IAM scope) still require service allowlists and target/ownership/scope validation.
- CMS persistence gap remains; no page/navigation/FAQ/banner/version tables added.
- Institutional authority, role assignments and official master data remain unverified; default-deny remains.
- Original Database Master v1.1 SQL/manifest and P64/P65 source packages remain NOT RECOVERED.
- Embedded validation checksum field remains UNRESOLVED.

## 7. Decision
P65-RB.03-14 is ACCEPTED / CLOSED for the additive FK hardening proposal and disposable dual-engine verification only. The migration is non-idempotent and requires a preflight before any future application. It has not been applied to production. The base schema and migration candidate remain NOT FROZEN / NOT APPROVED FOR PRODUCTION. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN.