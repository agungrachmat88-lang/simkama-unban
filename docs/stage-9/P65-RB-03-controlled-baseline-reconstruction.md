# P65-RB.03 — Controlled Baseline Reconstruction and Continuity Plan

Work ID: P65-RB.03
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Owner: AI project delivery (internal delegated PO authority)
Parent: Pekerjaan 65 (OPEN)
Repository: agungrachmat88-lang/simkama-unban

## 1. Decision
Continue SIMKAMA UNBAN through controlled baseline reconstruction. Do not restart or invalidate previously accepted work. This work item establishes a traceable, buildable replacement baseline only where original source artifacts cannot be recovered. Reconstructed artifacts must never be represented as original P64 v1.2, P65 v1.1, or Database Master v1.1.

## 2. Recovery results and evidence
- GitHub main at 6ebac2bdd845d6ccca638f3fdae869d45d47e65b contains governance, CMS-001, CMS-002, P65-RB.01, P65-RB.02 and a small static frontend; no P64/P65 application source ZIP or Database Master v1.1 SQL was present in the inspected tree.
- GitHub branch feature/railway-private-php-runner-v1.2 at 789aa416dc7a8e95e66b69454fd6d2a334e81eef contains railway-runner/Dockerfile, README, railway.json and tests/railway_runner.php. This is preserved as a test-runner asset, not the missing application.
- GitHub branch feature/homepage-login was also enumerated; no release or Actions artifacts were available (releases=[]; actions artifacts total_count=0).
- Dropbox name/content searches previously found the accepted P65-RB.01 and P65-RB.02 Papers, but no P64 source package or Database Master v1.1. Restore-event pagination inspected the recent and preceding pages; events showed Paper additions/edits, not deletion or movement of the missing source packages. This is not proof of permanent deletion.
- Accepted specifications and audit records remain authoritative: CMS-001, CMS-002, P65-RB.01 and P65-RB.02.

## 3. Scope
1. Preserve all previously CLOSED Work IDs and their artifacts.
2. Establish a new provenance-controlled source baseline, based only on verified repository files, accepted specifications, and explicit technical decisions.
3. Reconstruct the PHP application in a new versioned directory/package; do not overwrite legacy or accepted artifacts.
4. Reconstruct database design from verified evidence. Keep DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql (if recovered later), database_lengkap.sql (legacy), and any new reconstructed schema separate. Never merge or execute them without a migration review.
5. Reuse the discovered Railway PHP/PDO MySQL runner only as an isolated test harness after reviewing its code and secret-handling.
6. Create manifest, SHA-256 checksums, build/run instructions, environment requirements, automated validation, test evidence, and known limitations.
7. Archive source and evidence in GitHub and Dropbox; verify both by read-back. Do not claim Mac local backup.
8. No production migration, production data access, or deployment in this Work ID.

## 4. Provenance classification
Every file must be labeled one of: RECOVERED_ORIGINAL, VERIFIED_COPY, DERIVED_FROM_ACCEPTED_SPEC, NEWLY_RECONSTRUCTED, or UNRESOLVED. Record source path/ref, commit/blob SHA or Paper doc/revision, transformation, and SHA-256. No guessed institutional facts, role authorities, student identifiers, or permissions.

## 5. Technical baseline
Target a modular PHP monolith with PDO and MySQL/MariaDB compatibility. Keep the final shared-hosting deployment profile free of mandatory Node.js runtime, SSH, Git, or remote database assumptions. Verify actual hosting versions/capabilities before freezing deployment configuration. Default-deny authorization, server-side permission enforcement, separation of duties, prepared statements, CSRF protection, secure session handling, audit trail, and privacy-by-design are mandatory.

