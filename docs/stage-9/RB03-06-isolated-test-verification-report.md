# P65-RB.03-06 — Isolated Static, Runtime, and Security-Boundary Test Report

Work ID: P65-RB.03-06
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — test scope only
Provenance: NEWLY_RECONSTRUCTED test evidence executed against a local verification snapshot of the GitHub RB03-03 source files.

## 1. Scope
Execute reproducible static, route, request-normalization, module-boundary, configuration-safety, and local HTTP smoke tests against the reconstructed RB03-03 scaffold. No business transaction, database, authentication, authorization engine, or production behavior is implied.

## 2. Source identity
All 16 original RB03-03 source files (14 PHP files plus README.md and .gitignore) were fetched from branch feature/railway-private-php-runner-v1.2 and copied into an isolated local verification snapshot. Git blob identity was computed for each snapshot file and matched the corresponding GitHub blob SHA: 16/16 exact matches. The two new test scripts are separate additional evidence files and do not alter accepted application source.

## 3. Executed results
| Test group | Executed | Passed | Result |
| --- | ---: | ---: | --- |
| PHP syntax lint (14 source PHP files + 2 new test files) | 16 | 16 | PASS |
| Existing scaffold regression tests | 6 | 6 | PASS |
| Extended request/router/HTTP-header tests | 9 | 9 | PASS |
| Module-boundary/configuration tests | 7 | 7 | PASS |
| Local PHP built-in-server HTTP smoke routes | 4 | 4 | PASS |
| Total behavioral assertions / route checks | 26 | 26 | PASS |

Note: The lint group checks 16 PHP files. The 26 behavioral assertions comprise 22 CLI test assertions plus 4 HTTP route checks.

## 4. Runtime evidence
Environment: PHP CLI 8.4.24.
- GET / returned HTTP 200; HTML content type and X-Content-Type-Options: nosniff observed.
- GET /health returned HTTP 200; JSON content type and Cache-Control: no-store observed.
- GET /admin returned HTTP 503 with Cache-Control: no-store; this is the required fail-closed state while authentication/session/RBAC/audit are absent.
- GET /not-found returned HTTP 404.
- Local test server bound only to 127.0.0.1 and was stopped after the smoke tests.

## 5. Test assets
- reconstruction/rb03-03/tests/rb03_06_extended_test.php — SHA-256 03446ac7f6ad3a09a23b3e73e7289fe1942db29f5c8f81fee3f0c2c4a555f77a
- reconstruction/rb03-03/tests/rb03_06_boundary_test.php — SHA-256 f3cfb86faf22c684d9bce3dfe3ed9fc775e7559321b06d1455d81987659ad198
- Extended test GitHub commit: 0890e077bed9dbdbfdd3dbde3b527f52afeb7c51
- Boundary test GitHub commit: 19e445342a9d40a73dbc1f3716c8bcc0e35ac649

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| RB03-06-AC01 | Source snapshot provenance and exact Git blob identity verified | PASS — 16/16 |
| RB03-06-AC02 | PHP syntax lint | PASS — 16/16 |
| RB03-06-AC03 | Existing scaffold regression | PASS — 6/6 |
| RB03-06-AC04 | Request parsing, route validation and response headers | PASS — 9/9 |
| RB03-06-AC05 | Module boundaries and safe example configuration | PASS — 7/7 |
| RB03-06-AC06 | Local HTTP smoke route behavior | PASS — 4/4 |
| RB03-06-AC07 | Admin remains fail-closed and no unauthorized business/database action is enabled | PASS |
| RB03-06-AC08 | Test scripts and report archived/read back; GitHub and Dropbox register records reconciled | PASS — report read back from GitHub and Dropbox; both test scripts read back from GitHub; MPR records synchronized |

## 7. Explicit limitations
- No MySQL/MariaDB server or PDO MySQL integration was tested.
- No schema import, migration, DDL/DML, student data, or production database was accessed.
- No login, session, RBAC, permission/assignment, SoD enforcement, CSRF, upload, CRUD, or business workflow test was performed.
- No production hosting or InfinityFree capability test was performed.
- This test result does not unblock P65-RB.03-05. Its nine implementation prerequisites remain governed by the readiness gate.

## 8. Internal acceptance
The RB03-06 test scope is accepted/closed based on the executed evidence above. GitHub report commit and blob were read back; Dropbox Paper report revision 1 was read back. Both additional test scripts were read back from the source branch. GitHub MPR and Dropbox MPR addenda record this Work ID and its artifacts. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN. The next planned work item is RB03-07: manifest, checksums, reproducible package, dual archive and read-back.