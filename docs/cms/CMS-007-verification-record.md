# CMS-007 — Verification Record

**Work ID:** CMS-007  
**Status:** IMPLEMENTED CANDIDATE — automated validation pending  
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

- GitHub PR #18 created.
- CMS-007 implementation and tests are committed to branch cms-007-agenda-event-foundation.
- CI workflow definitions are present. No CI run or passing result has yet been confirmed in this record.
- No production migration, role grant, user provisioning or hosting deployment has been performed.

## Acceptance

CMS-007 remains NOT ACCEPTED until all G1–G10 gates pass, CI evidence is verified, fixed-htdocs package is validated, GitHub and Dropbox artifacts are archived and read back, and MPR is reconciled.
