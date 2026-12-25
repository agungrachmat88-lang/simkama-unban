**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-013  
**Acceptance ID:** ACC-GOV-013  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — governance scope/dependency review only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-008 baseline, GOV-012 decision, current page lifecycle, FAQ page-type handling, public route coverage, homepage navigation, RBAC, and fixed-htdocs integration. Select one next bounded CMS item without reopening accepted work or duplicating existing functionality.

**Decision:** Register **CMS-009 — FAQ Public Directory and Discovery Foundation** as the sole next eligible CMS implementation item, status REGISTERED / NOT STARTED after GOV-013 closure and MPR reconciliation. CMS-009 is limited to public discovery and presentation of already-supported FAQ page records. It must reuse the existing FAQ page type, CMS page lifecycle, publication controls, and canonical page detail route. It must not create a second FAQ authoring lifecycle or a new FAQ data model.

Public contact information is **not** included in CMS-009. It remains deferred until the university identifies an authorized content owner and verifies approved public contact values and publication rules. This governance review implements no application code.

## 2. Baseline reviewed

| Baseline | Verified state | Review consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED — functional scope and content architecture | Establishes FAQ and public contact as public information; official unit names, contacts, and institutional copy require verification. |
| CMS-002 | ACCEPTED / CLOSED — public portal and admin UX | Defines FAQ in public navigation, FAQ preview on homepage, and FAQ administration under site presentation; contact data is configurable and must be approved. |
| CMS-003 | ACCEPTED / CLOSED — CMS page lifecycle | Existing FAQ page type, DRAFT/PUBLISHED lifecycle, revisions, audit, exact-scope RBAC, preview and distinct-actor publication can be reused. |
| CMS-004 | ACCEPTED / CLOSED — public page rendering | Existing `/pages/{slug}` safely renders published GENERAL/SERVICE/PROFILE/FAQ records and must remain canonical for FAQ detail. |
| CMS-005 | ACCEPTED / CLOSED — bounded admin workspace | Generic page list/editor includes an FAQ page-type option, but the accepted CMS-005 scope did not deliver a dedicated FAQ public directory. Reuse existing generic authoring; do not reopen CMS-005. |
| CMS-006 | ACCEPTED / CLOSED — NEWS/ANNOUNCEMENT | Public listing/search/pagination patterns are reusable, but NEWS/ANNOUNCEMENT semantics and behavior remain unchanged. |
| CMS-007 | ACCEPTED / CLOSED — EVENT information | Preserve event routes and behavior; no event or registration changes are needed for FAQ. |
| CMS-008 | ACCEPTED / CLOSED — SCHOLARSHIP information | Preserve scholarship routes and behavior; no scholarship or applicant workflow changes are needed for FAQ. |
| GOV-009–GOV-012 | ACCEPTED / CLOSED | Preserve one-work-item-at-a-time control and require a separate review before CMS-009 registration. |
| GOV-CR-022 | APPROVED / CLOSED | GitHub Pages automatic deployment remains disabled; no production deployment. |

## 3. Verified current-state findings

### 3.1 FAQ page type and authoring primitive already exist

- `reconstruction/cms-003/src/CmsPageService.php` allowlists `FAQ` in `PAGE_TYPES` and `PAGE_ONLY_TYPES`.
- FAQ uses the existing `CMS_PAGE_READ/CREATE/EDIT/PREVIEW/PUBLISH` permission family through the existing generic page authorization mapping. No separate CMS_FAQ permission family exists or is required for the proposed scope.
- Generic page validation already supports title, slug, summary, plain-text body, category, and optional validity end date.
- Generic admin page editor `admin.html` already exposes the FAQ page-type option. This is an existing primitive, not evidence that a dedicated FAQ directory has been delivered.
- FAQ type is immutable after page creation, and existing page revisions/audit/publication controls apply.

**Consequence:** CMS-009 must not create a new FAQ table, duplicate page lifecycle, new content type, or redundant permissions. It must use the existing `cms_page` records where `page_type='FAQ'`.

### 3.2 Public detail rendering exists; FAQ discovery does not

- `CmsPageService::publicBySlug()` includes FAQ in the published-only page-type allowlist and enforces publication start and expiry.
- `CmsPublicPageController` and the front controller expose the canonical HTML page detail at `/pages/{slug}`.
- The public front controller currently dispatches NEWS/ANNOUNCEMENT, EVENT, SCHOLARSHIP, and `/pages/{slug}`; it has no dedicated `/faq` route.
- The CMS Page HTTP controller exposes public single-page lookup but no FAQ-specific public listing contract.
- The homepage currently links to News, Announcements, Agenda, and Beasiswa but has no FAQ directory link or FAQ preview section.

