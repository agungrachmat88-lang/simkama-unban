# IAM-001 — Seven-Role Authorization and Permission Baseline

**Work item:** IAM-001  
**Status:** DESIGN BASELINE — owner-approved; institutional authorization and implementation validation pending  
**Decision authority:** Explicit project-owner decision in the SIMKAMA UNBAN project conversation, 25 December 2026  
**Repository baseline:** `main`; this document is a governance/design artifact only.

## 1. Purpose and binding decision

The product baseline contains exactly seven primary authenticated roles:

1. `SUPER_ADMIN` — Super Admin
2. `ADMIN_KEMAHASISWAAN` — Admin Kemahasiswaan
3. `PIMPINAN` — Pimpinan
4. `ADMIN_PRODI` — Admin Program Studi
5. `OPERATOR_ORMAWA` — Operator ORMAWA
6. `MAHASISWA` — Mahasiswa
7. `ALUMNI` — Alumni

This decision supersedes the earlier 13-role draft as the active product-design baseline. Content Reviewer is **not** an eighth primary role; it may be implemented as a separately enabled workflow capability/permission assignment. Public Visitor is unauthenticated and is not an account role.

This is an owner-approved product specification. It does not by itself establish the university's formal delegation of authority, appoint real users, provision production accounts, or authorize production data access. Those require institutional approval and controlled provisioning.

## 2. Authorization model

Use RBAC plus mandatory data-scope checks (RBAC+scope). A role name alone never grants access.

Every protected request must validate:
- authenticated, active account and valid session;
- active role assignment for the requested context;
- explicit permission code for the requested action;
- exact scope membership (university, faculty, study program, ORMAWA, or self);
- resource state and workflow transition rules;
- audit event for sensitive mutations and decisions.

Default deny. Missing, expired, ambiguous, or conflicting assignment/scope denies access. Never infer scope from a user-supplied request parameter. Enforce authorization server-side for every API and object, not only by hiding UI controls.

### Scope vocabulary

- `GLOBAL_TECHNICAL`: system configuration and technical operations only.
- `UNIVERSITY`: approved university-wide operational records.
- `FACULTY:<id>`: explicitly assigned faculty and descendants only.
- `STUDY_PROGRAM:<id>`: explicitly assigned program only.
- `ORMAWA:<id>`: explicitly assigned organization only.
- `SELF:<subject_id>`: the authenticated person's own permitted records.
- `AGGREGATE`: approved aggregate/summary datasets; no row-level personal data by default.
- `PUBLIC`: published public content only.

Scopes are assigned by authorized provisioning, never self-selected by the account holder.

## 3. Role catalogue and boundaries

| Role | Primary purpose | Default scope | Explicit exclusions |
|---|---|---|---|
| Super Admin | Technical administration, security, account/role configuration, integrations, backup and audit infrastructure | GLOBAL_TECHNICAL | No routine ownership of student statistics, content decisions, scholarship decisions, or organization approvals |
| Admin Kemahasiswaan | University-level operational data, public content, services, imports/exports and reports | UNIVERSITY | Cannot grant itself institutional authority; cannot bypass approval/workflow/audit |
| Pimpinan | Monitoring, strategic oversight, dashboards and authorized reports | AGGREGATE; specific UNIVERSITY reports only if formally granted | No routine create/update/delete of operational records; no unrestricted personal-data export |
| Admin Prodi | Manage approved prodi-scoped student activity and submissions, verify prodi-level records, prepare reports | STUDY_PROGRAM:<id> | Cannot view/change other programs or university master data |
| Operator ORMAWA | Manage assigned organization profile, activities, membership proposals and accountability submissions | ORMAWA:<id> | Cannot act for another ORMAWA; cannot approve own submissions or self-assign members |
| Mahasiswa | Use student services, submit own applications, view own status and profile | SELF:<subject_id>; PUBLIC | No access to another student's records; no approval of own requests |
| Alumni | Use alumni-specific services and maintain permitted alumni profile | SELF:<subject_id>; PUBLIC | No access to student-only records or other alumni's private data |

Super Admin's technical ability to maintain accounts and role assignments must be separated from substantive institutional approval. High-risk role grants should require an independently authorized grant workflow and be audited.

## 4. Permission matrix

Legend: **M** = manage within assigned scope; **R** = read; **S** = submit/propose; **V** = verify/review; **A** = approve/decide; **—** = no access by default. Every positive permission remains scope- and state-constrained.

| Resource / action | Super Admin | Admin Kemahasiswaan | Pimpinan | Admin Prodi | Operator ORMAWA | Mahasiswa | Alumni |
|---|---:|---:|---:|---:|---:|---:|---:|
| System configuration / integrations | M | — | — | — | — | — | — |
| Account lifecycle / role assignments | M* | R (operational users) | R (summary) | — | — | — | — |
| Student master data | — | M | R (aggregate) | R/M (assigned prodi, limited fields) | — | R (self) | R (self alumni fields) |
| Faculty / study-program master data | — | M | R | R (assigned prodi context) | — | R (public) | R (public) |
| Statistical import/export | — | M | R (approved aggregate) | S (prodi-scoped submission only) | — | — | — |
| Homepage statistics | — | M | R | R (assigned prodi aggregate) | — | R (public) | R (public) |
| News / announcements | — | M | R | S | S (organization-related only) | R (published) | R (published) |
| Agenda / events | — | M | R | S/M (prodi events) | M (assigned ORMAWA events) | R; S/register where enabled | R; register where enabled |
| Scholarships | — | M | R (aggregate) | R/S (refer students, if enabled) | — | R/S (own application) | R/S only for alumni-eligible schemes |
| FAQ / public information pages | — | M | R | S | S (organization-specific) | R | R |
| ORMAWA registry / profile | — | M | R (aggregate) | R (assigned prodi only) | M (own organization profile) | R (published) | R (published) |
| ORMAWA proposals / reports / LPJ | — | M/V/A per delegated workflow | R (approved reports) | V (assigned prodi) | S/M (own organization) | R (public/own involvement only) | — |
| Student service applications | — | M/V/A per service delegation | R (aggregate/status) | V (assigned prodi where required) | — | S/R (own) | S/R (own eligible services) |
| Reports and exports | Technical logs only | M (university operational) | R (authorized aggregate) | R/export (assigned prodi, minimized) | R/export (own ORMAWA) | R (own) | R (own) |
| Audit logs | M (technical/security) | R (operational events within scope) | R (approved oversight summaries) | — | — | — | — |

