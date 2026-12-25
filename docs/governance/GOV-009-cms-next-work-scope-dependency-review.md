# GOV-009 — CMS Next-Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-009  
**Acceptance ID:** ACC-GOV-009  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — scope and dependency review only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS requirements, backend page lifecycle, public rendering integration, authentication/session foundation, current public frontend and Master Project Register. Select and bound the next CMS work item without reopening accepted work or implying production readiness.

**Decision:** Register **CMS-005 — Admin Workspace and Page Management UI Foundation** as the next eligible implementation work item. CMS-005 is REGISTERED / NOT STARTED until GOV-009 is accepted and closed. This GOV-009 artifact does not implement the admin UI or change application code.

## 2. Baseline reviewed

| Baseline | Verified state | Review consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED — functional scope and content architecture | Use as functional boundary; not implementation evidence. |
| CMS-002 | ACCEPTED / CLOSED — public portal and admin UX specification; 15/15 document criteria PASS; 24 implementation scenarios defined | Admin login, shell, dashboard, page list, form, preview and accessibility/security UX are specified; browser implementation is not evidenced. |
| CMS-003 | ACCEPTED / CLOSED — backend page lifecycle; 13/13 criteria PASS; Actions 51690120245 SUCCESS; HTTP 7/7 and disposable MySQL 18/18 PASS | Draft create/update, protected preview and separate-actor publish exist. The API has no page list, page detail read model or dashboard summary endpoint. |
| CMS-004 | ACCEPTED / CLOSED — public HTML rendering; 10/10 criteria PASS | Public `/pages/{slug}` rendering exists; it does not supply an admin workspace. |
| CMS-004-R1 | ACCEPTED / CLOSED — 8/8 package hygiene correction criteria PASS; PR #9 merged; Actions 51693590434 and post-merge package run 51693935526 SUCCESS | Fixed-htdocs package cleanup is verified on merged `main`; prior contaminated artifacts are superseded. |
| RB03-16 | IAM authentication/session/RBAC foundation, NEWLY_RECONSTRUCTED disposable test candidate | Exact permission + active assignment + exact active scope is required. No institutional role/scope provisioning is approved. |
| RB03-20 | Auth HTTP login/logout controller integrated through RB03-28 bootstrap and public front controller | HTTPS Origin validation, HttpOnly/Secure session cookie, one-time CSRF response and logout revocation exist; no session rehydration/current-principal endpoint exists. |

## 3. Objective dependency findings

### 3.1 Authentication and session continuity

- `AuthHttpController` exposes only `POST /api/v1/auth/login` and `POST /api/v1/auth/logout`.
- Login returns `authenticated`, a CSRF token and expiry; the session bearer is issued only in `__Host-simkama_session` (Secure, HttpOnly, SameSite=Lax, Path=/).
- `SessionManager` persists only hashes of bearer and CSRF tokens. It can authenticate a cookie and validate CSRF but does not reissue a CSRF token after a browser reload.
- No current-session/profile endpoint exists. A browser page reload therefore cannot safely restore the in-memory CSRF token or determine the current principal from the existing auth API.
- CMS-005 must add a narrowly designed same-origin session bootstrap/CSRF rotation contract, or an equally safe alternative, before protected workspace screens are considered complete. Do not store bearer or CSRF tokens in localStorage/sessionStorage or URLs.

### 3.2 Authorization and scope

- CMS-003 uses `CMS_PAGE_CREATE`, `CMS_PAGE_EDIT`, `CMS_PAGE_PREVIEW` and `CMS_PAGE_PUBLISH` through `AuthorizationService::require()`.
- The current service uses sentinel scope `SYSTEM / SYSTEM / 1`. The CMS-003 README explicitly defines this as a disposable test scope, not a university organizational assignment.
- CMS-005 needs a read permission (proposed `CMS_PAGE_READ`) and dashboard permission (proposed `CMS_DASHBOARD_VIEW`) for new read endpoints. They must be checked server-side against active assignment, role permission and exact time-valid scope.
- Sidebar/action visibility may reflect returned effective permissions, but hidden controls are never authorization. Every route and operation must still fail closed server-side.
- No staff accounts, roles, permissions, scope assignments or institutional authority may be seeded or inferred. CI identities remain synthetic.

### 3.3 CMS read APIs and dashboard data

