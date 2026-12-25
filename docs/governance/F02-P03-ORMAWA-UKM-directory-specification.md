# F02-P03 — Direktori ORMAWA dan UKM

**Work item:** F02-P03  
**Status:** IMPLEMENTED / AUTOMATED AND RESPONSIVE BROWSER VALIDATION PASS / ACCEPTANCE REVIEW  
**Route:** `GET /organisasi`  
**Detail:** `GET /organisasi?type=ORMAWA&code={kode}` atau `GET /organisasi?type=UKM&code={kode}`  
**Data authority:** canonical `ormawa_organisasi` dan `ormawa_ukm` master tables from RB03-17 candidate schema  
**Decision authority:** internal delegated AI Product Owner; not formal university approval  
**Production:** NOT APPROVED — no production migration, data load, merge or deployment

## 1. Objective

Provide a public, searchable and paginated directory of student organizations (ORMAWA) and student activity units (UKM), including a public detail view. The directory is strictly a read-only public projection of existing master records plus a separate public-profile approval record.

No organization, UKM, officer, member, logo, address, email, social account, activity, or achievement may be fabricated to make the directory appear populated. If no record passes all gates, render a truthful empty state.

## 2. Source-of-truth reconciliation

The canonical RB03-17 candidate schema already defines:
- `ormawa_organisasi`: `id`, `kode_organisasi`, `nama`, `jenis`, `status_organisasi`, `approval_ref`.
- `ormawa_ukm`: `id`, `kode_ukm`, `nama`, `bidang`, `status_ukm`, `organisasi_id`.
- `ormawa_kepengurusan`, `ormawa_keanggotaan`, and related operational records.

Therefore, F02-P03 MUST NOT create a second organization or UKM master table. It reuses the canonical master tables. The older DATA-KMH-056 source also contains these entities, but RB03-17 is the runtime integration candidate used for this implementation.

CMS-003's `cms_page` lifecycle is not used as the organization master: it has no safe relational representation of ORMAWA/UKM identity or their verification/disclosure states. F02-P03 adds only the missing public-presentation and approval metadata table.

## 3. Route and UX contract

### Directory
- Route: `GET /organisasi`.
- Filters: `type=ALL|ORMAWA|UKM`, `search`, bounded pagination.
- Each card shows only master name, master category (`jenis` or `bidang`), public summary, and entity type.
- Each card opens the same route with a stable master code in the query string.
- Responsive layout: two columns on wider screens; one column on narrow screens.
- Empty state: “Informasi organisasi belum tersedia. Profil akan ditampilkan setelah data organisasi diverifikasi dan disetujui untuk dipublikasikan.”
- No count/claim about the total university organization inventory.

### Detail
- Same route with exact entity type and master code.
- Shows master name/category plus approved public summary and description only.
- Missing, withdrawn, expired, inactive or unapproved profile returns generic 404.
- No officer names, personal contacts, member counts, membership lists, student identifiers, internal approval references, or private operational records.

## 4. Publication and disclosure gates

A record is visible only if all conditions pass:
1. Master record exists in the canonical ORMAWA/UKM table.
2. Master status is exactly `AKTIF`. Other/unknown status labels fail closed and remain hidden until an approved status mapping is documented.
3. A linked `ormawa_public_profile` exists for exactly one subject (one organization OR one UKM).
4. `verification_status='VERIFIED'`, with verifier identity and timestamp.
5. `disclosure_approved=1`, with separate approver identity and timestamp. The verifier and disclosure approver must be different users.
6. `publication_status='PUBLISHED'`, with publisher identity and timestamp.
7. `published_at <= UTC_TIMESTAMP()` and `valid_until IS NULL OR valid_until > UTC_TIMESTAMP()`.

Publication states:
- Verification: `PENDING`, `VERIFIED`, `REJECTED`.
- Disclosure: `disclosure_approved=0|1`.
- Publication: `DRAFT`, `PUBLISHED`, `WITHDRAWN`.

A withdrawn or expired profile is immediately excluded. Changing master status away from exact `AKTIF` immediately hides the profile without deleting the public-profile history.

## 5. Public-profile data model

Additive table: `ormawa_public_profile`.

