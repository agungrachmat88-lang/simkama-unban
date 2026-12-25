# CMS-005 — Admin Workspace and Page Management UI Foundation

Status: IMPLEMENTED — awaiting CI and final acceptance  
Work ID: CMS-005  
Branch: `cms-005-admin-workspace-foundation`  
Scope authority: GOV-009 next-work dependency review; CMS-002 admin UX requirements; CMS-003 page lifecycle; CMS-004 public rendering.

## 1. Objective

Deliver a same-origin, responsive administrative workspace for authenticated CMS operators. Provide a dashboard, bounded page listing and search, draft creation/editing, text-only preview, and a publish action subject to the existing server-side CMS lifecycle and RBAC rules.

## 2. Included

- `/admin/` workspace with login, logout, dashboard, page list, status filter, search and pagination.
- Session rehydration through `POST /api/v1/auth/session`; CSRF token rotation is persisted server-side and previous token becomes invalid.
- The session bootstrap returns effective capability booleans computed server-side from `AuthorizationService` and the active synthetic test scope. The UI hides unavailable navigation/actions but the backend remains authoritative.
- Session bearer remains in the existing Secure, HttpOnly, SameSite=Lax `__Host-` cookie; no bearer token in JavaScript or JSON.
- Protected CMS read models:
  - `GET /api/v1/cms/dashboard`
  - `GET /api/v1/cms/pages`
  - `GET /api/v1/cms/pages/{id}`
- Existing create/update/preview/publish operations are exposed through the UI; write operations remain same-origin and CSRF protected.
- Permission enforcement is in the PHP service layer, not the UI. Required permission codes are `CMS_DASHBOARD_VIEW` and `CMS_PAGE_READ`, in addition to CMS-003 create/edit/preview/publish permissions.
- Preview and public page rendering treat body content as plain text; the browser uses textContent, never raw HTML insertion.
- Package builder includes `admin/`; public homepage routes the management link to `/admin/`.

## 3. Explicit exclusions

- No student portal, student self-service, news/announcements workflow, media library, role administration, user provisioning, institutional content approval, production DB migration, production credentials, or hosting deployment.
- No assumption that a role is officially authorized by the University. Account and role provisioning remain controlled through the institution's approved IAM process.
- No HTML authoring, rich-text editor, file upload, or inline scripting in CMS page content.

## 4. Security and data boundaries

- Session bootstrap requires HTTPS origin validation and rotates the persisted CSRF hash.
- Session token is only accepted from the secure cookie and is never returned to the browser.
- All CMS read/write actions authenticate the current session and enforce permission checks in `CmsPageService`.
- Read operations do not require CSRF but remain authenticated and permission-gated; state-changing operations require exact HTTPS Origin and CSRF.
- Page list pagination is bounded to 50 items per request; search input is bounded and parameterized.
- Error responses remain generic; no stack trace, SQL message, credentials, or private records are returned to the browser.
- No real student/personnel data is used in tests.

## 5. Acceptance criteria

1. Login and session bootstrap work through the existing PHP IAM; invalid/missing sessions are rejected.
2. Session bootstrap rotates CSRF, and old CSRF becomes invalid.
3. Dashboard, page list and page detail require authenticated user and their corresponding permission.
4. Search, status filtering and pagination return bounded results.
5. Draft create/update, preview and publish remain subject to CMS-003 validation, RBAC, CSRF, and no-self-publication rules.
6. Admin workspace is included in fixed-htdocs package and private source remains protected.
7. PHP lint, auth HTTP contract, CMS HTTP contract, MySQL integration, real Chromium browser tests for login/session restoration, permission-aware navigation, draft editor, preview, publish confirmation, keyboard operation and mobile layout, and package smoke tests pass.
8. Evidence is recorded in CI and final acceptance report; archive is read back from GitHub and Dropbox; MPR is updated before closure.

## 6. Known integration prerequisite

The effective IAM role assignments must include the two new permission codes `CMS_DASHBOARD_VIEW` and `CMS_PAGE_READ` for authorized CMS operators. The implementation deliberately does not auto-grant these permissions or alter production role assignments. Missing grants return 403 and are not bypassed by the UI. A controlled IAM seed/migration is required before a provisioned operator can use the read workspace.

## 7. Production status

Development candidate only. Production approval: NO. No production schema migration or hosting action is included.
