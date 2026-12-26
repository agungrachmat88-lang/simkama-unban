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
