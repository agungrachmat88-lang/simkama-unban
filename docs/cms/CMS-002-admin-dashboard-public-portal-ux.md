# CMS-002 — Administrator Dashboard & Public Portal UX Specification

**Project:** SIMKAMA / Sistem Informasi Kemahasiswaan Universitas Bandung (UNBAN)  
**Work ID:** CMS-002  
**Document ID:** SIMKAMA-CMS-UX-002  
**Version:** 1.0  
**Date:** 24 December 2026  
**Status:** ACCEPTED — Internal Product Owner  
**Depends on:** GOV-001 (CLOSED), CMS-001 (CLOSED)  
**Repository:** agungrachmat88-lang/simkama-unban  
**Scope boundary:** UX, interaction, navigation, responsive behavior, screen requirements, and acceptance criteria. No production code, physical database schema, or institutional policy approval is claimed.

## 1. Purpose and design decision

CMS-002 translates the accepted functional scope in CMS-001 into a consistent screen and interaction specification for the public portal and authenticated administrator workspace.

**Design decision:** use one responsive application with two clearly separated experience areas:
- Public portal: information discovery, public content reading, navigation, and contact.
- Admin workspace: authenticated content operations, review, publication, media management, and system administration according to role permissions.

The visual system should be clean, accessible, mobile-first, content-led, and suitable for a university student-affairs service. Official university logo, exact brand colors, official unit names, official contacts, and institutional copy remain configurable master data until verified by the university. This document therefore specifies semantic design tokens and neutral defaults rather than inventing official brand identity.

## 2. UX objectives and principles

1. Make the most important student information discoverable within a small number of navigation steps.
2. Keep public content readable and scannable on mobile devices.
3. Make the administrator's next actionable task obvious.
4. Prevent accidental publication through explicit status, preview, and confirmation patterns.
5. Expose only actions authorized by the server-side permission model.
6. Use consistent page structure, field labels, validation, status indicators, and feedback.
7. Provide accessible keyboard, screen-reader, focus, and contrast behavior.
8. Avoid duplicate content creation when a future operational module is the authoritative source.
9. Use progressive disclosure for advanced settings without hiding essential controls.
10. Provide predictable empty, loading, error, success, and permission-denied states.

## 3. Users, devices, and experience boundaries

### 3.1 User groups

| User | Primary tasks | Experience |
| --- | --- | --- |
| Public visitor / student | Find announcements, news, events, scholarships, achievements, services, FAQs, and contacts | Public portal |
| Admin Kemahasiswaan | Create and maintain assigned content, preview, submit, schedule, publish if authorized | Admin workspace |
| Content Reviewer | Review submissions, approve, reject, or return content with comments | Admin workspace |
| Super Admin | Manage users, roles, permissions, site settings, navigation, audit, and all content | Admin workspace |

### 3.2 Supported viewport classes

| Class | Reference viewport | UX behavior |
| --- | --- | --- |
| Small mobile | 320–374 px wide | Single column; compact header; menu drawer; stacked forms |
| Mobile | 375–767 px wide | Single column; cards full width; sticky action only where safe |
| Tablet | 768–1023 px wide | Adaptive two-column content; collapsible admin sidebar |
| Desktop | 1024–1439 px wide | Full navigation and admin sidebar; content max-width |
| Large desktop | 1440 px and above | Centered content container; avoid excessively long text lines |

These are design reference classes, not a claim of browser/device testing.

### 3.3 Public/admin boundary

- Public pages must not display admin navigation, user identity data, internal status notes, review comments, or draft content.
- Admin routes require authentication and server-side permission checks.
- A public visitor must never gain access to a draft by guessing a URL or identifier.
- Admin preview must be a protected preview route with an expiring or session-bound authorization mechanism; preview URLs must not be indexable.
- Logout returns to the public sign-in route or login page and invalidates the session server-side.

## 4. Global information architecture

### 4.1 Public navigation tree

- Beranda
- Profil Kemahasiswaan
  - Tentang
  - Tugas dan layanan (content only; official wording is configurable)
- Informasi
  - Pengumuman
  - Berita
  - Artikel / Informasi
- Kegiatan
  - Agenda
  - Dokumentasi
- Pengembangan Mahasiswa
  - Organisasi dan UKM
  - Prestasi
  - Beasiswa
- Layanan Mahasiswa
  - Daftar layanan
  - Panduan
  - FAQ
- Kontak

Menu visibility, order, labels, hierarchy, and targets are CMS-managed. A menu destination is shown only when its target is valid and publicly available.

### 4.2 Admin navigation tree

- Dashboard
- Konten
  - Halaman
  - Pengumuman
  - Berita / Artikel
  - Banner
  - Agenda (presentation records or integrated source)
  - Informasi Beasiswa
  - Prestasi (verified public showcase)
  - Organisasi / UKM (approved public profile)
- Media
  - Pustaka Media
  - Album Galeri
- Tampilan Situs
  - Navigasi
  - FAQ
  - Pengaturan Situs
  - SEO dan Metadata
- Review (only when permission granted)
- Laporan Konten
- Audit dan Riwayat (only when permission granted)
- Pengguna dan Hak Akses (Super Admin only)
- Profil Saya
- Keluar

The sidebar must be generated from granted permissions. Backend authorization remains mandatory even when a route is hidden.

## 5. Shared design system and component behavior

### 5.1 Layout tokens

| Token | Specification |
| --- | --- |
| Content width | Public article/body maximum approximately 1120 px; reading column approximately 720–800 px |
| Admin content width | Fluid; preserve readable form widths and table usability |
| Spacing scale | 4, 8, 12, 16, 24, 32, 48, 64 px |
| Corner radius | Small 6 px; medium 10 px; large 16 px |
| Typography | System sans-serif stack; clear hierarchy; body text minimum 16 px where practical |
| Focus indicator | Visible 2–3 px outline with sufficient contrast |
| Touch target | Aim for at least 44 × 44 CSS px |
| Grid | 12-column desktop grid; tablet adaptive; mobile one column |

### 5.2 Semantic color tokens

Use semantic roles rather than hard-coded brand assumptions:
- Primary: configurable university accent for primary actions and active navigation.
- Text: high-contrast foreground.
- Surface: page and card backgrounds.
- Border: subtle dividers and field outlines.
- Success: successful completion and published state.
- Warning: pending review, expiring content, or caution.
- Danger: destructive action, rejected state, and validation error.
- Info: neutral guidance and informational state.

Status must always include text or an accessible label; color alone must never communicate meaning.

### 5.3 Reusable components

- Public header, responsive navigation drawer, breadcrumb, footer.
- Page title block, section heading, content card, featured card, metadata row.
- Search field, filter control, pagination, empty state.
- Alert/notice, toast feedback, inline validation, confirmation dialog.
- Status badge, avatar/initials, date/time display, file upload field.
- Rich-text editor, image picker, media selector, preview panel.
- Data table with sorting, filtering, pagination, row actions.
- Form action bar, unsaved-change warning, audit timeline.
- Accessible modal and dropdown with keyboard support.

### 5.4 Standard interaction states

Every data-driven screen must define:
- Initial/loading state.
- Loaded state with records.
- Empty state with a relevant next action.
- Search/filter no-result state.
- Validation error state.
- Server/network error state with retry where safe.
- Permission-denied state.
- Success confirmation.
- Disabled/in-progress action state to prevent duplicate submission.

## 6. Public portal screen specifications

### PUB-01 — Homepage

**Purpose:** provide a clear entry point to the most relevant student-affairs information.

**Desktop composition:**
1. Slim utility area (optional): configurable contact/social links.
2. Main header: approved logo, site identity, primary navigation, search entry.
3. Hero/banner: image, short headline, summary, optional CTA.
4. Priority announcements: concise notice list with publication date.
5. Latest news/articles: featured card plus supporting cards.
6. Upcoming activities: date-forward event cards.
7. Featured scholarship information.
8. Verified achievements and approved organizations/UKM.
9. Gallery preview.
10. Quick links to student services.
11. FAQ preview.
12. Footer: approved contact and legal/information links.

**Mobile composition:** compact identity header; accessible menu button; hero with readable text overlay or separate text; single-column content cards; horizontal card carousel only if keyboard and touch controls remain accessible; footer sections stacked.

**Rules:** sections with no eligible published records are hidden gracefully. Homepage order is configurable by authorized administrators. No placeholder metrics or fabricated content may appear.

### PUB-02 — Listing page (announcements, news, articles)

- Page title, short intro, breadcrumb.
- Search field with clear action.
- Optional category filter and date filter.
- Featured item area when configured.
- Result list/cards with title, summary, category, date, and approved thumbnail.
- Pagination with current page and result count.
- Empty state when no published records match.
- Search only returns public, published records.

### PUB-03 — Content detail page

- Breadcrumb and category.
- Title and publication date.
- Optional author attribution when approved for public display.
- Featured image with alt text and credit where required.
- Article body with safe typography and responsive media.
- Attachment area only for files explicitly classified as public.
- Related content based on approved relation.
- Share controls using canonical public URL.
- Back-to-list link.

No internal revision data, draft state, reviewer comments, or private attachment path may be rendered.

### PUB-04 — Event/agenda listing and detail

- Upcoming events sorted by start date/time.
- Past events excluded from upcoming list; accessible through archive if configured.
- Event detail displays title, description, date/time, venue, organizer display, and public registration link if supplied.
- Timezone rendered consistently as Asia/Jakarta.
- Do not show registration action if no valid public URL exists.
- Data may be read from the future event module; CMS must not create duplicate operational registrations.

### PUB-05 — Scholarship information

- List cards show scholarship name, provider, deadline, and status label.
- Detail shows eligibility summary, required documents summary, opening/closing dates, official source URL, and contact.
- Expired opportunities are clearly marked or removed from active list according to publication policy.
- No application form or personal-data collection is part of this screen.

### PUB-06 — Achievement showcase

- List and detail show only verified public achievement records.
- Display student identity only when approved for public disclosure.
- Show title, achievement level, date, awarding body, and public summary.
- Evidence attachments remain private unless separately approved as public assets.

### PUB-07 — Organization / UKM directory

- Searchable directory of approved public organization profiles.
- Cards display approved name, logo, short description, and public link/contact.
- Detail page displays approved profile and activity summary.
- Inactive/unapproved profiles are not publicly discoverable.

### PUB-08 — Services and FAQ

- Service index grouped by configurable category.
- Each service has title, description, eligibility/requirements summary, steps, expected output, and official contact/route if provided.
- FAQ grouped by category with keyboard-accessible expand/collapse.
- Do not imply an online transaction exists unless a separate operational module provides it.

### PUB-09 — Contact page

- Displays only verified public contact details.
- Optional map/embed or contact form is disabled until its data source, privacy notice, spam protection, and processing owner are defined.
- No personal staff contact details are invented.

### PUB-10 — Search results

- Search title, summary, and approved content fields only.
- Filter by public content type if enabled.
- Exclude draft, review, rejected, unpublished, archived, and restricted content.
- Show no-result guidance without exposing hidden record counts or metadata.

## 7. Administrator workspace screen specifications

### ADM-01 — Login

**Fields:** username/email (as configured), password, show/hide password control.  
**Actions:** Sign in; optional password reset if configured.

**Behavior:**
- Validate required fields.
- Use generic authentication failure messaging to avoid account enumeration.
- Rate-limit repeated failures.
- Never expose whether a specific account exists.
- Show progress and prevent repeated submit.
- Do not store credentials in browser local storage.
- Support keyboard submission and visible focus.
- Successful login routes to the user's authorized landing page.

### ADM-02 — Admin application shell

- Persistent sidebar on desktop; collapsible drawer on tablet/mobile.
- Top bar with page title/breadcrumb, current user menu, and notification/task indicator only if backed by real data.
- Main content area with consistent max-width and spacing.
- Sidebar entries permission-filtered.
- Current active section clearly indicated.
- On mobile, navigation drawer closes after route selection and returns focus appropriately.

