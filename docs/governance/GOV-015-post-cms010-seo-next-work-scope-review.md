# GOV-015 — Post-CMS-010 SEO and Next-Work Scope/Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-015  
**Acceptance ID:** ACC-GOV-015  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — governance review and single next-work registration only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-010 baseline, GOV-014 decision, current public routes and rendering, page data/revision model, admin workspace, package integration, SEO/indexing gaps and deferred candidate dependencies. Select and register no more than one next bounded CMS implementation item. Do not reopen accepted work, implement application code, or authorize production changes.

**Decision:** Register **CMS-011 — SEO Metadata and Indexing Foundation** as the sole next CMS implementation item after GOV-015 closure and Master Project Register reconciliation. The bounded scope implements shared per-content SEO title and meta description, canonical URL generation, public sitemap and robots directives over existing supported public routes and publication lifecycle. It does not implement general site settings or media management.

## 2. Baseline reviewed

- CMS-001 defines CMS-13 SEO and sharing metadata: per-page SEO title, meta description, canonical slug, social sharing image, sitemap and robots directives based on publication state; non-public content must not be indexed.
- CMS-002 defines ADM-13 SEO metadata management, snippet preview, validation, canonical public URL and exclusion of draft/private/archived pages.
- CMS-003 through CMS-005 provide the shared CMS page lifecycle, revisions, public rendering and authenticated admin workspace.
- CMS-006 through CMS-008 extend the common `cms_page` record for news, announcements, events and scholarships with public published-only routes.
- CMS-009 provides public FAQ discovery and canonical `/pages/{slug}` detail links.
- CMS-010 provides managed public navigation and a strict route policy. It remains accepted and is not reopened.
- GOV-CR-022 and prior project governance preserve the boundary that production deployment is not approved.

## 3. Verified current-state findings

### 3.1 Public route inventory

The current front controller and accepted public controllers expose these public route families:

| Content family | Public route |
| --- | --- |
| Homepage | `/` |
| News | `/news`, `/news/{slug}` |
| Announcements | `/announcements`, `/announcements/{slug}` |
| Agenda/events | `/agenda`, `/agenda/{slug}` |
| Scholarships | `/beasiswa`, `/beasiswa/{slug}` |
| FAQ | `/faq`, detail through `/pages/{slug}` |
| General/service/profile and other eligible CMS pages | `/pages/{slug}` |

API, authentication, identity-binding, admin and private-package paths are not public SEO targets. Search/filter/pagination query variants must not create duplicate canonical sitemap entries.

### 3.2 SEO metadata model is incomplete

The reconstructed `cms_page` definition contains slug, title, summary, body, page type, status, author/reviewer, publication and expiry timestamps. It does not define SEO title or meta-description fields. The baseline `cms_content_revision` stores slug/title/body/status and does not snapshot SEO metadata. CMS-006 adds category and category snapshot; CMS-007 and CMS-008 add structured detail/revision records, but no shared SEO fields.

The current CMS admin form and JavaScript do not expose SEO title or meta description fields. Existing public controllers emit generic/static `title` and `description` values, with some page-level fallback to summary; they do not provide one consistent per-content SEO contract or canonical link contract.

### 3.3 Sitemap and robots are absent

The current GitHub main tree contains no root `robots.txt`, `sitemap.xml`, sitemap controller/service or SEO workflow. Existing `meta name="robots"` tags are static page markup and are not a substitute for crawl directives or a publication-aware sitemap.

### 3.4 Canonical-origin dependency

The front controller consumes `APP_ORIGIN` for authentication Origin validation. The inspected public route integration does not establish a separate verified canonical public-site origin. Canonical URLs and absolute sitemap locations must therefore use a new explicit `PUBLIC_CANONICAL_ORIGIN` configuration value; they must never be derived from an untrusted request Host header. The implementation must fail closed when this value is missing, malformed or not HTTPS in production. CI may use an isolated synthetic HTTPS origin. No production hostname is asserted by this review.

