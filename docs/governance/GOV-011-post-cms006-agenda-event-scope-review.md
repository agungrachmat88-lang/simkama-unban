# GOV-011 — Post-CMS-006 Agenda and Event Scope/Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-011  
**Acceptance ID:** ACC-GOV-011  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — governance scope/dependency review only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-006 baseline and determine whether Agenda/Event Information Publishing can proceed as the next bounded CMS work item. Separate public information publishing from operational event registration, attendance and participant management. Do not implement CMS-007 in GOV-011.

**Decision:** Register CMS-007 — Agenda and Event Information Publishing Foundation — as the next eligible work item only after GOV-011 is accepted/closed. CMS-007 is limited to informational event records and public agenda presentation. It does not create event registration, RSVP, attendance, capacity, participant, payment or operational event workflows.

## 2. Baseline reviewed

| Baseline | Verified state | Review consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED — functional scope and content architecture | Requires agenda/event listing and detail; identifies operational event registration as a future module. |
| CMS-002 | ACCEPTED / CLOSED — public portal/admin UX | Defines PUB-04 event/agenda listing/detail; admin navigation includes Agenda; public times use Asia/Jakarta; registration action appears only for a valid public URL. |
| CMS-003 | ACCEPTED / CLOSED — CMS Page lifecycle | Reuse DRAFT/PUBLISHED, revision snapshots, audit, strict Origin/CSRF, separate-actor publish and exact-scope RBAC. |
| CMS-004 | ACCEPTED / CLOSED — safe public page rendering | Preserve existing /pages/{slug} route, security headers and private-source boundary. |
| CMS-005 | ACCEPTED / CLOSED — Admin Workspace | Reuse existing PHP/IAM session, capability bootstrap, admin shell, browser interaction patterns and package boundary. |
| CMS-006 | ACCEPTED / CLOSED — NEWS/ANNOUNCEMENT | Reuse category, type-specific permission patterns, public listing/detail approach and published-only contracts; do not change NEWS/ANNOUNCEMENT behavior. |
| GOV-010 | ACCEPTED / CLOSED | Explicitly deferred Agenda/Event to a separate GOV-011 review; CMS-007 is not registered until this review closes. |
| GOV-CR-022 | APPROVED / CLOSED | GitHub Pages automatic deployment remains disabled; no production deployment. |

## 3. Verified dependency findings

### 3.1 Content-model gap

The current CMS page model supports GENERAL, SERVICE, PROFILE, FAQ, NEWS and ANNOUNCEMENT. EVENT is not supported. CMS-006 adds category to cms_page and category_snapshot to cms_content_revision, but no event-specific date/time, venue, organizer or public registration-link fields exist.

**Finding:** EVENT must be an explicit immutable page type. Do not overload NEWS or ANNOUNCEMENT and do not infer event semantics from generic content fields.

### 3.2 Event-specific data and revision integrity

An event needs start/end date-time, venue or online-location display, organizer display, optional public registration URL and optional public contact display. These fields must be validated and versioned with the associated content revision.

**Recommended model for CMS-007:** retain cms_page as the lifecycle/content parent and add a one-to-one event-detail record keyed by page_id, plus an event metadata snapshot linked to the corresponding cms_content_revision. This isolates event-specific fields from NEWS/ANNOUNCEMENT and existing general pages. The implementation must verify current DDL, foreign-key conventions and transactional snapshot behavior before finalizing migration design.

Store and display event time consistently in Asia/Jakarta as required by CMS-002. Validate end time strictly after start time. A record is upcoming, ongoing or past by comparing start/end time; do not add redundant manually editable event status.

### 3.3 Lifecycle and authorization

Reuse the existing DRAFT/PUBLISHED lifecycle, separate-actor publication, audit trail, session bootstrap, CSRF and exact active assignment/permission/scope controls. Add an EVENT-specific permission family (READ, CREATE, EDIT, PREVIEW, PUBLISH) to the permission catalog through an idempotent migration. No role grants, institutional scope assignments or user provisioning are included.

