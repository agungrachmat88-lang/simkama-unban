# P65-RB.03-29 — Integrated Fixed-htdocs Package Verification and Acceptance Report

Work ID: P65-RB.03-29  
Change Request: GOV-CR-016  
Version: 1.0  
Date: 25 December 2026  
Provenance: NEWLY_RECONSTRUCTED package assembled from accepted RB03-16, RB03-18, RB03-19, RB03-20, RB03-21, RB03-22 and RB03-28 source modules.  
Status: ACCEPTED / CLOSED — fixed-htdocs package assembly and disposable Apache boundary verification only.  
Production approval: NO.

## 1. Objective and finding

RB03-26 had verified only a minimal fixed-htdocs canary. The actual integrated application source from RB03-16/18/19/20/21/22/28 had not yet been assembled into that private package boundary. RB03-29 closes this bounded package-integration gap.

Finding RB29-F01: integrated application modules were not yet packaged beneath the provider's fixed htdocs root while retaining a single public entrypoint and private-source HTTP denial. Severity: MAJOR for deployment packaging; no prior closed module is reopened.

## 2. Correction and package layout

A deterministic build script creates dist/rb03-29/htdocs:
- public index.php is the sole public PHP entry point;
- root .htaccess disables directory listing, blocks hidden/sensitive files, denies direct non-entry PHP and denies the _simkama_private prefix before rewrite;
- _simkama_private/.htaccess adds a second HTTP denial layer;
- exact accepted source directories rb03-16, rb03-18, rb03-19, rb03-20, rb03-21, rb03-22 and rb03-28 are copied beneath _simkama_private/reconstruction;
- the public wrapper includes the existing RB03-19 controller from the private subtree;
- the deployed RB03-28 bootstrap resolves all controller/service classes within the private package tree;
- no Composer, Node.js, SSH, Git, cron, queue or remote database runtime is introduced.

The build includes no credentials, production database, official role seeds, institutional data, or student records.

## 3. Verification evidence

GitHub Actions workflow: .github/workflows/rb03-29-integrated-htdocs-package.yml  
Run ID: 51684772838  
Run number: 8  
Tested code commit: 40cea826b519e6160b62ec5d72b6586fdbbad6ea  
Workflow conclusion: SUCCESS.  
Runtime: Ubuntu runner, PHP 8.4, disposable Apache 2.4 container with fixed htdocs mounted as document root.

Results:
- Package build and PHP syntax checks: 3/3 PASS.
- Packaged bootstrap: 14/14 classes load and resolve beneath the private subtree.
- HTTP assertions: 10/10 PASS, 0 FAIL.
- Missing database configuration: public route returns controlled HTTP 503.
- Private bootstrap/source/directory/.htaccess: direct HTTP requests return 403.
- Direct non-entry PHP, hidden environment file and SQL dump: 403.
- Directory listing: 403.
- Unknown route reaches the public entrypoint and returns controlled 503.
- ZIP package, per-file SHA-256 manifest and ZIP SHA-256 manifest generated.
- GitHub Actions artifact successfully uploaded: SIMKAMA-UNBAN-RB03-29-fixed-htdocs-package, artifact ID 17807952306, size 58,819 bytes, artifact digest SHA-256 a2d5770f288e75160999fbad9c6136803c3256c2ec68e375d30db26230a2a90d.

Artifact download: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51684772838/artifacts/17807952306

## 4. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC-01 | Deterministic package build completes | PASS |
| AC-02 | Public entrypoint is the only public PHP entry | PASS |
| AC-03 | All accepted application modules copied to private subtree | PASS |
| AC-04 | Shared bootstrap resolves all 14 tested classes inside private subtree | PASS |
| AC-05 | Public entrypoint contains no credentials | PASS |
| AC-06 | PHP syntax checks pass | PASS |
| AC-07 | Root/private access-control rules are present | PASS |
| AC-08 | Private source and bootstrap direct requests return 403 | PASS |
| AC-09 | Hidden/SQL/non-entry PHP requests return 403 | PASS |
| AC-10 | Directory listing disabled | PASS |
| AC-11 | No-DB and unknown-route requests fail closed with 503 | PASS |
| AC-12 | ZIP and SHA-256 manifests generated and artifact uploaded | PASS |
| AC-13 | CI evidence and package source can be read back | PASS |

Result: 13/13 acceptance criteria PASS.

## 5. Limitations and alternative

This is a reproducible package candidate, not a production deployment. The actual InfinityFree account's .htaccess override behavior, PHP extensions/version, HTTPS/cookie behavior, database connectivity/limits, storage/inode restrictions, backup/recovery and private-path denial remain UNVERIFIED.

Alternative: if the actual provider rejects the deny rules or lacks required PHP/MySQL behavior, do not weaken the controls. Use a compatible Apache 2.4/PHP 8.4/MySQL host and upload the same generated htdocs package there. The package does not require a framework runtime or build step on the production host.

No database migration was run and no production upload was performed.

## 6. Final acceptance

Finding RB29-F01: CLOSED.  
P65-RB.03-29: ACCEPTED / CLOSED within deterministic fixed-htdocs package assembly and disposable Apache verification scope.  
Parent P65-RB.03 remains IN PROGRESS / OPEN pending remaining baseline/database and production-readiness gates.  
No previously CLOSED work item was reopened.
