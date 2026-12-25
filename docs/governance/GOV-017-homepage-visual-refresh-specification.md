# GOV-017 — Homepage Visual Refresh and Responsive UX Specification

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-017  
**Change Request:** GOV-CR-023  
**Version:** 1.0  
**Status:** IN PROGRESS — approved for testing implementation only  
**Baseline design:** Modern University Portal — Concept B  
**Repository:** agungrachmat88-lang/simkama-unban  
**Target branch:** gov-017-homepage-refresh

## 1. Purpose

Implement the user-approved Concept B homepage refresh on the existing public SIMKAMA homepage. The result must be modern, bright, professional, image-led, responsive and consistent with the current static PHP/Apache testing deployment.

## 2. Approved visual direction

- Dominant white and bright university blue.
- Deep blue for headings and institutional navigation.
- Soft blue-gray backgrounds and restrained accent colors.
- Clear modern typography, generous spacing, rounded media cards and accessible contrast.
- A campus/student hero photograph, three university-statistic cards, image-led student-service cards, news/information and agenda sections, and a clear portal call to action.
- Desktop, tablet and mobile layouts must remain usable without horizontal overflow.

## 3. Homepage content requirements

### 3.1 University statistics

Display exactly three primary metrics: Mahasiswa aktif, Fakultas and Program studi.

The current testing frontend has no database environment variables and no verified public statistics API. Therefore each metric must show a neutral unavailable placeholder (—) with a clear explanation that the figures will appear after the official data source is connected. Do not use invented, sample, estimated or manually fabricated numbers. Do not query or expose personal student records.

A later integration with the Admin Kemahasiswaan import/export workflow is outside GOV-017 and requires its own registered work item and verified API/data contract.

### 3.2 Student services

Present six visual service cards with relevant photography, readable title, concise description, image alternative text, hover/focus treatment and an action label. Do not use flat icon-only tiles. Use only already verified public destinations in this work item: /news, /announcements, /agenda, /beasiswa and /faq. Do not create guessed routes or leave dead #portal links. Where an exact service workflow does not yet exist, the card must link to an existing information destination and must not imply that an application/transaction can already be submitted.

### 3.3 Navigation and public pages

Preserve the existing independently routed public pages: /news, /announcements, /agenda, /beasiswa and /faq, plus the existing login-test page. Internal homepage section links may use anchors. Do not replace routed pages with anchors, invent page content or change route/controller behavior.

## 4. Technical scope

Included: index.html; assets/style.css; assets/app.js limited to homepage navigation and harmless homepage behavior; a dedicated GOV-017 static homepage contract test; a dedicated GOV-017 GitHub Actions workflow; supporting visual image URLs and accessible alt text.

Excluded: database schema/migrations/seeds/live data; PHP backend/public APIs/authentication/authorization/sessions/CMS lifecycle; CMS-011 SEO/indexing; new standalone service pages or non-homepage routes; admin dashboard/media library/import-export/Super Admin editing controls; production credentials/domain/DNS/SSL/hosting upload/deployment.

## 5. Visual assets and licensing

Use temporary illustrative photographs from Pexels, which identifies the selected images as free to use. These are generic stock illustrations, not official photographs of Universitas Bandung. Replace them later with institution-approved photography through an authorized media workflow.

- https://www.pexels.com/photo/college-students-in-a-university-campus-7683694/
- https://www.pexels.com/photo/students-studying-inside-the-library-8199659/
- https://www.pexels.com/photo/multiracial-students-having-meeting-during-break-6147149/
- https://www.pexels.com/photo/a-group-of-students-working-together-6684534/
- https://www.pexels.com/photo/a-group-of-students-studying-7972311/
- https://www.pexels.com/photo/university-graduation-ceremony-with-diploma-37722624/
- https://www.pexels.com/license/

## 6. Accessibility and resilience

- Use semantic header, nav, main, section, article and footer elements.
- Provide descriptive alt text for meaningful images.
- Ensure mobile navigation exposes aria-expanded and aria-controls state.
- Preserve visible keyboard focus and usable tap targets.
- Support reduced motion and avoid essential content that depends on animation.
- Images must have a stable visual fallback if remote loading fails.
- JavaScript must fail safely if an optional element is absent; remove the current homepage listener that targets the missing #info element.

## 7. Acceptance criteria

| ID | Acceptance criterion | Required evidence |
| --- | --- | --- |
| AC-01 | Homepage retains Indonesian language, institutional title and metadata | Source inspection and HTTP 200 |
| AC-02 | Concept B blue/white visual system is implemented | Source inspection and deployed preview |
| AC-03 | Hero uses a relevant campus/student image, clear message and working CTA | Source inspection and preview |
| AC-04 | Three statistics are visible and show neutral placeholders, not fabricated values | DOM contract test and preview |
| AC-05 | Six student-service cards use images, alt text, descriptions and clear actions | DOM contract test and preview |
| AC-06 | No service card points to dead #portal or empty # links | Static link assertion |
| AC-07 | Existing routed public destinations remain unchanged | Route-link assertion and regression checks |
| AC-08 | Desktop/tablet/mobile responsive rules are present | CSS contract checks and viewport inspection where available |
| AC-09 | Mobile menu is keyboard-operable and updates aria-expanded | JavaScript source checks and browser interaction test where available |
| AC-10 | Homepage JavaScript has no known null-element listener defect | Node syntax check and runtime/console check where available |
| AC-11 | Dedicated GOV-017 contract checks and existing Railway package workflow pass | GitHub Actions run evidence |
| AC-12 | Railway testing preview is updated while MySQL service and volume remain unchanged | Railway deployment/environment read-back |
| AC-13 | No database, backend, authentication, CMS, real student data or production resource is changed | Diff review and Railway environment read-back |

## 8. Test and release boundary

Implementation must be made on the GOV-017 branch and submitted through a pull request. Validate the static homepage contract, existing package build, PHP 8.4 Apache container and public homepage response. Verify the Railway testing deployment and confirm the MySQL 8.4 service and 500 MB volume are unchanged. Production approval remains NO.

## 9. Work control

GOV-017 is a governance-controlled frontend work item authorized by GOV-CR-023. It is not a CMS implementation item and does not supersede, start or modify CMS-011. Any need to connect real statistics, create dedicated service pages, expose new routes, use CMS-managed media or change backend/database behavior must be separately registered and approved before implementation.
