**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-014  
**Acceptance ID:** ACC-GOV-014  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — scope/dependency review and next-work registration only  
**Authority:** Internal delegated AI Product Owner decision; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-009 baseline, GOV-013 decisions, current public route inventory, reconstructed navigation schema, route-target policy, admin/RBAC integration, package boundary and deferred CMS candidates. Select and register no more than one next bounded CMS implementation item. Do not reopen accepted work and do not authorize production changes.

**Decision:** Register **CMS-010 — Public Navigation Management Foundation** as the sole next eligible CMS implementation item after GOV-014 closure and Master Project Register reconciliation. CMS-010 is limited to safe management and publication of the primary public navigation using the existing reconstructed navigation tables. SEO metadata, sitemap/robots management, site-wide settings and all other deferred modules are excluded.

The selection is a technical implementation decision only. No official menu configuration, university role grant, production migration or deployment is authorized.

## 2. Baseline reviewed

- CMS-001 functional scope and content architecture: defines public navigation, menu hierarchy, visibility/order/target management, and safe destination rules; official identity and institutional copy remain subject to verification.
- CMS-002 public/admin UX: requires responsive public navigation, permission-aware admin navigation and menu destinations that are valid and publicly available.
- CMS-003 through CMS-005: accepted page lifecycle, canonical public page rendering, session/CSRF/RBAC and admin workspace.
- CMS-006 through CMS-008: accepted news/announcement, event and scholarship routes and their publication boundaries.
- GOV-013 and CMS-009: FAQ directory is accepted; no CMS-010 was active or registered at the time CMS-009 closed.
- GOV-CR-022: GitHub Pages automatic deployment remains disabled pending explicit production approval.
- Current GitHub main tree and MPR: reviewed; no CMS-010 implementation, navigation service/controller/workflow or active CMS work item exists.

## 3. Verified current-state findings

### 3.1 Reconstructed navigation persistence primitives exist

The accepted reconstructed database baseline contains `cms_navigation` and `cms_navigation_item` definitions in RB03-15 and the consolidated RB03-17 candidate. The model includes navigation code/name/status and item parent/page references, label, target type/value, ordering and visibility. These are candidate reconstructed schema definitions, not evidence of a production database migration or live data.

The same baseline contains `cms_site_setting`, but CMS-010 does not need to activate or mutate site-wide settings.

### 3.2 Runtime navigation management is not implemented

The current repository tree contains no CMS navigation service, navigation HTTP controller, public navigation API, admin navigation-management view, navigation workflow or navigation-specific tests. The current public homepage navigation is static HTML in `index.html`. CMS-005 admin workspace does not expose a navigation-management module.

### 3.3 Existing navigation target helper is stale and not integrated

`reconstruction/rb03-15/src/Domain/Content/CmsNavigationTargetPolicy.php` is an isolated legacy helper, not a current runtime navigation service. Its PAGE target check refers to legacy table `halaman_cms`, while the accepted CMS page implementation uses `cms_page`. Its internal route allowlist contains older routes such as `/berita`, `/pengumuman`, `/kegiatan`, `/beranda` and `/profil`, while the current front controller exposes `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq` and canonical `/pages/{slug}`. It must not be wired into production unchanged.

### 3.4 Current route inventory can be bounded

The current front controller and homepage provide an evidence-based route inventory for the CMS-010 review: homepage `/`; public listing/detail families `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq` and the canonical CMS page route `/pages/{slug}`. API, authentication, identity-binding, CMS administration and other private endpoints must never be valid public navigation targets. Homepage fragment links are page-local anchors, not standalone route records.

CMS-010 must define an explicit route allowlist from this current inventory and reject legacy, nonexistent, private, malformed and unapproved destinations. It must not infer routes from arbitrary input.

### 3.5 Existing authorization foundation is reusable, but navigation permissions are absent

The PHP/IAM session, CSRF, strict Origin, exact-scope RBAC and audit foundations exist. No CMS_NAVIGATION permission family or navigation-specific authorization service is currently implemented. CMS-010 must add a minimal dedicated permission catalog and server-side enforcement. CI may use synthetic principals only; no production role grants or user provisioning.

### 3.6 SEO and site settings are not ready to bundle

The repository tree contains no `robots.txt` or `sitemap.xml` implementation. The current CMS page model does not expose a complete per-page SEO metadata contract. The reconstructed `cms_site_setting` table has no active service, permission model or verified settings authority. Therefore SEO metadata, sitemap/robots generation and general site settings are explicitly excluded from CMS-010 and require a later separate review.

## 4. Deferred-candidate assessment

| Candidate | Decision | Evidence / prerequisite |
| --- | --- | --- |
| Public contact directory | DEFER | No authorized content owner or verified official email, phone, address, office hours and publication rules. |
| Organization / UKM directory | DEFER | No authoritative organization register, verified status, approved public fields or update owner. |
| Achievement showcase | DEFER | Requires authoritative verification, student privacy review, consent/public-display rules and private-evidence controls. |
| Media library / gallery | DEFER | Requires storage and upload threat model, MIME/content validation, malware handling, licensing/credit, privacy and orphan-reference controls. |
| Navigation management | SELECT CMS-010 | Persistence tables exist in reconstructed baseline; current routes are identifiable; the missing runtime manager and stale target helper define a bounded implementation gap. |
| SEO metadata / sitemap / robots | DEFER | No current metadata contract, sitemap/robots implementation or verified site-settings authority; keep separate from navigation. |

## 5. CMS-010 registered scope

