# CMS-008 — Verification Record

**Work ID:** CMS-008  
**Status:** IMPLEMENTED CANDIDATE — automated validation pending  
**PR:** #19  
**Branch:** cms-008-scholarship-information  
**Current PR head:** e123717fca9cad753515a6cf55c898f5df782056  
**Production approval:** NO

## Scope

Informational scholarship publishing only: immutable SCHOLARSHIP type, provider and public summaries, optional opening/closing dates, official HTTPS source, mandatory last-verified date, protected admin lifecycle, public /beasiswa list/detail and derived opportunity state.

No scholarship records are seeded. No applicant data, application forms, uploads, screening, selection, recipients, disbursement, monitoring, appeals, production migration, role grants or deployment.

## Test plan

1. PHP syntax: scholarship service, HTTP controller, public controller, migration, auth controller, bootstrap and front controller.
2. HTTP contract: authenticated admin list/detail/preview, Origin/CSRF write protection, create/update/publish and public list/detail.
3. Disposable MySQL: migration idempotence, five permission codes/no role grants, exact-scope RBAC, provider/source/date validation, immutable type, DRAFT/PUBLISHED lifecycle, distinct-actor publication, revision snapshots, expiry, derived UPCOMING/OPEN/CLOSED/DATE_NOT_PUBLISHED states and public listing.
4. Chromium: scholarship-only permissions, navigation, responsive layout, editor fields, protected preview, safe text, publish confirmation, no browser storage tokens and keyboard accessibility.
5. Regression: CMS-003/004/005/006/007 HTTP, MySQL and browser contracts.
6. Fixed-htdocs: private scholarship runtime and migration included, tests/fixtures excluded, package and SHA-256 manifest generated.

## Current evidence

- PR #19 created; branch is the sole CMS-008 implementation.
- CMS-008 workflow is consolidated as .github/workflows/cms-008-scholarship-information.yml.
- No CI pass is recorded in this verification record until workflow jobs complete.
- No production migration, role grant, user provisioning or hosting deployment has been performed.

## Acceptance

CMS-008 remains NOT ACCEPTED until all G1–G10 gates pass, relevant regression checks pass, final package is independently inspected, GitHub and Dropbox records are archived/read back, and MPR is reconciled.