## 6. Execution sequence
- RB03-01: provenance inventory and recovery boundary — ACCEPTED / CLOSED; evidence: `docs/stage-9/RB03-01-baseline-inventory-recovery-boundary.md`.
- RB03-02: inspect and preserve runner branch assets; identify safe reuse — ACCEPTED / CLOSED; evidence: `docs/stage-9/RB03-02-runner-audit-hardening-verification.md`.
- RB03-03: reconstruct application skeleton and module boundaries from accepted specs — ACCEPTED / CLOSED; source: reconstruction/rb03-03/; evidence: RB03-03 design and verification reports archived in GitHub and Dropbox.
- RB03-04: reconcile domain model and database schema; explicitly flag unresolved institutional authority/data definitions — ACCEPTED / CLOSED (reconciliation scope only); evidence: docs/stage-9/RB03-04-domain-schema-reconciliation.md and docs/stage-9/RB03-04-verification-report.md. Physical schema remains NOT FROZEN.
- RB03-05: BP-001/WF-001 vertical-slice implementation — READY FOR CONTROLLED TECHNICAL IMPLEMENTATION against the accepted reconstructed candidate, using synthetic fixtures and disposable MySQL/MariaDB only. Official university authority, organizational scope and institutional master data are PENDING_EXTERNAL_VERIFICATION. The earlier P65-RB.03-05-GATE remains preserved as a historical assessment; its original readiness decision is superseded for current planning by GOV-CR-003 and accepted RB03-17 candidate. No production execution or institutional seed data is authorized.
- RB03-06: isolated static/runtime/security-boundary tests — ACCEPTED / CLOSED (test scope only); 16/16 PHP lint, 22/22 CLI assertions, 4/4 local HTTP route checks, 16/16 source Git blob identities; report archived in GitHub and Dropbox. No MySQL, authentication/RBAC, production hosting, or business workflow test claimed.
- RB03-07: reproducible baseline package, 21-file SHA-256 manifest, ZIP integrity verification, GitHub and Dropbox dual archive — ACCEPTED / CLOSED (package/archive scope only); evidence: docs/stage-9/RB03-07-package-and-archive-verification-report.md and Dropbox Paper report id:bGi8Yah1SZ0AAAAAAAAAKw.
- RB03-08: controlled recovery/restore drill, clean extraction, 21/21 SHA-256 validation, Dropbox content_hash comparison — ACCEPTED / CLOSED (scope and direct Dropbox download limitation documented); evidence: docs/stage-9/RB03-08-recovery-restore-verification-report.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAALw.
- RB03-09: parent acceptance readiness assessment — ACCEPTED / CLOSED (assessment only); G1 Completeness FAIL, G2 Quality PASS WITH LIMITATIONS, G3 Consistency FAIL, G4 Evidence PASS WITH LIMITATIONS, G5 Acceptance FAIL. Parent remains IN PROGRESS / OPEN; evidence: docs/stage-9/RB03-09-parent-acceptance-readiness-assessment.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAMQ.
- RB03-10: expanded historical artifact recovery search across Dropbox, Project/Library and GitHub — ACCEPTED / CLOSED (search/inventory only); originals P64 v1.2, P65 v1.1 and Database Master v1.1 remain NOT RECOVERED; evidence: docs/stage-9/RB03-10-historical-artifact-recovery-expansion.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAMw.
- RB03-11: candidate database baseline package and static verification — ACCEPTED / CLOSED (package scope only); 56 tables, 415 columns, 56 PK, 53 FK, 86 explicit indexes + 4 inline; 6/6 payload hashes PASS; dual archive verified. Candidate remains NOT FROZEN / NOT EXECUTED; embedded validation checksum field remains UNRECONCILED. Evidence: docs/stage-9/RB03-11-candidate-database-baseline-verification-report.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAQA.
- RB03-12: checksum provenance reconciliation and disposable MySQL 8.0.46 runtime verification — ACCEPTED / CLOSED (assessment/runtime scope only); import PASS, 56/415/56/53 metadata, 141 indexes, FK/UNIQUE smoke tests PASS; embedded checksum subject remains UNRESOLVED. Evidence: docs/stage-9/RB03-12-checksum-and-mysql-runtime-verification-report.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAARg.
- RB03-13: isolated MariaDB 10.11 compatibility verification — ACCEPTED / CLOSED (disposable runtime scope only); 56/415/56/53 metadata, 141 indexes, DDL/FK/UNIQUE smoke tests PASS; candidate remains NOT FROZEN / NOT EXECUTED. Evidence: docs/stage-9/RB03-13-mariadb-compatibility-verification-report.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAASg.
- RB03-14: FK hardening delta v1.0 — ACCEPTED / CLOSED (proposal and disposable test only); eight actor/period FKs tested on MySQL 8.0.46 and MariaDB 10.11.20; FK count 53→61 on both; no production application. Evidence: docs/stage-9/RB03-14-fk-hardening-dual-engine-verification-report.md and Dropbox Paper doc_ref id:bGi8Yah1SZ0AAAAAAAAAUg.
- RB03-15: identity uniqueness, polymorphic-reference guard, CMS persistence delta and checksum-provenance disposition — ACCEPTED / CLOSED (candidate design and disposable dual-engine verification only); MySQL 8.0.46 and MariaDB 10.11.20 both PASS 16/16 assertions, 64 tables/485 columns/73 FKs/168 indexes; historical untyped checksum retained as UNTRUSTED/UNRESOLVED; no production schema freeze. Evidence: docs/stage-9/RB03-15-identity-cms-checksum-verification-report.md and Dropbox Paper docs id:bGi8Yah1SZ0AAAAAAAAAXA / id:bGi8Yah1SZ0AAAAAAAAAXg.
- RB03-16: IAM authentication, session, CSRF, identity/IP throttling, exact-scope RBAC, SoD guard and security audit foundation — ACCEPTED / CLOSED under GOV-CR-002 (candidate/disposable test scope only). MySQL 8.0.46 and MariaDB 10.11.20: 65 tables, 492 columns, 73 FKs, 169 indexes; 19/19 assertions PASS on each engine; GitHub/Dropbox source, design, report, manifest and CI evidence archived/read back. No production use, institutional role/permission/account seeding, or BP-001 workflow execution.
- RB03-17: consolidated reconstructed baseline and provenance release — ACCEPTED / CLOSED under GOV-CR-003. Candidate SIMKAMA-DB-CANDIDATE-RB03-17 v1.0.0 is NEWLY_RECONSTRUCTED from exact archived component blobs; MySQL 8.0.46 and MariaDB 10.11.20 both PASS 24/24 assertions with 65 tables, 492 columns, 73 FKs and 169 secondary indexes; GitHub/Dropbox source, report, manifest, JSON and ZIP evidence read back. Not original historical P64/P65/Database Master v1.1; not production approved.
- RB03-18: BP-001/WF-001 profile-correction vertical slice — ACCEPTED / CLOSED under GOV-CR-004. MySQL 8.0.46 and MariaDB 10.11.20 each PASS 19/19 integration assertions; 15/15 acceptance criteria PASS; 67 tables, 516 columns, 78 FKs, 175 indexes; synthetic request reaches ON_HOLD where formal authority is unverified; source/report/manifest/CI evidence dual-archived and read back. No official master-data mutation or production deployment.
- Parent P65-RB.03 remains IN PROGRESS / OPEN. P65-RB.03-05 historical readiness decision remains recorded as a prior assessment. Current execution uses PENDING_EXTERNAL_VERIFICATION for university-owned authority/master-data inputs. P65-RB.03-05 is READY FOR CONTROLLED TECHNICAL IMPLEMENTATION using synthetic fixtures against the accepted candidate. No official authority is inferred or fabricated.
- RB03-09: five-gate parent acceptance and close only when all applicable evidence passes.

