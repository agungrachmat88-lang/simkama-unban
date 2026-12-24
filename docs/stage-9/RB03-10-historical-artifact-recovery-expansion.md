# P65-RB.03-10 — Historical Artifact Recovery Expansion

Work ID: P65-RB.03-10
Parent: P65-RB.03
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — search and inventory scope only; original artifacts remain NOT RECOVERED.

## 1. Objective
Expand the prior exact-name recovery search across Dropbox, the available Project/Library file index, and all branches of the connected GitHub repository. This work does not recreate or rename any missing historical artifact.

## 2. Dropbox search evidence
Executed filename/content searches for Pekerjaan 64 v1.2, Pekerjaan 65 v1.1, DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql, P65 v1.1 ZIP, P64 v1.2 ZIP, MANIFEST.json, database_lengkap.sql, and related terms.
Exact and broad queries for the three missing originals returned zero results. Query P65 returned only the existing RB03/P65 audit, contract, plan, and report documents. A full recursive root listing returned 26 entries, no further pages, and no original P64/P65 ZIP or Database Master v1.1 SQL.

## 3. Project/Library search evidence
Searches across conversation and Library for the original P64 v1.2 source, P65 v1.1 package, exact Database Master v1.1 SQL, and manifest returned the previously archived P65-RB.01 reconciliation report and related design/audit references, but no original ZIP, source directory, SQL master file, or matching original manifest.
The recovered P65-RB.01 report records that the original P65 v1.1 ZIP and Database Master v1.1 SQL were available at the time of that earlier audit, and that the application source was present as an integrated directory. Those historical statements do not provide the bytes or checksum manifest now; the originals cannot be treated as recovered from the report alone.

## 4. GitHub repository inventory
Inspected recursive Git trees for main and feature/railway-private-php-runner-v1.2.
- main tree: 39 entries; no original P64/P65 source ZIP, Database Master v1.1 SQL, or legacy database_lengkap.sql found.
- feature/railway-private-php-runner-v1.2 tree: 59 entries; no original P64/P65 source ZIP, Database Master v1.1 SQL, or legacy database_lengkap.sql found.
- Found only the already registered P65-RB.01/RB.02/RB.03 documentation and RB03-07 package manifest among relevant path matches.

## 5. Recovery decision
| Artifact | Status | Decision |
| --- | --- | --- |
| Original P64 v1.2 source | NOT RECOVERED | Do not reconstruct under original identity; preserve NEWLY_RECONSTRUCTED label for RB03-03 source. |
| Original P65 v1.1 ZIP | NOT RECOVERED | Do not recreate 82-entry ZIP or claim original checksum. |
| DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql | NOT RECOVERED | Do not substitute DATA-KMH-056 v1.0, consolidated DB v1.0, static audit addendum v1.1, or database_lengkap.sql. |
| Original MANIFEST.json | NOT RECOVERED | No historical checksums can be inferred from audit narrative. |
| database_lengkap.sql | Not located in current repository/Dropbox scope; prior audit says legacy SQL existed | Keep as distinct legacy reference only; do not recreate or execute. |

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| AC01 | Dropbox exact and expanded searches executed | PASS — 8 queries and full root listing |
| AC02 | Project/Library search executed | PASS — conversation and Library scope |
| AC03 | GitHub main and feature branch trees inspected | PASS — 39 and 59 entries |
| AC04 | Provenance distinctions preserved | PASS |
| AC05 | No original artifact fabricated or substituted | PASS |
| AC06 | Search result and recovery decision documented | PASS |

## 7. Decision and next work
P65-RB.03-10 is ACCEPTED / CLOSED for the search and inventory scope. The original P64/P65/Database Master artifacts remain NOT RECOVERED. Parent P65-RB.03 remains IN PROGRESS / OPEN.
Next controlled work: P65-RB.03-11 — New Candidate Database Baseline Package from verified design evidence. It must be labeled NEWLY_RECONSTRUCTED / DERIVED_FROM_ACCEPTED_SPEC, keep legacy SQL separate, include complete manifest and static cross-reference validation, and remain NOT FROZEN / NOT EXECUTED until isolated MySQL/MariaDB runtime validation is available.