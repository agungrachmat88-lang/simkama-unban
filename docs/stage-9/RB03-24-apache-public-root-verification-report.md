# P65-RB.03-24 — Apache Front Controller and Public Document-Root Hardening Verification Report

Work ID: P65-RB.03-24
Change Request: GOV-CR-011
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED
Status: ACCEPTED / CLOSED — Apache 2.4 public-root and front-controller smoke-test scope only.

## Defect and correction history
The reconstructed PHP front controller had no Apache rewrite configuration. Initial CI attempts also exposed two test-harness defects: an escaped checkout ref in an early workflow revision and a container mount that changed the application directory depth, causing the project-root calculation to resolve incorrectly. These were corrected. The final tested container preserves the repository directory layout under /workspace and sets DocumentRoot to /workspace/reconstruction/rb03-19/public. A clean JSON-body assertion was added to detect PHP warnings that an HTTP status-only check would miss.

## Delivered artifacts
- reconstruction/rb03-19/public/.htaccess — Apache public-root access and rewrite rules.
- reconstruction/rb03-24/tests/apache_front_controller.sh — 12 HTTP assertions.
- .github/workflows/rb03-24-apache-public-root.yml — disposable Apache/PHP 8.4 CI.
- docs/stage-9/RB03-24-apache-public-root-hardening.md — design and runtime contract.
- GOV-CR-011 change request.

## Runtime evidence
GitHub Actions run 51671062303: SUCCESS.
- Apache 2.4.72.
- PHP 8.4.29.
- mod_rewrite loaded.
- PHP syntax check PASS.
- HTTP smoke assertions: 12/12 PASS; 0 FAIL.
- Root and deep routes reached index.php and returned clean fail-closed JSON (HTTP 503 because no DB configuration was intentionally supplied).
- Unknown deep route reached the front controller.
- Existing static asset served (HTTP 200).
- Directory listing, direct non-entry PHP, hidden .env, .git, SQL dump and Markdown/source paths denied (HTTP 403).
- No PHP warning text leaked into the JSON responses.

The final workflow was subsequently cleaned up for unambiguous Apache directory-block generation and shell output formatting. The final .htaccess and test script blobs are identical to those exercised by the successful run; the last workflow-only cleanup is functionally equivalent to the tested container setup.

## Acceptance
| Criterion | Result |
| --- | --- |
| AC01 Public document root isolated; repository root not exposed | PASS |
| AC02 Directory listing and MultiViews disabled | PASS |
| AC03 Hidden paths denied | PASS |
| AC04 Direct non-entry PHP denied; index.php allowed | PASS |
| AC05 Sensitive extensions denied | PASS |
| AC06 Root and deep paths route to front controller | PASS |
| AC07 Existing static asset pass-through | PASS |
| AC08 Apache 2.4 / PHP 8.4 smoke suite 12/12 | PASS |
| AC09 GitHub and Dropbox archives read back | PASS |
| AC10 MPR and parent plan synchronized | PASS |
| AC11 InfinityFree support not assumed or falsely certified | PASS |

Result: 11/11 acceptance criteria PASS. Internal decision: ACCEPTED / CLOSED within this scope.

## Explicit limitations
No InfinityFree account runtime test, production hosting change, SSL/DNS setup, database connection, production credential, real student data, or production migration was performed. InfinityFree compatibility remains UNVERIFIED pending an actual host capability check. Apache requires mod_rewrite and AllowOverride All (or equivalent virtual-host rules). The configured public document root must remain reconstruction/rb03-19/public; the repository root must never be exposed.

## Integrity manifest
MAN-RB03-24-001 is archived at release-packages/RB03-24/RB03-24-integrity-manifest.json. Manifest SHA-256: 6adfc77551d5911236340566fb1f06ddb754d0dbcf75b3edfd96821bb94e4278. Dropbox Paper copy: id:bGi8Yah1SZ0AAAAAAAAAzg revision 1. The manifest records SHA-256, byte size and Git blob identity for the .htaccess, smoke test, CI workflow, design, report, work register and GOV-CR-011.

Integrity manifest MAN-RB03-24-003 v1.2: release-packages/RB03-24/RB03-24-integrity-manifest-v1.2.json; Git blob 77080b44806e92466ddc2b241e7f93ec6801b887; manifest SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA0g revision 1. Five core artifacts independently re-read and verified: 5/5 Git blob identities, SHA-256 values and byte lengths match. Draft manifests v1.0/v1.1 are superseded and not authoritative.
