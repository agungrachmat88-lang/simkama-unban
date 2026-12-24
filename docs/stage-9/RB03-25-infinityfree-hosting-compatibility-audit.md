# P65-RB.03-25 — InfinityFree Hosting Compatibility Audit

Work ID: P65-RB.03-25
Change Request: GOV-CR-012
Version: 1.0
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED (evidence-based assessment)
Status: REVIEW — assessment only
Parent: P65-RB.03 (OPEN)
Target: User-selected InfinityFree free shared hosting
No account access, credentials, upload, database mutation, DNS, SSL, or production deployment is authorized by this work item.

## 1. Objective and boundary
Assess whether the accepted SIMKAMA UNBAN PHP 8.4/PDO/MySQL modular monolith can be packaged for InfinityFree free shared hosting; identify architectural mismatches, operational restrictions, security controls and account-specific facts that remain unverified. This is a provider-capability audit, not a deployment certification.

## 2. Evidence reviewed
- InfinityFree public feature page: https://www.infinityfree.com/ (retrieved 2026-12-25): PHP 8.4, MySQL 8.0 / MariaDB 11.4, free SSL, .htaccess, FTP/File Manager, disk-space headline 5 GB.
- InfinityFree administrator documentation, “What can I do with my hosting account”: https://forum.infinityfree.com/t/what-can-i-do-with-my-hosting-account/49316 (retrieved 2026-12-25): free hosting is browser-oriented PHP/MySQL website hosting; no Node.js/other server runtimes, WebSockets/background processes, SSH/Git/CLI, cron, PHP mail/email accounts or remote MySQL; database access only from websites on the same hosting account; CPU/memory/hit limits apply; data/API/file-hosting use is restricted.
- InfinityFree administrator documentation, “How to change the PHP version”: https://forum.infinityfree.com/t/how-to-change-the-php-version-of-your-website/122048 (20 Nov 2026): new accounts default to PHP 8.4; PHP 7.4 through 8.5 are selectable; version selection applies to all domains on one account.
- InfinityFree administrator guide, “How to install a Laravel site on InfinityFree”: https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578 (12 May 2026): web root is fixed at htdocs and cannot be changed; recommends rewrite into public; no symlinks, cron, background queue workers, shell/Artisan; build dependencies/assets locally; database import through phpMyAdmin; strict CPU/memory/inode constraints; PHP files larger than 1 MB may be silently rejected.
- InfinityFree support discussion on PHP/filesystem behavior: https://forum.infinityfree.com/t/confirm-php-and-file-system-capability/122482 (11–12 Dec 2026): provider staff says standard PHP extensions incl. JSON, flock() and fsync() are generally available and “Deny from all” works; this is generic guidance, not verification of the user's specific account or atomic rename/concurrent locking semantics.

## 3. Capability matrix
| Capability | Provider-level evidence | SIMKAMA impact | Disposition |
| --- | --- | --- | --- |
| PHP runtime | PHP 8.4 default; versions 7.4–8.5 selectable per account | PHP 8.4 target compatible in principle; avoid depending on account-specific minor patch | PASS — provider-level |
| Database | MySQL 8.0 / MariaDB 11.4 advertised; local-account access only | PDO MySQL candidate fits; actual server/host/limits and schema import still need account test | PASS WITH LIMITATION |
| .htaccess / rewrite | Full .htaccess advertised; guide uses htdocs-to-public rewrite | RB03-24 rules are reusable but document-root assumption must be adapted | PASS WITH LIMITATION |
| Document root | Fixed htdocs; cannot point directly to nested public directory | Direct conflict with RB03-24 deployment contract reconstruction/rb03-19/public | BLOCKER — packaging redesign required |
| SSH/Git/CLI | Not available on free tier | Cannot deploy via git/SSH or run composer/migrations on server | FAIL for workflow; build/package locally |
| Node.js runtime | Not available | No Node server/SSR at runtime; browser assets must be prebuilt | FAIL for Node runtime; no blocker for PHP app |
| Cron/background workers/WebSockets | Not available | No scheduled jobs, queue workers, persistent daemons or realtime sockets | FAIL for these features; redesign to synchronous/web-request processing or external service only after policy review |
| PHP mail/email accounts | Not available | Notifications cannot rely on PHP mail or hosted mailboxes | FAIL; optional external SMTP requires separate service, credentials and policy approval |
| Remote MySQL | Not available | External tools/services cannot connect directly to hosting DB | FAIL; PHP on same account must access DB |
| Storage/file hosting | Website hosting only; file storage/backup/data hosting prohibited | Student documents/media and backups must not turn host into file-sharing or backup service | BLOCKER for file-heavy workflows; use approved external storage only after privacy/legal/security review |
| Resource limits | CPU, memory, hits and inodes constrained; 5 GB headline capacity | No reliable institutional load capacity can be inferred from headline limits | BLOCKER for production capacity certification |
| SSL | Free SSL advertised | HTTPS can be used in principle; certificate issuance/domain binding still account-specific | PASS WITH LIMITATION |
| PHP upload/file-size | Guide warns PHP files > 1 MB may be silently rejected | Deployment packaging must split/avoid oversized PHP files and verify uploaded file inventory | PASS WITH LIMITATION |
| Account filesystem semantics | Generic support confirms flock/fsync availability; no definitive atomic rename/concurrency proof | File-backed transactional state must not be assumed safe | UNVERIFIED |

