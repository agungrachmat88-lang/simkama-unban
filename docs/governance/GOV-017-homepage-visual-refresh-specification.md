# GOV-017 — Homepage Visual Refresh and Approved Feature Alignment

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-017 / F-01  
**Change Request:** GOV-CR-023 (scope revision)  
**Version:** 1.1  
**Status:** IN PROGRESS — revised scope approved for testing implementation  
**Baseline design:** Modern University Portal — Concept B  
**Repository:** agungrachmat88-lang/simkama-unban  
**Target branch:** f01-homepage-approved-features

## 1. Purpose and governing source

Revise the homepage to represent the complete public-facing feature set approved in CMS-001 and CMS-002. CMS-001 is the source of truth for public information architecture and homepage content sources; CMS-002 governs screen behavior and public/admin boundaries. This revision supersedes the narrower homepage-only content subset in GOV-017 v1.0. It does not claim that backend modules or standalone pages exist where they have not been implemented.

## 2. Approved visual direction

Retain Concept B: bright white and university blue, deep-blue headings, soft blue-gray surfaces, restrained accent colors, generous spacing, rounded media cards, accessible contrast, and responsive desktop/tablet/mobile layouts. Retain the approved institutional logo asset without redesigning it.

## 3. Mandatory homepage feature inventory

The homepage must represent each approved CMS-001 section. A section with no eligible published content must show a neutral, explicit empty state or be hidden gracefully; it must never show fabricated records, sample counts, invented contacts, or private data.

| ID | Approved section | Source / behavior | Current route or action |
|---|---|---|---|
| F01-H01 | Header, institutional identity, primary navigation | Approved logo and CMS navigation | Existing homepage anchors and verified routes |
| F01-H02 | Hero banner / slider | Published banner content when available; current approved illustrative hero image is temporary | Anchor to service section |
| F01-H03 | Profil Kemahasiswaan | Only verified and approved institutional profile information | Explicit homepage profile section; neutral empty state until official content is approved |
| F01-H04 | University statistics | Only verified official aggregate data; neutral em dash until connected | No personal student data |
| F01-H05 | Priority announcements | Published announcement records only | /announcements |
| F01-H06 | Latest news | Published news records only | /news |
| F01-H07 | Upcoming events | Approved/published event records only | /agenda |
| F01-H08 | Scholarship information | Published scholarship records only | /beasiswa |
| F01-H09 | Verified student achievements | Only verified and approved public records; identity disclosure must be authorized | Safe empty state until source exists |
| F01-H10 | Approved organizations / UKM | Only approved public profiles | Safe empty state until source exists |
| F01-H11 | Student activity photo gallery | Published gallery records only; respect title/date/category/description, alt text and publication workflow | Safe empty state until gallery capability is integrated |
| F01-H12 | Quick links to student services | Published service descriptions, requirements, steps and official route/contact | Existing verified routes only |
| F01-H13 | FAQ preview | Published FAQ records | /faq |
| F01-H14 | Footer and contact information | Verified public institutional contacts and legal links only | Safe empty state until approved site settings exist |
| F01-H15 | Alumni and alumni network | Only verified and approved public alumni information | Safe empty state until source and publication approval exist |
| F01-H16 | Public downloads | Only approved, validated public documents with source/owner and version | Safe empty state until document repository and approval are available |
| F01-H17 | Portal-wide search | Search only indexed public/published content; exclude private, draft and restricted records | Explicit unavailable state until public search index exists |
| F01-H18 | Student aspirations and complaints | Privacy-safe channel with approved handler, access control, retention and response procedure | Informational safe state only; no submission form until separate governance/security review |

The separate “Tentang SIMKAMA” introduction describes the portal and must not be treated as the official Profil Kemahasiswaan section or as a substitute for verified institutional profile content.

## 4. Navigation requirements

Public navigation must reflect the approved hierarchy: Beranda; Profil Kemahasiswaan; Informasi (Pengumuman, Berita, Artikel/Informasi Layanan); Kegiatan (Agenda, Dokumentasi); Pengembangan Mahasiswa (Organisasi/UKM, Prestasi, Beasiswa); Layanan Mahasiswa (Daftar Layanan, Panduan/FAQ); Kontak. Where a standalone route is not yet implemented, use an actual homepage section anchor or omit the link; never invent a route or use dead # links.

## 5. Service card requirements

Cards must accurately describe their destination. Existing verified routes are /news, /announcements, /agenda, /beasiswa and /faq. ORMAWA/UKM and achievement cards may link to their corresponding homepage section until dedicated public directories exist. Do not send achievement cards to generic news or organization cards to an unrelated news listing. Do not imply that scholarship applications, complaints, registrations, or other transactions are online unless an operational module actually provides that transaction.

## 6. Data integrity, privacy and publication

- Statistics are aggregate-only and display neutral placeholders until an authoritative source is connected.
- Draft, review, rejected, archived, unpublished, restricted and expired records must not be rendered as public content.
- Student identity and achievement evidence require public-disclosure approval.
- Gallery assets require authorized upload, validation, alt text, publication status, and approved metadata.
- No personal staff contact details or unverified institutional contacts may be invented.
- Empty sections must explain availability without exposing internal record counts or metadata.

## 7. Scope

Included: homepage content composition; accurate public navigation; homepage section anchors; responsive styles; empty-state behavior; representation of Alumni, public downloads, portal-wide search and aspirations/complaints with explicit safe states; static contract tests; revised GOV-017 specification. The homepage may link to existing public routes and must not duplicate their data.

Excluded: new backend APIs, database migrations, operational registration/application workflows, media-library backend, ORMAWA/achievement CRUD, official site settings, alumni module, production deployment, and changes to the seven-role IAM baseline. Those require separately registered work items after dependency and data-source review.

## 8. Acceptance criteria

1. All approved homepage sections H01-H18 are represented or explicitly hidden when no eligible data exists; no approved section may be omitted solely because its data source is not yet available.
2. Public navigation follows the approved CMS-001 hierarchy without dead or guessed routes.
3. Existing verified public routes remain intact.
4. Service cards have accurate destinations and do not misrepresent an information page as an operational transaction.
4a. Profile, Alumni, ORMAWA/UKM, Achievements, Gallery, Downloads, Search, Aspirations/Complaints and Contact are represented by verified routes or real homepage sections with honest availability states.
5. Statistics remain neutral until official aggregate data is available.
6. ORMAWA, achievement and gallery content are publication/verification-gated.
7. No unverified contacts, fabricated content, private attachments or student data are exposed.
8. Homepage remains responsive and keyboard-accessible.
9. Mobile menu, image fallback, reduced-motion and visible focus behavior remain valid.
10. Static homepage contract tests pass.
11. Existing CMS, route, PHP, package and Railway test environment behavior is unchanged by this frontend-only work item.
12. Production remains untouched.
13. Alumni is represented without inventing profiles or activity records.
14. Public downloads are represented without exposing unapproved files or fabricated documents.
15. Search is clearly marked unavailable until a public-only search index exists; no nonfunctional search form is presented as operational.
16. Aspirations/complaints are represented without collecting submissions until privacy, access, handler, retention and response governance is approved.

## 9. Validation and acceptance record

This revision is a scope and implementation change for F-01. It is not accepted until source review, static contract checks, browser checks where available, existing route regression, package validation, and testing-preview evidence are complete. A successful homepage contract alone does not establish completion of the ORMAWA, achievement, gallery, contact, or other backend modules.
