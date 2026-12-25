# P65-RB.03-29 — Integrated Fixed-htdocs Application Package

Status: integrated package candidate; CMS-004 public rendering validation in progress.  
Provenance: NEWLY_RECONSTRUCTED from accepted RB03-16, RB03-18, RB03-19, RB03-20, RB03-21, RB03-22 and RB03-28 sources.  
Production approved: NO.

The package builder creates a fixed htdocs root with the existing static index.html homepage and assets, a public PHP front controller for deep routes, root .htaccess, a denied private subtree, and exact copies of accepted application modules. The public entry point includes the controller from the private subtree. The existing controller derives its root from its physical location, preserving the module directory contract.

Build: bash reconstruction/rb03-29/build_package.sh

Verification:
- php reconstruction/rb03-29/tests/deployed_bootstrap.php
- bash reconstruction/rb03-29/tests/htdocs_package_smoke.sh

CI uses disposable Apache 2.4 / PHP 8.4. The static homepage and assets are served without database configuration. Deep CMS/API routes fail closed with HTTP 503 when the database is unavailable; direct access to private source must return 403.

No Composer, Node.js, SSH, Git, cron, queue or remote database is required by this package layout. If the provider does not honor private-path deny rules or lacks required PHP/MySQL capabilities, do not deploy there; use a compatible Apache/PHP/MySQL host instead.

No institutional database, credentials, role seeds, student data, migrations or production deployment are included.
