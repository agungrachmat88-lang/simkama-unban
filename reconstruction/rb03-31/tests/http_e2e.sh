#!/usr/bin/env bash
set -euo pipefail
BASE="http://simkama.example.test:8080"
FIXTURES="dist/rb03-31/fixtures.json"
PASS=0
FAIL=0
mkdir -p dist/rb03-31
log="dist/rb03-31/$(jq -r '.engine|ascii_downcase' "$FIXTURES")-http-e2e.log"
: > "$log"
check_status() {
  local name="$1" expected="$2" actual="$3"
  if [[ "$actual" == "$expected" ]]; then
    printf 'PASS %s (%s)\n' "$name" "$actual" | tee -a "$log"
    PASS=$((PASS+1))
  else
    printf 'FAIL %s expected=%s actual=%s\n' "$name" "$expected" "$actual" | tee -a "$log"
    local response="/tmp/rb031-$name.json"
    if [[ -f "$response" ]]; then cat "$response" | tee -a "$log"; fi
    FAIL=$((FAIL+1))
    return 1
  fi
}
login() {
  local name="$1" username="$2"
  local response="/tmp/rb031-$name-login.json" headers="/tmp/rb031-$name-headers.txt"
  local code session csrf
  code="$(curl --resolve simkama.example.test:8080:127.0.0.1 --silent --show-error -D "$headers" -o "$response" -w '%{http_code}' -H 'Origin: https://simkama.example.test' -H 'Content-Type: application/json' -d "{\"username\":\"$username\",\"password\":\"Synthetic-RB031!\"}" "$BASE/api/v1/auth/login")"
  if ! check_status "$name login" 200 "$code" >&2; then return 1; fi
  csrf="$(jq -r '.csrf_token' "$response")"
  jq -e '.authenticated == true and (.csrf_token|length == 64)' "$response" >/dev/null
  session="$(awk 'BEGIN{IGNORECASE=1} /^Set-Cookie: __Host-simkama_session=/ {sub(/^.*__Host-simkama_session=/,""); sub(/;.*/,""); print; exit}' "$headers" | tr -d '\r')"
  if [[ -z "$session" ]]; then echo "Missing session cookie in login response" >&2; return 1; fi
  jq -n --arg csrf "$csrf" --arg session "$session" '{csrf:$csrf,session:$session}'
}
post_json() {
  local name="$1" session="$2" csrf="$3" path="$4" body="$5" expected="$6" idempotency="$7"
  local code
  code="$(curl --resolve simkama.example.test:8080:127.0.0.1 --silent --show-error -o "/tmp/rb031-$name.json" -w '%{http_code}' -H 'Origin: https://simkama.example.test' -H 'Content-Type: application/json' -H "X-CSRF-Token: $csrf" -H "Cookie: __Host-simkama_session=$session" -H "Idempotency-Key: $idempotency" -d "$body" "$BASE$path")"
  check_status "$name" "$expected" "$code"
}
student_user="$(jq -r '.student_user_id' "$FIXTURES")"
student_id="$(jq -r '.student_id' "$FIXTURES")"
creator_auth="$(login creator rb031.binding_creator)"
creator_csrf="$(jq -r '.csrf' <<< "$creator_auth")"; creator_session="$(jq -r '.session' <<< "$creator_auth")"; PASS=$((PASS+1))
binding_verifier_auth="$(login binding-verifier rb031.binding_verifier)"
binding_verifier_csrf="$(jq -r '.csrf' <<< "$binding_verifier_auth")"; binding_verifier_session="$(jq -r '.session' <<< "$binding_verifier_auth")"; PASS=$((PASS+1))
student_auth="$(login student rb031.student)"
student_csrf="$(jq -r '.csrf' <<< "$student_auth")"; student_session="$(jq -r '.session' <<< "$student_auth")"; PASS=$((PASS+1))
workflow_verifier_auth="$(login workflow-verifier rb031.workflow_verifier)"
workflow_verifier_csrf="$(jq -r '.csrf' <<< "$workflow_verifier_auth")"; workflow_verifier_session="$(jq -r '.session' <<< "$workflow_verifier_auth")"; PASS=$((PASS+1))
reviewer_auth="$(login reviewer rb031.reviewer)"
reviewer_csrf="$(jq -r '.csrf' <<< "$reviewer_auth")"; reviewer_session="$(jq -r '.session' <<< "$reviewer_auth")"; PASS=$((PASS+1))
create_binding_body="$(jq -n --argjson user "$student_user" --argjson student "$student_id" '{user_id:$user,student_id:$student,actor_id:999999}')"
post_json binding-create "$creator_session" "$creator_csrf" /api/v1/identity-bindings "$create_binding_body" 200 rb031-binding-create-0001
binding_id="$(php reconstruction/rb03-31/tests/inspect_e2e.php binding_id)"
verify_binding_body='{"source_code":"OFFICIAL_SIS","source_reference":"SYNTHETIC-RB031-SIS-REFERENCE","actor_id":999999}'
post_json binding-verify "$binding_verifier_session" "$binding_verifier_csrf" "/api/v1/identity-bindings/$binding_id/verify" "$verify_binding_body" 200 rb031-binding-verify-0001
unauth_code="$(curl --resolve simkama.example.test:8080:127.0.0.1 --silent --show-error -o /tmp/rb031-unauth.json -w '%{http_code}' -H 'Content-Type: application/json' -d '{"changes":{"nama_tampil":"Spoof"},"reason":"Synthetic unauthenticated attempt"}' "$BASE/api/v1/student-data-requests/self")"
check_status "unauthenticated self-service rejected" 401 "$unauth_code"
spoof_body='{"student_id":999999,"actor_id":999999,"changes":{"nama_tampil":"Spoof"},"reason":"Synthetic attempt with client-supplied student ID"}'
post_json client-student-id-rejected "$student_session" "$student_csrf" /api/v1/student-data-requests/self "$spoof_body" 422 rb031-client-student-id-0001
draft_body='{"actor_id":999999,"changes":{"nama_tampil":"Nama Koreksi Sintetis","email":"corrected.rb031@example.test"},"reason":"Permohonan koreksi profil untuk pengujian end-to-end."}'
post_json self-service-draft "$student_session" "$student_csrf" /api/v1/student-data-requests/self "$draft_body" 201 rb031-e2e-self-create-0001
request_id="$(jq -r '.request_id' /tmp/rb031-self-service-draft.json)"
post_json submit "$student_session" "$student_csrf" "/api/v1/student-data-requests/$request_id/submit" '{"expected_version":1,"actor_id":999999}' 200 rb031-submit-0001
post_json verification-start "$workflow_verifier_session" "$workflow_verifier_csrf" "/api/v1/student-data-requests/$request_id/verification/start" '{"expected_version":2,"actor_id":999999}' 200 rb031-verification-start-0001
post_json verification-complete "$workflow_verifier_session" "$workflow_verifier_csrf" "/api/v1/student-data-requests/$request_id/verification/complete" '{"expected_version":3,"basis_ref":"CI_FIXTURE:RB031_VERIFICATION","actor_id":999999}' 200 rb031-verification-complete-0001
post_json hold-for-unverified-authority "$reviewer_session" "$reviewer_csrf" "/api/v1/student-data-requests/$request_id/hold" '{"expected_version":4,"reason":"Kewenangan formal perubahan data belum diverifikasi oleh universitas.","actor_id":999999}' 200 rb031-hold-0001
php reconstruction/rb03-31/tests/inspect_e2e.php result "$request_id" | tee -a "$log"
echo "HTTP assertions: PASS=$PASS FAIL=$FAIL" | tee -a "$log"
[[ "$FAIL" -eq 0 ]]
