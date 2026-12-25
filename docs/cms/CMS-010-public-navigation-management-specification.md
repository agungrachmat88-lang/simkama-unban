# CMS-010 — Public Navigation Management Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-010  
**Governance:** GOV-014 — ACCEPTED / CLOSED  
**Status:** ACCEPTED / CLOSED — implementation and validation complete  
**Authority:** Internal technical scope only; not formal university approval  
**Production approval:** NO

## 1. Objective

Deliver a bounded, secure admin and public runtime foundation for managing the primary public navigation. Reuse the reconstructed `cms_navigation` and `cms_navigation_item` tables after verifying the exact disposable database baseline. Preserve the current static public navigation as a fallback until an approved menu dataset exists.

This specification does not authorize implementation against production or publication of official institutional navigation content.

## 2. Current-state constraints

- The current public homepage `index.html` contains static navigation.
- The current front controller exposes public route families `/`, `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq` and canonical `/pages/{slug}`.
- `cms_navigation` and `cms_navigation_item` exist in the reconstructed RB03-15/RB03-17 candidate DDL, not as a claim of production schema.
- The legacy `CmsNavigationTargetPolicy` refers to `halaman_cms` and an outdated route allowlist. It is not wired into current runtime and must not be reused unchanged.
- Current IAM session, CSRF, Origin, exact-scope RBAC and audit foundations are reused. CMS_NAVIGATION_READ and CMS_NAVIGATION_MANAGE are exposed by session bootstrap and enforced server-side.

## 3. Functional scope

### 3.1 Navigation management

- Manage one primary public navigation identified by a stable `nav_code`.
- Read, create, update, reorder, show/hide and organize menu items.
- Support a bounded hierarchy with maximum depth 2 (root plus one child level).
- Enforce that parent and child belong to the same navigation.
- Reject self-parenting, descendant cycles, invalid parent references, duplicate/ambiguous item relationships and invalid ordering.
- Validate label length, UTF-8, target type, visibility and item count/depth bounds.
- Use transactions for multi-item reorder or hierarchy changes.
- Preserve a safe static fallback if no valid active navigation is available.

### 3.2 Target policy

Supported target types:

- **ROUTE:** exact allowlist only. Initial allowlist is derived from current public route inventory: `/`, `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq`. Do not allow API, authentication, identity-binding, admin or private endpoints. Legacy routes are denied unless separately verified and approved.
- **PAGE:** reference an existing `cms_page` record; target must be publicly eligible (published and inside its publication window) at render time. Never refer to legacy `halaman_cms`.
- **EXTERNAL:** HTTPS only, with a configurable explicit host allowlist. The default allowlist is empty. Reject userinfo/credentials, unsafe schemes, protocol-relative URLs, invalid hosts and unapproved domains.

Homepage fragment links are not standalone route records and are outside the first implementation unless separately proven necessary.

### 3.3 Public read model

- Provide a read-only public navigation contract at GET /api/v1/public/navigation for the primary navigation.
- Return only visible, validated menu items with public-safe label and resolved destination fields.
- Never return internal database IDs, actor IDs, audit metadata or permission details.
- Fail closed on invalid active menu or target data; retain the static fallback rather than render unsafe destinations.
- Escape all labels and text; use safe link attributes for external destinations.

### 3.4 Admin security and audit

- Define a dedicated minimal permission family: `CMS_NAVIGATION_READ` and `CMS_NAVIGATION_MANAGE` (or a finer-grained split only if required by implementation evidence).
- Enforce exact active assignment and scope server-side on every read and mutation.
- Reuse existing session, CSRF and strict Origin checks for writes.
- Record navigation mutations through the existing audit facility with actor, action, entity and safe change summary.
- Synthetic CI principals only; no production permission grants, role assignments or user provisioning.
- Do not treat hidden admin menu entries as authorization.

## 4. Data and migration boundary

- First verify the existing `cms_navigation` and `cms_navigation_item` tables against a clean disposable MySQL import of the accepted reconstructed baseline.
- Prefer reuse without new tables. If a required invariant cannot be represented safely, stop and submit a scoped change proposal; do not silently widen CMS-010.
- Any candidate migration must be additive, explicit, non-production and tested on disposable MySQL (and MariaDB if the project CI matrix supports it).
- Do not activate `cms_site_setting` or add site-wide settings/SEO fields.

## 5. Explicit exclusions

