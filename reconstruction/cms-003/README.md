# CMS-003 — CMS Page Management Vertical Slice

Status: implementation candidate; production approval: NO.

Implements draft creation/editing, protected preview, separate-actor publication, revision snapshots, audit events, and a public read endpoint that returns only currently published pages.

## Authorization contract
The service requires exact permission codes `CMS_PAGE_CREATE`, `CMS_PAGE_EDIT`, `CMS_PAGE_PREVIEW`, and `CMS_PAGE_PUBLISH`, with exact sentinel scope `SYSTEM / SYSTEM / 1`. This is a technical test scope, not a university organizational assignment. No production role, user, permission, or scope seed is supplied. Without exact active assignments, requests fail closed.

## Content safety
The first slice stores plain-text body content. The public endpoint returns JSON; clients must render body as text, never inject it as HTML. Rich-text sanitization and media upload are deferred. No student data or official institutional claims are seeded.

## Routes
- POST /api/v1/cms/pages — create draft
- PUT /api/v1/cms/pages/{id} — update draft
- GET /api/v1/cms/pages/{id}/preview — protected preview
- POST /api/v1/cms/pages/{id}/publish — publish; reviewer must differ from author
- GET /api/v1/public/pages/{slug} — published-only public read

State-changing/protected requests require the existing session cookie and CSRF token. No production credentials, schema migration, or deployment is included.
