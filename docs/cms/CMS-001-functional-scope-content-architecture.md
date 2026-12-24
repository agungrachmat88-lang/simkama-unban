# CMS-001 — Functional Scope & Content Architecture

**Project:** SIMKAMA / Sistem Informasi Kemahasiswaan Universitas Bandung (UNBAN)  
**Work ID:** CMS-001  
**Document ID:** SIMKAMA-CMS-SPEC-001  
**Version:** 1.0  
**Status:** ACCEPTED — Internal Product Owner  
**Date:** 24 December 2026  
**Repository:** agungrachmat88-lang/simkama-unban  
**Scope boundary:** Requirements and content architecture only; no implementation authorization in this work item.

---

## 1. Purpose and decision

CMS-001 establishes the functional scope and content architecture for the public-facing Kemahasiswaan portal and its administrator CMS. The CMS is a foundational component of SIMKAMA UNBAN.

**Decision:** The public portal and administrator CMS are two interfaces over one application and one governed content data model. Administrators manage content once; approved content is rendered on the public portal and, where relevant, reused by future operational modules. Duplicate manual entry of the same announcement, event, scholarship, or achievement is prohibited when a verified source record already exists.

This specification is an internal product design. It does not assert official university policies, organizational structures, names of office holders, or approval authorities that have not been formally supplied and verified.

## 2. Product objectives

1. Allow authorized university staff to maintain public information without developer intervention.
2. Separate public presentation from authenticated administration.
3. Provide safe content lifecycle controls: draft, review, schedule, publish, unpublish, archive, and restore where authorized.
4. Provide preview, media management, revision history, and auditability.
5. Establish reusable content structures for future student-affairs modules.
6. Protect personal, confidential, and restricted information from public exposure.
7. Keep the application compatible with the selected shared-hosting target: PHP 8.4 and MySQL/MariaDB, subject to final host capability verification.

## 3. Users and authorization model

Authorization is role-based and permission-based. A user's role grants a set of permissions; access must be checked server-side for every protected request and mutation.

### 3.1 Roles

| Role | Purpose | Default authority |
|---|---|---|
| Super Admin | Technical and platform governance | Manage system settings, users, roles, permissions, CMS configuration, all content, audit logs |
| Admin Kemahasiswaan | Operational content administrator | Create, edit, preview, submit, publish and archive content within assigned scope |
| Content Reviewer (optional configurable role) | Content quality review | Review, return for revision, approve content for publication if workflow policy requires |
| Public Visitor | Unauthenticated portal visitor | Read published public content only |

No assumption is made that every university will use a separate reviewer. The workflow must be configurable: direct publication by Admin Kemahasiswaan may be enabled or disabled by Super Admin. Sensitive or institutionally authoritative content should use a designated approval path once the university confirms its authority matrix.

### 3.2 Permission matrix

| Capability | Super Admin | Admin Kemahasiswaan | Reviewer | Public |
|---|---:|---:|---:|---:|
| View admin dashboard | Yes | Yes | Yes | No |
| Manage users and roles | Yes | No | No | No |
| Manage global site settings | Yes | No | No | No |
| Create/edit content | Yes | Yes | No | No |
| Preview draft | Yes | Yes | Yes | No |
| Submit for review | Yes | Yes | No | No |
| Approve/reject review | Configurable | Configurable | Yes | No |
| Publish/unpublish | Yes | Configurable | Configurable | No |
| Schedule publication | Yes | Yes | No | No |
| Archive content | Yes | Yes, scoped | No | No |
| Permanently delete | Restricted, exceptional | No | No | No |
| Manage media library | Yes | Yes, scoped | No | No |
| View audit trail | Yes | Scoped/read-only if granted | No | No |
| Read published public content | Yes | Yes | Yes | Yes |

**Security rule:** hiding a menu is not authorization. All permissions must be enforced by the backend. Super Admin activity must also be audited.

## 4. Public portal information architecture

### 4.1 Primary navigation

1. Beranda
2. Profil Kemahasiswaan
3. Informasi: Pengumuman, Berita, Artikel / Informasi layanan
4. Kegiatan: Agenda, Dokumentasi kegiatan
5. Pengembangan Mahasiswa: Organisasi dan UKM, Prestasi, Beasiswa
6. Layanan Mahasiswa: Daftar layanan, Panduan dan FAQ
7. Kontak

Navigation labels, visibility, ordering, and destination may be managed by Super Admin. Admin Kemahasiswaan may manage content destinations only within granted permissions. Menu items must not expose unpublished or restricted records.

