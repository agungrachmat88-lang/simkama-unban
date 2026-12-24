# GOV-CR-009 — Correct RB03-22 stale artifact lifecycle metadata

Change Request: GOV-CR-009
Affected Work ID: P65-RB.03-22
Reason: Post-closure audit discovered the RB03-22 README still said “Status: IN PROGRESS — NEWLY_RECONSTRUCTED” although the work, acceptance record, and parent plan were already ACCEPTED / CLOSED. This is a proven artifact metadata inconsistency, so a narrow corrective change is authorized without reopening functional implementation.
Scope:
1. Correct README lifecycle status to ACCEPTED / CLOSED while retaining NEWLY_RECONSTRUCTED as provenance.
2. Correct the corresponding README snapshot in Dropbox source archive.
3. Addendum documenting the correction and its scope.
4. Reconcile MPR, parent plan, and artifact references; verify read-back.
Out of scope: no source behavior, tests, database schema, route, API, or production configuration changes.
Acceptance: exact README status agrees in GitHub and Dropbox; provenance remains NEWLY_RECONSTRUCTED; no functional code changed; report and registers read back.
Authority: internal delegated PO authority.
Decision: APPROVED FOR EXECUTION — corrective metadata only.
