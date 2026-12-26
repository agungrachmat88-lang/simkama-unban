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
