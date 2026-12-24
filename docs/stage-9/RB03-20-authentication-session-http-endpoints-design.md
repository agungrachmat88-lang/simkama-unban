# P65-RB.03-20 — Authentication and Session HTTP Endpoints Design

Work ID: P65-RB.03-20
Change Request: GOV-CR-006
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Provenance: NEWLY_RECONSTRUCTED

## Objective
Expose existing RB03-16 AuthenticationService, SessionManager and SecureCookie through a minimal HTTPS-only HTTP boundary. Tests use synthetic accounts and disposable CI only.

## Endpoints
- POST /api/v1/auth/login — validate exact configured HTTPS APP_ORIGIN, JSON credentials, then invoke AuthenticationService::login. Issue bearer only as __Host-simkama_session Secure/HttpOnly/SameSite=Lax cookie. Return csrf_token and expires_in only; never return bearer/session_token.
- POST /api/v1/auth/logout — require valid session cookie and X-CSRF-Token; revoke the session and clear the cookie.
- No GET endpoint; no token in URL, logs or response body.

## Security
- APP_ORIGIN must be configured as a single canonical HTTPS origin; exact origin match required. Missing or malformed configuration fails closed.
- Login response uses generic credential failure; AuthenticationService/LoginThrottle enforce existing rate limiting.
- SessionManager stores token hashes only; SessionManager::authenticate validates active/unexpired sessions.
- CSRF token delivered once in login response and stored hashed by RB03-16; logout checks CSRF before revocation.
- SecureCookie enforces HTTPS and __Host- cookie semantics.
- Login endpoint never exposes account-existence detail, throttle internals, SQL errors or bearer token.
- Request body <= 8 KiB, application/json object only.
- No CORS wildcard, no state-changing GET, no credentials in query string.

## Tests
Synthetic callback tests cover missing/wrong Origin, insecure/malformed APP_ORIGIN, malformed JSON, oversized body, missing credentials, generic login denial, successful login cookie issuance without bearer leakage, CSRF token delivery, missing/invalid logout session, missing/invalid logout CSRF, successful revoke/cookie clear, generic internal errors, and no-cache/security headers.

## Acceptance
AC01–AC15 cover origin validation, HTTPS-only config, generic failures, rate-limit delegation, cookie security attributes, bearer secrecy, CSRF delivery/validation, logout revocation, body validation, error mapping, synthetic tests, PHP 8.4 CI, source/checksum dual archive and MPR reconciliation.

## Exclusions
No password reset, MFA, external identity provider, user provisioning, production credentials, institutional role/permission seeds, production database/hosting or live user accounts.
