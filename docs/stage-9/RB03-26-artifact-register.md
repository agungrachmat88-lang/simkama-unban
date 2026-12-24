# P65-RB.03-26 — Artifact Register

Work ID: P65-RB.03-26
Version: 1.0
Status: ACCEPTED / CLOSED — package-boundary prototype only

| Artifact ID | Description | GitHub path | Verification |
| --- | --- | --- | --- |
| ART-RB03-26-CR | GOV-CR-014 | project-governance/change-requests/GOV-CR-014.md | Branch read-back |
| ART-RB03-26-PACKAGE-README | Fixed-htdocs package guide | reconstruction/rb03-26/package/README.md | Branch read-back |
| ART-RB03-26-ROOT-HTACCESS | htdocs root access/rewrite rules | reconstruction/rb03-26/package/htdocs/.htaccess | Branch read-back |
| ART-RB03-26-INDEX | Public front-controller canary | reconstruction/rb03-26/package/htdocs/index.php | PHP syntax and CI |
| ART-RB03-26-PRIVATE-HTACCESS | Private directory deny rule | reconstruction/rb03-26/package/htdocs/_simkama_private/.htaccess | HTTP 403 in CI |
| ART-RB03-26-PRIVATE-BOOTSTRAP | Private PHP include canary | reconstruction/rb03-26/package/htdocs/_simkama_private/bootstrap.php | PHP syntax and server-side include in CI |
| ART-RB03-26-TEST | HTTP boundary test suite | reconstruction/rb03-26/tests/htdocs_package_boundary.sh | 12/12 assertions |
| ART-RB03-26-CI | Disposable Apache/PHP 8.4 workflow | .github/workflows/rb03-26-htdocs-package-boundary.yml | Actions run 51676462938 SUCCESS |
| ART-RB03-26-DESIGN | Design and limitations | docs/stage-9/RB03-26-fixed-htdocs-package-boundary.md | Branch read-back |
| ART-RB03-26-REPORT | Verification and acceptance report | docs/stage-9/RB03-26-verification-report.md | Branch read-back |
| ART-RB03-26-ARTIFACT-REGISTER | This register | docs/stage-9/RB03-26-artifact-register.md | Branch read-back |
| ART-RB03-26-WORK-REGISTER | Work and acceptance register | docs/stage-9/RB03-26-work-acceptance-register.md | Branch read-back |
