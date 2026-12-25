# CMS-004 — Public CMS Page Rendering Integration

Status: ACCEPTED / CLOSED within the bounded public page rendering scope. Production approval: NO.

Adds a responsive public HTML route `GET /pages/{slug}` that resolves page data through the accepted CMS-003 published-only service. All CMS content is plain text. The renderer escapes text at the output boundary and converts line breaks only after escaping. It does not interpret HTML or Markdown.

## Route behavior
- `GET /` continues to serve the existing static homepage.
- `GET /pages/{slug}` renders a currently published page.
- Missing, draft, unpublished, expired, invalid-slug and unavailable-service states return generic non-disclosing responses.
- `GET /api/v1/public/pages/{slug}` remains the existing CMS-003 JSON endpoint.

## Security
HTML output includes restrictive CSP, nosniff, frame denial, no-referrer and no-store headers. No user-supplied HTML, scripts, external resources or URLs are executed. The page type label is selected from a fixed server-side mapping.

## Verification
- `tests/http_contract.php`: synthetic HTML escaping, route, status, headers, multiline text and responsive breakpoint assertions.
- `tests/mysql_public_rendering.php`: disposable MySQL published-only, draft, expired, future-publication and post-expiry checks.
- `.github/workflows/cms-004-public-page-rendering.yml`: PHP, MySQL, fixed-htdocs, Apache and artifact checks.

No administrator UI, news, media, rich text, official content, student data, production migration or deployment is included.
