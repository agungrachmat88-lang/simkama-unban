#!/usr/bin/env bash
set -euo pipefail
BASE="${BASE_URL:-http://127.0.0.1:8080}"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
PASS=0
FAIL=0
check() {
  local path="$1" expected="$2" label="$3" actual body
  body="$TMP/body"
  actual="$(curl --silent --show-error --max-time 8 -o "$body" -w '%{http_code}' "$BASE$path")"
  if [[ "$actual" == "$expected" ]]; then
    printf 'PASS | %s | HTTP %s\n' "$label" "$actual"
    PASS=$((PASS+1))
  else
    printf 'FAIL | %s | expected HTTP %s, got %s | body: ' "$label" "$expected" "$actual"
    head -c 180 "$body" || true
    printf '\n'
    FAIL=$((FAIL+1))
  fi
}
check "/" "503" "DirectoryIndex reaches fail-closed PHP front controller"
check "/api/v1/auth/login" "503" "Deep application route rewrites to front controller"
check "/unmapped/deep/path" "503" "Unknown application path reaches front controller"
check "/fixture.txt" "200" "Existing static public asset is served"
check "/fixture-dir/" "403" "Directory listing is disabled"
check "/denied.php" "403" "Direct non-entry PHP execution is denied"
check "/.env" "403" "Hidden environment file is denied"
check "/.git/config" "403" "Hidden VCS path is denied"
check "/database.sql" "403" "Database dump extension is denied"
check "/source.md" "403" "Source/document extension is denied"
check_body() {
  local path="$1" expected="$2" label="$3" actual
  actual="$(curl --silent --show-error --max-time 8 "$BASE$path")"
  if [[ "$actual" == "$expected" ]]; then
    printf 'PASS | %s\\n' "$label"
    PASS=$((PASS+1))
  else
    printf 'FAIL | %s | body: %s\\n' "$label" "$actual"
    FAIL=$((FAIL+1))
  fi
}
check_body "/" '{"error":"service_unavailable"}' "Root response is clean JSON with no PHP warning output"
check_body "/api/v1/auth/login" '{"error":"service_unavailable"}' "Deep route response is clean JSON from the same front controller"
printf 'SUMMARY | passed=%s | failed=%s\n' "$PASS" "$FAIL"
[[ "$FAIL" -eq 0 ]]
