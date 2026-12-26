# CMS-011 — SEO Metadata and Indexing Foundation

Status: implementation candidate; acceptance pending. Production approval: NO.

## Scope
- Additive one-to-one `cms_page_seo` metadata table plus additive SEO snapshot columns in `cms_content_revision`; existing CMS content, workflow and publication state remain authoritative.
- SEO title and description, same-origin canonical path, independent index/follow directives for CMS page and NEWS/ANNOUNCEMENT detail renderers.
- Existing editorial list/detail pages keep their routes and now emit SEO/Open Graph/Twitter metadata.
- Public `GET /sitemap.xml` and `GET /robots.txt`.
- Sitemap includes only currently published, not-yet-expired CMS page records; excludes pages with `robots_index=0`.
- Default paths: NEWS `/news/{slug}`, ANNOUNCEMENT `/announcements/{slug}`, other supported pages `/pages/{slug}`.
- Canonical origin is configured by `PUBLIC_CANONICAL_ORIGIN`, HTTPS origin only. Host headers are never used to construct canonical URLs.

## Migration
Apply migrations in numeric order (`001_cms_page_seo.sql`, then `002_cms_seo_revision_snapshots.sql`) only to a disposable database copied from the exact current candidate schema. Both are additive and intentionally non-idempotent. They require existing `cms_page`, `cms_content_revision` and `iam_pengguna` tables. No production execution is authorized.

## Service contract
`CmsSeoService::save(actorId, pageId, input, ip)` requires existing `CMS_PAGE_EDIT` authorization at SYSTEM/SYSTEM/1. It cannot publish, unpublish or modify page content. Canonical paths must be same-origin absolute paths without query, fragment, protocol-relative prefix or control characters.

## API contract
- `PUT /api/v1/cms/pages/{id}/seo` saves SEO metadata for an existing page and appends an SEO-aware content revision.
- Protected page detail returns the current SEO metadata to the admin workspace.
- Metadata is consumed by both CMS-004 page rendering and CMS-006 news/announcement detail rendering.
- SEO edits append a new row to the existing `cms_content_revision` stream, preserving content and SEO metadata in one version sequence.
- Uses the existing CMS session cookie, same-origin HTTPS Origin check and CSRF token.
- Reuses the existing page-type-specific edit permission and audit log; no new role or permission seed is introduced.

## Public routes
- `GET /robots.txt`
- `GET /sitemap.xml`
- Existing page renderer retains published-only CMS-003 lookup.

## Configuration
Set `PUBLIC_CANONICAL_ORIGIN=https://<approved-public-host>`. Do not include a path, credentials, query or fragment. No fallback to request Host is permitted.

## Acceptance boundary
Requires PHP lint, migration execution on a disposable MySQL schema, HTTP checks for publication/expiry/noindex/canonical-host behavior, CMS-003–CMS-010 regression suite, and fixed-htdocs package validation. No official content, production data, hosting upload or deployment is included.
