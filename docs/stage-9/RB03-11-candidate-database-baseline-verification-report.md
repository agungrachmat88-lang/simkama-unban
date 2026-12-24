# P65-RB.03-11 — Candidate Database Baseline Package and Static Verification

Work ID: P65-RB.03-11
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — candidate packaging and static validation only; schema remains NOT FROZEN / NOT EXECUTED.
Provenance: Package NEWLY_RECONSTRUCTED; SQL VERIFIED_COPY of DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql from Library.

## 1. Identity boundary
This is not DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql, not the original P64 v1.2 source, not the original P65 v1.1 ZIP, and not database_lengkap.sql. The missing historical artifacts remain NOT RECOVERED. The SQL included is the distinct consolidated database design candidate v1.0, preserved without semantic changes and explicitly labelled VERIFIED_COPY.

## 2. Static SQL inventory
| Check | Actual | Result |
| --- | ---: | --- |
| CREATE TABLE | 56 | PASS |
| Columns | 415 | PASS |
| Primary keys | 56 | PASS |
| Foreign keys | 53 (52 ALTER + 1 inline) | PASS |
| Explicit CREATE INDEX statements | 86 | PASS |
| Inline table indexes | 4 | PASS |
| Executable CREATE DATABASE statements | 0 | PASS |
| Executable USE statements | 0 | PASS |
| Duplicate table names | 0 | PASS |
The validation record reports FK and index targets valid and no duplicate table/column names. These are static/documentary checks, not a MySQL/MariaDB runtime result.

## 3. Reconciliation finding — embedded checksum field
The copied validation JSON includes an untyped embedded field sha256=1aae84d597ecd6357aeefe92968f7c0643474408bbee72cc877cde105e98c802. The actual SHA-256 of the exact copied SQL file in this package is ae94c886c0c2285bafbf1efd802ca2ec7d633c7cc086b13b2a32df46ed368b47. The values do not match. The embedded field's subject is not identified in the source record, so it is preserved as UNRECONCILED and is not represented as the copied SQL checksum. The package manifest records the actual copied SQL hash separately. This discrepancy remains an open schema-evidence finding and prevents schema freeze.

## 4. Reproducible package build
- Workflow: RB03-11 candidate database baseline package v2.
- Successful run ID: 51568524134; run number 6.
- Successful job ID: 159381161437.
- Build commit: 198b42243bcf4c68b5b3dc4a4cf9cd5f5699db7f.
- GitHub Actions artifact ID: 17761195990; artifact digest sha256:fdc07870c1b5ac308f7f397aad5f6c59bc546255ed8f222bcfa364d35157e8a7; expiry 2027-03-24 (temporary, not durable archive).
- Package payload files: 6; ZIP entries: 7 including internal manifest.
- ZIP integrity: PASS; internal manifest equals external manifest; all 6 payload size/SHA-256 checks PASS.

## 5. Package checksums
- Candidate ZIP: SIMKAMA-UNBAN-RB03-11-candidate-db-baseline.zip; 22,310 bytes; SHA-256 b52e474f166707b8a2d61f7d9259af82e8d650d877a6784468b191e28db43b27.
- Manifest: SIMKAMA-UNBAN-RB03-11-manifest.json; 3,232 bytes; SHA-256 040270783b0bfe23e07f7566092b4b595bab6059d04f7ebee752d1d34fe2a875.
- Checksums file: SIMKAMA-UNBAN-RB03-11-checksums.txt; 216 bytes; SHA-256 c14bc83e8eb434d219c28d774feeadcb12ecd79c00aef96dbd17003798261896.
- CI artifact bundle: SIMKAMA-UNBAN-RB03-11-ci-artifact-bundle-v2.zip; 23,732 bytes; SHA-256 fdc07870c1b5ac308f7f397aad5f6c59bc546255ed8f222bcfa364d35157e8a7.

## 6. Dual archive and read-back
GitHub repository source, builder, workflow, exact manifest and checksum file are version-controlled. Dropbox canonical archive files:
- /SIMKAMA-UNBAN-RB03-11-candidate-db-baseline.zip — file ID id:bGi8Yah1SZ0AAAAAAAAAPA; 22,310 bytes.
- /SIMKAMA-UNBAN-RB03-11-manifest.json — file ID id:bGi8Yah1SZ0AAAAAAAAAPQ; 3,232 bytes.
- /SIMKAMA-UNBAN-RB03-11-checksums.txt — file ID id:bGi8Yah1SZ0AAAAAAAAAPg; 216 bytes.
- /SIMKAMA-UNBAN-RB03-11-ci-artifact-bundle-v2.zip — file ID id:bGi8Yah1SZ0AAAAAAAAAPw; 23,732 bytes.
Prior pre-reconciliation Dropbox copies were preserved under explicit -pre-reconciliation names; canonical files were then replaced with the corrected manifest/package. Dropbox server content_hash values were independently recomputed from local bytes and matched for all four canonical files (4/4).

## 7. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Provenance and original-artifact distinction | PASS |
| AC02 | SQL static inventory | PASS — 56 tables, 415 columns, 56 PK, 53 FK |
| AC03 | No executable CREATE DATABASE/USE | PASS — 0/0 |
| AC04 | Deterministic builder and CI package | PASS |
| AC05 | ZIP, manifest and per-file hashes | PASS — 6/6 files |
| AC06 | GitHub source, manifest and checksums archived | PASS |
| AC07 | Dropbox ZIP, manifest, checksums and CI bundle archived | PASS — 4/4 content_hash |
| AC08 | Known embedded checksum discrepancy explicitly recorded | PASS — unresolved, not hidden |
| AC09 | Runtime and production limitations stated accurately | PASS |

## 8. Explicit limitations and open gates
- No MySQL/MariaDB import or runtime validation was performed.
- No PDO MySQL integration, application integration, CRUD, migration, production deployment or data migration is claimed.
- Original Database Master v1.1 SQL and manifest remain NOT RECOVERED.
- Embedded validation checksum field subject remains UNRECONCILED.
- RB03-04 findings F01–F08, identity uniqueness, missing FK policy and IAM/institutional authority remain open.
- Legacy database_lengkap.sql remains excluded and must not be merged or substituted.
- No MacBook/local backup is claimed.

## 9. Internal acceptance
P65-RB.03-11 is ACCEPTED / CLOSED for preserving the verified consolidated v1.0 SQL copy, producing the provenance-labelled candidate package, static SQL inventory, reproducible build, SHA-256 manifest, ZIP integrity, and dual archive. The database candidate itself remains NOT FROZEN / NOT EXECUTED. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN.