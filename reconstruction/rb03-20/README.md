# P65-RB.03-20 — Authentication and Session HTTP Endpoints

Status: IN PROGRESS — NEWLY_RECONSTRUCTED.
Change Request: GOV-CR-006.
Production approved: NO.

## Endpoints
- POST /api/v1/auth/login: exact HTTPS APP_ORIGIN validation, JSON credentials, RB03-16 AuthenticationService and LoginThrottle; bearer token is issued only as __Host-simkama_session cookie. Response contains CSRF token and expiry only.
- POST /api/v1/auth/logout: session-cookie authentication, CSRF validation, session revocation and cookie clearing.
- No GET state changes, no bearer in URL or JSON.

## Security
- APP_ORIGIN must exactly match an HTTPS origin.
- LoginThrottle enforces existing identity/IP failure limits.
- SecureCookie requires HTTPS and uses Secure, HttpOnly, SameSite=Lax, Path=/ host-only cookie.
- Generic credential errors; no account enumeration or SQL detail.
- JSON body <= 8 KiB.
- All tests use synthetic principals and callback fixtures.

## Tests
php reconstruction/rb03-20/tests/auth_http.php

## Exclusions
No password reset, MFA, external identity provider, account provisioning, institutional role seeds, production credentials, production DB/hosting or live user accounts.
