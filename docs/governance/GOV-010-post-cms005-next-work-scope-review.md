# GOV-010 — Post-CMS-005 Next-Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-010  
**Acceptance ID:** ACC-GOV-010  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — scope and dependency review only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-005 scope, current CMS data model and lifecycle, admin workspace, public rendering, RBAC and fixed-htdocs package. Select and bound the next CMS work item without reopening accepted work or treating unimplemented features as available.

**Decision:** Register **CMS-006 — News and Announcements Publishing Foundation** as the next eligible implementation item. CMS-006 is REGISTERED / NOT STARTED only after GOV-010 acceptance/closure. No implementation is included in GOV-010.

## 2. Baseline reviewed

| Baseline | Verified state | Review consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED — functional scope/content architecture | Retain as functional boundary. |
| CMS-002 | ACCEPTED / CLOSED — public portal and admin UX specification | Existing admin UX is implemented only within CMS Pages; no news/announcement experience is included. |
| CMS-003 | ACCEPTED / CLOSED — CMS Page DRAFT/PUBLISHED lifecycle; separate-actor publish; audit and revision snapshots | Reuse only where semantics fit; do not imply review queue, schedule, archive or moderation. |
| CMS-004 | ACCEPTED / CLOSED — public /pages/{slug} rendering | Provides safe page detail rendering but no public content-stream listing/filter endpoints. |
| CMS-005 | ACCEPTED / CLOSED — admin CMS Pages workspace; 10/10 criteria PASS | Provides admin shell, auth/session, RBAC, dashboard, page list/detail, editor, preview and publish. Its content model supports GENERAL, SERVICE, PROFILE and FAQ only. |
| RB03-16/RB03-20 | ACCEPTED / CLOSED technical auth/session/RBAC foundation | Reuse exact active assignment, permission, scope, CSRF and audit controls; do not seed institutional roles. |
| GOV-CR-022 | APPROVED / CLOSED — GitHub Pages auto-deploy disabled | Continue to keep deployment disabled; no production action. |

## 3. Dependency findings

### 3.1 Content model

The current CMS Page service allowlists GENERAL, SERVICE, PROFILE, and FAQ. It does not support NEWS, ANNOUNCEMENT, or EVENT. CMS-006 must add explicit content-type support and bounded metadata for news and announcements without silently overloading existing page types.

Recommended initial model: reuse the existing cms_page lifecycle and revision/audit infrastructure for NEWS and ANNOUNCEMENT, with a bounded category/label field and optional publication expiry. The implementation must verify whether existing columns and schema can safely support the additional metadata; any additive migration must be documented and tested in disposable databases only. Do not run a production migration.

### 3.2 Public content streams

CMS-004 supports a safe single-page route /pages/{slug}. It does not provide public listing/filter endpoints for news or announcements. CMS-006 needs separate read-only public listing and detail contracts with published-only visibility, publication-window checks, stable pagination, category filters, and generic 404/503 behavior. Preserve the static homepage and existing /pages/{slug} route.

### 3.3 Admin authoring and permissions

CMS-005 already provides the admin shell and secure PHP/IAM session. CMS-006 should extend the workspace with News and Announcements navigation and type-specific forms, reusing the existing session bootstrap and CSRF controls. New permission codes must be added to the catalog and checked server-side against active role assignment and exact scope. No role grants, account creation, staff provisioning or institutional scope assignments are included.

### 3.4 Lifecycle and moderation

The supported lifecycle remains DRAFT and PUBLISHED with distinct-actor publication. CMS-006 may reuse that lifecycle for news and announcements. It must not introduce SUBMITTED, IN_REVIEW, APPROVED, REJECTED, reviewer queues, comments, scheduled publication or cron unless a later governance review explicitly authorizes them.

### 3.5 Agenda separation

Agenda/event records require event-specific attributes (start/end time, venue/location, registration link, capacity/registration state and event status). Those semantics differ materially from news and announcements. Combining agenda into CMS-006 would widen the schema and acceptance surface and could imply registration/attendance functionality that does not exist.

**Decision:** Defer Agenda/Event Management to a separate future scope review. Do not register CMS-007 yet.

### 3.6 Media and external links

No image/file upload, media library, gallery or rich-text editor is needed for the first news/announcement slice. Content remains plain text. Optional external links, if included, must be validated as HTTPS URLs and rendered safely; no arbitrary HTML or embed code.

## 4. CMS-006 approved candidate scope

**Work ID:** CMS-006  
**Title:** News and Announcements Publishing Foundation  
**Status:** REGISTERED / NOT STARTED — gated by GOV-010 closure  
**Outcome:** Extend the CMS-005 admin workspace and CMS Page lifecycle to manage NEWS and ANNOUNCEMENT content and expose safe public listing/detail pages.

