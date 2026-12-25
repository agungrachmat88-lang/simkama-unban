# GOV-008 — CMS Next-Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-008  
**Decision type:** Internal Product Owner scope/dependency review  
**Status:** ACCEPTED / CLOSED — review and registration only  
**Date:** 25 December 2026

## 1. Purpose

Review the accepted CMS-001, CMS-002 and CMS-003 baselines, inspect the current repository integration, identify the next highest-value bounded CMS work item, and register it without reopening accepted work.

## 2. Evidence reviewed

- Dropbox Master Project Register, current revision 169 at review start; section 2, section 9 and section 18 read back.
- CMS-001 functional scope and content architecture, GitHub source read back.
- CMS-002 Administrator Dashboard & Public Portal UX Specification, Dropbox Paper source read back; sections 4–17 inspected.
- CMS-003 page-management specification and final acceptance report read back.
- GitHub repository `agungrachmat88-lang/simkama-unban`, branch `main`.
- `reconstruction/cms-003/README.md` and `CmsPageHttpController.php`.
- `reconstruction/rb03-19/public/index.php`, `reconstruction/rb03-29/README.md`, root `README.md`.
- Current frontend entrypoint `index.html` and public assets are described by the root README as a static MVP; no CMS-backed public HTML page renderer is documented as delivered.

## 3. Current verified baseline

CMS-001 and CMS-002 are accepted requirements/UX specifications. CMS-003 is accepted for backend page lifecycle only: draft creation/update, protected preview, separate-actor publication, revision snapshots, audit events and published-only public JSON read at `GET /api/v1/public/pages/{slug}`.

The current HTTP controller returns JSON for the public endpoint. Its documented content contract is plain text; clients must render body as text and must not inject it as HTML. The root public frontend remains a static MVP. Therefore, public page content can be published through the backend candidate but is not yet rendered as a CMS-driven public HTML page by the current static frontend.

## 4. Candidate next work and rationale

**CMS-004 — Public CMS Page Rendering Integration**

Implement a bounded public-facing HTML page route that reads only currently published CMS pages through the existing accepted CMS service/data contract and renders them safely using the existing fixed-htdocs application package.

This is the smallest coherent next vertical slice because it closes the gap between the already accepted publication API and the public portal without expanding into the administrator dashboard or other content modules.

## 5. Proposed CMS-004 scope

Included:
- Resolve a public page by canonical slug through the existing CMS page service/repository contract.
- Render a responsive public HTML page using the current portal design language and shared public shell where practical.
- Render title, summary, publication metadata and body as escaped plain text; preserve safe line breaks without interpreting HTML/Markdown.
- Return a non-disclosing 404 for absent, draft, unpublished, expired or otherwise non-public pages.
- Return a generic service-unavailable response when the data service cannot safely answer.
- Preserve the existing static homepage and existing API routes.
- Integrate the route into the fixed-htdocs package builder and private/public boundary.
- Add deterministic HTTP, security and disposable-MySQL tests using synthetic content.
- Verify that public pages contain no draft content and that HTML/script payloads are rendered as inert text.

## 6. Explicit exclusions

- Browser-based CMS administrator dashboard/editor.
- Create/update/preview/publish administration screens.
- News, announcements, banners, events, scholarships, achievements, galleries, media upload, FAQ, navigation manager or site settings.
- Rich-text/Markdown rendering, arbitrary HTML, embedded scripts, or user-supplied HTML.
- SEO sitemap generation and search indexing beyond basic safe page metadata.
- Institutional content, official university identity/branding claims, real operator accounts or student personal data.
- Production schema freeze/migration, hosting certification, deployment, DNS/SSL or production activation.

## 7. Dependencies and readiness

| Dependency | Current evidence | Readiness |
| --- | --- | --- |
| CMS page lifecycle and published-only read service | CMS-003 accepted; API contract and MySQL lifecycle tests passed | PASS |
| PHP bootstrap and HTTP front controller | Integrated in accepted reconstructed baseline; public API route is dispatched | PASS |
| Fixed-htdocs package structure | Candidate package and smoke tests exist; actual provider account remains unverified | PASS WITH LIMITATION |
| Public UX/design specification | CMS-002 accepted; public page and responsive behavior specified | PASS |
| Production database and hosting | Candidate schema only; actual host/account and production DB not certified | NOT A DEPENDENCY for isolated candidate tests; BLOCKED for production release |
| Official public content and branding | Not verified/provisioned | NOT A DEPENDENCY for synthetic tests; BLOCKED for official content release |

