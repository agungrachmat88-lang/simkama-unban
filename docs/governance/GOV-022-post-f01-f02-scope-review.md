# GOV-022 — Post-F-01 F-02 Scope and Dependency Review

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-022  
**Date:** 26 December 2026  
**Status:** ACCEPTED / CLOSED — scope/dependency review only  
**Baseline main at review:** 3342d3b2d5cac8708a735936be000e55f1d9a2a5  
**F-01:** ACCEPTED / CLOSED (12/12)  
**PR #36:** https://github.com/agungrachmat88-lang/simkama-unban/pull/36

## 1. Purpose
Reassess the stacked F-02 implementation after F-01 has been merged and accepted. Select one active F-02 sub-work item, reconcile previously accepted sub-items, identify unresolved technical and release dependencies, and prevent stale-base or partial-test evidence from being treated as final acceptance.

## 2. Accepted F-02 sub-items
The F-02 completeness specification and individual closure records establish these technical-only acceptances:
- **F02-P01 Profil Kemahasiswaan:** FULL PASS / CLOSED; reuses CMS-003/004 published page lifecycle and /pages/{slug}.
- **F02-P02 Layanan Mahasiswa:** FULL PASS / CLOSED; /layanan informational directory and CMS page detail; no online transaction.
- **F02-P03 ORMAWA/UKM:** FULL PASS / CLOSED; canonical master tables and separate verified/disclosure-approved public metadata; no real records or production publication.
- **F02-P04 Prestasi Mahasiswa:** FULL PASS / CLOSED; canonical mahasiswa_prestasi, independent evidence/consent/publication gates, privacy-safe public projection; no real personal records or production publication.

These closures are technical implementation acceptance only. They do not authorize production migration, real content import, institutional publication approval or deployment.

## 3. Current candidate and baseline
- **F02-P05 Galeri Kegiatan Mahasiswa** is the sole next active implementation item.
- PR #36 remains OPEN / DRAFT / UNMERGED; branch f02-public-pages-foundation.
- The PR is still based on the old f01-homepage-approved-features ref at a76ab55b7ffbb131ce1b7bdb24ca972efda788b2, not accepted main. F-01 was squash-merged, so the branch and main histories diverge. A clean main-based rebase/merge-baseline correction is mandatory before acceptance.
- Current F02 head before browser-test correction: cdbd7efeaff94bddf833aeedce34859461c02d79. Its checks were 30/31 SUCCESS, with only gallery-public-browser still in progress. The job had not produced a completed result; no PASS is claimed for that job.
- A test correction was committed as 4ed42d3c11475fc9b356114e165f8a69aabecdf6 to block external network requests and bound Playwright navigation/locator timeouts. Its same-head validation is pending.

## 4. P05 implementation evidence and gaps
### Evidence already observed on the previous P05 head
- PHP/HTTP contract, disposable MySQL integration and fixed-htdocs package checks SUCCESS.
- Gallery Admin desktop/tablet/mobile browser job SUCCESS.
- Gallery MySQL tests verify public-only projection, pending-scan/private classification denial, path traversal rejection, synthetic Super Admin role and exact GLOBAL_TECHNICAL scope, denial for non-Super-Admin/missing-scope actors, category/photo edit, preview, reorder, unpublish/delete and audit/history.
- ClamAV integration job SUCCESS against a real clamav/clamav:stable service container: INSTREAM clean fixture accepted and EICAR test signature detected. Scanner unavailability remains fail-closed.
- Upload sanitizer tests cover raster MIME/extension, corrupt image, size limit, WebP re-encoding and unavailable scanner behavior.

### Outstanding P05 acceptance gaps
1. Complete the public gallery browser job on the latest corrected head; archive desktop/tablet/mobile evidence and verify homepage gallery preview, category filter, detail, image delivery, alt text, empty and 404 states.
2. Add/execute an end-to-end multipart upload/controller integration test using disposable MySQL, a real ClamAV service, private storage outside webroot, authenticated session, CSRF and HTTPS Origin checks. Existing admin browser tests mock API responses; the MySQL test exercises service permissions and lifecycle but not the full HTTP upload transaction.
3. Rebase the F02 branch on accepted main without losing F01 v1.1 homepage, CMS-011 SEO/revision support, GOV-021 and closure artifacts. Retarget PR #36 to main only after the branch tree is reconciled and the compare shows F02-only changes.
4. Re-run all F02, CMS-003–CMS-011, GOV-016/GOV-017, package and runtime checks on the rebased same head.

### Production release dependencies
- Production private storage root, permissions, backups, retention and malware-scanner endpoint are not configured or verified.
- Production role assignments/scopes are not provisioned. CI uses synthetic Super Admin/Operator assignments only. Do not add production role grants.
- No real gallery images, student personal data or institutional content may be imported or published without owner verification and approval.
- No production migration, hosting upload or deployment is authorized.