Included:
1. Add NEWS and ANNOUNCEMENT as explicit supported content types.
2. Admin navigation, bounded list/search/status/category filters and type-specific draft editor.
3. Draft create/edit, protected preview and distinct-actor publish using the existing session/CSRF/RBAC/audit controls.
4. Optional category/label and publication expiry metadata, with an additive disposable-tested schema change only if required.
5. Public news and announcement list/detail routes with published-only and publication-window enforcement.
6. Pagination, deterministic ordering, empty states and generic error behavior.
7. Safe plain-text rendering, URL validation for optional external links, and responsive/keyboard-operable UI.
8. CI tests for lifecycle, permissions, public filtering, pagination, expiry, CSRF, XSS-safe rendering, and CMS-003/004/005 regressions.
9. Fixed-htdocs package integration, private-source boundary and clean-fixture checks.
10. GitHub/Dropbox source, report, manifest, CI evidence and MPR read-back before acceptance.

## 5. Explicit exclusions

Agenda/event management, registration/RSVP, attendance, capacity management, calendars, recurring events, scheduling/cron, review queue, approval/rejection, comments, media uploads, galleries, rich text, HTML/Markdown authoring, user/role administration, official role provisioning, real student/staff data, production migration, hosting upload, DNS/SSL and deployment.

## 6. Mandatory implementation gates for CMS-006

| Gate | Required before CMS-006 acceptance |
| --- | --- |
| G1 — Model integrity | NEWS/ANNOUNCEMENT types and metadata validated; additive migration is idempotent and disposable-DB tested; no production execution. |
| G2 — Auth continuity | Reuse CMS-005 session and CSRF protections; no bearer exposure; multi-tab/revocation behavior preserved. |
| G3 — Authorization | Every admin read/write uses exact active assignment, permission and scope; no UI-only authorization or production role grants. |
| G4 — Lifecycle | Draft/edit/preview/publish reuse DRAFT/PUBLISHED and separate-actor publication; unsupported review/schedule states are absent. |
| G5 — Public contracts | Published-only list/detail, expiry, category filters, pagination, stable ordering and generic errors are tested. |
| G6 — Browser UX | News/announcement admin and public pages are keyboard-operable, responsive, labelled, and preserve data after recoverable errors. |
| G7 — Security | Plain-text rendering, output escaping, HTTPS external URL validation, CSRF/Origin, authorization and private-source denial pass. |
| G8 — Regression/package | CMS-003/004/005, homepage, existing page routes, fixed-htdocs and clean-package regressions pass. |
| G9 — Evidence | CI runs, package SHA-256 manifest, source snapshot and reports are archived and read back in GitHub/Dropbox. |
| G10 — Acceptance | All evidence is reconciled in the MPR; internal acceptance is explicit; production remains NO. |

## 7. Acceptance matrix

| ID | Criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV10-01 | CMS-001–CMS-005 accepted scope and MPR current position reviewed | PASS | GitHub specs/reports and Dropbox MPR read-back |
| GOV10-02 | Current page types and lifecycle limitations identified | PASS | CmsPageService page type allowlist and CMS-003 lifecycle reviewed |
| GOV10-03 | CMS-005 admin/session/RBAC dependencies reviewed | PASS | CMS-005 final report, RB03 auth/session and role permission controls reviewed |
| GOV10-04 | Public listing/detail gap identified beyond CMS-004 single-page rendering | PASS | CMS-004 controller and public front-controller routes reviewed |
| GOV10-05 | Agenda/event complexity separated from news/announcement scope | PASS | Event-specific data/registration requirements explicitly deferred |
| GOV10-06 | CMS-006 scope is bounded and does not reopen prior work | PASS | Section 4 scope and section 5 exclusions |
| GOV10-07 | CMS-006 security, RBAC, lifecycle and public-rendering gates defined | PASS | G1–G8 |
| GOV10-08 | Production and institutional authority boundaries preserved | PASS | No production migration, user/role grants, real data or deployment |
| GOV10-09 | CMS-007 and later work are not prematurely registered | PASS | Agenda deferred; no CMS-007 registration |
| GOV10-10 | GitHub/Dropbox governance artifact and MPR records archived/read back | PASS | GitHub and Dropbox GOV-010 report plus MPR read-back |

## 8. Final decision

**GOV-010:** ACCEPTED / CLOSED — 10/10 review criteria PASS.  
**Next eligible work:** CMS-006 — News and Announcements Publishing Foundation, REGISTERED / NOT STARTED.  
**CMS-007:** NOT REGISTERED; Agenda/Event Management requires a separate scope review.  
**Production approval:** NO. GOV-CR-022 remains in force and GitHub Pages auto-deployment remains disabled.

This governance review changes no application code and does not constitute formal university approval.
