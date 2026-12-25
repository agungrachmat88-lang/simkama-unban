#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
node --check "$ROOT/admin/app.js"
test -s "$ROOT/admin/index.html"
test -s "$ROOT/admin/styles.css"
grep -q '/api/v1/auth/session' "$ROOT/admin/app.js"
grep -q '/api/v1/cms/dashboard' "$ROOT/admin/app.js"
grep -q '/api/v1/cms/pages?' "$ROOT/admin/app.js"
grep -q 'textContent' "$ROOT/admin/app.js"
grep -q 'credentials:' "$ROOT/admin/app.js"
grep -q 'capabilities' "$ROOT/admin/app.js"
grep -q '/preview' "$ROOT/admin/app.js"
grep -q 'preview-banner' "$ROOT/admin/index.html"
if grep -Eq 'eval\(|document\.write\(|localStorage|sessionStorage' "$ROOT/admin/app.js"; then
  echo 'FAIL | unsafe execution or browser token storage pattern detected' >&2
  exit 1
fi
echo 'PASS | admin static contract, JavaScript syntax and no browser bearer storage'