## 5. F02-P06 through F02-P09
Alumni, contact, downloads and search remain NOT STARTED / NOT ACTIVE. They must not be developed in parallel with P05. Each requires its own source-of-truth, publication/privacy and route/security contract.

## 6. Decision
**GOV-022 decision:** ACCEPTED / CLOSED — 10/10 scope/dependency review criteria PASS within this review scope.

**Sole active work item:** F02-P05 — Gallery media and publication foundation.

**PR #36:** retain as DRAFT / OPEN. Do not merge or accept until P05 gaps 1–4 are closed with same-head evidence and the branch is based on accepted main.

## 7. Acceptance criteria
1. F-01 accepted baseline and main commit verified — PASS.
2. F02-P01 acceptance record verified — PASS.
3. F02-P02 acceptance record verified — PASS.
4. F02-P03 acceptance record verified — PASS.
5. F02-P04 acceptance record verified — PASS.
6. F02-P05 selected as the sole active sub-item — PASS.
7. P05 CI evidence and the single unfinished browser check accurately classified — PASS.
8. Scanner and role/scope boundaries documented without claiming production readiness — PASS.
9. P06–P09 explicitly kept inactive — PASS.
10. Production boundary and rebase requirement recorded — PASS.

**Result:** 10/10 scope/dependency review criteria PASS. This review does not close F02-P05 or overall F-02.

## 8. Production boundary
No production migration, role grant, account provisioning, content import, hosting upload, scanner configuration, private storage configuration or deployment occurred. Production approval remains **NO**.


## 9. Supplemental source/security audit — 26 December 2026

A direct read-back of the current F02 branch at head 4ed42d3c11475fc9b356114e165f8a69aabecdf6 found two additional source/documentation inconsistencies that remain open and must be corrected before F02-P05 acceptance:

1. **Canonical IAM scope mismatch:** F02-P05 contract section 11 requires the exact scope tuple GLOBAL_TECHNICAL / GLOBAL_TECHNICAL / 1. However, GalleryPermissionGuard currently filters scope_ref_type='SYSTEM', the disposable MySQL fixture inserts 'SYSTEM', and GalleryAdminService still documents a SYSTEM scope. This contradicts the accepted contract and canonical scope vocabulary. Align guard, fixture, tests and comments to scope_ref_type='GLOBAL_TECHNICAL'; do not create or preserve a separate SYSTEM scope.
2. **Private storage fail-open on unknown document root:** GalleryUploadService::preparePrivateRoot, GalleryService::resolvePublicImage and GalleryAdminService::resolvePrivatePreview only reject a root inside DOCUMENT_ROOT when realpath(DOCUMENT_ROOT) succeeds. If DOCUMENT_ROOT is absent or cannot be resolved, the current code can accept an unverified storage location. Fail closed when the document root cannot be resolved; reject filesystem root, document root itself, and any descendant of document root. Do not chmod an arbitrary pre-existing directory (including filesystem root); validate dedicated private directory permissions instead.

Additional hardening to include in the same P05 corrective pass:
- Bound GD image decode memory by reducing the maximum pixel count to a value compatible with the PHP runtime memory limit and test the upper boundary.
- Use a write-all operation for the ClamAV INSTREAM command header as well as payload frames.
- Validate UPLOAD_ERR_OK at the upload service boundary, not only in the HTTP controller.
- Add isolated tests for missing/unresolvable DOCUMENT_ROOT, root path rejection, document-root descendant rejection, private directory permissions, canonical scope tuple, and upload rollback/orphan cleanup.

These are source-level findings from the current branch, not merely hypothetical production configuration concerns. F02-P05 remains OPEN / NOT ACCEPTED until corrected on a main-based branch and all same-head CI/browser/package regressions pass. The separate IAM-001 Super Admin technical-only/content-publication policy exception and absent production ClamAV/storage provisioning remain production blockers; no production grants or runtime configuration are authorized.


## 10. F02-P05 remediation and baseline update — 26 December 2026

A subsequent source read-back confirms the previously recorded code findings have been addressed in the current F02 branch: the guard and MySQL fixture use scope_ref_type='GLOBAL_TECHNICAL'; upload, public-media and admin-preview storage checks reject an unresolved DOCUMENT_ROOT and filesystem/document-root descendants; private directories require owner-only permissions; image pixel ceiling is 8,000,000; ClamAV INSTREAM header uses writeAll; and the upload service validates UPLOAD_ERR_OK. The current test fixture includes explicit missing-DOCUMENT_ROOT fail-closed assertions. The latest source state is F02 branch head a6f6f27690840bff3f0f77e85b70382ce188afbe.