### ADM-03 — Dashboard

**Summary cards:** total published, drafts, pending review, scheduled, expiring soon. Each count must be calculated from actual records and scoped to the user's permission/data scope.

**Main panels:**
- My recent content / recently edited.
- Pending review queue (reviewer only).
- Upcoming scheduled publication.
- Content requiring attention (missing alt text, expired, invalid link) when supported by actual checks.
- Quick actions: create announcement, create news, create page, upload media, subject to permissions.

**Behavior:** clicking a metric opens the corresponding filtered list. Empty dashboard panels explain why no records appear. No fake charts or sample values in production.

### ADM-04 — Content list / management

Applies to pages, announcements, news, banners, and other CMS-managed content types.

**Table columns (configurable per type):** title, category/type, status, updated date, author/owner, publication date, actions.

**Controls:** search, status filter, category filter, date range, sort, pagination, create action.

**Row actions:** view, edit, preview, submit/review, publish/unpublish, archive; each action shown only when permitted and valid for current state.

**Rules:**
- Bulk actions only where explicitly supported and permission-checked.
- Destructive or state-changing actions require confirmation.
- Preserve filter state when returning from edit where practical.
- No permanent-delete action in routine content lists.

### ADM-05 — Content create/edit form

**Common field groups:**
1. Content identity: title, slug, category.
2. Content body: summary, rich-text body.
3. Media: cover/featured image, alt text, caption/credit.
4. Publication: status, publish date/time, expiry date/time.
5. Search/social: SEO title, meta description, sharing image.
6. Workflow: save draft, preview, submit for review, publish if permitted.

**Field behavior:**
- Required fields visibly marked and programmatically associated with labels.
- Slug suggested from title but editable if permission allows; uniqueness validated server-side.
- Rich-text editor must sanitize unsafe HTML and support headings, lists, links, and accessible media.
- Inline validation appears adjacent to the field and in a summary when multiple errors exist.
- Unsaved changes trigger a navigation warning.
- Save failure preserves entered values where safe.
- Form must distinguish Save Draft from Publish.
- Publish action displays a confirmation summary including content title and publication timing.

### ADM-06 — Preview

- Render content using the public presentation template.
- Display a clear "Preview — not publicly published" banner.
- Support desktop/mobile preview widths.
- Preview access is authenticated and authorized.
- Noindex/no-cache behavior as appropriate; preview must not enter public search, sitemap, or public listing.
- Return to edit without losing form data.

### ADM-07 — Review queue and review detail

**Queue:** content title, type, submitted by, submitted date, current status, priority/age indicator if derived from dates.

**Review detail:** preview, metadata, revision comparison where available, submitter, review history, comments, and actions.

**Actions:** Approve, Return for Revision, Reject. Each decision requires a reason/comment according to configured policy. Approval does not automatically publish unless the configured workflow explicitly says so.

**Controls:** reviewer cannot approve own submission unless a formally configured exception exists; all decisions are audited. Reviewers cannot change user roles or site security settings.

### ADM-08 — Publication scheduler

- List scheduled content with title, type, scheduled time, expiry time, and state.
- Allow authorized reschedule/cancel.
- Confirm timezone (Asia/Jakarta default).
- Show scheduler execution status only if reliable execution telemetry exists.
- If hosting cron is unavailable, present a documented operational warning and use the approved tested fallback; never imply a schedule is guaranteed without an execution mechanism.

### ADM-09 — Media library

- Grid/list toggle, search, filter by type/date/usage.
- Upload through file picker and optional drag/drop.
- Display preview, file name, type, size, dimensions, alt text, caption, credit, and usage references.
- Validate allowlisted formats, MIME/content, maximum size, and dimensions server-side.
- Use randomized stored filenames; never trust user-supplied path.
- Warn before deleting an asset referenced by published content.
- Separate public media from private evidence/documents.

### ADM-10 — Navigation manager

