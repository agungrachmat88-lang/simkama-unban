# CMS-003 — Page Management Vertical Slice

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-003  
**Version:** 1.0  
**Status:** ACCEPTED / CLOSED — bounded backend vertical slice; full CMS remains in progress  
**Scope:** First executable CMS page-management vertical slice; not full CMS completion.

## 1. Objective

Implement a complete, bounded page lifecycle using the existing `cms_page`, `cms_content_revision`, `security_audit_log`, IAM authorization, session, and CSRF foundations. The slice proves the end-to-end backend contract for draft creation/editing, protected preview, separate-actor publication, revision snapshots, and public read of published pages only.

## 2. Scope and exclusions

Included:
- Create and update DRAFT pages.
- Validate slug, title, summary, body, page type, and optional expiry.
- Protected preview using the authenticated session and exact CMS preview permission.
- Publish only from DRAFT, with a publisher distinct from the author.
- Persist an immutable content revision on create, update, and publish.
- Record audit events for create, update, and publish.
- Public read endpoint filters to PUBLISHED pages inside their publication window.
- Integrate the controller into the existing private fixed-htdocs package and public front controller.
- PHP 8.4, HTTP contract, disposable MySQL lifecycle, and package smoke tests.

Excluded:
- Full admin HTML dashboard/editor UI.
- News, announcements, banners, media uploads, galleries, FAQ, navigation manager, SEO, scheduling/cron and rich-text editor.
- Role/permission provisioning for actual university staff.
- Official content, student data, production database migration, hosting upload, DNS/SSL or production deployment.

## 3. Existing database contract

No schema migration is required for this slice. It uses the existing candidate tables:
- `cms_page`
- `cms_content_revision`
- `security_audit_log`
- IAM role, permission, assignment and scope tables.

The schema is the NEWLY_RECONSTRUCTED RB03-17 technical candidate, not an approved production schema.

## 4. Authorization contract

The service requires exact permissions:
- `CMS_PAGE_CREATE`
- `CMS_PAGE_EDIT`
- `CMS_PAGE_PREVIEW`
- `CMS_PAGE_PUBLISH`

Each permission must be backed by an active role assignment and exact data scope `SYSTEM / SYSTEM / 1`. This sentinel is used only in disposable tests and is not an institutional unit, office, faculty, or university authority. No user, role, permission, scope, or official assignment is seeded for production. Missing authorization fails closed.

All mutation requests require the existing `__Host-simkama_session` cookie and valid CSRF token. The publisher must not be the original author.

## 5. HTTP contract

| Method | Route | Purpose |
| --- | --- | --- |
| POST | `/api/v1/cms/pages` | Create a draft |
| PUT | `/api/v1/cms/pages/{id}` | Update a draft |
| GET | `/api/v1/cms/pages/{id}/preview` | Protected preview |
| POST | `/api/v1/cms/pages/{id}/publish` | Publish a draft |
| GET | `/api/v1/public/pages/{slug}` | Public published-only read |

The body is plain text. Public JSON clients must render it as text, never as injected HTML. Rich text is excluded until a sanitizer and content policy are separately designed and tested.

## 6. Transaction and audit behavior

- Create, update, and publish run inside a database transaction.
- Draft update and publication lock the target row and require current status DRAFT.
- Every successful create/update/publish appends a new `cms_content_revision` snapshot.
- Every successful lifecycle mutation appends a safe `security_audit_log` event.
- Published content is immutable through this draft-update endpoint.
- Duplicate slugs and concurrent state changes return a safe conflict response.

## 7. Acceptance criteria

| ID | Criterion | Required evidence |
| --- | --- | --- |
| AC-01 | CMS service and HTTP controller are integrated | Source read-back and bootstrap mapping |
| AC-02 | Draft creation validates input and persists DRAFT | Disposable MySQL test |
| AC-03 | Draft update is transactional and revisioned | Disposable MySQL test |
| AC-04 | Draft preview is protected by exact permission | HTTP/auth contract and MySQL authorization fixture |
| AC-05 | Author cannot publish own draft | Disposable MySQL test |
| AC-06 | Separate authorized publisher can publish | Disposable MySQL test |
| AC-07 | Public route hides drafts and returns only published pages | Disposable MySQL test |
| AC-08 | Revision history records create/update/publish | Revision count and state snapshots |
| AC-09 | Audit log records each successful lifecycle mutation | Audit event count and event codes |
| AC-10 | HTTP authentication, CSRF, routing and safe errors are validated | HTTP contract tests |
| AC-11 | Existing fixed-htdocs package includes CMS module | Package smoke test |
| AC-12 | PHP 8.4 lint and all CI checks pass | GitHub Actions run |
| AC-13 | GitHub and Dropbox artifacts are archived and read back | Dual-archive evidence |

## 8. Risks and limitations

- The exact CMS permission codes and sentinel scope are technical test contracts only; the university must authorize actual staff roles, permissions, and scopes before production use.
- The database candidate is not frozen or approved for production.
- No full browser UI is delivered in this work item.
- The public route returns JSON, not an HTML page template.
- No scheduled publication, media upload, file scanning, or rich-text sanitization is claimed.
- The existing host account remains unverified. Production deployment is not approved.

## 9. Implementation artifacts

- `reconstruction/cms-003/src/CmsPageService.php`
- `reconstruction/cms-003/src/CmsPageHttpController.php`
- `reconstruction/cms-003/tests/http_contract.php`
- `reconstruction/cms-003/tests/mysql_lifecycle.php`
- `reconstruction/cms-003/tests/php_lint.sh`
- `.github/workflows/cms-003-page-management.yml`
- Integration changes: `reconstruction/rb03-28/bootstrap.php`, `reconstruction/rb03-19/public/index.php`, and `reconstruction/rb03-29/build_package.sh`

Final acceptance remains pending until all acceptance criteria pass and both archives are verified.