### 3.5 Publication and privacy dependencies are available

The accepted CMS services already enforce published status and publication windows for public reads. CMS-011 must reuse those predicates and route mappings. Draft, expired, private, preview, API, admin and private-package content must not appear in the sitemap or be marked indexable. Robots directives are crawler guidance, not an access-control mechanism; existing server-side authorization and private-source denial remain authoritative.

### 3.6 Deferred candidates

| Candidate | Decision | Evidence / prerequisite |
| --- | --- | --- |
| SEO metadata and indexing | SELECT CMS-011 | Explicit CMS-001/CMS-002 requirement; public route and publication lifecycle exist; missing metadata fields, canonical contract, sitemap and robots are verified gaps. |
| Public contact directory | DEFER | No authorized content owner or verified official values/publication rules. |
| Organization / UKM directory | DEFER | No authoritative organization register, approved public fields or update owner. |
| Achievement showcase | DEFER | Requires authoritative verification, privacy review, consent and private-evidence controls. |
| Media library / gallery | DEFER | Requires upload/storage threat model, content validation, malware handling, licensing, privacy and orphan-reference controls. |
| General site settings | DEFER | No verified settings authority or approved institutional values; must not be bundled into SEO. |

## 4. CMS-011 registered scope

**Work ID:** CMS-011  
**Title:** SEO Metadata and Indexing Foundation  
**Status after GOV-015 closure:** REGISTERED / NOT STARTED — sole next CMS implementation item.

### Included

1. Add optional SEO title and meta-description fields to the shared CMS page authoring model, with bounded UTF-8 validation and deterministic fallback to the existing content title and summary.
2. Snapshot SEO fields in the existing content revision lifecycle; create/update/publish must preserve the same audit, revision and separate-actor publication controls.
3. Expose the fields in the existing permission-aware admin page editor for supported page types. Reuse existing CMS create/edit permissions; do not add role grants or a second authoring lifecycle.
4. Generate escaped HTML title, description and canonical link metadata for public detail pages. Canonical paths are derived from the approved route map and slug; arbitrary user-supplied canonical hosts or paths are not accepted.
5. Provide stable public `/sitemap.xml` and `/robots.txt` endpoints. Sitemap includes only approved public route families and currently published, in-window detail records. Exclude query variants, drafts, expired/private records, previews, APIs and admin/private paths.
6. Use explicit `PUBLIC_CANONICAL_ORIGIN` configuration for absolute canonical and sitemap URLs. Never trust the request Host header. Fail closed if the origin is missing or invalid; production must require an institutionally verified HTTPS origin.
7. Robots directives identify public crawl boundaries and private path exclusions, while explicitly preserving server-side authorization as the actual security boundary.
8. Preserve CMS-003–CMS-010 behavior, static homepage compatibility and fixed-htdocs private-source boundaries.
9. Add disposable-MySQL migration/provenance, metadata lifecycle, HTTP, sitemap/robots, route allowlist, security, browser, regression and clean-package tests.
10. Archive specification, source, evidence and acceptance report in GitHub/Dropbox; read both back and reconcile both MPR copies before acceptance.

### Explicit exclusions

- Social sharing image upload/selection, media library and gallery; these depend on a separately reviewed media-storage and privacy foundation.
- General site settings, logo/brand management, institutional contact/social values, theme and homepage configuration.
- Search-engine account registration or submission, analytics, ranking guarantees and third-party tracking.
- User/role administration, production role grants, official institutional content, production schema migration, production credentials, real student/staff data, hosting upload, DNS/SSL or deployment.
- Changes to accepted CMS-001 through CMS-010 behavior except the minimum backward-compatible metadata and route integration.

## 5. CMS-011 mandatory implementation gates

