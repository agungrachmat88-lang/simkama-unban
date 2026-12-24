# GOV-CR-010 — Correct Application Entry-Point Project Root

Change Request: GOV-CR-010
Work ID: P65-RB.03-23
Date: 2026-12-25
Reason: Inspection of reconstruction/rb03-19/public/index.php shows $root=dirname(__DIR__). Since __DIR__ is reconstruction/rb03-19/public, this resolves to reconstruction/rb03-19, while all subsequent includes expect the repository/project root. This makes the include paths incorrect and prevents reliable application bootstrap.
Scope:
1. Correct project root resolution to dirname(__DIR__, 3).
2. Add a deterministic PHP bootstrap-path regression test that verifies every required include directory/file exists from the resolved root.
3. Add a PHP 8.4 CI workflow for syntax and regression test.
4. Archive source, test, workflow, report and checksums in GitHub and Dropbox; reconcile MPR and parent plan.
Out of scope: no database migration, credential changes, production hosting, official data, feature changes, or real-user testing.
Acceptance:
- Root resolves to repository/project root from public entry point.
- All required include paths resolve to existing source files.
- PHP 8.4 lint and regression test pass in CI.
- Existing fail-closed behavior and endpoint dispatch are preserved.
- GitHub and Dropbox artifacts are read back; MPR and parent plan agree.
Authority: internal delegated PO authority.
Decision: EXECUTED; ACCEPTED / CLOSED — 13/13 bootstrap regression checks PASS on PHP 8.4.29; 0 FAIL; GitHub/Dropbox artifacts and registers read back. No production DB/hosting/live-user test.