- Display menu tree with hierarchy and ordering.
- Add/edit/reorder/enable/disable items.
- Choose approved internal route or validated external URL.
- Preview navigation before saving.
- Prevent cycles, invalid parent relations, and admin/private destinations.
- Changes require confirmation and audit event.

### ADM-11 — FAQ manager

- Category list and FAQ list.
- Fields: question, answer, category, order, visibility/status.
- Preview public accordion/list presentation.
- Sanitize answer content and validate links.
- Publish only when required fields are complete.

### ADM-12 — Site settings

- Site identity: display name, tagline, approved logo.
- Contact: public email/phone/address and social URLs.
- Theme: semantic accent token and approved visual options.
- Footer and legal links.
- Homepage section visibility/order.
- All settings changes restricted to Super Admin and logged.
- Show warning that changes affect the public site.

### ADM-13 — SEO and metadata

- SEO title, meta description, canonical path, social image.
- Preview search/social snippet (illustrative only; no guarantee of external rendering).
- Validation for length guidance, duplicate slug, and missing metadata.
- Draft/private/archived pages excluded from sitemap and indexing.
- Canonical URL must resolve to the public page.

### ADM-14 — User and role administration

- User list with name/display identifier, username/email, role(s), status, last login if collected.
- Create/edit/deactivate account.
- Assign roles only by Super Admin.
- Permission matrix display for review.
- Enforce least privilege and prevent removal of the last active Super Admin without a safe replacement.
- Password reset flow must not reveal existing password.
- Every role/permission/account status change is audited.

### ADM-15 — Audit and revision history

- Filter by actor, action, entity, and date.
- Show timestamp, actor, action, target, and safe change summary.
- Revision detail shows before/after field changes where safe.
- Restore creates a new revision; it does not erase history.
- Never expose passwords, session tokens, secrets, or full sensitive payloads.
- Audit access is read-only except permitted retention administration.

### ADM-16 — Profile and session

- Display current account profile and assigned roles.
- Allow safe profile updates only for permitted fields.
- Password change requires current-password verification where applicable.
- Logout invalidates session.
- Warn about session expiration and unsaved work without leaking sensitive data.

## 8. Form and content-type field requirements

| Content type | Required fields | Optional fields / controls |
| --- | --- | --- |
| Page | Title, slug, body, status | Summary, category, image, SEO, publish/expiry |
| Announcement | Title, body, category, publication status | Summary, attachment, priority, audience label, expiry |
| News/article | Title, slug, body, category, publication status | Summary, cover image, tags, author display, SEO |
| Banner | Image, alt text, active window/status | Title, summary, CTA label/URL, order |
| Event display | Source record, title, date/time, status | Venue, organizer display, public link, image |
| Scholarship information | Name, provider, summary, dates, official URL | Requirements, contact, image |
| Achievement showcase | Verified source, achievement title, verification state | Public display identity, level, date, public evidence URL |
| Organization profile | Approved source/profile, display name, approval state | Logo, description, public link/contact |
| FAQ | Question, answer, category, visibility | Display order |
| Navigation item | Label, valid destination, order | Parent, icon, visibility |

If a field is institution-specific or dependent on an unconfirmed policy, it must be configurable rather than hard-coded.

## 9. Validation, feedback, and error handling standards

1. Client-side validation improves usability; server-side validation is authoritative.
2. Error text must state what needs correction and how to correct it.
3. Form errors must preserve valid input when safe.
4. Success feedback names the completed action and resulting state.
5. A failed publish action must not leave the interface showing a published status.
6. Double-click or repeated submission must not create duplicate records or duplicate transitions.
7. Network failure must not silently discard entered content.
8. Empty states must distinguish "no content exists" from "no results match this filter".
9. Permission-denied responses must not disclose protected record details.
10. Confirmation dialogs must identify the affected item and consequence; destructive actions must not be the default focused button.

## 10. Accessibility and responsive acceptance requirements

