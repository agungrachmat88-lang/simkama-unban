# P65-RB.03-23 — Application Entrypoint Bootstrap Correction Verification Report

Work ID: P65-RB.03-23
Change Request: GOV-CR-010
Date: 2026-12-25
Status: ACCEPTED / CLOSED — narrow bootstrap-path correction only.
Provenance: corrective code and newly authored regression test/workflow.

## Defect
The public entry point was resolving the repository root one directory too shallow. From reconstruction/rb03-19/public, dirname(__DIR__) resolves to reconstruction/rb03-19, while its includes are expressed relative to the repository root. This prevented required application source paths from resolving.

## Correction
Changed the root expression to dirname(__DIR__, 3), which resolves from reconstruction/rb03-19/public to the repository root. Existing controller composition and fail-closed service-unavailable handling were preserved.

## Verification
GitHub Actions run 51668823048: SUCCESS.
- PHP 8.4.29 syntax checks: entry point PASS; regression test PASS.
- Bootstrap regression: 13/13 checks PASS, 0 FAIL.
- Required files verified: Exceptions, AuthHttpController, StudentBindingManager, BindingHttpController, Bp001HttpController, HttpRequest and HttpResponse.
- Controller composition checks: Auth, Binding and BP001 preserved.
- Fail-closed response check: PASS.
- No production database, credential, hosting or live-user test was performed.

## Acceptance
| Criterion | Result |
| --- | --- |
| Root resolves to repository root | PASS |
| Required include paths exist | PASS |
| PHP 8.4 syntax checks | PASS |
| Bootstrap regression 13/13 | PASS |
| Fail-closed and controller composition preserved | PASS |
| GitHub/Dropbox archive and read-back | PASS |
| MPR and parent plan reconciled | PASS |

Result: 7/7 acceptance criteria PASS. P65-RB.03-23 and GOV-CR-010 are ACCEPTED / CLOSED within this narrow scope. Parent P65-RB.03 remains OPEN. No production deployment or live DB validation is implied.
