# F02-P04 — Prestasi Mahasiswa: Public Disclosure and Verification Contract

**Project:** SIMKAMA UNBAN  
**Work ID:** F02-P04  
**Status:** IMPLEMENTATION IN PROGRESS  
**Branch:** `f02-public-pages-foundation`  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO  
**Cost boundary:** Repository and isolated CI only; no paid services, production migration, merge or deployment.

## 1. Objective and canonical source
Provide a public achievement directory and detail view backed by the existing canonical `mahasiswa_prestasi` table. Do not create a second achievement master table or duplicate achievement facts. The canonical record remains authoritative for achievement title, level, organizer and achievement date. Public disclosure metadata is additive and separate.

## 2. Public routes
- `GET /prestasi`: published public achievement directory with bounded search and pagination.
- `GET /prestasi/{public_slug}`: public detail by opaque public slug, never by student ID or internal achievement ID.
- Unknown, malformed, unapproved, withdrawn, expired or unavailable records return generic 404/not-available behavior.
- No public API exposes internal IDs, evidence document IDs, student identifiers, consent records, verifier IDs or approval references.

## 3. Required independent publication gates
A record is visible only if all conditions hold:
1. Canonical `mahasiswa_prestasi` row exists and `status_verifikasi='VERIFIED'`.
2. Evidence review metadata is `VERIFIED`, with verifier identity and timestamp recorded.
3. Disclosure consent is `APPROVED`, consent reference/version and timestamp recorded; consent approver is distinct from evidence verifier.
4. Publication is `PUBLISHED`, with publisher identity and timestamp.
5. `published_at <= UTC_TIMESTAMP()`.
6. `valid_until IS NULL OR valid_until > UTC_TIMESTAMP()`.
7. No revocation or withdrawal timestamp exists.
8. Public projection is limited to achievement title, level, organizer, date and optional approved non-identifying summary. Never join to student identity/profile, evidence storage, membership, case or academic tables.

Fail closed for missing metadata, invalid status, future publication, expired records, revoked consent, withdrawn publication, or conflicting reviewer/approver identities.

## 4. Additive disclosure metadata
Create `mahasiswa_prestasi_publication` with one-to-one FK to `mahasiswa_prestasi.id`, opaque unique `public_slug`, optional public summary, evidence review state and verifier/time, disclosure state and consent reference/version/approver/time, publication state and publisher/time, validity window and withdrawal timestamp. Enforce one metadata row per achievement and prohibit verifier=consent approver. Do not seed production records or assign IAM permissions.

## 5. Privacy and security
- No student name, NIM, email, phone, photo, student ID, evidence file, internal notes, verifier/approver identity, or document reference in public output.
- No raw evidence URL or downloadable evidence.
- Prepared statements, strict slug validation, bounded search (100 chars), page (max 10,000), page size (max 50), LIKE wildcard escaping, HTML escaping, GET-only.
- Generic 400/404/503 responses and restrictive security headers.
- No fake achievement data in application or production. Browser tests use synthetic fixtures isolated to CI.

## 6. UX contract
Directory includes populated, empty, no-result, invalid-input and unavailable states. Detail includes safe not-found behavior and does not reveal whether a private/ineligible achievement exists. Responsive desktop/tablet/mobile, semantic headings, labelled search, keyboard operability and no horizontal overflow are required.

## 7. Reuse and exclusions
Reuse canonical `mahasiswa_prestasi`; no duplicate achievement master, no new authenticated role, no role grant, no CMS authoring lifecycle duplication, no online application, no evidence downloads, no media gallery, no publication of personal identity. This work does not authorize production DDL, migration, merge, public deployment or institutional approval.

## 8. Acceptance gates
G1 canonical-source traceability; G2 route correctness; G3 independent evidence/consent/publication gates; G4 privacy and security; G5 UX states; G6 responsive/accessibility; G7 no duplicate master/IAM/lifecycle; G8 PHP/MySQL/browser/package and CMS regression; G9 evidence and acceptance record; G10 release/cost boundary.

## 9. Acceptance rule
F02-P04 may be marked FULL PASS / CLOSED only after source read-back, migration validation in disposable MySQL, positive and negative publication-gate tests, HTTP contract tests, Playwright desktop/tablet/mobile tests, package-boundary checks, same-head CMS/governance regression, evidence archive and final acceptance record. Real institutional records remain unpublished until authorized owners verify and approve them.