### 4.2 Homepage sections

| Section | Content source | Admin controls |
|---|---|---|
| Header / identity | Site settings and approved logo | Logo, site name, tagline, contact links |
| Main navigation | Navigation records | Label, order, visibility, target |
| Hero banner / slider | Banner records | Image, title, summary, CTA, order, schedule |
| Welcome / introduction | Page content | Heading, body, image, visibility |
| Priority announcements | Published announcement records | Pin/unpin, priority, schedule |
| Latest news | Published news records | Feature selection and ordering |
| Upcoming events | Approved/published event records | Featured status and ordering |
| Scholarship information | Published scholarship records | Featured status and ordering |
| Student achievements | Verified achievement records | Feature selection; retain verification state |
| Organizations / UKM | Approved organization records | Featured selection |
| Photo gallery | Published gallery records | Album selection and ordering |
| Quick service links | Service link records | Label, icon, URL/route, visibility |
| FAQ | Published FAQ records | Category, order, visibility |
| Footer | Site settings | Address, email, phone, social links, legal links |

Homepage sections may be enabled/disabled and reordered by Super Admin. Admin Kemahasiswaan may manage assigned content. Empty sections should be hidden gracefully rather than displaying placeholder or fabricated data.

## 5. CMS functional modules

### CMS-01 — Admin dashboard
- Summary counts: published content, drafts, pending review, scheduled, expired, archived.
- Recent content activity and current user's assigned tasks.
- Quick actions based on permissions.
- Alerts for content approaching expiry and broken/missing media.
- No fabricated analytics; all metrics derive from persisted records.

### CMS-02 — Page management
- Create and edit structured information pages.
- Fields: title, slug, summary, body, featured image, category, SEO title, meta description, status, publication dates.
- Support draft, preview, publish, unpublish, archive.
- Prevent duplicate slugs and sanitize rendered content.
- Version history and restore of prior revisions.

### CMS-03 — Banner and slider management
- Upload image, alternative text, title, short description, CTA label and destination.
- Ordering, active/inactive, start/end publication time.
- Validate file type, size, dimensions, and safe destination URL.
- Do not publish banners with missing required image/alt text or invalid links.

### CMS-04 — Announcement management
- Title, summary, body, category, attachment, audience label, priority/pinned flag, publication window, author, status.
- Search, filter, pagination, preview, schedule, archive.
- Audience labels are display metadata only until authenticated audience-targeting is separately specified.

### CMS-05 — News and article management
- Title, slug, summary, body, cover image, author/editor attribution, category, tags, publication date, SEO metadata, status.
- Featured content and ordering.
- Draft preview and revision history.

### CMS-06 — Event and agenda management
- Event title, description, organizer, venue, start/end date-time, registration link, contact, cover image, status.
- Public calendar/list display.
- Past events automatically move out of upcoming lists; record remains available for archive/reporting.
- Event approval and registration workflows belong to the future operational event module; CMS may display records sourced from it.

### CMS-07 — Scholarship information
- Scholarship name, provider, description, eligibility summary, required documents, opening/closing dates, official information URL, contact, status.
- CMS can publish informational content.
- Application submission, selection, verification, recipient management, and monitoring belong to the future scholarship module. Do not collect scholarship applications through a generic CMS form.

### CMS-08 — Achievement showcase
- Display only achievements with verified status from an authorized source.
- Display fields may include student display name subject to privacy rules, program/faculty if authorized, achievement title, competition level, date, awarding body, public evidence reference.
- Verification and evidence approval belong to the future achievement module or an explicitly assigned workflow.
- Do not expose private evidence files or student personal data.

### CMS-09 — Organization and UKM showcase
- Public profile, description, logo, contact/public link, activities, status.
- Organization registration, leadership records, program work, and internal documents belong to the future organization module.
- Only approved public fields are rendered.

### CMS-10 — Gallery and media library
- Albums, images, captions, alt text, credit/photographer, event relation, visibility.
- File validation, safe storage, access control, and orphan-media reporting.
- Private documents must not be placed in public media directories.
- Deleting a media record must check whether it is referenced by published content.

### CMS-11 — Navigation management
- Create/edit menu labels, hierarchy, ordering, visibility, and destination.
- Restrict destinations to approved internal routes or validated external URLs.
- Prevent loops, broken links, and links to unauthorized admin pages.

