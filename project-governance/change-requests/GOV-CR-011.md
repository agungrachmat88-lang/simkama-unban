# GOV-CR-011 — Apache Front Controller and Public Document-Root Hardening

Change Request: GOV-CR-011
Work ID: P65-RB.03-24
Date: 2026-12-25
Reason: The reconstructed PHP entry point is now verified, but the repository has no Apache .htaccess/front-controller configuration. Without rewrite rules, application URLs do not reliably reach public/index.php. A public document root also requires explicit controls against directory listing, hidden-file access, direct execution of non-entry PHP scripts, and accidental exposure of source/config/database/archive files.
Scope:
1. Add Apache 2.4 .htaccess to reconstruction/rb03-19/public with DirectoryIndex, mod_rewrite front-controller fallback, no directory listing, no MultiViews, hidden-file denial, direct PHP execution denial except index.php, and sensitive extension denial.
2. Add an Apache/PHP 8.4 container smoke test for root, deep route rewrite, direct PHP denial, hidden-file denial, and sensitive extension denial.
3. Add GitHub Actions workflow using disposable Apache/PHP container.
4. Document document-root requirement and hosting capability caveats; do not assert InfinityFree runtime support without live verification.
5. Archive source/test/workflow/design/report in GitHub and Dropbox; reconcile MPR and parent plan; read back all artifacts.
Out of scope: production deployment, DNS/SSL/hosting mutation, database migration, credentials, live student data, institutional settings, or changing existing controller logic.
Acceptance:
- Apache 2.4 honors the .htaccess rules with AllowOverride All and mod_rewrite enabled.
- Root and deep application paths route to index.php.
- Directory listing and hidden/source/config/database/archive/direct non-entry PHP access are denied.
- PHP 8.4 Apache CI smoke suite passes.
- GitHub/Dropbox copies, MPR and parent plan are reconciled and read back.
Authority: internal delegated PO authority.
Decision: EXECUTED; ACCEPTED / CLOSED — Apache 2.4.72/PHP 8.4.29 smoke run 51671005916 SUCCESS; 12/12 assertions PASS; GitHub/Dropbox archives and registers read back. InfinityFree support remains UNVERIFIED; no production hosting or DB change.
