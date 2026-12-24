# P65-RB.03-24 — Artifact Register

| Artifact ID | Description | GitHub location / identity | Dropbox archive |
| --- | --- | --- | --- |
| ART-RB03-24-HTACCESS-GH | Apache public-root rules | reconstruction/rb03-19/public/.htaccess; blob b4fc772172baf3c460380848e01ca49a90c62ccd | Source snapshot Paper id:bGi8Yah1SZ0AAAAAAAAAxA rev4 |
| ART-RB03-24-TEST-GH | Apache HTTP smoke suite | reconstruction/rb03-24/tests/apache_front_controller.sh; blob 7452cacee7c755c24d8c52f8bea8bd0b4a1aabc3 | Source snapshot Paper id:bGi8Yah1SZ0AAAAAAAAAxA rev4 |
| ART-RB03-24-CI-GH | Apache/PHP 8.4 workflow | .github/workflows/rb03-24-apache-public-root.yml; blob ead6f1885dfcbae40b7fc854ee28dea7f5fa0d7d | Source snapshot Paper id:bGi8Yah1SZ0AAAAAAAAAxA rev4 |
| ART-RB03-24-DESIGN-GH | Design and hosting contract | docs/stage-9/RB03-24-apache-public-root-hardening.md; commit fb65c1327c2b401e2a40e4d2f5c80957063789ad | Design Paper id:bGi8Yah1SZ0AAAAAAAAAzA rev2 |
| ART-RB03-24-REPORT-GH | Verification report | docs/stage-9/RB03-24-apache-public-root-verification-report.md; commit d87f02c1554ac2c9bfe0796e19afb82d740d1e99 | Report Paper id:bGi8Yah1SZ0AAAAAAAAAxg rev2 |
| ART-RB03-24-ARTIFACT-REGISTER-GH | Artifact register | docs/stage-9/RB03-24-artifact-register.md | Artifact Paper id:bGi8Yah1SZ0AAAAAAAAAyA rev3 |
| ART-RB03-24-WORK-REGISTER-GH | Work and acceptance register | docs/stage-9/RB03-24-work-acceptance-register.md; commit 8425dd484465de21a8761ad01e611d00445f10bb | Work Paper id:bGi8Yah1SZ0AAAAAAAAAyg rev2 |
| ART-RB03-24-CR-GH | Change request | project-governance/change-requests/GOV-CR-011.md; commit 7beb03a99c6ab9532485e000f3ab18e7fd67228b | CR Paper id:bGi8Yah1SZ0AAAAAAAAAwg rev3 |

| ART-RB03-24-MANIFEST-GH | P65-RB.03-24 | SHA-256 integrity manifest MAN-RB03-24-001 | GitHub release-packages/RB03-24/RB03-24-integrity-manifest.json; blob 2c5e90b5dbbd41cdf09027f7f2a75a66a2a372f9; commit 519f924da6a9e55c7d4ea59d8e84766d8120f1df; SHA-256 6adfc77551d5911236340566fb1f06ddb754d0dbcf75b3edfd96821bb94e4278 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAzg rev1; read back |

| ART-RB03-24-MANIFEST-GH | P65-RB.03-24 | SHA-256 integrity manifest MAN-RB03-24-003 v1.2 | GitHub release-packages/RB03-24/RB03-24-integrity-manifest-v1.2.json; blob 77080b44806e92466ddc2b241e7f93ec6801b887; commit 782e7f55dfb8000d09ff750760b43607d9227b45; SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498 | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAA0g rev1; read back |

CI evidence: GitHub Actions run 51671062303 SUCCESS; Apache 2.4.72; PHP 8.4.29; mod_rewrite loaded; 12/12 assertions PASS; 0 FAIL. Integrity manifest v1.2 SHA-256: 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498. Draft manifests v1.0/v1.1 are superseded.

Authoritative integrity manifest: MAN-RB03-24-003 v1.2 only; SHA-256 00952a93d94ab4d6af54aa10157db510f4870ad915e6b7fb720ad23d07cf1498. Draft manifests v1.0 and v1.1 are superseded and must not be used as integrity evidence.