## 7. Acceptance gates
Completeness: required files, modules and docs exist.
Quality: code review, static checks, security checks and runtime tests pass where executable.
Consistency: implementation matches accepted specs and schema contracts.
Evidence: logs, test outputs, manifest and checksums are reproducible.
Acceptance: internal PO decision recorded; external institutional approvals remain outside AI authority.

## 8. Explicit limitations / blockers
- Original P64 v1.2 source package, P65 v1.1 ZIP and Database Master v1.1 SQL are not currently recovered from inspected locations.
- No claim is made that their original contents have been reconstructed.
- No MySQL runtime or production hosting validation is implied by the presence of a test runner.
- Institutional master data, official authority, identity scope and permission assignments must remain configurable/awaiting institutional verification; never fabricate them.
- Parent Pekerjaan 65 remains OPEN until implementation and validation work is completed.

## 9. Change and recovery control
If original artifacts are later found, preserve the reconstructed baseline and compare them file-by-file using hashes and semantic diff. Adopt original material only through a documented change/reconciliation; never silently replace the reconstructed baseline. CLOSED prior work is not reopened unless a concrete defect is proven.

## 10. Current decision
P65-RB.03 is OPEN / IN PROGRESS. This plan is an accepted execution baseline for continuity, not a claim that application reconstruction or Pekerjaan 65 is complete.