**Consequence:** the concrete gap is a public FAQ directory and discoverability, not FAQ CRUD or page-detail rendering. CMS-009 should add a published-only FAQ listing and homepage/navigation entry while keeping `/pages/{slug}` as the sole canonical FAQ detail URL. Do not introduce `/faq/{slug}` as a duplicate detail URL.

### 3.3 Existing data model is sufficient for a bounded directory

The existing page fields are sufficient for a text-only FAQ directory:
- `title`: question.
- `summary`: optional short answer/teaser.
- `body`: full plain-text answer.
- `category`: optional public FAQ category.
- `slug`: stable detail reference.
- `status`, `published_at`, `valid_until`: publication eligibility.

The proposed FAQ listing can query existing rows, enforce `FAQ + PUBLISHED + published_at<=NOW() + (valid_until IS NULL OR valid_until>NOW())`, use bounded search/category filters and deterministic pagination/order. It must not reveal draft, expired, non-FAQ or private records.

**Consequence:** no schema migration is required for the approved CMS-009 scope. If implementation inspection reveals a genuinely missing field or constraint, stop and record a separate change-control decision; do not silently widen CMS-009.

### 3.4 Security and authorization

- Public FAQ directory is read-only and unauthenticated; it must return published FAQ records only.
- Admin authoring remains protected by existing server-side CMS_PAGE permissions, exact active assignment/scope, session, CSRF, strict Origin, audit and distinct-actor publish controls.
- Hiding a navigation link is not authorization.
- All FAQ question, summary, answer and category content remains plain text and must be escaped on output.
- Generic not-found/unavailable responses and current security headers/private-source boundaries must be preserved.
- Search parameters, page number, page size and category length must be bounded and validated server-side.

**Consequence:** no new roles, permission codes, role grants, accounts, institutional scope assignments, or production access changes.

## 4. CMS-009 approved candidate scope

**Work ID:** CMS-009  
**Title:** FAQ Public Directory and Discovery Foundation  
**Status:** REGISTERED / NOT STARTED — gated by GOV-013 acceptance/closure  
**Outcome:** Provide a public, searchable, category-filterable FAQ directory using existing FAQ page records and the existing canonical public page renderer.

Included:
1. Add public HTML route `GET /faq` for the FAQ directory.
2. Add read-only JSON endpoint `GET /api/v1/public/faq` for bounded public FAQ list data.
3. Query only `page_type='FAQ'`, `status='PUBLISHED'`, currently published and non-expired records.
4. Support bounded search over question/title and optional summary, exact category filtering, deterministic ordering and pagination.
5. Display question/title, optional summary, category and publication metadata using escaped plain text.
6. Link each result to the existing canonical `/pages/{slug}` detail route; do not add duplicate FAQ detail URLs.
7. Add FAQ navigation and a homepage FAQ entry/preview only when eligible published records exist; hide empty sections rather than inventing content.
8. Reuse existing generic CMS FAQ authoring, page lifecycle, revision, audit, permission, preview and separate-actor publication. Do not add duplicate admin CRUD.
9. Preserve CMS-003 through CMS-008 routes, public output, admin behavior, homepage sections and fixed-htdocs private-source boundary.
10. Add HTTP, disposable-MySQL, browser, regression and clean-package tests; archive source/specification/evidence/report and reconcile both MPR copies before acceptance.

Recommended API response fields are limited to public data: `slug`, `title`, `summary`, `category`, `published_at`, and bounded pagination metadata. Do not expose internal IDs, actor IDs, revision IDs, author identity, audit fields, draft status or private scope details.

## 5. Explicit exclusions

- New FAQ tables, new content type, new FAQ-specific permission family or duplicate lifecycle.
- Duplicate FAQ detail route such as `/faq/{slug}`; `/pages/{slug}` remains canonical.
- Rich text, HTML/Markdown authoring, media upload, attachments, embeds, chatbot, AI-generated answers, ratings, comments or user-submitted questions.
- Public contact directory, phone numbers, email addresses, office hours, social accounts, maps or named contact persons until officially verified and approved.
- Automated scraping or copying of institutional/provider content; no invented FAQ answers or official policies.
- Operational ticketing/helpdesk, complaint/appeal workflow or student personal-data collection.
- User/role administration, institutional role grants, production migration, real student/staff data, hosting upload, DNS/SSL certification or deployment.

## 6. CMS-009 mandatory implementation gates

