# CMS-006 — News and Announcements Publishing Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-006  
**Status:** IN PROGRESS — sole active CMS work item under GOV-010  
**Authority:** Internal technical implementation only; not university approval  
**Production approval:** NO

## 1. Objective

Extend the CMS-005 admin workspace and CMS Page service to manage NEWS and ANNOUNCEMENT content and provide safe public listing/detail pages. Reuse the existing PHP/IAM session, CSRF, exact-scope RBAC, DRAFT/PUBLISHED lifecycle, revision and audit foundations.

## 2. Bounded scope

Included:
- Explicit page types NEWS and ANNOUNCEMENT; no overloading GENERAL/SERVICE/PROFILE/FAQ.
- Optional bounded category metadata, revisioned alongside content.
- Permission-specific admin read/create/edit capabilities for each type; existing server-side publication permission remains mandatory.
- Admin navigation, type-specific list/search/status/category filters and draft editor.
- Draft create/edit, protected preview and distinct-actor publish.
- Public list/detail routes for news and announcements, with published-only and publication-window enforcement.
- Stable pagination/order, category filtering, empty states, generic errors and safe plain-text rendering.
- Responsive, keyboard-operable admin and public pages.
- Additive candidate migration, disposable MySQL integration, HTTP contracts, real-browser tests and clean fixed-htdocs package regression.

## 3. HTTP contracts

Admin (authenticated):
- GET /api/v1/cms/pages?type=NEWS|ANNOUNCEMENT&page=1&page_size=20&search=&status=&category=
- GET /api/v1/cms/pages/{id}
- POST /api/v1/cms/pages
- PUT /api/v1/cms/pages/{id}
- GET /api/v1/cms/pages/{id}/preview
- POST /api/v1/cms/pages/{id}/publish

Public (unauthenticated):
- GET /api/v1/public/news?page=1&page_size=12&search=&category=
- GET /api/v1/public/news/{slug}
- GET /api/v1/public/announcements?page=1&page_size=12&search=&category=
- GET /api/v1/public/announcements/{slug}
- GET /news and GET /news/{slug}
- GET /announcements and GET /announcements/{slug}

Public queries must return only PUBLISHED records where published_at <= NOW() and valid_until is NULL or greater than NOW(). List ordering is published_at DESC, id DESC. Detail type must match its route.

## 4. Data and authorization

- Add nullable category VARCHAR(80) to cms_page and category_snapshot VARCHAR(80) to cms_content_revision.
- Migration must be safe to re-run on the candidate schema and must not execute in production.
- NEWS permissions: CMS_NEWS_READ, CMS_NEWS_CREATE, CMS_NEWS_EDIT.
- ANNOUNCEMENT permissions: CMS_ANNOUNCEMENT_READ, CMS_ANNOUNCEMENT_CREATE, CMS_ANNOUNCEMENT_EDIT.
- Existing CMS_PAGE_PREVIEW and CMS_PAGE_PUBLISH remain enforced for protected preview and publication.
- Every admin read/write must verify active assignment, exact permission and active scope server-side. Synthetic fixtures only; no role grants or real user provisioning.
- Existing author/publisher separation, CSRF and strict HTTPS Origin checks remain unchanged.

## 5. Explicit exclusions

Agenda/events, registration/RSVP, attendance, scholarships, achievements, organizations, media upload, galleries, rich text, HTML/Markdown authoring, review queue, approval/rejection, comments, scheduling/cron, archive/restore, user/role administration, official content, real student/staff data, production migration, hosting upload, DNS/SSL and deployment.

## 6. Acceptance criteria

| ID | Criterion |
| --- | --- |
| AC-01 | NEWS and ANNOUNCEMENT types and category metadata validate and persist; revision snapshots preserve category. |
| AC-02 | Candidate migration is additive, re-runnable and verified on disposable MySQL. |
| AC-03 | Admin read/create/edit permissions are type-specific and enforced server-side with exact scope. |
| AC-04 | Admin list/detail/create/edit/preview/publish work with existing session, CSRF, Origin, audit and author/publisher separation. |
| AC-05 | Public list/detail APIs and HTML routes return only matching PUBLISHED content inside the publication window. |
| AC-06 | Search/category/status filters, bounded pagination and deterministic ordering work correctly. |
| AC-07 | Plain-text content and metadata are escaped; arbitrary HTML/Markdown is never interpreted. |
| AC-08 | Browser UI is responsive, keyboard-operable, labelled and preserves input after recoverable errors. |
| AC-09 | CMS-003/004/005, homepage, private-source boundary and clean-package regressions pass. |
| AC-10 | GitHub/Dropbox source, migration, tests, CI, package manifest, final report and MPR are archived and read back. |

## 7. Implementation gates

| Gate | Required evidence |
| --- | --- |
| G1 Model integrity | Migration re-run test, schema assertions, NEWS/ANNOUNCEMENT type and category validation. |
| G2 Auth continuity | Existing CMS-005 session and CSRF behavior; no bearer exposure. |
| G3 Authorization | Type-specific permission and exact active scope allow/deny tests. |
| G4 Lifecycle | DRAFT create/edit, protected preview and distinct-actor publish; invalid transitions denied. |
| G5 Public contracts | Published-only, matching type, expiry, category/search, pagination and stable ordering tests. |
| G6 Browser UX | Real Chromium admin type navigation/editor and public list/detail checks. |
| G7 Security/regression | XSS-safe output, URL restrictions, CMS-003/004/005 and homepage/private-boundary regressions. |
| G8 Archive/acceptance | GitHub/Dropbox read-back, checksums, CI evidence, MPR reconciliation; production approval remains NO. |

## 8. Production boundary

This is a synthetic technical candidate only. No production migration, role/user/permission seed, official content, real student/staff data, hosting upload or deployment is authorized. GitHub Pages auto-deployment remains disabled under GOV-CR-022.
