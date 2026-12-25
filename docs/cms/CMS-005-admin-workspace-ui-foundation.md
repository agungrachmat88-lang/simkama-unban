# CMS-005 — Admin Workspace and Page Management UI Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-005  
**Status:** ACCEPTED / CLOSED — 10/10 criteria PASS after GitHub/Dropbox archive and MPR read-back  
**Authority:** Internal delegated Product Owner scope only; not university approval  
**Production approval:** NO

## 1. Objective and bounded outcome

Deliver a responsive browser workspace for CMS Pages only, integrated with the existing PHP/IAM authentication, exact RBAC/data-scope authorization and CMS-003 page lifecycle. The workspace supports login, session rehydration after reload, dashboard counts based on real records, protected page list/detail, draft create/edit, protected preview and distinct-actor publication.

## 2. Required backend contracts

- `POST /api/v1/auth/session`: same-origin HTTPS cookie-only session bootstrap; validates existing `__Host-simkama_session`, rotates/reissues CSRF, returns username, expiry and effective permission flags; never returns bearer token.
- `GET /api/v1/cms/dashboard`: requires `CMS_DASHBOARD_VIEW`; returns actual DRAFT, PUBLISHED and expiring-soon counts only.
- `GET /api/v1/cms/pages`: requires `CMS_PAGE_READ`; bounded pagination, search and supported status filters only.
- `GET /api/v1/cms/pages/{id}`: requires `CMS_PAGE_READ`; protected page detail.
- Existing CMS-003 create/update/preview/publish routes remain unchanged in behavior and permission/CSRF/Origin/SoD requirements.
- New permissions are used only in synthetic CI fixtures; no production roles, accounts or scope assignments are seeded.

## 3. Frontend behavior

- New `/admin.html` workspace; the existing `auth-test.html` remains an isolated Supabase test harness.
- Login uses the current username/password API; HttpOnly session cookie is the only bearer transport.
- CSRF token remains memory-only; no localStorage/sessionStorage or URL storage.
- Reload calls session bootstrap and restores current principal/permissions.
- Sidebar and action visibility reflect effective permission flags; server-side checks remain authoritative.
- Dashboard cards show only actual DRAFT, PUBLISHED and expiring-soon counts.
- Page list supports search, status filter and pagination.
- Page form supports title, slug, summary, plain-text body, page type and optional validity end date.
- Preview clearly states “Preview — not publicly published”; text is rendered inertly.
- Publish requires confirmation and is only offered when the user has the permission; backend enforces different actor.
- Preserve entered values after recoverable errors; provide visible labels, keyboard navigation, responsive layout and safe error states.

## 4. Security and session design

- Strict HTTPS Origin validation on POST/PUT; session bootstrap is POST and same-origin.
- Session bearer remains Secure, HttpOnly, SameSite=Lax cookie only.
- CSRF hashes remain one-way; a short-lived previous-hash grace table supports multiple tabs during CSRF rotation without storing raw tokens.
- Read and write APIs enforce active assignment + role permission + exact active data scope on every request.
- UI hiding is not authorization.
- Plain text only; no HTML/Markdown/rich-text/media support.
- Generic errors; no SQL, stack trace, token, path or secret disclosure.
- Candidate migration is non-production and must not be applied to production.

## 5. Acceptance criteria

| ID | Criterion |
| --- | --- |
| AC-01 | Login and session bootstrap are same-origin HTTPS, cookie-only, rehydrate after reload and never expose bearer tokens. |
| AC-02 | CSRF rotates safely; current and short grace-window previous tokens validate; revoked/expired sessions fail closed. |
| AC-03 | Effective permissions derive from exact active assignment, permission and scope; unassigned/out-of-scope users are denied. |
| AC-04 | Dashboard counts are actual DRAFT/PUBLISHED/expiring-soon records; no unsupported review/schedule metrics. |
| AC-05 | Page list/detail are protected, bounded, paginated and support only existing statuses. |
| AC-06 | Draft create/edit, protected preview and distinct-actor publish use existing CMS-003 lifecycle and audit behavior. |
| AC-07 | Browser UI is keyboard-operable, labelled, responsive and preserves form input on recoverable errors. |
| AC-08 | CMS-003, CMS-004, static homepage/assets, private-source boundary and clean package tests remain green. |
| AC-09 | Real browser tests cover login, reload, permissions, list/detail, dashboard, draft, preview, publish and responsive behavior. |
| AC-10 | GitHub and Dropbox source, test, CI, manifest, report and MPR evidence are archived/read back; acceptance remains internal and production remains unapproved. |

## 6. Explicit exclusions

No review queue, approval/rejection workflow, comments, SUBMITTED/IN_REVIEW/APPROVED/REJECTED states, scheduler, cron, archive/restore, rich text, Markdown, media upload, news, announcements, events, scholarships, achievements, organizations, FAQ, navigation manager, user/role administration, password reset, MFA, official institutional role provisioning, real student/staff data, production migration, hosting upload, DNS/SSL or deployment.


## 7. Final acceptance and archive

CMS-005 is ACCEPTED / CLOSED under ACC-CMS-005 after all ten acceptance criteria passed. PR #13 merged to main at `212c377531bce867d4510fcf2e0ff50307423c65`. GitHub Actions run `51697364243` passed all four CMS-005 jobs: HTTP 19/19, MySQL 25/25, Playwright Chromium 24/24 and fixed-htdocs package. CMS-003/CMS-004 regressions passed; post-merge RB03-16, RB03-19, RB03-20, RB03-28, RB03-29, RB03-31 and RB03-17 workflows also passed. The post-merge package artifact is `17813173407`, SHA-256 `c4dd071a5ee59edddb07214424aeeeca25cc1c0907ecc5ca4462f8c6f41801ba`; inner ZIP SHA-256 `bed1117d1f16e406d38e967325835a1964d9518c593b0c5019c912cc087b5bef`; 61/61 manifest entries verified and no disposable fixtures. Dropbox source snapshot: `id:bGi8Yah1SZ0AAAAAAAABLQ` revision 4; fixed-htdocs package integrity manifest: `id:bGi8Yah1SZ0AAAAAAAABOw` revision 1; canonical final acceptance report: `id:bGi8Yah1SZ0AAAAAAAABOQ` revision 5. GitHub and Dropbox MPR records are synchronized and read back. Production approval remains NO.
