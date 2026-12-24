# P65-RB.03-23 — Supplemental Work and Acceptance Register

Work ID: P65-RB.03-23
Title: Application Entrypoint Bootstrap Root Correction
Change Request: GOV-CR-010
Status: ACCEPTED / CLOSED — narrow bootstrap-path correction only.
Scope: Correct project-root resolution in public/index.php; add deterministic include-path regression and PHP 8.4 CI.
Evidence:
- GitHub Actions run 51668823048 SUCCESS.
- PHP 8.4.29 syntax checks PASS.
- Bootstrap regression 13/13 PASS; 0 FAIL.
- GitHub/Dropbox source snapshot, report, artifact register and CR read back.
- No production database, credential, hosting or live-user test.
Acceptance ID: ACC-RB03-23
Acceptance: 7/7 criteria PASS.
Decision: ACCEPTED / CLOSED.
