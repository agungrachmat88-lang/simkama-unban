# CMS-007 — Verification Record

**Work ID:** CMS-007  
**Status:** ACCEPTED / CLOSED — all G1–G10 evidence gates PASS  
**PR:** #18  
**Branch:** cms-007-agenda-event-foundation  
**Production approval:** NO

## Test plan

1. PHP syntax: event service, API controller, public controller, auth controller, bootstrap and front controller.
2. HTTP contract: authenticated admin list/detail/preview, Origin/CSRF write protection, create/update/publish and public list/detail routes.
3. Disposable MySQL: idempotent migration, permission catalog without role grants, active assignment/scope enforcement, event chronology and HTTPS URL validation, immutable EVENT type, DRAFT/PUBLISHED lifecycle, separate-actor publication, revision snapshots, audit, expiry and upcoming/past queries.
4. Chromium: event-only permissions, navigation, responsive layout, editor fields, protected preview, inert plain text, publish confirmation, no local/session storage token persistence and keyboard accessibility.
5. Regression: CMS-003/004/005/006 HTTP, MySQL and browser contracts.
6. Fixed-htdocs: private event runtime and migration included, tests/fixtures excluded, package and SHA-256 manifest generated.

## Current evidence

- GitHub PR #18 merged to main as commit `64a2cdabe925023425c4bf38e1474748ad2965b0`.
- Latest integrated CMS-007 workflow run `51709486476`: all four jobs (PHP/HTTP, disposable MySQL, Chromium, fixed-htdocs package) SUCCESS.
- Regression workflows: CMS-003 run `51709486416` SUCCESS; CMS-005 run `51709486409` SUCCESS; CMS-004 run `51709486512` SUCCESS.
- CMS-007 HTTP contract 14/14 PASS; MySQL migration/lifecycle/RBAC/revision/expiry/public agenda integration PASS; Chromium 21/21 assertions PASS.
- CMS-003 HTTP 7/7 and MySQL 18/18 PASS; CMS-004 HTTP/rendering 13/13 and MySQL 7/7 PASS plus real Apache fixed-htdocs smoke PASS; CMS-005 HTTP 19/19, MySQL 25/25 and Chromium 24/24 PASS; CMS-006 HTTP 8/8, MySQL integration PASS and Chromium 22 assertions PASS.
- Workflow artifact `17818641131` is available through 25 March 2027. Artifact ZIP SHA-256 `662b52977dcb6c97dcb7e3977d7d115af69891ab3f5153aa49041ab915ab8017`; nested fixed-htdocs package SHA-256 `0db666b864aa3cd1403ecd21c04209b225cdb6b3f7476143cc307cb24bf8915e`. Manifest 69/69 hashes verified; public and private `.htaccess` files present; CMS-007 tests excluded from runtime package.
- GitHub source, specification, migration, front-controller integration, package and final report are on main. Dropbox Paper final acceptance report `id:bGi8Yah1SZ0AAAAAAAABVg` revision 1 is archived.
- No production migration, role grant, user provisioning, real student/staff data or hosting deployment has been performed.

## Acceptance

**Final acceptance:** CMS-007 ACCEPTED / CLOSED — G1–G10 PASS. GitHub and Dropbox report archives and MPR read-back are recorded. Production approval remains NO.
