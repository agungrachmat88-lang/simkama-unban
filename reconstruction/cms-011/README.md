# CMS-011 — SEO Metadata and Indexing Foundation

Status: implementation candidate; acceptance pending. Production approval: NO.

## Scope
- Additive one-to-one `cms_page_seo` metadata table; existing CMS content, workflow and publication state remain authoritative.
- SEO title and description, same-origin canonical path, independent index/follow directives.
- Public `GET /sitemap.xml` and `GET /robots.txt`.
- Sitemap includes only currently published, not-yet-expired CMS page records; excludes pages with `robots_index=0`.
- Default paths: NEWS `/news/{slug}`, ANNOUNCEMENT `/announcements/{slug}`, other supported pages `/pages/{slug}`.
- Canonical origin is configured by `PUBLIC_CANONICAL_ORIGIN`, HTTPS origin only. Host headers are never used to construct canonical URLs.

## Migration
Apply `migrations/001_cms_page_seo.sql` only to a disposable database copied from the exact current candidate schema. It is additive and intentionally non-idempotent. It requires existing `cms_page` and `iam_pengguna` tables. No production execution is authorized.

## Service contract
`CmsSeoService::save(actorId, pageId, input, ip)` requires existing `CMS_PAGE_EDIT` authorization at SYSTEM/SYSTEM/1. It cannot publish, unpublish or modify page content. Canonical paths must be same-origin absolute paths without query, fragment, protocol-relative prefix or control characters.

## Public routes
- `GET /robots.txt`
- `GET /sitemap.xml`
- Existing page renderer retains published-only CMS-003 lookup.

## Configuration
Set `PUBLIC_CANONICAL_ORIGIN=https://<approved-public-host>`. Do not include a path, credentials, query or fragment. No fallback to request Host is permitted.

## Acceptance boundary
Requires PHP lint, migration execution on a disposable MySQL schema, HTTP checks for publication/expiry/noindex/canonical-host behavior, CMS-003–CMS-010 regression suite, and fixed-htdocs package validation. No official content, production data, hosting upload or deployment is included.
