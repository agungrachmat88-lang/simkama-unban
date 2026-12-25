# CMS-010 — Verification Record

**Work ID:** CMS-010 — Public Navigation Management Foundation  
**Merged commit:** `4ba0606bddfaac48136a255596cb8f6f27338112`  
**PR:** #21 — MERGED 25 December 2026  
**Post-merge CI:** `51726150230` — SUCCESS  
**Production approval:** NO

## Gate evidence

| Gate | Evidence | Result |
| --- | --- | --- |
| G1 — Schema provenance | Disposable MySQL 8.0 import of accepted RB03-17 baseline; 24/24 provenance checks PASS; existing navigation tables reused | PASS |
| G2 — Route integrity | Exact route allowlist; private, stale and nonexistent routes rejected | PASS |
| G3 — PAGE target integrity | Published CMS page, publication start/end window and canonical `/pages/{slug}` resolution verified | PASS |
| G4 — External target safety | HTTPS-only; explicit host allowlist (empty by default); credentials and unsafe schemes rejected | PASS |
| G5 — Hierarchy integrity | Root plus one child; same-navigation parent; duplicate sibling labels; self-parent/depth/cycle checks; deterministic ordering | PASS |
| G6 — Authorization and audit | Dedicated read/manage permissions; exact SYSTEM scope; session, CSRF, strict HTTPS Origin and audit; synthetic users only | PASS |
| G7 — Admin/public behavior | Admin create/edit, PAGE/ROUTE field state and read-only controls verified; public read endpoint returns safe labels/hrefs; static homepage fallback retained | PASS |
| G8 — Regression and package | CMS-003–CMS-009 contracts PASS; CMS-005 and CMS-010 Playwright PASS; fixed-htdocs package PASS; test harness excluded | PASS |
| G9 — Evidence and archive | Post-merge CI/artifact captured; three Dropbox source snapshots and final report read back | PASS |
| G10 — Governance acceptance | GitHub/Dropbox MPR synchronized and read back; internal acceptance recorded; production approval remains NO | PASS |

## Post-merge CI

GitHub Actions run `51726150230` completed SUCCESS with all four jobs SUCCESS:
- `php-contract`: PHP syntax and CMS-003–CMS-009 regression contracts PASS. Contract counts: CMS-003 7/7, CMS-004 13/13, CMS-005 19/19, CMS-006 8/8, CMS-007 14/14, CMS-008 14/14, CMS-009 12/12.
- `mysql-integration`: accepted RB03-17 baseline schema provenance 24/24; CMS-010 MySQL/HTTP integration 30/30.
- `browser`: CMS-005 Playwright 24/24; CMS-010 Playwright 11 assertions PASS.
- `fixed-htdocs-package`: build, clean-package verification and PHP lint PASS; package contains 79 files and excludes CMS-010 test harness.

## Package integrity

- Artifact: `simkama-unban-cms-010-fixed-htdocs-candidate`
- Artifact ID: `17825133864`
- Size: 303,494 bytes
- GitHub artifact SHA-256: `6c30093e8671a167fcde4fcef337d0c714fc469e994b3719fabb6e37d460a14e`
- Inner fixed-htdocs ZIP SHA-256: `b9198a439ed909adfb69bd9b0110abb7cada48a79ffe3eee9c18348659d27f5e`
- Retention expiry: 25 March 2027

## Dropbox source archive and read-back

- Part 1: `id:bGi8Yah1SZ0AAAAAAAABkQ`, revision 2 — five exact merged-main files.
- Part 2: `id:bGi8Yah1SZ0AAAAAAAABkw`, revision 2 — four exact merged-main files.
- Part 3: `id:bGi8Yah1SZ0AAAAAAAABlw`, revision 1 — five exact merged-main files.
- All 14 source/specification files were read back and their paths verified against the source snapshot.

## Scope and safety

No production schema changes, role grants, user provisioning, official navigation dataset, real student/staff data, production credentials, hosting upload or deployment occurred. The static homepage navigation remains the fallback; no unapproved institutional menu was published.

**Verification conclusion:** 10/10 gates PASS. Evidence supports internal technical acceptance under ACC-CMS-010. It is not formal university sign-off.