**Work ID:** CMS-010  
**Title:** Public Navigation Management Foundation  
**Status after GOV-014 closure:** REGISTERED / NOT STARTED — sole next CMS implementation item.  
**Specification:** `docs/cms/CMS-010-public-navigation-management-specification.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABiQ` revision 1.

### Included

1. Verify the existing `cms_navigation` and `cms_navigation_item` definitions against the exact disposable MySQL candidate baseline before implementation; do not run any migration against production.
2. Implement one bounded primary public navigation management vertical slice using the existing tables, with a controlled admin view, server-side service/controller and read-only public navigation rendering.
3. Define and enforce a route allowlist based only on verified current public routes. Private APIs, auth routes, admin paths, nonexistent routes and legacy route aliases are denied.
4. Support PAGE targets only when the referenced `cms_page` record is eligible for public display; do not use the legacy `halaman_cms` reference.
5. Support EXTERNAL targets only as HTTPS destinations with an explicit host allowlist. Default allowlist is empty until separately approved; reject credentials, unsafe schemes and protocol-relative URLs.
6. Enforce parent/child consistency, same-navigation parent references, cycle prevention, bounded hierarchy depth, stable ordering, unique identity where required and visibility validation.
7. Add dedicated CMS_NAVIGATION permissions, exact-scope server-side authorization, session/CSRF/Origin checks and auditable mutations. Synthetic CI principals only; no production role grants.
8. Preserve existing public navigation as a safe fallback until an approved navigation dataset is available. Do not seed or publish unverified institutional labels or destinations.
9. Preserve CMS-003 through CMS-009 behavior and fixed-htdocs private-source boundaries.
10. Add HTTP, disposable-MySQL, browser, route-allowlist, security, regression and clean-package tests; archive source/specification/evidence/report and reconcile both MPR copies before acceptance.

### Explicit exclusions

- SEO title/description/social metadata, canonical SEO settings, sitemap.xml, robots.txt and search-engine submission.
- General site settings, official logo/brand identity, institutional contact information and social-account configuration.
- Organization/UKM, achievement, media/gallery, banner or public contact modules.
- User/role administration, production role grants, official institutional menu approval, production database migration, production credentials, real student/staff data, hosting upload, DNS/SSL or deployment.
- Any changes to already accepted CMS-001 through CMS-009 behavior except the minimum backward-compatible navigation integration required by CMS-010.

## 6. CMS-010 mandatory implementation gates

| Gate | Required evidence |
| --- | --- |
| G1 — Schema provenance | Existing navigation tables verified in a clean disposable MySQL import; no production DDL. |
| G2 — Route integrity | Current public allowlist; stale, private, nonexistent and malformed routes rejected. |
| G3 — Page target integrity | PAGE targets resolve only to eligible public `cms_page` records; no legacy `halaman_cms` dependency. |
| G4 — External target safety | HTTPS-only, explicit host allowlist, no credentials, unsafe schemes or protocol-relative destinations. |
| G5 — Hierarchy integrity | Same-navigation parent, no cycles, bounded depth and deterministic ordering. |
| G6 — Authorization and audit | Dedicated permissions, exact scope, server-side enforcement, CSRF/Origin and audit tests; zero role grants. |
| G7 — Admin/public behavior | Permission-aware admin management and safe read-only public navigation; static fallback preserved. |
| G8 — Regression and package | CMS-003–CMS-009 regressions pass; private-source package boundary and test exclusion pass. |
| G9 — Evidence and archive | CI, artifact checksums, GitHub/Dropbox source/report read-back pass. |
| G10 — Governance acceptance | Both MPR copies synchronized; internal acceptance only; production approval remains NO. |

## 7. GOV-014 acceptance matrix

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV14-01 | Current MPR and GOV-013 closure recovered | PASS | GitHub MPR and Dropbox MPR read-back; GOV-013 report revision 1 |
| GOV14-02 | CMS-001–CMS-009 baseline and exclusions reviewed | PASS | GitHub specifications, final reports and current route integrations inspected |
| GOV14-03 | Navigation schema provenance verified | PASS | RB03-15 migration and RB03-17 consolidated candidate DDL contain `cms_navigation` and `cms_navigation_item` |
| GOV14-04 | Current route inventory verified | PASS | Current front controller and `index.html` inspected |
| GOV14-05 | Existing navigation target helper assessed | PASS | Legacy `halaman_cms` reference and outdated route allowlist identified; helper is not integrated |
| GOV14-06 | RBAC/session/CSRF/audit dependencies assessed | PASS | Existing IAM and admin workspace foundations reviewed; navigation permissions absent |
| GOV14-07 | SEO/site-settings dependencies separated | PASS | No sitemap/robots implementation; no active SEO metadata or settings service/authority |
| GOV14-08 | Deferred candidates assessed against evidence | PASS | Contact, organization, achievement, media and SEO dependencies recorded |
| GOV14-09 | One bounded next CMS item defined without overlap | PASS | CMS-010 navigation-only scope, exclusions and G1–G10 defined |
| GOV14-10 | Production and one-work-item controls preserved | PASS | CMS-010 is registered only after GOV-014 closure; production approval NO |

## 8. Final decision

**ACC-GOV-014: ACCEPTED / CLOSED — 10/10 review criteria PASS.**

CMS-010 — Public Navigation Management Foundation — is the sole next CMS implementation item and is REGISTERED / NOT STARTED only after GOV-014 acceptance and MPR reconciliation. No CMS-010 implementation is included in GOV-014.

The review does not grant official institutional authority, create production roles, execute a production migration or publish content. GOV-014 is an internal delegated Product Owner governance decision only.

**Production approval: NO.**
