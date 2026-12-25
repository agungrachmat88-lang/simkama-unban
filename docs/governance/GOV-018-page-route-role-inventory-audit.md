# GOV-018 — SIMKAMA Page, Route, and Role Inventory Audit

**Work ID:** GOV-018  
**Status:** ACCEPTED / CLOSED — repository/specification inventory only  
**Branch:** `gov-018-ui-role-route-inventory-audit`  
**Base:** `main` at `f95b215e164c7ce33ee30b1ea3ed0972eab8e1e2`

## 1. Purpose and boundary

Establish an evidence-based inventory before any further visual redesign. This audit inspects the current repository tree, accepted CMS specifications, the public front controller, the CMS admin workspace, and the authentication/authorization boundary. It does not change application behavior, database state, user roles, permissions, production resources, or the already accepted GOV-017 homepage.

## 2. Verified public route inventory

The accepted GOV-015 route inventory and current front controller establish these public page families:

| Page family | Supported route |
| --- | --- |
| Homepage | `/` |
| News | `/news`, `/news/{slug}` |
| Announcements | `/announcements`, `/announcements/{slug}` |
| Agenda/events | `/agenda`, `/agenda/{slug}` |
| Scholarships | `/beasiswa`, `/beasiswa/{slug}` |
| FAQ | `/faq` |
| General CMS pages, including eligible service/profile content and FAQ detail | `/pages/{slug}` |

The public information architecture in CMS-001/CMS-002 also specifies Profil Kemahasiswaan, Prestasi, Organisasi/UKM, Layanan, Kontak, and related discovery sections. These are content categories or planned information-architecture entries, not evidence of separate implemented URL routes or complete operational modules. They must use approved CMS page slugs or separately scoped modules; do not invent standalone endpoints.

## 3. Verified browser-facing files and authentication distinction

Repository root currently contains:
- `index.html`: the static public homepage, refreshed under GOV-017.
- `admin.html`: CMS Admin Workspace, with a CMS-specific login view and permission-aware dashboard/pages/navigation views.
- `auth-test.html`: a Supabase-based authentication test page. It explicitly describes itself as a test and does not constitute the approved universal product login page.
- `admin-provision.html`: provisioning utility; not a public-facing role dashboard.

The CMS admin workspace currently exposes CMS content operations. Its visible navigation is controlled by CMS permission codes. It is not evidence that separate operational dashboards for Prodi, Ormawa, Pimpinan, or Calon Mahasiswa have been implemented.

## 4. Role baseline — correction of unsupported claims

The accepted CMS-001 role model defines:
1. Super Admin.
2. Admin Kemahasiswaan.
3. Content Reviewer — optional/configurable.
4. Public Visitor — unauthenticated read-only access.

CMS-002 groups the public visitor/student experience and these three administration roles. The README explicitly states that official university role grants and operator accounts have not been provisioned. The RBAC implementation requires an active role assignment, permission grant, and exact active data scope; it does not authorize by role-name shortcut.

Therefore:
- The previously stated seven-role list is **not verified** and must not be treated as the approved role catalogue.
- Admin Prodi, Operator Ormawa, Pimpinan, and Calon Mahasiswa are not confirmed as provisioned roles by the reviewed accepted specifications.
- A student experience is specified at the public portal level, but a separate authenticated student dashboard is not proven by the current source inventory.
- No role-specific dashboard may be designed or claimed complete until the authoritative role catalogue, assignment scopes, and permissions are reconciled against an approved IAM source.

## 5. Pages requiring further work

### Public presentation
- Homepage: GOV-017 accepted; statistics remain placeholders pending an authorized student-data integration.
- News, announcements, agenda, scholarships, FAQ and CMS detail pages: routes/controllers exist; their complete live visual behavior has not been independently browser-inspected in this audit.
- Profil, Prestasi, Organisasi/UKM, service directory, contact and gallery: content categories are specified, but standalone operational pages/data are not established by this route inventory.

### Authentication and administration
- Product login: no approved single universal login page is established. `admin.html` has a CMS workspace login; `auth-test.html` is test-only.
- CMS dashboard/editor: a bounded CMS workspace exists and has accepted CMS-005–CMS-010 foundations.
- Other operational role dashboards: not established by the current frontend inventory.
- Account recovery/reset, account profile and role-switching screens: not established by the reviewed current frontend files/routes.

## 6. Evidence reviewed

- GitHub main tree at `f95b215e164c7ce33ee30b1ea3ed0972eab8e1e2`.
- `index.html`, `admin.html`, `auth-test.html`, `assets/admin.css`, and `assets/admin.js`.
- `reconstruction/rb03-19/public/index.php` — current front-controller route dispatch.
- `reconstruction/rb03-20/src/AuthHttpController.php` — login/session/logout API boundary and permission projection.
- `reconstruction/rb03-16/src/AuthorizationService.php` — active assignment, permission and exact-scope authorization.
- `docs/cms/CMS-001-functional-scope-content-architecture.md`.
- `docs/cms/CMS-002-admin-dashboard-public-portal-ux.md`.
- `docs/governance/GOV-015-post-cms010-seo-next-work-scope-review.md`.
- `README.md`.

Live visual browser inspection of the Railway preview was not available to the external inspection client during this audit; no claim of visual/browser acceptance is made.

## 7. Decisions and safeguards

1. Do not implement seven role dashboards based on the earlier unsupported list.
2. Use the accepted CMS-001/CMS-002 role model as the current design baseline, while keeping Content Reviewer optional.
3. Before adding institutional roles, reconcile the authoritative role catalogue and data scopes; do not seed production roles or accounts in this work item.
4. Treat public content route families separately from future transactional student services.
5. Keep GOV-017 closed and preserve its homepage implementation.
6. Keep CMS-011 — SEO Metadata and Indexing Foundation — registered as the sole next CMS implementation item under GOV-015. GOV-018 is a closed governance inventory and does not supersede or start CMS-011.
7. Any new visual redesign or role-dashboard implementation must be separately scoped and registered; do not mix it into CMS-011 or reopen accepted work without a demonstrated defect and approved change control.

## 8. Acceptance

| Gate | Result | Evidence |
| --- | --- | --- |
| G1 — Repository baseline identified | PASS | Main tree and current source files inspected |
| G2 — Public routes reconciled | PASS | GOV-015 inventory cross-checked with front controller |
| G3 — Public IA distinguished from implemented routes | PASS | CMS-001/CMS-002 cross-check |
| G4 — Login surfaces classified | PASS | `admin.html` and `auth-test.html` inspected |
| G5 — Role model grounded in accepted specifications | PASS | CMS-001/CMS-002 inspected |
| G6 — RBAC enforcement boundary identified | PASS | Authorization service and auth controller inspected |
| G7 — Existing homepage acceptance preserved | PASS | GOV-017 source and MPR status preserved |
| G8 — Unverified dashboards/features explicitly marked | PASS | Findings in sections 4–5 |
| G9 — Production/role provisioning boundary preserved | PASS | No production or IAM mutation performed |
| G10 — Next-work sequence preserved | PASS | CMS-011 remains sole registered next CMS implementation item |

**Final decision:** ACCEPTED / CLOSED — 10/10 audit gates PASS for repository/specification inventory only. Live visual/browser acceptance and institutional role provisioning remain outside this audit. No application code, database, IAM, Railway, or production resource was changed.
