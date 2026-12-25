# CMS-004 — Final Verification and Acceptance Report

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-004  
**Acceptance ID:** ACC-CMS-004  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — bounded public rendering integration and controlled package hygiene correction  
**Internal acceptance authority:** Delegated AI Product Owner; not formal university sign-off  
**Production approval:** NO

## 1. Delivered scope

Implemented the public CMS page route `GET /pages/{slug}` using the accepted CMS-003 published-only service. The route renders title, optional summary, fixed page-type label, publication date and body as safe responsive HTML.

The implementation:
- Accepts canonical lowercase slugs only.
- Uses `CmsPageService::publicBySlug()` as the authoritative published-status and publication-window check.
- Retrieves publication metadata only while the same page remains PUBLISHED and within its publication window.
- Escapes title, summary and body at the HTML boundary; converts line breaks only after escaping.
- Does not interpret HTML, Markdown, scripts, event handlers, external images or arbitrary URLs.
- Returns generic HTML 404 for missing, draft, archived/unpublished, future-published and expired pages.
- Returns generic HTML 503 on service failure without leaking SQL errors or paths.
- Sets CSP, nosniff, frame denial, no-referrer and no-store headers.
- Preserves the existing static homepage and assets, and leaves the CMS-003 JSON API behavior unchanged.
- Integrates the route into the public front controller, bootstrap and fixed-htdocs package.
- Keeps all PHP source inside the denied private subtree.

## 2. GitHub source and merge evidence

- Repository: https://github.com/agungrachmat88-lang/simkama-unban
- Pull request: https://github.com/agungrachmat88-lang/simkama-unban/pull/8 — MERGED
- Initial implementation merge: `bb4e1d1070629382f173c38f09737afdf453afa7`
- Controlled package correction PR: https://github.com/agungrachmat88-lang/simkama-unban/pull/9 — MERGED
- Correction merge commit: `f646c1497e158251e2eef31150ebebac7bc3e0e9`
- Tested branch commit: `705e2c3ac3e33d83e5f56bf03de9e8f668d323d7`
- Specification: `docs/cms/CMS-004-public-page-rendering-integration.md`
- Implementation: `reconstruction/cms-004/src/CmsPublicPageController.php`
- Tests: `reconstruction/cms-004/tests/http_contract.php`, `reconstruction/cms-004/tests/mysql_public_rendering.php`
- Integration: `reconstruction/rb03-28/bootstrap.php`, `reconstruction/rb03-19/public/index.php`, `reconstruction/rb03-29/build_package.sh` and package .htaccess/smoke tests.

## 3. Verification evidence

**CMS-004 end-to-end workflow**
- GitHub Actions: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51692358459
- Overall result: SUCCESS; both `php-contract-package` and `mysql-published-only` jobs passed.
- PHP 8.4 syntax checks: PASS for new controller, tests, bootstrap and front controller.
- CMS-004 HTTP/rendering contract: 13/13 PASS.
- CMS-003 regression: PHP lint PASS and HTTP contract 7/7 PASS.
- Disposable MySQL published-only rendering: 7/7 PASS.
- Real Apache + disposable MySQL HTTP end-to-end: PASS. Published HTML returned HTTP 200; XSS payload appeared escaped as inert text; existing JSON endpoint returned HTTP 200 with PUBLISHED status; static homepage returned HTTP 200; private source returned HTTP 403.
- Fixed-htdocs smoke: static homepage and CSS served without DB configuration; deep CMS route failed closed with HTTP 503; private subtree, direct PHP, hidden files, SQL dump and directory listing denied.

**Post-merge fixed-htdocs regression**
- GitHub Actions: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51692546439
- Result: SUCCESS.
- Apache boundary assertions: 10/10 PASS.
- Packaged bootstrap and private source placement: PASS.
- Static homepage HTTP 200; CMS route without DB configuration HTTP 503; private paths HTTP 403.

**Controlled package fixture correction**
- Correction workflow: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51693590434 — SUCCESS; both PHP/package and MySQL/Apache jobs passed.
- Post-merge integrated package workflow: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51693935526 — SUCCESS; Apache boundary 10/10 and clean-package check PASS.
- Both workflows remove disposable `.env`, `database.sql`, `probe.php` and `assets/probe.txt` before manifest/ZIP generation and assert their absence.

