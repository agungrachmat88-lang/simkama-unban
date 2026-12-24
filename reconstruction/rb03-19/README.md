# P65-RB.03-19 — BP001 HTTP Application Integration

Status: IN PROGRESS — NEWLY_RECONSTRUCTED.
Change Request: GOV-CR-005.
Production approved: NO.

## Included
- HttpRequest: normalized method/path/headers/cookies/body.
- HttpResponse: JSON responses with no-store and nosniff.
- Bp001HttpController: session-cookie authentication, CSRF, strict JSON/body limits, validated routes and service composition using RB03-16/RB03-18.
- Test harness: deterministic synthetic identity, CSRF, authorization and service callbacks.

## Security contract
The only accepted bearer source is the __Host-simkama_session cookie. The actor ID comes only from the authenticated principal. Request JSON fields such as actor_id, user_id, role, permission and scope_id are ignored. Every POST route requires CSRF. GET and unknown routes return 404. Internal exceptions are never reflected.

## Run
php reconstruction/rb03-19/tests/http_controller.php

## Explicit exclusions
No login UI, no production cookie issuance, no production database/hosting, no official data mutation, no institutional role/permission seeds, no file uploads, no external systems, and no APPROVED/REJECTED academic decision.