The server must enforce the permission corresponding to EVENT for every admin list/detail/create/edit/preview/publish operation. Hiding navigation is not authorization.

### 3.4 Public information contracts

CMS-006 exposes NEWS and ANNOUNCEMENT public list/detail routes. No agenda route or event public query exists.

**Recommended public routes:** GET /agenda and GET /agenda/{slug}. The listing should provide upcoming/ongoing events ordered by event_start_at ascending, with a distinct past-event/archive view ordered by event_start_at descending. Pagination and search/category filters must be bounded and deterministic. Detail must enforce EVENT type, PUBLISHED status and publication window.

Render start/end time with Asia/Jakarta timezone labels. Render venue, organizer and optional public contact as escaped plain text. Render registration only as an outbound HTTPS link after strict URL validation; never create an in-app registration form or persist registrant information.

### 3.5 Operational event management separation

The CMS agenda is an informational publishing feature only. The following belong to a separately governed operational event module and are excluded:
- RSVP, registration submission, registration state, waitlists and participant lists.
- Capacity/quota, attendance, check-in, QR codes, certificates and post-event participant reports.
- Payments, ticketing, approval of event proposals, organizer accounts and internal task assignments.
- Calendar synchronization, recurring events, automated reminders, scheduled publication/cron and external integrations.
- Collection or processing of student personal data for event participation.

A public registration URL may link to an independently governed external form. SIMKAMA does not collect or validate the registrant's data in CMS-007.

### 3.6 Media and content safety

Event cover-image upload, gallery and media library are not prerequisites. CMS-007 should remain text-only and reuse the current safe HTML escaping/plain-text rendering pattern. No arbitrary HTML, embeds or file uploads. A later media work item requires separate scope, storage, privacy, licensing and package-boundary review.

### 3.7 Package and regression

The fixed-htdocs package currently includes CMS-006 private source and preserves the CMS-005 admin shell. CMS-007 must extend the package with the event module and candidate migration under the private source boundary, keep public routes reachable only through the controlled front controller, exclude tests/fixtures/credentials, and rerun CMS-003/004/005/006 regressions. GitHub Pages automatic deployment remains disabled.

## 4. CMS-007 approved candidate scope

**Work ID:** CMS-007  
**Title:** Agenda and Event Information Publishing Foundation  
**Status:** REGISTERED / NOT STARTED — gated by GOV-011 acceptance/closure  
**Outcome:** Manage and publish informational event records through the existing CMS workspace and display safe public agenda listing/detail pages.

Included:
1. Add immutable EVENT content type without changing NEWS/ANNOUNCEMENT behavior.
2. Add structured event start/end date-time, timezone (Asia/Jakarta), venue/online-location display, organizer display, optional validated HTTPS registration URL and optional public contact display.
3. Add event metadata revision snapshots transactionally linked to CMS content revisions.
4. Add type-specific EVENT permissions and permission-aware admin list/editor/preview/publish actions.
5. Reuse DRAFT/PUBLISHED lifecycle, audit, CSRF, strict Origin, exact-scope RBAC and distinct-actor publication.
6. Add public /agenda and /agenda/{slug} routes with published-only visibility, publication-window enforcement, upcoming/ongoing/past classification, deterministic sorting, bounded pagination and safe filtering.
7. Add keyboard-operable, responsive admin and public UI, accessible date/time labels and recoverable validation/error states.
8. Validate event chronology, timezone, venue/organizer length, contact display and HTTPS URL; reject malformed or unsafe data.
9. Add idempotent disposable-DB migration, HTTP/MySQL/Chromium tests and CMS-003/004/005/006 regression.
10. Integrate the fixed-htdocs package, clean fixture checks, SHA-256 manifest, CI evidence and GitHub/Dropbox archive/read-back.

## 5. Explicit exclusions

Operational event registration, RSVP, attendance, check-in, capacity/quota, participant management, payments/ticketing, certificates, organizer portal, event proposal approval, internal workflow, recurring events, calendar sync, notifications/reminders, cron/scheduled publication, media upload, gallery, rich text/HTML, user/role administration, production role grants, real student/staff data, production migration, hosting upload, DNS/SSL and deployment.

