# SIMKAMA UNBAN — P65-RB.03-22 Artifact Register Supplement v1.0

Work ID: P65-RB.03-22
Change Request: GOV-CR-008
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED
Decision: ACCEPTED / CLOSED within synthetic HTTP integration scope only.

| Artifact ID | Artifact | Location / identity | Verification |
| --- | --- | --- | --- |
| ART-RB03-22-DESIGN-GH | Binding HTTP API integration design | GitHub docs/stage-9/RB03-22-binding-http-api-integration-design.md | Archived in main |
| ART-RB03-22-CONTROLLER-GH | BindingHttpController | GitHub reconstruction/rb03-22/src/BindingHttpController.php | Source SHA-256 6e71f3cfd38b7b7885b1100062fcf283aaaee40891e8f75f81e7309041f34009 |
| ART-RB03-22-TEST-GH | Synthetic HTTP contract tests | GitHub reconstruction/rb03-22/tests/binding_http.php | Source SHA-256 d8a565a5e89e9ad47dd835f65023bcdade051541606a3f753a388db79190e6ce |
| ART-RB03-22-WORKFLOW-GH | Dual-engine CI workflow | GitHub .github/workflows/rb03-22-binding-api.yml | Archived in main |
| ART-RB03-22-README-GH | Scope and safety README | GitHub reconstruction/rb03-22/README.md | Archived in main |
| ART-RB03-22-ENTRY-GH | Shared public entry point integration | GitHub reconstruction/rb03-19/public/index.php | Source SHA-256 9c10005af352473d3f065dc720ef59955afdb459b59c9e195350d3ac53e8c32e |
| ART-RB03-22-JSON-GH | Dual-engine HTTP verification JSON | GitHub release-packages/RB03-22/RB03-22-dual-engine-http-verification.json | Archived in main |
| ART-RB03-22-SHA-GH | Source SHA-256 evidence | GitHub release-packages/RB03-22/RB03-22-source-sha256.txt | Archived in main |
| ART-RB03-22-REPORT-GH | Verification and acceptance report | GitHub docs/stage-9/RB03-22-binding-http-api-verification-report.md | Commit 03d4161309b00b646f964d46449ec4cea4b8403b |
| ART-RB03-22-DESIGN-DB | Design specification | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAqA | Revision 1 |
| ART-RB03-22-SOURCE-DB | Full source/evidence snapshot | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAAqg | Revision 2 |
| ART-RB03-22-REPORT-DB | Verification and acceptance report | Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAArA | Revision 1 |
| ART-RB03-22-CI-MYSQL | Temporary MySQL CI artifact | GitHub Actions run 51597802253, artifact 17772218034 | ZIP SHA-256 3ed5b82cd8bfd53cced67717cedd28f5f974d16793dd02d5c6c218fcaa255bd2; expires 2027-03-25 |
| ART-RB03-22-CI-MARIADB | Temporary MariaDB CI artifact | GitHub Actions run 51597802253, artifact 17772742555 | ZIP SHA-256 d71db1f5441f47d040809fbcf2636a80c7d37b9152e422fc678df6a1cdd755df; expires 2027-03-25 |

## Verification summary
- GitHub Actions run 51597802253: SUCCESS.
- MySQL 8.0.46: 25/25 HTTP assertions PASS; 24/24 RB03-21 persistence regression PASS.
- MariaDB 10.11.20: 25/25 HTTP assertions PASS; 24/24 RB03-21 persistence regression PASS.
- 15/15 acceptance criteria PASS.
- Synthetic test identities only. No official identity binding, production data, production DB or hosting.
