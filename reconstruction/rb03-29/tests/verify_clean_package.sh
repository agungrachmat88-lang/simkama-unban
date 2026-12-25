#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../.." && pwd)"
HTDOCS="$ROOT/dist/rb03-29/htdocs"
test -f "$HTDOCS/index.html"
test -f "$HTDOCS/admin.html"
test -f "$HTDOCS/assets/admin.css"
test -f "$HTDOCS/assets/admin.js"
test -d "$HTDOCS/_simkama_private/reconstruction/cms-005"
test -f "$HTDOCS/assets/style.css"
test -f "$HTDOCS/index.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-003/src/CmsPageHttpController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-003/src/CmsPageService.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-004/src/CmsPublicPageController.php"
test ! -e "$HTDOCS/_simkama_private/reconstruction/rb03-30"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-006/README.md"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-006/src/CmsEditorialPublicController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-006/migrations/20261225_cms006_news_announcements.sql"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-007/README.md"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-007/src/CmsEventService.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-007/src/CmsEventHttpController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-007/src/CmsEventPublicController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-007/migrations/20261225_cms007_event_information.sql"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-008/README.md"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-008/src/CmsScholarshipService.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-008/src/CmsScholarshipHttpController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-008/src/CmsScholarshipPublicController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-008/migrations/20261225_cms008_scholarship_information.sql"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-009/src/CmsFaqPublicController.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-010/README.md"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-010/src/CmsNavigationService.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-010/src/CmsNavigationHttpController.php"
test ! -e "$HTDOCS/_simkama_private/reconstruction/cms-008/tests"
test ! -e "$HTDOCS/_simkama_private/reconstruction/cms-009/tests"
test ! -e "$HTDOCS/_simkama_private/reconstruction/cms-010/tests"
test ! -e "$HTDOCS/_simkama_private/reconstruction/cms-007/tests"
test ! -e "$HTDOCS/_simkama_private/reconstruction/cms-006/tests"
for fixture in ".env" "database.sql" "probe.php" "assets/probe.txt"; do
  if [[ -e "$HTDOCS/$fixture" ]]; then
    printf 'FAIL | disposable fixture leaked into package: %s\n' "$fixture" >&2
    exit 1
  fi
done
echo "PASS | fixed-htdocs package contains runtime modules and isolated testing bootstrap; no disposable fixtures"