### CMS-12 — FAQ and contact information
- FAQ categories, question, answer, ordering, visibility.
- Contact details and social media links managed as structured settings.
- Validate external links and display only approved public contact details.

### CMS-13 — SEO and sharing metadata
- Per-page SEO title, meta description, canonical slug, social sharing image.
- Generate sitemap and robots directives based on publication state.
- Draft, private, and archived content must not be indexed.

### CMS-14 — Audit, revisions, and archive
- Record actor, action, entity type/id, timestamp, before/after change summary, and request context where safe.
- Record create, update, submit, approve, reject, publish, unpublish, schedule, archive, restore, role change, and settings change.
- Never log passwords, tokens, or full sensitive payloads.
- Preserve revision history according to a configurable retention policy.
- Permanent deletion is exceptional, permission-restricted, and auditable.

## 6. Content lifecycle and publication workflow

### 6.1 Status model

| Status | Meaning | Public visibility |
|---|---|---:|
| DRAFT | Work in progress | No |
| IN_REVIEW | Submitted for review | No |
| REVISION_REQUIRED | Returned for correction | No |
| APPROVED | Approved but not yet published | No |
| SCHEDULED | Approved with future publish time | No, until time |
| PUBLISHED | Currently public | Yes |
| UNPUBLISHED | Removed from public view but retained | No |
| EXPIRED | Publication window ended | No, unless explicitly configured as historical |
| ARCHIVED | Retained as historical record | No |
| REJECTED | Not accepted for publication | No |

### 6.2 Workflow

Authoring → Save Draft → Preview → Submit for Review (if enabled) → Review → Approved → Publish Now or Schedule → Public Portal → Unpublish/Expire → Archive.

If direct publication is configured for Admin Kemahasiswaan, the review step may be bypassed for permitted content types. All such policy changes must be made by Super Admin and logged.

### 6.3 Mandatory controls
- Preview must match public rendering rules closely enough to reveal layout and content errors.
- Schedule uses the application's configured timezone, default Asia/Jakarta, and stores timestamps consistently.
- Scheduled publication and expiry must be executed by a reliable server-side scheduler/cron where hosting supports it; otherwise a documented fallback must be implemented and tested.
- Every publication state transition is logged.
- Published content edits must create a revision and follow the configured approval policy.
- Unpublished content must never be exposed through public API, search, sitemap, or direct URL.

## 7. Shared content data model — logical entities

The detailed physical ERD and SQL are out of scope for CMS-001 and belong to the database-design work item. The logical entities required are:

- users
- roles
- permissions
- role_permissions
- user_roles
- pages
- content_categories
- announcements
- news_articles
- banners
- events (public presentation may consume future event-module records)
- scholarship_information (informational records only)
- achievement_showcases (verified public projection only)
- organization_profiles (approved public projection only)
- media_assets
- gallery_albums
- gallery_items
- navigation_menus
- navigation_items
- faq_categories
- faqs
- site_settings
- content_revisions
- publication_reviews
- audit_logs

Common content fields should include stable identifier, title/name, slug where applicable, status, creator, updater, created/updated timestamps, publication window, and soft-delete/archive metadata where appropriate. Avoid storing duplicate student master data in CMS tables; use references to the future student master record when required.

## 8. Cross-module integration rules

1. CMS is the presentation and publication layer; it is not the authoritative operational source for every domain.
2. Announcements and articles may originate directly in CMS.
3. Approved events, verified achievements, approved organization profiles, and scholarship information may be rendered from their authoritative operational modules.
4. One source record must not be copied into another table solely to appear on the homepage.
5. Integrations must preserve source identifiers, verification status, access restrictions, and update lineage.
6. Public pages must display only fields explicitly classified as public.
7. If an upstream record is withdrawn or becomes non-public, its public projection must be removed or refreshed according to defined rules.

## 9. Non-functional requirements

### Security and privacy
- Backend-enforced RBAC and least privilege.
- Secure password hashing, session management, CSRF protection, output escaping, input validation, and parameterized database queries.
- Upload allowlist, MIME/content validation, randomized storage names, size limits, and malware-scanning capability where available.
- Rate limiting for login and sensitive endpoints.
- No public access to private evidence, internal attachments, logs, or admin routes.
- Data classification and privacy review before collecting student personal data.
- Audit sensitive administrative actions.

