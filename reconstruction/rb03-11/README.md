# RB03-11 — Candidate Database Baseline Package v1.0

Status: CANDIDATE / NOT FROZEN / NOT EXECUTED.
Provenance: PACKAGE = NEWLY_RECONSTRUCTED from verified existing design artifacts; SQL source = VERIFIED_COPY of Library file DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql.

## Critical identity boundary
This package is NOT the missing original DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql, NOT the original Database Master v1.1 manifest, and NOT the legacy database_lengkap.sql. It preserves the distinct consolidated database candidate v1.0 as a verified copy. It must never be renamed or represented as the historical v1.1 master.

## Included
- source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql — exact verified copy of the consolidated design-based SQL candidate.
- evidence/DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json — existing static validation record.
- evidence/DATA-KMH-056_v1.0_MIGRATION_SPEC.md — existing migration specification.
- The RB03-04 schema reconciliation design/report from GitHub.

## Static structure expected
- 56 CREATE TABLE definitions; 415 columns; 56 primary keys.
- 53 foreign keys: 52 ALTER TABLE constraints and one inline authentication-session FK.
- 86 explicit CREATE INDEX statements plus 4 inline table indexes.
- No executable CREATE DATABASE or USE statement.
- Validation record reports FK and index targets valid and no duplicate table/column names.

## Evidence reconciliation note
The validation JSON contains an embedded field sha256=1aae84d597ecd6357aeefe92968f7c0643474408bbee72cc877cde105e98c802. The exact SQL copy in this package has its own independently calculated SHA-256 in the package manifest. These values do not match; the embedded validation field has no explicit subject label and is therefore treated as an unreconciled historical checksum, not as the checksum of this copied SQL file. Do not silently overwrite or reinterpret it.

## Unresolved items / implementation gates
- Original Database Master v1.1 SQL and manifest remain NOT RECOVERED.
- DATA-KMH-056/consolidated v1.0 schema is not frozen; do not import into production.
- Missing FK references and identity uniqueness policies from RB03-04 remain open.
- No MySQL/MariaDB engine runtime, PDO MySQL integration, app integration, migration, or data migration is claimed.
- Institutional master data, roles, assignments, scope/delegation and authority remain unverified; no seed accounts or institutional data are fabricated.
- Legacy database_lengkap.sql is excluded and must remain separate.

## Safe use
Static parser and package-integrity checks only. Any future engine test must use a disposable empty database after schema review and must not touch production. This artifact is a candidate for controlled review, not a deployment release.

Build note: the reproducible package workflow uses the main-branch copies of the accepted RB03-04 design and verification reports.