- Semantic heading order and landmarks.
- All inputs have persistent visible labels.
- All actions operable by keyboard.
- Focus order follows visual and task order.
- Focus is returned to the invoking control when a modal closes.
- Contrast meets WCAG 2.2 AA target where applicable.
- Images require meaningful alt text or explicit decorative treatment.
- Status badges include text labels.
- Tables have header associations and a usable narrow-screen alternative.
- Motion respects reduced-motion preference.
- No interaction depends solely on hover.
- Mobile layouts do not require horizontal scrolling for core content/forms; wide data tables may use a clearly signaled responsive container or card transformation.
- Text zoom/reflow must not hide primary actions.

## 11. Security and privacy UX controls

- Admin screens are not publicly indexable.
- Protected preview requires authentication and permission.
- Sensitive fields are not prefilled into URLs or browser storage.
- Session timeout and logout are explicit.
- File upload UI explains accepted file types and size limits.
- Public identity display for students is opt-in/approved by policy; do not expose private identifiers.
- Error messages avoid SQL, stack traces, filesystem paths, tokens, and internal implementation details.
- Destructive operations require server-side permission, confirmation, and audit.
- The UX must not imply a form submission is an official university transaction unless a separately specified module supports it.

## 12. UX acceptance test scenarios

These are testable design/behavior criteria for implementation validation; they are not claims that the software has already been built or browser-tested.

| Test ID | Scenario | Expected result |
| --- | --- | --- |
| UX-01 | Open homepage on mobile | Header/navigation and content stack without clipping |
| UX-02 | Open homepage with empty content sections | Empty sections are hidden gracefully |
| UX-03 | Search public announcements | Only published/public records appear |
| UX-04 | Open a draft URL as public visitor | Access denied or not found; no draft content disclosed |
| UX-05 | Admin with no publish permission opens editor | Save/submit actions available only within permission; publish denied server-side |
| UX-06 | Admin saves draft with missing optional metadata | Draft saves; missing optional metadata does not block |
| UX-07 | Admin submits with missing required title/body | Inline and summary validation; no record transition |
| UX-08 | Admin previews a draft | Protected preview banner; content absent from public listings/index |
| UX-09 | Reviewer returns content for revision | Reason required and recorded; author can see actionable feedback |
| UX-10 | Reviewer approves content | State becomes approved; publication follows configured workflow only |
| UX-11 | Authorized admin schedules publication | Timezone explicit; schedule recorded and visible in scheduler |
| UX-12 | Scheduled job is not available | UI does not falsely guarantee publication; operational fallback warning appears |
| UX-13 | Upload disallowed file type | Server rejects file and gives safe error |
| UX-14 | Delete media used by published page | Deletion blocked or explicit safe replacement workflow required |
| UX-15 | Admin changes navigation destination to private route | Validation rejects destination |
| UX-16 | Super Admin changes a role | Change is permission-checked and audited |
| UX-17 | Public visitor opens unverified achievement | Record is not listed or accessible |
| UX-18 | User opens admin route without permission | Access denied; protected data not disclosed |
| UX-19 | Submit form twice rapidly | No duplicate record/state transition |
| UX-20 | Keyboard-only user completes core admin form | All controls reachable, understandable, and operable |
| UX-21 | User zooms/reflows mobile page | Core content and actions remain usable |
| UX-22 | Session expires with unsaved form | User receives safe warning; unsaved-data handling is explicit |
| UX-23 | Search has no matching results | Dedicated no-results state and clear-filter action |
| UX-24 | Restore an older content revision | Restore creates a new revision and preserves audit history |

## 13. Acceptance criteria