- RB03-19: BP-001/WF-001 HTTP application integration and end-to-end boundary verification — ACCEPTED / CLOSED under GOV-CR-005. HTTP request/response/controller and fail-closed public entry point integrated with RB03-16/RB03-18; PHP 8.4 syntax checks PASS; 26/26 synthetic HTTP assertions PASS; session cookie, CSRF, server-derived actor, spoofing rejection, body bounds, generic errors and security headers verified; GitHub/Dropbox source, report, runtime JSON and SHA list read back. No production DB/hosting or official data mutation.
- RB03-20: Authentication and session HTTP endpoints — ACCEPTED / CLOSED under GOV-CR-006. HTTPS-only exact APP_ORIGIN login/logout, RB03-16 AuthenticationService/LoginThrottle/SessionManager/SecureCookie composition, Secure/HttpOnly host-only cookie, one-time CSRF delivery, CSRF-protected logout/revocation, generic credential failures and no bearer in JSON; PHP 8.4 syntax PASS; 24/24 synthetic assertions PASS; GitHub/Dropbox source, report, runtime JSON and SHA read back. No live account, production credential, production DB/hosting or institutional seed.
- RB03-21: Verified user-to-student identity binding and self-service scope guard — ACCEPTED / CLOSED under GOV-CR-007. Separate one-to-one binding and append-only history tables, transactional create/verify/revoke manager, distinct verifier/SoD, verified-source resolver, exact-scope self-service guard and facade delivered. MySQL 8.0.46 and MariaDB 10.11.20 each PASS 24/24 assertions; 69 tables, 540 columns, 84 FKs, 182 indexes; audit-failure rollback, uniqueness, expiry/revocation/pending denial and legacy-field isolation verified; GitHub/Dropbox source/report/JSON/SHA read back. No official binding or production data seeded.
- RB03-22: BP-001 self-service and staff binding HTTP API integration — ACCEPTED / CLOSED under GOV-CR-008. BindingHttpController exposes self-service draft and staff create/verify/revoke routes with session-cookie authentication, CSRF, session-derived actor, explicit rejection of client student_id on self-service, exact-scope/SoD delegation and fail-closed binding behavior. GitHub Actions run 51597802253 SUCCESS; MySQL 8.0.46 and MariaDB 10.11.20 each pass 25/25 HTTP assertions and 24/24 RB03-21 persistence regression assertions; 15/15 acceptance criteria PASS; source/report/JSON/SHA/artifact inventory stored in GitHub/Dropbox and read back. No official binding or production data.
- GOV-CR-009: post-closure correction of stale RB03-22 README lifecycle metadata — ACCEPTED / CLOSED; README GitHub and Dropbox snapshot now agree on ACCEPTED / CLOSED while retaining NEWLY_RECONSTRUCTED provenance; no functional code changed. Verification report archived in GitHub and Dropbox. P65-RB.03-22 remains ACCEPTED / CLOSED.
- RB03-23: application entrypoint bootstrap root correction — ACCEPTED / CLOSED under GOV-CR-010. Corrected repository-root resolution from dirname(__DIR__) to dirname(__DIR__, 3); added deterministic include-path regression and PHP 8.4 CI. GitHub Actions run 51668823048 SUCCESS; PHP 8.4.29 syntax checks PASS; 13/13 bootstrap assertions PASS, 0 FAIL; source/report/artifact register archived in GitHub and Dropbox and read back. No production DB, hosting or live-user test. Parent P65-RB.03 remains IN PROGRESS / OPEN.
- RB03-24: Apache front-controller and public document-root hardening — ACCEPTED / CLOSED under GOV-CR-011. Added Apache 2.4 .htaccess with mod_rewrite front-controller routing, no directory listing/MultiViews, hidden/source/config/database/archive denial, and direct non-entry PHP denial; public DocumentRoot contract is reconstruction/rb03-19/public. GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72/PHP 8.4.29; 12/12 HTTP assertions PASS, 0 FAIL; GitHub/Dropbox source, design, report, registers and integrity manifest read back; MAN-RB03-24-003 v1.2 SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498; 5/5 file hashes, blob identities and byte sizes verified. InfinityFree capabilities remain UNVERIFIED; no production hosting or DB change. Parent P65-RB.03 remains IN PROGRESS / OPEN.
