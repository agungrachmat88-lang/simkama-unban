# P65-RB.03-12 — Checksum Provenance Reconciliation and Isolated MySQL Runtime Verification

Work ID: P65-RB.03-12
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — checksum assessment and disposable MySQL 8.0 runtime scope only; checksum provenance remains UNRESOLVED and candidate schema remains NOT FROZEN.

## 1. Checksum provenance assessment
Compared the untyped sha256 field in DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json against SHA-256 values of the exact DATA-KMH-056 v1.0 DDL copy, consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql copy, and validation JSON file itself.
| Input | Size | SHA-256 |
| --- | ---: | --- |
| DATA-KMH-056 v1.0 DDL MySQL/MariaDB | 41,720 bytes | f29aefd9bbe652a8e1ed4f137f5997dbc15edeaf17c54f9c70aee72cd1d8fedc |
| Consolidated database candidate v1.0 SQL | 44,731 bytes | ae94c886c0c2285bafbf1efd802ca2ec7d633c7cc086b13b2a32df46ed368b47 |
| Validation JSON | 643 bytes | b47abe69f0d07bf7e0057bfcd173851e836e007090f432688e9add74fc16d081 |
Embedded value: 1aae84d597ecd6357aeefe92968f7c0643474408bbee72cc877cde105e98c802.
Result: no match against any of the three files. Decision remains UNRESOLVED_SUBJECT. Do not silently overwrite the embedded field or claim it belongs to the current SQL copy.

## 2. Isolated MySQL runtime environment
- Engine: MySQL Community Server 8.0.46.
- Environment: disposable GitHub Actions service container.
- Database: simkama_rb03_12_test, created only in the ephemeral CI service.
- PHP: 8.4 with PDO MySQL extension.
- Candidate imported: consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql (VERIFIED_COPY); not original Database Master v1.1.

## 3. Runtime metadata inventory
| Metric | Expected | Actual | Result |
| --- | ---: | ---: | --- |
| Base tables | 56 | 56 | PASS |
| Columns | 415 | 415 | PASS |
| Primary keys | 56 | 56 | PASS |
| Foreign keys | 53 | 53 | PASS |
| Declared secondary indexes | 90 (86 explicit + 4 inline) | 90 | PASS |
| Engine-visible secondary indexes | 141 | 141 | PASS |
MySQL exposes 51 additional FK-named supporting indexes beyond the 90 declared indexes. The runtime evidence lists the 51 table/index pairs. This is recorded as engine-generated FK-support indexing, not a mismatch in table/column/FK inventory.

## 4. Runtime smoke tests
| Test | Result |
| --- | --- |
| Full candidate DDL import into disposable empty MySQL schema | PASS |
| Valid iam_auth_session row referencing existing iam_pengguna | PASS |
| Invalid iam_auth_session.user_id rejected by FK | PASS |
| Duplicate session_token_hash rejected by UNIQUE constraint | PASS |
Workflow run: 51570255282 (run number 5). Job: 159386944437. GitHub Actions artifact: 17761142859; digest sha256:9f9d9046aa2d78ff0e26106c2491f63d993afdafd9e06d060be3c40b7d52c806; expiry 2027-03-24. The exact JSON runtime result is preserved in Dropbox and the CI artifact.

## 5. Reproducibility and archives
GitHub source files: reconstruction/rb03-12/evidence/DATA-KMH-056_v1.0_DDL_MYSQL_MARIADB.sql; scripts/rb03_12_checksum_reconciliation.py; reconstruction/rb03-12/tests/mysql_runtime.php; .github/workflows/rb03-12-checksum-reconciliation.yml; .github/workflows/rb03-12-mysql-runtime.yml.
Dropbox evidence files:
- /SIMKAMA-UNBAN-RB03-12-checksum-reconciliation.json — file ID id:bGi8Yah1SZ0AAAAAAAAAQg; 1,016 bytes.
- /SIMKAMA-UNBAN-RB03-12-mysql-runtime-verification.json — file ID id:bGi8Yah1SZ0AAAAAAAAAQw; 7,994 bytes.
- /SIMKAMA-UNBAN-RB03-12-checksum-ci-artifact.zip — file ID id:bGi8Yah1SZ0AAAAAAAAARA; 766 bytes.
- /SIMKAMA-UNBAN-RB03-12-mysql-runtime-ci-artifact.zip — file ID id:bGi8Yah1SZ0AAAAAAAAARQ; 1,742 bytes.

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Hash subject compared against base DDL, consolidated SQL and validation JSON | PASS — all three compared; mismatch explicitly retained |
| AC02 | Isolated MySQL 8.0.46 service established | PASS |
| AC03 | Candidate DDL imports successfully | PASS |
| AC04 | Metadata inventory reconciled | PASS — 56/415/56/53; 141 engine indexes |
| AC05 | FK valid/invalid behavior tested | PASS |
| AC06 | UNIQUE constraint behavior tested | PASS |
| AC07 | Runtime and checksum evidence archived | PASS — Dropbox copies read back |
| AC08 | Production and historical-source boundaries preserved | PASS |

## 7. Limitations and open findings
- Checksum provenance field remains UNRESOLVED; original Database Master v1.1 SQL and manifest remain NOT RECOVERED.
- MySQL 8.0.46 only; no MariaDB runtime comparison yet.
- No application integration, all-domain CRUD, authentication flow, RBAC authorization, BP-001/WF-001 end-to-end test, production import or InfinityFree compatibility test.
- No data migration, seed data, or institutional master-data creation.
- Candidate schema remains NOT FROZEN / NOT EXECUTED for production.

## 8. Internal acceptance
P65-RB.03-12 is ACCEPTED / CLOSED for checksum-provenance assessment and isolated MySQL 8.0.46 DDL import/metadata/FK/UNIQUE smoke tests. The embedded checksum subject remains unresolved and is carried forward as an open finding. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN.