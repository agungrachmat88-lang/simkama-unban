# F-02 — Public Pages Completeness and Discovery Foundation

**Project:** SIMKAMA UNBAN  
**Work ID:** F-02  
**Status:** IN PROGRESS — F02-P01 technically ACCEPTED (FULL PASS); F02-P02 and remaining page families remain OPEN; F02-P03 technically ACCEPTED (FULL PASS)  
**Branch:** `f02-public-pages-foundation`  
**Base:** `f01-homepage-approved-features` at `a76ab55b7ffbb131ce1b7bdb24ca972efda788b2`  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO  
**Cost boundary:** Testing and repository work only within no-charge/free allowance; stop before any paid usage or charge.

## 1. Purpose

Complete the approved public information architecture beyond the homepage by ensuring each public page family has a defined purpose, route, source of truth, content owner, permission boundary, responsive UX, empty/error state, and objective acceptance evidence.

F-02 is separate from F-01 (homepage visual alignment) and CMS-011 (SEO metadata, canonical URLs, sitemap and robots). F-02 must not duplicate or reopen accepted CMS-003 through CMS-010 capabilities.

## 2. Baseline and verified routes

The current public front controller and accepted CMS specifications establish:

| Existing route | Current supported purpose |
|---|---|
| `/` | Public homepage |
| `/news`, `/news/{slug}` | News listing and published news detail |
| `/announcements`, `/announcements/{slug}` | Announcement listing and published detail |
| `/agenda`, `/agenda/{slug}` | Event/agenda listing and published detail |
| `/beasiswa`, `/beasiswa/{slug}` | Scholarship listing and published detail |
| `/faq` | Public FAQ directory |
| `/pages/{slug}` | Published general CMS page, including eligible profile/service content and FAQ detail |

The current front controller dispatches these families to accepted CMS controllers. F-02 may reuse these routes and the shared published-only CMS page renderer where the content model fits. No standalone route is presumed to exist for ORMAWA, achievements, gallery, alumni, contact, downloads or search until source and routing evidence establishes it.

## 3. Public page families in F-02

| ID | Page family | Intended public experience | Existing route / route decision | Source of truth and publication gate |
|---|---|---|---|---|
| F02-P01 | Profil Kemahasiswaan | Institutional profile, scope, services overview and approved public information | Reuse `/pages/{slug}`; slug must be approved and unique | CMS page lifecycle; official wording/content must be institutionally verified before publication |
| F02-P02 | Layanan Mahasiswa | Discoverable service directory with eligibility, requirements, procedure, channel and responsible unit where verified | Reuse CMS pages and existing FAQ; do not imply online transactions | CMS pages/FAQ; service owner and procedure must be verified; transactional workflow excluded |
| F02-P03 | ORMAWA/UKM | Public directory and detail profiles | `GET /organisasi`; detail via `GET /organisasi?type=ORMAWA&code={kode}` or `type=UKM` | Canonical `ormawa_organisasi` / `ormawa_ukm` master tables plus independently verified, disclosure-approved and published `ormawa_public_profile` metadata |
| F02-P04 | Prestasi Mahasiswa | Verified achievement showcase and detail | Route design deferred pending source and consent controls | Verified achievement record, evidence review, disclosure/consent and privacy approval required |
| F02-P05 | Galeri Kegiatan | Published albums/photos with category, title, date, description and alt text | Homepage anchor exists in F-01; full public album/detail route must be separately defined after media foundation | Approved gallery content; file validation, licensing, privacy, malware and storage controls required |
| F02-P06 | Alumni | Public alumni information and approved stories/resources | Route design deferred; no route asserted | Verified source, consent for personal stories, owner and data minimization required |
| F02-P07 | Kontak | Official contact information and public contact channels | Reuse CMS page only after verified official values; no invented details | Institutionally verified contact values and publication approval |
| F02-P08 | Pusat Unduhan | Public document/resource directory with safe file delivery | Route and file delivery mechanism deferred pending document inventory and storage controls | Approved public files, version/owner, license, file type/size validation and private-file denial |
| F02-P09 | Pencarian | Search published public content with clear result/no-result behavior | No verified public search route or API in current router; route/API requires explicit implementation contract | Search only over published public records; never index drafts, private, admin, API or restricted content |

## 4. Reuse and non-duplication rules

1. News, announcements, events/agenda, scholarships and FAQ remain owned by their accepted CMS-006 through CMS-009 modules and their existing controllers.
2. General profile/service pages reuse CMS-003 page lifecycle and CMS-004 published-only public rendering at `/pages/{slug}`.
3. Navigation remains owned by CMS-010. F-02 only proposes valid destinations after route/content validation; it does not create a second navigation manager.
4. SEO metadata, canonical origin, sitemap and robots remain CMS-011; F-02 must not duplicate them.
5. Gallery must reuse the approved gallery requirement already captured in project decisions; it must not bypass a media storage/security foundation.
6. No new authenticated role, role grant, permission shortcut or role-specific dashboard is part of F-02. Preserve the current approved seven-role IAM baseline and server-side authorization.
7. No content is fabricated to fill a page. An unavailable dataset results in a deliberate empty/unavailable state, and no unpublished/private record is exposed.

## 5. Explicit exclusions

- Production deployment, hosting upload, production database changes, production credentials, DNS/SSL.
- Changes to accepted CMS-003–CMS-010 behavior except backward-compatible integration approved through change control.
- CMS-011 SEO implementation.
- New role catalogue, role grants, user provisioning, role dashboards or institutional authority assumptions.
- Online application, registration, complaint, booking, scholarship submission or other transactions unless a separate operational module is approved and implemented.
- Public release of student/alumni personal data, achievement evidence, private documents or unapproved institutional contact details.
- Gallery/media upload implementation until its storage, validation, malware, licensing, privacy and orphan-reference controls are specified and tested.

## 6. Dependency findings from baseline review

| Dependency | Finding | Required action before implementation |
|---|---|---|
| General profile/service content | Existing `/pages/{slug}` renderer can display published CMS pages as escaped plain text | Confirm page slug, content owner, required fields and publication approval |
| ORMAWA/UKM | Canonical master tables and a restrictive public-profile metadata contract have been established in F02-P03; no real organization data is seeded | Implemented read-only directory and detail routes; keep public records empty until institutional source data is verified and approved |
| Achievements | Requires verification and consent/privacy controls | Define verification status, evidence handling, consent, public disclosure and removal lifecycle |
| Gallery | Homepage preview/empty state is not gallery backend | Define media storage and upload security controls before implementation |
| Alumni | No verified alumni source or consent model | Define minimal public data model and owner; stories require explicit disclosure approval |
| Contact | Official values not established | Keep unavailable/hidden until verified; no invented address/email/phone |
| Downloads | No approved document inventory or secure public file delivery contract | Define file registry, public/private classification, scanning/validation and versioning |
| Search | No verified route/controller in current front controller | Define published-only search index/query, rate/size bounds, URL policy and tests |

## 7. Delivery sequence

F-02 is one governed workstream, delivered as independently testable page-family increments with traceability:

1. F02-P01 Profile and F02-P02 Service directory using existing CMS page/FAQ capabilities where possible.
2. F02-P03 ORMAWA/UKM directory after source schema and ownership are approved.
3. F02-P04 Achievement showcase after verification and consent controls.
4. F02-P05 Gallery after media foundation and gallery workflow contract.
5. F02-P06 Alumni after source and disclosure model.
6. F02-P07 Contact after official values are verified.
7. F02-P08 Downloads after secure document storage/delivery contract.
8. F02-P09 Search after route and published-only search contract.
9. Full route, navigation, privacy, responsive, accessibility and regression validation.

The order may change only when a documented dependency or evidence requires it. Do not claim all nine page families are implemented merely because the scope document exists.

## 8. Mandatory acceptance gates

| Gate | Required evidence |
|---|---|
| G1 — Scope traceability | Every CMS-001/CMS-002 public IA item mapped to a page, route, owner, source, permission and acceptance criterion |
| G2 — Route correctness | Every visible link resolves to a verified public route; no guessed endpoints or dead links |
| G3 — Source and publication integrity | Public pages use authoritative source records and published/in-window content only |
| G4 — Privacy and security | No draft/private/student/alumni restricted data; safe escaping, file controls and authorization where applicable |
| G5 — UX completeness | Loading, populated, empty, no-result, error and unavailable states defined |
| G6 — Responsive/accessibility | Representative mobile/tablet/desktop checks, keyboard navigation, semantic structure, alt text and contrast |
| G7 — CMS reuse | Existing CMS-003–CMS-010 capabilities reused without duplicate lifecycle, tables or permission model |
| G8 — Regression | Existing CMS public routes, admin workspace, package and homepage regressions pass |
| G9 — Evidence and archive | Source, tests, CI, route/browser evidence, manifest and acceptance report read back from repository/archive |
| G10 — Release boundary | No merge or production deployment without separate explicit authorization; no paid spend |

## 9. Current decision

**F-02 scope baseline: ESTABLISHED.**  
**Implementation acceptance: OPEN / NOT ACCEPTED.**  
**Production approval: NO.**

The F-02 branch is stacked on the current F-01 draft branch so the testing integration can include both workstreams without merging F-01 or changing production. F-01 remains OPEN / NOT ACCEPTED; this F-02 instruction changes the active work priority but does not alter F-01's acceptance status.

The current branch commit contains this scope/dependency specification only. No application routes, database schema, CMS behavior, production resources or official content have been changed.


## 10. Implementation progress — F02-P01 and F02-P02

**Implementation status:** CODED / CI VALIDATED — live preview verification still OPEN.

### F02-P01 — Profil Kemahasiswaan
- Public directory route: `GET /profil`.
- Content type: existing `cms_page.page_type='PROFILE'`.
- Detail route: existing `GET /pages/{slug}`.
- Public read model returns only slug, title, summary, category and publication timestamp.
- No official profile text or organizational claims were fabricated.

### F02-P02 — Layanan Mahasiswa
- Public directory route: `GET /layanan`.
- Content type: existing `cms_page.page_type='SERVICE'`.
- Detail route: existing `GET /pages/{slug}`.
- Search and pagination are bounded; output is escaped.
- No transaction/application capability is implied and no service facts were invented.

### Technical integration
- Added `CmsPageService::publicDirectoryList()`, allowlisted strictly to PROFILE and SERVICE and reusing the existing published/publication-window predicate.
- Added `CmsPublicDirectoryController` with Indonesian directory pages, empty state, safe 400/404/503 responses, and restrictive response headers.
- Integrated `/profil` and `/layanan` into the public front controller and private fixed-htdocs package.
- No schema/table/migration, role, permission, authoring lifecycle or production resource added.

### CI evidence

F-02 workflow run: [51802604531](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51802604531)

| Job | Result |
|---|---|
| PHP syntax and HTTP contract | SUCCESS |
| Disposable MySQL published-only/type isolation | SUCCESS |
| Fixed-htdocs package build and boundary | SUCCESS |

Related regression workflows triggered by the same PR:
- CMS-003 lifecycle: run 51802604386 — SUCCESS.
- CMS-004 public rendering: run 51802604404 — SUCCESS.
- CMS-005 admin workspace: run 51802604435 — SUCCESS.
- CMS-008 regression: run 51802604438 — SUCCESS.
- CMS-009 FAQ directory: run 51802604399 — SUCCESS.
- CMS-010 navigation: run 51802604419 — PHP, MySQL and package jobs SUCCESS; browser job was still running at last read.
- GOV-016 package/image: run 51802604472 — SUCCESS.

### Remaining acceptance evidence
1. Complete CMS-010 browser regression and confirm final run status.
2. Live preview deployment is PAUSED: the latest Railway billing read shows trial plan, currentBill USD 3.51, projectedBill USD 3.53, usage USD 5.91 and credits balance USD 2.40. Although Railway reports no paid plan/invoice, the projected bill is non-zero and the remaining credits do not cover it. No redeploy or additional Railway usage will be initiated under the no-charge instruction.
3. Live preview verification for `/profil`, `/layanan`, detail links and viewport behavior remains OPEN until a no-charge preview environment is available.
4. Continue with repository/CI verification only; do not treat CI as a substitute for deployed browser evidence.
5. Read back package/source and close F02-P01/P02 only when all evidence is available.

**Historical status note:** the initial P01/P02 CI-only and Railway-preview limitation above is superseded for F02-P01 by the isolated no-charge Playwright browser harness and final evidence in Section 14. F02-P02 remains OPEN pending its own dedicated browser/acceptance reconciliation.  
**F02-P01 status:** FULL PASS / CLOSED — technical implementation scope only (see Section 14).  
**F02-P02 status:** OPEN / NOT ACCEPTED.  
**F-02 overall status:** IN PROGRESS / NOT ACCEPTED; remaining page families are not accepted.  
**F-01 status:** unchanged; OPEN / NOT ACCEPTED.

## 11. Implementation progress — F02-P03 ORMAWA/UKM

**Status:** FULL PASS — CLOSED (technical implementation scope only).

### Source and route
- Canonical master source: RB03-17 candidate schema tables `ormawa_organisasi` and `ormawa_ukm`; no duplicate master table is created.
- Public read-only route: `GET /organisasi`.
- Detail route: `GET /organisasi?type=ORMAWA&code={kode}` or `GET /organisasi?type=UKM&code={kode}`.
- Filters: `type=ALL|ORMAWA|UKM`, bounded search and pagination.
- No organization, UKM, member, officer, contact, activity, logo or achievement fixture is loaded into application/preview/production data.

### Publication and disclosure gates
The read model exposes a record only when its canonical master status is exactly `AKTIF`, a linked public profile exists, verification is `VERIFIED`, disclosure approval is recorded, publication is `PUBLISHED`, and the publication window is currently valid. Verification and disclosure approvers must be different users. Unknown statuses, pending/rejected/draft/withdrawn, future-published, expired and inactive records fail closed.

### Public-field boundary
Only master name, category, public summary, and approved public description are rendered. No leadership, membership, student identifiers, personal contacts, internal approval references or private operational tables are joined. The route is read-only; it adds no IAM role, permission grant, authoring workflow or transaction.

### Implementation artifacts
- `reconstruction/f02/src/OrmawaDirectoryService.php`
- `reconstruction/f02/src/OrmawaDirectoryController.php`
- `reconstruction/f02/migrations/20261225_f02_p03_ormawa_public_profile.sql`
- `reconstruction/f02/tests/ormawa_http_contract.php`
- `reconstruction/f02/tests/mysql_ormawa_directory.php`
- `reconstruction/f02/tests/fixtures/f02_p03_base_schema.sql`
- `docs/governance/F02-P03-ORMAWA-UKM-directory-specification.md`

CI fixtures are synthetic and confined to the disposable GitHub Actions MySQL schema. The test suite also asserts database CHECK constraints for subject exclusivity, independent verification/disclosure approval, publication prerequisites and bounded pagination.

### Release and acceptance boundary
- No production migration execution, merge, deployment, or paid resource usage.
- Public Railway deployment remains prohibited while it creates non-zero cost risk; the isolated no-charge CI browser environment satisfies the F02-P03 responsive preview requirement.
- Institutional content verification and production smoke testing remain release prerequisites, not blockers to technical acceptance of this read-only directory foundation.
- F02-P03 acceptance is recorded in `docs/governance/F02-P03-ORMAWA-UKM-directory-specification.md`.
- F-01 remains OPEN / NOT ACCEPTED, unchanged.


## 12. Isolated browser validation — no external hosting required

To avoid non-zero Railway usage, F02-P03 browser validation is performed by an isolated PHP built-in server in a GitHub Actions runner. The browser harness uses synthetic fixtures confined to the test router and does not connect to production or seed application data. Playwright verifies desktop (1440px), tablet (768px) and mobile (390px) layouts, horizontal overflow, directory rendering, detail navigation, search/filter behavior, keyboard reachability of search, and response security headers. Desktop/tablet/mobile screenshots are uploaded as a 90-day CI artifact. This is an ephemeral CI preview, not a public deployment; it does not replace institutional content verification or production acceptance.

- Browser router: `reconstruction/f02/tests/browser_router.php`
- Playwright test: `reconstruction/f02/tests/browser.spec.js`
- Workflow: `.github/workflows/f02-public-directories.yml`
- External preview deployment: explicitly not required and remains prohibited while cost risk exists.

## 13. F02-P03 final acceptance — CLOSED

**F02-P03: FULL PASS — CLOSED (technical implementation scope only).**

Validated PR head: `3aac9a631c5f167c2fce52c0cdfe33659e06d0d1`; final acceptance-record documentation commit follows without changing application code.

All latest-head CI/regression workflows passed:
- F-02: [51824446893](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446893)
- CMS-003: [51824446793](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446793)
- CMS-004: [51824446833](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446833)
- CMS-005: [51824446805](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446805)
- CMS-008: [51824446831](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446831)
- CMS-009: [51824446872](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446872)
- CMS-010: [51824446849](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446849)
- GOV-016: [51824446896](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446896)
- GOV-017: [51824446807](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824446807)

Browser evidence: desktop/tablet/mobile screenshots and isolated synthetic test fixtures are retained in the 90-day `f02-p03-browser-evidence` artifact from F-02 run 51824446893. The browser checks include listing/detail/search, responsive grid, keyboard access to search, horizontal overflow and response security headers.

**Scope limitation:** this closes only F02-P03 technical implementation. It does not approve publication of real ORMAWA/UKM records, execute the migration in production, authorize merge, or authorize deployment. F-01 and the overall F-02 workstream remain OPEN / NOT ACCEPTED because other work items and acceptance evidence remain outstanding.

## 14. Final acceptance record — F02-P03

**Decision:** FULL PASS / CLOSED — technical implementation acceptance only.  
**Final PR head:** `3aac9a631c5f167c2fce52c0cdfe33659e06d0d1` (documentation-only reconciliation after tested implementation commit `231304c9368b1bf00583144d1093de947f1e6b3b`).  
**PR:** [#36](https://github.com/agungrachmat88-lang/simkama-unban/pull/36), remains DRAFT / OPEN / UNMERGED.

### Evidence at tested implementation commit `231304c9368b1bf00583144d1093de947f1e6b3b`
- F-02 workflow run [51824432839](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51824432839): PHP contract PASS; disposable MySQL integration PASS; Playwright browser PASS; fixed-htdocs package boundary PASS.
- CMS regression: CMS-003 run 51824432846 PASS; CMS-004 run 51824432870 PASS; CMS-005 run 51824432851 PASS; CMS-008 run 51824432827 PASS; CMS-009 run 51824432925 PASS; CMS-010 run 51824433038 PASS.
- Governance/package regressions: GOV-016 run 51824432850 PASS; GOV-017 run 51824432843 PASS.
- Browser test covers desktop 1440px, tablet 768px, mobile 390px; no horizontal overflow; directory list/detail/search; keyboard access to search; security headers.
- Screenshot artifact: run 51824432839, artifact retained by GitHub Actions. Desktop, tablet and mobile screenshots visually inspected.
- Source, migration, fixture isolation, test contracts and package inclusion read back from branch.

### Acceptance gate disposition
| Gate | Result | Evidence |
|---|---|---|
| G1 Scope/source traceability | PASS | RB03-17 canonical master mapping; no duplicate master |
| G2 Route correctness | PASS | GET /organisasi list/detail contracts and homepage route link |
| G3 Publication integrity | PASS | Exact AKTIF + verified + independent disclosure approval + published window; disposable MySQL negative/positive tests |
| G4 Privacy/security | PASS | Public field allowlist, no operational personal-data joins, escaping, prepared statements, security headers |
| G5 UX states | PASS | populated, empty, search, detail and generic error/not-found contracts |
| G6 Responsive/accessibility | PASS | Playwright desktop/tablet/mobile, overflow and keyboard reachability checks; screenshots inspected |
| G7 CMS/source reuse | PASS | canonical ORMAWA/UKM master tables; additive public metadata only |
| G8 Regression | PASS | CMS-003/004/005/008/009/010 and GOV-016/017 all green |
| G9 Evidence/archive | PASS | source and migration read-back; CI run links and screenshot artifact |
| G10 Release/cost boundary | PASS | no merge, production migration, public deploy or paid Railway usage |

**Limitations retained:** no real ORMAWA/UKM records were seeded; no admin authoring workflow is included; no production migration or live public deployment was authorized. These are explicit boundaries, not unclosed defects in this read-only public directory work item.

**Final status:** F02-P03 = FULL PASS / CLOSED. Do not reopen or repeat this work item absent a defect or formally approved change. The next F-02 work item must not start until separately instructed.


## 15. Final acceptance record — F02-P01 Profil Kemahasiswaan

**Decision:** FULL PASS / CLOSED — technical implementation acceptance only.  
**Validated PR head:** `d0c74229047a421a0ba135e1a2ac0f7682ed896e`.  
**PR:** [#36](https://github.com/agungrachmat88-lang/simkama-unban/pull/36), DRAFT / OPEN / UNMERGED.

### Scope and implementation
- Public listing: `GET /profil`, strictly backed by existing `cms_page.page_type='PROFILE'`.
- Detail links reuse the existing published-only `GET /pages/{slug}` CMS renderer.
- No duplicate table, migration, role, permission grant, authoring lifecycle, production data, or fabricated institutional profile content was introduced.
- The shared read model selects only slug, title, summary, category and publication timestamp; the predicate requires `PUBLISHED`, `published_at <= NOW()`, and a non-expired validity window.
- Search is bounded to 100 characters, pagination is bounded to 10,000 pages and 50 records per page, SQL values are parameterized and LIKE wildcard characters are escaped.
- The HTTP controller is GET-only, returns generic 400/404/503 responses, escapes rendered values, and sets no-store, nosniff, frame denial, no-referrer and restrictive CSP headers.

### Validation evidence at the exact tested head
F-02 workflow [51825534603](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534603):
- PHP HTTP contract: PASS.
- Disposable MySQL published-only/type-isolation integration: PASS.
- Playwright public-directory regression: PASS.
- Dedicated F02-P01 profile browser checks: PASS.
- Fixed-htdocs package boundary: PASS.

Related same-head regressions:
- CMS-003 lifecycle: [51825534520](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534520) — PHP and MySQL PASS.
- CMS-004 public rendering: [51825534498](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534498) — PHP/package and MySQL PASS.
- CMS-005 admin workspace: [51825534533](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534533) — PHP, MySQL, package and browser PASS.
- CMS-008 regression: [51825534526](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534526) — PHP, MySQL, package and browser PASS.
- CMS-009 FAQ: [51825534530](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534530) — PHP, MySQL and package PASS.
- CMS-010 navigation: [51825534582](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534582) — PHP, MySQL, package and browser PASS.
- GOV-016 runtime/package: [51825534559](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534559) — PASS.
- GOV-017 homepage contract: [51825534882](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51825534882) — PASS.

### Dedicated browser checks
The isolated PHP preview uses synthetic records only and runs inside the GitHub Actions runner; it is not a public deployment and does not access production. Playwright validates:
- Desktop 1440×900, tablet 768×1024 and mobile 390×844.
- HTTP 200 and correct main page heading.
- Two synthetic profile cards and canonical detail link `/pages/profil-kemahasiswaan`.
- Search for “Tata Kelola” returns one matching record.
- Empty search result state is rendered.
- No horizontal overflow at all three viewport widths.
- Desktop/tablet/mobile screenshots are uploaded as artifact `f02-p01-profile-browser-evidence` for 90-day retention by the F-02 run.

### Acceptance gate disposition
| Gate | Result | Evidence |
|---|---|---|
| G1 Scope traceability | PASS | PROFILE allowlist and reuse of CMS page source |
| G2 Route correctness | PASS | `/profil` route, `/pages/{slug}` detail, front-controller/package checks |
| G3 Publication integrity | PASS | Disposable MySQL tests for published-only, type isolation, future and expired exclusion |
| G4 Privacy/security | PASS | Public-field allowlist, parameterized queries, escaped output, generic errors and security headers |
| G5 UX states | PASS | Populated, search, no-result, invalid request, not-found and service-unavailable contracts |
| G6 Responsive/accessibility | PASS | Playwright desktop/tablet/mobile, semantic search controls and overflow checks |
| G7 CMS reuse | PASS | Existing CMS-003/004 lifecycle and renderer; no duplicate schema or IAM |
| G8 Regression | PASS | CMS-003/004/005/008/009/010 and GOV-016/017 all green at the validated head |
| G9 Evidence/archive | PASS | Source read-back, run links, browser screenshot artifact |
| G10 Release/cost boundary | PASS | CI-only isolated preview; no Railway use, merge, production migration or deployment |

### Defect and correction record
- First browser attempt failed because the test selected a non-unique page heading; this was a test-selector defect, not an application defect.
- Corrected the selector to target the main `h1` in commit `d0c74229047a421a0ba135e1a2ac0f7682ed896e`.
- Re-ran F-02 and all listed same-head regressions; every required job completed successfully.
- No unresolved P01 implementation defect was found in the reviewed source, test contracts, route dispatch, package boundary or latest CI results.

**Limitations:** official profile content must still be supplied/verified by the institution before publication; no real profile record was seeded. This is a content governance/release prerequisite, not an implementation defect. The PR remains draft/open/unmerged and F-01 remains OPEN / NOT ACCEPTED.

**Final status: F02-P01 = FULL PASS / CLOSED (technical implementation scope only). Do not reopen absent a defect or approved change. F02-P02 remains the next unaccepted item; do not start it until separately instructed.**


## 16. Final acceptance record — F02-P02 Layanan Mahasiswa

**Decision:** FULL PASS / CLOSED — technical implementation acceptance only.  
**Validated PR head:** `f8942a9ffb8f181d5514ca12d7998fb6fdb18492`.  
**PR:** [#36](https://github.com/agungrachmat88-lang/simkama-unban/pull/36), remains DRAFT / OPEN / UNMERGED.

### Scope and implementation
- Public directory route: `GET /layanan`, backed only by existing `cms_page.page_type='SERVICE'`.
- Detail links reuse the existing published-only `GET /pages/{slug}` renderer.
- No new table, migration, role, permission grant, CMS lifecycle, or transactional application workflow was introduced.
- The page presents service information, requirements and procedures only when content is authored, verified by the responsible service owner, and published through the existing CMS workflow. No service channel, SLA, eligibility, official contact or transaction capability is invented.
- Shared read model retains the published-only predicate and validity window; search and pagination are bounded; query values are parameterized and LIKE wildcard characters escaped.
- HTTP controller is GET-only, escapes output, provides empty/no-result and generic error states, and sets restrictive response security headers.

### Dedicated browser evidence
F-02 workflow [51829087119](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087119):
- Dedicated isolated service browser: PASS.
- General public directory browser regression: PASS.
- PHP contract: PASS.
- Disposable MySQL published-only/type isolation integration: PASS.
- Fixed-htdocs package boundary: PASS.
- The service browser uses synthetic fixtures in the isolated CI router only; it does not seed application or production content.
- Playwright checks desktop 1440×900, tablet 768×1024 and mobile 390×844; listing, CMS detail link, search, no-result state and no horizontal overflow. Desktop/tablet/mobile screenshots are archived in `f02-p02-service-browser-evidence` for 90 days.

### Latest-head regression evidence
All workflows below completed SUCCESS against the same validated head `f8942a9ffb8f181d5514ca12d7998fb6fdb18492`:
- F-02: [51829087119](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087119) — all six jobs PASS.
- CMS-003: [51829087202](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087202) — PHP and MySQL lifecycle PASS.
- CMS-004: [51829087132](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087132) — published-only MySQL and PHP/package PASS.
- CMS-009: [51829087129](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087129) — PHP, MySQL and package PASS.
- CMS-008: [51829087128](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087128) — browser, MySQL, PHP and package PASS.
- CMS-010: [51829087126](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087126) — browser, PHP, MySQL and package PASS.
- CMS-005: [51829087112](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087112) — PHP, browser, package and MySQL PASS.
- GOV-017: [51829087118](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087118) — homepage contract PASS.
- GOV-016: [51829087107](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087107) — package/image PASS.

### Acceptance gate disposition
| Gate | Result | Evidence |
|---|---|---|
| G1 Scope traceability | PASS | SERVICE allowlist; existing CMS source and responsible-owner publication boundary |
| G2 Route correctness | PASS | `/layanan` and `/pages/{slug}` route/package contracts |
| G3 Publication integrity | PASS | Disposable MySQL tests; published-only, type isolation, future and expired records excluded |
| G4 Privacy/security | PASS | Public field allowlist, parameterized queries, escaped output, generic errors and restrictive headers |
| G5 UX states | PASS | Populated, search, no-result, invalid/not-found and service-unavailable contracts |
| G6 Responsive/accessibility | PASS | Playwright desktop/tablet/mobile and overflow checks; semantic search controls |
| G7 CMS reuse | PASS | Existing CMS-003/004; no duplicate schema or IAM |
| G8 Regression | PASS | CMS-003/004/005/008/009/010 and GOV-016/017 all green |
| G9 Evidence/archive | PASS | Source, CI run links and screenshot artifact read-back |
| G10 Release/cost boundary | PASS | Isolated CI preview only; no Railway use, merge, production migration or deployment |

### Defect disposition and limitations
- No application or test defect remained in the dedicated service-browser run or latest-head regression suite.
- The browser fixture is synthetic and is not a claim that real university services have been populated or verified.
- Actual service descriptions, eligibility, requirements, responsible unit, official contact and procedures must be supplied and approved by their owners before public publication. No service transactions are included.
- No production migration, merge, production deployment or paid resource usage was performed.

**Final status: F02-P02 = FULL PASS / CLOSED (technical implementation scope only). Do not repeat or reopen absent a defect or formally approved change. F02-P01 and P03 remain CLOSED. F-02 overall remains IN PROGRESS / NOT ACCEPTED because P04–P09 and overall F-02 acceptance remain open. F-01 remains OPEN / NOT ACCEPTED.**


## 16. Final acceptance record — F02-P02 Layanan Mahasiswa

**Decision: FULL PASS / CLOSED — technical implementation acceptance only.**  
**Validated PR head:** `f8942a9ffb8f181d5514ca12d7998fb6fdb18492`.  
**PR:** [#36](https://github.com/agungrachmat88-lang/simkama-unban/pull/36), remains DRAFT / OPEN / UNMERGED.

### Scope delivered
- Public directory route `GET /layanan`, allowlisted to existing CMS `SERVICE` page type.
- Detail content reuses published-only `GET /pages/{slug}`.
- No duplicate table, migration, CMS lifecycle, role, permission grant, transactional workflow or fabricated production service record.
- Existing publication-window predicate and bounded search/pagination are reused from CMS-003.
- Controller is GET-only, escapes output, returns generic error states, and applies restrictive security headers.
- Empty/no-result state is explicit; page copy describes informational service guidance and does not claim online transactions.

### Dedicated browser evidence
F-02 workflow [51829087119](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087119) — all jobs SUCCESS:
- `service-browser`: PASS using isolated PHP server and synthetic fixtures.
- `browser`: PASS.
- `profile-browser`: PASS (P01 regression).
- `mysql-integration`: PASS.
- `php-contract`: PASS.
- `fixed-htdocs-package`: PASS.

Dedicated service browser checks:
- Desktop 1440×900, tablet 768×1024, mobile 390×844.
- HTTP 200, correct page heading, two isolated synthetic service cards and canonical detail link.
- Search for “Konsultasi” returns the matching record.
- No-result state returns HTTP 200 and truthful empty-state copy.
- No horizontal overflow at all three viewport widths.
- Desktop/tablet/mobile screenshots archived in CI artifact `f02-p02-service-browser-evidence` with 90-day retention.
- Browser fixture is test-only; no production database or real institutional service data is accessed.

### Same-head regression evidence
All workflows below ran against the validated head and completed SUCCESS:
- F-02: [51829087119](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087119)
- CMS-003: [51829087202](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087202)
- CMS-004: [51829087132](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087132)
- CMS-009: [51829087129](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087129)
- CMS-008: [51829087128](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087128)
- CMS-010: [51829087126](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087126)
- GOV-017: [51829087118](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087118)
- CMS-005: [51829087112](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087112)
- GOV-016: [51829087107](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51829087107)

### Acceptance gate disposition
| Gate | Result | Evidence |
|---|---|---|
| G1 Scope traceability | PASS | SERVICE allowlist, existing CMS source and page detail |
| G2 Route correctness | PASS | GET /layanan and /pages/{slug}; front-controller/package checks |
| G3 Publication integrity | PASS | Disposable MySQL published-only/type-isolation and publication-window tests |
| G4 Privacy/security | PASS | Bounded queries, parameterized source, escaping, generic errors, security headers |
| G5 UX states | PASS | Populated, search, no-result, invalid and unavailable response contracts |
| G6 Responsive/accessibility | PASS | Playwright desktop/tablet/mobile, semantic search controls, no-overflow checks |
| G7 CMS reuse | PASS | CMS-003 page lifecycle and CMS-004 detail renderer reused; no duplicate schema/IAM |
| G8 Regression | PASS | All eight same-head CMS/governance regression workflows listed above |
| G9 Evidence/archive | PASS | Source/test read-back, CI run records and browser screenshot artifact |
| G10 Release/cost boundary | PASS | Isolated CI only; no Railway usage, production migration, merge or deployment |

### Defect disposition and limitations
No unresolved F02-P02 implementation defect was identified in the validated code, browser checks, MySQL integration, package boundary or regression workflows. The isolated browser fixtures intentionally contain synthetic records and are not published content. Actual service names, requirements, responsible units, channels and procedures must be verified by their institutional owners before publication. This is a content approval/release prerequisite, not an open technical defect.

**Final status: F02-P02 = FULL PASS / CLOSED (technical implementation scope only).** Do not repeat or reopen absent a defect or formally approved change. F02-P01 and F02-P03 remain closed. F-02 overall remains IN PROGRESS / NOT ACCEPTED because other page families remain unaccepted. F-01 remains OPEN / NOT ACCEPTED. PR #36 remains draft/open/unmerged; no production release is authorized.


## 12. Acceptance record — F02-P04 Prestasi Mahasiswa

**Status:** FULL PASS / CLOSED — technical implementation scope only.  
**Accepted implementation head:** `e4ccd6b461d63a8b6218e3d32a839092e63a4502`.  
**Workflow evidence:** F-02 run [51834722075](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51834722075).

### Scope and privacy controls
- Canonical achievement master remains `mahasiswa_prestasi`; the additive one-to-one publication metadata is not a duplicate achievement master.
- Public routes are `GET /prestasi` and `GET /prestasi/{public_slug}`; detail uses an opaque public slug.
- Public projection is restricted to achievement title, level, organizer, date and optional approved non-identifying summary.
- Student identity/NIM/contact/photo, evidence files or URLs, internal notes, verifier/approver identifiers and evidence document identifiers are excluded.
- Visibility fails closed unless source verification, independent evidence review, distinct disclosure-consent approval, publication status/time, validity window and non-withdrawal gates all pass.
- Read-only public routes; no new role, IAM grant, production migration execution, merge, deployment or paid resource use.

### Validation evidence on accepted head
| Check | Workflow/job | Result |
|---|---|---|
| Disposable MySQL migration and eligibility/privacy integration | F-02 run 51834722075 / mysql-integration | SUCCESS |
| Achievement listing/detail, search, empty/invalid states and responsive browser checks | F-02 run 51834722075 / achievement-browser | SUCCESS |
| Desktop/tablet/mobile screenshot archive | F-02 run 51834722075 / achievement-browser | SUCCESS; artifact archived |
| Public service directory browser regression | F-02 run 51834722075 / service-browser | SUCCESS |
| Public profile browser regression | F-02 run 51834722075 / profile-browser | SUCCESS |
| Public directory browser regression | F-02 run 51834722075 / browser | SUCCESS |
| PHP/HTTP contract | F-02 run 51834722075 / php-contract | SUCCESS |
| Fixed-htdocs package boundary | F-02 run 51834722075 / fixed-htdocs-package | SUCCESS |
| CMS-003 lifecycle | run 51834721961 | SUCCESS |
| CMS-004 published-only rendering | run 51834721900 | SUCCESS |
| CMS-005 admin workspace | run 51834722025 | SUCCESS |
| CMS-008 content regression | run 51834721916 | SUCCESS |
| CMS-009 FAQ directory | run 51834721936 | SUCCESS |
| CMS-010 navigation | run 51834721920 | SUCCESS |
| GOV-016 package/image boundary | run 51834722015 | SUCCESS |
| GOV-017 homepage contract | run 51834722002 | SUCCESS |

### Defect correction and retest
The browser test exposed an incorrect detail-slug extraction that caused a 404. The controller extraction was corrected and slug format validation added in commit `e4ccd6b461d63a8b6218e3d32a839092e63a4502`. The complete F-02 workflow and the listed regression workflows then passed on that exact head.

### Acceptance decision and release boundary
All P04 technical acceptance checks and cross-module regressions listed above passed on the accepted implementation head. **F02-P04: FULL PASS / CLOSED.** This is an internal technical acceptance only; it is not institutional approval or production release authorization. PR #36 remains DRAFT / OPEN / UNMERGED. No production migration or deployment is authorized. F-02 overall remains IN PROGRESS / NOT ACCEPTED because P05–P09 and overall F-02 acceptance remain outstanding. Do not infer approval for those work items from this P04 closure.