## 6. Mandatory CMS-007 implementation gates

| Gate | Required before CMS-007 acceptance |
| --- | --- |
| G1 — Model and migration | EVENT type immutable; event detail and revision snapshots consistent; migration idempotent and disposable-DB tested only. |
| G2 — Auth continuity | Reuse CMS-005 session/CSRF and revocation/multi-tab behavior; no bearer exposure. |
| G3 — Authorization | Exact active assignment, EVENT permission and scope on every admin operation; no UI-only authorization or role grants. |
| G4 — Lifecycle and audit | DRAFT/PUBLISHED only; distinct-actor publish; all event metadata changes snapshot/audit consistently. |
| G5 — Public agenda | Published-only list/detail, event chronology, upcoming/ongoing/past handling, deterministic pagination/order and generic errors. |
| G6 — UX/accessibility | Responsive, keyboard-operable, labelled admin/public screens; Asia/Jakarta display and preserved input after recoverable errors. |
| G7 — Security/privacy | Plain-text escaping, strict HTTPS registration URL, CSRF/Origin, generic errors, private-source denial and no registrant data. |
| G8 — Regression/package | CMS-003/004/005/006, existing pages/news/announcements, homepage, fixed-htdocs and clean-package regressions pass. |
| G9 — Evidence/archive | CI evidence, SHA-256 manifest, source/report archive and Dropbox/GitHub read-back verified. |
| G10 — Acceptance | MPR synchronized, 10/10 criteria PASS, explicit internal acceptance; production remains NO. |

## 7. GOV-011 acceptance matrix

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV11-01 | GitHub MPR current status and CMS-006 closure evidence reviewed | PASS | MPR section 23; CMS-006 final acceptance report and PR #17 |
| GOV11-02 | Dropbox MPR discrepancy identified and reconciled to CMS-006 CLOSED / GOV-011 active | PASS | Dropbox Paper MPR revision 240 read back |
| GOV11-03 | CMS-001 event requirements and CMS-002 PUB-04/admin UX reviewed | PASS | Accepted functional and UX specifications |
| GOV11-04 | CMS-003/004/005/006 content model, lifecycle, routes and RBAC dependencies reviewed | PASS | Current CMSPageService, CMS-006 public controller, migration, front controller and package builder |
| GOV11-05 | EVENT model gap and revision/audit dependency identified | PASS | CMS-003 service supports six types only; CMS-006 migration has category only |
| GOV11-06 | Public agenda route and time-ordering requirements bounded | PASS | CMS-002 PUB-04 and current CMS-006 route patterns |
| GOV11-07 | Informational agenda separated from operational registration/attendance | PASS | CMS-001 future operational-module boundary and GOV-010 deferral |
| GOV11-08 | Security, privacy, accessibility and package gates defined | PASS | G1–G10 and explicit exclusions |
| GOV11-09 | CMS-007 scope bounded and prior accepted work not reopened | PASS | Section 4/5; regression-only reuse of prior modules |
| GOV11-10 | GitHub/Dropbox governance artifacts and MPR records archived/read back | PASS | GitHub GOV-011 artifact read back; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABUg` revision 1 read back; GitHub MPR commit `a1d02a28330f017fe86fb2e037860d85d5dfb130` and Dropbox MPR revision 241 read back. |

## 8. Final decision

**GOV-011:** ACCEPTED / CLOSED — 10/10 review criteria PASS.  
**Next eligible work:** CMS-007 — Agenda and Event Information Publishing Foundation, REGISTERED / NOT STARTED after GOV-011 acceptance/closure.  
**CMS-007:** REGISTERED / NOT STARTED; implementation is the next separate work item and is not part of GOV-011.  
**Production approval:** NO. GOV-CR-022 remains in force and GitHub Pages automatic deployment remains disabled.

This governance review changes no application code and does not constitute formal university approval.