The current `CmsPageHttpController::resolve()` supports public read, draft create, draft update, protected preview and publish. It has no admin page-list route, page-detail read route, or dashboard summary route. `CmsPageService` has no list/dashboard query methods.

CMS-005 must add bounded, permission-checked read contracts before building list/dashboard screens: paginated page list with search/status filters; protected page detail; and actual-record summary counts. Empty states must be based on query results, not fabricated counts.

### 3.4 Content lifecycle mismatch

CMS-003 currently models DRAFT and PUBLISHED for this page slice. It does not implement SUBMITTED, IN_REVIEW, APPROVED or REJECTED states, reviewer queue, review comments, scheduled publication or archive workflow. It does enforce that a publisher differs from the original author.

CMS-005 may expose the existing explicit separate-actor publish action with confirmation and server-side permission/SoD enforcement. It must not present a review/approval queue or scheduled state as implemented. A fuller review workflow is a separate future work item.

### 3.5 Existing frontend and test harness

- `index.html` is a static public portal and explicitly states that account/dashboard features are still under development.
- The public navigation points to `auth-test.html`. That page is a Supabase Auth/RLS test harness, not the integrated PHP/IAM login flow in RB03-20. It must not be treated as the production admin login or reused as proof of integrated authentication.
- CMS-005 must provide a new admin login/workspace experience integrated with the existing PHP auth controller; preserve the public homepage and static assets.

## 4. CMS-005 approved candidate scope

**Work ID:** CMS-005  
**Title:** Admin Workspace and Page Management UI Foundation  
**Status:** REGISTERED / NOT STARTED (gated by GOV-009 closure)  
**Outcome:** A bounded, responsive browser workspace for CMS Pages only, integrated with the existing local PHP auth/session and CMS lifecycle services, using synthetic CI principals and test data.

Included:
1. Admin login form using the current username/password contract and exact configured HTTPS origin.
2. Session bootstrap/rehydration and CSRF-token rotation design/implementation; token remains memory-only in the browser; logout revokes the session.
3. Permission-aware admin shell and user/session indicator; no role-name or client-provided scope trust.
4. Dashboard summary limited to real supported page metrics: draft count, published count and expiring-soon count when backed by actual records. Do not show pending-review/scheduled metrics until those states exist.
5. Protected paginated page list and page-detail read APIs with search and status filters.
6. Create/edit DRAFT page form for existing fields: title, slug, summary, plain-text body, page type and optional validity end date.
7. Protected preview with explicit “Preview — not publicly published” banner and safe text rendering.
8. Explicit publish action only for a distinct authorized publisher; confirmation, CSRF, exact Origin and server-side SoD remain mandatory.
9. Responsive keyboard-operable UI, visible labels, safe validation/errors, no-result/empty states and preservation of entered data after recoverable errors.
10. Synthetic integration tests for auth/session restoration, CSRF, permission/scope denial, list/detail/dashboard, draft lifecycle, preview, separate-actor publish and public rendering regression.

Required new backend contracts to be designed and tested in CMS-005:
- `POST /api/v1/auth/session` (or an equivalent explicitly reviewed same-origin contract) to validate the existing cookie and rotate/reissue a CSRF token after reload; never return the bearer token.
- Protected `GET /api/v1/cms/pages` list endpoint and `GET /api/v1/cms/pages/{id}` detail endpoint.
- Protected `GET /api/v1/cms/dashboard` summary endpoint.
- New read permissions `CMS_PAGE_READ` and `CMS_DASHBOARD_VIEW`, added only to disposable test fixtures unless separately authorized.

## 5. Explicit exclusions

- News, announcements, events, scholarships, achievements, organizations, banners, media uploads, gallery, FAQ and navigation manager.
- Review queue, approval/rejection workflow, comments, submission states, scheduling/cron, archive and restore.
- Rich-text/HTML/Markdown editing, arbitrary embeds, media processing and SEO management.
- User administration, password reset, MFA, institutional role provisioning, staff onboarding and production scope assignment.
- Official university content/branding/legal text, real student or staff data, production DB migrations, schema freeze, hosting upload, DNS/SSL certification and deployment.

## 6. Mandatory implementation gates for CMS-005

