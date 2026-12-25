# CMS-011 — SEO Metadata and Indexing Foundation

**Status: IN PROGRESS — implementation and acceptance are not complete.**
**Production approval: NO.**

## Implemented on the isolated branch
- Additive, rerunnable SQL migration adds per-page SEO title/description and matching revision snapshot columns.
- SEO service enumerates only published pages within their publication/expiry window and maps supported CMS page types to public detail routes.
- Public `/sitemap.xml` and `/robots.txt` controller uses only an explicit `PUBLIC_CANONICAL_ORIGIN`; it never reads the request Host header and fails closed when the origin is missing or invalid.
- Runtime bootstrap registers the SEO module and public endpoints.
- Fixed-htdocs build includes the CMS-011 module.
- Canonical-origin contract test covers HTTPS, port, path/query/userinfo rejection and empty origin.

## Still open — do not accept yet
- Connect SEO fields to CMS page create/update validation, admin editor, and content revision snapshot writes.
- Render per-page SEO title, description, and canonical link on every supported public detail page; verify HTML escaping.
- Confirm exact public route allowlist and add publication-aware integration tests for news, announcements, events, scholarships, FAQ and CMS pages.
- Add MySQL disposable migration/lifecycle tests, sitemap and robots HTTP tests, browser tests, all CMS regressions, and clean fixed-htdocs package validation.
- Confirm robots policy and canonical origin in Railway testing configuration; never use production credentials or data.
- Archive final source, reports and hashes in Dropbox, read back both archives, reconcile MPR, and obtain all ten GOV-015 gates.

The migration is intended for a disposable testing schema only. It grants no IAM permissions and contains no production data. Do not run it against production.

## Environment
Set `PUBLIC_CANONICAL_ORIGIN` to the verified HTTPS public origin (for CI use a synthetic HTTPS origin). Do not derive it from request headers.
