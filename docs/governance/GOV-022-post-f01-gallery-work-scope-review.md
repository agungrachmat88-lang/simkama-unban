> **Record reconciliation notice — 26 December 2026:** This document is a duplicate/supplemental GOV-022 draft created during parallel register reconciliation. The authoritative GOV-022 work item and acceptance record is `docs/governance/GOV-022-post-f01-f02-scope-review.md` (latest main commit `23457d630f38c2ff1cb31db5d1b477a15e2bca2e`) and Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABvA` revision 2. This duplicate document does not create a second GOV-022 work item; use the canonical record for the registered decision, findings and next-work control.

# GOV-022 — Post-F-01 Gallery Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-022  
**Date:** 26 December 2026  
**Status:** ACCEPTED / CLOSED — governance review and next-work registration only  
**Repository:** agungrachmat88-lang/simkama-unban  
**Main baseline:** 3342d3b2d5cac8708a735936be000e55f1d9a2a5  
**Master Project Register:** Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAABw

## 1. Purpose
After F-01 closure, reconcile the F-02 public-page workstream, verify which sub-items are already accepted, inspect the remaining user-approved gallery scope, and select one next active work item. No production migration, permission grant, paid provider usage or deployment is authorized.

## 2. Verified prerequisite state
- F-01 / GOV-017 v1.1: ACCEPTED / CLOSED, 16/16 criteria PASS; PR #35 merged at 24bf2025e09ae939e1d36d05b592d459b05ad848; 25/25 final-head checks PASS; post-merge main regressions zero failures/pending.
- F02-P01 Profil Kemahasiswaan: recorded CLOSED — technical implementation scope only.
- F02-P02 Layanan Mahasiswa: recorded FULL PASS / CLOSED — technical implementation scope only; final acceptance record in F-02 scope document.
- F02-P03 ORMAWA/UKM directory: recorded FULL PASS / CLOSED — technical implementation scope only; no real ORMAWA content approval or production migration.
- F02-P04 Prestasi Mahasiswa: recorded FULL PASS / CLOSED — technical implementation scope only; real achievement publication still requires verified records and consent.
- F02-P05 Galeri Kegiatan: OPEN / NOT ACCEPTED; user-approved gallery feature and the only next F-02 sub-item selected by this review.
- F02-P06 Alumni, P07 Kontak, P08 Pusat Unduhan and P09 Pencarian remain deferred until their respective authoritative data, consent, file inventory/storage and public-index dependencies are verified.

## 3. F02-P05 scope
The gallery scope includes:
- Public gallery list, category filter, photo detail and opaque media resolution.
- Category management and photo create/edit/logical delete/reorder/preview.
- Draft/publish/unpublish lifecycle with workflow history and audit log.
- Private media storage outside document root; actual MIME/extension/dimension checks; GD WebP sanitization; ClamAV INSTREAM scan of source and sanitized media; fail-closed behavior.
- One canonical file registry using existing dokumen_lampiran; no duplicate attachment registry.
- Public visibility only when photo is published, category active, media classification PUBLIC, scan status CLEAN, MIME allowlisted, ownership relation valid, publication window valid and private path/checksum checks pass.
- Super Admin-only gallery controls are a user-approved product requirement, but the separate IAM-001 Super Admin technical-only boundary creates an institutional authorization exception that must be formally confirmed before production. No production grant is authorized.

## 4. Current implementation and CI snapshot
- PR #36: https://github.com/agungrachmat88-lang/simkama-unban/pull/36
- Branch: f02-public-pages-foundation
- Head at review: cdbd7efeaff94bddf833aeedce34859461c02d79
- Status: OPEN / DRAFT / UNMERGED.
- PR contains 58 changed files spanning public directories, achievement pages, gallery public/admin routes, media safety, migrations, tests and fixed-htdocs packaging.
- Latest F-02 workflow run 51889181803: PHP contract, disposable MySQL, base browser, profile browser, service browser, achievement browser, ClamAV integration, gallery admin browser and fixed-htdocs package jobs SUCCESS; gallery-public-browser remained IN PROGRESS at review time. No complete F02-P05 acceptance is claimed.
- Other CMS-003/004/005/008/009/010 and GOV-016/017 regressions on this head were reported SUCCESS.

## 5. Baseline/rebase finding
PR #36 is based on the old F-01 branch baseline (a76ab55b7ffbb131ce1b7bdb24ca972efda788b2). F-01 has since merged and its branch contains the accepted v1.1 homepage plus CMS-011 integration. The current F-02 branch does not include the final F-01 changes and PR #36 reports a dirty/non-mergeable state. Before any further acceptance, merge the latest accepted F-01 baseline into F-02, preserve both sets of features, resolve overlapping files, and rerun the full current-head workflow. No blind overwrite of CMS-011, F-01 homepage, CMS-003 SEO response, admin SEO editor, fixed-htdocs packaging or existing regressions is permitted.

## 6. Security/source findings to remediate in F02-P05
1. GalleryPermissionGuard currently queries scope_ref_type='SYSTEM', while the F02-P05 contract requires the canonical GLOBAL_TECHNICAL / GLOBAL_TECHNICAL / 1 scope tuple. Align code, fixture and tests to the canonical value; do not invent a SYSTEM scope.
2. Private storage boundary checks in GalleryUploadService and GalleryService must fail closed if DOCUMENT_ROOT cannot be resolved; an unknown webroot must not be treated as proof that storage is private.
3. Keep upload disabled unless both private storage and a reachable ClamAV daemon are configured. CI ClamAV container success proves protocol integration only, not runtime provisioning.
4. Preserve same-assignment authorization: exact SUPER_ADMIN role, requested permission and exact active GLOBAL_TECHNICAL scope must belong to the same active role assignment.
5. Keep the IAM-001 policy exception explicit. Do not insert institutional role-permission grants, create scopes, broaden Super Admin permissions or bypass the guard.
6. Keep actual public media delivery fail-closed and verify checksum, owner relationship, scan status, classification, MIME, publication status and private path.
7. Keep upload/preview paths private and ensure temporary/orphan files are removed after failed transactions.

## 7. Provider and production boundary
Railway testing preview is paused because the connected Railway trial expired and the project has an explicit no-additional-charge boundary. Use isolated GitHub Actions PHP/Playwright/ClamAV test environments only. No live preview deployment, production storage configuration, ClamAV service provisioning, production migration, production permission grant, institutional content import or hosting upload is authorized.

## 8. Decision and next-work registration
**GOV-022 decision:** ACCEPTED / CLOSED — 10/10 governance review criteria PASS within this review scope.

**Sole next active work item:** F02-P05 — Galeri Kegiatan Mahasiswa (public/admin gallery, secure media and publication lifecycle).

F02-P01 through F02-P04 remain closed within their technical scopes. F02-P06 through F02-P09 remain deferred. F-02 overall remains IN PROGRESS / NOT ACCEPTED until all registered sub-items and overall acceptance criteria are closed.

## 9. Acceptance criteria
1. F-01 closure and main merge evidence verified — PASS.
2. F02-P01 through P04 technical closure records verified — PASS.
3. P05 user-approved gallery scope and feature requirements verified — PASS.
4. PR #36 branch/head/base and dirty merge state inspected — PASS.
5. Latest P05 CI/ClamAV/browser status recorded without overstating pending results — PASS.
6. IAM-001 Super Admin boundary and formal exception recorded — PASS.
7. Canonical scope mismatch identified for remediation — PASS.
8. Private-storage fail-closed requirement identified — PASS.
9. Exactly one next active work item selected; P06-P09 remain deferred — PASS.
10. No production, paid provider or live deployment changes authorized — PASS.

**Result:** 10/10 PASS for governance review and next-work registration only. F02-P05 remains OPEN / NOT ACCEPTED until its technical defects and all acceptance evidence are resolved.
