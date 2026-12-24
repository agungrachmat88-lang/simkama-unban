# P65-RB.03-24 — Work and Acceptance Register

Work ID: P65-RB.03-24
Title: Apache Front Controller and Public Document-Root Hardening
Change Request: GOV-CR-011
Status: ACCEPTED / CLOSED — narrow Apache public-root and front-controller verification scope only.
Acceptance ID: ACC-RB03-24
Acceptance: 11/11 criteria PASS.
Evidence: GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72; PHP 8.4.29; 12/12 HTTP assertions PASS; 0 FAIL. GitHub and Dropbox artifacts read back; MPR and parent plan reconciled. InfinityFree support remains UNVERIFIED; no production hosting/DB change.
Decision: ACCEPTED / CLOSED.

Integrity manifest: MAN-RB03-24-001; GitHub release-packages/RB03-24/RB03-24-integrity-manifest.json; SHA-256 6adfc77551d5911236340566fb1f06ddb754d0dbcf75b3edfd96821bb94e4278; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAzg revision 1; read back.

Integrity manifest MAN-RB03-24-003 v1.2: release-packages/RB03-24/RB03-24-integrity-manifest-v1.2.json; Git blob 77080b44806e92466ddc2b241e7f93ec6801b887; manifest SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA0g revision 1. Five core artifacts independently re-read and verified: 5/5 Git blob identities, SHA-256 values and byte lengths match. Draft manifests v1.0/v1.1 are superseded and not authoritative.
