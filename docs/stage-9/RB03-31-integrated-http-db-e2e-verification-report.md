# P65-RB.03-31 — Integrated HTTP and Database End-to-End Verification Report

Work ID: P65-RB.03-31  
Change Request: GOV-CR-018  
Version: 1.0  
Date: 25 December 2026  
Provenance: NEWLY_RECONSTRUCTED integrated verification using the RB03-17 technical database candidate and accepted RB03-16/18/19/20/21/22/28/29 source modules.  
Status: ACCEPTED / CLOSED — integrated BP-001 identity-binding and profile-correction vertical slice through authority hold, on disposable MySQL/MariaDB and synthetic data only.  
Production approval: NO.

## 1. Objective

Close the remaining RB03-05 technical gate by exercising the packaged HTTP application against the reconstructed candidate database, rather than repeating isolated service, controller or component tests. The workflow demonstrates real PDO persistence, authenticated sessions, CSRF, identity binding, exact-scope authorization, server-derived actors, BP-001 request transitions and audit/history integrity on both supported database engines.

## 2. Integration under test

The test imports:
- RB03-17 consolidated reconstructed candidate SQL;
- RB03-18 BP-001 request delta;
- RB03-21 user-to-student binding delta.

The resulting disposable schema inventory is identical on both engines: 69 tables, 540 columns and 84 foreign keys.

The RB03-29 fixed-htdocs package is mounted as the web root in disposable HTTPS Apache/PHP 8.4 with PDO MySQL. No Composer/Node runtime is used. The test creates five synthetic accounts with separate roles/scopes: student requester, binding creator, binding verifier, workflow verifier and reviewer.

## 3. End-to-end workflow and evidence

GitHub Actions workflow: .github/workflows/rb03-31-integrated-http-db-e2e.yml  
Run ID: 51686872503  
Run number: 8  
Tested commit: 2577833259bfeec871971d0d5880b857e65c17d3  
Workflow conclusion: SUCCESS.
- MySQL 8.0.46 job: 159775476571 — SUCCESS.
- MariaDB 10.11.20 job: 159775476268 — SUCCESS.

Both engines passed the same 14 HTTP assertions and 9 database-integrity assertions (23/23 each, 0 failures).

HTTP workflow:
1. Five distinct synthetic accounts log in successfully (HTTP 200).
2. Binding creator creates a pending user-to-student binding (200).
3. A different binding verifier verifies it against a synthetic SIS reference (200).
4. Unauthenticated self-service request is rejected (401).
5. Client-supplied student_id is rejected by the self-service endpoint (422).
6. Authenticated student creates a self-service profile-correction draft (201).
7. Student submits the request (200).
8. Separate workflow verifier starts and completes verification (200 each).
9. Separate reviewer places the request ON_HOLD because official authority is not verified (200).

Database assertions on each engine:
- Final BP-001 request status is ON_HOLD; row_version 5; current_revision_no 1.
- requester_user_id is the authenticated student account and mahasiswa_id is the identity resolved through the verified binding.
- Binding is VERIFIED; created_by_user_id and verified_by_user_id are different and match the intended synthetic actors.
- Four workflow transition history records and five audit records exist.
- Workflow actors are session-derived (student, verifier, reviewer); client-supplied actor_id=999999 never becomes the persisted actor.
- The original official-profile fixture remains unchanged; the request is held rather than applying an unverified change.

Evidence artifacts:
- MySQL: artifact 17809680877, 2,460 bytes, SHA-256 f4a46e99d18eaaa28cbe9d22f4760e431ccdf9007a981ddd35bf3ac0b85b534d.
- MariaDB: artifact 17807659804, 2,481 bytes, SHA-256 1e9ace2d4dade336696017a09ffa316b3efa56f33e9db001c5dec699d40111fb.

Artifact links:
- [MySQL E2E evidence](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51686872503/artifacts/17809680877)
- [MariaDB E2E evidence](https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51686872503/artifacts/17807659804)

## 4. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC-01 | RB03-17 candidate plus RB03-18 and RB03-21 deltas import cleanly on MySQL | PASS |
| AC-02 | Same schema and deltas import cleanly on MariaDB | PASS |
| AC-03 | Schema inventory matches on both engines (69 tables, 540 columns, 84 FKs) | PASS |
| AC-04 | Fixed-htdocs application runs on disposable HTTPS Apache/PHP 8.4 | PASS |
| AC-05 | Five distinct synthetic users authenticate successfully | PASS |
| AC-06 | Binding create and independent verification persist successfully | PASS |
| AC-07 | Unauthenticated access fails closed (401) | PASS |
| AC-08 | Client-supplied student identity is rejected (422) | PASS |
| AC-09 | Student self-service request draft and submission persist | PASS |
| AC-10 | Independent verification and review/hold transitions persist | PASS |
| AC-11 | Final status ON_HOLD, row version and revision are consistent | PASS |
| AC-12 | Four history and five audit events persist on both engines | PASS |
| AC-13 | Session-derived actors verified; spoofed actor_id is ignored | PASS |
| AC-14 | Official profile fixture remains unchanged | PASS |
| AC-15 | MySQL and MariaDB each pass 23/23 combined HTTP/database checks and evidence artifacts upload | PASS |

Result: 15/15 acceptance criteria PASS.

## 5. Interpretation and limitations

The ON_HOLD result is the correct fail-closed outcome because institutional authority for official profile changes has not been verified. The system records the request and evidence trail but does not mutate official student data.

This work uses synthetic identities/data and disposable databases only. It does not test or authorize production credentials, official role seeds, institutional master data, live InfinityFree account behavior, production schema freeze, migration of legacy records, or deployment. HTTPS cookie behavior is exercised in the disposable Apache environment; provider-specific production behavior remains UNVERIFIED.

If the actual hosting provider cannot honor the private-path controls or required PHP/MySQL behavior, retain this package and deploy to a compatible Apache 2.4/PHP 8.4/MySQL host rather than weakening controls.

## 6. Final acceptance

Finding RB31-F01: CLOSED.  
P65-RB.03-31: ACCEPTED / CLOSED for the integrated HTTP/database BP-001 and identity-binding vertical slice through authority hold.  
P65-RB.03-05: ACCEPTED / CLOSED within the bounded integrated vertical-slice scope.  
Parent P65-RB.03 remains IN PROGRESS pending final parent completeness/closure reconciliation and external institutional/provider gates.  
No prior CLOSED work item was reopened.