- SEO title/description/social metadata, canonical SEO settings, sitemap.xml, robots.txt or search-engine submission.
- General site settings, official logo/brand identity, contact information or social-account configuration.
- Organization/UKM, achievements, media/gallery, banners, FAQ authoring, news, events or scholarship changes.
- User/role administration, production role grants, production schema migration, production credentials, real student/staff data, hosting upload, DNS/SSL or deployment.
- Arbitrary external destinations, unverified institutional labels or invented menu content.

## 6. Acceptance gates

| Gate | Required evidence |
| --- | --- |
| G1 — Schema provenance | Existing navigation tables verified in a clean disposable MySQL import; no production DDL. |
| G2 — Route integrity | Current public allowlist; stale, private, nonexistent and malformed routes rejected. |
| G3 — Page target integrity | PAGE targets resolve only to eligible public `cms_page` records; no legacy `halaman_cms` dependency. |
| G4 — External target safety | HTTPS-only, explicit host allowlist, no credentials, unsafe schemes or protocol-relative destinations. |
| G5 — Hierarchy integrity | Same-navigation parent, no cycles, bounded depth and deterministic ordering. |
| G6 — Authorization and audit | Dedicated permissions, exact scope, server-side enforcement, CSRF/Origin and audit tests; zero role grants. |
| G7 — Admin/public behavior | Permission-aware admin management and safe read-only public navigation; static fallback preserved. |
| G8 — Regression and package | CMS-003–CMS-009 regressions pass; private-source package boundary and test exclusion pass. |
| G9 — Evidence and archive | CI, artifact checksums, GitHub/Dropbox source/report read-back pass. |
| G10 — Governance acceptance | Both MPR copies synchronized; internal acceptance only; production approval remains NO. |

## 7. Required implementation evidence

- Schema preflight and disposable DB runtime output.
- Route allowlist positive/negative contract tests.
- PAGE target publication-window tests.
- External URL validation tests.
- Parent/child cycle, cross-menu parent, depth and ordering tests.
- Permission, scope, session, CSRF, Origin and audit tests.
- Browser tests for keyboard, mobile, empty, fallback, permission-denied and recoverable-error states.
- CMS-003–CMS-009 regression results.
- Fixed-htdocs package manifest and explicit proof that tests/fixtures are excluded.
- GitHub Actions run, artifact and checksums; GitHub/Dropbox source and report read-back.

## 8. Work control and production boundary

CMS-010 was implemented in PR #21 and merged to main as 4ba0606bddfaac48136a255596cb8f6f27338112. Its implementation and acceptance evidence are recorded in docs/cms/CMS-010-final-acceptance-report.md. No CMS-011 or parallel CMS item is registered.

The implementation remains an isolated technical candidate. No official navigation dataset, production role grants, production migration, production credentials, real student/staff data, hosting upload or deployment is authorized.

**Production approval: NO.**

## 9. Final implementation and acceptance evidence

- PR #21 merged to main: 4ba0606bddfaac48136a255596cb8f6f27338112.
- Post-merge workflow run 51726150230: SUCCESS; PHP contracts, disposable MySQL, Playwright browser and fixed-htdocs package jobs all PASS.
- Exact RB03-17 candidate schema import verified on disposable MySQL 8.0.46: 65 tables, 492 columns, 73 foreign keys and 169 secondary indexes; baseline verification PASS.
- CMS-010 MySQL/HTTP integration: 30/30 assertions PASS.
- CMS-010 Playwright admin: 11 assertions PASS; CMS-005 browser regression: 24/24 PASS.
- CMS-003–CMS-009 HTTP regression contracts: 7/7, 13/13, 19/19, 8/8, 14/14, 14/14 and 12/12 PASS respectively.
- Fixed-htdocs artifact 17825133864, 303,494 bytes, outer SHA-256 6c30093e8671a167fcde4fcef337d0c714fc469e994b3719fabb6e37d460a14e; inner package SHA-256 b9198a439ed909adfb69bd9b0110abb7cada48a79ffe3eee9c18348659d27f5e. Runtime source included; CMS-010 tests and disposable fixtures excluded.
- Dropbox merged source snapshot: id:bGi8Yah1SZ0AAAAAAAABiw revision 2.

**Final decision:** ACC-CMS-010 ACCEPTED / CLOSED — 10/10 acceptance gates PASS. Internal technical acceptance only; no institutional or production approval is implied.
