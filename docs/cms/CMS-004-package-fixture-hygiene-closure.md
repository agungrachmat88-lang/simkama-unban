# CMS-004 — Package Fixture Hygiene Correction and Closure Addendum

**Project:** SIMKAMA UNBAN  
**Work ID:** CMS-004 (controlled defect correction; no new CMS scope)  
**Acceptance ID:** ACC-CMS-004-R1  
**Date:** 25 December 2026  
**Status:** ACCEPTED / CLOSED — package artifact hygiene correction  
**Parent acceptance:** ACC-CMS-004, 10/10 PASS  
**Production approval:** NO

## 1. Proven defect and bounded correction

Post-acceptance binary inspection found that disposable Apache smoke-test fixtures could remain in fixed-htdocs candidate ZIP artifacts. The public CMS renderer and its API contract were not defective and were not changed. CMS-004 was temporarily reopened only to correct this package-boundary defect.

The correction removes `.env`, `database.sql`, `probe.php`, and `assets/probe.txt` after disposable Apache boundary tests and before SHA-256 manifest/ZIP generation. A new `verify_clean_package.sh` assertion confirms required homepage/assets/CMS-004 controller are present and those disposable fixtures are absent. The final CMS-004 ZIP is also inspected directly for those forbidden paths. The same cleanup is applied to the integrated RB03-29 package workflow.

## 2. Source control and merge evidence

- Repository: `agungrachmat88-lang/simkama-unban`
- Correction PR: [#9 — Exclude disposable fixtures from package artifacts](https://github.com/agungrachmat88-lang/simkama-unban/pull/9) — MERGED
- Squash merge commit: `f646c1497e158251e2eef31150ebebac7bc3e0e9`
- Tested head commit: `a18331013b3bd444c1c352680b4559f7e6ca35c9`
- Changed files: `.github/workflows/cms-004-public-page-rendering.yml`, `.github/workflows/rb03-29-integrated-htdocs-package.yml`, `reconstruction/rb03-29/tests/verify_clean_package.sh`.

## 3. CI evidence

GitHub Actions run [51693590434](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51693590434) — **SUCCESS**.
- `php-contract-package`: SUCCESS. PHP lint and HTML security contract passed; fixed-htdocs Apache smoke passed; cleanup step and clean-package verification passed; candidate ZIP creation/upload passed.
- `mysql-published-only`: SUCCESS. Disposable MySQL published-only tests passed; real Apache + MySQL integration started successfully; public HTML, existing JSON compatibility and homepage verification passed.
- All workflow jobs and steps completed successfully.
- Final artifact: `simkama-unban-cms-004-fixed-htdocs-candidate`, artifact ID `17812127959`, size 80,044 bytes, SHA-256 `dbe4ba75cbb9826b8581d3250767793024b911ef5aa43c9841e08fe084e64656`, expires 25 March 2027.

## 4. Acceptance checks

| ID | Criterion | Result | Evidence |
| --- | --- | --- | --- |
| R1-01 | Cleanup occurs after disposable boundary tests and before package manifest/ZIP | PASS | PR #9 workflow diff |
| R1-02 | Required homepage, stylesheet, public entry point and CMS-004 controller remain packaged | PASS | `verify_clean_package.sh` and successful CI |
| R1-03 | Known disposable fixtures are absent from the package directory | PASS | Clean-package assertion completed successfully |
| R1-04 | Final ZIP is checked for forbidden fixture paths | PASS | ZIP-level assertions completed successfully |
| R1-05 | CMS-004 public renderer and API remain operational | PASS | Real Apache/MySQL HTTP integration job SUCCESS |
| R1-06 | Corrected candidate artifact is uploaded and integrity digest recorded | PASS | Artifact metadata |
| R1-07 | Correction is merged to main and source is readable | PASS | PR #9 merged; merge commit recorded |
| R1-08 | Dropbox correction report and Master Project Register are archived and read back | PASS | Dropbox correction addendum, source snapshot, final report, register supplement and MPR read-back verified |

## 5. Final disposition

The package hygiene defect is corrected and GitHub CI evidence is PASS. The corrected candidate artifact supersedes the prior CMS-004 fixed-htdocs candidate for future technical review. The accepted public rendering implementation is unchanged.

**Technical correction result:** 8/8 correction acceptance criteria PASS; dual-archive read-back completed in Dropbox source snapshot `id:bGi8Yah1SZ0AAAAAAAABIQ` revision 3, correction addendum `id:bGi8Yah1SZ0AAAAAAAABJQ` revision 2, final report `id:bGi8Yah1SZ0AAAAAAAABEg`, register supplement `id:bGi8Yah1SZ0AAAAAAAABFA` revision 9, and Master Project Register `id:bGi8Yah1SZ0AAAAAAAAABw` revision 184.  
**CMS-004 work status:** ACCEPTED / CLOSED after correction and dual-archive/MPR read-back.  
**Production boundary:** no production migration, hosting upload, deployment, official content, operator provisioning or student-data processing is authorized.
## 6. Post-merge integrated package verification

After PR #9 merged to `main`, the integrated RB03-29 fixed-htdocs package workflow was also rerun: GitHub Actions run `51693935526` — SUCCESS. The `package-and-apache` job completed all steps, including fixture removal, clean-package verification, SHA-256 manifest/ZIP creation and artifact upload.

Post-merge clean artifact: `SIMKAMA-UNBAN-RB03-29-fixed-htdocs-package`, artifact ID `17811951854`, size 80,109 bytes, SHA-256 `5865bdce3459f58a179ddf05d061912a91a45e232cfde8af3f566ed435fd707e`; inner package SHA-256 `ffe3db897ead5089c90fd0995f1f41a39e4bec0abd8c624c1fd2201e0f0e3172`; expires 25 March 2027. This confirms the cleanup is present on merged `main`, not only on the PR test branch.

**Final correction result:** 8/8 correction acceptance criteria PASS; post-merge integrated package verification also PASS. CMS-004 remains ACCEPTED / CLOSED. Production approval remains NO.


## 7. Dropbox archive read-back

- Correction addendum: `id:bGi8Yah1SZ0AAAAAAAABJQ` revision 2.
- Source snapshot and SHA-256 manifest: `id:bGi8Yah1SZ0AAAAAAAABIQ` revision 3.
- Final acceptance report: `id:bGi8Yah1SZ0AAAAAAAABEg` current revision.
- Work/artifact/acceptance supplement: `id:bGi8Yah1SZ0AAAAAAAABFA` revision 9.
- Master Project Register: `id:bGi8Yah1SZ0AAAAAAAAABw` revision 184; CMS-004 status, acceptance, artifacts and current position read back.


## 7. Dropbox archive read-back

- Correction addendum: `id:bGi8Yah1SZ0AAAAAAAABJQ` revision 2.
- Source snapshot and SHA-256 manifest: `id:bGi8Yah1SZ0AAAAAAAABIQ` revision 3.
- Final acceptance report: `id:bGi8Yah1SZ0AAAAAAAABEg` current revision.
- Work/artifact/acceptance supplement: `id:bGi8Yah1SZ0AAAAAAAABFA` current revision.
- Master Project Register: `id:bGi8Yah1SZ0AAAAAAAAABw` revision 184; CMS-004 status, acceptance, artifacts and current position read back.
