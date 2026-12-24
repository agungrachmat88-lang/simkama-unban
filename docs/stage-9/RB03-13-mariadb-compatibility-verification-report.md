# P65-RB.03-13 — Isolated MariaDB 10.11 Compatibility Verification

Work ID: P65-RB.03-13
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — disposable MariaDB compatibility scope only; candidate schema remains NOT FROZEN / NOT EXECUTED.

## 1. Objective and provenance
Verify the consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql candidate against MariaDB 10.11 in an isolated disposable CI service. The SQL is a VERIFIED_COPY of the distinct v1.0 consolidated design artifact. It is not the missing original Database Master v1.1, P64 v1.2 source, P65 v1.1 ZIP, or legacy database_lengkap.sql.

## 2. Runtime environment
- Engine: MariaDB 10.11.20-MariaDB-ubu2204.
- Database: simkama_rb03_13_test, disposable GitHub Actions service.
- PHP: 8.4 with PDO MySQL driver.
- Workflow run: 51571018838; job: 159389472173.
- GitHub Actions artifact ID: 17762072339; digest sha256:d3817575d475186e4f7a9befabbf0906ea968f59380d53bb9434dd81365473dc; expiry 2027-03-24.

## 3. Metadata inventory
| Metric | Expected | Actual | Result |
| --- | ---: | ---: | --- |
| Tables | 56 | 56 | PASS |
| Columns | 415 | 415 | PASS |
| Primary keys | 56 | 56 | PASS |
| Foreign keys | 53 | 53 | PASS |
| Secondary indexes | At least 90 declared | 141 engine-visible | PASS |
MariaDB successfully imported the full candidate DDL. Index inventory is engine-visible and may include implicit FK-support indexes, so it is not directly comparable to the 90 declared index definitions.

## 4. Smoke tests
| Test | Result |
| --- | --- |
| DDL import into disposable schema | PASS |
| Valid iam_auth_session reference to iam_pengguna | PASS |
| Invalid user_id rejected by FK | PASS |
| Duplicate session_token_hash rejected by UNIQUE | PASS |

## 5. Evidence archives
- Dropbox runtime JSON: /SIMKAMA-UNBAN-RB03-13-mariadb-runtime-verification.json; file ID id:bGi8Yah1SZ0AAAAAAAAASA; 986 bytes.
- Dropbox CI artifact: /SIMKAMA-UNBAN-RB03-13-mariadb-runtime-ci-artifact.zip; file ID id:bGi8Yah1SZ0AAAAAAAAASQ; 676 bytes.
- GitHub workflow and test script are version-controlled.

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Disposable MariaDB 10.11 service established | PASS |
| AC02 | Candidate DDL imports successfully | PASS |
| AC03 | Core metadata counts reconcile | PASS — 56/415/56/53 |
| AC04 | FK valid/invalid behavior tested | PASS |
| AC05 | UNIQUE behavior tested | PASS |
| AC06 | Evidence archived in GitHub/Dropbox | PASS |
| AC07 | Production/historical provenance boundary preserved | PASS |

## 7. Limitations
- MariaDB CI only; no production or InfinityFree test.
- No application integration, all-domain CRUD, authentication flow, RBAC authorization, BP-001/WF-001 E2E, or migration test.
- The checksum provenance mismatch identified in RB03-12 remains unresolved.
- Original Database Master v1.1 SQL/manifest, P64 v1.2 source and P65 v1.1 package remain NOT RECOVERED.

## 8. Internal acceptance
P65-RB.03-13 is ACCEPTED / CLOSED for disposable MariaDB 10.11 DDL import, metadata, FK and UNIQUE smoke tests. The candidate schema remains NOT FROZEN / NOT EXECUTED for production. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN.