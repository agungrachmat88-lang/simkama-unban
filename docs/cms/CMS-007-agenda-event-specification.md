# CMS-007 — Agenda and Event Information Publishing Foundation

**Work ID:** CMS-007  
**Status:** ACCEPTED / CLOSED — informational event publishing scope implemented and validated  
**Governance:** GOV-011 ACCEPTED / CLOSED, 10/10  
**Production approval:** NO

## 1. Objective

Extend the accepted CMS workspace with informational EVENT records and public agenda listing/detail pages. Reuse the existing CMS Page content and DRAFT/PUBLISHED lifecycle, but isolate event-specific metadata, permissions and revision snapshots.

## 2. Included scope

- Immutable EVENT content type with title, slug, summary, plain-text body and optional category/expiry.
- Structured event start/end time, fixed timezone Asia/Jakarta, venue/online-location display, organizer display, optional public HTTPS registration URL and optional public contact display.
- Event metadata stored in a one-to-one event-detail table and revision snapshots linked transactionally to CMS content revisions.
- Dedicated EVENT READ/CREATE/EDIT/PREVIEW/PUBLISH permissions; no role grants or user provisioning.
- Existing session, CSRF, strict HTTPS Origin, audit, exact active role assignment/scope and distinct-actor publish.
- Admin Agenda navigation, list/filter/pagination, create/edit, protected preview and publish.
- Public /agenda and /agenda/{slug}. Upcoming/ongoing and past views use deterministic chronological order. Past published events remain available unless their existing publication expiry is reached.
- Responsive/keyboard-operable UI, text-only rendering and outbound HTTPS registration links.
- Disposable MySQL migration/integration, HTTP contracts, Chromium browser tests, CMS-003/004/005/006 regression, fixed-htdocs packaging and clean fixture checks.

## 3. Data model and time semantics

- cms_page.page_type='EVENT' is immutable after creation.
- cms_event_detail stores event-specific current metadata keyed one-to-one by page_id.
- cms_event_revision stores event metadata snapshots linked to the exact cms_content_revision created in the same transaction.
- Store event timestamps as UTC DATETIME; accept and display local Asia/Jakarta input/output. No ambiguous server-local timezone conversion.
- Require end time strictly after start time.
- Upcoming/ongoing means event end time is greater than or equal to current UTC; order by start time ascending, then page id ascending.
- Past means event end time is earlier than current UTC; order by start time descending, then page id descending.
- Event state is derived from start/end timestamps; no manually editable event status.
- Existing cms_page.valid_until remains the optional public visibility expiry, not the event end time.

## 4. Authorization and lifecycle

Permission codes:
- CMS_EVENT_READ
- CMS_EVENT_CREATE
- CMS_EVENT_EDIT
- CMS_EVENT_PREVIEW
- CMS_EVENT_PUBLISH

Every admin operation checks exact active assignment, permission and SYSTEM / SYSTEM / 1 scope server-side. The permission catalog migration is idempotent and does not insert role grants. The lifecycle remains DRAFT/PUBLISHED only; publishing requires a different actor from the author. Event metadata and content revision snapshots must commit or roll back together.

## 5. Public contracts

- GET /api/v1/public/agenda?period=upcoming|past&page=...&page_size=...&category=...&search=...
- GET /api/v1/public/agenda/{slug}
- GET /agenda?period=upcoming|past
- GET /agenda/{slug}

Only EVENT + PUBLISHED + published_at <= UTC now + valid_until NULL or future is public. Detail must enforce EVENT type and canonical slug. Filters and page size are bounded; default page size 10, maximum 50. Public output contains only approved event display fields. External registration link is optional, must be HTTPS with a valid host and no embedded credentials, and opens with safe rel attributes.

## 6. Security and privacy

- No HTML/Markdown/rich text, media uploads, embeds or arbitrary script.
- All public text is output-escaped and body remains plain text.
- Strict Origin and CSRF on writes; no bearer token in browser storage or JSON.
- Generic 401/403/404/409/422/503 behavior; no stack traces or SQL details.
- No RSVP, registration form, participant data, attendance, capacity, payment or check-in data is collected or stored.
- No production schema migration, role grants, staff provisioning, real student/staff data, hosting upload or deployment.

## 7. Explicit exclusions

Operational event registration, RSVP, waitlists, attendance, QR check-in, participant list, capacity/quota, payments/ticketing, certificates, organizer portal, proposal approval, recurring events, calendar sync, notifications/reminders, scheduled publication/cron, media/gallery, social sharing, rich text, user/role administration, production migration, hosting/DNS/SSL and deployment.

## 8. Acceptance gates

| Gate | Requirement |
| --- | --- |
| G1 | EVENT model, immutable type, UTC/local time conversion and chronology validation pass. |
| G2 | Idempotent event schema/permission migration passes on disposable MySQL and grants zero roles. |
| G3 | Event detail and revision snapshots are transactionally consistent. |
| G4 | Exact-scope EVENT RBAC, session, CSRF, Origin and separate-actor publication pass. |
| G5 | Admin list/detail/create/edit/preview/publish contracts pass. |
| G6 | Public agenda list/detail enforce published-only, expiry, upcoming/past ordering and bounded filters. |
| G7 | Browser UI is responsive, keyboard-operable, accessible and preserves draft input after recoverable errors. |
| G8 | Text escaping, HTTPS URL validation, generic errors and private-source boundary pass. |
| G9 | CMS-003/004/005/006 regression, homepage and fixed-htdocs clean-package checks pass. |
| G10 | CI evidence, package SHA-256 manifest, GitHub/Dropbox source/report archive and MPR read-back pass; production remains NO. |
