# F02-P05 — Gallery Media Security and Implementation Contract

**Work item:** F02-P05 — Galeri Kegiatan Mahasiswa  
**Status:** DESIGN BASELINE RECORDED; IMPLEMENTATION OPEN / NOT ACCEPTED  
**Branch:** `f02-public-pages-foundation`  
**Production approval:** NO  
**Release boundary:** No production migration, deployment, hosting upload, paid service, merge, or public release.

## 1. Reuse existing platform capabilities

- `dokumen_lampiran` is the canonical file registry. Do not create a second media/file registry.
- Gallery-specific records may hold photo metadata and reference `dokumen_lampiran.id`; they must not duplicate storage keys, MIME, size, checksum, classification, scan status, or uploader.
- Reuse `security_audit_log` for immutable security/admin event evidence and `workflow_riwayat_status` for lifecycle transitions where their existing contracts are compatible. Do not create parallel audit/history tables.
- Preserve the approved seven-role IAM baseline. Do not create a role, grant, or permission bypass.

## 2. Required gallery behavior

Public read-only routes are proposed as `GET /galeri` and `GET /galeri/{public_slug}`. Only approved, published records inside their publication window may be visible. The public projection contains title, date, category, description, alt text, and a safe opaque image URL; never storage keys, internal document IDs, uploader IDs, private metadata, or audit details.

The authorized administration experience must support category and photo management, create/edit/delete, upload, ordering, draft/publish/unpublish, preview, and change history. Every mutation must be authenticated, authorized server-side, CSRF-protected, validated, and audited. Preview must not make draft media publicly retrievable.

## 3. Media safety invariants

1. Uploads are accepted only through an authenticated and authorized server-side path with strict request, file-size, count, and rate limits.
2. Allow only JPEG, PNG, and WebP raster images. Reject SVG, animated/active formats, extension/MIME mismatches, corrupt images, oversized dimensions, and files that cannot be decoded.
3. Verify actual MIME with server-side file inspection and decode the image; re-encode accepted raster images to strip EXIF and embedded metadata. Re-encoding is sanitization, **not** malware scanning.
4. Write to a private quarantine location outside the webroot using server-generated opaque storage keys. Never use client filenames as paths and never expose storage keys.
5. A file is not eligible for public delivery until an approved scanner has explicitly recorded a clean result. Missing, pending, failed, unavailable, or unknown scan state fails closed. Do not set `scan_status=CLEAN` merely because image decoding succeeded.
6. Public image delivery must resolve an opaque identifier to a gallery record and canonical document record, then verify publication status, publication window, public classification, clean scan state, and permitted MIME on every request. Serve with fixed content type, `X-Content-Type-Options: nosniff`, safe cache policy, and no directory listing.
7. Deletion/unpublish must revoke public delivery immediately. Orphan cleanup must be reference-aware and must never delete a file still referenced by another record.
8. Record upload, scan outcome, metadata changes, reorder, preview, publish, unpublish, and deletion in the existing audit/history facilities, with actor derived only from the authenticated principal.

## 4. Acceptance evidence required

- Disposable MySQL migration and integration tests; no production schema execution.
- Upload tests for MIME/extension mismatch, corrupt images, limits, path traversal, metadata stripping, scanner pending/clean/failure/unavailable, and unauthorized/CSRF requests.
- Public delivery tests for draft, unpublished, expired, withdrawn, private, unscanned, failed-scan, and valid clean-public records.
- Authorization tests proving only the already-authorized Super Admin permission path can mutate gallery content; no new role or implicit grant.
- CRUD, ordering, preview, publish/unpublish, deletion, and audit/history tests.
- Playwright desktop/tablet/mobile evidence for listing, category filtering, detail, empty state, image loading, alt text, and no horizontal overflow.
- Fixed-htdocs package verification proving private storage/quarantine remains outside the public webroot.
- Same-head regression runs for existing CMS/GOV workflows and archived browser evidence.
- Read-back of source, tests, CI results, artifacts, and this acceptance record before closure.

## 5. Verified dependencies and blockers

The canonical schema contains `dokumen_lampiran`, `security_audit_log`, `workflow_riwayat_status`, `iam_permission`, and `iam_role_permission`. The disposable F-02 fixture currently does not model the complete IAM/file registry, and no institutional permission grants are seeded. The current RB03-19 integration README explicitly excludes file uploads.

