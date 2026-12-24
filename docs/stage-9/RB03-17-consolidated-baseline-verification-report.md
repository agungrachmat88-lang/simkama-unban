# P65-RB.03-17 — Consolidated Reconstructed Baseline Verification and Acceptance Report

Work ID: P65-RB.03-17
Change Request: GOV-CR-003
Version: 1.0
Date: 2026-12-24
Provenance: NEWLY_RECONSTRUCTED
Release: SIMKAMA-DB-CANDIDATE-RB03-17 v1.0.0
Decision: ACCEPTED / CLOSED — candidate baseline and disposable dual-engine clean-import scope only. NOT production approved.

## 1. Executive result

The consolidated reconstructed database candidate imported successfully into clean disposable schemas on MySQL 8.0.46 and MariaDB 10.11.20. All 24 assertions passed on each engine. Both CI matrix jobs, checksum generation, and evidence upload completed successfully in GitHub Actions run 51583417757.

This is a new replacement candidate assembled from exact archived reconstructed source components. It is not the missing original P64 v1.2 source, P65 v1.1 package, or Database Master v1.1 SQL.

## 2. Provenance and source lineage

| Order | Source component | Git blob | SHA-256 |
| --- | --- | --- | --- |
| 1 | reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql | 987b94bdf07a18ebf313663b007d5a43207c0c00 | ae94c886c0c2285bafbf1efd802ca2ec7d633c7cc086b13b2a32df46ed368b47 |
| 2 | reconstruction/rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql | 448310bfa73303d5d60e7834d1ebaeaa3c09ea9e | 22baf33376970d6cab3ffc994f8911fefe37dbeeaf760cfd63df14d5b00b6ae3 |
| 3 | reconstruction/rb03-15/migrations/RB03-15-IDENTITY-CMS-DELTA.sql | 1286feb92998a5523f8ffe74fa3ebbe2a12baf1f | 698fa373502174218cfffb8bb03f7dac677bef8ce024cbcb697ea6324f75517c |
| 4 | reconstruction/rb03-16/migrations/RB03-16-IAM-SECURITY-DELTA.sql | 2d904c9d790e7fc40a786bac51206c7c18933bf4 | b2667d8f2cd37078de85e861ab9261c831571221a727cea60af964e9fb86b7ea |

Candidate SQL:
- GitHub: reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql
- Git blob: 499f4e30bc1dc684dad6d047510e4500c17d6c2a
- SHA-256: d1d250cd68e0ef0c7687d404d64c6ec2f4e8381341e5e97ac1178497fa7c496f
- Candidate UTF-8 bytes: 57,242

## 3. Dual-engine runtime results

| Metric | MySQL | MariaDB |
| --- | ---: | ---: |
| Exact version | 8.0.46 | 10.11.20-MariaDB-ubu2204 |
| Base tables | 65 | 65 |
| Columns | 492 | 492 |
| Foreign keys | 73 | 73 |
| Secondary indexes | 169 | 169 |
| Assertions | 24/24 PASS | 24/24 PASS |
| Failed assertions | 0 | 0 |

The 24 assertions verify schema counts, 16 required core tables spanning identity, IAM, CMS, workflow and student-domain data, the canonical username unique index, the RB03-14 workflow actor foreign key, the RB03-16 CSRF hash column, and the login-throttle table.

## 4. CI and durable evidence

GitHub Actions:
- Run ID: 51583417757
- Tested commit: 5725eaa599db508daee257f7e84576b83f4c4f44
- Workflow: .github/workflows/rb03-17-consolidated-baseline.yml

MySQL:
- Actions artifact ID: 17766267822
- ZIP SHA-256: 30ba7ea1b8834ca39c057643fd2d19e5218e8e99069d64bc9e369e3e2a09739a
- Runtime JSON SHA-256: 51cf1100c407bda23ccbc2b8502705b4a2e2a0ca5ec1cff9a42672c7871fbdcf
- Dropbox ZIP: id:bGi8Yah1SZ0AAAAAAAAAdA
- Dropbox JSON: id:bGi8Yah1SZ0AAAAAAAAAdg
- Dropbox SHA-256 list: id:bGi8Yah1SZ0AAAAAAAAAeA

MariaDB:
- Actions artifact ID: 17766498340
- ZIP SHA-256: 85a3f3a6d56ce213745382139425586a95213536dba16142ecd66ad61ec62f73
- Runtime JSON SHA-256: ddc170d6e5877a822941b9c5472833418d884a9b7287005aeaacebd70a2ff965
- Dropbox ZIP: id:bGi8Yah1SZ0AAAAAAAAAdQ
- Dropbox JSON: id:bGi8Yah1SZ0AAAAAAAAAdw
- Dropbox SHA-256 list: id:bGi8Yah1SZ0AAAAAAAAAeQ

## 5. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Exact source blob lineage recorded | PASS |
| AC02 | New provenance and release identity explicit | PASS |
| AC03 | Candidate and test assets archived in GitHub and Dropbox | PASS |
| AC04 | MySQL 8.0 clean import and checks | PASS |
| AC05 | MariaDB 10.11 clean import and checks | PASS |
| AC06 | 65/492/73/169 schema metrics on both engines | PASS |
| AC07 | Required tables and critical constraints exist | PASS |
| AC08 | Runtime JSON and source SHA-256 evidence retained | PASS |
| AC09 | GitHub/Dropbox MPR and parent plan reconciliation | PASS |
| AC10 | No production execution or institutional seed data | PASS |

Result: 10/10 acceptance criteria PASS.

## 6. Scope boundaries and external verification

- Candidate is NEWLY_RECONSTRUCTED, not an original historical artifact.
- Verification was performed only in disposable CI databases. No production database or InfinityFree hosting was accessed or changed.
- No institutional accounts, role assignments, permission grants, scopes, student data or official content were seeded.
- Official university facts, role authority, organizational scope and institutional master-data values remain PENDING_EXTERNAL_VERIFICATION by authorized university personnel.
- Production release is NOT AUTHORIZED by this acceptance.
- Historical readiness assessment RB03-05-GATE is preserved as a historical assessment; this work does not delete or rewrite that record.

## 7. Internal acceptance decision

P65-RB.03-17 is ACCEPTED / CLOSED for the consolidated reconstructed candidate package, provenance lineage, clean-import validation, schema checks and dual archive evidence. It does not approve production migration, and it does not assert institutional authority.

The next technical work item may use this candidate as its verified disposable baseline. University-owned master data and authority continue to be marked PENDING_EXTERNAL_VERIFICATION, not fabricated or represented as complete.

## 8. Archive locations

- GitHub candidate: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql
- GitHub test: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/reconstruction/rb03-17/tests/baseline_verification.php
- GitHub workflow: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/.github/workflows/rb03-17-consolidated-baseline.yml
- GitHub manifest: https://github.com/agungrachmat88-lang/simkama-unban/blob/main/release-packages/RB03-17/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0-manifest.json
- Dropbox design: id:bGi8Yah1SZ0AAAAAAAAAbg, revision 1
- Dropbox source snapshot: id:bGi8Yah1SZ0AAAAAAAAAcA, revision 3
- Dropbox evidence register: id:bGi8Yah1SZ0AAAAAAAAAcg, revision 1
- Dropbox report: id:bGi8Yah1SZ0AAAAAAAAAeg, revision 1