| Gate | Required before CMS-005 can be accepted |
| --- | --- |
| G1 — Auth continuity | Session bootstrap is same-origin, HTTPS-only, cookie-only, rotates CSRF safely, never exposes bearer, and passes reload/logout/revocation tests. |
| G2 — Authorization | Read/dashboard permissions and all write permissions are checked server-side with exact active scope; no synthetic scope is presented as official. |
| G3 — Read models | List/detail/dashboard endpoints are paginated, bounded, permission-protected, filter only supported states, and derive counts from actual records. |
| G4 — Content safety | Plain text is rendered as text; server validation is authoritative; no unsafe HTML/Markdown/media path is introduced. |
| G5 — Lifecycle | DRAFT edit/preview and distinct-actor publish map exactly to backend states; no unsupported review/schedule states are shown. |
| G6 — UX/accessibility | CMS-002 relevant login/shell/dashboard/list/form/preview, responsive and keyboard scenarios are executed in a real browser test harness. |
| G7 — Regression/package | CMS-003 lifecycle, CMS-004 public renderer, static homepage/assets, fixed-htdocs private boundary and clean-package assertions remain green. |
| G8 — Archive/acceptance | GitHub + Dropbox artifacts, evidence and MPR are read back; acceptance is limited to this candidate scope; production approval remains NO. |

## 7. Risks and controls

| Risk | Control / disposition |
| --- | --- |
| Stale CSRF after reload | Add a dedicated session bootstrap/rotation contract before protected UI acceptance. |
| Unverified institutional roles/scopes | Use synthetic CI assignments only; deny by default; no official provisioning. |
| Unsupported content lifecycle states | Restrict dashboard to DRAFT/PUBLISHED and expiry data; exclude review/schedule UI. |
| Supabase test harness mistaken for product login | Keep `auth-test.html` isolated/labeled as a test harness; new workspace uses PHP IAM endpoints. |
| Read endpoint data leakage | Exact permission/scope checks, generic errors, pagination limits and server-side authorization. |
| Public page regression or package fixture leakage | Re-run CMS-003/CMS-004 regression and clean fixed-htdocs ZIP checks. |

## 8. Acceptance matrix for GOV-009

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV009-AC-01 | Current MPR and CMS-004 closure state verified | PASS | Dropbox MPR latest read-back; PR #9 and runs 51693590434/51693935526 SUCCESS. |
| GOV009-AC-02 | CMS-001/002 requirements and exclusions reviewed | PASS | CMS-002 15/15 UX document criteria and 24 scenarios; no browser execution claimed. |
| GOV009-AC-03 | CMS-003 routes, service lifecycle and tests inspected | PASS | Controller/service source; run 51690120245; HTTP 7/7 and MySQL 18/18. |
| GOV009-AC-04 | CMS-004 public renderer/package boundary reviewed | PASS | CMS-004 accepted report; PR #8/#9 and clean package evidence. |
| GOV009-AC-05 | Authentication/session continuity gap identified | PASS | RB03-20 AuthHttpController and RB03-16 SessionManager source; no session bootstrap route. |
| GOV009-AC-06 | RBAC and institutional authority boundary preserved | PASS | AuthorizationService exact assignment/permission/scope check; synthetic `SYSTEM / SYSTEM / 1` boundary. |
| GOV009-AC-07 | Current frontend/test harness distinction recorded | PASS | `index.html` and `auth-test.html` source inspection. |
| GOV009-AC-08 | CMS-005 bounded scope and exclusions defined | PASS | Sections 4–7 of this decision. |
| GOV009-AC-09 | CMS-005 dependencies and implementation gates defined | PASS | G1–G8. |
| GOV009-AC-10 | GitHub/Dropbox/MPR dual archive and read-back complete | PASS | GitHub report read back; Dropbox Paper revision 3 read back; MPR revision 197 read back with GOV-009 and CMS-005 work rows, ACC-GOV-009, artifact pointer and section 20 decision; CMS-005 REGISTERED / NOT STARTED. |

## 9. Final decision

GOV-009 selects CMS-005 — Admin Workspace and Page Management UI Foundation — as the next eligible CMS implementation work item. GOV-009 is now ACCEPTED / CLOSED after dual-archive and MPR read-back. CMS-005 is REGISTERED / NOT STARTED. No CMS-006 or later work is registered by this review.

**GOV-009 status:** ACCEPTED / CLOSED — 10/10 review criteria PASS.  
**CMS-005 status:** REGISTERED / NOT STARTED.  
**Production approval:** NO. No production deployment, schema migration, staff provisioning, official content or student-data processing is authorized.