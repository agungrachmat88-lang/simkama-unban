# GOV-021 — Post-CMS-011 Public Feature Scope and Dependency Review

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-021  
**Date:** 26 December 2026  
**Status:** ACCEPTED / CLOSED — governance review and next-work registration only  
**Repository:** `agungrachmat88-lang/simkama-unban`  
**Baseline:** main commit `6dc1b332156c5a6683ff7b1602de48ca665f8514`  
**Master Project Register:** Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAAABw`, current revision at review start 353

## 1. Purpose
Reconcile the approved public portal feature inventory against CMS-001 through CMS-011, the current homepage implementation, open feature pull requests, the approved IAM-001 role baseline, and current route/data/publication boundaries. Select at most one next active work item. This review does not authorize production changes.

## 2. Governing user-approved feature inventory
The public portal must represent, without fabricating data or implying unavailable workflows:
- Beranda / hero and institutional identity
- Profil Kemahasiswaan
- Layanan Mahasiswa and FAQ
- Organisasi Mahasiswa / ORMAWA / UKM
- Kegiatan / agenda
- Prestasi mahasiswa
- Beasiswa
- Pengumuman and berita
- Galeri kegiatan mahasiswa
- Alumni
- Unduhan
- Pencarian
- Aspirasi/pengaduan with safe handling and appropriate privacy boundaries
- Kontak and footer
- Login / portal entry

The homepage checklist and the detailed page/module inventory in CMS-001/CMS-002 remain the source of truth. A homepage card or empty state is not proof that a dedicated module, public route, admin workflow, data source or transaction exists.

## 3. Verified baseline
- CMS-001 and CMS-002: accepted requirements/UX specifications.
- CMS-003 and CMS-004: accepted page lifecycle and public rendering foundations.
- CMS-005: accepted Admin Workspace and Page Management UI.
- CMS-006: accepted news and announcements publishing.
- CMS-007: accepted agenda/event information publishing.
- CMS-008: accepted scholarship information publishing (ACC-CMS-008, 10/10 gates PASS; PR #19 and CI evidence recorded in the historical GOV-012 record).
- CMS-009: accepted FAQ public directory and discovery.
- CMS-010: accepted public navigation management.
- CMS-011: accepted SEO metadata, revision snapshots, canonical metadata, sitemap and robots; PR #38 merged as `24d8b0fc976a3cd3f2b8b00882aafcbcd8e13e53`, 10/10 criteria PASS, final PR head 24/24 checks PASS and post-merge CMS/regression workflows PASS.
- GOV-020: accepted testing-UI navigation and official emblem presentation; no institutional content import or production deployment.
- IAM-001: accepted seven-role product authorization specification only; production IAM and role grants are not accepted.

## 4. Open implementation candidates inspected
### F-01 — Homepage approved-feature alignment
- PR #35: `https://github.com/agungrachmat88-lang/simkama-unban/pull/35`
- Branch: `f01-homepage-approved-features`
- Head: `a76ab55b7ffbb131ce1b7bdb24ca972efda788b2`
- Status: open draft; 21/21 reported checks SUCCESS at review time.
- Scope: frontend-only homepage alignment to the full approved public feature inventory; accurate existing routes/anchors; explicit empty states; no fabricated statistics, achievements, organization records, gallery images or contacts.
- Exclusions: new API/database schema, backend CMS lifecycle, new standalone route, role changes, operational transactions, production changes.
- Decision: select F-01 as the sole next active work item. Keep PR #35 draft until independent source/route/security review, updated-base regression validation and preview/browser evidence are complete. Passing CI alone is not acceptance.

### F-02 — Public profile/service and related public feature foundation
- PR #36: `https://github.com/agungrachmat88-lang/simkama-unban/pull/36`
- Branch: `f02-public-pages-foundation`
- Head at review: `cdbd7efeaff94bddf833aeedce34859461c02d79`
- Base: F-01 branch.
- Status: open draft; most checks passed, with gallery-public-browser still in progress at the review snapshot.
- Scope includes additional public directories and gallery-related capabilities beyond the homepage-only F-01 scope.
- Decision: retain as a dependent draft only. It is NOT the active work item and must not be merged or accepted before F-01 is closed. Re-review its scope, data provenance, permissions, private media storage, malware scanning, publication workflow and updated-base regressions after F-01 acceptance.

## 5. Dependency and risk findings
1. The homepage must not link to dead or guessed destinations; use only verified routes or actual section anchors.
2. Homepage empty states must not be treated as implemented modules.
3. Public achievements, organization profiles, gallery media and contacts require verified/authorized content and publication approval; no synthetic or invented institutional content in the real public environment.
4. Gallery uploads require private storage, validation, malware scanning, alt text, audit trail and explicit publication controls; public media resolution must fail closed.
5. IAM-001 is a design baseline only. No production roles, grants, accounts or authorization seeds are approved.
6. Production canonical HTTPS origin and deployment remain unapproved.
7. F-01 and F-02 are existing open draft PRs but were not represented as separate work rows in the current MPR. This review establishes their governance sequence and prevents F-02 from becoming a parallel active task.

## 6. Register reconciliation finding
The Master Project Register's CMS-008 row was stale and showed NOT STARTED, while the historical GOV-012 section records CMS-008 as ACCEPTED / CLOSED with ACC-CMS-008 10/10 gates PASS. The row was corrected to ACCEPTED / CLOSED with its PR, CI, HTTP, browser, package and checksum evidence. The CMS-011 detail section's original registration text was also explicitly superseded by its final closure addendum. These were register consistency corrections only; no application code or production resource changed.

## 7. Decision and registration
**GOV-021 decision:** ACCEPTED / CLOSED — 10/10 governance review criteria PASS within the review scope.

**Sole next active work item:** F-01 — Homepage Approved-Feature Alignment (GOV-017 v1.1 / approved F-01 scope), using existing PR #35 as its implementation candidate.

**F-02:** dependent draft only; blocked from acceptance/merge until F-01 is fully closed and F-02 is revalidated against the accepted F-01 baseline.

## 8. Acceptance criteria
1. CMS-001/CMS-002 approved public feature inventory reconciled — PASS.
2. CMS-003 through CMS-011 baseline and boundaries verified — PASS.
3. Existing public routes and homepage anchors distinguished from missing modules — PASS.
4. IAM-001 role baseline and production limitations preserved — PASS.
5. F-01 PR, scope, branch and CI state inspected — PASS.
6. F-02 PR dependency and CI state inspected — PASS.
7. One and only one next active work item selected — PASS.
8. F-02 explicitly kept dependent and non-active — PASS.
9. Stale CMS-008 and CMS-011 register status inconsistencies corrected/superseded — PASS.
10. Production boundary retained; no production change authorized — PASS.

**Result:** 10/10 PASS for governance review and next-work registration only.

## 9. Production boundary
No production migration, production role grant, account provisioning, content import, hosting upload or production deployment occurred. Production approval remains **NO**.
