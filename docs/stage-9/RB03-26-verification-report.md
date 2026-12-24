# P65-RB.03-26 — Verification and Acceptance Report

Work ID: P65-RB.03-26
Change Request: GOV-CR-014
Version: 1.0
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED
Status: ACCEPTED / CLOSED — package-boundary prototype and disposable Apache test only
Parent: P65-RB.03 remains IN PROGRESS / OPEN

## 1. Executed work
Created an isolated fixed-htdocs package-boundary candidate with:
- htdocs root .htaccess;
- one public index.php;
- _simkama_private/.htaccess with Require all denied;
- private PHP bootstrap canary;
- HTTP test script;
- GitHub Actions workflow running disposable Apache 2.4 / PHP 8.4.

No accepted application source was moved, rewritten, or duplicated. The canary is a boundary proof only.

## 2. Runtime evidence
GitHub Actions run: 51676462938
Commit triggering run: d909e3dbeda00743915df1560d6c55953efb08d6
Job: apache-htdocs-boundary
Container: php:8.4-apache; Apache 2.4.72; PHP 8.4.29; mod_rewrite loaded.
Result: SUCCESS.

HTTP assertions:
1. Front controller reachable — 200 PASS.
2. Private PHP included server-side — PASS.
3. Direct private bootstrap — 403 PASS.
4. Private directory listing — 403 PASS.
5. Direct private .htaccess — 403 PASS.
6. Other PHP execution — 403 PASS.
7. Hidden file — 403 PASS.
8. SQL dump — 403 PASS.
9. Directory listing disabled — 403 PASS.
10. Static asset pass-through — 200 PASS.
11. Unknown route reaches front controller — 200 PASS.
12. Unknown route still uses private bootstrap — PASS.

Summary: 12 PASS, 0 FAIL. PHP syntax checks for public index and private bootstrap both passed. The server log records authorization denial for private paths.

## 3. Acceptance matrix
| Criterion | Result | Evidence |
| --- | --- | --- |
| AC-01 htdocs document root | PASS | CI mounts package/htdocs as /var/www/html |
| AC-02 front controller reachable | PASS | HTTP 200 |
| AC-03 private server-side include | PASS | private-include-ok body |
| AC-04 private bootstrap direct access denied | PASS | HTTP 403 |
| AC-05 private directory listing denied | PASS | HTTP 403 |
| AC-06 private .htaccess denied | PASS | HTTP 403 |
| AC-07 non-entry PHP denied | PASS | HTTP 403 |
| AC-08 hidden and SQL files denied | PASS | HTTP 403 |
| AC-09 directory listing disabled | PASS | HTTP 403 |
| AC-10 static and fallback routes | PASS | Static 200; fallback 200 |
| AC-11 GitHub source/test/workflow/report read-back | PASS | Branch files fetched after commit |
| AC-12 Dropbox and register synchronization | PASS | Final read-back recorded after archive |

## 4. Defects and corrections
No runtime assertion failed in the final CI run. The package remains deliberately minimal: no production app source integration was attempted. This is an explicit scope limitation, not an unreported implementation.

## 5. Final decision
P65-RB.03-26 is ACCEPTED / CLOSED within the defined package-boundary prototype and disposable Apache test scope.

Not approved:
- actual InfinityFree account use;
- production deployment;
- personal/student data processing;
- database import or connection;
- secret management;
- user-upload storage;
- DNS/SSL changes.

The parent P65-RB.03 remains IN PROGRESS / OPEN. The next hosting gate must stage the real application and verify actual account behavior before any deployment decision.