## 4. Package evidence

**Superseded artifacts — not release candidates**
- Artifact `17811941220` contained a disposable `.env` fixture.
- Artifact `17811581459` was a post-merge Apache test-fixture bundle containing `.env`, `database.sql`, `probe.php` and `assets/probe.txt`.
- Both are marked SUPERSEDED and must not be used as clean packages.

**Corrected CMS-004 candidate**
- Artifact name: `simkama-unban-cms-004-fixed-htdocs-candidate`
- GitHub Actions artifact ID: `17812127959`; run `51693590434`
- Size: 80,044 bytes
- Artifact SHA-256: `dbe4ba75cbb9826b8581d3250767793024b911ef5aa43c9841e08fe084e64656`
- Inner fixed-htdocs ZIP SHA-256: `9cd9963c6e0b53d6fc56ec4ecbb2b7ee4ead25c301cd089ac671f4ffa9cec3f7`
- Manifest and ZIP independently verified to contain no disposable fixtures.

**Post-merge corrected fixed-htdocs package**
- Artifact name: `SIMKAMA-UNBAN-RB03-29-fixed-htdocs-package`
- GitHub Actions artifact ID: `17811951854`; run `51693935526`
- Size: 80,109 bytes
- Artifact SHA-256: `5865bdce3459f58a179ddf05d061912a91a45e232cfde8af3f566ed435fd707e`
- Inner package SHA-256: `ffe3db897ead5089c90fd0995f1f41a39e4bec0abd8c624c1fd2201e0f0e3172`
- Manifest and ZIP independently verified to contain no disposable fixtures.

Both corrected artifacts expire 25 March 2027. GitHub Actions artifacts are temporary. The permanent reproducible archive path is merged main source plus deterministic fixed-htdocs builder and SHA-256 manifest.

## 5. Acceptance matrix

| ID | Criterion | Result | Evidence |
| --- | --- | --- | --- |
| AC-01 | Published page resolves by canonical slug | PASS | Real Apache/MySQL HTTP 200 |
| AC-02 | Draft, unpublished, expired, future-published and missing pages are not disclosed | PASS | MySQL 7/7 and HTTP 404 tests |
| AC-03 | Title, summary and body are inert escaped text | PASS | XSS payload assertions and real HTTP response |
| AC-04 | Multiline plain-text body is readable without HTML interpretation | PASS | HTTP rendering contract |
| AC-05 | Static homepage and CMS-003 JSON API remain compatible | PASS | Homepage 200 and JSON API 200 |
| AC-06 | Generic 404/503 does not leak internals | PASS | Missing/service-failure HTTP assertions |
| AC-07 | Fixed-htdocs includes route/homepage/assets and denies private source | PASS | Package build, bootstrap, clean-fixture assertion and Apache 10/10 |
| AC-08 | Disposable MySQL proves published-only rendering | PASS | MySQL 7/7 and real Apache/MySQL test |
| AC-09 | Responsive UX behavior is checked at desktop/tablet/mobile breakpoints | PASS | CSS/markup assertions at 760px and 500px |
| AC-10 | Source, tests, CI evidence, manifest and reports are archived/read back in GitHub and Dropbox | PASS | Merged GitHub source/tests/workflows, Dropbox source snapshot/SHA-256 manifest, specification, final report, correction addendum and register read-back |

**Final result:** 10/10 original CMS-004 acceptance criteria PASS; 8/8 controlled package hygiene correction criteria PASS.

## 6. Security and production boundaries

- No production database migration, schema freeze or production DB execution was performed.
- No hosting upload, DNS/SSL configuration, provider certification or deployment was performed. The repository GitHub Pages workflow triggered by the main-branch merge failed at `Configure GitHub Pages`; its `Upload static website` and `Deploy website` steps were skipped, so no deployment occurred.
- No official university content, institutional branding claim, operator account, permission assignment or student data was added.
- No rich text, HTML, Markdown, media, news, announcements, admin dashboard/editor, scheduler or sitemap was implemented.
- The page content contract remains plain text. Arbitrary HTML remains inert escaped text.
- The fixed-htdocs package is a candidate artifact, not evidence of a certified production hosting environment.

