# P65-RB.03-24 — Apache Front Controller and Public Document-Root Hardening

Work ID: P65-RB.03-24
Change Request: GOV-CR-011
Version: 1.0
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED
Status: ACCEPTED / CLOSED — Apache 2.4 public-root and front-controller smoke-test scope only.

## Final verification result
GitHub Actions run 51671005916 SUCCESS; Apache 2.4.72; PHP 8.4.29; mod_rewrite loaded; 12/12 HTTP assertions PASS, 0 FAIL. Root/deep routes reached the fail-closed front controller with clean JSON; static asset pass-through, directory-listing denial, direct PHP denial, hidden-file denial and sensitive-extension denial all passed. GitHub/Dropbox artifacts and registers read back. InfinityFree hosting compatibility remains UNVERIFIED; no production hosting or database was changed.

## Objective
Make the reconstructed PHP application reachable through Apache 2.4 using a single public document root, while denying direct access to source/configuration/database/archive files and disabling directory listings.

## Document-root contract
Apache DocumentRoot MUST be reconstruction/rb03-19/public. Application source, migrations, tests, governance documents and secrets remain outside this directory. Do not point the document root at the repository root. index.php is the only permitted PHP entry point in the public directory.

## Implementation
The .htaccess configures:
- Options -Indexes -MultiViews and DirectoryIndex index.php.
- Apache 2.4 Require all denied rules for non-entry PHP files and sensitive extensions (.env/.ini/.log/.sql/.sqlite/.db/.bak/.old/.orig/.dist/.md/.zip/.phar).
- mod_rewrite hidden-path denial.
- Existing file/directory pass-through.
- All remaining paths rewritten to index.php with query string preserved.

## Runtime requirements
- Apache 2.4 with mod_rewrite enabled.
- AllowOverride All for the public directory (or equivalent vhost rules).
- PHP 8.4 Apache handler/FPM integration and PDO MySQL for database-backed requests.
- HTTPS and secure cookie support at the hosting layer.
- The exact InfinityFree account capabilities remain UNVERIFIED; this artifact does not claim deployment compatibility until tested on the actual host.

## Verification
Disposable PHP 8.4 Apache container tests:
1. / resolves through DirectoryIndex to the fail-closed front controller.
2. Deep API and unknown application paths rewrite to the front controller.
3. Existing static file is served.
4. Directory listing is denied.
5. Direct non-entry PHP, hidden files/VCS paths, SQL dumps and source/document files are denied.

The smoke test intentionally omits DB credentials. HTTP 503 from application routes is expected and demonstrates the front controller handled the request while refusing to start without required configuration. This is not a DB connectivity or feature test.

## Security boundary
The public webroot is deliberately narrow. Never place .env, SQL, source archives, tests, docs, or non-entry PHP under it. The deny rules are defense in depth, not a substitute for correct document-root placement or secret management.

## Acceptance criteria
AC01 Document-root requirement explicit and repository root excluded.
AC02 Directory listing and MultiViews disabled.
AC03 Hidden paths denied.
AC04 Direct PHP execution denied except index.php.
AC05 Sensitive file extensions denied.
AC06 Root and deep paths reach the front controller.
AC07 Existing static assets remain servable.
AC08 PHP 8.4/Apache 2.4 smoke suite passes all assertions.
AC09 GitHub and Dropbox artifacts read back.
AC10 MPR and parent plan synchronized.
AC11 Actual InfinityFree support not assumed or falsely certified.

## Limitations
No production hosting changes, SSL/DNS configuration, real credentials, database connections, user data or production migration. Hosting capability verification remains a separate prerequisite before final deployment.
