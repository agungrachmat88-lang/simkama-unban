# CMS-005 — Final Acceptance Report: Admin Workspace and Page Management UI Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-005  
**Acceptance ID:** ACC-CMS-005  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — bounded CMS Pages admin workspace  
**Authority:** Internal delegated AI Product Owner acceptance; not formal university approval  
**Production approval:** NO

## 1. Executive decision

CMS-005 delivers a responsive browser admin workspace for CMS Pages, integrated with the existing PHP/IAM authentication, session and CMS-003 lifecycle services. The work is merged to `main`, all scoped HTTP, MySQL, browser, regression and package checks pass, and the fixed-htdocs candidate is verified.

**Decision:** ACCEPTED / CLOSED — 10/10 acceptance criteria PASS.  
**Production boundary:** no production database migration, role/user/permission provisioning, official content, student/staff data, hosting upload or deployment was performed or authorized.

## 2. Scope delivered

- `/admin.html` login and workspace shell.
- Same-origin POST session bootstrap at `/api/v1/auth/session`; session bearer remains in Secure/HttpOnly cookie and is never returned to JavaScript or JSON.
- CSRF rotation with a 10-minute previous-hash grace window for multiple tabs; at most ten previous hashes are retained per session and grace rows are removed on logout/revocation.
- Effective permission flags derived server-side from active role assignment, role-permission mapping and exact active scope.
- Protected dashboard summary with real DRAFT, currently published and expiring-soon counts.
- Protected paginated/searchable page list, status filter and protected page detail.
- Draft create/edit, plain-text preview and explicit publish by a distinct authorized actor.
- Responsive, labelled and keyboard-operable UI; safe error/empty states and retained form input after recoverable errors.
- HTTP request reading bounded to 110,001 bytes so the CMS editor's 110 KB body limit is enforced without truncating valid editor requests.
- Front-controller dispatch for the dashboard route.
- Clean fixed-htdocs packaging, with private source denied by the package boundary and disposable test fixtures excluded.

## 3. Source control and merge evidence