| ID | Acceptance criterion | Evidence in this document | Result |
| --- | --- | --- | --- |
| AC-01 | Public and admin navigation structures are specified | Sections 4.1–4.2 | PASS |
| AC-02 | Public homepage and key content screens are specified | Section 6 | PASS |
| AC-03 | Admin shell, dashboard, and core CMS screens are specified | Section 7 | PASS |
| AC-04 | Content form fields and actions are specified | Sections 7.5 and 8 | PASS |
| AC-05 | Review, preview, schedule, and publication interactions are specified | Sections 7.6–7.8 | PASS |
| AC-06 | Shared design system and reusable components are defined | Section 5 | PASS |
| AC-07 | Mobile/tablet/desktop behavior is defined | Sections 3.2, 6, 7, 10 | PASS |
| AC-08 | Accessibility requirements are explicit and testable | Section 10 | PASS |
| AC-09 | Security/privacy UX requirements are explicit | Sections 3.3 and 11 | PASS |
| AC-10 | Validation, error, empty, loading, and success states are defined | Sections 5.4 and 9 | PASS |
| AC-11 | Content-type field requirements are mapped | Section 8 | PASS |
| AC-12 | UX acceptance scenarios are measurable | Section 12 | PASS |
| AC-13 | Unverified university identity/policy facts remain configurable | Sections 1 and 8 | PASS |
| AC-14 | CMS-001 source-of-truth and scope boundaries are preserved | Sections 1, 6, 7, 11 | PASS |
| AC-15 | Document clearly separates specification from implementation/test claims | Sections 1 and 12 | PASS |

**Document inspection result:** 15/15 acceptance criteria satisfied for the UX specification deliverable.

## 14. Scope exclusions and dependencies

Not included in CMS-002:
- Production HTML/CSS/JavaScript/PHP implementation.
- Database schema, ERD, indexes, or SQL migrations.
- Pixel-perfect visual design using official brand assets not yet supplied/verified.
- Official university content, contact details, legal text, policy, or approval assignments.
- Functional browser/device test results.
- Hosting scheduler implementation or deployment.
- Student transaction forms, complaints, counseling, scholarship applications, or event registrations.

Dependencies for later implementation:
- CMS-001 functional scope.
- Approved brand assets and verified public institution content when available.
- Physical database and API design work items.
- Authentication/RBAC implementation and test plan.
- Hosting capability verification before final deployment design.

## 15. Risks and mitigations

| Risk | Mitigation |
| --- | --- |
| Official branding unavailable | Use semantic tokens and configurable assets; do not invent logo or official palette |
| Content owners/policies unconfirmed | Keep ownership, approval, and labels configurable |
| Mobile admin tables become unusable | Responsive table strategy and card fallback for narrow screens |
| Publication scheduler unsupported by hosting | Explicit capability check and tested fallback |
| Public leakage of restricted data | Public-field classification, protected routes, server-side access checks |
| UX spec mistaken for completed UI | Explicit status and scope boundary; implementation is separate Work ID |
| Excessive dashboard metrics | Show only metrics backed by real persisted data |

## 16. Traceability to CMS-001

| CMS-001 requirement | CMS-002 UX coverage |
| --- | --- |
| Public portal information architecture | Sections 4 and 6 |
| CMS admin dashboard | Section 7.3 |
| Page/news/announcement/banner management | Sections 7.4–7.5 |
| Event/scholarship/achievement/organization presentation | Sections 6.4–6.7 |
| Gallery/media library | Section 7.9 |
| Navigation/FAQ/site settings/SEO | Sections 7.10–7.13 |
| Roles and permission enforcement | Sections 3.1, 3.3, 7, 11 |
| Content lifecycle, review, schedule, archive | Sections 7.5–7.8 |
| Audit and revision history | Section 7.15 |
| Security, privacy, accessibility, compatibility | Sections 9–11 |

## 17. Final acceptance record

**Internal Product Owner decision:** ACCEPTED  
**Work status:** CLOSED — UX and interaction specification complete.  
**Acceptance basis:** AC-01 through AC-15 passed by document inspection; UX-01 through UX-24 are defined as implementation test scenarios, not falsely reported as executed tests.  
**GitHub archive:** Committed and read back successfully; acceptance update committed after initial archive.  
**Dropbox archive:** Stored and read back successfully; Dropbox Paper revision 1, 60 sections and 524 lines.  
**Next eligible Work ID:** To be selected after this item is closed in the Master Project Register.  
**Restriction:** No subsequent Work ID may begin in the same execution cycle.
