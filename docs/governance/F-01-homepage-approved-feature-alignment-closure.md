# F-01 — Homepage Approved-Feature Alignment Closure

**Project:** SIMKAMA UNBAN — Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** F-01 / GOV-017 v1.1 / GOV-CR-023  
**Status:** ACCEPTED / CLOSED  
**Closure date:** 26 December 2026  
**Repository:** `agungrachmat88-lang/simkama-unban`  
**PR:** https://github.com/agungrachmat88-lang/simkama-unban/pull/35  
**Merged main commit:** `24bf2025e09ae939e1d36d05b592d459b05ad848`  
**Final PR head:** `b18469230fe8116e29f358526f5e097e35a3f553`

## 1. Scope delivered
Homepage aligned with the full approved public feature inventory H01–H18 from CMS-001/CMS-002:
- Institutional identity, navigation, hero and introduction.
- Distinct Profil Kemahasiswaan section, separate from the SIMKAMA portal introduction.
- Official statistics remain neutral until verified data source exists.
- Published-only information entry points for announcements, news, agenda, scholarship and FAQ.
- ORMAWA/UKM, achievements, gallery, alumni, public downloads and contact represented with explicit safe empty states where verified content/capability is not available.
- Search explicitly unavailable until a public-only search index exists.
- Aspirations/complaints remain informational; no submission form is exposed before privacy, handler, access, retention and response governance is approved.
- Responsive navigation and layouts across desktop, tablet and mobile.
- Verified existing routes and in-page anchors only; no dead or guessed anchor destinations.
- Fixed-htdocs package script and verifier preserve the CMS-011 runtime and testing-only authentication test page.

## 2. Validation evidence
### Final PR head
- GitHub Checks: **25/25 SUCCESS**.
- Homepage static contract: **29/29 PASS**.
- Playwright Chromium: desktop, tablet and mobile PASS; full required section anchors, no horizontal overflow, safe empty states and mobile menu behavior PASS.
- Browser artifact: [F-01 Playwright evidence](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51922005640/artifacts/17902155831).

### Post-merge main
- Main commit `24bf2025e09ae939e1d36d05b592d459b05ad848` confirmed as default branch HEAD.
- Post-merge check-runs: **44 SUCCESS / 45 total**; the remaining deployment workflow was **SKIPPED** (not deployed). No failed checks.
- GOV-017 homepage contract and browser checks passed again on main; latest browser artifact: [main-branch F-01 evidence](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51922192129/artifacts/17902435677).
- CMS-003 through CMS-011, RB03 integrated HTTP/database tests, IAM security, package/build, Apache public-root and Railway runtime validation completed successfully.

## 3. Acceptance criteria
1. All approved homepage inventory H01–H18 represented — PASS.
2. Profile is distinguished from portal introduction — PASS.
3. Existing public routes and anchors verified; no dead in-page anchors — PASS.
4. Statistics and institution-specific data are not fabricated — PASS.
5. ORMAWA, achievements, gallery, alumni, downloads and contacts are publication/source gated — PASS.
6. Search remains non-operational until public indexing exists — PASS.
7. Aspirations/complaints do not collect personal data before governance approval — PASS.
8. Responsive navigation and layouts verified at desktop/tablet/mobile — PASS.
9. Static contract 29/29 — PASS.
10. Playwright browser test and screenshot evidence — PASS.
11. Final PR-head checks 25/25 — PASS.
12. Post-merge main checks 44/44 applicable workflows passed; deployment check intentionally skipped — PASS.

**Result:** 12/12 acceptance criteria PASS. F-01 is ACCEPTED / CLOSED.

## 4. Production boundary
No production database migration, production role grant, account provisioning, content import, hosting upload, production deployment or production credential change occurred. The GitHub Pages deployment workflow was skipped. Production approval remains **NO**. The merged code is on `main`; it is not evidence of production release.

## 5. Next dependency
F-02 / PR #36 remains a dependent draft. It must now be rebased or retargeted to the accepted `main` baseline and undergo a fresh scope, source, data-provenance, media-storage, permission, publication and regression review before it can become active or be accepted.