`M*` means Super Admin may administer technical identity infrastructure but must not approve its own privileged grant or use technical access as substantive data authority. A second authorized approver is required for privileged assignments. Any direct break-glass access is time-limited, justified, logged, and reviewed.

## 5. Workflow and segregation-of-duties rules

1. Public content: Admin Kemahasiswaan may publish directly when the optional reviewer capability is disabled. If enabled, author and reviewer must be different actors; reviewer can approve or return, not silently edit the author's content.
2. ORMAWA: Operator submits proposals/reports/LPJ; the assigned verifier/approver is a separate authorized actor (Admin Prodi or Admin Kemahasiswaan according to the configured workflow). Operator cannot approve its own submission.
3. Student services/scholarships: student submits own application; authorized operator verifies; designated decision-maker approves. Student cannot change decision state.
4. Role grants: requester cannot approve their own grant. Privileged roles require dual control and an expiry/review date where appropriate.
5. Data import: only Admin Kemahasiswaan may confirm university-level statistical imports. Validate, preview, confirm, log and provide safe recovery; never silently overwrite.
6. Pimpinan: dashboards default to aggregate data. Row-level or identifiable data requires a separate explicit permission, legitimate purpose, and institutional authorization.
7. Rejection/return requires a reason; approval/rejection records actor, timestamp, prior/new state, scope and reason.
8. No permission is implied by UI visibility, route obscurity, job title, email domain, or possession of an identifier.

## 6. Permission code catalogue (minimum)

Use stable, action-oriented permission codes, including at minimum:

- `system.config.manage`, `system.integrations.manage`, `system.backup.manage`
- `identity.accounts.read`, `identity.accounts.manage`, `identity.roles.assign`, `identity.roles.approve`
- `students.read`, `students.manage`, `faculties.manage`, `study_programs.manage`
- `statistics.import`, `statistics.validate`, `statistics.confirm`, `statistics.export`, `statistics.read.aggregate`
- `content.news.manage`, `content.announcements.manage`, `content.events.manage`, `content.scholarships.manage`, `content.faq.manage`, `content.pages.manage`
- `content.submit`, `content.review`, `content.publish`
- `ormawa.profile.manage`, `ormawa.submission.create`, `ormawa.submission.verify`, `ormawa.submission.approve`
- `services.application.create.self`, `services.application.read.self`, `services.application.verify`, `services.application.decide`
- `reports.read`, `reports.export`, `audit.read`

Do not implement wildcard permissions such as `*` for operational roles. Map each API operation to explicit permission code(s) and a scope policy.

## 7. Role assignment and multiple-role users

- One person may hold multiple approved assignments (for example, lecturer and prodi administrator) when formally appointed.
- Each assignment has issuer, scope, start/end dates, status, and evidence/reference to the institutional appointment.
- A user must select or be routed into one active role context per session/action; no implicit union of all permissions.
- Switching context re-evaluates permissions and scope; invalidate cached authorization.
- Revocation/expiry takes effect immediately for new requests and active sessions are refreshed/revoked.
- Never create real university accounts or role assignments from this specification alone.

## 8. Explicit non-goals / deferred decisions

- No eighth primary role. Content Reviewer remains optional workflow capability.
- Public Visitor remains anonymous public access.
- No separate Admin Fakultas, Dosen Pembina, Pembina ORMAWA, Pengurus ORMAWA, Wakil Rektor, Kepala Biro, or Operator Kemahasiswaan role in the active catalogue. Their institutional positions may be represented as attributes/assignments under an approved one of the seven roles, not as automatic permissions.
- Exact delegation between Admin Kemahasiswaan, Admin Prodi, and Pimpinan for each institutional service must be confirmed against university regulations/SK before production activation.
- No production database, accounts, grants, schema, or permission seed is changed by this document.

## 9. Acceptance checklist for this specification

- [x] Exactly seven primary authenticated roles match the explicit project-owner decision.
- [x] Content Reviewer is not counted as an eighth primary role.
- [x] Public Visitor is anonymous, not an authenticated role.
- [x] Every role has a purpose, default scope and explicit exclusions.
- [x] Resource/action matrix covers core operational modules.
- [x] Default-deny, server-side permission and exact-scope enforcement are mandatory.
- [x] Segregation of duties and self-approval prohibitions are defined.
- [x] Multiple-role assignment and role-context switching are constrained.
- [x] No production provisioning or database mutation is authorized.
- [ ] Institutional authority/delegation validated by approved university regulation/SK before production grants.
- [ ] Existing IAM implementation and tests mapped against this matrix in a separate implementation work item.

**Specification acceptance:** ACCEPTED as the project-owner-approved design baseline for seven-role product architecture.  
**Production IAM acceptance:** NOT YET ACCEPTED; requires institutional delegation evidence and implementation-level positive/negative tests.
