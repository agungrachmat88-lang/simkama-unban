# CMS-007 — Verification Record

**Work ID:** CMS-007  
**Status:** ACCEPTED / CLOSED — G1–G10 PASS  
**PR:** #18 — merged to main  
**Merge commit:** 64a2cdabe925023425c4bf38e1474748ad2965b0  
**Validated PR head:** 5e48f49f9a390e47ae323d1b1bb136f1403b7dea  
**Production approval:** NO

## 1. Test plan and results

1. PHP syntax and HTTP contracts: PASS; CMS-007 HTTP contract 14/14.
2. Disposable MySQL: PASS; migration idempotence, five permission codes/no role grants, exact-scope RBAC, event chronology, HTTPS URL validation, immutable EVENT type, DRAFT/PUBLISHED lifecycle, separate-actor publication, revision snapshots, audit, expiry and upcoming/past queries.
3. Chromium: PASS; CMS-007 browser suite 21/21 assertions. Event-only permissions, navigation, responsive layout, editor fields, protected preview, inert plain text, publish confirmation, no local/session storage token persistence and keyboard accessibility verified.
4. CMS regressions: PASS; CMS-003/004/005/006 HTTP, MySQL and browser contracts.
5. Fixed-htdocs: PASS; private event runtime and migration included, test harness excluded, package and SHA-256 manifest generated.
6. Post-merge integration: PASS; fixed-htdocs Apache smoke, dual-engine E2E and supporting RB03 regressions on main.

## 2. PR CI evidence

- CMS-007 full regression run 51709486476 — SUCCESS: PHP contract, MySQL integration, Chromium and fixed-htdocs package.
- CMS-004 public rendering run 51709486512 — SUCCESS, including live Apache/MySQL HTTP integration.
- CMS-005 admin workspace run 51709486409 — SUCCESS.
- CMS-003 page management run 51709486416 — SUCCESS.
- CMS-007 HTTP contract 14/14 PASS; CMS-007 Chromium 21/21 PASS.
- CMS-005 HTTP 19/19, MySQL 25/25, Chromium 24/24 PASS.
- CMS-006 HTTP 8/8, MySQL integration PASS, Chromium 22/22 PASS.
- CMS-004 HTTP/rendering 13/13 and MySQL 7/7 PASS.
- CMS-003 MySQL lifecycle 18/18 PASS.

## 3. Post-merge evidence

- RB03-29 fixed-htdocs package run 51709655050 — SUCCESS.
- RB03-24 Apache public-root/front-controller smoke run 51709655110 — SUCCESS.
- RB03-31 integrated HTTP/database E2E run 51709655051 — SUCCESS on MySQL 8.0 and MariaDB 10.11.
- RB03-16 IAM/RBAC run 51709655137 — SUCCESS.
- RB03-15 identity/CMS persistence run 51709655077 — SUCCESS.
- RB03-20 authentication/session HTTP run 51709655114 — SUCCESS.
- RB03-19 HTTP boundary run 51709655090 — SUCCESS.
- RB03-22 binding API run 51709655036 — SUCCESS.
- RB03-28 integrated PHP bootstrap run 51709655117 — SUCCESS.
- RB03-17 consolidated database candidate run 51709655113 — SUCCESS.
- Remaining RB03-11/12/13/14/18/21/23 checks on merge commit — SUCCESS.
- GitHub Pages automatic deployment was skipped under GOV-CR-022.

## 4. Package evidence

- PR candidate artifact 17818641131; SHA-256 662b52977dcb6c97dcb7e3977d7d115af69891ab3f5153aa49041ab915ab8017.
- Post-merge artifact 17818866885; 125,194 bytes; outer artifact SHA-256 ddb0cf89fd9eb3c45bae2c3117a3cef572efb5d09e828143080f334a3feb5097.
- Independently downloaded inner fixed-htdocs ZIP: 143,306 bytes; SHA-256 7c1b2f6c39b788ad85187c7235d7bdb008990683007c0d3ded655e54be8dfe3.
- Inner manifest: 69/69 file hashes independently verified.
- CMS-007 runtime and migration present; CMS-007 test harness absent.
- No production package upload or deployment.

## 5. Archive and governance read-back

- GitHub implementation, specification, migration, front-controller integration, verification record and final acceptance report are merged to main.
- Dropbox Paper final acceptance report: id:bGi8Yah1SZ0AAAAAAAABVg.
- GitHub Master Project Register: project-governance/master-project-register.md.
- Dropbox Master Project Register: id:bGi8Yah1SZ0AAAAAAAAABw.
- GitHub and Dropbox MPR records reconciled and read back.
- No historical source artifacts are claimed as recovered.

## 6. Final acceptance

**ACC-CMS-007: ACCEPTED / CLOSED — 10/10 gates PASS.**  
CMS-007 is closed within the approved informational Agenda/Event scope. No production migration, role grant, account provisioning, real student/staff data handling, official event content, hosting upload or production deployment was performed. Production approval remains NO.
