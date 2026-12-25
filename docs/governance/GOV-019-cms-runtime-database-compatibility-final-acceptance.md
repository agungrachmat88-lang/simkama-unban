# GOV-019 — SIMKAMA CMS Runtime and Database Compatibility Repair

**Work ID:** GOV-019  
**Status:** ACCEPTED / CLOSED — bounded Railway testing runtime repair  
**Environment:** Railway `testing`  
**Final deployment:** `58c5f6e0-3571-45c5-911b-40e99cc33823` — SUCCESS  
**Preview:** https://simkama-web-preview-testing.up.railway.app/  
**Production approval:** NO

## 1. Problem and root cause

The public CMS routes and Admin login backend returned HTTP 503. Source inspection and the live MySQL catalog established that the application was querying a reconstructed canonical schema whose table names did not exist in the active `simkama_test` schema. The active schema had 63 tables under a different naming model; the application expected the RB03-17 canonical schema and later CMS deltas. The PHP runtime also needed the `mbstring` extension used by CMS navigation.

This was a schema-contract and runtime-dependency mismatch, not a failure of the five individual page controllers.

## 2. Implemented correction

1. Preserved the existing `simkama_test` schema without altering, dropping, resetting, copying or renaming it.
2. Provisioned a separate testing schema, `simkama_canonical_test_20261225`, using the reconstructed RB03-17 candidate plus CMS-005/006/007/008 and RB03-18/21 testing deltas.
3. Applied 253 SQL statements and verified 75 base tables. Bundle SHA-256: `49f05ef1c593a7f9c72538be98b86506af8c73ea9703906a8edf2814dc88136b`.
4. Pointed the Railway testing application to the new canonical schema.
5. Added and build-asserted `mysqli`, `pdo_mysql` and `mbstring`; retained the runtime Oniguruma library required by mbstring.
6. Added safe backend diagnostic logging and PHP lint / SQL parser / clean-package checks.
7. Removed the one-time schema-bootstrap route and excluded its runner and SQL bundle from the deployed htdocs package after successful provisioning. The bootstrap token was emptied. The migration source remains in the repository for provenance and reproducibility.

## 3. Final runtime evidence

All checks below were executed against final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823`.

| Route / integration | Result | Evidence |
| --- | --- | --- |
| `/` | HTTP 200 | Railway verifier `5d502c68-a60c-4d8c-9fbc-6efc8fc4947a` |
| `/admin.html` | HTTP 200 | Railway verifier `1baaf113-14cb-4f46-bf7d-185d677fb61a` |
| `/news` | HTTP 200 | Railway verifier `336b944c-1d07-4b35-b30b-d79bea6acbed` |
| `/announcements` | HTTP 200 | Railway verifier `fe51528a-a9e0-47bf-bee8-dd3065eac04a` |
| `/agenda` | HTTP 200 | Railway verifier `ee3dddb4-8750-4f26-95ca-2b13c6319289` |
| `/beasiswa` | HTTP 200 | Railway verifier `60b4f564-4570-43ad-be05-b9a4139adf32` |
| `/faq` | HTTP 200 | Railway verifier `72f7dcc2-73f5-4d30-a38c-069a0a1f8cda` |
| `/api/v1/public/navigation` | HTTP 200; `{"items":[]}` | Railway verifier `9716a13a-2a1b-4368-81bc-c157e4a081c1` |
| Admin login API | HTTP 401 for a deliberately nonexistent test identity; no 5xx | Railway verifier `7828c2b5-6897-4f76-a98d-ab256fde927f` |

The Admin login form is reachable and the login backend successfully queries the canonical IAM schema, login-throttle and audit dependencies. A valid institutional account login was not claimed.

## 4. Database preservation and safety

- Final database catalog: `simkama_canonical_test_20261225` — 75 tables.
- Existing database catalog: `simkama_test` — 63 tables still present.
- Existing MySQL volume `9c2bfae2-c876-4595-97c5-8909a33de206` remains attached and was not deleted or reset.
- No production database was changed.
- The CMS migrations added 20 CMS permission-catalog entries; no role grants, users, role assignments, data scopes, student records or institutional records were seeded or copied.
- The new canonical schema is testing-only and is not approved for production.
- MySQL backup schedule remains unconfigured and should be addressed before any production migration.

## 5. Change and deployment records

- PR #27 — runtime/schema compatibility and guarded testing bootstrap — merged as `5e9efadd368df89d3e8c7152efc02d3d95aadf9c`.
- PR #28 — removal of bootstrap route from deployed package — merged as `a62c187fe80ec98034f948eae1de14814709a13c`.
- PR #29 — PHP runtime extension assertion — merged as `8951bf0f0e402c803f563d130979d169d9fbd2b6`.
- Final Railway deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` — SUCCESS.
- Bootstrap verifier `b2044065-ac84-4f4b-83c3-db6bf894bf85` — VERIFIED; 253 statements and 75 tables.
- Final route verifier set — 8/8 VERIFIED.
- Final authentication database integration verifier — VERIFIED.

## 6. Acceptance decision

**ACCEPTED / CLOSED** for the bounded work of repairing the Railway testing runtime, canonical database connectivity, public CMS route rendering, navigation API availability and login-backend database integration.

Explicit exclusions: provisioning a real Super Admin/Admin Kemahasiswaan account, importing institutional content or student data, production schema migration, production credentials, production hosting and production approval. The CMS pages currently return valid pages with empty content because no institutional content was seeded or migrated. The login API is database-connected, but a successful login with a real authorized account has not been tested.

CMS-011 remains the sole registered next CMS implementation item and remains NOT STARTED. This GOV-019 runtime repair does not authorize CMS-011 implementation or production deployment.