- Repository: `agungrachmat88-lang/simkama-unban`
- Merged PR: [#13 — CMS-005 final validation](https://github.com/agungrachmat88-lang/simkama-unban/pull/13)
- Merge commit: `212c377531bce867d4510fcf2e0ff50307423c65`
- CMS-005 specification: `docs/cms/CMS-005-admin-workspace-ui-foundation.md`
- Implementation module: `reconstruction/cms-005/`
- Admin UI: `admin.html`, `assets/admin.css`, `assets/admin.js`
- Relevant integration: `reconstruction/rb03-16/src/SessionManager.php`, `reconstruction/rb03-19/src/HttpRequest.php`, `reconstruction/rb03-19/public/index.php`, `reconstruction/rb03-20/src/AuthHttpController.php`, CMS-003 controller/service.

## 4. Verification evidence

### 4.1 CMS-005 acceptance CI

GitHub Actions run [51697364243](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51697364243) — **SUCCESS**, all four jobs:

| Test area | Result |
| --- | ---: |
| CMS-005 HTTP contract | 19/19 PASS |
| CMS-005 MySQL 8.0 session/RBAC/dashboard/page integration | 25/25 PASS |
| CMS-005 Playwright Chromium browser tests | 22/22 PASS |
| CMS-005 fixed-htdocs package and clean-package assertions | PASS |

#### 4.1.1 Final browser-preservation regression

GitHub Actions run `51698219952` — **SUCCESS**, all four CMS-005 jobs:
- HTTP contract: 19/19 PASS.
- MySQL 8.0 integration: 25/25 PASS.
- Playwright Chromium browser: 24/24 PASS, including recoverable 409 save error retaining the editor's draft input and successful retry.
- Fixed-htdocs package and clean-package assertions: PASS.

The browser-preservation change is on main at commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`.

## 4.2 Regression evidence in the same PR validation

GitHub Actions run [51697364170](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51697364170) — **SUCCESS**:
- CMS-004 HTTP/rendering contract: 13/13 PASS.
- CMS-003 HTTP contract: 7/7 PASS.
- CMS-004 MySQL published-only rendering: 7/7 PASS.
- Real Apache + MySQL public HTML, existing JSON compatibility, homepage and private-source denial: PASS.
- Disposable fixture removal and ZIP-level exclusion assertions: PASS.

CMS-003 MySQL lifecycle regression: 18/18 PASS in the CMS-005 MySQL integration run.

### 4.3 Post-merge integration on main

All relevant workflows completed SUCCESS after the CMS-005 merge:

| Workflow run | Coverage | Result |
| --- | --- | --- |
| 51697669104 | RB03-16 IAM security on MySQL 8.0 and MariaDB 10.11 | Both jobs PASS |
| 51697669211 | RB03-20 authentication/session HTTP | PASS |
| 51697669233 | RB03-19 HTTP boundary | PASS |
| 51697669274 | RB03-28 integrated bootstrap/autoload/fail-closed routing | PASS |
| 51697669270 | RB03-29 fixed-htdocs package, Apache boundary and clean package | PASS |
| 51697669289 | RB03-31 integrated HTTP/DB E2E on MySQL 8.0 and MariaDB 10.11 | Both jobs PASS |
| 51697669157 | RB03-17 consolidated baseline on MySQL 8.0 and MariaDB 10.11 | Both jobs PASS |

### 4.4 Final package integrity

Post-merge RB03-29 artifact from final source run `51698459860`:
- Artifact: `SIMKAMA-UNBAN-RB03-29-fixed-htdocs-package`
- Artifact ID: `17814360796`
- Size: 103,635 bytes
- GitHub artifact SHA-256: `233813a7c73ee2edc74bc42f031864b573110eab1935a1e149cd9fb811501dd5`
- Inner fixed-htdocs ZIP SHA-256: `2a1ced1d2b93526d809ee735188e0a984b20e96f841b1f0f09709be89639ce13`
- Expiry: 25 March 2027

The downloaded final-source post-merge artifact was inspected independently:
- Inner ZIP includes `htdocs/admin.html`, `htdocs/assets/admin.js`, the CMS-005 module/migration/tests in the private subtree, and both private-boundary `.htaccess` files.
- SHA-256 manifest: 61/61 entries verified.
- Forbidden disposable fixtures (`.env`, `database.sql`, `probe.php`, `probe.txt`): none found.
- The inner ZIP, not the outer CI evidence wrapper, is the fixed-htdocs candidate package. Dropbox fixed-htdocs package integrity manifest `id:bGi8Yah1SZ0AAAAAAAABOw` revision 2 was read back and matches this artifact and inner ZIP.

The PR acceptance artifact from run `51697364243` is also retained in GitHub Actions as artifact `17813299545`, size 203,312 bytes, SHA-256 `b9be21cb40b1bf4704fcc99c810e3cf0885e1324d44c09395ce00d0ff51156e6`, expiry 25 March 2027. The digest was reconciled to the GitHub Actions artifact metadata during final acceptance.

## 5. Security and institutional authority boundary

- Session bearer is cookie-only; no bearer token is returned in JSON, localStorage, sessionStorage or URLs.
- Session bootstrap is POST and strict-Origin-bound; CSRF is memory-only in the browser.
- Current and short-lived previous CSRF hashes are checked server-side; revoked/expired sessions fail closed.
- `CMS_PAGE_READ` and `CMS_DASHBOARD_VIEW` are used in synthetic disposable CI fixtures only.
- Authorization requires active assignment, exact role permission and exact active data scope. The `SYSTEM / SYSTEM / 1` scope in tests is synthetic, not an institutional assignment.
- Existing separate-actor publication control remains enforced server-side.
- No real university users, staff roles, organizational scopes, student data or official content were seeded or processed.
- Candidate migration `CMS-005-CSRF-GRACE-DELTA.sql` is not production-approved.

## 6. Explicit exclusions preserved

No review queue, approval/rejection states, comments, scheduling/cron, archive/restore, rich text/Markdown, media upload, news, announcements, events, scholarships, achievements, organizations, FAQ, navigation manager, user administration, password reset, MFA or production deployment.

## 7. Acceptance matrix

| ID | Acceptance criterion | Result | Evidence |
| --- | --- | --- | --- |
| AC-01 | Same-origin cookie-only login/session bootstrap, reload rehydration, no bearer exposure | PASS | HTTP 19/19; MySQL 25/25; final browser regression 24/24 |
| AC-02 | CSRF rotation, 10-minute grace, one-way hashes and revoked/expired fail-closed | PASS | MySQL 25/25; RB03-16 MySQL + MariaDB workflows PASS |
| AC-03 | Exact active assignment, permission and scope; unassigned users denied | PASS | MySQL 25/25; synthetic unscoped principal denial |
| AC-04 | Dashboard counts reflect actual supported records only | PASS | MySQL 25/25; draft=2, published=1, expiring=1 fixture |
| AC-05 | Protected bounded pagination, search, status filters and page detail | PASS | HTTP 19/19; MySQL 25/25 |
| AC-06 | Draft create/edit, safe preview and distinct-actor publish | PASS | MySQL 25/25; CMS-003 lifecycle 18/18; final browser regression 24/24 |
| AC-07 | Keyboard, labels, responsive layout and recoverable form behavior | PASS | Playwright Chromium 24/24, including recoverable save/retry preservation |
| AC-08 | CMS-003/CMS-004/homepage/private-boundary/clean-package regression | PASS | CMS-003 HTTP 7/7 + MySQL 18/18; CMS-004 HTTP 13/13 + MySQL 7/7; post-merge RB03-29 PASS |
| AC-09 | Real browser tests cover login, reload, permissions, list/detail, dashboard, draft, preview, publish and responsive behavior | PASS | Final Playwright Chromium regression 24/24 |
| AC-10 | GitHub/Dropbox source, test, CI, manifest, report and MPR archived/read back | PASS | GitHub main source and report read back; canonical reconciled Dropbox source snapshot `id:bGi8Yah1SZ0AAAAAAAABgw` revision 1 (accepted main commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`, 18-file Git blob manifest); historical source snapshot `id:bGi8Yah1SZ0AAAAAAAABLQ` retained; fixed-htdocs package integrity manifest `id:bGi8Yah1SZ0AAAAAAAABOw` revision 2; canonical final report `id:bGi8Yah1SZ0AAAAAAAABOQ` revision 10; Dropbox MPR `id:bGi8Yah1SZ0AAAAAAAAABw` latest revision and GitHub MPR `project-governance/master-project-register.md` read back; both registers record ACC-CMS-005 ACCEPTED / CLOSED; package artifact 17814360796 and 61/61 SHA-256 manifest independently verified. |

## 8. Final disposition

**Decision:** ACCEPTED / CLOSED — 10/10 acceptance criteria PASS. Technical implementation, regression, final browser-preservation test, post-merge package integrity, GitHub/Dropbox source snapshot, final report, package manifest and MPR reconciliation are complete and read back.

**Dual-archive evidence:** Canonical reconciled Dropbox source snapshot `id:bGi8Yah1SZ0AAAAAAAABgw` revision 1 (accepted main commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`, 18-file Git blob manifest); historical source snapshot `id:bGi8Yah1SZ0AAAAAAAABLQ` revision 4; fixed-htdocs package integrity manifest `id:bGi8Yah1SZ0AAAAAAAABOw` revision 2; canonical final acceptance report `id:bGi8Yah1SZ0AAAAAAAABOQ` revision 10; Dropbox Master Project Register `id:bGi8Yah1SZ0AAAAAAAAABw` latest revision; GitHub MPR `project-governance/master-project-register.md`. Both registers were read back and record CMS-005 ACCEPTED / CLOSED.

**CMS-005 status:** ACCEPTED / CLOSED.  
**Production approval:** NO. The GitHub Pages deploy job is disabled on main under GOV-CR-022; no production publication was performed.
