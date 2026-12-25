# CMS-008 — Scholarship Information Publishing Foundation

**Work ID:** CMS-008  
**Status:** ACCEPTED / CLOSED — ACC-CMS-008, G1–G10 PASS  
**Governance:** GOV-012 ACCEPTED / CLOSED, 10/10  
**Production approval:** NO

## 1. Objective

Extend the accepted CMS workspace with informational SCHOLARSHIP records and public scholarship listing/detail pages. Reuse the existing CMS page lifecycle and the validated CMS-007 structured-detail/revision pattern. CMS-008 is not an application or scholarship-selection system.

## 2. Included scope

- Immutable SCHOLARSHIP content type.
- General content: title, slug, summary, plain-text body, optional category and CMS publication expiry.
- Structured details: provider name, eligibility summary, required-documents summary, optional opening/closing dates, official source URL, optional public contact and mandatory last-verified date.
- Dedicated CMS_SCHOLARSHIP_READ, CREATE, EDIT, PREVIEW and PUBLISH permissions. Migration must not grant roles.
- Admin Beasiswa navigation, type-isolated list, create/edit, protected preview and distinct-actor publish.
- Public /beasiswa and /beasiswa/{slug}; published-only and unexpired list/detail; bounded search, category filter and pagination.
- Derived scholarship information state: UPCOMING, OPEN, CLOSED or DATE_NOT_PUBLISHED. No manually editable state that can contradict dates.
- Official source/application link is outbound HTTPS only. SIMKAMA does not collect applications or applicant data.
- Text-only, escaped rendering, audit, revision snapshots, exact-scope RBAC and fixed-htdocs integration.

## 3. Data and date semantics

- cms_page.page_type='SCHOLARSHIP' is immutable after creation.
- cms_scholarship_detail is one-to-one with cms_page and stores the current structured scholarship details.
- cms_scholarship_revision stores immutable detail snapshots linked to the exact cms_content_revision created in the same transaction.
- Provider name and official source URL are mandatory. Last-verified date is mandatory and cannot be in the future.
- Eligibility and required-document summaries are optional because the provider may not publish them; if absent, the detail directs the visitor to the official source.
- Opening and closing dates are optional. If both are provided, closing date must not precede opening date.
- State is derived using Asia/Jakarta calendar date: UPCOMING when opening date is in the future; CLOSED when closing date is in the past; OPEN when opening date has arrived and closing date is absent or not passed; otherwise DATE_NOT_PUBLISHED.
- CMS valid_until remains a separate publication-window control. Scholarship closing date does not silently unpublish or delete the record.
- External official source URL must be HTTPS, have a valid host, contain no embedded credentials and be rendered with safe rel attributes.

## 4. Authorization and lifecycle

Permission codes:
- CMS_SCHOLARSHIP_READ
- CMS_SCHOLARSHIP_CREATE
- CMS_SCHOLARSHIP_EDIT
- CMS_SCHOLARSHIP_PREVIEW
- CMS_SCHOLARSHIP_PUBLISH

Every admin operation checks exact active role assignment, permission and SYSTEM / SYSTEM / 1 scope server-side. Permission catalog migration is idempotent and inserts no role grants. Lifecycle remains DRAFT/PUBLISHED only. Publishing requires an actor different from the author. Detail and revision snapshots must commit or roll back together.

## 5. Public contracts

- GET /api/v1/public/scholarships?period=active|closed|all&page=...&page_size=...&category=...&search=...
- GET /api/v1/public/scholarships/{slug}
- GET /beasiswa?period=active|closed|all
- GET /beasiswa/{slug}

Only SCHOLARSHIP + PUBLISHED + published_at <= current UTC + valid_until NULL or future is public. Public list page size defaults to 10 and is capped at 50. Search is bounded and escaped. Active listing includes UPCOMING, OPEN and DATE_NOT_PUBLISHED; closed listing includes CLOSED. Deterministic ordering is mandatory.

## 6. Security and privacy

- No application form, applicant account, file upload, applicant personal data, eligibility screening, ranking, selection, award, recipient, disbursement or appeal workflow.
- No NIK, student ID, GPA, family income, bank details, home address, disability, health or private evidence.
- No arbitrary HTML/Markdown, media uploads, embeds or scripts.
- All public text is output-escaped; body is plain text.
- Strict Origin and CSRF on writes; no token in browser local/session storage or JSON.
- Generic 401/403/404/409/422/503 behavior; no stack traces or SQL details.
- No automated scraping. Real content requires an authorized content owner to verify the official source and date.
- No production schema migration, role grants, account provisioning, real applicant data, hosting upload or deployment.

## 7. Migration and integration

- Add cms_scholarship_detail and cms_scholarship_revision tables with FK/index/check constraints.
- Seed five CMS_SCHOLARSHIP permission catalog entries idempotently; never insert into iam_role_permission.
- Reuse CMS-003 page/revision lifecycle and CMS-007 metadata-revision transaction pattern without changing accepted CMS-003 through CMS-007 behavior.
- Add service, HTTP controller, public controller, bootstrap autoload, front-controller routes, auth permission bootstrap, admin editor, public homepage link and fixed-htdocs package integration.
- CMS-003 through CMS-007 HTTP/MySQL/browser and package regressions must pass.

## 8. Acceptance gates

| Gate | Requirement |
| --- | --- |
| G1 | SCHOLARSHIP type is immutable; provider, URL, last-verified date and date chronology validate correctly. |
| G2 | Idempotent migration creates detail/revision schema and five permissions; zero role grants. |
| G3 | Scholarship detail and revision snapshots are transactionally consistent. |
| G4 | Exact-scope SCHOLARSHIP RBAC, session, CSRF, Origin and separate-actor publication pass. |
| G5 | Admin list/detail/create/edit/preview/publish contracts pass. |
| G6 | Public list/detail enforce type, PUBLISHED, publication window, bounded filters and derived scholarship states. |
| G7 | Browser UI is responsive, keyboard-operable and permission-aware; hidden required fields cannot block other CMS types. |
| G8 | Text escaping, HTTPS URL validation, last-verified date, generic errors and privacy boundary pass. |
| G9 | CMS-003/004/005/006/007 regressions, homepage and fixed-htdocs package checks pass. |
| G10 | CI, checksums, GitHub/Dropbox archives and MPR read-back pass before acceptance; production remains NO. |

## 9. Explicit exclusions

Operational scholarship applications, applicant records, document uploads, eligibility scoring, screening, selection, recipient records, payment/disbursement, monitoring, appeals, external API integrations, automated scraping, notifications, media/gallery, rich text, user/role administration, production migrations, role grants, hosting and deployment.

## 10. Work control

One CMS-008 vertical slice only. No FAQ, organization/UKM, achievement, media, navigation or other CMS work in parallel. No official scholarship records are seeded. If a future authoritative scholarship module becomes available, public CMS must consume a controlled projection with stable source identifiers instead of duplicating transaction records.


## 11. Final acceptance status

**ACC-CMS-008: ACCEPTED / CLOSED — 10/10 gates PASS.** See docs/cms/CMS-008-final-acceptance-report.md and docs/cms/CMS-008-verification-record.md for final CI, package-integrity and archive evidence. Production approval remains NO.
