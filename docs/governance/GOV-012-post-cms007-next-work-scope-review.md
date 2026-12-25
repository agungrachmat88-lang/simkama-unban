# GOV-012 — Post-CMS-007 Next-Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-012  
**Acceptance ID:** ACC-GOV-012  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — governance review only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-007 baseline and identify the next bounded CMS work item. Verify that completed work is not duplicated, that operational student-affairs transactions are not misrepresented as CMS content, and that any future implementation has clear data, privacy, source-of-truth, security and package dependencies.

**Decision:** Register CMS-008 — Scholarship Information Publishing Foundation — as the next eligible CMS work item, limited to public scholarship information and outbound official-source links. CMS-008 must not implement scholarship application submission, applicant records, document upload, eligibility screening, selection, recipient management or monitoring.

GOV-012 contains no application implementation. CMS-008 is registered NOT STARTED only after GOV-012 closure and MPR reconciliation.

## 2. Baseline reviewed

| Baseline | Verified state | Review consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED — functional scope and content architecture | Defines scholarship information as CMS content; application and selection transactions are separate future modules. |
| CMS-002 | ACCEPTED / CLOSED — public portal/admin UX | Defines PUB-05 scholarship listing/detail; explicitly excludes application form and personal-data collection. |
| CMS-003 | ACCEPTED / CLOSED — CMS Page lifecycle | Reuse DRAFT/PUBLISHED, revisions, audit, strict Origin/CSRF, separate-actor publication and exact-scope RBAC. |
| CMS-004 | ACCEPTED / CLOSED — public rendering | Reuse published-only safe rendering, generic errors and private-source boundary. |
| CMS-005 | ACCEPTED / CLOSED — admin workspace | Reuse existing session, permission bootstrap, responsive admin shell and editor interaction patterns. |
| CMS-006 | ACCEPTED / CLOSED — NEWS/ANNOUNCEMENT | Reuse type-specific content permissions, list/detail, categories and published-only patterns without altering existing behavior. |
| CMS-007 | ACCEPTED / CLOSED — Agenda/Event | Reuse the validated structured-detail/revision pattern where appropriate; do not extend EVENT semantics or reopen the closed scope. |
| GOV-009/GOV-010/GOV-011 | ACCEPTED / CLOSED | Preserve the one-work-item-at-a-time rule and register only one next CMS item. |
| GOV-CR-022 | APPROVED / CLOSED | GitHub Pages automatic deployment remains disabled. No production deployment. |

## 3. Repository and dependency inspection

- Reviewed CMS-001 and CMS-002 module/screen definitions, CMS-003 through CMS-007 specifications and acceptance boundaries, GOV-011 and current MPR.
- Repository code search for SCHOLARSHIP, CMS_SCHOLARSHIP, beasiswa and scholarship application returned no existing implementation matches. This is an index/search observation, not a substitute for schema inspection at CMS-008 execution.
- Current CMS types and permissions are already separated for NEWS, ANNOUNCEMENT and EVENT. No SCHOLARSHIP type, permission family or public scholarship route is registered in the MPR.
- CMS-007 confirms the established pattern for structured one-to-one content details, revision snapshots, immutable type, dedicated permissions and public list/detail.
- No official scholarship data source, approved provider list, content owner, or institutional scholarship application authority matrix is present in the reviewed artifacts.

## 4. Candidate assessment

| Candidate | Value | Readiness/dependencies | Decision |
| --- | --- | --- | --- |
| Scholarship information | High student-facing value; already specified by CMS-001/CMS-002 | Can be safely curated from official provider sources; requires a source URL, last-verified date and content owner before publishing real records. No applicant data needed. | **Recommend CMS-008** |
| FAQ and public contact | Useful and low technical complexity | Requires verified public contact details and approved answers; can reuse CMS page lifecycle. | Defer as CMS-009 candidate |
| Organization / UKM directory | High value | Requires an authoritative approved organization list, current active/inactive status, and public-field approval. Avoid inventing organizational facts. | Defer until source and owners confirmed |
| Achievement showcase | High value | Requires authoritative verification source and explicit public identity/privacy approval; no private evidence disclosure. | Defer until verified data and consent/approval rules exist |
| Media library / gallery | Visual value | Requires secure file storage, allowlist/MIME/content validation, licensing/photographer credit, privacy review, orphan-reference checks and package-boundary design. | Defer; separate security review required |
| Navigation / SEO manager | Improves maintainability | Requires route allowlist, canonical route inventory, loop/broken-link detection, metadata policy and site-settings dependencies. | Defer until public route inventory stabilizes |

## 5. CMS-008 recommended bounded scope

**Work item:** CMS-008 — Scholarship Information Publishing Foundation.