| Field | Purpose | Public? |
|---|---|---|
| `organisasi_id` / `ukm_id` | Exactly one FK to canonical master | No |
| `public_summary` | Approved short public description | Yes |
| `public_description` | Approved public detail text | Yes |
| `verification_status` | Verification gate | No |
| `verified_by_user_id`, `verified_at` | Verification audit reference | No |
| `disclosure_approved` | Explicit disclosure gate | No |
| `disclosure_approved_by_user_id`, `disclosure_approved_at` | Disclosure approval evidence | No |
| `publication_status` | Draft/published/withdrawn gate | No |
| `published_by_user_id`, `published_at`, `valid_until` | Publication evidence/window | No |
| timestamps | Record lifecycle | No |

The migration is additive, idempotent, has restrictive FKs and CHECK constraints, and contains no seed rows or role grants. It is not executed against production. The migration does not yet provide an admin editing workflow; only the public read model and page are in this work item.

## 6. IAM and governance

- Preserve exactly seven authenticated roles: Super Admin, Admin Kemahasiswaan, Pimpinan, Admin Prodi, Operator ORMAWA, Mahasiswa, Alumni.
- Public visitor remains unauthenticated.
- Do not add roles, grant role permissions, or infer formal institutional authority.
- Operator ORMAWA may be the source of a proposed profile, but may not verify or approve their own public disclosure.
- The public read model has no write operation.
- A future management workflow must enforce ORMAWA scope, independent verification/disclosure approval, and audit events server-side before it can be accepted.

## 7. Security and privacy

- Prepared statements and bounded inputs for search, filters, pagination, and detail code.
- Search escapes SQL LIKE wildcards.
- HTML output uses context-appropriate escaping.
- Public queries select only the allowlisted public fields.
- No joins to `ormawa_kepengurusan` or `ormawa_keanggotaan`; no personal data is exposed.
- No logo/media/contact/social links until media validation, licensing, contact disclosure and URL policies are separately accepted.
- No public route for draft, pending, rejected, withdrawn, expired, inactive or unknown-status records.
- Generic 400/404/503 responses; no database or internal exception disclosure.

## 8. Test plan and evidence

The isolated Playwright browser harness validates desktop (1440px), tablet (768px), and mobile (390px) viewports, including horizontal overflow and responsive grid behavior; directory/detail/search behavior; keyboard reachability of the search control; and response security headers. Screenshots are archived as CI artifacts; all fixtures are synthetic and served only by the ephemeral PHP test router.



CI-only tests use clearly synthetic fixtures in a disposable MySQL schema. These fixtures are never seeded into any app, preview, or production database.

Required checks:
- Migration syntax and FK/CHECK enforcement.
- Active-only master status; exact `AKTIF` allowlist.
- Verification and disclosure approval required.
- Independent verifier/discloser required by database constraint.
- Published-only and publication window.
- Organization and UKM type filters, search, pagination, detail.
- Inactive, draft, pending, unapproved, expired and future publication hidden.
- Escaping, invalid input, generic not-found, empty state, no fake records.
- Fixed-htdocs private package inclusion and existing CMS regression.

A public/live Railway deployment is not required for this read-only work item and remains prohibited while it creates non-zero cost risk. The isolated CI browser preview is the accepted no-charge viewport environment for this work item; it does not replace later production smoke testing or institutional content verification.

## 9. Acceptance criteria

F02-P03 can close only when:
- G1: schema provenance and source mapping are read back and verified;
- G2: route/list/detail behavior passes HTTP and MySQL integration tests;
- G3: all public records are verified, disclosure-approved, published, in-window and master-active;
- G4: privacy, XSS, SQL injection, direct detail access and no-data behavior pass;
- G5: empty, populated, filtered, detail, 404 and service-error states are covered;
- G6: mobile/tablet/desktop preview checks pass when a no-charge environment exists;
- G7: canonical master entities are reused without duplication;
- G8: existing CMS regression workflows pass;
- G9: source, migration, tests, CI results and traceability documentation are read back;
- G10: no merge, production deployment, paid spend or role-baseline change occurs.

**Current acceptance:** all F02-P03 technical gates are eligible for FULL PASS after the final commit's complete CI and regression results are read back; public deployment and real institutional content remain outside this work item's release boundary.
