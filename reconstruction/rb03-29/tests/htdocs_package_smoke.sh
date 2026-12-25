#!/usr/bin/env bash
set -euo pipefail
BASE_URL="${BASE_URL:-http://127.0.0.1:8080}"
PASS=0; FAIL=0
check() {
 local name="$1" expected="$2" path="$3" actual
 actual="$(curl --silent --output /tmp/rb03-29-body --write-out '%{http_code}' "$BASE_URL$path")"
 if [[ "$actual" == "$expected" ]]; then printf 'PASS %s (%s)\n' "$name" "$actual"; PASS=$((PASS+1))
 else printf 'FAIL %s expected=%s actual=%s body=%s\n' "$name" "$expected" "$actual" "$(cat /tmp/rb03-29-body)"; FAIL=$((FAIL+1)); fi
}
check "static homepage is served without database configuration" 200 /
check "private bootstrap blocked" 403 /_simkama_private/reconstruction/rb03-28/bootstrap.php
check "private application source blocked" 403 /_simkama_private/reconstruction/rb03-20/src/AuthHttpController.php
check "private directory listing blocked" 403 /_simkama_private/
check "private .htaccess blocked" 403 /_simkama_private/.htaccess
check "direct non-entry PHP blocked" 403 /probe.php
check "hidden environment file blocked" 403 /.env
check "SQL dump blocked" 403 /database.sql
check "directory listing disabled" 403 /assets/
check "CMS public page route reaches fail-closed controller" 503 /pages/synthetic-page
printf 'SUMMARY pass=%s fail=%s\n' "$PASS" "$FAIL"
[[ "$FAIL" -eq 0 ]]
