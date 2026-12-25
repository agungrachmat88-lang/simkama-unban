# CMS-004 — Public CMS Page Rendering Integration

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-004  
**Version:** 1.0  
**Status:** ACCEPTED / CLOSED — bounded public page rendering integration  
**Baseline:** GOV-008 accepted scope; CMS-001/002 requirements; CMS-003 published-only service

## 1. Objective

Render currently published CMS pages as safe, responsive public HTML at `/pages/{slug}`, using the accepted CMS-003 public read service. Preserve the static homepage and existing JSON API behavior.

## 2. Included scope

- Canonical lowercase slug route `GET /pages/{slug}`.
- Resolve page content only through `CmsPageService::publicBySlug()`.
- Retrieve publication timestamp only after published-only service resolution, with the same active publication-window predicate.
- Render title, optional summary, body, page type label and publication date in a responsive public shell.
- Treat all content as plain text; escape at the HTML boundary and preserve line breaks without interpreting HTML or Markdown.
- Generic non-disclosing HTML 404 for missing, draft, unpublished, expired or malformed slug.
- Generic HTML 503 for data-service failures; no database details or stack traces.
- Preserve the existing static homepage and CMS JSON API.
- Copy homepage, public assets and CMS-004 module into fixed-htdocs package; retain private-source denial.
- Synthetic HTTP, security, MySQL and responsive markup tests.

## 3. Explicit exclusions

Admin dashboard/editor, create/update/preview/publish screens, news, announcements, banners, events, scholarships, achievements, galleries, media upload, FAQ, navigation manager, rich text/Markdown/HTML interpretation, sitemap/search indexing, official content/branding claims, student data, production schema freeze/migration, hosting certification and deployment.

## 4. Security contract

- The route accepts GET only and a canonical slug matching `[a-z0-9]+(?:-[a-z0-9]+)*`.
- The data service remains the authority for PUBLISHED status and publication window.
- A secondary timestamp read is constrained by page ID, PUBLISHED status, published_at <= NOW(), and valid_until null or > NOW().
- Escape title, summary, page type and body using UTF-8 HTML escaping. Apply line-break conversion only after escaping.
- No raw HTML, Markdown, script, event handler, iframe, form or user-supplied URL is interpreted.
- 404 and 503 responses do not disclose private IDs, draft existence, SQL errors, paths or stack traces.
- HTML responses set nosniff, restrictive CSP, no-referrer, frame denial and no-store.

## 5. Route and compatibility

| Method | Route | Behavior |
| --- | --- | --- |
| GET | `/` | Existing static homepage (index.html) |
| GET | `/pages/{slug}` | Safe published CMS page HTML |
| GET | `/api/v1/public/pages/{slug}` | Existing CMS-003 JSON response, unchanged |
| Existing API routes | Existing behavior | No change |

## 6. Acceptance criteria

| ID | Criterion | Required evidence |
| --- | --- | --- |
| AC-01 | Published page resolves by canonical slug | HTTP/MySQL integration |
| AC-02 | Draft, unpublished, expired and missing pages are not disclosed | Negative HTTP/MySQL tests |
| AC-03 | Title, summary and body render as inert escaped text | XSS payload assertions |
| AC-04 | Multiline plain-text body is readable without HTML interpretation | HTML assertions |
| AC-05 | Static homepage and CMS-003 JSON API remain compatible | Regression and Apache tests |
| AC-06 | Generic 404/503 behavior leaks no internals | HTTP security assertions |
| AC-07 | Fixed-htdocs package includes route, homepage and assets and preserves private-source denial | Package build and Apache smoke |
| AC-08 | Disposable MySQL proves published-only rendering | MySQL integration |
| AC-09 | Responsive public UX is checked at representative viewport breakpoints | CSS/markup assertions for desktop/tablet/mobile breakpoints |
| AC-10 | Source, tests, CI evidence, manifest and reports are archived/read back in GitHub and Dropbox | Dual-archive verification |

## 7. Implementation artifacts

- `reconstruction/cms-004/src/CmsPublicPageController.php`
- `reconstruction/cms-004/tests/http_contract.php`
- `reconstruction/cms-004/tests/mysql_public_rendering.php`
- `.github/workflows/cms-004-public-page-rendering.yml`
- Integration: `reconstruction/rb03-28/bootstrap.php`, `reconstruction/rb03-19/public/index.php`, `reconstruction/rb03-29/build_package.sh`, package `.htaccess` and package smoke tests.

## 8. Production boundary

This work authorizes isolated technical implementation and synthetic testing only. No production migration, database execution, hosting upload, DNS/SSL configuration, official content publication, university role provisioning or student-data processing is authorized.
