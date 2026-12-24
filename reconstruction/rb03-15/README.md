# P65-RB.03-15 — Identity, Polymorphic Reference and CMS Persistence Delta

Status: NEWLY_RECONSTRUCTED / TEST-CANDIDATE ONLY. Not production approved.
Parent baseline: consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0 + RB03-14 FK delta. This is not the missing original Database Master v1.1.

## Identity policy
- Before applying the username unique index to any non-empty database, run `migrations/RB03-15-USERNAME-PREFLIGHT.sql`; both result sets must be empty. Stop on any result and resolve account identity only with an authorized institutional owner. Never auto-rename or merge accounts.
- Username is the sole login identifier in this candidate. Canonical form: trim ASCII whitespace, lowercase ASCII, then require 3–100 characters matching [a-z0-9][a-z0-9._-]*.
- Database stores canonical username and enforces a binary-collation UNIQUE index. The service must normalize before insert/update; never depend on DB default collation for case-folding.
- Email remains optional contact metadata. It is not a login/recovery identifier and is deliberately not unique. No email login, reset, or ownership assertion until a separately verified identity/contact lifecycle is approved.
- Existing duplicate username preflight is mandatory before migration. No automatic account merge or username rewrite.

## Polymorphic reference policy
- Only explicit registry keys are allowed; no arbitrary table names, SQL fragments, or dynamic identifiers from user input.
- Candidate registry: mahasiswa -> mahasiswa_identitas; organisasi -> ormawa_organisasi; kegiatan -> kegiatan_mahasiswa; pengajuan_beasiswa -> beasiswa_pengajuan; kasus -> kemahasiswaan_kasus; dokumen -> dokumen_lampiran; halaman_cms -> cms_page; konten -> konten_informasi.
- Validate positive integer ID, allowlisted type, target existence using a prepared statement, and then independently enforce tenant/unit/record ownership scope and operation permission.
- Unknown type, missing target, missing scope, unverified authority, or unavailable registry fails closed. Existence is not authorization.
- Scope references use a separate allowlist: fakultas -> ref_fakultas; program_studi -> ref_program_studi; organisasi -> ormawa_organisasi; periode -> ref_periode_akademik. No caller-supplied table name.

## CMS persistence
Eight tables: cms_page, cms_content_revision, cms_navigation, cms_navigation_item, cms_banner, cms_faq_category, cms_faq, cms_site_setting.
- Draft/review/scheduled/published/unpublished/archived lifecycle remains service-enforced; public queries must require PUBLISHED, publication window active, and no expired valid_until.
- Navigation item target invariants: PAGE requires page_id and no arbitrary external URL; ROUTE requires an allowlisted internal route; EXTERNAL requires HTTPS and host allowlist; all other combinations reject.
- Banner requires a linked document, nonempty alt text, and a valid time window. Media scan status must be clean before public rendering.
- Every content mutation writes a revision snapshot and reuses security_audit_log; do not create a duplicate audit log.
- HTML/body sanitization and authorization are server-side. No menu hiding as security.
- CMS schema does not assert official institutional authority or approve content automatically.

## Checksum provenance
The historical embedded validation checksum is not reproducible from the exact source/manifest currently recovered and was compared to three available candidates without a match. It is therefore classified UNTRUSTED / UNRESOLVED HISTORICAL METADATA and must not be used as an integrity anchor. No value is overwritten. This work creates a new independent release manifest from the actual archived bytes/commit IDs and records provenance; it does not retroactively certify the historical checksum.

## Migration boundary
Non-idempotent. Requires a new empty disposable DB containing base v1.0 and RB03-14 delta, plus duplicate-username preflight. Never execute on production. Migration does not seed accounts, roles, permissions, settings, content, or official institutional data.