No approved malware-scanner service/daemon, scanner integration, private storage adapter, or safe media-serving implementation has been evidenced in the current integration. Therefore the implementation must not claim upload/public-image acceptance until a scanner integration is available and tested. A clean image decode/re-encode step cannot substitute for malware scanning.

Before implementation can be accepted, verify the existing Super Admin permission assignment and a real scanner integration contract. If either is absent, keep the relevant functionality disabled and the work item OPEN / NOT ACCEPTED; do not bypass authorization or invent an institutional permission grant.

## 6. Current decision

This contract records the security and reuse baseline only. It does not claim that gallery routes, upload, scanner integration, administration, or public delivery have been implemented. F02-P05 remains **OPEN / NOT ACCEPTED**. P06 must not start until P05 is fully validated and closed.


## 7. Implementation progress update — 2026-12-26

Implemented on the active F-02 branch after the initial contract:
- `20261226_f02_p05_gallery.sql`: category and photo metadata tables; photo rows reference `dokumen_lampiran.id`; no duplicate file registry.
- `GalleryService.php`: published-only list/detail and opaque-ID image resolution. Every public read requires active category, PUBLISHED state, non-withdrawn state, PUBLIC classification, CLEAN scan state, permitted raster MIME, and the expected document owner relationship.
- `GalleryPublicController.php`: `/galeri`, `/galeri/{slug}`, and `/media/galeri/{opaque-id}`; media response uses fixed WebP content type, nosniff and safe cache headers.
- `GalleryUploadService.php`: private storage outside document root, actual MIME/extension/dimension validation, source and sanitized-image ClamAV INSTREAM checks, server-generated storage key, WebP re-encoding, checksum, canonical document row, and draft gallery metadata in a transaction. This service is not yet exposed through a complete authenticated admin endpoint.
- `mysql_gallery_directory.php` and disposable fixture: published-only visibility, pending scan exclusion, unpublish revocation, workflow history and audit event checks.
- Public routing is connected in the fixed-htdocs front controller.

## 8. Remaining acceptance blockers

- The authenticated Super Admin admin API/UI for category CRUD, photo CRUD/edit/delete, reorder, preview, publish/unpublish and history is not yet complete.
- Permission codes are included in the session permission projection, but institutional role-permission and active scope grants are not evidenced. No grant has been inserted or assumed.
- A real ClamAV daemon/socket and configuration is not available in this repository/runtime evidence. Scanner unavailability correctly fails closed; therefore a successful real upload cannot yet be demonstrated.
- No end-to-end browser evidence for gallery list/category/detail/image and admin workflow has been archived.
- CI for the current head `61a5bdccc491fc371d8aacf89359b4b391577d29` has not yet completed. Earlier package CI caught a PHP namespace separator defect; that defect was corrected, but the corrected code is awaiting fresh CI evidence.

**Decision remains OPEN / NOT ACCEPTED.** Do not treat the metadata migration, scanner adapter, or public read path as final feature acceptance. P06 remains blocked until all acceptance criteria pass.


## 9. Latest implementation increment — 2026-12-26

The following previously-open components have now been implemented on the active PR branch:
- `GalleryAdminService.php`: permission- and scope-gated category create/edit/activation, photo listing/edit, logical deletion, reorder, and preview metadata.
- `GalleryAdminController.php`: authenticated cookie-session routes under `/api/v1/cms/gallery`; mutating requests require same-origin HTTPS and CSRF; publication and media upload permissions are rechecked by service boundaries. Draft image preview is available only through a permission-gated, no-store endpoint.
- `GalleryUploadService.php`: upload service now independently enforces `CMS_GALLERY_MEDIA_UPLOAD`, not merely the controller.
- `GalleryService::setPublicationStatus`: publication service now independently enforces `CMS_GALLERY_PUBLISH`.
- `admin-gallery.html`, `assets/admin-gallery.css`, `assets/admin-gallery.js`: responsive Super Admin workspace for category management, photo upload, edit, reorder, preview, history, publish/unpublish and logical delete. The existing CMS workspace exposes the gallery entry only when effective `CMS_GALLERY_READ` is true.
- Homepage's approved gallery section now links to `/galeri`; public gallery renders published categories and category filters.
- `gallery_public_http_contract.php`, expanded `mysql_gallery_directory.php`, expanded media safety tests, and `gallery_admin_browser.spec.js` added.
- Fixed-htdocs packaging includes the gallery admin page and assets; package verification asserts these files exist.
- Permission catalog migration inserts only the eight gallery permission definitions. It intentionally creates no role-permission grant or data scope. IAM enforcement continues to require exact active assignment, role permission, and exact active GLOBAL_TECHNICAL scope.

