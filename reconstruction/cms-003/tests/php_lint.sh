#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../.." && pwd)"
php -l "$ROOT/reconstruction/cms-003/src/CmsPageService.php"
php -l "$ROOT/reconstruction/rb03-28/bootstrap.php"
php -l "$ROOT/reconstruction/rb03-19/public/index.php"
php -l "$ROOT/reconstruction/cms-003/src/CmsPageHttpController.php"
php -l "$ROOT/reconstruction/cms-003/tests/http_contract.php"
php "$ROOT/reconstruction/cms-003/tests/http_contract.php"
if [[ -n "${DB_HOST:-}" ]]; then
  php "$ROOT/reconstruction/cms-003/tests/mysql_lifecycle.php"
fi
