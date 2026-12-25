# CMS-009 — FAQ Public Directory and Discovery Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-009  
**Status:** IMPLEMENTATION IN PROGRESS — isolated candidate  
**Governance:** GOV-013 ACCEPTED / CLOSED  
**Production approval:** NO

## 1. Objective

Provide a public, read-only FAQ directory and discovery experience using existing cms_page records with page_type='FAQ'. Reuse CMS-003 publication lifecycle and CMS-004 canonical page rendering. No new FAQ authoring lifecycle or database table is introduced.

## 2. Public routes

| Method | Route | Contract |
| --- | --- | --- |
| GET | /faq | Responsive HTML directory with bounded search, category filter and pagination |
| GET | /api/v1/public/faq | JSON list with safe public fields and pagination metadata |
| GET | /pages/{slug} | Existing CMS-004 canonical FAQ detail renderer; unchanged |

No /faq/{slug} route is created. FAQ detail links must target /pages/{slug}.

## 3. Data and visibility contract

Use existing cms_page fields only: slug, title, summary, body, category, page_type, status, published_at and valid_until.

Public list predicate is strictly:
page_type='FAQ' AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW()).

Only public response fields are permitted: slug, title, summary, category, published_at, plus page, page_size, total and page_count. Do not expose internal IDs, author/reviewer IDs, revision IDs, audit data, scope details or draft state.

## 4. Query controls

- Search: optional UTF-8 string, maximum 100 bytes; searches title and summary.
- Category: optional UTF-8 string, maximum 80 characters; exact match.
- Page: integer 1–10,000.
- Page size: integer 1–50; default 10.
- Deterministic order: published_at DESC, id DESC.
- Prepared SQL statements; LIKE wildcard characters are escaped before binding.
- Invalid query parameters return generic HTTP 400. Unexpected data-service errors return generic HTTP 503 without database or stack details.

## 5. HTML and security

- FAQ question/title, summary and category are plain text and escaped with UTF-8 HTML escaping.
- Search and category form values are escaped.
- The directory is read-only and requires no authentication.
- The public directory does not change CMS-003 permissions, authoring, audit, revision or distinct-actor publication.
- HTML response uses no-store, nosniff, frame denial, no-referrer and restrictive CSP.
- No HTML/Markdown interpretation, attachments, media, comments or user-submitted questions.

## 6. Homepage discovery

Add a navigation entry to /faq. The homepage does not fabricate FAQ previews or sample questions. A future live preview is out of scope unless it can be rendered exclusively from currently published FAQ data and is separately accepted. Existing homepage sections and CMS-004 through CMS-008 routes remain unchanged.

## 7. Explicit exclusions

- New FAQ table, migration, content type, permission family, roles or authoring UI.
- Duplicate FAQ detail route.
- Public contact directory or unverified institutional contact values.
- Rich text, media, attachments, user-submitted questions, comments, chatbot, ratings or helpdesk.
- Official FAQ answers or institutional policies invented or seeded by this technical work.
- Production database migration, production credentials, role grants, student/staff data, hosting upload, DNS/SSL or deployment.

## 8. Acceptance gates

| ID | Gate | Required evidence |
| --- | --- | --- |
| G1 | Existing CMS page record reuse | Service uses FAQ records; no migration/table/new type/permission family |
| G2 | Published-only isolation | MySQL proves FAQ-only, PUBLISHED, current publication window |
| G3 | Safe bounded search/filter/pagination | MySQL and HTTP contract tests |
| G4 | Canonical FAQ detail links | HTML contract links only to /pages/{slug} |
| G5 | Safe output and generic errors | XSS escaping, invalid query and service failure contract |
| G6 | Homepage/navigation | FAQ navigation entry; no fabricated FAQ preview/content |
| G7 | Existing lifecycle/security unchanged | CMS-003–CMS-008 regression contracts pass |
| G8 | Package boundary | Fixed-htdocs package includes public module privately and excludes tests |
| G9 | CI and archive | Workflow green; source, tests, spec, evidence and report archived/read back |
| G10 | Governance acceptance | GitHub/Dropbox MPR synchronized; internal acceptance; production remains NO |

## 9. Implementation files

- reconstruction/cms-003/src/CmsPageService.php — public FAQ list read model
- reconstruction/cms-009/src/CmsFaqPublicController.php — HTML and JSON routes
- reconstruction/cms-009/tests/http_contract.php
- reconstruction/cms-009/tests/mysql_public_faq.php
- reconstruction/rb03-19/public/index.php and reconstruction/rb03-28/bootstrap.php — route/autoload integration
- reconstruction/rb03-29/build_package.sh — private fixed-htdocs package inclusion
- index.html — FAQ navigation entry
- .github/workflows/cms-009-faq-public-directory.yml

## 10. Production boundary

All work is an isolated technical candidate. No production migration, production database operation, official FAQ content publication, institutional role provisioning, hosting upload or deployment is authorized.
