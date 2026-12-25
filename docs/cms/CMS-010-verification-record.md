# CMS-010 — Verification Record

**Work ID:** CMS-010  
**Candidate branch:** `cms-010-public-navigation`  
**Verified source commit:** `9a2321d207c0d125f76c78e3f6d95e0d6dd610c7`  
**CI run:** `51725966193` — SUCCESS  
**Verification date:** 25 December 2026  
**Production approval:** NO

## Gate evidence

| Gate | Evidence | Result |
| --- | --- | --- |
| G1 — Schema provenance | Disposable MySQL 8.0 import of accepted RB03-17 baseline; 24/24 schema provenance checks PASS; existing navigation tables reused; no production DDL | PASS |
| G2 — Route integrity | Exact route allowlist; private, stale and nonexistent routes rejected in service tests | PASS |
| G3 — PAGE target integrity | Published CMS page, publication start/end window and canonical `/pages/{slug}` resolution verified | PASS |
| G4 — External target safety | HTTPS-only; explicit host allowlist (empty by default); credentials and unsafe schemes rejected | PASS |
| G5 — Hierarchy integrity | Root plus one child; same-navigation parent; duplicate sibling labels; parent/cycle/depth checks; deterministic ordering | PASS |
| G6 — Authorization and audit | Dedicated read/manage permissions; exact SYSTEM scope; session, CSRF, strict HTTPS Origin and audit; synthetic users only | PASS |
| G7 — Admin/public behavior | Admin manager create/edit controls, PAGE/ROUTE field state and read-only user controls verified; public read endpoint returns safe labels/hrefs; static homepage fallback retained | PASS |
| G8 — Regression and package | CMS-003–CMS-009 HTTP contracts PASS; CMS-005 and CMS-010 Playwright PASS; fixed-htdocs package PASS; test harness excluded | PASS |
| G9 — Evidence and archive | CI/artifact evidence captured; GitHub/Dropbox source and report read-back pending final closure | PENDING |
| G10 — Governance acceptance | MPR update and dual read-back pending merge/archive | PENDING |

## CI details

GitHub Actions run `51725966193` completed SUCCESS with all four jobs SUCCESS:
- `php-contract`: PHP syntax and CMS-003–CMS-009 regression contracts PASS. Contract counts: CMS-003 7/7, CMS-004 13/13, CMS-005 19/19, CMS-006 8/8, CMS-007 14/14, CMS-008 14/14, CMS-009 12/12.
- `mysql-integration`: RB03-17 baseline schema provenance 24/24; CMS-010 MySQL/HTTP integration 30/30.
- `browser`: CMS-005 Playwright 24/24; CMS-010 Playwright 11 assertions PASS.
- `fixed-htdocs-package`: build, clean-package verification and PHP lint PASS; package contains 79 files and excludes CMS-010 test harness.

## Package integrity

- Artifact: `simkama-unban-cms-010-fixed-htdocs-candidate`
- Artifact ID: `17824927161`
- Size: 303,495 bytes
- GitHub artifact SHA-256: `90dd23a725532582ff9ddf59c6cdbf75f974789611eca1cd225894e38bcad331`
- Inner fixed-htdocs ZIP SHA-256: `e876cf71db538714fbd0123d7a68c70e4020e3682738e3a480dd7e764eacf6d0`
- Retention expiry: 25 March 2027

## Scope and safety

No production schema changes, role grants, user provisioning, official navigation dataset, real student/staff data, production credentials, hosting upload or deployment occurred. The public homepage's static navigation remains the fallback; no unapproved institutional menu is published.

**Verification conclusion:** G1–G8 PASS. G9–G10 remain open until PR merge, Dropbox archive/read-back and MPR reconciliation. This record is not itself final acceptance.