| Gate | Required evidence |
| --- | --- |
| G1 — Schema and migration provenance | Additive migration verified against clean disposable MySQL baseline; no production DDL. |
| G2 — Metadata validation and fallback | SEO title/description bounds, UTF-8, escaping and deterministic title/summary fallback pass. |
| G3 — Revision and lifecycle integrity | Metadata create/edit/publish snapshots, audit and distinct-actor publication remain consistent. |
| G4 — Canonical-origin safety | Explicit HTTPS `PUBLIC_CANONICAL_ORIGIN`; no Host-header trust; missing/invalid origin fails closed. |
| G5 — Canonical route integrity | Canonical paths map only to supported public routes; query/filter variants and unsafe targets excluded. |
| G6 — Sitemap publication integrity | Only currently published, in-window public records and approved listing routes; no draft/private/expired/API/admin entries. |
| G7 — Robots and response safety | Correct content types, XML escaping, crawler directives and private-path exclusion; no reliance on robots for authorization. |
| G8 — Admin and public rendering | Permission-aware SEO fields, accessible UI, safe metadata output and CMS-003–CMS-010 behavior preserved. |
| G9 — Regression and package | Disposable DB, HTTP, browser, regression, fixed-htdocs and private-source exclusion tests pass. |
| G10 — Evidence and governance closure | CI/checksums, GitHub/Dropbox source and report read-back, both MPR copies synchronized; production remains NO. |

## 6. GOV-015 acceptance matrix

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV15-01 | Latest MPR and CMS-010 closure recovered | PASS | GitHub MPR and Dropbox MPR read-back; CMS-010 report and merge evidence |
| GOV15-02 | CMS-001/CMS-002 SEO requirements inspected | PASS | CMS-13 and ADM-13 specify per-page metadata, canonical URLs, sitemap and indexing exclusions |
| GOV15-03 | Accepted CMS-003–CMS-010 baseline inspected without reopening work | PASS | Current specifications, reports and merged runtime inspected |
| GOV15-04 | Current public route families verified | PASS | Public front controller and CMS-004/006/007/008/009 controllers inspected |
| GOV15-05 | Missing SEO schema/revision/admin contract verified | PASS | RB03-15 DDL, CMS-006 migration, CMSPageService, admin.html and assets/admin.js inspected |
| GOV15-06 | Sitemap and robots implementation status verified | PASS | Current main tree has no robots.txt, sitemap.xml or corresponding controller/service |
| GOV15-07 | Canonical-origin and publication-window dependencies assessed | PASS | APP_ORIGIN is used for auth Origin; separate public canonical origin absent; existing published-window predicates available |
| GOV15-08 | Deferred candidates assessed against evidence | PASS | Contact, organization/UKM, achievement, media/gallery and site settings prerequisites recorded |
| GOV15-09 | One bounded next work item selected with exclusions and gates | PASS | CMS-011 scope, canonical-origin contract, 10 implementation gates and social-image/site-settings exclusions defined |
| GOV15-10 | One-work-item and production controls preserved | PASS | GOV-015 is governance-only; CMS-011 registered only after closure; production approval NO |

## 7. Final decision

**ACC-GOV-015: ACCEPTED / CLOSED — 10/10 review criteria PASS.**

CMS-011 — SEO Metadata and Indexing Foundation — is registered as the sole next CMS implementation item after GOV-015 closure and Master Project Register reconciliation. No CMS-011 implementation is included in GOV-015. No other CMS work item is active or registered.

The technical selection does not assert an official production hostname. A verified HTTPS canonical origin is a mandatory CMS-011 implementation prerequisite for production; absent or invalid configuration must fail closed. The implementation may use a synthetic HTTPS origin in isolated CI. Social sharing images remain deferred until media storage and privacy controls are separately reviewed.

GOV-015 is an internal delegated Product Owner governance decision only. It does not grant institutional authority, create production roles, execute a production migration or authorize publication/deployment.

**Production approval: NO.**