### Quality and usability
- Responsive layout for desktop, tablet, and mobile.
- Accessible labels, keyboard navigation, contrast, and alternative text.
- Search, filters, pagination, and clear empty/error states.
- Consistent date/time and Indonesian-language formatting.
- No hard-coded university facts that have not been verified.

### Compatibility and operations
- Target architecture: PHP 8.4, MySQL 8.0 or compatible MariaDB, HTML/CSS/JavaScript, and a maintainable modular MVC structure.
- Final hosting capabilities (PHP version, database version, cron, upload limits, storage, HTTPS, mail) must be checked before deployment design is frozen.
- Avoid mandatory Node.js runtime, SSH, remote database access, or background workers on the final shared host unless verified available.
- Database migrations and configuration examples must be version-controlled; secrets must not be committed.
- Backup, restore, logging, and error monitoring must be documented and tested.

## 10. Acceptance criteria for CMS-001

CMS-001 is accepted as a requirements and content-architecture deliverable when all criteria below are met:

| ID | Acceptance criterion | Evidence in this document | Result |
|---|---|---|---|
| AC-01 | Public portal and admin CMS are clearly separated | Sections 1 and 4 | PASS |
| AC-02 | Admin roles and authority boundaries are defined | Section 3 | PASS |
| AC-03 | Homepage content sections and management controls are defined | Section 4.2 | PASS |
| AC-04 | CMS functional modules are enumerated with behavior | Section 5 | PASS |
| AC-05 | Publication lifecycle and visibility rules are defined | Section 6 | PASS |
| AC-06 | Logical data entities and source-of-truth rules are identified | Sections 7 and 8 | PASS |
| AC-07 | Security, privacy, quality, and compatibility requirements are defined | Section 9 | PASS |
| AC-08 | Scope boundaries prevent CMS from duplicating future operational modules | Sections 5 and 8 | PASS |
| AC-09 | Unverified institutional facts are not invented | Sections 1, 3, and 9 | PASS |
| AC-10 | Implementation and database design are explicitly deferred to later work items | Sections 5, 7, and 11 | PASS |

**Acceptance result:** 10/10 criteria satisfied for the scope/specification deliverable. This is not a claim that application code, database, deployment, or runtime tests have been completed.

## 11. Explicit exclusions from CMS-001

The following are deliberately not implemented or physically designed in this work item:
- Production authentication and admin UI code.
- Physical database schema, indexes, SQL migrations, and ERD.
- Student, organization, event, scholarship, and achievement transaction workflows.
- Email/WhatsApp/push notification integration.
- Official approval matrix and institutional signatory assignments.
- Production deployment and hosting configuration.
- Collection of sensitive personal, counseling, complaint, or scholarship application data.

These are separate work items and must not be silently treated as completed by CMS-001.

## 12. Risks and controls

| Risk | Control |
|---|---|
| Admin accidentally publishes inaccurate content | Preview, review option, revision, audit log |
| Draft leaks through direct URL/API | Server-side publication-state checks |
| Duplicate event or achievement data | Source-of-truth integration and stable source IDs |
| Unsafe uploaded file | Allowlist, MIME/content checks, randomized storage, size limits |
| Public exposure of personal data | Field-level public classification and privacy review |
| Scheduled content fails to publish | Verified cron/scheduler plus monitoring and tested fallback |
| Admin account compromise | Least privilege, secure sessions, rate limits, password reset controls |
| Hosting incompatibility | Verify actual hosting limits before architecture freeze |

## 13. Change control

Any change after acceptance must be recorded as a Change Request containing:
- CR ID and requester
- Reason and impact
- Affected requirements and artifacts
- Security/privacy implications
- Decision and approver
- Version and verification evidence

CMS-001 must not be reopened merely because later implementation details are discovered. Reopening is allowed only for a demonstrated defect in this specification or an approved scope change.

## 14. Final acceptance record

**Internal Product Owner decision:** ACCEPTED  
**Work status:** CLOSED — requirements and content architecture complete  
**Acceptance basis:** AC-01 through AC-10 passed by document inspection.  
**Limitations:** Dropbox archive has not been created or verified. The connected Dropbox root was inspected and returned no existing entries. The Dropbox integration requires an explicit exact-path upload request and a destination folder before it can mutate storage. No Dropbox upload is claimed.  
**GitHub archive:** To be committed and verified in the existing project repository as applicable; repository access was confirmed.  
**Next work item:** CMS-002 — Administrator Dashboard & Public Portal UX Specification. Do not begin CMS-002 until this CMS-001 record is archived and its archive status is recorded according to project governance.