PR #36 is now based on main and reports mergeable=true / mergeable_state=unstable; the old F-01 branch-base conflict is resolved. The same-head checks for a6f6f276 are newly queued/in progress (36 check-runs, no failures reported at this snapshot). An earlier commit 3bd3d20c added the 8M-pixel boundary test. Do not treat source correction or queued checks as acceptance: F02-P05 remains OPEN / NOT ACCEPTED until the latest-head PHP, MySQL, ClamAV, upload integration, public/admin browser, package and CMS regression checks all complete successfully, followed by post-merge checks.

The production boundaries remain unchanged: no real storage path or ClamAV daemon is provisioned, no Super Admin gallery permissions are granted, and no production data/migration/deployment is authorized.

## 10. Superseding branch and remediation reconciliation — 26 December 2026

This section supersedes the earlier Section 3 statement that PR #36 remained based on the old F-01 branch and was non-mergeable. A fresh read of PR #36 confirms its base is now main at fa9899d9325fae2e955d1a9d32ee0de9ee3995ce, the GOV-022 review commit. The PR remains OPEN / DRAFT / UNMERGED. The F-02 branch includes the current main baseline; do not repeat a blind rebase or overwrite accepted F-01/CMS-011 files.

The direct source audit findings from the supplemental review have been remediated in the active F-02 branch:
- GalleryPermissionGuard now requires scope_ref_type='GLOBAL_TECHNICAL'; the disposable MySQL fixture uses the same canonical tuple.
- Upload preparation, public image resolution and authenticated preview fail closed if DOCUMENT_ROOT cannot be resolved; filesystem root, document-root descendants and symlink storage paths are rejected.
- Existing private directories are no longer chmodded opportunistically. The service requires an owner-only writable directory (0700 or stricter) and rejects group/world-accessible permissions.
- GD pixel ceiling reduced to 8,000,000 pixels; boundary tests cover the maximum and over-limit image dimensions.
- ClamAV INSTREAM command header now uses the write-all loop, as do payload frames.
- Upload service rejects every PHP upload status other than UPLOAD_ERR_OK before file processing.
- Disposable MySQL tests now cover absent DOCUMENT_ROOT, safe external private storage, document-root descendants, filesystem root, weak permissions, preview/public resolution and upload-error rejection.

**Current validation head:** 330549c1138804d7502ae6885d8bde88cafbb4b0. Same-head F-02 and CMS/GOV regression workflows have been queued. No CI/browser result is claimed until every required workflow on this exact head completes. The older 51889181803 run is historical evidence for its earlier head only.

**Current decision:** GOV-022 remains ACCEPTED / CLOSED for governance review only. F02-P05 remains OPEN / NOT ACCEPTED pending same-head CI, browser evidence, and closure of the separate production policy/configuration prerequisites. No production migration, role grant, ClamAV service provisioning, private-storage configuration, hosting upload, paid usage or deployment is authorized.


## 11. F02-P05 branch integration update — 26 December 2026

The F02 branch has now been rebased/merged onto the latest accepted main baseline. The integration commit is ada4a0c213cbc19d50a57fcc549e8fb0fab54cb4 (two parents: prior F02 head 91d3451b318a409eb1797cb60388d545f9e04490 and accepted main baseline 330549c1138804d7502ae6885d8bde88cafbb4b0). PR #36 now targets main, reports mergeable=true / unstable, and the old base-branch conflict is resolved. The merged diff preserves the F01/CMS-011 baseline and includes the F02 modules, gallery admin/public routes, media-safety code, upload integration tests and fixed-htdocs packaging.

Same-head validation for ada4a0c213cbc19d50a57fcc549e8fb0fab54cb4 has 36 check-runs, 30 pending at the first poll, zero failures; ten relevant workflow runs are queued. This is a CI snapshot only. F02-P05 remains OPEN / NOT ACCEPTED until all same-head checks complete, any failures are fixed, and post-merge checks pass.


## 12. CI queue control and current validation head — 26 December 2026

To prevent repeated pushes from leaving obsolete regression runs queued, concurrency groups with cancel-in-progress were added to the ten applicable workflows (CMS-003/004/005/006/009/010/011, F02, GOV-016 and GOV-017), scoped by workflow and Git ref. Superseded queued runs are now cancelled automatically; this does not change application behavior or production resources.

The branch is stable at head 171a415534f7ddfe432b828c0ea3330fbebe7208. PR #36 targets main and remains OPEN / DRAFT / mergeable=true / unstable. Current-head check-runs: 36 total, 30 queued/in progress at this snapshot, zero failures; ten applicable workflow runs queued. Wait for this exact head to complete before accepting any test evidence. If the branch changes, restart acceptance against the new final head.
