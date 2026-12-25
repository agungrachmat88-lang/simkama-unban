#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../.." && pwd)"
HTDOCS="$ROOT/dist/rb03-29/htdocs"
test -f "$HTDOCS/index.html"
test -f "$HTDOCS/admin/index.html"
test -f "$HTDOCS/admin/app.js"
test -f "$HTDOCS/admin/styles.css"
test ! -e "$HTDOCS/admin/tests"
test ! -e "$HTDOCS/admin/playwright.config.js"
test -f "$HTDOCS/assets/style.css"
test -f "$HTDOCS/index.php"
test -f "$HTDOCS/_simkama_private/reconstruction/cms-004/src/CmsPublicPageController.php"
for fixture in ".env" "database.sql" "probe.php" "assets/probe.txt"; do
  if [[ -e "$HTDOCS/$fixture" ]]; then
    printf 'FAIL | disposable fixture leaked into package: %s\n' "$fixture" >&2
    exit 1
  fi
done
echo "PASS | clean fixed-htdocs package contains homepage, admin workspace, assets and CMS modules; no disposable test fixtures"
