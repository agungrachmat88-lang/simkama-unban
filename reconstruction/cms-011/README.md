# CMS-011 — SEO Metadata and Indexing Foundation

**Status: IN PROGRESS — implementation and acceptance are not complete.**
**Production approval: NO.**

## Implemented on the isolated branch
- Additive, rerunnable SQL migration adds per-page SEO title/description and matching revision snapshot columns.
- CMS-003 page create/update validation, persistence, admin detail normalization and revision snapshots now carry SEO title/description.
- CMS-007 event and CMS-008 scholarship create/update validation, persistence, publication snapshots and public detail queries now carry the same SEO metadata.
- Admin editor exposes optional SEO title (200 chars) and meta description (320 chars), sends them through existing CMS endpoints, restores saved values on edit, and shows a live escaped-text snippet preview with the approved route path; no roles or permissions were added.
- CMS-004, CMS-006, CMS-007 and CMS-008 public detail renderers emit escaped SEO title/description and a canonical link only when `PUBLIC_CANONICAL_ORIGIN` passes strict HTTPS host/port validation.
- Sitemap detail entries include a `lastmod` derived from the stored publication timestamp; robots excludes `/admin`, `/admin.html`, `/api/`, and `/preview`.
- SEO service enumerates only published pages within their publication/expiry window and maps supported CMS page types to public detail routes.
- Public `/sitemap.xml` and `/robots.txt` controller uses only an explicit `PUBLIC_CANONICAL_ORIGIN`; it never reads the request Host header and fails closed when the origin is missing or invalid.
- Runtime bootstrap registers the SEO module and public endpoints.
- Fixed-htdocs build includes the CMS-011 module.
- Canonical-origin contract test covers HTTPS, port bounds, malformed host labels, path/query/userinfo rejection, CRLF injection and empty origin.
- CI now provisions a disposable MySQL 8.4 service and runs the additive migration twice, checking that all four SEO columns exist exactly once.

## Still open — do not accept yet
- Connect SEO fields to CMS page create/update validation, admin editor, and content revision snapshot writes.
- Render per-page SEO title, description, and canonical link on every supported public detail page; verify HTML escaping.
- Confirm exact public route allowlist and add publication-aware integration tests for news, announcements, events, scholarships, FAQ and CMS pages.
- Test artifacts now cover MySQL migration rerun, publication-window sitemap/robots, CMS-003/004/006/007/008 SEO lifecycle snapshots and renderer output, admin snippet round-trip, browser behavior, regressions and fixed-htdocs package; all must pass on the final PR head before acceptance.
- Confirm robots policy and canonical origin in Railway testing configuration; never use production credentials or data.
- Archive final source, reports and hashes in Dropbox, read back both archives, reconcile MPR, and obtain all ten GOV-015 gates.

The migration is intended for a disposable testing schema only. It grants no IAM permissions and contains no production data. Do not run it against production.

## Environment
Set `PUBLIC_CANONICAL_ORIGIN` to the verified HTTPS public origin (for CI use a synthetic HTTPS origin). Do not derive it from request headers.