## 7. Dual-archive read-back

- Dropbox specification: `id:bGi8Yah1SZ0AAAAAAAABEA`, revision 1.
- Dropbox final acceptance report: `id:bGi8Yah1SZ0AAAAAAAABEg`, current revision.
- Dropbox source snapshot and SHA-256 manifest: `id:bGi8Yah1SZ0AAAAAAAABIQ`, revision 3 (18 source/spec/test/integration files).
- Dropbox package correction addendum: `id:bGi8Yah1SZ0AAAAAAAABJQ`, revision 2.
- Dropbox work/artifact/acceptance supplement: `id:bGi8Yah1SZ0AAAAAAAABFA`, current revision.
- Dropbox Master Project Register: `id:bGi8Yah1SZ0AAAAAAAAABw`, current revision; CMS-004 work row, acceptance row, artifact-supplement link and latest project position read back.

## 8. Final decision

All 10 CMS-004 acceptance criteria and all 8 controlled package hygiene correction criteria are PASS within the approved bounded scope. Source integration, security tests, disposable MySQL behavior, live Apache/MySQL route, JSON compatibility, static homepage preservation, clean fixed-htdocs packaging, post-merge regression, source snapshot, SHA-256 manifest and dual-archive records have been verified.

**CMS-004 is ACCEPTED / CLOSED** as an internal technical work item. This is not formal university approval and does not authorize production deployment or official content publication.


## 9. Controlled package fixture hygiene correction — 25 December 2026

A post-acceptance binary inspection identified disposable Apache smoke-test fixtures in the candidate fixed-htdocs package. The renderer and public API were unchanged. CMS-004 was temporarily reopened only for this bounded artifact-hygiene correction. PR #9 was merged to `main` at `f646c1497e158251e2eef31150ebebac7bc3e0e9`. GitHub Actions run `51693590434` completed SUCCESS: `php-contract-package` and `mysql-published-only` both passed, including clean-package assertions, ZIP-level forbidden-path checks, and live Apache/MySQL public HTML + JSON + homepage verification. The corrected artifact `simkama-unban-cms-004-fixed-htdocs-candidate` (ID `17812127959`, 80,044 bytes) has SHA-256 `dbe4ba75cbb9826b8581d3250767793024b911ef5aa43c9841e08fe084e64656` and expires 25 March 2027. Detailed correction report: `docs/cms/CMS-004-package-fixture-hygiene-closure.md`. Dropbox source snapshot, correction addendum, final report, register supplement and MPR were read back. Correction criterion R1-08 is PASS; no open findings remain.

Post-merge integrated package verification: GitHub Actions run `51693935526` SUCCESS on merged main; `package-and-apache` completed clean-package verification, manifest/ZIP build and upload. Artifact `SIMKAMA-UNBAN-RB03-29-fixed-htdocs-package` ID `17811951854`, size 80,109 bytes, SHA-256 `5865bdce3459f58a179ddf05d061912a91a45e232cfde8af3f566ed435fd707e`; inner package SHA-256 `ffe3db897ead5089c90fd0995f1f41a39e4bec0abd8c624c1fd2201e0f0e3172`.


## 7. Dropbox archive read-back — final reconciliation

- CMS-004 final acceptance report: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABEg`, revision 6.
- CMS-004 work/artifact/acceptance supplement: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABFA`, current revision.
- CMS-004 package fixture hygiene correction addendum: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABJQ`, revision 3.
- Master Project Register: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAAABw`, current revision; CMS-004 work status, acceptance record, artifact references, change request GOV-CR-021 and current project position read back.
- GitHub `docs/cms/CMS-004-final-acceptance-report.md` and `docs/cms/CMS-004-package-fixture-hygiene-closure.md` are stored on main and read back.

**Dual-archive result:** PASS. CMS-004 and ACC-CMS-004-R1 are ACCEPTED / CLOSED. Production approval remains NO.
