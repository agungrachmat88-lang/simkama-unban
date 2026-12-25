# Master Project Register & SSOT — SIMKAMA UNBAN

**Project:** Sistem Informasi Kemahasiswaan Universitas Bandung  
**Work ID:** GOV-001  
**Document ID:** SIMKAMA-GOV-REGISTER-001  
**Version:** 1.0  
**Status:** ACCEPTED — Internal Product Owner  
**Date:** 24 December 2026  
**Dropbox master:** [SIMKAMA UNBAN — Master Project Register & SSOT v1.0](https://www.dropbox.com/scl/fi/em48vwvxodcp9ybh79cdb/SIMKAMA-UNBAN-Master-Project-Register-SSOT-v1.0.paper?rlkey=8nh4d0qz8vr5gixmo6fzexcyg&dl=0)

## 1. Register governance

This register is the authoritative index for project execution status. Every work item has one unique Work ID. Existing accepted work must be recovered and inspected before new work begins. A conversation reset or missing context is not a reason to repeat completed work.

The register tracks status and links to authoritative artifacts. It does not replace the underlying specifications, source repository, evidence, or approval records.

### 1.1 Work status definitions

| Status | Meaning |
| --- | --- |
| NOT STARTED | Registered but execution has not begun |
| IN PROGRESS | Execution is active |
| BLOCKED | Cannot proceed due to a documented dependency |
| REVIEW | Work completed and awaiting validation |
| FAILED | Acceptance criteria not met |
| REVISION | Targeted correction of a proven defect |
| ACCEPTED | All acceptance criteria passed with evidence |
| CLOSED | Accepted, archived, verified, and no further action open |

### 1.2 Mandatory lifecycle

REGISTER → RECOVER / DUPLICATE CHECK → EXECUTE → VALIDATE → ARCHIVE → VERIFY ARCHIVE → ACCEPT → CLOSE.

No item may be CLOSED if required artifacts or evidence are missing, if the archive has not been verified, or if acceptance criteria remain unmet.

## 2. Master Project Register

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-001 | Master Project Register & SSOT | This register, status model, lifecycle, and anti-duplication control | ACCEPTED / CLOSED | GitHub and Dropbox copies stored and re-read |
| CMS-001 | Functional Scope & Content Architecture | Public portal, CMS functions, roles, workflow, logical entities, NFRs, acceptance criteria | ACCEPTED / CLOSED | GitHub document and Dropbox Paper document re-read; AC-01–AC-10 PASS |
| CMS-002 | Administrator Dashboard & Public Portal UX Specification | Public portal screens, admin workspace, navigation, forms, responsive/accessibility/security UX, 24 test scenarios | ACCEPTED / CLOSED | AC-01–AC-15 PASS by document inspection; GitHub and Dropbox archives re-read |
| GOV-002 | Master Project Register Reconciliation | Repair missing CMS-002 GitHub artifact register entries and synchronize authoritative register records | ACCEPTED / CLOSED | CMS-002 GitHub artifact rows restored and read back; Dropbox master register synchronized and re-read |
| P65-RB.02 | WF-001 / BP-001 Implementation Contract | Detailed workflow, guards, data mapping candidate, transaction contract, and 28 future test scenarios | ACCEPTED / CLOSED — contract only | AC-01–AC-15 PASS by document inspection; code/runtime tests NOT EXECUTED; Pekerjaan 65 remains open |
| GOV-003 | P65-RB.02 Register Reconciliation | Synchronize P65-RB.02 work, artifact, and acceptance records across GitHub and Dropbox SSOT copies | ACCEPTED / CLOSED | GitHub/Dropbox register read-back; P65-RB.02 artifact read-back; exact scope and test limitations preserved |
| GOV-004 | P65-RB.01 Register Reconciliation | Recover the accepted P65-RB.01 audit report into GitHub/Dropbox archives and synchronize SSOT work, artifact, and acceptance records | ACCEPTED / CLOSED | Source Library report read; GitHub artifact commit `6ce5f882b7ee4167e2b37e67d4fe328d6f364bf4`; Dropbox Paper revision 1; registers read back |
| P65-RB.03 | Controlled Baseline Reconstruction and Continuity Plan | Provenance inventory, reconstructed PHP/database candidate, integrated HTTP application, BP-001 identity-binding E2E, reproducible package and continuity evidence | ACCEPTED / CLOSED — controlled technical reconstruction only | RB03-01 through RB03-32 dispositioned; RB03-05 closed by RB03-31; all five parent acceptance gates PASS under GOV-CR-019. Original P64/P65/Database Master v1.1 remain NOT RECOVERED; university authority/master data remain PENDING_EXTERNAL_VERIFICATION; production schema freeze, migration and deployment NOT APPROVED |
| P65-RB.03-01 | Baseline Inventory and Recovery Boundary | Verified repository/branch inventory, source provenance, recovery boundary and decision record | ACCEPTED / CLOSED — sub-work only | 8/8 acceptance criteria PASS; GitHub and Dropbox report copies read back; parent P65-RB.03 remains IN PROGRESS |
| P65-RB.03-02 | PHP/PDO Runner Audit, Hardening, and Verification | Inspect, correct, test, document, and preserve isolated MySQL runner candidate | ACCEPTED / CLOSED — sub-work only | 9/9 acceptance criteria PASS; 3 PHP lint checks, 8 unit tests, branch read-back and Git blob identity verified; live MySQL integration not claimed |
| P65-RB.03-03 | Application Skeleton and Module Boundary Reconstruction | Reconstructed PHP 8.4 scaffold, route/module boundaries, architecture spec, test evidence | ACCEPTED / CLOSED — sub-work only | 11/11 design criteria PASS; 14 PHP lint checks, 6 scaffold tests PASS; 16 source files read back from branch; public/admin boundary fail-closed; no DB/auth/production claims |
| P65-RB.03-04 | Domain Model and Database Schema Reconciliation | Evidence-based domain-to-schema crosswalk, legacy comparison, WF-001 candidate mapping, schema gaps and institutional blockers | ACCEPTED / CLOSED — reconciliation scope only | 12/12 criteria PASS; static DDL inventory and schema comparison; no DDL/runtime claim |
| P65-RB.03-05 | BP-001 / WF-001 Vertical Slice Implementation | Integrated BP-001 identity-binding/profile-correction workflow through authenticated HTTP and PDO persistence on disposable MySQL/MariaDB using synthetic identities/data | ACCEPTED / CLOSED under GOV-CR-018 — bounded integrated vertical-slice scope | RB03-31: MySQL 8.0.46 and MariaDB 10.11.20 each PASS 23/23 combined HTTP/database assertions; final ON_HOLD correctly preserves unverified institutional authority; official profile fixture unchanged; no production mutation |
| P65-RB.03-05-GATE | BP-001 / WF-001 Implementation Readiness Assessment | Verify source, schema, IAM, authority, runtime, and fail-closed prerequisites before coding | ACCEPTED / CLOSED — assessment only | 12 readiness gates documented; 3 PASS, 9 FAIL/BLOCKER; implementation decision BLOCKED; GitHub and Dropbox copies archived |
| P65-RB.03-06 | Isolated Static, Runtime, and Security-Boundary Tests | Verify reconstructed PHP scaffold using static lint, regression, boundary, and local HTTP tests | ACCEPTED / CLOSED — test scope only | 16/16 PHP lint; 22/22 CLI assertions; 4/4 HTTP routes; 16/16 source Git blob identities; no DB/auth/production claims |
| GOV-005 | Artifact Continuity and Recovery Control Standard | Artifact identity, provenance, dual archive, checksum, append-only change control, recovery and failure handling | ACCEPTED / CLOSED — governance standard scope | AC-01–AC-09 PASS within scope; verification report read back from GitHub and Dropbox; historical binary recovery and restore drills remain separate work |
| P65-RB.03-07 | Reproducible Baseline Package and Dual-Archive Verification | Build deterministic baseline ZIP, 21-file manifest, SHA-256 checksums, verify integrity, archive GitHub/Dropbox | ACCEPTED / CLOSED — package/archive scope only | GitHub Actions run 4 PASS; 21 manifest files, 22 ZIP entries; ZIP SHA-256 e59b21e057d1d0a9c76ed5808a62f8901484fdc82211e2a2f4f6d418a33abc44; Dropbox package/manifest/checksums and CI bundle metadata read back |
| P65-RB.03-08 | Controlled Recovery, Restore Drill, and Cross-Location Integrity Verification | Recover retained baseline, clean extraction, verify 21 payload hashes, compare Dropbox content_hash, archive restore receipt and recovered bundle | ACCEPTED / CLOSED — recovery scope with direct Dropbox binary retrieval limitation explicitly recorded | Clean extraction; 21/21 SHA-256 PASS; ZIP integrity PASS; Dropbox content_hash matched local bytes 3/3; GitHub/Dropbox report, receipt and recovery bundle archived/read back; no MacBook backup claim |
| P65-RB.03-09 | Parent Acceptance Readiness Assessment | Evaluate parent P65-RB.03 against five acceptance gates and record open findings/decision | ACCEPTED / CLOSED — assessment only; parent remains open | G1 FAIL, G2 PASS WITH LIMITATIONS, G3 FAIL, G4 PASS WITH LIMITATIONS, G5 FAIL; no unsupported parent closure |
| P65-RB.03-10 | Historical Artifact Recovery Expansion | Search Dropbox, Project/Library and GitHub for exact original P64/P65/Database Master artifacts; document provenance and recovery decision | ACCEPTED / CLOSED — search/inventory scope only; originals remain NOT RECOVERED | Dropbox 8 searches + 26-entry root inventory; Project/Library search; GitHub trees 39/59 entries; no original artifact fabricated |
| P65-RB.03-11 | Candidate Database Baseline Package and Static Verification | Preserve consolidated DB v1.0 SQL as VERIFIED_COPY; build provenance-labelled candidate package, static inventory, manifest and dual archive | ACCEPTED / CLOSED — packaging/static validation only; candidate NOT FROZEN / NOT EXECUTED | 56 tables, 415 columns, 56 PK, 53 FK, 86 explicit indexes + 4 inline; ZIP 6/6 payload hash PASS; Dropbox content_hash 4/4; embedded validation checksum discrepancy recorded as UNRECONCILED |
| P65-RB.03-12 | Checksum Provenance Reconciliation and Isolated MySQL Runtime Verification | Compare embedded checksum against source candidates; import consolidated v1.0 into disposable MySQL 8.0.46; verify metadata, FK and UNIQUE behavior | ACCEPTED / CLOSED — assessment and disposable runtime scope only; checksum subject remains unresolved | MySQL 8.0.46 import PASS; 56/415/56/53 metadata; 141 engine indexes (90 declared + 51 FK support); FK and UNIQUE smoke tests PASS; embedded checksum matched none of 3 files |
| P65-RB.03-13 | Isolated MariaDB 10.11 Compatibility Verification | Import consolidated DB v1.0 candidate into disposable MariaDB 10.11; verify metadata, FK and UNIQUE behavior | ACCEPTED / CLOSED — compatibility test scope only; candidate remains NOT FROZEN / NOT EXECUTED | MariaDB 10.11.20 import PASS; 56 tables, 415 columns, 56 PK, 53 FK, 141 indexes; valid/invalid FK and UNIQUE smoke tests PASS; Dropbox content_hash 2/2 |
| P65-RB.03-14 | Foreign-Key Hardening Delta and Dual-Engine Verification | Add eight proposed actor/period FKs to a separate non-idempotent migration delta and verify on disposable MySQL/MariaDB | ACCEPTED / CLOSED — migration design/test scope only; no production application | Both engines PASS; FK count 53→61; eight constraints present; valid/invalid actor/role inserts tested; Dropbox content_hash 6/6; candidate remains NOT FROZEN |
| P65-RB.03-15 | Identity, Polymorphic Reference, CMS Persistence and Checksum Provenance Remediation | Establish canonical unique username policy/preflight, fail-closed polymorphic guards, eight CMS persistence tables, navigation allowlists and new byte-derived integrity manifest | ACCEPTED / CLOSED — candidate design and disposable dual-engine verification only; production schema NOT FROZEN | MySQL 8.0.46 and MariaDB 10.11.20: 64 tables, 485 columns, 73 FKs, 168 indexes; 16/16 assertions PASS each; new SHA-256 manifest consistent; historical untyped checksum retained UNTRUSTED/UNRESOLVED |
| P65-RB.03-16 | IAM Authentication, Session, RBAC and Security Audit Foundation | Reconstructed PHP security services, additive IAM migration, dual-engine integration tests, source/evidence manifests and dual archive | ACCEPTED / CLOSED — candidate foundation and disposable dual-engine verification only | MySQL 8.0.46 and MariaDB 10.11.20: 65 tables, 492 columns, 73 FKs, 169 indexes; 19/19 assertions PASS each; GitHub/Dropbox source, design, report, manifest and CI evidence read back; no production or institutional role seeding |
| P65-RB.03-17 | Consolidated Reconstructed Baseline and Provenance Release | Package the accepted base schema plus RB03-14/15/16 deltas as one newly reconstructed, reproducible candidate; dual-engine clean-import verification, provenance manifest, GitHub/Dropbox archive and read-back | ACCEPTED / CLOSED — candidate baseline and disposable dual-engine verification only | MySQL 8.0.46 and MariaDB 10.11.20: 65 tables, 492 columns, 73 FKs, 169 secondary indexes; 24/24 assertions PASS on each; GitHub/Dropbox candidate, source, report, manifest and evidence read back; not production approved |
| P65-RB.03-18 | BP-001/WF-001 Profile-Correction Vertical Slice | Implement a transaction-safe request lifecycle, version history, scope/RBAC/SoD guards, idempotency, optimistic concurrency, audit and dual-engine tests using synthetic fixtures | ACCEPTED / CLOSED — service-level vertical slice and disposable dual-engine verification only | MySQL 8.0.46 and MariaDB 10.11.20: 67 tables, 516 columns, 78 FKs, 175 indexes; 19/19 assertions PASS on each; 15/15 acceptance criteria PASS; GitHub/Dropbox source, report, manifest and CI evidence read back; no production or institutional data mutation |
| P65-RB.03-19 | BP-001/WF-001 HTTP Application Integration | Wire the accepted profile-correction service to server-side HTTP request/controller/response handling, session-cookie authentication, CSRF, fail-closed authorization and synthetic end-to-end tests | ACCEPTED / CLOSED — HTTP controller boundary and synthetic contract test scope only | GitHub Actions run 51592404568 SUCCESS; PHP 8.4 syntax PASS; 26/26 HTTP assertions PASS, 0 FAIL; GitHub/Dropbox source, report, JSON and SHA evidence read back; no production DB/hosting or official data mutation |
| P65-RB.03-20 | Authentication and Session HTTP Endpoints | Integrate RB03-16 AuthenticationService, SessionManager and SecureCookie into HTTPS-only login/logout endpoints with generic failures, rate limiting, cookie lifecycle, CSRF and synthetic tests | ACCEPTED / CLOSED — authentication/session HTTP boundary and synthetic contract test scope only | GitHub Actions run 51594295651 SUCCESS; PHP 8.4 syntax PASS; 24/24 login/logout assertions PASS, 0 FAIL; GitHub/Dropbox source, report, JSON and SHA evidence read back; no production credentials, live accounts, DB or hosting |
| P65-RB.03-21 | Verified User-to-Student Identity Binding and Self-Service Scope Guard | Define a fail-closed one-to-one IAM-user/student-identity binding, verified-source provenance, active-date rules and distinct self-service/staff authorization with synthetic dual-engine tests | ACCEPTED / CLOSED — additive binding model, lifecycle manager, resolver and self-service guard; disposable dual-engine tests only | MySQL 8.0.46 and MariaDB 10.11.20: 69 tables, 540 columns, 84 FKs, 182 indexes; 24/24 assertions PASS each; 15/15 acceptance criteria PASS; GitHub/Dropbox source, report, JSON and SHA evidence read back; no official binding or production data |
| P65-RB.03-22 | BP-001 Self-Service and Staff Binding HTTP API Integration | Expose verified self-service request creation and staff binding create/verify/revoke through authenticated CSRF-protected HTTP routes with server-derived actor, exact scope and synthetic tests | ACCEPTED / CLOSED — authenticated binding/self-service HTTP boundary and synthetic API contract tests; disposable dual-engine persistence regression only | GitHub Actions run 51597802253 SUCCESS; MySQL 8.0.46 and MariaDB 10.11.20 each: 25/25 HTTP assertions PASS and 24/24 RB03-21 persistence assertions PASS; 15/15 acceptance criteria PASS; GitHub/Dropbox source, report, JSON and SHA read back; no official binding or production use |
| GOV-CR-009 | Correct stale RB03-22 README lifecycle metadata | Correct the README and Dropbox source snapshot lifecycle line; no functional source change | ACCEPTED / CLOSED | 5/5 metadata correction criteria PASS; GitHub/Dropbox read-back verified; P65-RB.03-22 remains ACCEPTED / CLOSED |

| P65-RB.03-24 | Apache Front Controller and Public Document-Root Hardening | Apache 2.4 .htaccess routing, narrow public document root, direct-file denial, directory-listing prevention and PHP 8.4 smoke tests | ACCEPTED / CLOSED — Apache smoke-test scope only | GOV-CR-011; 11/11 criteria PASS; GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72/PHP 8.4.29; 12/12 HTTP assertions PASS; 5/5 SHA-256 manifest entries verified; no production hosting/DB change; InfinityFree remains UNVERIFIED |
| P65-RB.03-25 | InfinityFree Hosting Compatibility Audit | Provider capability, document-root, PHP/MySQL, deployment-channel, runtime, storage and operational constraint assessment | ACCEPTED / CLOSED — provider-documentation assessment only; production deployment NOT APPROVED | GOV-CR-012; 9/9 criteria PASS/PASS WITH LIMITATION; fixed htdocs root conflicts with RB03-24 nested public root; account-specific tests UNVERIFIED; no account access or production changes |
| GOV-019 | CMS Runtime and Database Compatibility Repair | Repair Railway testing PHP runtime, canonical DB schema connection, public CMS pages and Admin login-backend integration; preserve existing schema and restrict migration to a new testing schema. | ACCEPTED / CLOSED — bounded Railway testing runtime repair only | ACC-GOV-019; PR #27/#28/#29 merged; final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` SUCCESS; 253 SQL statements/75 tables; 8/8 final route verifiers PASS; login API unknown-identity integration PASS (401, no 5xx); `simkama_test` 63 tables and volume preserved; real admin account/content import not included; production approval NO. |
| CMS-011 | SEO Metadata and Indexing Foundation | Shared SEO title/meta description, revision snapshots, canonical public metadata, publication-aware sitemap and robots directives using explicit canonical-origin configuration | REGISTERED / NOT STARTED — sole next CMS implementation item | Registered by GOV-015 / ACC-GOV-015; specification and implementation evidence to be produced in CMS-011; production approval NO. |
| GOV-020 | Public Page Navigation and Official University Emblem | Consistent navigation across six public destinations and replacement of temporary monograms with the exact user-supplied official university emblem; preserve CMS publication/data boundaries | ACCEPTED / CLOSED — Railway testing UI only | PR #32 merged `ce5d9b83c9516b5e1556e03c9ba6f15feffaa3de`; 21/21 final-head checks PASS; Railway deployment `1f728f06-3aca-4102-b77b-07d818977eae` SUCCESS; browser and logo verifiers VERIFIED; no content import or production deployment. |
| IAM-001 | Seven-Role Authorization and Permission Baseline | Owner-approved seven primary authenticated roles, role boundaries, RBAC plus exact data scopes, module/action permission matrix, segregation of duties and role assignment lifecycle | ACCEPTED / CLOSED — product design specification only; production IAM NOT ACCEPTED | PR #33 merged `c111cb159c29895eee97913aa3453ca07b3554f8`; source and Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABrw` revision 1 read back; no code, DB, account, role grant or permission seed changed. |


This register includes the initial controlled baseline and its subsequently reconciled supplemental work. P65-RB.03-01 through P65-RB.03-32 are dispositioned; detailed evidence remains in the linked work reports and artifact registers.

## 3. Artifact Register

| Artifact ID | Work ID | Artifact | Authoritative location | Verification |
| --- | --- | --- | --- | --- |
| ART-GOV-001-GH | GOV-001 | Master Project Register v1.0 | GitHub: project-governance/master-project-register.md | Read back after commit |
| ART-GOV-001-DB | GOV-001 | Master Project Register v1.0 | Dropbox Paper | Revision 22; P65-RB.02 and GOV-003 records read back |
| ART-CMS-001-GH | CMS-001 | CMS-001 Functional Scope & Content Architecture v1.0 | GitHub: docs/cms/CMS-001-functional-scope-content-architecture.md | Read back; acceptance and Dropbox archive link present |
| ART-CMS-001-DB | CMS-001 | CMS-001 Functional Scope & Content Architecture v1.0 | Dropbox Paper | Revision 2; 39 sections and 270 lines; acceptance criteria and final decision present |
| ART-CMS-002-GH | CMS-002 | CMS-002 Dashboard & Public Portal UX v1.0 | GitHub: docs/cms/CMS-002-admin-dashboard-public-portal-ux.md | Read back; commit `0c1aca16815c5e1238cf3aca5d13aa2694afc4ac`; AC-01–AC-15 present |
| ART-CMS-002-DB | CMS-002 | CMS-002 Dashboard & Public Portal UX v1.0 | Dropbox Paper | Revision 1; 60 sections and 524 lines; AC-15 and UX-24 present |
| ART-P65-RB02-GH | P65-RB.02 | WF-001 / BP-001 Implementation Contract v1.0 | GitHub: docs/stage-9/P65-RB-02-wf-001-implementation-contract.md | Read back; AC-01–AC-15 and WF001-T01–T28 present |
| ART-P65-RB02-DB | P65-RB.02 | WF-001 / BP-001 Implementation Contract v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAACw` | Revision 1; 19 sections and 165 lines; AC-15 and WF001-T28 read back |
| ART-P65-RB01-GH | P65-RB.01 | Baseline Reconciliation and Rebuild Feasibility Audit v1.0 | GitHub: docs/stage-9/P65-RB-01-baseline-reconciliation.md | Commit `6ce5f882b7ee4167e2b37e67d4fe328d6f364bf4`; source report preserved |
| ART-P65-RB01-DB | P65-RB.01 | Baseline Reconciliation and Rebuild Feasibility Audit v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAADQ` | Revision 1; body and tables read back |
| ART-P65-RB03-GH | P65-RB.03 | Controlled Baseline Reconstruction and Continuity Plan v1.0 | GitHub: docs/stage-9/P65-RB-03-controlled-baseline-reconstruction.md | Commit `18cb10e8bb35fa6d5316ea9602205b735eae1090`; re-read SHA `9a4d27042835a740610dc47ec66ff94f71758640` |
| ART-P65-RB03-DB | P65-RB.03 | Controlled Baseline Reconstruction and Continuity Plan v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAADw` | Revision 1; body re-read and verified |
| ART-RB03-01-GH | P65-RB.03-01 | Baseline Inventory and Recovery Boundary v1.0 | GitHub: docs/stage-9/RB03-01-baseline-inventory-recovery-boundary.md | Commit `b34551b6c6ec63020b32d33099d6e83c68339e6f`; content SHA recorded on read-back |
| ART-RB03-01-DB | P65-RB.03-01 | Baseline Inventory and Recovery Boundary v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAEQ` | Revision 1; body read back |
| ART-RB03-02-GH | P65-RB.03-02 | PHP/PDO Runner Audit, Hardening, and Verification v1.0 | GitHub: docs/stage-9/RB03-02-runner-audit-hardening-verification.md | Commit `da97a2843992fa072230172b7e8be74c4c3c3b22`; read-back blob `6118f89ebb9b1eec1cef3b925890ebd426cd1b84` |
| ART-RB03-02-DB | P65-RB.03-02 | PHP/PDO Runner Audit, Hardening, and Verification v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAEw` | Revision 1; body read back |
| ART-RB03-03-SRC | P65-RB.03-03 | Reconstructed PHP Application Skeleton v1.0 | GitHub branch `feature/railway-private-php-runner-v1.2`, path `reconstruction/rb03-03/` | 16 files read back; per-file Git blob IDs in RB03-03 report |
| ART-RB03-03-DESIGN-GH | P65-RB.03-03 | Application Skeleton and Module Boundaries v1.0 | GitHub: docs/stage-9/RB03-03-application-skeleton-module-boundaries.md | Commit `4f9781d229a102835e8d2f61323ad4cf3070aa2d`; blob `2ba435e20b77f7a366a31a8d33b7f3e1f69fdedb` |
| ART-RB03-03-DESIGN-DB | P65-RB.03-03 | Application Skeleton and Module Boundaries v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAFQ` | Revision 1; body read back |
| ART-RB03-03-REPORT-GH | P65-RB.03-03 | Implementation and Verification Report v1.0 | GitHub: docs/stage-9/RB03-03-implementation-verification-report.md | Commit `2af97ee74805cfad0fd4aec580f58ba295c263aa`; blob `b85e6ffa73cf7af5f4e6b1a0d2185dae146115c2` |
| ART-RB03-03-REPORT-DB | P65-RB.03-03 | Implementation and Verification Report v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAFw` | Revision 1; body read back |
| ART-RB03-04-DESIGN-GH | P65-RB.03-04 | Domain and Database Schema Reconciliation v1.0 | GitHub: docs/stage-9/RB03-04-domain-schema-reconciliation.md | Branch feature/railway-private-php-runner-v1.2; blob 2981b59eb2ef025c3be2791f750d268ff47f1629 |
| ART-RB03-04-DESIGN-DB | P65-RB.03-04 | Domain and Database Schema Reconciliation v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAGQ | Revision 2; body read back |
| ART-RB03-04-REPORT-GH | P65-RB.03-04 | Reconciliation Verification Report v1.0 | GitHub: docs/stage-9/RB03-04-verification-report.md | Branch feature/railway-private-php-runner-v1.2; blob 570481f5d0af94999a7e334f7ad583e6adea0a59 |
| ART-RB03-04-REPORT-DB | P65-RB.03-04 | Reconciliation Verification Report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAGw | Revision 2; body read back |
| ART-RB03-05-GATE-GH | P65-RB.03-05-GATE | BP-001/WF-001 Implementation Readiness Gate v1.0 | GitHub docs/stage-9/RB03-05-wf001-readiness-gate.md | Branch feature/railway-private-php-runner-v1.2; blob 9b9800b786a2715b4d187e692b0627c2c80775e7 |
| ART-RB03-05-GATE-DB | P65-RB.03-05-GATE | BP-001/WF-001 Implementation Readiness Gate v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAHQ | Revision 1; body read back |
| ART-RB03-05-REPORT-GH | P65-RB.03-05-GATE | Readiness Verification Report v1.0 | GitHub docs/stage-9/RB03-05-readiness-verification-report.md | Branch feature/railway-private-php-runner-v1.2; blob b892c3cf4f5a3aeab9861d216e3763d80e6bfcaf |
| ART-RB03-05-REPORT-DB | P65-RB.03-05-GATE | Readiness Verification Report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAHw | Revision 1; body read back |
| ART-RB03-06-REPORT-GH | P65-RB.03-06 | Isolated Test Verification Report v1.0 | GitHub: docs/stage-9/RB03-06-isolated-test-verification-report.md | Commit `5eb4a1a07bcca63db073e9dd9751fec53eca6a4d`; report read back |
| ART-RB03-06-REPORT-DB | P65-RB.03-06 | Isolated Test Verification Report v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAJQ` | Revision 5; body read back |
| ART-RB03-06-TEST-EXT | P65-RB.03-06 | Extended request/router tests | GitHub branch `feature/railway-private-php-runner-v1.2`, path `reconstruction/rb03-03/tests/rb03_06_extended_test.php` | Commit `0890e077bed9dbdbfdd3dbde3b527f52afeb7c51`; SHA-256 `03446ac7f6ad3a09a23b3e73e7289fe1942db29f5c8f81fee3f0c2c4a555f77a` |
| ART-RB03-06-TEST-BOUNDARY | P65-RB.03-06 | Module boundary/config tests | GitHub branch `feature/railway-private-php-runner-v1.2`, path `reconstruction/rb03-03/tests/rb03_06_boundary_test.php` | Commit `19e445342a9d40a73dbc1f3716c8bcc0e35ac649`; SHA-256 `f3cfb86faf22c684d9bce3dfe3ed9fc775e7559321b06d1455d81987659ad198` |
| ART-GOV-005-GH | GOV-005 | Artifact Continuity and Recovery Control Standard v1.0 | GitHub: project-governance/artifact-continuity-recovery-standard.md | Commit `d9683f858f4beb4c9179af7108abb2cfc9b3440c`; blob `062bad13b034dad75883ebf4a8b5a3a198a57624`; content read back |
| ART-GOV-005-DB | GOV-005 | Artifact Continuity and Recovery Control Standard v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAIQ` | Revision 1; full body read back |
| ART-GOV-005-REPORT-GH | GOV-005 | Verification and Internal Acceptance Report v1.0 | GitHub: project-governance/GOV-005-verification-acceptance-report.md | Commit 63619d63e2a071681df7e190f8247675159609e9; report read back |
| ART-GOV-005-REPORT-DB | GOV-005 | Verification and Internal Acceptance Report v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAIw` | Revision 1; read-back pending |
| ART-RB03-07-PACKAGE-DB | P65-RB.03-07 | Reconstructed Baseline ZIP v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-07-baseline.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAKA; 20,415 bytes; SHA-256 e59b21e057d1d0a9c76ed5808a62f8901484fdc82211e2a2f4f6d418a33abc44 |
| ART-RB03-07-MANIFEST-GH | P65-RB.03-07 | 21-file SHA-256 Manifest v1.0 | GitHub: release-packages/RB03-07/SIMKAMA-UNBAN-RB03-07-manifest.json | Commit fa77ecaf04e679c628ed1a3c4d395010a6e881fc; blob 640feb0f52a8095cf795326c9fc6d7791d8d052f; read back |
| ART-RB03-07-MANIFEST-DB | P65-RB.03-07 | 21-file SHA-256 Manifest v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-07-manifest.json | File ID id:bGi8Yah1SZ0AAAAAAAAAKQ; 6,240 bytes; SHA-256 d75074c81745ebdc6eda8f97b4e1f3c5ad45cd65175eddd62fc08b1dc626a662 |
| ART-RB03-07-CHECKSUMS-GH | P65-RB.03-07 | Package/manifest checksums v1.0 | GitHub: release-packages/RB03-07/SIMKAMA-UNBAN-RB03-07-checksums.txt | Commit f05fc9e7ae4595faef0c703cd5d6e90b82501221; blob 30c1f404e8562392732bc000972ec7cd1b5a2fbc; read back |
| ART-RB03-07-CHECKSUMS-DB | P65-RB.03-07 | Package/manifest checksums v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-07-checksums.txt | File ID id:bGi8Yah1SZ0AAAAAAAAAKg; 203 bytes; SHA-256 07d9642d98afe8b23596b635b9a8be983972cddf073ce0457d41af6ade57fc7d |
| ART-RB03-07-CI-BUNDLE-DB | P65-RB.03-07 | GitHub Actions artifact bundle v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-07-ci-artifact-bundle.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAJw; 20,294 bytes; preserved separately from inner baseline ZIP |
| ART-RB03-07-REPORT-GH | P65-RB.03-07 | Package and Archive Verification Report v1.0 | GitHub: docs/stage-9/RB03-07-package-and-archive-verification-report.md | Commit b746f4ea90e02077944bfc0f7c775929312cdc08; report read back |
| ART-RB03-07-REPORT-DB | P65-RB.03-07 | Package and Archive Verification Report v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAKw` | Revision 1; report body read back |
| ART-RB03-08-REBUILD-GH | P65-RB.03-08 | Reproducible recovery source and build definition | GitHub: source branch feature/railway-private-php-runner-v1.2 plus RB03-07 deterministic builder/workflow on main | Source and builder are version-controlled; Actions artifacts are temporary and not treated as permanent binary archive |
| ART-RB03-08-RESTORE-BUNDLE-DB | P65-RB.03-08 | Recovered baseline payload bundle v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-08-restore-recovered-files.zip | File ID id:bGi8Yah1SZ0AAAAAAAAALQ; 18,401 bytes; Dropbox metadata read back |
| ART-RB03-08-RECEIPT-GH | P65-RB.03-08 | Machine-readable restore verification receipt v1.0 | GitHub: release-packages/RB03-08/RB03-08-restore-verification.json | Commit 51666d4c1bfac585463c07ff0460e2d17c9e367f; blob 2d6b0d95f89690243d16f258f6fa63ab3e43509b; read back |
| ART-RB03-08-RECEIPT-DB | P65-RB.03-08 | Machine-readable restore verification receipt v1.0 | Dropbox: /SIMKAMA-UNBAN-RB03-08-restore-verification.json | File ID id:bGi8Yah1SZ0AAAAAAAAALg; 8,051 bytes; metadata read back |
| ART-RB03-08-REPORT-GH | P65-RB.03-08 | Recovery and Restore Verification Report v1.0 | GitHub: docs/stage-9/RB03-08-recovery-restore-verification-report.md | Commit fb373a9cb0d0be6e823d3025d48f0519afc18445; blob 3d5e27437ec5a0ade11f631f0f12d0d2187dedd9; read back |
| ART-RB03-08-REPORT-DB | P65-RB.03-08 | Recovery and Restore Verification Report v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAALw` | Revision 1; body read back |
| ART-RB03-09-REPORT-GH | P65-RB.03-09 | Parent Acceptance Readiness Assessment v1.0 | GitHub: docs/stage-9/RB03-09-parent-acceptance-readiness-assessment.md | Commit a8076054abb2c0d7b65406408dc75027dc4f4ff5; read back |
| ART-RB03-09-REPORT-DB | P65-RB.03-09 | Parent Acceptance Readiness Assessment v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAMQ` | Revision 1; body read back |
| ART-RB03-10-REPORT-GH | P65-RB.03-10 | Historical Artifact Recovery Expansion v1.0 | GitHub: docs/stage-9/RB03-10-historical-artifact-recovery-expansion.md | Commit 3070c39bd688a4f5fa678156927806ceccb918a2; read back |
| ART-RB03-10-REPORT-DB | P65-RB.03-10 | Historical Artifact Recovery Expansion v1.0 | Dropbox Paper doc_ref `id:bGi8Yah1SZ0AAAAAAAAAMw` | Revision 1; body read back |
| ART-RB03-11-SOURCE-GH | P65-RB.03-11 | Consolidated database SQL v1.0 verified copy | GitHub reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql | Commit 198b42243bcf4c68b5b3dc4a4cf9cd5f5699db7f; blob 987b94bdf07a18ebf313663b007d5a43207c0c00; SHA-256 ae94c886c0c2285bafbf1efd802ca2ec7d633c7cc086b13b2a32df46ed368b47 |
| ART-RB03-11-MANIFEST-GH | P65-RB.03-11 | Candidate package manifest v1.0 | GitHub release-packages/RB03-11/SIMKAMA-UNBAN-RB03-11-manifest.json | Commit bf340aa90136436119b48956aa09b751fe25133c; content SHA-1 1cd07f9e3cd7057184b5d0ee47b2004174c6c1bf |
| ART-RB03-11-CHECKSUMS-GH | P65-RB.03-11 | Candidate package checksums v1.0 | GitHub release-packages/RB03-11/SIMKAMA-UNBAN-RB03-11-checksums.txt | Commit e8b5d03d05894f2330401df2f12ce679c6c6e52e; content SHA-1 3df75a4167242367934c9e46b81798ebbd806a46 |
| ART-RB03-11-PACKAGE-DB | P65-RB.03-11 | Candidate database baseline ZIP v1.0 | Dropbox /SIMKAMA-UNBAN-RB03-11-candidate-db-baseline.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAPA; 22,310 bytes; SHA-256 b52e474f166707b8a2d61f7d9259af82e8d650d877a6784468b191e28db43b27 |
| ART-RB03-11-MANIFEST-DB | P65-RB.03-11 | Candidate package manifest v1.0 | Dropbox /SIMKAMA-UNBAN-RB03-11-manifest.json | File ID id:bGi8Yah1SZ0AAAAAAAAAPQ; 3,232 bytes; SHA-256 040270783b0bfe23e07f7566092b4b595bab6059d04f7ebee752d1d34fe2a875 |
| ART-RB03-11-CHECKSUMS-DB | P65-RB.03-11 | Candidate package checksums v1.0 | Dropbox /SIMKAMA-UNBAN-RB03-11-checksums.txt | File ID id:bGi8Yah1SZ0AAAAAAAAAPg; 216 bytes; SHA-256 c14bc83e8eb434d219c28d774feeadcb12ecd79c00aef96dbd17003798261896 |
| ART-RB03-11-CI-BUNDLE-DB | P65-RB.03-11 | GitHub Actions CI artifact bundle v2 | Dropbox /SIMKAMA-UNBAN-RB03-11-ci-artifact-bundle-v2.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAPw; 23,732 bytes; SHA-256 fdc07870c1b5ac308f7f397aad5f6c59bc546255ed8f222bcfa364d35157e8a7 |
| ART-RB03-11-REPORT-GH | P65-RB.03-11 | Candidate Database Baseline Verification Report v1.0 | GitHub docs/stage-9/RB03-11-candidate-database-baseline-verification-report.md | Commit 32c540280d49953cfcf88e0de25a5796a910dc61; blob cf13c3d9a4ffa60a230d9dc9fd9e7911cc9382e5 |
| ART-RB03-11-REPORT-DB | P65-RB.03-11 | Candidate Database Baseline Verification Report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAQA | Revision 1; body read back |
| ART-RB03-11-ACTIONS | P65-RB.03-11 | Temporary GitHub Actions build artifact | Run 51568524134; artifact 17761195990; digest fdc07870c1b5ac308f7f397aad5f6c59bc546255ed8f222bcfa364d35157e8a7 | Expires 2027-03-24; not treated as permanent archive |
| ART-RB03-12-BASE-DDL-GH | P65-RB.03-12 | DATA-KMH-056 v1.0 DDL verified copy | GitHub reconstruction/rb03-12/evidence/DATA-KMH-056_v1.0_DDL_MYSQL_MARIADB.sql | Commit 04c71d8979cee8dbd729100d1a24dca4e4308ac4; SHA-256 f29aefd9bbe652a8e1ed4f137f5997dbc15edeaf17c54f9c70aee72cd1d8fedc |
| ART-RB03-12-CHECKSUM-SCRIPT-GH | P65-RB.03-12 | Checksum provenance reconciliation script | GitHub scripts/rb03_12_checksum_reconciliation.py | Commit 88d06ed67a7aa6346f757182e1eebebd12a1a82d |
| ART-RB03-12-RUNTIME-SCRIPT-GH | P65-RB.03-12 | Disposable MySQL runtime test script | GitHub reconstruction/rb03-12/tests/mysql_runtime.php | Commit 3a3c76fe5febc550052dc783c73bdcb977c02184 |
| ART-RB03-12-REPORT-GH | P65-RB.03-12 | Checksum and MySQL Runtime Verification Report v1.0 | GitHub docs/stage-9/RB03-12-checksum-and-mysql-runtime-verification-report.md | Commit bcecfdb5e105a6f42d550bee6aa4d38f5831643b |
| ART-RB03-12-SUMMARY-GH | P65-RB.03-12 | Runtime summary JSON | GitHub release-packages/RB03-12/RB03-12-runtime-summary.json | Commit e49dc9aab3be410957a3f93564831348e737015d |
| ART-RB03-12-CHECKSUM-JSON-DB | P65-RB.03-12 | Checksum provenance result JSON | Dropbox /SIMKAMA-UNBAN-RB03-12-checksum-reconciliation.json | File ID id:bGi8Yah1SZ0AAAAAAAAAQg; 1,016 bytes; content_hash verified |
| ART-RB03-12-RUNTIME-JSON-DB | P65-RB.03-12 | MySQL runtime result JSON | Dropbox /SIMKAMA-UNBAN-RB03-12-mysql-runtime-verification.json | File ID id:bGi8Yah1SZ0AAAAAAAAAQw; 7,994 bytes; content_hash verified |
| ART-RB03-12-CHECKSUM-CI-DB | P65-RB.03-12 | Checksum CI artifact bundle | Dropbox /SIMKAMA-UNBAN-RB03-12-checksum-ci-artifact.zip | File ID id:bGi8Yah1SZ0AAAAAAAAARA; 766 bytes; content_hash verified |
| ART-RB03-12-RUNTIME-CI-DB | P65-RB.03-12 | MySQL runtime CI artifact bundle | Dropbox /SIMKAMA-UNBAN-RB03-12-mysql-runtime-ci-artifact.zip | File ID id:bGi8Yah1SZ0AAAAAAAAARQ; 1,742 bytes; content_hash verified |
| ART-RB03-12-REPORT-DB | P65-RB.03-12 | Checksum and MySQL Runtime Verification Report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAARg | Revision 1; body read back |
| ART-RB03-12-ACTIONS | P65-RB.03-12 | Temporary GitHub Actions MySQL runtime artifact | Run 51570255282; artifact 17761142859; digest 9f9d9046aa2d78ff0e26106c2491f63d993afdafd9e06d060be3c40b7d52c806 | Expires 2027-03-24; not treated as permanent archive |
| ART-RB03-13-SCRIPT-GH | P65-RB.03-13 | MariaDB runtime compatibility test script | GitHub reconstruction/rb03-13/tests/mariadb_runtime.php | Commit fa112174dd424cc6f0952e7464eb2e0b4756ec66 |
| ART-RB03-13-WORKFLOW-GH | P65-RB.03-13 | MariaDB 10.11 runtime workflow | GitHub .github/workflows/rb03-13-mariadb-runtime.yml | Commit b23594267df6b1dfafdb28e72f3148b0a73d7b1a |
| ART-RB03-13-SUMMARY-GH | P65-RB.03-13 | MariaDB runtime summary JSON | GitHub release-packages/RB03-13/RB03-13-mariadb-runtime-summary.json | Commit 72825808a5111b7652c6ddc7b5298583e6b89dbf |
| ART-RB03-13-REPORT-GH | P65-RB.03-13 | MariaDB Compatibility Verification Report v1.0 | GitHub docs/stage-9/RB03-13-mariadb-compatibility-verification-report.md | Commit 383300f4c67c22b9d7f8357268e3e7783d64df8c |
| ART-RB03-13-JSON-DB | P65-RB.03-13 | MariaDB runtime verification JSON | Dropbox /SIMKAMA-UNBAN-RB03-13-mariadb-runtime-verification.json | File ID id:bGi8Yah1SZ0AAAAAAAAASA; 986 bytes; content_hash verified |
| ART-RB03-13-CI-DB | P65-RB.03-13 | MariaDB runtime CI artifact bundle | Dropbox /SIMKAMA-UNBAN-RB03-13-mariadb-runtime-ci-artifact.zip | File ID id:bGi8Yah1SZ0AAAAAAAAASQ; 676 bytes; content_hash verified |
| ART-RB03-13-REPORT-DB | P65-RB.03-13 | MariaDB Compatibility Verification Report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAASg | Revision 1; body read back |
| ART-RB03-13-ACTIONS | P65-RB.03-13 | Temporary GitHub Actions MariaDB runtime artifact | Run 51571018838; artifact 17762072339; digest d3817575d475186e4f7a9befabbf0906ea968f59380d53bb9434dd81365473dc | Expires 2027-03-24; not treated as permanent archive |
| ART-RB03-14-MIGRATION-GH | P65-RB.03-14 | FK hardening migration delta v1.0 | GitHub reconstruction/rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql | Commit d9513d1eabddf4c0fa340e8660d256a08a80a9a0; SHA-256 ed74523cfb98a437273e1ca0e9d8ff7b93ebe1d17519a8093077e83af61a1cb3 |
| ART-RB03-14-README-GH | P65-RB.03-14 | FK hardening scope and safety README | GitHub reconstruction/rb03-14/README.md | Commit 878895a7fff5c50efd079ed83f367f50bc129f66 |
| ART-RB03-14-TEST-GH | P65-RB.03-14 | Dual-engine FK hardening test script | GitHub reconstruction/rb03-14/tests/fk_hardening.php | Commit 06118b693fe613e4527cc7a82b1710300fbf6b71 |
| ART-RB03-14-WORKFLOW-GH | P65-RB.03-14 | MySQL/MariaDB dual-engine verification workflow | GitHub .github/workflows/rb03-14-fk-hardening.yml | Commit 72263dd6f5f52f12621bbe6f15c052187b3de0cb |
| ART-RB03-14-SUMMARY-GH | P65-RB.03-14 | FK hardening dual-engine summary JSON | GitHub release-packages/RB03-14/RB03-14-fk-hardening-summary.json | Commit 10220ea67389b695547de0d28277cabcbe1e20c6 |
| ART-RB03-14-REPORT-GH | P65-RB.03-14 | FK hardening dual-engine verification report v1.0 | GitHub docs/stage-9/RB03-14-fk-hardening-dual-engine-verification-report.md | Commit 9dc2db0a4ed72fe735037293de47e86aa4ac0be6 |
| ART-RB03-14-MIGRATION-DB | P65-RB.03-14 | FK hardening migration delta v1.0 | Dropbox /SIMKAMA-UNBAN-RB03-14-FK-HARDENING-DELTA.sql | File ID id:bGi8Yah1SZ0AAAAAAAAAUA; 2,246 bytes; content_hash verified |
| ART-RB03-14-README-DB | P65-RB.03-14 | FK hardening scope and safety README | Dropbox /SIMKAMA-UNBAN-RB03-14-README.md | File ID id:bGi8Yah1SZ0AAAAAAAAAUQ; 2,072 bytes; content_hash verified |
| ART-RB03-14-MYSQL-JSON-DB | P65-RB.03-14 | MySQL FK hardening verification JSON | Dropbox /SIMKAMA-UNBAN-RB03-14-mysql-verification.json | File ID id:bGi8Yah1SZ0AAAAAAAAATA; 1,334 bytes; content_hash verified |
| ART-RB03-14-MARIADB-JSON-DB | P65-RB.03-14 | MariaDB FK hardening verification JSON | Dropbox /SIMKAMA-UNBAN-RB03-14-mariadb-verification.json | File ID id:bGi8Yah1SZ0AAAAAAAAATQ; 1,352 bytes; content_hash verified |
| ART-RB03-14-MYSQL-CI-DB | P65-RB.03-14 | MySQL FK hardening CI bundle | Dropbox /SIMKAMA-UNBAN-RB03-14-mysql-ci-artifact.zip | File ID id:bGi8Yah1SZ0AAAAAAAAATg; 800 bytes; content_hash verified |
| ART-RB03-14-MARIADB-CI-DB | P65-RB.03-14 | MariaDB FK hardening CI bundle | Dropbox /SIMKAMA-UNBAN-RB03-14-mariadb-ci-artifact.zip | File ID id:bGi8Yah1SZ0AAAAAAAAATw; 818 bytes; content_hash verified |
| ART-RB03-14-REPORT-DB | P65-RB.03-14 | FK hardening dual-engine verification report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAUg | Revision 1; body read back |
| ART-RB03-14-ACTIONS | P65-RB.03-14 | Temporary GitHub Actions dual-engine artifacts | Run 51571841275; MySQL artifact 17762311571; MariaDB artifact 17762168230 | Expires 2027-03-24; not treated as permanent archive |
| ART-RB03-15-MIGRATION-GH | P65-RB.03-15 | Identity/CMS migration candidate v1.0 | GitHub reconstruction/rb03-15/migrations/RB03-15-IDENTITY-CMS-DELTA.sql | Blob 1286feb92998a5523f8ffe74fa3ebbe2a12baf1f; SHA-256 698fa373502174218cfffb8bb03f7dac677bef8ce024cbcb697ea6324f75517c |
| ART-RB03-15-PREFLIGHT-GH | P65-RB.03-15 | Read-only username uniqueness preflight | GitHub reconstruction/rb03-15/migrations/RB03-15-USERNAME-PREFLIGHT.sql | Blob 22bf627a5c2560a6d85fa76ae52b24248918fac9; SHA-256 b6faf10dd66bdc4095ded201f0f1dc0b94ecfed86f6460b9234743cd863bf7ec |
| ART-RB03-15-USERNAME-GH | P65-RB.03-15 | Username canonicalization policy | GitHub reconstruction/rb03-15/src/Domain/Identity/UsernamePolicy.php | Blob f21caa7a4c38f1814ad6b900eff5551fc72ba430 |
| ART-RB03-15-REFERENCE-GH | P65-RB.03-15 | Polymorphic reference guard | GitHub reconstruction/rb03-15/src/Domain/Reference/PolymorphicReferenceGuard.php | Blob 4011b2d881e799448f34d6a4043ee5478cc484e4 |
| ART-RB03-15-NAVIGATION-GH | P65-RB.03-15 | CMS navigation target policy | GitHub reconstruction/rb03-15/src/Domain/Content/CmsNavigationTargetPolicy.php | Blob e37b91778f1f4c9be051cfa307a78aca14850e11; SHA-256 a5d6a9122871d628c7899130022cd8be4ac78f22f174f61f2b4400aa034b051d |
| ART-RB03-15-TEST-GH | P65-RB.03-15 | Identity/CMS dual-engine test harness | GitHub reconstruction/rb03-15/tests/identity_cms.php | Blob eb43af2d5bad82a41d46b21adfb7b24f8d39bc62 |
| ART-RB03-15-WORKFLOW-GH | P65-RB.03-15 | MySQL/MariaDB identity and CMS workflow | GitHub .github/workflows/rb03-15-identity-cms.yml | Commit 568675de1446f049393de97cad8ecf91a5d5c43f |
| ART-RB03-15-README-GH | P65-RB.03-15 | Identity/CMS remediation README | GitHub reconstruction/rb03-15/README.md | Blob 331f3075c3c1876934b6b0a6f50a488de2565b8b |
| ART-RB03-15-MANIFEST-GH | P65-RB.03-15 | Independent SHA-256 integrity manifest and runtime summary | GitHub release-packages/RB03-15/RB03-15-integrity-manifest.json | Blob c9c60461b40d63882640b55edc976ee29dca1e06 |
| ART-RB03-15-REPORT-GH | P65-RB.03-15 | Identity/CMS/checksum verification report v1.0 | GitHub docs/stage-9/RB03-15-identity-cms-checksum-verification-report.md | Blob 301faa207daa0ffc169cf66819b164b65aa7e6e0 |
| ART-RB03-15-REPORT-DB | P65-RB.03-15 | Identity/CMS/checksum verification report v1.0 | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAXA | Revision 1; body read back |
| ART-RB03-15-SOURCE-DB | P65-RB.03-15 | Source archive with SQL, PHP and README snapshots | Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAXg | Revision 1; 7 source artifacts read back |
| ART-RB03-15-MANIFEST-DB | P65-RB.03-15 | Independent SHA-256 integrity manifest JSON | Dropbox /SIMKAMA-UNBAN-RB03-15-independent-integrity-manifest.json | File ID id:bGi8Yah1SZ0AAAAAAAAAYA; 1,542 bytes |
| ART-RB03-15-MYSQL-JSON-DB | P65-RB.03-15 | MySQL 8.0.46 runtime verification JSON v2 | Dropbox /SIMKAMA-UNBAN-RB03-15-mysql-verification-v2.json | File ID id:bGi8Yah1SZ0AAAAAAAAAWA; 2,357 bytes |
| ART-RB03-15-MARIADB-JSON-DB | P65-RB.03-15 | MariaDB 10.11.20 runtime verification JSON v2 | Dropbox /SIMKAMA-UNBAN-RB03-15-mariadb-verification-v2.json | File ID id:bGi8Yah1SZ0AAAAAAAAAWQ; 2,375 bytes |
| ART-RB03-15-MYSQL-CI-DB | P65-RB.03-15 | MySQL CI verification ZIP v2 | Dropbox /SIMKAMA-UNBAN-RB03-15-mysql-ci-artifact-v2.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAWg; 1,283 bytes |
| ART-RB03-15-MARIADB-CI-DB | P65-RB.03-15 | MariaDB CI verification ZIP v2 | Dropbox /SIMKAMA-UNBAN-RB03-15-mariadb-ci-artifact-v2.zip | File ID id:bGi8Yah1SZ0AAAAAAAAAWw; 1,300 bytes |
| ART-RB03-15-ACTIONS | P65-RB.03-15 | Temporary GitHub Actions dual-engine artifacts | Run 51573998784; MySQL 17763036443; MariaDB 17763272734 | Expires 2027-03-24; Dropbox ZIP copies are canonical archive evidence |

| ART-RB03-16-MIGRATION-GH | P65-RB.03-16 | IAM security migration delta | GitHub reconstruction/rb03-16/migrations/RB03-16-IAM-SECURITY-DELTA.sql | Blob 2d904c9d790e7fc40a786bac51206c7c18933bf4 |
| ART-RB03-16-USERNAME-GH | P65-RB.03-16 | Username canonicalizer | GitHub reconstruction/rb03-16/src/UsernameCanonicalizer.php | Blob facc823f74a14ba989e54c153ad5cca16c7023f6 |
| ART-RB03-16-EXCEPTIONS-GH | P65-RB.03-16 | Security exceptions | GitHub reconstruction/rb03-16/src/Exceptions.php | Blob 09e81acbebed192c8a771b0b788598087cae362b |
| ART-RB03-16-AUDIT-GH | P65-RB.03-16 | Audit logger | GitHub reconstruction/rb03-16/src/AuditLogger.php | Blob b9fd5cc7e330575da255163aacfa8b527617211e |
| ART-RB03-16-THROTTLE-GH | P65-RB.03-16 | Identity/IP login throttle | GitHub reconstruction/rb03-16/src/LoginThrottle.php | Blob 294b1e69fb4776c95f9fd27c59527a0bdfbe2f5e |
| ART-RB03-16-SESSION-GH | P65-RB.03-16 | Server-side session and CSRF manager | GitHub reconstruction/rb03-16/src/SessionManager.php | Blob 0df6d6b3d0c6bfd4a67a26bc0f4cce96ec1ffbbb |
| ART-RB03-16-AUTH-GH | P65-RB.03-16 | Authentication service | GitHub reconstruction/rb03-16/src/AuthenticationService.php | Blob d0906592cb4b4a87483179996613a80298ca50c0 |
| ART-RB03-16-RBAC-GH | P65-RB.03-16 | Exact permission/scope and SoD service | GitHub reconstruction/rb03-16/src/AuthorizationService.php | Blob d782300c24ddada0d4adff72f106616783d0d48b |
| ART-RB03-16-COOKIE-GH | P65-RB.03-16 | HTTPS secure cookie helper | GitHub reconstruction/rb03-16/src/SecureCookie.php | Blob 80c79ec6d3bed5178825383770b3d03799ac6f96 |
| ART-RB03-16-TEST-GH | P65-RB.03-16 | IAM integration test harness | GitHub reconstruction/rb03-16/tests/iam_security.php | Blob 10688a375bde07aca49adaa5e1564298989088c6 |
| ART-RB03-16-README-GH | P65-RB.03-16 | Integration and security contract | GitHub reconstruction/rb03-16/README.md | Blob 3b900484e5a065cf1b661112eed9ab513fe6bd23 |
| ART-RB03-16-WORKFLOW-GH | P65-RB.03-16 | MySQL/MariaDB verification workflow | GitHub .github/workflows/rb03-16-iam-security.yml | Blob b2f442295735cc00c8698fe8199a6f1971e09972 |
| ART-RB03-16-MANIFEST-GH | P65-RB.03-16 | Independent integrity manifest | GitHub release-packages/RB03-16/RB03-16-integrity-manifest.json | Commit 91b84137d0bca108b70b11d6561eaf86a8dc7cdd; SHA-256 805b241e30f8aaf1397b924d45525ed89df0b649b6b78ce306b832444ac6dad6 |
| ART-RB03-16-REPORT-GH | P65-RB.03-16 | Verification and acceptance report | GitHub docs/stage-9/RB03-16-iam-security-verification-report.md | Blob 15bf6f6a53fe83fefc607525cf63f1d70f50448f |
| ART-RB03-17-SQL-GH | P65-RB.03-17 | Consolidated reconstructed SQL candidate v1.0.0 | GitHub reconstruction/rb03-17/source/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0.sql | Blob 499f4e30bc1dc684dad6d047510e4500c17d6c2a; SHA-256 d1d250cd68e0ef0c7687d404d64c6ec2f4e8381341e5e97ac1178497fa7c496f |
| ART-RB03-17-TEST-GH | P65-RB.03-17 | Dual-engine clean-import verifier | GitHub reconstruction/rb03-17/tests/baseline_verification.php | Blob fe747c61414057c2f7a104a098b21eeaef8e337b |
| ART-RB03-17-WORKFLOW-GH | P65-RB.03-17 | MySQL/MariaDB CI workflow | GitHub .github/workflows/rb03-17-consolidated-baseline.yml | Blob 53dc180fb352276ed07bb4cdfc951e15fdbbdaaa |
| ART-RB03-17-MANIFEST-GH | P65-RB.03-17 | Provenance and integrity manifest | GitHub release-packages/RB03-17/SIMKAMA-DB-CANDIDATE-RB03-17-v1.0.0-manifest.json | Blob 2d4d6ca06be7af9207934cb73c315be4b0adca36 |
| ART-RB03-17-REPORT-GH | P65-RB.03-17 | Verification and acceptance report | GitHub docs/stage-9/RB03-17-consolidated-baseline-verification-report.md | Blob 34ca41a453c443b6a3b025cd72051463ca19fb4b |
| ART-RB03-18-MIGRATION-GH | P65-RB.03-18 | BP001 request/version migration | GitHub reconstruction/rb03-18/migrations/RB03-18-BP001-REQUEST-DELTA.sql | Blob 48e955cef3c9a2efd0cd11a8ab15fd544be75c5f; SHA-256 f8a4a557f9fc224f5f6a2c4822ca91c5ce833caae371d48a98cc03c8a591e7da |
| ART-RB03-18-SERVICE-GH | P65-RB.03-18 | StudentDataRequestService | GitHub reconstruction/rb03-18/src/StudentDataRequestService.php | Blob 16134874e25ade04d2f01a9f950cffe060476e01; SHA-256 3ac9e53df1003fa36ce3828a6b2cc4c3acc17a2ed8de1ec04f02a77c925c6817 |
| ART-RB03-18-TEST-GH | P65-RB.03-18 | BP001 integration test harness | GitHub reconstruction/rb03-18/tests/bp001_workflow.php | Blob 9dfe159df8823a3a985dbc20103ac8c62ad98573; SHA-256 dd7f9411daaf17cf38e22365e96665e408407a9394ce91a12a35d58f2d6e0cf3 |
| ART-RB03-18-WORKFLOW-GH | P65-RB.03-18 | Dual-engine CI workflow | GitHub .github/workflows/rb03-18-bp001-workflow.yml | Blob 7058b9ed83093ebca01251a6138fa7719532da25 |
| ART-RB03-18-README-GH | P65-RB.03-18 | Integration scope and safety boundaries | GitHub reconstruction/rb03-18/README.md | Blob b48c491575b74385ebd644498a0e67ef4f35dd1e |
| ART-RB03-18-MANIFEST-GH | P65-RB.03-18 | Integrity and evidence manifest | GitHub release-packages/RB03-18/P65-RB03-18-BP001-vertical-slice-manifest.json | Blob 0a40c2ef65b19a02371d66b612458f7408a74445 |
| ART-RB03-18-REPORT-GH | P65-RB.03-18 | Verification and acceptance report | GitHub docs/stage-9/RB03-18-BP001-vertical-slice-verification-report.md | Blob 49a0be69a87c7a86d67aec6cfe20286f1a277fa8 |
| ART-RB03-18-DB-SUPPLEMENT | P65-RB.03-18 | Full 17-item artifact register supplement | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAjA | Revision 1; all GitHub/Dropbox artifacts and evidence identified |
| ART-RB03-19-REQUEST-GH | P65-RB.03-19 | HTTP request parser | GitHub reconstruction/rb03-19/src/HttpRequest.php | Blob 89ed1ce3dc99586f29d941b2f67863a8773ca0c5 |
| ART-RB03-19-RESPONSE-GH | P65-RB.03-19 | JSON response helper | GitHub reconstruction/rb03-19/src/HttpResponse.php | Blob 6ac32013ac612eb7d99e28c9261db0abd944b63c |
| ART-RB03-19-CONTROLLER-GH | P65-RB.03-19 | BP001 HTTP controller and PDO composition | GitHub reconstruction/rb03-19/src/Bp001HttpController.php | Blob 16219c25cb101cc0c0fef0af3661a52bedeaea07 |
| ART-RB03-19-TEST-GH | P65-RB.03-19 | HTTP controller test harness | GitHub reconstruction/rb03-19/tests/http_controller.php | Blob 706af6af7d20e2306fad9f8d5eda7f4acaa040c7 |
| ART-RB03-19-ENTRY-GH | P65-RB.03-19 | Fail-closed public entry point | GitHub reconstruction/rb03-19/public/index.php | Blob 74030a688a5b33c0cbb065deededf2767df69a30 |
| ART-RB03-19-CI-GH | P65-RB.03-19 | PHP 8.4 HTTP boundary CI | GitHub .github/workflows/rb03-19-http-boundary.yml | Blob 16f2db04b15bf195dce96aa78f766f1916a53a90 |
| ART-RB03-19-README-GH | P65-RB.03-19 | Integration scope and safety boundaries | GitHub reconstruction/rb03-19/README.md | Blob 41be72962df8489285166b51fd603fe3f05d040e |
| ART-RB03-19-JSON-GH | P65-RB.03-19 | Runtime verification JSON | GitHub release-packages/RB03-19/RB03-19-http-verification.json | Blob 6e7d4db9325c885a5c5fc0a9356e788c4b171e7c |
| ART-RB03-19-SHA-GH | P65-RB.03-19 | Source SHA-256 list | GitHub release-packages/RB03-19/RB03-19-source-sha256.txt | Blob 3f91028df448da7f6685fc22144229eaacadf26d |
| ART-RB03-19-REPORT-GH | P65-RB.03-19 | Verification and acceptance report | GitHub docs/stage-9/RB03-19-http-application-integration-verification-report.md | Blob d49d6dff6ba72dcaf94d30249e3640182a6c6468 |
| ART-RB03-19-DESIGN-DB | P65-RB.03-19 | HTTP integration design | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAjg | Revision 1 |
| ART-RB03-19-SOURCE-DB | P65-RB.03-19 | Full source/evidence snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAkA | Revision 3 |
| ART-RB03-19-REPORT-DB | P65-RB.03-19 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAkg | Revision 2 |
| ART-RB03-19-SUPPLEMENT-DB | P65-RB.03-19 | Full artifact register supplement | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAlA | Revision 1 |
| ART-RB03-20-CONTROLLER-GH | P65-RB.03-20 | Authentication/session HTTP controller | GitHub reconstruction/rb03-20/src/AuthHttpController.php | Blob 2b5c89f0dc9bd1408f16890d6c8d3561faa936e2 |
| ART-RB03-20-TEST-GH | P65-RB.03-20 | Login/logout HTTP test harness | GitHub reconstruction/rb03-20/tests/auth_http.php | Blob b4e93a6b08c276e82e260c8d5586e8977908b2bc |
| ART-RB03-20-WORKFLOW-GH | P65-RB.03-20 | PHP 8.4 auth/session CI | GitHub .github/workflows/rb03-20-auth-http.yml | Blob cc821e99971b228c34847669bd5df8e3dd30227a |
| ART-RB03-20-README-GH | P65-RB.03-20 | Integration scope and security boundaries | GitHub reconstruction/rb03-20/README.md | Blob b29c5a8d78779045ce6591d8f112309d24517514 |
| ART-RB03-20-ENTRY-GH | P65-RB.03-20 | Shared auth/BP001 public entry point | GitHub reconstruction/rb03-19/public/index.php | Blob 8918be3470f1c521aae10e5b26425bf0adb16b67 |
| ART-RB03-20-JSON-GH | P65-RB.03-20 | Runtime verification JSON | GitHub release-packages/RB03-20/RB03-20-auth-verification.json | Blob 9cd4cc4df77525133dc4b64a380fbc282d33813b |
| ART-RB03-20-SHA-GH | P65-RB.03-20 | Source SHA-256 list | GitHub release-packages/RB03-20/RB03-20-source-sha256.txt | Blob d61dd51f4d01e78f225df1a40926be301f3de767 |
| ART-RB03-20-REPORT-GH | P65-RB.03-20 | Verification and acceptance report | GitHub docs/stage-9/RB03-20-authentication-session-http-verification-report.md | Commit 0ab5dc893865f310cabf0c612e72431257ba9bdc |
| ART-RB03-20-DESIGN-DB | P65-RB.03-20 | Authentication/session endpoint design | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAmA | Revision 1 |
| ART-RB03-20-SOURCE-DB | P65-RB.03-20 | Full source/evidence snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAmg | Revision 4 |
| ART-RB03-20-REPORT-DB | P65-RB.03-20 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAnA | Revision 2 |
| ART-RB03-20-SUPPLEMENT-DB | P65-RB.03-20 | Full artifact register supplement | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAng | Revision 1 |
| ART-RB03-21-MIGRATION-GH | P65-RB.03-21 | User/student binding schema delta | GitHub reconstruction/rb03-21/migrations/RB03-21-USER-STUDENT-BINDING-DELTA.sql | Blob 2d8d1f50771c386ca6926a22b66e97234e6c2b39 |
| ART-RB03-21-RESOLVER-GH | P65-RB.03-21 | Verified binding resolver | GitHub reconstruction/rb03-21/src/StudentBindingResolver.php | Blob dfc1ae69d79e2f78062f8c8c13a14813c08ff97e |
| ART-RB03-21-MANAGER-GH | P65-RB.03-21 | Transactional binding lifecycle manager | GitHub reconstruction/rb03-21/src/StudentBindingManager.php | Blob 537b1ab0aa3aa39210a3d5f85767abd7b48c2e19 |
| ART-RB03-21-FACADE-GH | P65-RB.03-21 | Self-service request facade | GitHub reconstruction/rb03-21/src/StudentSelfServiceRequestFacade.php | Blob 4b357c5ab5e090b1862e1f44579175326d2f5c94 |
| ART-RB03-21-TEST-GH | P65-RB.03-21 | Dual-engine binding integration tests | GitHub reconstruction/rb03-21/tests/identity_binding.php | Blob a56fc36d5cb872b8ad3fd0e126b55a56f999192c |
| ART-RB03-21-WORKFLOW-GH | P65-RB.03-21 | MySQL/MariaDB CI workflow | GitHub .github/workflows/rb03-21-identity-binding.yml | Blob 7b8bd3dbf0ba69ac9414f49468840531feca4a5b |
| ART-RB03-21-README-GH | P65-RB.03-21 | Scope and safety README | GitHub reconstruction/rb03-21/README.md | Blob 409b043d565e97d8fae1e10ce42b451a738873af |
| ART-RB03-21-JSON-GH | P65-RB.03-21 | Dual-engine verification JSON | GitHub release-packages/RB03-21/RB03-21-dual-engine-verification.json | Blob 03b7be2733a2275965070d9f466fc7ef720b9859 |
| ART-RB03-21-SHA-GH | P65-RB.03-21 | Source SHA-256 list | GitHub release-packages/RB03-21/RB03-21-source-sha256.txt | Blob 60521f529b20f749a8af935535a8acfe8c8190e7 |
| ART-RB03-21-REPORT-GH | P65-RB.03-21 | Verification and acceptance report | GitHub docs/stage-9/RB03-21-student-identity-binding-verification-report.md | Commit 7daab909ba57c1f54626aba9be9733aadc6d316e |
| ART-RB03-21-DESIGN-DB | P65-RB.03-21 | Identity binding design | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAoA | Revision 1 |
| ART-RB03-21-SOURCE-DB | P65-RB.03-21 | Full source/evidence snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAog | Revision 3 |
| ART-RB03-21-REPORT-DB | P65-RB.03-21 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAApA | Revision 1 |
| ART-RB03-21-SUPPLEMENT-DB | P65-RB.03-21 | Full artifact register supplement | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAApg | Revision 1 |
| ART-RB03-22-DESIGN-GH | P65-RB.03-22 | Binding HTTP API integration design | GitHub docs/stage-9/RB03-22-binding-http-api-integration-design.md | Archived in main |
| ART-RB03-22-CONTROLLER-GH | P65-RB.03-22 | BindingHttpController | GitHub reconstruction/rb03-22/src/BindingHttpController.php | SHA-256 6e71f3cfd38b7b7885b1100062fcf283aaaee40891e8f75f81e7309041f34009 |
| ART-RB03-22-TEST-GH | P65-RB.03-22 | Synthetic HTTP contract tests | GitHub reconstruction/rb03-22/tests/binding_http.php | SHA-256 d8a565a5e89e9ad47dd835f65023bcdade051541606a3f753a388db79190e6ce |
| ART-RB03-22-WORKFLOW-GH | P65-RB.03-22 | Dual-engine CI workflow | GitHub .github/workflows/rb03-22-binding-api.yml | Archived in main |
| ART-RB03-22-README-GH | P65-RB.03-22 | Scope and safety README | GitHub reconstruction/rb03-22/README.md | Archived in main |
| ART-RB03-22-ENTRY-GH | P65-RB.03-22 | Shared public entry point integration | GitHub reconstruction/rb03-19/public/index.php | SHA-256 9c10005af352473d3f065dc720ef59955afdb459b59c9e195350d3ac53e8c32e |
| ART-RB03-22-JSON-GH | P65-RB.03-22 | Dual-engine HTTP verification JSON | GitHub release-packages/RB03-22/RB03-22-dual-engine-http-verification.json | Archived in main |
| ART-RB03-22-SHA-GH | P65-RB.03-22 | Source SHA-256 evidence | GitHub release-packages/RB03-22/RB03-22-source-sha256.txt | Archived in main |
| ART-RB03-22-REPORT-GH | P65-RB.03-22 | Verification and acceptance report | GitHub docs/stage-9/RB03-22-binding-http-api-verification-report.md | Commit 03d4161309b00b646f964d46449ec4cea4b8403b |
| ART-RB03-22-ARTIFACT-REGISTER-GH | P65-RB.03-22 | Full artifact register supplement | GitHub docs/stage-9/RB03-22-artifact-register.md | Commit 7dc236eb73f07a3a619b2e1938b4b541f19e6829 |
| ART-RB03-22-DESIGN-DB | P65-RB.03-22 | Design specification | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAqA | Revision 1 |
| ART-RB03-22-SOURCE-DB | P65-RB.03-22 | Full source/evidence snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAqg | Revision 2 |
| ART-RB03-22-REPORT-DB | P65-RB.03-22 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAArA | Revision 1 |
| ART-RB03-22-ARTIFACT-REGISTER-DB | P65-RB.03-22 | Full artifact register supplement | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAsA | Revision 2 |
| ART-GOV-CR-009-GH | GOV-CR-009 | Correction verification report | GitHub docs/stage-9/GOV-CR-009-RB03-22-stale-metadata-correction-report.md | Commit ceb5cfb50b591ae5c370ca34e622d577153aea0d |
| ART-GOV-CR-009-DB | GOV-CR-009 | Correction verification report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAtA | Revision 1; read-back verified |
| ART-RB03-22-CI-MYSQL | P65-RB.03-22 | Temporary MySQL CI artifact | GitHub Actions run 51597802253 artifact 17772218034 | ZIP SHA-256 3ed5b82cd8bfd53cced67717cedd28f5f974d16793dd02d5c6c218fcaa255bd2; expires 2027-03-25 |
| ART-RB03-22-CI-MARIADB | P65-RB.03-22 | Temporary MariaDB CI artifact | GitHub Actions run 51597802253 artifact 17772742555 | ZIP SHA-256 d71db1f5441f47d040809fbcf2636a80c7d37b9152e422fc678df6a1cdd755df; expires 2027-03-25 |
| ART-RB03-18-DESIGN-DB | P65-RB.03-18 | Vertical slice design | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAfg | Revision 3 |
| ART-RB03-18-SOURCE-DB | P65-RB.03-18 | Full source snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAgA | Revision 6 |
| ART-RB03-18-REPORT-DB | P65-RB.03-18 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAiA | Revision 1 |
| ART-RB03-18-MANIFEST-DB | P65-RB.03-18 | Integrity manifest | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAig | Revision 1 |
| ART-RB03-18-MYSQL-ZIP | P65-RB.03-18 | MySQL CI evidence ZIP | Dropbox id:bGi8Yah1SZ0AAAAAAAAAgg | 1,417 bytes; SHA-256 ba283d56f5f82320c40d7c621b466463a99e71a81703bce16069a82d4df9bfd8 |
| ART-RB03-18-MARIADB-ZIP | P65-RB.03-18 | MariaDB CI evidence ZIP | Dropbox id:bGi8Yah1SZ0AAAAAAAAAgw | 1,441 bytes; SHA-256 263659ae0db1309db2a810f0ffe2455f6fb88d9744f9b09265e778c243bbd081 |
| ART-RB03-18-MYSQL-JSON | P65-RB.03-18 | MySQL runtime JSON | Dropbox id:bGi8Yah1SZ0AAAAAAAAAhA | SHA-256 609fcf8bf50a44bec97e8c1af308fc99380e1c87279330763276ba143601b0c2 |
| ART-RB03-18-MARIADB-JSON | P65-RB.03-18 | MariaDB runtime JSON | Dropbox id:bGi8Yah1SZ0AAAAAAAAAhQ | SHA-256 7b5706780c3cf820116dc9a104bc139ab961aeebac9801521ce6c04cde1bef86 |
| ART-RB03-18-MYSQL-SHA | P65-RB.03-18 | MySQL source checksum list | Dropbox id:bGi8Yah1SZ0AAAAAAAAAhg | SHA-256 756849ca5e74042b02e6aa14f9e69024562055dbc8f0ec923e75bbfeecc0144e |
| ART-RB03-18-MARIADB-SHA | P65-RB.03-18 | MariaDB source checksum list | Dropbox id:bGi8Yah1SZ0AAAAAAAAAhw | SHA-256 756849ca5e74042b02e6aa14f9e69024562055dbc8f0ec923e75bbfeecc0144e |
| ART-RB03-17-DESIGN-DB | P65-RB.03-17 | Candidate design | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAbg | Revision 1 |
| ART-RB03-17-SOURCE-DB | P65-RB.03-17 | Complete source snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAcA | Revision 3 |
| ART-RB03-17-REPORT-DB | P65-RB.03-17 | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAeg | Revision 1 |
| ART-RB03-17-MANIFEST-DB | P65-RB.03-17 | Integrity manifest | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAfA | Revision 1 |
| ART-RB03-17-EVIDENCE-MYSQL-ZIP | P65-RB.03-17 | MySQL CI evidence ZIP | Dropbox id:bGi8Yah1SZ0AAAAAAAAAdA | 1,322 bytes; SHA-256 30ba7ea1b8834ca39c057643fd2d19e5218e8e99069d64bc9e369e3e2a09739a |
| ART-RB03-17-EVIDENCE-MARIADB-ZIP | P65-RB.03-17 | MariaDB CI evidence ZIP | Dropbox id:bGi8Yah1SZ0AAAAAAAAAdQ | 1,343 bytes; SHA-256 85a3f3a6d56ce213745382139425586a95213536dba16142ecd66ad61ec62f73 |
| ART-RB03-17-JSON-MYSQL | P65-RB.03-17 | MySQL runtime JSON | Dropbox id:bGi8Yah1SZ0AAAAAAAAAdg | SHA-256 51cf1100c407bda23ccbc2b8502705b4a2e2a0ca5ec1cff9a42672c7871fbdcf |
| ART-RB03-17-JSON-MARIADB | P65-RB.03-17 | MariaDB runtime JSON | Dropbox id:bGi8Yah1SZ0AAAAAAAAAdw | SHA-256 ddc170d6e5877a822941b9c5472833418d884a9b7287005aeaacebd70a2ff965 |
GitHub is the version-controlled source for project code and Markdown specifications. Dropbox is the document/archive and backup location.

| ART-RB03-24-HTACCESS-GH | P65-RB.03-24 | Apache public-root .htaccess | GitHub reconstruction/rb03-19/public/.htaccess; blob b4fc772172baf3c460380848e01ca49a90c62ccd | Dropbox Paper source snapshot id:bGi8Yah1SZ0AAAAAAAAAxA rev4; read back |
| ART-RB03-24-TEST-GH | P65-RB.03-24 | Apache front-controller smoke test | GitHub reconstruction/rb03-24/tests/apache_front_controller.sh; blob 7452cacee7c755c24d8c52f8bea8bd0b4a1aabc3 | Dropbox Paper source snapshot id:bGi8Yah1SZ0AAAAAAAAAxA rev4; read back |
| ART-RB03-24-CI-GH | P65-RB.03-24 | Apache/PHP 8.4 CI workflow | GitHub .github/workflows/rb03-24-apache-public-root.yml; blob ead6f1885dfcbae40b7fc854ee28dea7f5fa0d7d | Dropbox Paper source snapshot id:bGi8Yah1SZ0AAAAAAAAAxA rev4; read back |
| ART-RB03-24-DESIGN-GH | P65-RB.03-24 | Apache public-root design | GitHub docs/stage-9/RB03-24-apache-public-root-hardening.md; blob 6528693b8ad490a148fa681a5e7840198b6454c6 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAzA rev2; read back |
| ART-RB03-24-REPORT-GH | P65-RB.03-24 | Apache public-root verification report | GitHub docs/stage-9/RB03-24-apache-public-root-verification-report.md; commit 6d61152de07d778daa0878af2e5d1929adc1617a | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAxg rev5; read back |
| ART-RB03-24-ARTIFACT-REGISTER-GH | P65-RB.03-24 | Artifact register | GitHub docs/stage-9/RB03-24-artifact-register.md | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAyA rev7; read back |
| ART-RB03-24-WORK-REGISTER-GH | P65-RB.03-24 | Work and acceptance register | GitHub docs/stage-9/RB03-24-work-acceptance-register.md | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAyg rev4; read back |
| ART-RB03-24-MANIFEST-GH | P65-RB.03-24 | SHA-256 integrity manifest MAN-RB03-24-003 v1.2 | GitHub release-packages/RB03-24/RB03-24-integrity-manifest-v1.2.json; blob 77080b44806e92466ddc2b241e7f93ec6801b887; SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA0g rev1; 5/5 files verified |
| ART-RB03-24-CR-GH | P65-RB.03-24 | GOV-CR-011 | GitHub project-governance/change-requests/GOV-CR-011.md; commit 7beb03a99c6ab9532485e000f3ab18e7fd67228b | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAwg rev3; read back |
| ART-RB03-25-DESIGN-GH | P65-RB.03-25 | InfinityFree compatibility audit | GitHub docs/stage-9/RB03-25-infinityfree-hosting-compatibility-audit.md; blob d484c2496c1a28e4475ff0e5835f94573a9f1a52 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA1A rev1 |
| ART-RB03-25-CR-GH | P65-RB.03-25 | GOV-CR-012 | GitHub project-governance/change-requests/GOV-CR-012.md; blob 26aa17ff3470290dd4a7bb98dd9ffc65dc99ae5e | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA1g rev1 |
| ART-RB03-25-REPORT-GH | P65-RB.03-25 | Verification and acceptance report | GitHub docs/stage-9/RB03-25-infinityfree-hosting-verification-report.md; blob 2369464315d0dfde1c8dbbf9cb2926eb9009a5c3 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA2A rev1 |
| ART-RB03-25-REGISTER-GH | P65-RB.03-25 | Artifact register | GitHub docs/stage-9/RB03-25-artifact-register.md; blob 2764f7905d1e24281ea90f440ae640583922d061 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA2g rev1 |
| ART-RB03-25-WORK-REGISTER-GH | P65-RB.03-25 | Work and acceptance register | GitHub docs/stage-9/RB03-25-work-acceptance-register.md; blob 685f034f100bf1d8859283ebe78f4653c529e516 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA3A rev1 |

## 3.1 Supplemental Artifact Register — RB03-27 through RB03-32 and GOV-007

The primary Artifact Register has reached its practical row capacity. The following append-only supplemental register records permanent report locations and Git blob identities:
- GitHub: docs/stage-9/RB03-27-32-artifact-register-supplement.md (blob bb20fbcc8d4321af434642092383f20157ae4142).
- Dropbox Paper: id:bGi8Yah1SZ0AAAAAAAABAg, revision 2.
- GOV-CR-020: project-governance/change-requests/GOV-CR-020.md (blob 6112a9889ce9f6e1fa355dfaab39dad8be191bc6); Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA_g, revision 1.
- GOV-007 reconciliation report: docs/governance/GOV-007-MPR-reconciliation-report.md (blob ba6f7d8ab38df8a1d6bbc6e6f21c22533ed22639); Dropbox Paper id:bGi8Yah1SZ0AAAAAAAABAA, revision 1.
- RB03-27 through RB03-32 GitHub and Dropbox report references are listed in the linked supplemental artifact register.

- GOV-009 decision artifact: GitHub `docs/governance/GOV-009-cms-next-work-scope-dependency-review.md` (main commit `e47e931d5da5bf8c9d740d0bd9835a2e67a6b4d0`); Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABKQ` revision 4; report and G1–G8 scope read back.

- CMS-005 specification: `docs/cms/CMS-005-admin-workspace-ui-foundation.md`; implementation `reconstruction/cms-005/`; runtime UI `admin.html`, `assets/admin.css`, `assets/admin.js`; final report `docs/cms/CMS-005-final-acceptance-report.md`.
- CMS-005 canonical reconciled Dropbox source snapshot: Paper `id:bGi8Yah1SZ0AAAAAAAABgw` revision 1; exact accepted main commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`; 18-file Git blob manifest and source read back. Earlier snapshot `id:bGi8Yah1SZ0AAAAAAAABLQ` is retained as historical.
- CMS-005 Dropbox final acceptance report: Paper `id:bGi8Yah1SZ0AAAAAAAABOQ`; canonical report and AC-10 PASS read back.
- CMS-005 CI evidence: run `51697364243` SUCCESS (HTTP 19/19, MySQL 25/25, Chromium 22/22, package PASS); final browser-preservation run `51698219952` SUCCESS (HTTP 19/19, MySQL 25/25, Chromium 24/24, package PASS); CMS-003/CMS-004 regressions SUCCESS.
- CMS-005 post-merge package artifact `17814360796`, 103,635 bytes, SHA-256 `233813a7c73ee2edc74bc42f031864b573110eab1935a1e149cd9fb811501dd5`; inner ZIP SHA-256 `2a1ced1d2b93526d809ee735188e0a984b20e96f841b1f0f09709be89639ce13`; 61/61 manifest checksums PASS; forbidden fixtures 0.

- GOV-010 post-CMS-005 scope/dependency review: GitHub `docs/governance/GOV-010-post-cms005-next-work-scope-review.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABPQ` revision 1; 10/10 criteria PASS; no application code or production resource changed.

| ART-CMS-006-GH | CMS-006 | CMS-006 specification, implementation, tests and final acceptance report | GitHub: `docs/cms/CMS-006-news-announcements-specification.md`, `reconstruction/cms-006/`, `docs/cms/CMS-006-final-acceptance-report.md` | Source commit `17285e1c7cd6986ccffd5c3d116e3325b64267d6`; final report and MPR read back |
| ART-CMS-006-DB-S1 | CMS-006 | CMS-006 source snapshot part 1 | Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABQQ` | Revision 1; spec, migration, public controller and tests read back |
| ART-CMS-006-DB-S2 | CMS-006 | CMS-006 source snapshot part 2 | Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABQw` | Revision 1; CMS page service/API, session capabilities, bootstrap, front controller and admin markup read back |
| ART-CMS-006-DB-S3 | CMS-006 | CMS-006 source snapshot part 3 | Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABRQ` | Revision 1; admin UI, homepage, workflow and package controls read back |
| ART-CMS-006-DB-AR | CMS-006 | CMS-006 final acceptance report | Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABSA` | Revision 6; 10/10 acceptance matrix, merged PR and post-merge package integrity read back |
| ART-CMS-006-DB-MANIFEST | CMS-006 | Post-merge fixed-htdocs SHA-256 manifest | Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABUA` | Revision 1; all 64 entries read back and independently verified against inner ZIP; zero CMS-006 test-harness directories in runtime package |
| ART-CMS-006-PKG | CMS-006 | Fixed-htdocs integrated candidate package | GitHub Actions artifacts `17815539016` (PR candidate) and `17814454881` (post-merge RB03-29) | Post-merge artifact 110,971 bytes; outer SHA-256 `5d5bfd8868d5bed07ea152b45f725d5c14846a4cf074b2f2b0dac64e25674bac`; inner ZIP SHA-256 `c12f2ca6ef52e032f1c346f22a5a073a97e5b8629b91d8b2b5bde95358fe62de`; 64/64 manifest hashes PASS; CMS-006 test harness directories 0 |
| ART-GOV-017-SPEC-GH | GOV-017 | Homepage Visual Refresh and Responsive UX specification | GitHub docs/governance/GOV-017-homepage-visual-refresh-specification.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAABpw | GitHub main blob c487d047e8638672ac19e7f284a3c0511a8c1ee1; Dropbox revision 1; both re-read |
| ART-GOV-017-SOURCE-DB | GOV-017 | Homepage source snapshot and acceptance evidence | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAABqQ | Revision 1; full HTML/CSS/JS/tests/workflow/spec and Git blob manifest archived/read back |
| ART-GOV-017-REPORT-DB | GOV-017 | Final acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAABqw | Revision 1; final decision and evidence read back |
| ART-GOV-017-PR-GH | GOV-017 | Implementation pull request and merged source | GitHub PR https://github.com/agungrachmat88-lang/simkama-unban/pull/23 | Merged at abbad5dfd977a85c857cf13a79a1e81d4739b028; CI checks SUCCESS |

### 3.2 Supplemental Artifact Register — CMS-009 and GOV-013–GOV-014

- GOV-013 review report: GitHub `docs/governance/GOV-013-post-cms008-faq-scope-review.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABeg` revision 1; report and acceptance matrix read back.
- CMS-009 specification: GitHub `docs/cms/CMS-009-faq-public-directory-specification.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABfw` revision 1.
- CMS-009 merged-main source snapshot: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABgQ` revision 1; final report: GitHub `docs/cms/CMS-009-final-acceptance-report.md` and Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABhQ` revision 1; post-merge artifact `17822735806` SHA-256 `0b5f4cb40aa5868b93ad08710e76eae8b9fb6a345ccea51fc3f044a3a30b660d`.
- GOV-014 review report: GitHub `docs/governance/GOV-014-post-cms009-navigation-scope-review.md` (latest commit `19e0ca6524d7439302cd165e515678cb7f70a200`); Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABhw` revision 2; read back.
- CMS-010 specification: GitHub `docs/cms/CMS-010-public-navigation-management-specification.md` (latest commit `9241798265e804758774b80bc7830888555bad59`); Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABiQ` revision 3; ACCEPTED / CLOSED.
- CMS-010 merged source snapshot: Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABiw` revision 2; complete source, admin integration, tests, workflow and package controls read back. Supplementary exact-source parts: `id:bGi8Yah1SZ0AAAAAAAABkQ` revision 2, `id:bGi8Yah1SZ0AAAAAAAABkw` revision 2 and `id:bGi8Yah1SZ0AAAAAAAABlw` revision 1.
- CMS-010 verification record: GitHub `docs/cms/CMS-010-verification-record.md`; 10/10 gate evidence and archive inventory.
- CMS-010 final acceptance report: GitHub `docs/cms/CMS-010-final-acceptance-report.md` (latest commit `12de860bbbe6abed10e7cae2de0e997421bd8e18`); Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABlQ` revision 2; ACC-CMS-010 10/10 PASS.
- CMS-010 post-merge fixed-htdocs artifact `17825133864`, 303,494 bytes; outer SHA-256 `6c30093e8671a167fcde4fcef337d0c714fc469e994b3719fabb6e37d460a14e`; inner ZIP SHA-256 `b9198a439ed909adfb69bd9b0110abb7cada48a79ffe3eee9c18348659d27f5e`; run `51726150230` SUCCESS.


- GOV-019 final acceptance report: GitHub `docs/governance/GOV-019-cms-runtime-database-compatibility-final-acceptance.md` (main commit `11d6978870aab2ee16a9761b3f3f0f5bcb657a4b`); Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABrQ` revision 1. Both copies re-read; includes final deployment, 8/8 route verifiers, login-backend DB integration, 75-table canonical testing schema, original-schema preservation and explicit production/account/content limits.

| ART-GOV-020-SOURCE | GOV-020 | Public-page navigation and official emblem implementation | GitHub PR #32; merged commit `ce5d9b83c9516b5e1556e03c9ba6f15feffaa3de`; `assets/logo-universitas-bandung.webp` | 21/21 final-head checks PASS; Railway deployment `1f728f06-3aca-4102-b77b-07d818977eae` SUCCESS; browser verifier `6f0f9960-4414-4fd7-8ded-f6a9f658086b` and logo verifier `d0c6b828-5d54-4ff4-89eb-84e41955be34` VERIFIED. |
| ART-IAM-001-SOURCE | IAM-001 | Seven-role authorization and permission baseline v1.0 | GitHub `docs/governance/IAM-001-seven-role-permission-baseline.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABrw` | PR #33 merged commit `c111cb159c29895eee97913aa3453ca07b3554f8`; GitHub source and Dropbox Paper revision 1 read back; design specification only, no production IAM mutation. |

## 4. Acceptance Register

| Acceptance ID | Work ID | Decision | Criteria | Evidence |
| --- | --- | --- | --- | --- |
| ACC-CMS-001 | CMS-001 | ACCEPTED / CLOSED | 10/10 criteria PASS | Specification inspected; GitHub and Dropbox copies re-read |
| ACC-GOV-001 | GOV-001 | ACCEPTED / CLOSED | Register structure, status definitions, lifecycle, baseline, and artifact links complete | GitHub and Dropbox copies re-read |
| ACC-CMS-002 | CMS-002 | ACCEPTED / CLOSED | 15/15 UX specification criteria PASS | Document inspection; GitHub final version and Dropbox revision 1 re-read; 24 implementation scenarios defined but not claimed executed |
| ACC-GOV-002 | GOV-002 | ACCEPTED / CLOSED | GitHub and Dropbox master register records synchronized; CMS-002 artifact entries complete | GitHub register read back after correction; Dropbox master register re-read after synchronized closure update |
| ACC-P65-RB02 | P65-RB.02 | ACCEPTED / CLOSED | 15/15 contract criteria PASS | GitHub and Dropbox read-back verified; 28 test scenarios explicitly NOT EXECUTED; no code/runtime claim |
| ACC-GOV-003 | GOV-003 | ACCEPTED / CLOSED | 5/5 reconciliation checks PASS | Dropbox register aligned to GitHub P65-RB.02 record; P65-RB.02 artifact read back; no code/runtime claim added |
| ACC-GOV-004 | GOV-004 | ACCEPTED / CLOSED | 5/5 reconciliation checks PASS | P65-RB.01 source report recovered; GitHub and Dropbox archive copies read back; MPR work/artifact/acceptance rows synchronized; Pekerjaan 65 remains open |
| ACC-P65-RB03 | P65-RB.03 | IN PROGRESS | Controlled reconstruction plan established; source provenance, implementation, schema, tests and dual archive still to be completed | Plan created in GitHub and Dropbox; content/read-back verification in progress |
| ACC-RB03-01 | P65-RB.03-01 | ACCEPTED / CLOSED | 8/8 inventory/recovery-boundary criteria PASS | Repository tree/branch and file contents inspected; source and test runner limitations recorded; GitHub and Dropbox evidence re-read |
| ACC-RB03-02 | P65-RB.03-02 | ACCEPTED / CLOSED | 9/9 runner audit/hardening criteria PASS | PHP 8.4.24 lint 3/3; offline unit tests 8/8; fail-closed preflight; GitHub and Dropbox report read-back; no live DB claim |
| ACC-RB03-03 | P65-RB.03-03 | ACCEPTED / CLOSED | 11/11 scaffold and module-boundary criteria PASS | PHP 8.4.24 syntax checks 14/14; scaffold tests 6/6; 16 branch source files read back; design/report archived in GitHub and Dropbox; no DB/auth/deployment claim |
| ACC-RB03-04 | P65-RB.03-04 | ACCEPTED / CLOSED | 12/12 reconciliation criteria PASS | Static DDL inventory, consolidated schema comparison, legacy and WF-001 crosswalk, F01–F08 documented; GitHub/Dropbox read-back; no SQL executed or runtime claim |
| ACC-RB03-05-GATE | P65-RB.03-05-GATE | ACCEPTED / CLOSED — assessment only | 12/12 readiness assessment records complete; gate result BLOCKED | 3 PASS and 9 FAIL/BLOCKER recorded with recovery checklist; GitHub/Dropbox archives and parent plan read-back; no code/SQL/runtime operation performed |
| ACC-RB03-06 | P65-RB.03-06 | ACCEPTED / CLOSED — test scope only | 8/8 report acceptance criteria PASS; 16/16 lint, 22/22 CLI assertions, 4/4 HTTP routes, 16/16 Git blob identities | GitHub/Dropbox report read-back; two test scripts archived in GitHub; no MySQL/auth/production validation claimed |
| ACC-GOV-005 | GOV-005 | ACCEPTED / CLOSED — governance standard scope | AC-01–AC-09 PASS within defined applicability | GitHub/Dropbox standard and verification report read back; GitHub MPR updated; Dropbox MPR append-only acceptance addendum read back |
| ACC-RB03-07 | P65-RB.03-07 | ACCEPTED / CLOSED — package/archive scope only | 8/8 criteria PASS; 21-file manifest, ZIP integrity, dual archive | GitHub Actions run 51564890126 passed; ZIP SHA-256 verified; Dropbox file metadata and GitHub manifest/checksum/report read back; no DB/auth/production claims |
| ACC-RB03-08 | P65-RB.03-08 | ACCEPTED / CLOSED — recovery scope with explicit limitation | 8/8 criteria PASS; 21/21 payload hashes; Dropbox content_hash 3/3 | Restore receipt, recovered bundle and report stored; Dropbox metadata and Paper report revision 1 read back; direct Dropbox binary download not claimed |
| ACC-RB03-09 | P65-RB.03-09 | ACCEPTED / CLOSED — assessment only | Five parent gates assessed; G1/G3/G5 FAIL, G2/G4 PASS WITH LIMITATIONS | GitHub/Dropbox assessment reports read back; parent P65-RB.03 explicitly remains IN PROGRESS / OPEN |
| ACC-RB03-10 | P65-RB.03-10 | ACCEPTED / CLOSED — search/inventory only | 6/6 search and provenance criteria PASS; original artifacts remain NOT RECOVERED | Dropbox, Library/Project and GitHub searches documented; report archived/read back; no substitution or fabrication |
| ACC-RB03-11 | P65-RB.03-11 | ACCEPTED / CLOSED — candidate packaging/static validation only | 9/9 packaging criteria PASS; 56 tables, 415 columns, 53 FK; 6/6 payload hashes | Successful Actions run 51568524134; ZIP/manifest/checksum and Dropbox content_hash 4/4; checksum-field mismatch explicitly UNRECONCILED; schema NOT FROZEN / NOT EXECUTED |
| ACC-RB03-12 | P65-RB.03-12 | ACCEPTED / CLOSED — assessment and disposable runtime scope only | 8/8 assessment/runtime criteria PASS; embedded checksum subject UNRESOLVED | MySQL 8.0.46 import, metadata 56/415/56/53, 141 indexes, valid/invalid FK and UNIQUE tests PASS; checksum compared against 3 files with no match; GitHub/Dropbox reports read back |
| ACC-RB03-13 | P65-RB.03-13 | ACCEPTED / CLOSED — MariaDB compatibility test scope only | 7/7 compatibility criteria PASS; 56/415/56/53 metadata; 141 indexes | MariaDB 10.11.20 import, FK and UNIQUE smoke tests PASS; GitHub/Dropbox report and runtime JSON read back; candidate remains NOT FROZEN / NOT EXECUTED |
| ACC-RB03-14 | P65-RB.03-14 | ACCEPTED / CLOSED — migration design and disposable dual-engine verification only | 8/8 criteria PASS; 8 FKs added; count 53→61 on both engines | MySQL 8.0.46 and MariaDB 10.11.20 import/migration/FK tests PASS; GitHub/Dropbox migration, README, JSON, CI bundles and reports read back; no production execution |
| ACC-RB03-15 | P65-RB.03-15 | ACCEPTED / CLOSED — candidate design and disposable dual-engine verification only | 14/14 acceptance criteria PASS; 16/16 runtime assertions PASS on each engine | MySQL 8.0.46 and MariaDB 10.11.20: 64/485/73/168; GitHub and Dropbox source, report, manifest and CI evidence read back; historical checksum retained untrusted/unresolved; no production execution |
| ACC-RB03-16 | P65-RB.03-16 | ACCEPTED / CLOSED — candidate foundation and disposable dual-engine verification only | 15/15 acceptance criteria PASS; 19/19 runtime assertions PASS on MySQL 8.0.46 and MariaDB 10.11.20 | 65 tables, 492 columns, 73 FKs, 169 indexes; GitHub/Dropbox source, design, report, manifest and CI evidence read back; no production execution or institutional role seeding |
| ACC-RB03-17 | P65-RB.03-17 | ACCEPTED / CLOSED — candidate baseline and disposable dual-engine verification only | 10/10 acceptance criteria PASS; 24/24 assertions PASS on MySQL 8.0.46 and MariaDB 10.11.20 | 65 tables, 492 columns, 73 FKs, 169 secondary indexes; candidate SHA-256 and four component hashes verified; GitHub/Dropbox source, report, manifest and CI ZIP/JSON evidence read back; no production execution |
| ACC-RB03-18 | P65-RB.03-18 | ACCEPTED / CLOSED — service-level vertical slice and disposable dual-engine verification only | 15/15 acceptance criteria PASS; 19/19 assertions PASS on MySQL 8.0.46 and MariaDB 10.11.20 | 67 tables, 516 columns, 78 FKs, 175 secondary indexes; workflow ends ON_HOLD where formal authority is unverified; idempotency, versions, SoD, audit rollback and no master-data mutation tested; GitHub/Dropbox source, report, manifest and CI evidence read back |
| ACC-RB03-19 | P65-RB.03-19 | ACCEPTED / CLOSED — HTTP controller boundary and synthetic contract test scope only | 15/15 acceptance criteria PASS; 26/26 HTTP assertions PASS on PHP 8.4; 0 FAIL | Session cookie authentication, CSRF, server-derived actor, spoofed identity rejection, strict JSON/body bound, generic errors, no-cache/nosniff; source/report/runtime JSON/SHA archived and read back; no production DB or official data mutation |
| ACC-RB03-20 | P65-RB.03-20 | ACCEPTED / CLOSED — authentication/session HTTP boundary and synthetic contract test scope only | 15/15 acceptance criteria PASS; 24/24 login/logout HTTP assertions PASS on PHP 8.4; 0 FAIL | Exact HTTPS origin, generic credential failure, rate-limit delegation, secure cookie, bearer secrecy, CSRF delivery/validation, session revocation, cookie clearing, HTTPS guard; GitHub/Dropbox source/report/JSON/SHA read back; no production account/credential/DB/hosting |
| ACC-RB03-21 | P65-RB.03-21 | ACCEPTED / CLOSED — additive binding schema, transactional lifecycle manager, fail-closed resolver and self-service guard; synthetic dual-engine scope only | 15/15 acceptance criteria PASS; 24/24 assertions PASS on MySQL 8.0.46 and MariaDB 10.11.20; 0 FAIL | 69 tables, 540 columns, 84 FKs, 182 indexes; one-to-one constraints, verified-source/SoD, pending/expired/revoked denial, exact scope, legacy field isolation and audit rollback verified; source/report/JSON/SHA archived and read back; no official identity binding or production data |
| ACC-RB03-22 | P65-RB.03-22 | ACCEPTED / CLOSED — authenticated binding/self-service HTTP boundary and synthetic API contract tests; dual-engine persistence regression only | 15/15 acceptance criteria PASS; 25/25 HTTP assertions PASS and 24/24 RB03-21 persistence assertions PASS on MySQL 8.0.46 and MariaDB 10.11.20; 0 FAIL | Session/CSRF, session-derived actor, client student_id rejection, exact-scope delegation, binding-unavailable denial, generic errors and response headers verified; source/report/JSON/SHA archived and read back; no production or official identity data |
| ACC-GOV-CR-009 | GOV-CR-009 | ACCEPTED / CLOSED — metadata correction only | 5/5 correction criteria PASS | GitHub README and Dropbox source snapshot both read back with ACCEPTED / CLOSED status and NEWLY_RECONSTRUCTED provenance; report and change request archived in both systems |

Acceptance is limited to the scope explicitly named in each work item. Acceptance of a requirements document is not acceptance of implemented software, database migrations, runtime behavior, security testing, or production deployment.

| ACC-RB03-24 | P65-RB.03-24 | ACCEPTED / CLOSED — Apache public-root and front-controller smoke-test scope only | 11/11 acceptance criteria PASS; 12/12 HTTP assertions PASS; 5/5 manifest hashes PASS | GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72/PHP 8.4.29; GitHub/Dropbox artifacts, source, report, manifest and registers read back; InfinityFree not certified; no production DB/hosting change |
| ACC-RB03-25 | P65-RB.03-25 | ACCEPTED / CLOSED — provider-capability assessment only; production deployment NOT APPROVED | 9/9 assessment criteria PASS/PASS WITH LIMITATION | Provider documentation reviewed; fixed htdocs root mismatch recorded; actual account tests UNVERIFIED; no production access or change |
| ACC-RB03-27 | P65-RB.03-27 | ACCEPTED / CLOSED — parent ledger synchronization only | 8/8 criteria PASS | Parent execution history through RB03-26 reconciled; GitHub/Dropbox report read-back |
| ACC-RB03-28 | P65-RB.03-28 | ACCEPTED / CLOSED — integrated bootstrap/autoload scope only | 13/13 criteria PASS; 31/31 integrated assertions PASS | Run 51684122718 SUCCESS; 14 classes resolve; source/report read-back; PR #1 merged |
| ACC-RB03-29 | P65-RB.03-29 | ACCEPTED / CLOSED — integrated fixed-htdocs package scope only | 13/13 criteria PASS; 10/10 Apache HTTP assertions PASS | Runs 51684772838 and 51684971124 SUCCESS; package artifact 17807952306; PR #2 merged |
| ACC-RB03-30 | P65-RB.03-30 | ACCEPTED / CLOSED — technical baseline decision only | 9/9 criteria PASS | GOV-CR-017; RB03-17 candidate selected for technical integration; F01-F08 dispositions recorded; production schema not frozen |
| ACC-RB03-31 | P65-RB.03-31 | ACCEPTED / CLOSED — integrated HTTP/database vertical-slice only | 15/15 criteria PASS; 23/23 assertions PASS on each DB engine | Run 51686872503 SUCCESS; MySQL/MariaDB E2E; synthetic data; final ON_HOLD; no official profile mutation |
| ACC-RB03-32 | P65-RB.03-32 | ACCEPTED / CLOSED — final technical reconstruction acceptance only | 5/5 mandatory parent gates PASS | GOV-CR-019; RB03-01 through RB03-31 dispositioned; P65-RB.03 ACCEPTED/CLOSED for technical scope; production approval NO |
| ACC-GOV-007 | GOV-007 | ACCEPTED / CLOSED — MPR reconciliation only | 10/10 reconciliation criteria PASS | GitHub/Dropbox MPR work, artifact, acceptance and change records through RB03-32 synchronized and read back; no application/production changes |

| ACC-CMS-005 | CMS-005 | ACCEPTED / CLOSED — bounded Admin Workspace and Page Management UI Foundation | 10/10 criteria PASS; HTTP 19/19; MySQL 25/25; Playwright Chromium 24/24; package PASS | PR #13 merged; PR #15 merged as commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`; CI 51697364243 and 51698219952 SUCCESS; CMS-003/CMS-004 regression PASS; source snapshot/report and MPR read back; package artifact 61/61 hashes PASS, forbidden fixtures 0; production approval NO |

| ACC-GOV-010 | GOV-010 | ACCEPTED / CLOSED — post-CMS-005 scope/dependency review | 10/10 review criteria PASS; GitHub report and Dropbox Paper report read back; MPR current-position and acceptance records synchronized; CMS-006 registered as next eligible item; CMS-007 not registered |

| ACC-CMS-006 | CMS-006 | ACCEPTED / CLOSED | 10/10 criteria PASS | CMS-006 CI 51702697622 SUCCESS; HTTP 8/8; MySQL migration/RBAC/lifecycle/type/category/publication/audit PASS; Playwright 22 assertions PASS; CMS-003/004/005 regressions SUCCESS; artifact 17815539016 and 64/64 package manifest checksums verified; Dropbox source snapshots 1–3, final report and MPR read back; production approval NO |
| ACC-CMS-007 | CMS-007 | ACCEPTED / CLOSED | 10/10 gates PASS | PR #18 merged commit `64a2cdabe925023425c4bf38e1474748ad2965b0`; integrated CI 51709486476 SUCCESS; HTTP 14/14, MySQL event migration/lifecycle/RBAC/revision/expiry/public agenda PASS, Chromium 21/21; CMS-003/004/005/006 regressions PASS; PR candidate artifact 17818641131; post-merge artifact 17818866885 (125,194 bytes; outer SHA-256 `ddb0cf89fd9eb3c45bae2c3117a3cef572efb5d09e828143080f334a3feb5097`); inner fixed-htdocs ZIP 143,306 bytes, SHA-256 `7c1b2f6c39b788ad85187c7235d7bdb008990683007c0d3ded655e54be8dfe3`; 69/69 manifest checksums verified; Dropbox final acceptance report `id:bGi8Yah1SZ0AAAAAAAABVg`; Dropbox MPR `id:bGi8Yah1SZ0AAAAAAAAABw`; both read back; production approval NO |
| ACC-GOV-012 | GOV-012 | ACCEPTED / CLOSED | 10/10 review criteria PASS | GitHub `docs/governance/GOV-012-post-cms007-next-work-scope-review.md` commit `c84818c741472f161bddb244206e7abafa0adc4d`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABWQ`; MPR GitHub/Dropbox read-back; CMS-008 subsequently completed under ACC-CMS-008; production approval NO |
| ACC-CMS-008 | CMS-008 | ACCEPTED / CLOSED | 10/10 gates PASS | PR #19 merged commit `2b88ece23f2b47128abd2132c3bfc22fd1477603`; GitHub Actions 51713381236 SUCCESS; HTTP 14/14; MySQL lifecycle/RBAC/revision/HTTPS/date-state PASS; Chromium 22/22; CMS-003–007 regression suite PASS; artifact 17820610276; outer SHA-256 `8ce242461c12bd3033e7bfedbfb48e7aadfcca8eb4b5b06364096ded2ab93a6a`; inner SHA-256 `971e1efb751594655a24fc3c68d1b53462c4c204d175e5e4bc3aa0f974a0c5bd`; 74/74 manifest entries independently verified; Dropbox final acceptance report id:bGi8Yah1SZ0AAAAAAAABbg; verification record id:bGi8Yah1SZ0AAAAAAAABcA; merged-main source snapshot id:bGi8Yah1SZ0AAAAAAAABdA; Dropbox MPR read-back; production approval NO |
| ACC-GOV-013 | GOV-013 | ACCEPTED / CLOSED | 10/10 review criteria PASS | GitHub `docs/governance/GOV-013-post-cms008-faq-scope-review.md` commit `8b5e54529eebb26d8d198daff30a9fefabe035b7`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABeg` revision 1; FAQ existing type/lifecycle and `/pages/{slug}` route verified; missing `/faq` directory confirmed; CMS-009 bounded to FAQ public discovery; MPR GitHub/Dropbox read-back; production approval NO |
| ACC-CMS-009 | CMS-009 | ACCEPTED / CLOSED | 10/10 gates PASS | PR #20 merged commit `93b3bc856f99161567a317c941385083a57ff7e9`; post-merge GitHub Actions run `51718941506` SUCCESS; CMS-009 HTTP 12/12; MySQL published-only integration PASS; CMS-003/004/005/008 regressions PASS; CMS-004 Apache/MySQL E2E PASS; fixed-htdocs artifact `17822735806` SHA-256 `0b5f4cb40aa5868b93ad08710e76eae8b9fb6a345ccea51fc3f044a3a30b660d`; Dropbox specification `id:bGi8Yah1SZ0AAAAAAAABfw`; merged-main source snapshot `id:bGi8Yah1SZ0AAAAAAAABgQ`; final acceptance report `id:bGi8Yah1SZ0AAAAAAAABhQ`; Dropbox MPR `id:bGi8Yah1SZ0AAAAAAAAABw` revision 274 read back; production approval NO |
| ACC-GOV-014 | GOV-014 | ACCEPTED / CLOSED — scope/dependency review and registration only | 10/10 review criteria PASS | GitHub `docs/governance/GOV-014-post-cms009-navigation-scope-review.md` commit `19e0ca6524d7439302cd165e515678cb7f70a200`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABhw` revision 2; CMS-001–CMS-009 baseline, current public route inventory, reconstructed navigation tables, stale legacy target policy, IAM/RBAC, package and deferred dependencies reviewed; CMS-010 registered as sole next item; production approval NO |
| ACC-CMS-010 | CMS-010 | ACCEPTED / CLOSED — Public Navigation Management Foundation | 10/10 gates PASS; MySQL/HTTP 30/30; Playwright 11/11; CMS-003–CMS-009 HTTP regressions PASS; fixed-htdocs package PASS | PR #21 merged commit `4ba0606bddfaac48136a255596cb8f6f27338112`; post-merge run `51726150230` SUCCESS; RB03-17 baseline MySQL 8.0.46 import PASS (65 tables, 492 columns, 73 FKs, 169 indexes); CMS-005 browser 24/24; CMS-003 7/7, CMS-004 13/13, CMS-005 19/19, CMS-006 8/8, CMS-007 14/14, CMS-008 14/14, CMS-009 12/12; artifact `17825133864` 303,494 bytes, outer SHA-256 `6c30093e8671a167fcde4fcef337d0c714fc469e994b3719fabb6e37d460a14e`, inner ZIP SHA-256 `b9198a439ed909adfb69bd9b0110abb7cada48a79ffe3eee9c18348659d27f5e`; Dropbox specification `id:bGi8Yah1SZ0AAAAAAAABiQ` revision 3, source snapshot `id:bGi8Yah1SZ0AAAAAAAABiw` revision 2 and supplementary parts `id:bGi8Yah1SZ0AAAAAAAABkQ`/`ABkw`/`ABlw`, verification record `docs/cms/CMS-010-verification-record.md`, final report `id:bGi8Yah1SZ0AAAAAAAABlQ` revision 2; production approval NO |
| ACC-GOV-017 | GOV-017 | ACCEPTED / CLOSED — bounded public homepage refresh and testing deployment only | 13/13 criteria accepted against source-contract checks, CI regressions and Railway testing deployment; browser visual inspection not independently captured by the external fetch client. | PR #23 merged; GOV-017 workflow 51733747947 SUCCESS; GOV-016 runtime 51733747903 SUCCESS; CMS-005/008/009 regressions SUCCESS; static checks 15/15; Railway deployment bec8d089-ef28-4660-bfa1-b7b6951a4a8e SUCCESS and service online; MySQL 8.4 and 500 MB volume unchanged; Dropbox source snapshot id:bGi8Yah1SZ0AAAAAAAABqQ and final report id:bGi8Yah1SZ0AAAAAAAABqw read back; production approval NO. |
| ACC-GOV-019 | GOV-019 | ACCEPTED / CLOSED — bounded Railway testing runtime repair | 10/10 bounded acceptance checks PASS: canonical testing schema provisioned; existing DB/volume preserved; required PHP extensions build-asserted; 8/8 public routes/API checks PASS; login backend DB integration returns expected 401 for unknown test identity; bootstrap endpoint removed from deployed package. | PR #27/#28/#29 merged; final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` SUCCESS; 253 SQL statements, 75 canonical tables; 8/8 final route verifiers PASS; auth integration verifier `7828c2b5-6897-4f76-a98d-ab256fde927f` VERIFIED; real account login, content import and production migration excluded. |

| ACC-GOV-020 | GOV-020 | ACCEPTED / CLOSED — public-page navigation and official university emblem on Railway testing only | 21/21 final-head checks PASS; six public destinations browser-verified; official emblem asset HTTP 200 | PR #32 merged `ce5d9b83c9516b5e1556e03c9ba6f15feffaa3de`; deployment `1f728f06-3aca-4102-b77b-07d818977eae` SUCCESS; browser verifier `6f0f9960-4414-4fd7-8ded-f6a9f658086b` VERIFIED; logo verifier `d0c6b828-5d54-4ff4-89eb-84e41955be34` VERIFIED; no content import or production deployment. |
| ACC-IAM-001 | IAM-001 | ACCEPTED / CLOSED — seven-role product authorization specification only; production IAM NOT ACCEPTED | Owner-approved seven-role baseline; optional Content Reviewer; anonymous Public Visitor; role boundaries, exact scopes, permission matrix, default-deny and SoD rules documented | PR #33 merged `c111cb159c29895eee97913aa3453ca07b3554f8`; GitHub source and Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABrw` revision 1 read back; institutional delegation verification and implementation-level positive/negative tests remain prerequisites; production approval NO. |

## 5. Change Register

| GOV-CR-001 | GOV-005 | Establish artifact continuity/recovery controls in response to explicit PO direction to prevent recurrence of missing/unverifiable artifacts | Internal delegated PO authority | Approved for execution; scope limited to additive governance controls; no CLOSED work reopened | Any change to an ACCEPTED or CLOSED item must receive a unique CR ID, reason, scope, impact assessment, decision, affected artifact/version, and validation evidence. Reopening without a proven defect or approved change request is prohibited.
| GOV-CR-002 | P65-RB.03-16 | Authorize a new, additive IAM security-foundation sub-work to address the unresolved RB03-05 RG09 blocker without reopening CLOSED work; scope limited to authentication, sessions, CSRF, rate limiting, exact-scope RBAC, SoD guard and audit on disposable MySQL/MariaDB | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED within defined scope; all files NEWLY_RECONSTRUCTED; additive migration only; no institutional role/permission/account seeds; no production DB, hosting or BP-001 workflow execution | MySQL 8.0.46 and MariaDB 10.11.20 both PASS 19/19 assertions; GitHub/Dropbox source, design, report, manifest and CI evidence read back; parent P65-RB.03 remains OPEN and P65-RB.03-05 remains BLOCKED pending independent prerequisites.
| GOV-CR-003 | P65-RB.03-17 | Authorize a new, provenance-controlled consolidated candidate database release from the verified reconstructed base v1.0 plus accepted RB03-14, RB03-15 and RB03-16 deltas; resolve missing-original-source/database baseline dependencies through a distinct replacement candidate, without reopening CLOSED work | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED within defined candidate scope; NEWLY_RECONSTRUCTED and not historical original; disposable dual-engine verification only; no production migration or institutional seed data | MySQL 8.0.46 and MariaDB 10.11.20: 65/492/73/169 schema metrics and 24/24 assertions PASS each; SHA-256 verified; GitHub/Dropbox source, report, manifest and CI evidence read back. University-owned authority/master-data remains PENDING_EXTERNAL_VERIFICATION.
| GOV-CR-004 | P65-RB.03-18 | Authorize the BP-001/WF-001 profile-correction vertical slice against the accepted reconstructed candidate, limited to synthetic fixture data in disposable MySQL/MariaDB schemas; include draft, submit, verification, revision, resubmission, review hold, version history, idempotency, optimistic concurrency, exact-scope RBAC/SoD and atomic audit | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED within defined service-level scope; no academic-status change, official master-data mutation, institutional account/role seed, production DB or hosting action; unverified formal authority transitions to ON_HOLD; no APPROVED/REJECTED outcome without verified institutional mandate | MySQL 8.0.46 and MariaDB 10.11.20 each PASS 19/19 assertions; 15/15 acceptance criteria PASS; rollback/concurrency/idempotency evidence and GitHub/Dropbox source/checksum/report/manifest/CI evidence read back. External institutional facts remain PENDING_EXTERNAL_VERIFICATION.
| GOV-CR-005 | P65-RB.03-19 | Authorize HTTP application/controller integration for BP-001 profile-correction using the accepted RB03-18 service and RB03-16 IAM foundation; enforce bearer session only from Secure/HttpOnly cookie, CSRF on every mutation, server-derived actor, exact scope authorization and fail-closed error handling; verify with synthetic test principals | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED within defined HTTP boundary/test scope; disposable CI only; no production DB/hosting, no institutional account/role/permission seeds, no official student data mutation; formal university authority remains PENDING_EXTERNAL_VERIFICATION | GitHub Actions run 51592404568 SUCCESS; 26/26 assertions PASS; PHP syntax checks PASS; source/report/runtime JSON/SHA evidence archived and read back in GitHub and Dropbox. External institutional facts remain PENDING_EXTERNAL_VERIFICATION.
| GOV-CR-006 | P65-RB.03-20 | Authorize HTTPS-only login/logout HTTP integration for existing RB03-16 AuthenticationService, SessionManager and SecureCookie; enforce exact APP_ORIGIN allowlist, generic credential errors, server-side rate limiting, Secure/HttpOnly host-only cookie, CSRF token delivery only once, authenticated CSRF-protected logout/revocation and synthetic tests | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED; GitHub Actions run 51594295651 SUCCESS; PHP 8.4 syntax PASS; 24/24 login/logout assertions PASS; bearer not exposed in JSON; HTTPS-only SecureCookie guard PASS; GitHub/Dropbox source/report/runtime JSON/SHA archived and read back. No production credential, live user, institutional seed, production DB or hosting.
| GOV-CR-007 | P65-RB.03-21 | Authorize a separate fail-closed user-to-student identity binding model and self-service authorization guard, with unique/active binding constraints, verification provenance, exact scope and distinct staff/self permissions; implement additive candidate migration and synthetic MySQL/MariaDB tests only | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED; MySQL 8.0.46 and MariaDB 10.11.20 each PASS 24/24 assertions; 15/15 acceptance criteria PASS; 69 tables, 540 columns, 84 FKs, 182 indexes; audit rollback, one-to-one uniqueness, verifier SoD, expired/revoked/pending denial, exact scope and legacy-field isolation verified; GitHub/Dropbox source/report/runtime JSON/SHA archived and read back. No official binding, institutional source data, production DB/hosting or live user accounts.
| GOV-CR-008 | P65-RB.03-22 | Authorize HTTP integration of RB03-21 StudentBindingManager/Resolver/StudentSelfServiceRequestFacade: self-service request route must derive student ID exclusively from verified binding; staff binding create/verify/revoke routes require distinct permissions, exact scope, verifier SoD, session cookie and CSRF; synthetic HTTP tests only | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED. GitHub Actions run 51597802253 SUCCESS; MySQL 8.0.46 and MariaDB 10.11.20 each PASS 25/25 HTTP assertions and 24/24 binding persistence regression assertions; source, report, JSON, SHA and artifact inventory stored in GitHub/Dropbox and read back. No official binding seed, institutional identity data, production account/role/permission, production DB/hosting or live student data.
| GOV-CR-009 | P65-RB.03-22 | Correct stale README lifecycle metadata discovered after closure; preserve provenance and functional scope | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — README corrected in GitHub and Dropbox; provenance remains NEWLY_RECONSTRUCTED; no functional source/schema/test changes; correction report and archives read back. |

| GOV-CR-011 | P65-RB.03-24 | Authorize Apache 2.4 public-root .htaccess, front-controller rewrite, direct-file and directory-listing denial, plus disposable PHP 8.4 Apache smoke test | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — run 51671062303 SUCCESS; Apache 2.4.72/PHP 8.4.29; 12/12 HTTP assertions PASS; GitHub/Dropbox artifacts read back; InfinityFree remains UNVERIFIED; no production hosting/DB changes | 11/11 criteria PASS |
| GOV-CR-012 | P65-RB.03-25 | Authorize InfinityFree provider-capability and compatibility audit only; no account access, upload, database mutation or deployment | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — 9/9 assessment criteria met; fixed htdocs root conflict documented; production deployment NOT APPROVED | 9/9 criteria PASS/PASS WITH LIMITATION |
| GOV-CR-013 | GOV-006 | Reconcile accepted P65-RB.03-25 work, artifact, acceptance and GOV-CR-012 records across GitHub and Dropbox MPR copies; no audit rerun | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — GitHub/Dropbox MPR records reconciled; no hosting/account/DB/production changes | 8/8 reconciliation criteria PASS |
| GOV-CR-014 | P65-RB.03-26 | Authorize fixed-htdocs package-boundary prototype with private PHP subtree, direct-path denial rules and disposable Apache/PHP 8.4 verification only | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED within prototype/test scope; 12/12 HTTP assertions PASS; no production app source integration, actual InfinityFree account test, DB, credential, student data, upload or deployment approval |
| GOV-CR-015 | P65-RB.03-28 | Authorize integrated PHP controller autoload/bootstrap correction for accepted authentication and binding modules | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — run 51684122718 SUCCESS; 31/31 integrated assertions PASS; 14 classes resolve; PR #1 merged; no production account/data |
| GOV-CR-016 | P65-RB.03-29 | Authorize deterministic fixed-htdocs package assembly from accepted modules and disposable Apache boundary verification | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — runs 51684772838 and 51684971124 SUCCESS; 14/14 classes, 10/10 HTTP assertions PASS; package artifact 17807952306; no actual provider account certification |
| GOV-CR-017 | P65-RB.03-30 | Select reconstructed RB03-17 database candidate as technical integration baseline and reconcile F01-F08 | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — candidate NEWLY_RECONSTRUCTED only; original Database Master v1.1 NOT RECOVERED; production schema NOT FROZEN |
| GOV-CR-018 | P65-RB.03-31 | Authorize integrated BP-001 identity-binding HTTP/database E2E on disposable MySQL/MariaDB with synthetic identities/data | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — run 51686872503 SUCCESS; 23/23 assertions PASS on each engine; final ON_HOLD due unverified authority; no official profile mutation |
| GOV-CR-019 | P65-RB.03-32 | Authorize final completeness audit and bounded internal acceptance of P65-RB.03 technical reconstruction | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — five mandatory parent gates PASS; P65-RB.03 technical reconstruction ACCEPTED/CLOSED; no production schema freeze, institutional approval or deployment |
| GOV-CR-020 | GOV-007 | Reconcile stale and incomplete GitHub/Dropbox MPR records through RB03-32 without reopening accepted work | Internal delegated PO authority | EXECUTED; ACCEPTED / CLOSED — 10/10 MPR reconciliation criteria PASS; both MPR copies and referenced reports read back; no application/production change |
| GOV-CR-023 | GOV-017 | Authorize a bounded visual refresh of the existing static public homepage using approved Modern University Portal Concept B; improve hero, university-statistic presentation, photo-led service cards, responsive layout and homepage navigation clarity; preserve non-homepage routes and accepted backend/CMS behavior | Explicit user direction and internal delegated Product Owner authority | EXECUTED / ACCEPTED / CLOSED — bounded homepage frontend and Railway testing deployment only; no DB/backend/auth/CMS/production change; statistics remain neutral placeholders. | PR #23 merged at abbad5dfd977a85c857cf13a79a1e81d4739b028; GOV-017 and regression CI SUCCESS; Railway testing deployment bec8d089-ef28-4660-bfa1-b7b6951a4a8e SUCCESS; Dropbox source snapshot id:bGi8Yah1SZ0AAAAAAAABqQ and final acceptance report id:bGi8Yah1SZ0AAAAAAAABqw read back. |
| GOV-CR-024 | GOV-019 | Authorize a bounded repair of the Railway testing runtime and canonical database compatibility after objective 503 failures on public CMS routes and Admin authentication. Preserve the existing `simkama_test` schema and MySQL volume; provision a separate testing-only canonical schema from the reconstructed candidate and required module deltas; install and assert PHP `mysqli`, `pdo_mysql` and `mbstring`; validate public routes and login-backend database integration; remove the temporary bootstrap endpoint after provisioning | Explicit user direction to complete the runtime repair and internal delegated Product Owner authority | EXECUTED / ACCEPTED / CLOSED for testing runtime only: PR #27/#28/#29 merged; final Railway deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` SUCCESS; 253 SQL statements/75 tables; 8/8 public route/API verifiers PASS; login integration verifier PASS with HTTP 401 for an unknown test identity; original schema and volume preserved. No real Admin account/content import, production schema change or production deployment authorized. |
| GOV-CR-025 | GOV-020 | Authorize a bounded correction of public-page navigation and official university branding after user-reported links did not lead to consistently presented destination pages and the official logo was absent. Replace the homepage/footer monogram with the user-supplied official emblem; add shared responsive navigation to CMS-generated public pages; preserve route-specific page content, publication rules, and existing database state | Explicit user direction and internal delegated Product Owner authority | APPROVED AND CLOSED for Railway testing UI only: PR #32 merged; all 21 GitHub Actions checks PASS; deployment `1f728f06-3aca-4102-b77b-07d818977eae` SUCCESS; browser and asset verifiers PASS. No content seeding/import, credential/role change, schema change, or production deployment. |


## 6. Anti-duplication and recovery controls

Before starting any work item, AI must:
1. Read this register and identify the next eligible Work ID.
2. Retrieve referenced artifacts from GitHub and Dropbox where applicable.
3. Compare version, revision, commit, and content before creating or replacing anything.
4. Search for an existing artifact with the same purpose or Work ID.
5. Reuse accepted work and only create missing, genuinely new deliverables.
6. If an artifact appears missing, inspect revision history, alternate archive, repository, and backups before considering reconstruction.
7. Record any recovery action or proven defect as evidence.

A CLOSED item must not be repeated because of lost conversation context, a new chat, or an assistant's inability to recall the work. The artifact and register are the durable project memory.

## 7. Artifact protection and storage rules

- AI performs all uploads to connected project plugins, including GitHub and Dropbox.
- The user is not asked to upload or download project artifacts during development.
- The user's only planned manual upload responsibility is final deployment of source code and database to production hosting at project handover.
- Secrets, passwords, API keys, production credentials, and unnecessary personal data must not be committed or placed in ordinary project archives.
- Every archive operation must be followed by read-back verification.
- ZIP packages, checksums, and deployment bundles are created when relevant; do not claim they exist until generated and checked.

## 8. Work item closure checklist

A work item can be marked CLOSED only if all applicable checks pass:

- [ ] Work ID and scope are registered.
- [ ] Deliverables are complete and internally consistent.
- [ ] Acceptance criteria are explicit and satisfied.
- [ ] Evidence supports each acceptance claim.
- [ ] No unresolved defect or blocker remains within scope.
- [ ] Artifact is stored in the required repository/archive.
- [ ] Stored artifact has been read back and verified.
- [ ] Acceptance decision and limitation/scope boundary are recorded.
- [ ] Master Project Register is updated and archived.

## 9. Current project position

GOV-001 establishes the project SSOT and is accepted/closed after its GitHub and Dropbox copies are verified.

CMS-001 is accepted/closed. It defines CMS requirements and content architecture only; no application code or physical database schema is claimed complete.

CMS-002 is accepted/closed. It specifies public portal and admin workspace UX only; it does not claim production UI implementation or browser/device test execution.

GOV-002 is accepted/closed. It reconciles the missing CMS-002 artifact entries between GitHub and Dropbox Master Project Register copies.

P65-RB.02 is accepted/closed for the WF-001/BP-001 implementation contract only; it does not claim code integration or runtime testing. Subsequent controlled reconstruction and integration were separately completed under P65-RB.03 using a NEWLY_RECONSTRUCTED RB03-17 candidate. Original P64/P65 source and Database Master v1.1 remain NOT RECOVERED. Pekerjaan 65 remains open for other workstreams.

GOV-003 is accepted/closed. It reconciles P65-RB.02 work, artifact, and acceptance records between the GitHub and Dropbox Master Project Register copies.

P65-RB.01 is accepted/closed for its baseline reconciliation and rebuild feasibility audit, with the original report recovered from Library and archived in GitHub and Dropbox. Its PASS WITH LIMITATIONS decision and all unexecuted runtime/database tests remain unchanged. GOV-004 is accepted/closed for synchronizing P65-RB.01 records in both Master Project Register copies. Pekerjaan 65 remains open. P65-RB.03 was the controlled reconstruction Work ID and is now ACCEPTED / CLOSED under GOV-CR-019. The reconstructed baseline is distinct from missing historical originals. Pekerjaan 65 remains OPEN for remaining product, institutional and production workstreams.

CMS-003 is ACCEPTED / CLOSED under ACC-CMS-003 for the bounded backend page-management vertical slice: draft create/update, protected preview, separate-actor publication, revision history, audit events, and published-only public JSON read. It does not include the browser admin editor or remaining CMS modules. Production roles, official scopes, database migration, hosting certification and deployment remain NOT APPROVED. GOV-009 through GOV-016 are ACCEPTED / CLOSED within their governance review scopes. GOV-017 — Homepage Visual Refresh and Responsive UX — is ACCEPTED / CLOSED under GOV-CR-023 after PR #23 merge and successful Railway testing deployment; it is a frontend-only homepage refresh, with statistics left as neutral placeholders pending a separately authorized Admin Kemahasiswaan data-import/API integration. CMS-005 through CMS-010 are ACCEPTED / CLOSED within their bounded implementation scopes. CMS-011 — SEO Metadata and Indexing Foundation — remains REGISTERED / NOT STARTED as the sole next CMS implementation item; GOV-017 does not supersede or start it. Production approval remains NO.

GOV-019 is ACCEPTED / CLOSED for the bounded Railway testing runtime and canonical database compatibility repair. Final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` is SUCCESS; 8/8 public routes/API checks PASS; the new testing schema contains 75 tables; the existing `simkama_test` schema and MySQL volume were preserved. The Admin login backend reaches IAM/throttle/audit dependencies and returns the expected HTTP 401 for a nonexistent test identity; no valid institutional account login or real content import is claimed. CMS-011 remains REGISTERED / NOT STARTED as the sole next CMS implementation item. Production approval remains NO.


**Current project position — reconciled 25 December 2026:** GOV-020 is ACCEPTED / CLOSED for the bounded Railway testing UI navigation and official emblem scope. IAM-001 is ACCEPTED / CLOSED as the owner-approved seven-role product authorization specification only; it does not authorize production IAM provisioning. The seven primary roles are Super Admin, Admin Kemahasiswaan, Pimpinan, Admin Prodi, Operator ORMAWA, Mahasiswa and Alumni; Content Reviewer is optional and Public Visitor is unauthenticated. CMS-011 remains REGISTERED / NOT STARTED as the sole next CMS implementation item. GitHub MPR main now reconciles the corresponding Dropbox Master Project Register revision 338 work, artifact, acceptance and change records. Production approval remains NO.

## 10. Final acceptance record

**Internal Product Owner decision:** ACCEPTED  
**Work status:** GOV-001 through GOV-019 and CMS-001 through CMS-010 are ACCEPTED / CLOSED within their explicitly bounded scopes. CMS-011 remains REGISTERED / NOT STARTED as the sole next CMS implementation item. Pekerjaan 65 remains OPEN for other workstreams.
**Acceptance basis:** GOV-007 confirms GitHub and Dropbox MPR work, artifact, acceptance and change records through RB03-32 are synchronized and read back. RB03-32 confirms five parent gates PASS for P65-RB.03 technical reconstruction. ACC-CMS-003 through ACC-CMS-010 and ACC-GOV-014 through ACC-GOV-017 are accepted within their recorded scopes. GOV-017 confirms PR #23 merged at `abbad5dfd977a85c857cf13a79a1e81d4739b028`, homepage/CI checks 15/15, GOV-017 and CMS regression workflows SUCCESS, and Railway testing deployment `bec8d089-ef28-4660-bfa1-b7b6951a4a8e` SUCCESS with MySQL 8.4/500 MB volume unchanged. CMS-011 remains registered by GOV-015 but NOT STARTED. No institutional or production approval is implied. **GOV-019 acceptance:** ACCEPTED / CLOSED for bounded Railway testing runtime repair only. The final testing deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` is SUCCESS; 253 SQL statements created 75 canonical testing tables; 8/8 public route/API verifiers PASS; login backend DB integration returns expected HTTP 401 for an unknown test identity; original `simkama_test` schema and volume preserved; no real Admin account, content import or production migration is claimed.
**P65-RB.03:** ACCEPTED / CLOSED under GOV-CR-019 for controlled technical reconstruction and integrated technical continuity only. Original P64/P65 source and Database Master v1.1 remain NOT RECOVERED; the selected RB03-17 database is NEWLY_RECONSTRUCTED. Pekerjaan 65 remains OPEN for other workstreams; official university authority/master data and production deployment remain outside this technical acceptance.  
**Restriction:** Preserve one active Work ID at a time. For any subsequent Work ID, complete a separate scope and dependency review before execution. CLOSED work may not be reopened without a demonstrated defect and approved Change Request.

## 11. Supplemental Work Register — P65-RB.03-23

| Work ID | Description | Status | Acceptance | Evidence |
| --- | --- | --- | --- | --- |
| P65-RB.03-23 | Application entrypoint bootstrap root correction under GOV-CR-010 | ACCEPTED / CLOSED — narrow bootstrap-path correction only | 7/7 acceptance criteria PASS; PHP 8.4.29 syntax checks PASS; bootstrap regression 13/13 PASS; 0 FAIL | GitHub Actions run 51668823048 SUCCESS; GitHub/Dropbox source snapshot, report, artifact register and CR read back. No production DB/hosting/live-user test. |

Acceptance ID: ACC-RB03-23 — ACCEPTED / CLOSED.
Artifacts: docs/stage-9/RB03-23-artifact-register.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAvA revision 1.
Work/acceptance supplement: docs/stage-9/RB03-23-work-acceptance-register.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAwA revision 1.
Change Request: GOV-CR-010 — EXECUTED; ACCEPTED / CLOSED.
Parent P65-RB.03 remains IN PROGRESS / OPEN. This work does not authorize production deployment.

## 12. Supplemental Work Register — P65-RB.03-24

| Work ID | Description | Status | Acceptance | Evidence |
| --- | --- | --- | --- | --- |
| P65-RB.03-24 | Apache Front Controller and Public Document-Root Hardening under GOV-CR-011 | ACCEPTED / CLOSED — Apache smoke-test scope only | ACC-RB03-24; 11/11 criteria PASS; 12/12 HTTP assertions PASS; 5/5 SHA-256 manifest entries PASS | GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72/PHP 8.4.29; source/report/artifact register/manifest archived in GitHub and Dropbox and read back; no production host/DB change |

Dropbox source snapshot: id:bGi8Yah1SZ0AAAAAAAAAxA revision 4. Design: id:bGi8Yah1SZ0AAAAAAAAAzA revision 2. Report: id:bGi8Yah1SZ0AAAAAAAAAxg revision 5. Artifact register: id:bGi8Yah1SZ0AAAAAAAAAyA revision 7. Work/acceptance register: id:bGi8Yah1SZ0AAAAAAAAAyg revision 4. Integrity manifest MAN-RB03-24-003 v1.2: id:bGi8Yah1SZ0AAAAAAAAA0g revision 1; SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498. GOV-CR-011: id:bGi8Yah1SZ0AAAAAAAAAwg revision 3.


## 13. GOV-006 — P65-RB.03-25 Master Project Register Reconciliation

| Work ID | Description | Status | Acceptance | Evidence |
| --- | --- | --- | --- | --- |
| GOV-006 | Reconcile accepted P65-RB.03-25 work, artifact, acceptance and GOV-CR-012 records across GitHub and Dropbox MPR copies; no audit rerun | ACCEPTED / CLOSED — register synchronization only | 8/8 reconciliation criteria PASS | Existing RB03-25 design/report/artifact/work registers read back; GitHub MPR corrected to mirror Dropbox supplemental register; both MPR copies read back; no hosting/account/DB/production changes |

**Artifact records**
- ART-GOV-006-CR-GH: project-governance/change-requests/GOV-CR-013.md; commit 2504e4e320818dadff1de8a096d3a2e5737d7213.
- ART-GOV-006-REPORT-GH: docs/governance/GOV-006-RB03-25-register-reconciliation-report.md; commit 0b88316dae50be56fc746c95d05e07bd05074cac.
- ART-GOV-006-CR-DB: Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA3g, revision 1.
- ART-GOV-006-REPORT-DB: Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA4A, revision 1.
- Existing P65-RB.03-25 artifact register: docs/stage-9/RB03-25-artifact-register.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA2g revision 1.
- Existing P65-RB.03-25 work/acceptance register: docs/stage-9/RB03-25-work-acceptance-register.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA3A revision 1.

**Acceptance ID:** ACC-GOV-006 — ACCEPTED / CLOSED; 8/8 reconciliation criteria PASS.

**Change Request:** GOV-CR-013 — EXECUTED; ACCEPTED / CLOSED; no reopening of P65-RB.03-25.

Parent P65-RB.03 remains IN PROGRESS / OPEN. P65-RB.03-25 remains ACCEPTED / CLOSED — provider-documentation assessment only. InfinityFree production deployment remains NOT APPROVED.


## 13. Supplemental Work Register — P65-RB.03-25

| Work ID | Description | Status | Acceptance | Evidence |
| --- | --- | --- | --- | --- |
| P65-RB.03-25 | InfinityFree Hosting Compatibility Audit under GOV-CR-012 | ACCEPTED / CLOSED — provider-documentation assessment only | ACC-RB03-25; 9/9 criteria PASS/PASS WITH LIMITATION | GitHub/Dropbox design, report, CR and registers read back; fixed htdocs root conflict and runtime restrictions documented; account-specific behavior UNVERIFIED; no production access or change |

Dropbox Paper: design id:bGi8Yah1SZ0AAAAAAAAA1A revision 1; GOV-CR-012 id:bGi8Yah1SZ0AAAAAAAAA1g revision 1; report id:bGi8Yah1SZ0AAAAAAAAA2A revision 1; artifact register id:bGi8Yah1SZ0AAAAAAAAA2g revision 1; work register id:bGi8Yah1SZ0AAAAAAAAA3A revision 1; change register supplement id:bGi8Yah1SZ0AAAAAAAAAlg revision 13; parent plan id:bGi8Yah1SZ0AAAAAAAAADw revision 31.


## 14. P65-RB.03-26 — Fixed-htdocs Deployment Package Boundary Prototype

| Work ID | Description | Status | Acceptance | Evidence |
| --- | --- | --- | --- | --- |
| P65-RB.03-26 | Fixed-htdocs package-boundary candidate with private PHP subtree, direct-path denial and disposable Apache/PHP 8.4 verification | ACCEPTED / CLOSED — prototype only | ACC-RB03-26; 12/12 criteria PASS | GitHub Actions run 51676462938 SUCCESS; Apache 2.4.72/PHP 8.4.29; 12/12 HTTP assertions PASS; GitHub/Dropbox design, report, CR, artifact/work registers read back; no actual InfinityFree account or production app integration |
| P65-RB.03-27 | Parent execution-ledger reconciliation | Reconcile chronology and dispositions RB03-16 through RB03-26 in the parent plan without reopening accepted work | ACCEPTED / CLOSED — ledger synchronization only | 8/8 criteria PASS; Dropbox parent plan revision 33 and report read-back; GitHub report docs/stage-9/RB03-27-parent-ledger-reconciliation.md |
| P65-RB.03-28 | Integrated PHP controller autoload/bootstrap correction | Correct shared bootstrap mappings for accepted authentication and binding HTTP controllers | ACCEPTED / CLOSED under GOV-CR-015 | GitHub Actions 51684122718 SUCCESS; PHP syntax 6/6; integrated autoload/HTTP assertions 31/31 PASS; 14 classes resolve; PR #1 merged to main; Dropbox report id:bGi8Yah1SZ0AAAAAAAAA9A |
| P65-RB.03-29 | Integrated fixed-htdocs application package | Assemble accepted application modules under private subtree with single public entrypoint and deterministic package build | ACCEPTED / CLOSED under GOV-CR-016 — package and disposable Apache scope only | GitHub Actions 51684772838 and post-merge 51684971124 SUCCESS; 14/14 classes resolve; 10/10 Apache assertions PASS; ZIP artifact 17807952306; PR #2 merged; actual provider account remains unverified |
| P65-RB.03-30 | Master baseline decision and findings reconciliation | Select reconstructed database candidate for technical integration and disposition F01-F08 | ACCEPTED / CLOSED under GOV-CR-017 — technical baseline decision only | RB03-17 candidate selected as NEWLY_RECONSTRUCTED; original Database Master v1.1 remains NOT RECOVERED; F01-F08 dispositions recorded; production schema NOT FROZEN |
| P65-RB.03-31 | Integrated HTTP/database BP-001 and identity-binding E2E | Execute packaged application against disposable MySQL/MariaDB with synthetic accounts and data | ACCEPTED / CLOSED under GOV-CR-018 — integrated vertical-slice scope only | GitHub Actions 51686872503 SUCCESS; each engine PASS 14 HTTP + 9 DB assertions (23/23); final ON_HOLD, four history rows, five audit events, official profile fixture unchanged; PR #5 merged |
| P65-RB.03-32 | Final completeness audit and parent acceptance | Audit completeness, quality, consistency, evidence and internal acceptance for P65-RB.03 | ACCEPTED / CLOSED under GOV-CR-019 — technical reconstruction only | Five mandatory parent gates PASS (5/5); RB03-01 through RB03-31 dispositioned; RB03-05 closed by RB03-31; P65-RB.03 ACCEPTED/CLOSED; production approval NO |
| GOV-007 | Master Project Register Reconciliation | Reconcile GitHub and Dropbox MPR work, artifact, acceptance and change records through RB03-32 without reopening accepted work | ACCEPTED / CLOSED — MPR reconciliation only | GOV-CR-020; 10/10 reconciliation criteria PASS; both MPR copies and six RB03 reports read back; no application or production changes |

**Artifact records**
- ART-RB03-26-CR-GH: project-governance/change-requests/GOV-CR-014.md; blob d870589e4e264112d1a31fe72f7a44aa22229c34.
- ART-RB03-26-PACKAGE-README: reconstruction/rb03-26/package/README.md; blob 2f3e1c7e35f191b4d3b8e4c540fb7d1022d768ac.
- ART-RB03-26-ROOT-HTACCESS: reconstruction/rb03-26/package/htdocs/.htaccess; blob 87888a2a716473e7929a4aa2f969260ff14e0acd.
- ART-RB03-26-INDEX: reconstruction/rb03-26/package/htdocs/index.php; blob a2e2ed63729223b47bf0b60b5ad1cede9ffa5622.
- ART-RB03-26-PRIVATE-HTACCESS: reconstruction/rb03-26/package/htdocs/_simkama_private/.htaccess; blob b66e80882967080d48181b5b53a8be18cc94d610.
- ART-RB03-26-PRIVATE-BOOTSTRAP: reconstruction/rb03-26/package/htdocs/_simkama_private/bootstrap.php; blob 7fad3fba50d335b0a38f8a3196657fd4a797d393.
- ART-RB03-26-TEST: reconstruction/rb03-26/tests/htdocs_package_boundary.sh; blob b47fe783e6733b72e518979f4abdcad5a255d3f5.
- ART-RB03-26-CI: .github/workflows/rb03-26-htdocs-package-boundary.yml; blob 40377debc1d02c84591fc9abc267822d353286a7.
- ART-RB03-26-DESIGN: docs/stage-9/RB03-26-fixed-htdocs-package-boundary.md; blob 6be0bbfa5ebd0bd947130badbb1421070c3753ac.
- ART-RB03-26-REPORT: docs/stage-9/RB03-26-verification-report.md; blob db997540ac809b6620f4fa9d20a650d791fcc9d3.
- ART-RB03-26-ARTIFACT-REGISTER: docs/stage-9/RB03-26-artifact-register.md; blob f3c0b938a007bd7737fb2f963077f7e20139e18f.
- ART-RB03-26-WORK-REGISTER: docs/stage-9/RB03-26-work-acceptance-register.md; blob a3151899c0b12faaf073de123721bf5f2a9cb3b6.

Dropbox Paper: GOV-CR-014 id:bGi8Yah1SZ0AAAAAAAAA4g rev1; design id:bGi8Yah1SZ0AAAAAAAAA5A rev1; report id:bGi8Yah1SZ0AAAAAAAAA5g rev1; artifact register id:bGi8Yah1SZ0AAAAAAAAA6A rev1; work/acceptance register id:bGi8Yah1SZ0AAAAAAAAA6g rev1.
Acceptance ID: ACC-RB03-26 — ACCEPTED / CLOSED; 12/12 criteria PASS.
Production remains NOT APPROVED. Parent P65-RB.03 remains IN PROGRESS / OPEN.


## 18. CMS-003 — CMS Page Management Vertical Slice

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| CMS-003 | CMS Page Management Vertical Slice | Draft create/update, protected preview, separate-actor publish, transactional revisions, audit trail, published-only public JSON read, integrated fixed-htdocs package | ACCEPTED / CLOSED — bounded backend vertical slice only | ACC-CMS-003; 13/13 acceptance criteria PASS; HTTP contract 7/7 PASS; disposable MySQL lifecycle 18/18 PASS; PHP 8.4 lint, package smoke test and artifact upload PASS; PR #7 merged to main commit 1154a335557cbe63d86572058d22cfbc42399ce3. |

**Acceptance ID:** ACC-CMS-003 — ACCEPTED / CLOSED. Canonical final acceptance report: docs/cms/CMS-003-final-acceptance-report.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAABBg (current revision, read back).

**Artifact records**
- reconstruction/cms-003/src/CmsPageService.php
- reconstruction/cms-003/src/CmsPageHttpController.php
- reconstruction/cms-003/tests/http_contract.php
- reconstruction/cms-003/tests/mysql_lifecycle.php
- reconstruction/cms-003/tests/php_lint.sh
- .github/workflows/cms-003-page-management.yml
- docs/cms/CMS-003-page-management-vertical-slice.md
- docs/cms/CMS-003-final-acceptance-report.md
- Integration: reconstruction/rb03-28/bootstrap.php; reconstruction/rb03-19/public/index.php; reconstruction/rb03-29/build_package.sh.

**GitHub package artifact:** cms-003-fixed-htdocs-candidate; artifact ID 17810628108; workflow run 51690120245; 68,556 bytes; SHA-256 30da4cd50b723bd14534a314f94c6dfb1e402be34d81d93d800534c3edce9e5f; expires 23 January 2027.

**Production boundary:** CMS permissions and SYSTEM / SYSTEM / 1 are synthetic test fixtures only. The RB03-17 database remains a reconstructed candidate, not a production schema. Admin browser UI, news/announcements, media, banners, galleries, FAQ, navigation manager, scheduler and rich text remain outside CMS-003. Production migration, hosting certification, deployment and student-data processing remain NOT APPROVED.


**Dropbox archive records:** CMS-003 specification `id:bGi8Yah1SZ0AAAAAAAABBA`; canonical final acceptance report `id:bGi8Yah1SZ0AAAAAAAABBg`; supplementary verification evidence `id:bGi8Yah1SZ0AAAAAAAABCA`; 12-file source snapshot `id:bGi8Yah1SZ0AAAAAAAABDA`; work/artifact/acceptance register supplement `id:bGi8Yah1SZ0AAAAAAAABCg`. All five Paper records and the Dropbox MPR work/artifact/acceptance entries were read back. Nine executable source/test/workflow/integration files in the source snapshot match GitHub byte-for-byte; Markdown content is preserved as readable text with Paper formatting normalization disclosed. The GitHub repository remains the authoritative version-controlled source for executable code; the Actions ZIP is temporary and expires 23 January 2027.


## 19. GOV-008 — CMS Next-Work Scope and Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-008 | CMS Next-Work Scope and Dependency Review | Inspect CMS-001/002/003, current public frontend, CMS JSON endpoint and fixed-htdocs integration; define and register the next bounded CMS work | ACCEPTED / CLOSED — review and registration only | Review artifact: `docs/governance/GOV-008-cms-next-work-scope-dependency-review.md`; GitHub commit `17199f9bf41bedc18e71e77a50fc1eee2d03b652`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABDg`, revision 1; GitHub and Dropbox review artifacts and both MPR records read back successfully; dual-archive verification PASS. |
| CMS-004 | Public CMS Page Rendering Integration | Safe responsive HTML route `/pages/{slug}` backed by CMS-003 published-only service; preserve static homepage/assets and JSON API; escape plain-text content; fixed-htdocs package and clean-fixture controls | ACCEPTED / CLOSED — bounded public rendering and package hygiene correction | ACC-CMS-004: 10/10 original criteria PASS; 8/8 correction criteria PASS. PR #8 merged `bb4e1d1070629382f173c38f09737afdf453afa7`; defect correction PR #9 merged `f646c1497e158251e2eef31150ebebac7bc3e0e9`. Runs 51692358459, 51693590434 and post-merge 51693935526 SUCCESS; HTTP 13/13, MySQL 7/7, Apache post-merge 10/10; clean ZIP fixture exclusion verified. Clean artifact 17812127959 SHA-256 `dbe4ba75cbb9826b8581d3250767793024b911ef5aa43c9841e08fe084e64656`; post-merge artifact 17811951854 SHA-256 `5865bdce3459f58a179ddf05d061912a91a45e232cfde8af3f566ed435fd707e`. GitHub reports/spec and Dropbox source snapshot, correction addendum, final report, register and MPR read-back verified (Paper MPR current revision). Production approval NO. |

**GOV-008 decision:** Internal Product Owner ACCEPTED / CLOSED for scope/dependency review and registration only. CMS-004 was the sole next eligible Work ID and is now ACCEPTED / CLOSED. No subsequent CMS work is active; GOV-009 is next and must complete a separate scope/dependency review before CMS-005 is registered.

**CMS-004 boundary:** No admin dashboard/editor, media, news/announcements, scheduler, rich text, official content, student data, production migration, hosting certification or deployment.

**Latest project position:** CMS-001 through CMS-010 and GOV-009 through GOV-014 are ACCEPTED / CLOSED within their exact scopes. CMS-010 — Public Navigation Management Foundation — is ACCEPTED / CLOSED after PR #21 merge, post-merge MySQL/HTTP 30/30, Playwright 11/11, CMS-003–CMS-009 HTTP regression contracts PASS, clean fixed-htdocs package and integrated RB03-15/16/17/28/29/31 regression validation. CMS-010 provides a permission-aware navigation editor, safe public read API and strict route/PAGE/HTTPS target policy; existing static homepage navigation remains fallback. No CMS-011 or parallel CMS item is registered; a separate scope/dependency review is required before subsequent CMS work. SEO/site settings, public contact, organization/UKM, achievement and media remain DEFERRED. P65-RB.03 remains ACCEPTED / CLOSED for controlled technical reconstruction only. Production approval remains NO.

## 20. GOV-009 — CMS Next-Work Scope and Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-009 | CMS Next-Work Scope and Dependency Review | Review CMS-001–CMS-004, auth/session/RBAC, current frontend and package dependencies; define and register next bounded CMS work | ACCEPTED / CLOSED — review and scope registration only | ACC-GOV-009 10/10 review criteria PASS; GitHub `docs/governance/GOV-009-cms-next-work-scope-dependency-review.md` commit `e47e931d5da5bf8c9d740d0bd9835a2e67a6b4d0`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABKQ` revision 4; MPR work/acceptance/current-position records read back; CMS-005 registered as next eligible item. |
| CMS-005 | Admin Workspace and Page Management UI Foundation | Integrated PHP/IAM admin login/session bootstrap; permission-aware shell; page list/detail/dashboard read APIs; draft editor, protected preview and distinct-actor publish UI; synthetic CI only | ACCEPTED / CLOSED — bounded CMS Pages workspace | ACC-CMS-005 10/10 PASS; PR #13/#15 merged; HTTP 19/19, MySQL 25/25, Chromium 24/24; package and CMS-003/004 regressions PASS; Dropbox/GitHub source, report, package manifest and MPR read back. |

**GOV-009 decision (historical at closure):** ACCEPTED / CLOSED — 10/10 review criteria PASS. CMS-005 was registered as the next eligible item under the approved G1–G8 scope. CMS-005 was subsequently accepted and closed under ACC-CMS-005; GOV-010 then registered CMS-006. No CMS-006 work was active at the time GOV-009 closed.

**GOV-009 archive:** GitHub `docs/governance/GOV-009-cms-next-work-scope-dependency-review.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABKQ` revision 4. Both were read back. Dropbox MPR revision 210 records GOV-009 and CMS-005 state; this GitHub MPR addendum reconciles the GitHub copy to that current position.

**CMS-005 boundary:** Only CMS Pages admin workspace and lifecycle. No review queue, submission/rejection workflow, news, announcements, media, banners, galleries, FAQ, navigation manager, scheduling, rich text, user/role administration, official content, student data, production migration or deployment. Production approval remains NO.


## 21. CMS-005 — Admin Workspace and Page Management UI Foundation

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| CMS-005 | Admin Workspace and Page Management UI Foundation | ACCEPTED / CLOSED — bounded CMS Pages admin workspace | ACC-CMS-005 10/10 criteria PASS; PR #13 merged at `212c377531bce867d4510fcf2e0ff50307423c65`; PR #15 merged at `12b74947c286ce4894d7bb07c153a4e97d4070a3`; CI 51697364243 and 51698219952 SUCCESS; HTTP 19/19; MySQL 25/25; Playwright Chromium 24/24; CMS-003/CMS-004 regressions PASS; post-merge package artifact 17814360796 verified, outer SHA-256 `233813a7c73ee2edc74bc42f031864b573110eab1935a1e149cd9fb811501dd5`, inner ZIP SHA-256 `2a1ced1d2b93526d809ee735188e0a984b20e96f841b1f0f09709be89639ce13`, 61/61 manifest checksums PASS, forbidden fixtures 0; Dropbox package integrity manifest `id:bGi8Yah1SZ0AAAAAAAABOw` revision 2 read back. |

**Final decision:** ACC-CMS-005 — ACCEPTED / CLOSED, 10/10 criteria PASS. GitHub/Dropbox source snapshot, final report, package manifest and MPR records are archived and read back.

**Dropbox archive:** canonical reconciled source snapshot `id:bGi8Yah1SZ0AAAAAAAABgw` revision 1 (accepted main commit `12b74947c286ce4894d7bb07c153a4e97d4070a3`, 18-file manifest); historical source snapshot `id:bGi8Yah1SZ0AAAAAAAABLQ`; final acceptance report `id:bGi8Yah1SZ0AAAAAAAABOQ`; package integrity manifest `id:bGi8Yah1SZ0AAAAAAAABOw` revision 2; Master Project Register `id:bGi8Yah1SZ0AAAAAAAAABw` latest revision read back.

**Production boundary:** synthetic CI principals only. No production role grants, user provisioning, schema migration, official content, student/staff data, hosting upload or deployment. GitHub Pages automatic deployment remains disabled under GOV-CR-022. No CMS-006 is registered; a separate scope/dependency review is required before subsequent CMS work.


## 22. GOV-010 — Post-CMS-005 Next-Work Scope and Dependency Review

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| GOV-010 | Post-CMS-005 Next-Work Scope and Dependency Review | ACCEPTED / CLOSED — governance review only | ACC-GOV-010 10/10 criteria PASS; GitHub `docs/governance/GOV-010-post-cms005-next-work-scope-review.md`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABPQ` revision 1; MPR work/acceptance/current-position records read back. |
| CMS-006 | News and Announcements Publishing Foundation | ACCEPTED / CLOSED — bounded NEWS/ANNOUNCEMENT foundation | ACC-CMS-006 10/10 PASS; PR #17 merged; CMS-006 run 51702697622 SUCCESS; HTTP 8/8, MySQL migration/RBAC/lifecycle/category/publication PASS, Chromium 22 assertions PASS; CMS-003/004/005 regression workflows SUCCESS; post-merge artifact 17814454881 verified (run 51703018384), outer SHA-256 `5d5bfd8868d5bed07ea152b45f725d5c14846a4cf074b2f2b0dac64e25674bac`, inner ZIP SHA-256 `c12f2ca6ef52e032f1c346f22a5a073a97e5b8629b91d8b2b5bde95358fe62de`, 64/64 manifest hashes PASS, CMS-006 test harness directories 0; Dropbox source snapshot parts 1–3 and final report read back. |

**GOV-010 decision:** ACCEPTED / CLOSED — 10/10 review criteria PASS. CMS-006 was registered as the sole next CMS work item and has now been ACCEPTED / CLOSED under ACC-CMS-006. Agenda/Event Management is deferred; CMS-007 is NOT REGISTERED.

**CMS-006 boundary:** News and announcements only. Reuse CMS-005 admin workspace, PHP/IAM session, CSRF and RBAC controls; extend the CMS Page model only after schema verification; provide safe public listing/detail with published-only, expiry, category, pagination and stable ordering. No production role grants, user provisioning, real student/staff data, production migration, hosting upload or deployment.

## 23. CMS-006 — News and Announcements Publishing Foundation

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| CMS-006 | News and Announcements Publishing Foundation | ACCEPTED / CLOSED — bounded NEWS and ANNOUNCEMENT foundation | ACC-CMS-006 10/10 criteria PASS; PR #17 merged at `3c41f7a49eedca4d1bb8d404ded872cd2897c3d0` from source commit `17285e1c7cd6986ccffd5c3d116e3325b64267d6`; CMS-006 run 51702697622 SUCCESS; HTTP 8/8; MySQL migration idempotence/RBAC/lifecycle/type isolation/category snapshots/public filtering/audit PASS; Playwright 22 assertions PASS; CMS-003/004/005 regression workflows SUCCESS; PR artifact 17815539016 and post-merge RB03-29 artifact 17814454881 verified; post-merge outer SHA-256 `5d5bfd8868d5bed07ea152b45f725d5c14846a4cf074b2f2b0dac64e25674bac`, inner ZIP SHA-256 `c12f2ca6ef52e032f1c346f22a5a073a97e5b8629b91d8b2b5bde95358fe62de`, 64/64 manifest checksums PASS, CMS-006 test harness directories 0. |

**GitHub artifacts:** `docs/cms/CMS-006-news-announcements-specification.md`; `reconstruction/cms-006/`; `docs/cms/CMS-006-final-acceptance-report.md`; PR #17.

**Dropbox source snapshot:** Part 1 `id:bGi8Yah1SZ0AAAAAAAABQQ` revision 1; Part 2 `id:bGi8Yah1SZ0AAAAAAAABQw` revision 1; Part 3 `id:bGi8Yah1SZ0AAAAAAAABRQ` revision 1. All three source snapshots were read back.

**Dropbox final acceptance report:** `id:bGi8Yah1SZ0AAAAAAAABSA` revision 6; report and acceptance matrix read back.

**Package integrity:** PR candidate artifact `17815539016` (218,156 bytes; SHA-256 `881e9dec1e6213bbe7f8f87b9b3e2537df7d1dd5b6df20f008fae07dfbaa976e`) and post-merge integrated package artifact `17814454881` (110,971 bytes; outer SHA-256 `5d5bfd8868d5bed07ea152b45f725d5c14846a4cf074b2f2b0dac64e25674bac`; inner ZIP SHA-256 `c12f2ca6ef52e032f1c346f22a5a073a97e5b8629b91d8b2b5bde95358fe62de`); post-merge 64/64 checksums verified; no CMS-006 tests included in runtime package.

**Production boundary:** no production migration, role grants, user provisioning, official content, student/staff data, hosting upload or deployment. CMS-007 is NOT REGISTERED; GOV-011 review is required before subsequent implementation.


## 24. GOV-011 — Post-CMS-006 Agenda and Event Scope/Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-011 | Post-CMS-006 Agenda and Event Scope/Dependency Review | Review CMS-001–CMS-006, event information requirements, event data model, public agenda routes, RBAC, operational registration boundary and package dependencies; define next bounded work | ACCEPTED / CLOSED — governance review only | ACC-GOV-011 10/10 criteria PASS; GitHub `docs/governance/GOV-011-post-cms006-agenda-event-scope-review.md` commit `ca7e61bf7acf2aac08252d5ec07caab9fc1ded53`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABUg` revision 2; GitHub MPR and Dropbox MPR revision 242 read back. |
| CMS-007 | Agenda and Event Information Publishing Foundation | Informational EVENT content type, structured date/time and location metadata, published-only public agenda; no registration/RSVP/attendance or participant data | ACCEPTED / CLOSED — 10/10 gates PASS | PR #18 merged commit `64a2cdabe925023425c4bf38e1474748ad2965b0`; GitHub specification `docs/cms/CMS-007-agenda-event-specification.md`, verification record `docs/cms/CMS-007-verification-record.md`, final acceptance report `docs/cms/CMS-007-final-acceptance-report.md`; Dropbox Paper final acceptance report `id:bGi8Yah1SZ0AAAAAAAABVg`; Dropbox MPR `id:bGi8Yah1SZ0AAAAAAAAABw`; CI run 51709486476 SUCCESS; artifact 17818641131; package manifest 69/69 PASS; production approval NO. |

**GOV-011 final decision:** ACCEPTED / CLOSED — 10/10 scope/dependency review criteria PASS. CMS-007 — Agenda and Event Information Publishing Foundation — is ACCEPTED / CLOSED under the approved informational-only scope. No application implementation is included in GOV-011.

**CMS-007 final decision:** ACCEPTED / CLOSED — ACC-CMS-007 10/10 gates PASS. PR #18 merged, CI and regression evidence verified, package integrity verified, and final report archived in GitHub and Dropbox. GOV-012 subsequently registered CMS-008, which is now separately ACCEPTED / CLOSED under ACC-CMS-008.

**GOV-011 artifact:** GitHub `docs/governance/GOV-011-post-cms006-agenda-event-scope-review.md` commit `ca7e61bf7acf2aac08252d5ec07caab9fc1ded53`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABUg` revision 2. GitHub MPR and Dropbox MPR revision 242 were read back after the closure update.

**CMS-007 boundary candidate:** Informational agenda/event publishing only. No RSVP, registration submission, attendance, capacity, participant records, payments, recurring events, calendar sync, media upload, production role grants, real student/staff data, production migration or deployment. Production approval remains NO.


## 25. GOV-012 — Post-CMS-007 Next-Work Scope and Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-012 | Post-CMS-007 Next-Work Scope and Dependency Review | Review CMS-001–CMS-007 and determine the next bounded CMS work item; assess scholarship, FAQ/contact, organization/UKM, achievement, media/gallery and navigation/SEO dependencies | ACCEPTED / CLOSED — governance review only | ACC-GOV-012 10/10 criteria PASS; GitHub `docs/governance/GOV-012-post-cms007-next-work-scope-review.md` commit `c84818c741472f161bddb244206e7abafa0adc4d`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABWQ`; repository search and baseline review recorded; MPR dual read-back. |
| CMS-008 | Scholarship Information Publishing Foundation | Informational scholarship list/detail, provider and eligibility summaries, required-documents summary, published dates, verified official source URL and last-verified date; no application/selection workflow or applicant data | ACCEPTED / CLOSED — ACC-CMS-008, 10/10 gates PASS | PR #19 merged at 2b88ece23f2b47128abd2132c3bfc22fd1477603; GitHub Actions 51713381236 SUCCESS (PHP/HTTP, MySQL, Chromium and fixed-htdocs package); CMS-008 HTTP 14/14, Chromium 22/22, disposable MySQL lifecycle/RBAC/revision/HTTPS/date-state PASS; artifact 17820610276; outer ZIP SHA-256 8ce242461c12bd3033e7bfedbfb48e7aadfcca8eb4b5b06364096ded2ab93a6a; inner ZIP SHA-256 971e1efb751594655a24fc3c68d1b53462c4c204d175e5e4bc3aa0f974a0c5bd; 74/74 manifest entries independently verified; GitHub/Dropbox final reports and MPR read-back; production approval NO. |

**GOV-012 final decision:** ACCEPTED / CLOSED — 10/10 scope/dependency review criteria PASS. GOV-012 registered CMS-008 as the sole next CMS work item; CMS-008 was subsequently implemented and accepted under ACC-CMS-008, 10/10 gates PASS.

**CMS-008 boundary:** Public scholarship information only. No application form, applicant account, document upload, eligibility screening, ranking, selection, recipient list, disbursement, monitoring, personal applicant data, production migration, role grants, hosting upload or deployment. Official provider/source data must be verified by an authorized content owner before publication. Production approval remains NO.


## 26. CMS-008 — Scholarship Information Publishing Foundation

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| CMS-008 | Scholarship Information Publishing Foundation | ACCEPTED / CLOSED — ACC-CMS-008, 10/10 gates PASS | PR #19 merged to main as 2b88ece23f2b47128abd2132c3bfc22fd1477603; CI 51713381236 SUCCESS (all four jobs); HTTP 14/14; MySQL integration PASS; Chromium 22/22; CMS-003–CMS-007 regression contracts PASS; package artifact 17820610276; outer SHA-256 8ce242461c12bd3033e7bfedbfb48e7aadfcca8eb4b5b06364096ded2ab93a6a; inner fixed-htdocs ZIP SHA-256 971e1efb751594655a24fc3c68d1b53462c4c204d175e5e4bc3aa0f974a0c5bd; 74/74 manifest entries independently verified; GitHub final report docs/cms/CMS-008-final-acceptance-report.md; verification docs/cms/CMS-008-verification-record.md; Dropbox report id:bGi8Yah1SZ0AAAAAAAABbg; Dropbox verification id:bGi8Yah1SZ0AAAAAAAABcA; Dropbox merged-main source snapshot id:bGi8Yah1SZ0AAAAAAAABdA revision 1; Dropbox MPR id:bGi8Yah1SZ0AAAAAAAAABw revision 265 read back. |

**CMS-008 final decision:** ACCEPTED / CLOSED — 10/10 gates PASS. Informational scholarship publication only. No official scholarship records, applicant personal data, applications, screening, selection or recipient workflows were created. No production migration, role grant, user provisioning, hosting upload or deployment was performed. Production approval remains NO.

**Next-work control:** CMS-009 is ACCEPTED / CLOSED. No CMS-010 or other CMS implementation item is active or registered. A separate scope/dependency review is required before any subsequent CMS work is selected and registered. Public contact information and other candidate modules remain deferred.


## 27. GOV-013 and CMS-009 — Post-CMS-008 FAQ Scope and Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-013 | Post-CMS-008 FAQ Scope and Dependency Review | Review CMS-001–CMS-008, existing FAQ page type and authoring, public route coverage, data sufficiency, RBAC, and deferred public contact dependencies | ACCEPTED / CLOSED — governance review only | ACC-GOV-013 10/10 review criteria PASS; GitHub `docs/governance/GOV-013-post-cms008-faq-scope-review.md` commit `8b5e54529eebb26d8d198daff30a9fefabe035b7`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABeg` revision 1; GitHub MPR and Dropbox MPR `id:bGi8Yah1SZ0AAAAAAAAABw` revision 267 read back. |
| CMS-009 | FAQ Public Directory and Discovery Foundation | Public /faq directory and /api/v1/public/faq endpoint over existing FAQ page records; bounded search/category/pagination; canonical /pages/{slug}; homepage navigation; no new schema, permission family or admin lifecycle | ACCEPTED / CLOSED — ACC-CMS-009, 10/10 gates PASS | PR #20 merged as `93b3bc856f99161567a317c941385083a57ff7e9`; post-merge CI 51718941506 SUCCESS (PHP/HTTP, MySQL, fixed-htdocs package); HTTP 12/12; MySQL published-only/filter/search/category/pagination PASS; CMS-003/004/005/008 regressions 51718768296, 51718768293, 51718768479, 51718768369 SUCCESS; Apache/MySQL E2E PASS; artifact 17822735806, 285,138 bytes, SHA-256 `0b5f4cb40aa5868b93ad08710e76eae8b9fb6a345ccea51fc3f044a3a30b660d`; Dropbox spec `id:bGi8Yah1SZ0AAAAAAAABfw`, source snapshot `id:bGi8Yah1SZ0AAAAAAAABgQ`; production approval NO. |

**GOV-013 final decision:** ACCEPTED / CLOSED — 10/10 review criteria PASS. CMS-009 is REGISTERED / NOT STARTED as the sole next CMS implementation item. Public contact information remains DEFERRED pending an authorized content owner and verified official values. Production approval remains NO.

**CMS-009 boundary:** Public FAQ directory and discovery only. Reuse existing FAQ page records, page lifecycle, publication controls, revisions, audit, CMS_PAGE permissions and canonical `/pages/{slug}` detail. No new FAQ table/type/permission family, duplicate authoring lifecycle, contact directory, helpdesk, user-submitted questions, personal-data collection, production migration, role grants, hosting upload or deployment.


## 28. CMS-009 — FAQ Public Directory and Discovery Foundation

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| CMS-009 | FAQ Public Directory and Discovery Foundation | ACCEPTED / CLOSED — 10/10 gates PASS | PR #20 merged to main as `93b3bc856f99161567a317c941385083a57ff7e9`; post-merge CI run `51718941506` SUCCESS with PHP/HTTP, MySQL and fixed-htdocs package jobs PASS; HTTP contract 12/12; MySQL published-only filtering, publication window, search, category, pagination, HTML and JSON PASS; CMS-003/004/005/008 regressions PASS; CMS-004 real Apache/MySQL E2E PASS; artifact `17822735806` SHA-256 `0b5f4cb40aa5868b93ad08710e76eae8b9fb6a345ccea51fc3f044a3a30b660d`; Dropbox specification `id:bGi8Yah1SZ0AAAAAAAABfw` revision 1; merged-main source snapshot `id:bGi8Yah1SZ0AAAAAAAABgQ` revision 1; final acceptance report `docs/cms/CMS-009-final-acceptance-report.md`; production approval NO. |

**CMS-009 final decision:** ACCEPTED / CLOSED — 10/10 gates PASS. Public FAQ directory `/faq` and API `/api/v1/public/faq` reuse existing FAQ page records; detail links use canonical `/pages/{slug}`. No new FAQ schema, migration, content type, permission family or admin lifecycle. No official FAQ answers or contact values were fabricated.

**CMS-009 production boundary:** No production migration, production credentials, real student/staff data, institutional role provisioning, hosting upload or deployment. Production approval remains NO.

**Next-work control:** CMS-010 — Public Navigation Management Foundation — is ACCEPTED / CLOSED. No CMS-011 or parallel CMS work is active or registered. A separate scope/dependency review is required before any subsequent CMS implementation is selected and registered. Production approval remains NO.

## 29. GOV-014 and CMS-010 — Post-CMS-009 Navigation Scope and Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-014 | Post-CMS-009 Scope and Dependency Review | Review CMS-001–CMS-009, public routes, reconstructed navigation persistence, target policy, IAM/RBAC, package boundary and deferred candidates | ACCEPTED / CLOSED — governance review only | ACC-GOV-014 10/10 PASS; GitHub report commit `19e0ca6524d7439302cd165e515678cb7f70a200`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABhw` revision 2; CMS-010 scope and specification archived/read back; MPR synchronized; production approval NO. |
| CMS-010 | Public Navigation Management Foundation | Manage one primary public navigation using reconstructed tables; strict route/PAGE/HTTPS target policy; hierarchy integrity; permission-aware admin and read-only public navigation; preserve static fallback | ACCEPTED / CLOSED — 10/10 gates PASS | PR #21 merged `4ba0606bddfaac48136a255596cb8f6f27338112`; post-merge CI `51726150230` SUCCESS; MySQL/HTTP 30/30; Playwright 11/11; CMS-003–CMS-009 HTTP regression contracts PASS; fixed-htdocs artifact `17825133864`; GitHub/Dropbox spec, source snapshot and final report archived/read back; production approval NO. |
| GOV-017 | Homepage Visual Refresh and Responsive UX | Implement approved Modern University Portal Concept B on the existing public homepage: bright blue/white visual system, hero photography, three university-statistic cards, image-led service cards, clearer public navigation and responsive desktop/mobile layout; preserve non-homepage routes and existing backend/CMS behavior | ACCEPTED / CLOSED — GOV-CR-023; testing deployment accepted | ACC-GOV-017; PR #23 merged at abbad5dfd977a85c857cf13a79a1e81d4739b028; GOV-017 workflow 51733747947 SUCCESS; GOV-016 runtime 51733747903 SUCCESS; CMS-005/008/009 regressions SUCCESS; Railway testing deployment bec8d089-ef28-4660-bfa1-b7b6951a4a8e SUCCESS and service online; MySQL 8.4 and 500 MB volume unchanged; static checks 15/15; stats remain placeholders; production approval NO. |

**GOV-014 final decision:** ACCEPTED / CLOSED — 10/10 review criteria PASS. Navigation management was selected because reconstructed navigation tables exist and the current public route inventory is identifiable. The legacy target helper was replaced/reconciled in the CMS-010 runtime and is not reused unchanged.

**CMS-010 final decision:** ACCEPTED / CLOSED — 10/10 gates PASS under ACC-CMS-010. Implementation, tests, fixed-htdocs package, GitHub/Dropbox archives and MPR records are reconciled. No official institutional menu data or production changes were made.

**CMS-010 boundary:** Public navigation management only. SEO metadata, sitemap.xml, robots.txt, general site settings, contact directory, organization/UKM, achievement, media/gallery, production migration, role grants, hosting upload and deployment are excluded. Existing static public navigation remains the fallback until an approved dataset exists.

**Production approval:** NO.


## 30. CMS-010 — Public Navigation Management Foundation

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| CMS-010 | Public Navigation Management Foundation | ACCEPTED / CLOSED — ACC-CMS-010, 10/10 gates PASS | PR #21 merged to main as `4ba0606bddfaac48136a255596cb8f6f27338112`; post-merge CI `51726150230` SUCCESS (all four jobs); schema provenance 24/24; MySQL/HTTP 30/30; CMS-010 Playwright 11/11; CMS-005 Playwright 24/24; CMS-003–CMS-009 HTTP regressions PASS; fixed-htdocs artifact `17825133864`, 303,494 bytes, outer SHA-256 `6c30093e8671a167fcde4fcef337d0c714fc469e994b3719fabb6e37d460a14e`, inner ZIP SHA-256 `b9198a439ed909adfb69bd9b0110abb7cada48a79ffe3eee9c18348659d27f5e`; Dropbox merged-main source snapshot `id:bGi8Yah1SZ0AAAAAAAABiw` revision 2; supplementary exact-source snapshots `id:bGi8Yah1SZ0AAAAAAAABkQ` rev 2, `id:bGi8Yah1SZ0AAAAAAAABkw` rev 2, `id:bGi8Yah1SZ0AAAAAAAABlw` rev 1; Dropbox final acceptance report `id:bGi8Yah1SZ0AAAAAAAABlQ` revision 2; GitHub verification `docs/cms/CMS-010-verification-record.md`; final report `docs/cms/CMS-010-final-acceptance-report.md`; production approval NO. |

**ACC-CMS-010 final decision:** ACCEPTED / CLOSED — 10/10 gates PASS. CMS-010 implements one primary navigation using reconstructed navigation tables; dedicated read/manage permissions with exact SYSTEM scope; session, CSRF, strict Origin and audit; allowlisted ROUTE/PAGE/HTTPS destinations; bounded hierarchy; permission-aware admin; read-only public API; static homepage fallback. No official menu dataset was seeded or published.

**CMS-010 archive and evidence:** GitHub merge commit `4ba0606bddfaac48136a255596cb8f6f27338112`; post-merge Actions run `51726150230`; artifact `17825133864`. Dropbox merged source snapshot `id:bGi8Yah1SZ0AAAAAAAABiw` revision 2 and three supplementary source parts `id:bGi8Yah1SZ0AAAAAAAABkQ`, `id:bGi8Yah1SZ0AAAAAAAABkw`, `id:bGi8Yah1SZ0AAAAAAAABlw`; final acceptance report `id:bGi8Yah1SZ0AAAAAAAABlQ` revision 2. All five source/report documents were read back. GitHub main contains the specification, implementation, verification record and final acceptance report.

**Next-work control:** CMS-010 is CLOSED. GOV-015 subsequently completed the required scope/dependency review and registered CMS-011 as the sole next CMS implementation item. No other CMS work item is active or registered.

**Production boundary:** No production DDL, production role grants, user provisioning, official navigation publication, real student/staff data, production credentials, hosting upload or deployment. Production approval remains NO.


## 31. GOV-015 — Post-CMS-010 SEO and Next-Work Scope/Dependency Review

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-015 | Post-CMS-010 SEO and Next-Work Scope/Dependency Review | Reconcile CMS-001–CMS-010, inspect current public rendering, content metadata, route inventory, sitemap/robots and canonical-origin prerequisites; select at most one bounded next CMS work item | ACCEPTED / CLOSED — ACC-GOV-015, 10/10 review criteria PASS | GitHub `docs/governance/GOV-015-post-cms010-seo-next-work-scope-review.md`, commit `a94250ae34c1baa98ccb99c7933a21ff7c1c929f`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABow` revision 1; GitHub/Dropbox MPR read-back; production approval NO. |

**ACC-GOV-015 final decision:** ACCEPTED / CLOSED — 10/10 review criteria PASS. CMS-001/CMS-002 explicitly require per-page SEO metadata, canonical URLs, sitemap and publication-aware indexing. The current schema/revision model and admin form lack SEO title/description fields; no `robots.txt` or `sitemap.xml` implementation exists. Existing public routes and publication-window predicates provide a bounded implementation base.

**CMS-011 selection:** SEO Metadata and Indexing Foundation — REGISTERED / NOT STARTED as the sole next CMS implementation item. Scope: shared SEO title/meta-description fields, revision snapshots, permission-aware editor controls, escaped title/description/canonical metadata, publication-aware `/sitemap.xml` and `/robots.txt`, explicit `PUBLIC_CANONICAL_ORIGIN` configuration, disposable database and regression validation. Ten implementation gates are specified in GOV-015.

**CMS-011 exclusions and prerequisites:** Social sharing image upload/selection and media/gallery remain deferred pending media storage/privacy review. General site settings and official identity/contact values remain deferred. Production canonical URLs require an institutionally verified HTTPS origin; missing or invalid origin must fail closed. CI may use an isolated synthetic HTTPS origin. No official hostname is asserted.

**Next-work control:** CMS-011 is the sole registered next CMS implementation item. No CMS-012 or parallel CMS work is registered or active. Do not begin CMS-011 until GOV-015 is accepted and both MPR copies are reconciled and read back. GOV-015 is now CLOSED; CMS-011 is not yet started.

**Production boundary:** No production DDL, role grants, user provisioning, official content publication, production credentials, hosting upload, DNS/SSL or deployment. Production approval remains NO.

## 32. CMS-011 — SEO Metadata and Indexing Foundation

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| CMS-011 | SEO Metadata and Indexing Foundation | Shared SEO title/meta description, revision snapshots, canonical public metadata, publication-aware sitemap and robots directives using explicit canonical-origin configuration | REGISTERED / NOT STARTED — sole next CMS implementation item | Registered by GOV-015 / ACC-GOV-015. Specification and implementation evidence to be produced in CMS-011. Production approval NO. |

**CMS-011 work control:** CMS-011 has not started. No CMS-012 or parallel implementation is authorized. Production approval remains NO.

## 33. GOV-016 — Railway Testing Deployment Foundation

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-016 | Railway Testing Deployment Foundation | Prepare a reproducible Apache/PHP 8.4 fixed-htdocs container and isolated testing deployment; validate package, homepage and private-source boundaries while preserving the existing MySQL testing service | ACCEPTED / CLOSED — ACC-GOV-016, 8/8 criteria PASS | GitHub `docs/governance/GOV-016-railway-testing-deployment-foundation-final-acceptance.md`, commit `c49081d180e5a903ae66983068b9254ad9ec903b`; PR #22 merged commit `5ab35f93d83028aa960253d188ef019c4658e8f2`; CI run `51730470892` SUCCESS; Railway deployment `92236b99-ec5c-401c-858d-930887266644` SUCCESS; homepage verifier `f316195b-655a-4df1-8387-5a1529fdeb1b` VERIFIED; private-source verifier `358c78e5-f9a1-4801-8764-207fca98a7f9` VERIFIED (403). Preview: https://simkama-web-preview-testing.up.railway.app/. Existing MySQL service and 500 MB volume preserved. Production approval NO. |

**Work boundary:** GOV-016 is infrastructure preparation for a separate testing application service. It does not start CMS-011 implementation, alter the MySQL service or its volume, apply schema migrations, add production credentials, provision university users, publish official data, configure the production domain or deploy to production. CMS-011 remains REGISTERED / NOT STARTED. No parallel CMS work is authorized.

**ACC-GOV-016 final decision:** ACCEPTED / CLOSED — 8/8 criteria PASS. The PHP 8.4 Apache fixed-htdocs Docker image builds in CI and runs as a separate Railway testing service. Public homepage browser verification passed; private bootstrap access returned HTTP 403. Existing `mysql84-simkama` deployment and `simkama-mysql84-data` 500 MB volume remain unchanged. The application preview has no database variables configured; database-backed routes are not certified. Production approval remains NO.

**Preview URL:** https://simkama-web-preview-testing.up.railway.app/

**Current work control:** GOV-016 is CLOSED. CMS-011 remains REGISTERED / NOT STARTED as the sole next CMS implementation item. No other CMS work is active or registered. Production approval remains NO.


## 34. GOV-017 — Homepage Visual Refresh and Responsive UX

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-017 | Homepage Visual Refresh and Responsive UX | Implement approved Modern University Portal Concept B on the existing public homepage: bright blue/white visual system, hero photography, three university-statistic cards, image-led service cards, clearer public navigation and responsive desktop/mobile layout; preserve non-homepage routes and existing backend/CMS behavior | ACCEPTED / CLOSED — GOV-CR-023 | PR #23 merged; GOV-017 CI and regressions SUCCESS; Railway testing deployment SUCCESS; source snapshot and final report archived/read back; production approval NO. |

**Status:** ACCEPTED / CLOSED under GOV-CR-023 — bounded homepage frontend and Railway testing deployment only. **Work boundary:** GOV-017 does not start or modify CMS-011, which remains REGISTERED / NOT STARTED. No database/API/backend/auth/CMS changes, new standalone service pages, real student data, Admin Kemahasiswaan import/export, Super Admin media controls, production credentials, hosting upload or production deployment are included. Statistics remain neutral placeholders until a separately authorized student-data import/API integration is completed.

**Acceptance evidence:** GitHub PR #23 merged at `abbad5dfd977a85c857cf13a79a1e81d4739b028`; GOV-017 workflow 51733747947 SUCCESS; GOV-016 runtime 51733747903 SUCCESS; CMS-005/008/009 regressions SUCCESS; Railway deployment `bec8d089-ef28-4660-bfa1-b7b6951a4a8e` SUCCESS; Dropbox source snapshot `id:bGi8Yah1SZ0AAAAAAAABqQ` and final acceptance report `id:bGi8Yah1SZ0AAAAAAAABqw` read back.
**Production approval:** NO.

## 35. GOV-018 — Page, Route, and Role Inventory Audit

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-018 | SIMKAMA Page, Route, and Role Inventory Audit | Reconcile the current public route families, browser-facing page files, login surfaces, accepted role model, and authorization boundary before further visual redesign | ACCEPTED / CLOSED — repository/specification inventory only | 10/10 audit gates PASS; report `docs/governance/GOV-018-page-route-role-inventory-audit.md`; main baseline `f95b215e164c7ce33ee30b1ea3ed0972eab8e1e2`; no application, DB, IAM, Railway or production mutation. Live visual/browser inspection not claimed. |

**GOV-018 final decision:** ACCEPTED / CLOSED — 10/10 audit gates PASS for repository/specification inventory only. Its route and frontend findings remain valid within the audit date and scope. Its preliminary role-catalogue conclusion is superseded by the later owner-approved IAM-001 specification: exactly seven primary authenticated roles are approved (Super Admin, Admin Kemahasiswaan, Pimpinan, Admin Prodi, Operator ORMAWA, Mahasiswa, Alumni); Content Reviewer is an optional workflow capability, and Public Visitor is unauthenticated. IAM-001 is the current product role baseline, not production authorization. The current frontend inventory remains limited to the routes and login surfaces recorded by GOV-018; it does not prove operational dashboards for every role. GOV-017 and GOV-020 remain closed within their testing-UI scopes; CMS-011 remains the sole registered next CMS implementation item. Production approval remains NO.

**Subsequent GOV-019 closure note:** The Railway testing runtime and canonical database compatibility repair is ACCEPTED / CLOSED within its bounded testing scope. Final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` is SUCCESS; 8/8 public route/API checks PASS; the existing database schema and MySQL volume were preserved. CMS-011 remains the sole next CMS implementation item; no real Admin account, content import or production migration is implied.


## 36. GOV-019 — CMS Runtime and Database Compatibility Repair

| Work ID | Work item | Status | Acceptance / evidence |
| --- | --- | --- | --- |
| GOV-019 | SIMKAMA CMS Runtime and Canonical Database Compatibility Repair | ACCEPTED / CLOSED — bounded Railway testing runtime repair only | ACC-GOV-019 10/10 bounded checks PASS; PR #27/#28/#29 merged; final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823` SUCCESS; 253 SQL statements, 75 canonical testing tables; 8/8 public route/API verifiers PASS; login integration verifier `7828c2b5-6897-4f76-a98d-ab256fde927f` VERIFIED; existing `simkama_test` schema and MySQL volume preserved; production approval NO. |

**Root cause:** The live `simkama_test` database used a different table naming model from the canonical RB03-17/CMS application contract. Required canonical tables were absent, and the PHP image did not explicitly include the `mbstring` runtime dependency used by navigation. The 503 responses were generated by the shared backend bootstrap and controller error handling.

**Correction:** The existing schema was preserved. A separate testing schema `simkama_canonical_test_20261225` was provisioned from the reconstructed RB03-17 candidate plus CMS-005/006/007/008 and RB03-18/21 testing deltas. 253 SQL statements created 75 tables. The Railway testing service now targets this schema. PHP `mysqli`, `pdo_mysql` and `mbstring` are build-asserted; the Oniguruma runtime library is retained. Safe runtime diagnostics and package checks were added. The temporary bootstrap route and SQL bundle were removed from the deployed package after provisioning.

**Final route evidence:** `/`, `/admin.html`, `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq` and `/api/v1/public/navigation` each returned HTTP 200 on final deployment `58c5f6e0-3571-45c5-911b-40e99cc33823`. The Admin login API successfully queried the canonical IAM/throttle/audit dependencies and returned HTTP 401 for a deliberately nonexistent test identity, not HTTP 503.

**Preservation and limits:** The existing `simkama_test` schema (63 tables) and MySQL volume `9c2bfae2-c876-4595-97c5-8909a33de206` were not deleted, reset or modified. CMS migrations added 20 CMS permission-catalog entries; no users, role grants, role assignments, data scopes, student records or institutional content were seeded/copied. CMS public pages currently render with empty content. A valid institutional Admin login has not been tested because no real account was provisioned. Backup schedule remains unconfigured. The canonical schema is testing-only; production approval NO.

**Change control:** GOV-CR-024. PR #27 merged as `5e9efadd368df89d3e8c7152efc02d3d95aadf9c`; PR #28 merged as `a62c187fe80ec98034f948eae1de14814709a13c`; PR #29 merged as `8951bf0f0e402c803f563d130979d169d9fbd2b6`. Final acceptance report: GitHub `docs/governance/GOV-019-cms-runtime-database-compatibility-final-acceptance.md`, commit `11d6978870aab2ee16a9761b3f3f0f5bcb657a4b`; Dropbox Paper `id:bGi8Yah1SZ0AAAAAAAABrQ` revision 1.

**Final decision:** ACCEPTED / CLOSED for the bounded testing runtime, canonical database connectivity, public CMS route rendering, public navigation API and login-backend database integration. CMS-011 remains the sole next CMS implementation item and remains NOT STARTED. Real Admin account provisioning, official content import, production database migration, production credentials and production deployment remain outside this acceptance and require separate approval.

## 37. IAM-001 — Seven-Role Authorization and Permission Baseline

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| IAM-001 | Seven-Role Authorization and Permission Baseline | Establish the owner-approved seven primary authenticated roles, role boundaries, RBAC plus exact data scopes, module/action permission matrix, segregation of duties, role assignment lifecycle and minimum permission-code catalogue | ACCEPTED / CLOSED — product design specification only; production IAM NOT ACCEPTED | GitHub PR #33 merged; merge commit `c111cb159c29895eee97913aa3453ca07b3554f8`; source `docs/governance/IAM-001-seven-role-permission-baseline.md`; source read-back verified on main. No application code, DB, account, role grant, permission seed or Railway resource changed. |

**Binding product role decision:** Exactly seven primary authenticated roles are approved: Super Admin, Admin Kemahasiswaan, Pimpinan, Admin Prodi, Operator ORMAWA, Mahasiswa, and Alumni. This explicit owner decision supersedes the earlier 13-role draft and supersedes the conflicting GOV-018 section 4 statement that the seven-role list was unverified. GOV-018 remains closed for its route/source inventory; only its role-catalogue conclusion is superseded by IAM-001. Content Reviewer remains an optional workflow capability and is not an eighth primary role. Public Visitor remains unauthenticated and is not a role.

**Authorization controls:** RBAC plus exact data scope; default deny; server-side enforcement on every protected API/object; explicit permission codes; scoped data access; no role-name-only authorization; no self-approval; independent approval for privileged grants; auditable workflow decisions; multiple assignments require explicit active context. The permission matrix is a product baseline and must not be interpreted as institutional delegation or production authorization.

**Deferred production prerequisites:** Confirm the actual delegation of authority against approved university regulations/SK; map every API and existing IAM implementation to the matrix; execute positive and negative authorization tests for all seven roles and scopes; validate privileged-role dual control and revocation behavior. No production account, role assignment, student data access or permission seed is authorized by IAM-001.

**Work control:** IAM-001 is CLOSED at the specification/documentation level. The next implementation sequence remains governed by the existing register; IAM-001 does not silently authorize dashboard development or production IAM provisioning. CMS-011 remains the sole registered next CMS implementation item unless a separately approved change request changes that sequence.

**Production approval:** NO.


**IAM-001 dual-archive closure addendum — 25 December 2026:** Complete source also archived to Dropbox Paper, `id:bGi8Yah1SZ0AAAAAAAABrw`, revision 1, at `/Paper Docs/SIMKAMA UNBAN — IAM-001 Seven-Role Permission Baseline.paper`. Source read-back confirms all seven role identifiers and the permission matrix. Dropbox Master Project Register `id:bGi8Yah1SZ0AAAAAAAABw` updated with IAM-001 work, artifact and acceptance records; final revision 333 read back. GitHub source and MPR read-back verified. Archive verification PASS.


## 38. GOV-020 — Public Page Navigation and Official University Emblem

| Work ID | Work item | Scope / deliverable | Status | Acceptance / evidence |
| --- | --- | --- | --- | --- |
| GOV-020 | Public Page Navigation and Official University Emblem | Consistent navigation across Beranda, Berita, Pengumuman, Agenda, Beasiswa and FAQ; replace temporary monograms with the exact user-supplied official university emblem; preserve route-specific CMS publication and data boundaries | ACCEPTED / CLOSED — Railway testing UI only | PR #32 merged at `ce5d9b83c9516b5e1556e03c9ba6f15feffaa3de`; 21/21 final-head GitHub Actions checks PASS; Railway testing deployment `1f728f06-3aca-4102-b77b-07d818977eae` SUCCESS; browser verifier `6f0f9960-4414-4fd7-8ded-f6a9f658086b` VERIFIED across all six public destinations; official emblem asset verifier `d0c6b828-5d54-4ff4-89eb-84e41955be34` VERIFIED (HTTP 200). |

**Boundary:** CMS pages have distinct destinations and shared navigation; institutional news, announcements and other content remain empty until authorized publication. No content import, credentials, roles, schema, production hosting or production deployment were changed. Production approval remains NO.

**Dual-archive evidence:** GitHub PR #32 and official asset `assets/logo-universitas-bandung.webp`; Dropbox GOV-020 scope, artifact and acceptance supplements; Master Project Register Dropbox revision 334 and GitHub main read-back reconciliation.