Included:
- Immutable SCHOLARSHIP content type using the existing CMS page lifecycle.
- Structured scholarship detail: provider, eligibility summary, required-documents summary, opening/closing dates where officially published, official source URL, optional public contact, and last-verified date.
- Dedicated CMS_SCHOLARSHIP_READ, CREATE, EDIT, PREVIEW and PUBLISH permission catalog; migration must not grant roles.
- Admin Beasiswa navigation, type-isolated list, create/edit, protected preview and distinct-actor publish.
- Public /beasiswa and /beasiswa/{slug} routes; published-only, unexpired detail and listing; bounded search/category/pagination.
- Derived information state: UPCOMING, OPEN, CLOSED or DATE_NOT_PUBLISHED based on supplied official dates; no manually editable status that conflicts with dates.
- Outbound HTTPS official-source/application link only. The user leaves SIMKAMA for the provider's independently governed process.
- Plain-text/escaped content, audit, revision snapshots, exact-scope RBAC, package integration and CMS-003 through CMS-007 regressions.

## 6. Mandatory CMS-008 exclusions

- No in-app scholarship application, applicant account, application form, document upload or storage.
- No collection of NIK, student ID, GPA, family income, bank details, addresses, disability, health, or other applicant personal data.
- No eligibility screening, ranking, selection, award decisions, recipient lists, disbursement, monitoring or appeal workflow.
- No automated scraping or copying of provider websites; source content must be verified by an authorized content owner.
- No invented scholarship providers, dates, requirements, contacts, official policies or university approval.
- No production migration, production role grants, user provisioning, real applicant data, hosting upload or deployment.

## 7. Data, privacy and source-of-truth controls

1. CMS-008 is informational publication only; it is not the authoritative application/selection system.
2. Every real scholarship record requires a verified official source URL and a recorded last-verified date before publication.
3. Where a future authoritative scholarship module exists, public CMS must consume a controlled projection using stable source identifiers rather than duplicate transaction records.
4. The provider's external application process remains outside SIMKAMA. The CMS stores only approved public descriptive information and the outbound URL.
5. Provider URLs must be HTTPS, have a valid host and no embedded credentials; external links must use safe rel attributes.
6. Opening/closing dates are optional if the provider does not publish them. If both exist, closing must be later than opening. A date-unknown opportunity must not be falsely labelled OPEN.
7. No personal applicant data or private attachments are accepted in the CMS-008 content model.

## 8. Dependencies and execution gates

Before CMS-008 implementation:
- Re-read current CMS page DDL, content revision DDL, permission schema and RBAC scope conventions; do not assume prior migrations' exact shape.
- Confirm that no scholarship table/type/route has appeared since this review.
- Define and test the scholarship detail/revision data model and migration idempotence on disposable MySQL/MariaDB only.
- Reuse CMS-007's transactionally linked metadata-revision pattern where technically appropriate.
- Define date semantics, public-source verification fields, HTTPS URL validation, publication expiry and deterministic listing order.
- Keep source content empty until an authorized owner provides verified provider details.
- Add CMS-003 through CMS-007 HTTP/MySQL/browser/package regressions.
- Archive source/specification, tests, acceptance report and package evidence to GitHub and Dropbox; read back both and reconcile MPR before CLOSED.

## 9. GOV-012 acceptance matrix

| Gate | Requirement | Result |
| --- | --- | --- |
| G1 | CMS-001 through CMS-007 and GOV-009 through GOV-011 baseline recovered and reviewed. | PASS |
| G2 | Existing completed work and repository code searched for scholarship duplication. | PASS |
| G3 | Remaining CMS candidates compared by value, source-of-truth and dependency readiness. | PASS |
| G4 | Scholarship information distinguished from operational application/selection transactions. | PASS |
| G5 | CMS-008 scope, fields, permissions, routes and publication behavior bounded. | PASS |
| G6 | Privacy, external-source verification and public-data controls defined. | PASS |
| G7 | Operational workflows, sensitive data, media and unverified official content explicitly excluded. | PASS |
| G8 | Implementation, migration, regression and package dependencies identified. | PASS |
| G9 | Next eligible work item and deferred candidates ordered; no other work item activated. | PASS |
| G10 | GitHub/Dropbox governance record and MPR synchronized, read back and accepted. | PASS |

## 10. Final decision

**GOV-012: ACCEPTED / CLOSED — 10/10 review criteria PASS.**

CMS-008 — Scholarship Information Publishing Foundation — is registered as the sole next CMS work item, status NOT STARTED. No CMS-008 implementation is included in GOV-012. Operational scholarship application/selection remains a separate future module requiring its own scope review and institutional authority.

The next CMS work must be CMS-008 only. Do not start FAQ, organization/UKM, achievement, media, navigation or other modules in parallel. Production approval remains NO.