## 8. Security and quality controls

- Public reads must enforce publication state and publication window in the service/data layer, not merely in the template.
- Escape all text at the HTML output boundary. No `innerHTML`, `echo` of untrusted markup, or HTML interpretation of the body.
- Keep API JSON behavior backward-compatible.
- Do not reveal database errors, private page IDs, draft existence, stack traces or internal paths.
- Test missing slug, draft slug, expired page, malicious title/summary/body, Unicode and multiline body.
- Preserve private PHP source denial and fixed-htdocs document-root behavior.
- Use only synthetic content in CI and disposable databases.

## 9. Proposed acceptance criteria for CMS-004

| ID | Criterion | Required evidence |
| --- | --- | --- |
| AC-01 | Published page resolves by canonical slug | HTTP integration test |
| AC-02 | Draft/unpublished/expired/missing pages are not disclosed | Negative HTTP tests |
| AC-03 | Title, summary and body render as inert escaped text | XSS payload assertions |
| AC-04 | Multiline plain-text body is readable without HTML interpretation | Rendering assertions |
| AC-05 | Existing static homepage and CMS JSON API remain compatible | Regression tests |
| AC-06 | Generic 404/503 behavior does not leak internals | HTTP security assertions |
| AC-07 | Fixed-htdocs package includes the route and preserves private-source denial | Package build and Apache smoke test |
| AC-08 | Disposable MySQL lifecycle proves published-only rendering | Database integration tests |
| AC-09 | Responsive/public UX behavior is checked at representative viewport sizes | Browser or equivalent UI test evidence |
| AC-10 | Source, tests, CI evidence, manifest and reports are archived and read back in GitHub and Dropbox | Dual-archive verification |

## 10. Work sequencing decision

- GOV-008 is the current review item and is accepted/closed when its review artifact and both register records are archived and read back.
- CMS-004 is registered as NOT STARTED / READY with the scope above. No implementation is claimed by this review.
- CMS-004 may begin as the sole active Work ID after GOV-008 closure.
- The next CMS work after CMS-004 must receive a separate scope/dependency review.
- CMS-001, CMS-002 and CMS-003 remain ACCEPTED/CLOSED and must not be reopened absent a proven defect and controlled change.

## 11. Production and institutional boundary

This review authorizes internal technical design and isolated implementation/testing only. It does not approve production database migration, schema freeze, hosting activation, deployment, official content publication, university role provisioning or student-data processing. The RB03-17 schema remains a newly reconstructed technical candidate, not an approved production schema.

## 12. Internal decision

**Decision:** ACCEPT the CMS-004 scope and dependency baseline for planning.  
**Internal Product Owner approval:** Approved by delegated AI Product Owner within the project's internal delegation.  
**CMS-004 status:** NOT STARTED / READY — implementation not yet begun.  
**GOV-008 status:** ACCEPTED / CLOSED after dual-archive verification.

## 13. GOV-008 acceptance criteria

| ID | Acceptance criterion | Evidence | Result |
| --- | --- | --- | --- |
| AC-01 | Authoritative Dropbox MPR state inspected | Revision 169 baseline and CMS-003 section read-back | PASS |
| AC-02 | CMS-001 scope baseline inspected | GitHub source read-back | PASS |
| AC-03 | CMS-002 UX and dependencies inspected | Dropbox Paper sections 4–17 read-back | PASS |
| AC-04 | CMS-003 implementation boundary inspected | Specification, final report, controller and README read-back | PASS |
| AC-05 | Current public frontend and routing inspected | Root README, public front controller and package README read-back | PASS |
| AC-06 | Concrete next gap identified without reopening closed work | Static frontend versus published-only JSON endpoint gap documented | PASS |
| AC-07 | Next work scope and exclusions are bounded | CMS-004 included/excluded scope documented | PASS |
| AC-08 | Dependencies and production blockers are distinguished | Readiness matrix and production boundary documented | PASS |
| AC-09 | Measurable CMS-004 acceptance criteria defined | AC-01 through AC-10 in section 9 | PASS |
| AC-10 | Review artifact and MPR records archived and read back | GitHub and Dropbox artifacts and MPR section 19 verified | PASS |

**Acceptance ID:** ACC-GOV-008 — ACCEPTED / CLOSED. **Result:** 10/10 criteria PASS. This acceptance covers review, scope definition and registration only; it does not represent CMS-004 implementation.
