# GOV-CR-014 — Fixed-htdocs Deployment Package Boundary Prototype

Change Request: GOV-CR-014
Work ID: P65-RB.03-26
Date: 2026-12-25
Status: APPROVED — internal delegated PO authority
Authority: Internal technical candidate and isolated test only; no university or hosting-provider representation.

## Reason
P65-RB.03-25 identified that InfinityFree fixes the web document root at htdocs, while the accepted application baseline expects a nested public directory. A separate package-boundary prototype is required before the target can be reconsidered.

## Scope
Create a minimal deployment-package candidate with:
- htdocs as the document root;
- one public PHP entry point at htdocs/index.php;
- application/private files in htdocs/_simkama_private;
- root and private-directory Apache 2.4 deny rules;
- a PHP include test proving that the front controller can load private PHP while HTTP requests cannot retrieve it;
- disposable Apache/PHP 8.4 CI with positive and negative HTTP assertions;
- design, verification report, artifact register and work/acceptance register.

## Exclusions
No production application source migration, account-specific InfinityFree test, upload, credential handling, database connection, student data, DNS/SSL change, production deployment, or approval for personal-data processing. This prototype does not establish that InfinityFree permits or correctly enforces the tested Apache configuration on the user's account.

## Acceptance
AC-01 through AC-10 in the design. Acceptance is limited to the package-boundary prototype and disposable Apache test.