## 10. Current acceptance state and remaining blockers

**Implemented, awaiting CI validation:** public list/detail/category filtering, gated media response, admin service/controller/UI, upload pipeline integration, lifecycle/audit, responsive admin browser tests, HTTP contracts, disposable MySQL integration, package inclusion.

**Still OPEN / NOT ACCEPTED because objective proof is incomplete:**
1. CI workflows for the latest branch head have been created but GitHub Actions runs are still queued; no PASS is claimed until jobs actually complete.
2. A live ClamAV daemon/socket has not been configured or demonstrated. Upload intentionally fails closed when the scanner is unavailable.
3. No institutional Super Admin role-permission grant and active GLOBAL_TECHNICAL scope have been evidenced. The migration only registers permission codes; it does not grant them. The disposable MySQL test grants them only inside the isolated test fixture.
4. Browser tests use a controlled API fixture; they validate admin UI interactions/layout, not a production-connected authenticated user or live media upload. Public gallery route HTTP tests use injected projections; actual DB visibility is covered separately by MySQL tests.
5. The package is a build artifact only; no deployment, production migration or live environment configuration is authorized.

Runtime configuration expected for eventual enablement:
- `GALLERY_PRIVATE_STORAGE`: absolute private storage directory outside document root.
- `GALLERY_CLAMD_SOCKET`: reachable ClamAV daemon socket (for example, a local Unix socket).
- Existing `APP_ORIGIN` and `LOGIN_FINGERPRINT_KEY` remain required by the authentication runtime.

**Decision: OPEN / NOT ACCEPTED.** Do not start P06. No production role grants, migration, deployment, merge or paid service use.


## 11. Validation snapshot — 2026-12-26

- Branch head read back from Git ref: 95da9a6cbd816f5facc7deeaee8aaa40ca10a238.
- PR #36 read back: OPEN, DRAFT, UNMERGED.
- F-02 workflow run 51871889607 on this head: all eight jobs (including gallery-admin-browser) were QUEUED at the time of inspection. No test result or screenshot artifact is represented as passing.
- Latest code changes explicitly require the canonical role code SUPER_ADMIN in addition to an active permission assignment and exact active GLOBAL_TECHNICAL scope. The permission migration still does not grant permissions.
- Disposable MySQL fixture contains a Super Admin and a non-Super Admin principal. Integration assertions reject both an unassigned principal and a non-Super Admin principal even if the latter is given the gallery permission in the fixture.
- GalleryAdminService reorder is idempotent when requested order is already current; activity dates are calendar-validated.
- A closure-capture defect in the authenticated session resolver was corrected by explicitly capturing the session manager.
- No live ClamAV daemon/socket, institutional Super Admin grant/scope, completed Actions run, or end-to-end live media upload evidence has been produced.

**Final decision remains OPEN / NOT ACCEPTED.** This is a recorded validation snapshot, not an acceptance certificate. P06 remains blocked.


## 11. Authorization hardening — 2026-12-26

Added `GalleryPermissionGuard.php` after reviewing the approved role baseline. Gallery administration, audit history, private preview, media upload and publication now require all of:
- exact effective permission code,
- active `GLOBAL_TECHNICAL / GLOBAL_TECHNICAL / 1` data scope,
- active, in-period assignment to the exact `SUPER_ADMIN` role.

The guard is called by service boundaries (not only HTTP controllers), including the upload and publication services. The disposable IAM fixture now models both `SUPER_ADMIN` and `ADMIN_KEMAHASISWAAN`; its MySQL test verifies denial for an unassigned user, a non-Super Admin even when test-granted the same permission and scope, and a Super Admin assignment without the exact active scope. These grants exist only in the disposable CI fixture. The production migration still registers permission definitions only and does not grant them.