| Gate | Required before CMS-009 acceptance |
| --- | --- |
| G1 — Reuse/no duplication | FAQ uses existing FAQ page type and CMS lifecycle; no new table/type/permission family or duplicate authoring workflow. |
| G2 — Public visibility | Only FAQ + PUBLISHED + within publication window is returned; draft, expired and cross-type records are excluded. |
| G3 — Query safety | Search/category/pagination are bounded, validated, deterministic and injection-safe. |
| G4 — Canonical detail | FAQ list links to existing `/pages/{slug}`; no duplicate detail route or conflicting canonical URL. |
| G5 — Output safety | Question, summary, answer and category are escaped plain text; generic errors and security headers remain. |
| G6 — Homepage/navigation | FAQ link/preview appears only when appropriate; empty state is accessible and no placeholder content is fabricated. |
| G7 — Admin boundary | Existing CMS_PAGE permissions, session/CSRF/Origin/RBAC/audit/SoD remain authoritative; no new role grants or provisioning. |
| G8 — Regression/package | CMS-003 through CMS-008 regressions, existing homepage/routes and fixed-htdocs clean-package/private-boundary checks pass. |
| G9 — Evidence/archive | CI results, source snapshot, package manifest/checksums, final report and GitHub/Dropbox read-back are verified. |
| G10 — Acceptance/governance | MPR is synchronized; all gates PASS; internal acceptance is explicit; production approval remains NO. |

## 7. Deferred candidates and dependencies

| Candidate | Disposition | Required before a later review |
| --- | --- | --- |
| Public contact information | DEFER — not bundled with CMS-009 | Authorized content owner, verified official public email/phone/address/office hours, approved labels and privacy/publication rules. |
| Organization / UKM directory | DEFER | Authoritative organization register, current active/inactive status, approved public fields, content owner and update process. |
| Achievement showcase | DEFER | Authoritative verification source, identity/privacy approval, consent/public-display rules and private-evidence boundary. |
| Media library / gallery | DEFER | Separate storage/security design, MIME/content validation, size limits, malware handling, licensing/credit, privacy, orphan-reference and package-boundary tests. |
| Navigation / SEO manager | DEFER | Stable canonical route inventory, allowlist, metadata policy, broken-link/loop checks and settings authority. |

CMS-009 does not activate any deferred item. No CMS-010 or other work item is registered by this review.

## 8. GOV-013 acceptance matrix

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV13-01 | CMS-001–CMS-008, GOV-012 and current MPR recovered and reviewed | PASS | GitHub specifications, final acceptance reports, GOV-012 and MPR read-back |
| GOV13-02 | Existing FAQ type, lifecycle and admin authoring capability identified | PASS | CMS-003 CmsPageService PAGE_TYPES/PAGE_ONLY_TYPES, permission mapping, CMS-005 admin.html |
| GOV13-03 | Existing public FAQ detail route and publication guards verified | PASS | CMS-003 publicBySlug and CMS-004 public renderer /pages/{slug} |
| GOV13-04 | Missing public FAQ listing and homepage discoverability confirmed | PASS | Public front-controller route inventory and index.html inspection |
| GOV13-05 | Existing data fields sufficient for FAQ listing; no duplicate schema needed | PASS | cms_page title/summary/body/category/slug/status/publication fields and CMS service validation |
| GOV13-06 | FAQ-only scope, API/HTML routes, filters and canonical detail behavior bounded | PASS | GOV-013 section 4 |
| GOV13-07 | RBAC, privacy, output safety, publication-window and error boundaries defined | PASS | GOV-013 sections 3 and 6 |
| GOV13-08 | Public contact and other candidate modules explicitly deferred | PASS | GOV-013 section 7 |
| GOV13-09 | CMS-003–CMS-008 regression, package and archive dependencies defined | PASS | GOV-013 sections 4 and 6 |
| GOV13-10 | One next work item registered; no parallel work or production approval | PASS | CMS-009 registered as sole next item only after GOV-013 closure; production remains NO |

## 9. Final decision

### GOV-013: ACCEPTED / CLOSED — 10/10 review criteria PASS.

**Next eligible work:** CMS-009 — FAQ Public Directory and Discovery Foundation, REGISTERED / NOT STARTED, subject to GOV-013 acceptance and MPR reconciliation. CMS-009 is limited to a public FAQ directory and discovery over existing FAQ page records. No new FAQ data model, permission family, or admin authoring lifecycle is authorized.

**Public contact information:** DEFERRED until verified official values and an authorized content owner are provided. No institutional contacts or FAQ answers are fabricated.

**Production approval:** NO. GOV-CR-022 remains in force and automatic GitHub Pages deployment remains disabled.

This governance review changes no application code and is not formal university approval.
