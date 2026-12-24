#!/usr/bin/env bash
set -euo pipefail
BASE_URL="${BASE_URL:-http://127.0.0.1:8080}"
PASS=0
FAIL=0
check() {
  local name="$1" expected="$2" path="$3" actual
  actual="$(curl --silent --output /tmp/rb03-26-body --write-out '%{http_code}' "$BASE_URL$path")"
  if [[ "$actual" == "$expected" ]]; then
    printf 'PASS %s (%s)\n' "$name" "$actual"; PASS=$((PASS+1))
  else
    printf 'FAIL %s expected=%s actual=%s body=%s\n' "$name" "$expected" "$actual" "$(cat /tmp/rb03-26-body)"; FAIL=$((FAIL+1))
  fi
}
body_check() {
  local name="$1" expected="$2" path="$3" actual
  actual="$(curl --silent "$BASE_URL$path")"
  if [[ "$actual" == *"$expected"* ]]; then
    printf 'PASS %s\n' "$name"; PASS=$((PASS+1))
  else
    printf 'FAIL %s body=%s\n' "$name" "$actual"; FAIL=$((FAIL+1))
  fi
}
check "front controller reachable" 200 /
body_check "private PHP is included server-side" "private-include-ok" /
check "private bootstrap blocked over HTTP" 403 /_simkama_private/bootstrap.php
check "private directory listing blocked" 403 /_simkama_private/
check "private .htaccess blocked" 403 /_simkama_private/.htaccess
check "other PHP execution blocked" 403 /probe.php
check "hidden file blocked" 403 /.env
check "SQL dump blocked" 403 /database.sql
check "directory listing disabled" 403 /assets/
check "static asset pass-through" 200 /assets/probe.txt
check "unknown route reaches front controller" 200 /not-a-real-route
body_check "unknown route still uses private bootstrap" "private-include-ok" /not-a-real-route
printf 'SUMMARY pass=%s fail=%s\n' "$PASS" "$FAIL"
[[ "$FAIL" -eq 0 ]]