**Current decision remains OPEN / NOT ACCEPTED** until current-head CI is completed and a real scanner/runtime configuration plus institutional Super Admin permission/scope assignment is evidenced.


## 12. Expanded security and browser verification — 2026-12-26

- MySQL fixture now includes a clean PUBLIC record, a pending-scan record, and a CLEAN INTERNAL record. Public projection/detail tests assert that only the clean PUBLIC record is exposed.
- Added a path-traversal media-key rejection test.
- Added public Playwright coverage for category filtering, detail, actual WebP image decode, alt text, empty state, and desktop/tablet/mobile overflow; screenshots are archived as `f02-p05-gallery-public-browser-evidence`.
- Added a live ClamAV container CI job. It checks the INSTREAM adapter against a clean fixture and the harmless EICAR antivirus test signature. This validates scanner protocol integration in CI only; it does not configure the future production/runtime daemon.
- All current-head F-02 jobs remain QUEUED at the time of this update. No CI PASS, screenshot artifact, or successful ClamAV integration is claimed until completed runs are observed.


## 13. Final authorization test refinement — 2026-12-26

The Super Admin guard now joins role, permission and scope on the **same** active `iam_penugasan_peran` assignment. This closes a cross-assignment authorization flaw where a user could otherwise combine a Super Admin assignment without scope with a different role assignment carrying the gallery permission and scope. The disposable MySQL fixture includes that mixed-assignment negative case, alongside non-Super Admin and missing-scope denials.

The workflow also installs GD in the PHP contract job for the WebP sanitization capability. Latest workflow runs are still QUEUED; acceptance remains OPEN / NOT ACCEPTED.


## 14. Corrective review — 2026-12-26

The additional review found and corrected these defects:
- Gallery photo edit listing now includes the existing description field, preventing an edit of another field from silently clearing the description.
- Photo edits reject inactive categories; upload descriptions are trimmed and bounded.
- Public gallery listing/detail pages no longer return 503 solely because private media storage is not configured. Image resolution still fails closed and returns no image until an absolute private storage root is configured.
- Both public image resolution and authenticated admin preview reject any private storage root located inside the web document root.
- Gallery permission enforcement now uses the canonical IAM scope vocabulary `GLOBAL_TECHNICAL`, not an invented `SYSTEM` scope.
- `GalleryPermissionGuard` verifies the Super Admin role code, requested permission, and exact active GLOBAL_TECHNICAL scope on the **same** active role assignment. The MySQL negative test covers the mixed-assignment case (Super Admin role on one assignment; permission/scope on a different role assignment).
- The upload controller calls the same scoped permission guard; no undefined authorization property is used.
- The media safety test now verifies actual GD WebP sanitization and output dimensions. The PHP contract CI job installs GD.
- Added live ClamAV INSTREAM CI integration (clean sample plus harmless EICAR signature) and public-gallery browser checks (category, detail, image decode, alt text, empty state and responsive layouts).

**IAM policy exception requiring formal confirmation:** the owner-approved gallery requirement names Super Admin as the operator for content CRUD and publication. The separate IAM-001 baseline describes Super Admin as technical-only and excludes routine content decisions; it also names GLOBAL_TECHNICAL as the Super Admin scope. This implementation follows the explicit gallery requirement at product-design level, but institutional authorization for Super Admin to make gallery publication decisions must be confirmed before production provisioning. Do not silently broaden the role or create production grants.

**Latest state:** corrections are committed on the existing F-02 branch. GitHub Actions has created current-head validation runs, but they remain QUEUED; no PASS or screenshot artifact is claimed. Live runtime storage, ClamAV service configuration and institutional permission/scope provisioning remain unverified. P05 remains **OPEN / NOT ACCEPTED**.


## 15. Homepage gallery integration — 2026-12-26

The homepage gallery section now consumes the published-only `GET /api/v1/public/gallery` projection and renders up to four approved photos with category, activity date, alt text, and detail links. It retains a truthful empty state when no eligible photo is published or when the API is unavailable. The browser fixture now serves the homepage and static assets and checks that gallery cards and the full-gallery link render. The public gallery API is also covered by the PHP HTTP contract and fixed-package route assertion.

This is an implementation addition only; its browser and CI evidence remains pending until the current-head workflow completes.
