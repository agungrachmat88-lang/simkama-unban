# RB03-04 — Laporan Verifikasi Rekonsiliasi Domain dan Database

Work ID: P65-RB.03-04
Parent: P65-RB.03 (IN PROGRESS)
Tanggal: 24 Desember 2026
Versi: 1.0
Status: ACCEPTED / CLOSED — reconciliation scope only
Klasifikasi: DERIVED_FROM_ACCEPTED_SPEC + VERIFIED_LIBRARY_ARTIFACTS

## 1. Hasil kerja
Rekonsiliasi domain dan database selesai pada tingkat desain. DDL kandidat DATA-KMH-056 v1.0, consolidated database v1.0, audit addendum v1.1, migration specification, legacy database_lengkap.sql, serta kontrak WF-001/BP-001 telah diperiksa secara statis.

## 2. Evidence inventory
| Ref / artefak | Pemeriksaan |
|---|---|
| turn526file0 — DATA-KMH-056 v1.0 DDL | 773 baris; 54 CREATE TABLE; 402 kolom terdeteksi; 52 FK; 86 CREATE INDEX; 54/54 deklarasi InnoDB |
| turn526file3 — consolidated DB v1.0 | 826 baris; 56 CREATE TABLE; 415 kolom terdeteksi; 53 FK termasuk 1 inline FK auth session; 86 CREATE INDEX |
| turn526file2 — static audit addendum v1.1 | 2 halaman; melaporkan 54 tabel, 402 kolom, 52 FK, 86 indeks; runtime engine tidak diuji |
| turn526file7 — migration spec | 50 baris; migration/rollback/retention/hosting safeguards dibaca |
| turn524file2 — database_lengkap.sql | 234 baris; 10 CREATE TABLE; 104 kolom terdeteksi; 6 INSERT statements |
| P65-RB.02 GitHub | blob 00256c0c0c59ff330dfd317531959e3ec4af4bf2; tabel kandidat Bab 7 dibandingkan ke DDL |
| P65-RB.01 GitHub/Dropbox | status Database Master v1.1 tidak ditemukan untuk read-back; database_lengkap legacy dibedakan |

Counts are static text-parser results, not database-engine metadata. Column detection counts column declaration lines matching supported type patterns; they are not a live INFORMATION_SCHEMA query. The 53 FK count in consolidated v1.0 includes 52 ALTER TABLE FKs plus one inline iam_auth_session.user_id FK. The 86 index figure is explicit CREATE INDEX statements and excludes inline primary/unique/key declarations.

## 3. Automated consistency comparisons
- Core table names: DATA-KMH-056 v1.0 and consolidated v1.0 have identical 54-table core; no base table removed.
- Consolidated additions: iam_auth_login_attempt, iam_auth_session.
- Column declarations: 402 → 415 (+13).
- FK declarations: 52 → 53 (+1 inline session-to-user relation).
- Explicit CREATE INDEX statements: 86 → 86.
- Active SQL statements: no executable CREATE DATABASE, USE, INSERT, or DROP found in the DATA-KMH-056 DDL after SQL comment removal.
- Legacy overlap: exact same table name detected only for mahasiswa_profil; semantic and column compatibility is not implied.
- The audit addendum SHA-256 is recorded as 4cb6c1dd92616e728225f9c217d39bf3ba8021d771726950586ca1c12bb48884; not independently recomputed because raw-byte materialization was not authorized for that Library file.

## 4. Key WF-001 mapping verification
All 13 candidate tables in P65-RB.02 are present in DATA-KMH-056 v1.0: mahasiswa_identitas, mahasiswa_profil, mahasiswa_status_akademik, mahasiswa_riwayat_akademik, ref_fakultas, ref_program_studi, ref_periode_akademik, iam_pengguna, iam_penugasan_peran, iam_cakupan_data, workflow_riwayat_status, workflow_keputusan, security_audit_log.

Important differences/gaps are documented in RB03-04 design report: period FK, actor-reference FKs, polymorphic reference validation, account uniqueness, institutional authority and Database Master v1.1 recovery.

## 5. Findings
- F01: Database Master v1.1 and its original manifest are not recovered/read-back verified.
- F02: no MySQL/MariaDB runtime validation; no PDO MySQL runtime claim.
- F03: candidate DDL lacks several period/actor reference FKs.
- F04: polymorphic references require allowlist and service-layer ownership/scope validation.
- F05: username/email/business uniqueness decisions remain conditional.
- F06: institutional authority and official master data remain unverified.
- F07: legacy schema is structurally and semantically different; ETL not authorized.
- F08: CMS persistence model needs more detail than the generic konten_informasi table.

## 6. Acceptance checklist
| ID | Result | Evidence |
|---|---|---|
| AC01–AC02 | PASS | Library search/read-back and provenance comparison |
| AC03–AC04 | PASS | Static inventory and table/FK/index set comparison |
| AC05–AC08 | PASS | Domain crosswalk, BP-001 13-table check, gap register |
| AC09–AC10 | PASS | No DDL/migration/seed/runtime/deployment actions |
| AC11 | PASS | Findings and decision controls recorded |
| AC12 | PASS | GitHub/Dropbox design and report read-back; GitHub/Dropbox MPR and parent plan reconciled |

## 7. Final disposition
Internal acceptance is limited to the domain/schema reconciliation report. It must not be interpreted as a frozen physical schema, successful MySQL import, valid production database, completed WF-001, or authorization to migrate legacy data. All F01–F08 remain explicitly registered for later controlled resolution.