## 4. Critical architecture finding — document root
RB03-24 establishes reconstruction/rb03-19/public as the desired web document root. InfinityFree states that the actual web root is fixed to htdocs and cannot be changed. Therefore RB03-24 is not directly deployable as-is on this provider.

A deployment-specific packaging design is mandatory before any upload:
1. Treat htdocs as the only web-visible root.
2. Place only the public entry point and static assets in htdocs/public-facing subtree.
3. Place application source, configuration, SQL, logs, private uploads and secrets outside the web-visible tree if the account permits a safe parent directory. This capability is not yet confirmed.
4. If files must reside under htdocs, implement explicit deny rules for every private directory and sensitive extension, plus positive allowlisting for public paths; do not rely solely on a catch-all rewrite to /public.
5. Test direct requests to .env, config, vendor, app, database, logs, private uploads and backup paths from an unauthenticated browser. Every sensitive path must return 403/404 without content leakage.
6. If a safe private storage boundary cannot be established, InfinityFree is rejected for deployment of this application.

The provider's Laravel guide demonstrates htdocs-to-public rewriting, but its example is not adopted as a complete security design for SIMKAMA. SIMKAMA must add a stricter private-path deny policy and prove it in a disposable deployment test.

## 5. Required deployment profile if provider remains selected
- PHP 8.4 (pin compatibility to the supported language feature set; test against actual account patch).
- PDO MySQL with native prepared statements and least-privilege database account.
- MySQL 8.0/MariaDB 11.4 compatibility test against actual account database engine.
- Server-rendered PHP application; no Node runtime, WebSockets, cron, shell, Git, queue workers or background daemons.
- Prebuild assets and vendor dependencies locally in reproducible CI; upload only release package via supported FTP/File Manager.
- Generate reviewed SQL migrations/dump locally and import via phpMyAdmin only after backup, checksum, schema review and explicit deployment authorization.
- Store secrets outside public paths; never commit or package production credentials.
- Keep institutional backups in approved external storage, not InfinityFree.
- No PHP mail; notification feature disabled until an approved SMTP provider is separately configured.
- Synchronous request processing only; impose request-size, upload-type, timeout and resource bounds.
- No direct public file storage for student documents; require a separately approved storage design.
- Keep GitHub and Dropbox as source/evidence archives, not as a runtime dependency.

## 6. Account-specific verification still required
No InfinityFree account or control panel was accessed in this audit. The following cannot be marked PASS until tested on the actual account:
- actual account tier, domain and document-root layout;
- PHP exact patch version and required extensions (PDO, pdo_mysql, openssl, mbstring, fileinfo, intl, json, gd as needed);
- actual DB engine/version, DB host, DB size/quota, connection limits, collation/time zone;
- .htaccess/mod_rewrite behavior and security deny rules;
- SSL active and HTTPS redirect behavior;
- PHP upload/post limits, max execution time, memory limit and max file size;
- ability to store app files outside htdocs or otherwise enforce a non-bypassable private boundary;
- FTP/File Manager file-size/inode behavior and deployment inventory;
- actual concurrent transaction behavior and lock semantics;
- policy approval for the intended student information system use and personal-data processing.

No credentials, account identifiers, personal student data or production files were accessed.

## 7. Decision
Provider-level decision: InfinityFree free hosting is technically compatible with a narrow PHP/MySQL browser website, but it is NOT deployment-ready for SIMKAMA UNBAN as currently packaged. The fixed htdocs document root conflicts with the current public-root contract. Absence of cron, SSH/Git/CLI, background workers, remote MySQL and email also requires explicit feature boundaries.

Disposition: CONDITIONAL / NOT APPROVED FOR PRODUCTION.
The work item can be accepted as a completed provider-capability assessment. It does not freeze deployment configuration, certify account-specific behavior, approve storage of student personal data, or authorize upload/deployment.

## 8. Acceptance criteria
- AC-01 Official provider capability sources identified and dated.
- AC-02 PHP/database compatibility evaluated against current candidate.
- AC-03 document-root mismatch identified and impact recorded.
- AC-04 runtime/service restrictions mapped to SIMKAMA functions.
- AC-05 safe deployment constraints documented.
- AC-06 account-specific unknowns explicitly separated from provider-level facts.
- AC-07 no production account, credential, database or student data accessed.
- AC-08 GitHub/Dropbox archive and MPR reconciliation verified.
- AC-09 report and evidence read back from both archives.
All criteria require evidence; provider-level documentation does not substitute for actual account tests.