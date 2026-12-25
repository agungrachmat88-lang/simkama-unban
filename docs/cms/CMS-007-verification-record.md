# CMS-007 — Verification Record

**Work ID:** CMS-007  
**Status:** IMPLEMENTATION AND AUTOMATED REGRESSION PASS — final integration/merge and reconciliation pending  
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
- CMS-007 workflow run `51709038297` — SUCCESS: PHP contract, disposable MySQL integration, Chromium browser (CMS-005/006/007), and fixed-htdocs package all passed.
- Validated head: `1e45d0688803797fa3716b664baa663a1cf19a60`.
- CMS-003 cross-workflow run `51709038333` — SUCCESS; CMS-005 cross-workflow run `51709038310` — SUCCESS.
- Candidate package artifact `17817884544`, `simkama-unban-cms-007-agenda-event-candidate`, 246,765 bytes, SHA-256 `8a674d97d103c9c365762d8ce47abb2f63351336a5cbf1e23ef0bccbbfc224d0`, expires 25 March 2027.
- Dropbox Paper verification record `id:bGi8Yah1SZ0AAAAAAAABVA`, revision 1, created and read back. CMS-004 cross-workflow run `51709038331` was still in progress at this update.
- No production migration, role grant, user provisioning or hosting deployment has been performed.

## Acceptance

**Final acceptance:** CMS-007 ACCEPTED / CLOSED — G1–G10 PASS. GitHub and Dropbox archive/read-back and MPR synchronization are recorded in the final acceptance report. Production approval remains NO.
