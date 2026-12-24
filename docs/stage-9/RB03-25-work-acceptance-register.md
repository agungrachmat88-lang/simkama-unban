# P65-RB.03-25 — Work and Acceptance Register

Work ID: P65-RB.03-25
Change Request: GOV-CR-012
Status: ACCEPTED / CLOSED — provider-capability assessment only
Decision: NOT APPROVED FOR PRODUCTION

| Criterion | Result | Evidence |
| --- | --- | --- |
| AC-01 Provider sources identified and dated | PASS | Current provider feature page and admin docs cited in design |
| AC-02 PHP/database compatibility evaluated | PASS WITH LIMITATION | PHP 8.4 and MySQL 8.0/MariaDB 11.4 advertised; actual account unknown |
| AC-03 Document-root mismatch identified | PASS | Fixed htdocs root conflicts with nested public root |
| AC-04 Runtime restrictions mapped | PASS | SSH/Git/CLI, Node, cron, workers, WebSockets, PHP mail and remote DB restrictions documented |
| AC-05 Safe deployment constraints documented | PASS | Private-path boundary, local build, phpMyAdmin, external backups and no production credentials |
| AC-06 Provider facts separated from account unknowns | PASS | Account-specific checklist remains UNVERIFIED |
| AC-07 No production access or mutation | PASS | No account access, upload, DB/DNS/SSL change or student data |
| AC-08 GitHub/Dropbox archive and MPR reconciliation | PASS | Both MPR copies updated and read back |
| AC-09 Report and evidence read back from both archives | PASS | GitHub fetches and Dropbox Paper read-backs |

Acceptance ID: ACC-RB03-25 — ACCEPTED / CLOSED.
Scope limitation: acceptance is only for the provider-documentation audit. No account-specific deployment readiness, production approval, personal-data approval or deployment configuration freeze is granted.
Parent P65-RB.03 remains IN PROGRESS / OPEN.