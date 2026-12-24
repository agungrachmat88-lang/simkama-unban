# P65-RB.03-31 — Integrated HTTP + database end-to-end verification

Status: verification in progress.  
Provenance: NEWLY_RECONSTRUCTED test harness using the accepted RB03-17 database candidate and accepted RB03-16/18/19/20/21/22 application modules.  
Production approved: NO.

CI imports the reconstructed candidate plus accepted BP-001 and identity-binding deltas into disposable MySQL 8.0.46 and MariaDB 10.11.20 databases. It creates synthetic users, roles, scopes and a verified synthetic student identity, then starts the fixed-htdocs application on disposable HTTPS Apache/PHP.

The HTTP workflow exercises binding creation by one staff identity, verification by a distinct staff identity, student self-service draft creation without client-supplied student ID, request submission, separate workflow verification, and reviewer hold while institutional authority remains unverified.

Assertions cover server-derived actors, exact scope, session/CSRF enforcement, verified binding, request status/history/audit, and no mutation of official profile data.

Only synthetic CI data is used. No production account, credentials, data, database or deployment is touched.
