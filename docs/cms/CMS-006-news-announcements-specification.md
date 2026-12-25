# CMS-006 — News and Announcements Publishing Foundation

**Work ID:** CMS-006  
**Status:** ACCEPTED / CLOSED — 10/10 acceptance criteria PASS  
**Governance authority:** GOV-010 ACCEPTED / CLOSED, 10/10  
**Scope:** News and Announcements only  
**Production approval:** NO

## 1. Objective

Extend the accepted CMS-005 admin workspace and CMS-003 DRAFT/PUBLISHED page lifecycle to author, manage and safely publish two distinct public content streams: NEWS and ANNOUNCEMENT. Provide public list/detail routes that expose only currently published records.

## 2. Content model

Reuse cms_page as the common content record, revision history and audit foundation. Add:
- NEWS and ANNOUNCEMENT page types.
- Optional category/label, maximum 80 Unicode characters.
- Existing title (200), slug (220), summary (500), body (100,000), valid_until and DRAFT/PUBLISHED lifecycle.
- category_snapshot in cms_content_revision so category edits are revision-audited.

Do not add event-specific fields, registration, media, rich text or schedule columns. The migration is additive and idempotent and must be tested only against disposable MySQL. It is not to be executed in production.

## 3. Admin scope

Extend admin.html and assets/admin.js/css with:
- News and Announcements navigation, each filtered to its content type.
- Type-specific list, bounded search, category/status filters and pagination.
- Draft creation/edit, protected preview and distinct-actor publish.
- Category input and clear type-specific status.
- Preserve CMS-005 Pages and Dashboard behavior without showing editorial records in the existing general Pages list.

Server-side permissions:
- NEWS: CMS_NEWS_READ, CMS_NEWS_CREATE, CMS_NEWS_EDIT, CMS_NEWS_PREVIEW, CMS_NEWS_PUBLISH.
- ANNOUNCEMENT: CMS_ANNOUNCEMENT_READ, CMS_ANNOUNCEMENT_CREATE, CMS_ANNOUNCEMENT_EDIT, CMS_ANNOUNCEMENT_PREVIEW, CMS_ANNOUNCEMENT_PUBLISH.

Permission catalog entries may be added by an idempotent migration. No role grants, user provisioning or institutional scope assignments are included. Every operation must use the existing active session, exact SYSTEM/SYSTEM/1 scope, CSRF and audit infrastructure.

## 4. Public scope

- GET /news and GET /news/{slug}.
- GET /announcements and GET /announcements/{slug}.
- Only NEWS/ANNOUNCEMENT records with status PUBLISHED, published_at <= NOW(), and valid_until NULL or > NOW() are visible.
- Stable order: published_at DESC, id DESC.
- Bounded pagination (default 10, max 50), optional category filter and bounded search.
- Detail route verifies both content type and slug.
- Generic 404/503 behavior; output-escaped HTML and plain-text body.
- Keep /pages/{slug} and static homepage behavior unchanged; add navigation links for News and Announcements.

## 5. Lifecycle and security

- DRAFT and PUBLISHED only; distinct-actor publish is mandatory.
- No SUBMITTED/IN_REVIEW/APPROVED/REJECTED, moderation queue, scheduled publication, cron, comments or approval workflow.
- CSRF and exact HTTPS Origin on writes; GET operations are authenticated and permission-gated for admin.
- Public routes never return drafts or expired content.
- Category and content text are validated; HTML is never interpreted. External URLs/media are out of scope.
- No client-side-only authorization. The server maps the persisted page_type to the corresponding permission family.

## 6. Migration

Create an idempotent SQL migration to add cms_page.category and cms_content_revision.category_snapshot if absent, and seed the ten permission catalog codes if absent. The migration must not insert into iam_role_permission and must not execute against production.

## 7. Explicit exclusions

Agenda/Event Management, RSVP/registration, attendance, capacity, calendars, recurring events, scheduling/cron, review queues, approval/rejection, media uploads, galleries, rich text, HTML/Markdown authoring, comments, social sharing, role/user administration, production role grants, real student/staff data, production migration and deployment.

## 8. Acceptance criteria

1. NEWS and ANNOUNCEMENT types are validated and cannot be changed after creation.
2. Category validation and revision snapshot are implemented.
3. Permission catalog migration is idempotent and grants no roles.
4. Admin News and Announcements views are permission-aware and type-isolated.
5. Draft create/edit, protected preview and distinct-actor publish pass for each type.
6. Public list/detail routes enforce type, PUBLISHED status and publication window; filters/pagination/order are bounded and deterministic.
7. Output escaping, plain-text body, generic errors, CSRF/Origin and RBAC tests pass.
8. CMS-003/004/005, homepage, existing /pages routes and fixed-htdocs regressions pass.
9. Chromium browser tests cover keyboard/mobile, type isolation, validation and recoverable errors.
10. CI evidence, package checksums, source snapshot, final report and MPR are archived and read back before acceptance.

## 9. Work control

One CMS-006 vertical slice only. No CMS-007 or Agenda work. No accepted CMS-001 through CMS-005 scope is reopened. If a defect appears, fix only the proven defect and rerun affected regression tests.
