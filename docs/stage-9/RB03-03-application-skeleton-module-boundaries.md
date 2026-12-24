# RB03-03 — Reconstructed Application Skeleton and Module Boundaries

Work ID: P65-RB.03-03
Parent: P65-RB.03 (IN PROGRESS)
Date: 24 December 2026
Version: 1.0
Status: REVIEW — implementation scaffold only
Provenance: NEWLY_RECONSTRUCTED, derived from accepted CMS-001 v1.0, CMS-002 v1.0, and P65-RB.02 WF-001/BP-001 implementation contract v1.0. This is not recovered P64 v1.2 or P65 v1.1 source.

## 1. Objective and scope
Create a minimal modular PHP 8.4 application skeleton and explicit module boundaries. It provides a front controller, request/response/router primitives, a module registration contract, separate public/admin route providers, and boundaries for Identity, Content, Media, and future Student Services.

This is an architecture and scaffold deliverable only. It does not implement business transactions, authentication, physical schema, CRUD, upload, scheduler, notifications, or external integration.

## 2. Accepted-source traceability
| Accepted source | Design decision derived |
| --- | --- |
| CMS-001 §§1–3 | One application with separate public and admin experiences; backend authority enforcement; no invented institutional authority |
| CMS-001 §§4–8 | Public content presentation separated from operational source-of-truth modules |
| CMS-001 §6 | Content lifecycle states represented as a boundary contract; no transition engine yet |
| CMS-001 §7 | Logical entities inform module grouping only; no physical table mapping inferred |
| CMS-001 §9 | PHP 8.4, PDO/MySQL compatibility target, modular MVC direction, shared-hosting constraints |
| CMS-002 §§3–4 | Public/admin route and navigation separation |
| CMS-002 §§6–7 | Public portal and admin workspace responsibility boundaries |
| CMS-002 §§9–11 | Server-side validation, default-deny security, privacy and audit requirements |
| P65-RB.02 §§4–10 | Identity/scope/assignment/SoD and workflow must fail closed; official master data must not be guessed |
| P65-RB.02 §13 | Coding of BP-001/WF-001 remains gated on recovery/schema reconciliation |

## 3. Directory structure
- reconstruction/rb03-03/app/Core: ModuleProvider.php, Request.php, Response.php, Router.php
- reconstruction/rb03-03/app/Modules/Admin: Routes.php
- reconstruction/rb03-03/app/Modules/Content: ModuleBoundary.php
- reconstruction/rb03-03/app/Modules/Identity: ModuleBoundary.php
- reconstruction/rb03-03/app/Modules/Media: ModuleBoundary.php
- reconstruction/rb03-03/app/Modules/PublicPortal: Routes.php
- reconstruction/rb03-03/app/Modules/StudentServices: ModuleBoundary.php
- reconstruction/rb03-03/config/app.example.php
- reconstruction/rb03-03/public/index.php
- reconstruction/rb03-03/tests/scaffold_test.php
- reconstruction/rb03-03/bootstrap.php
- reconstruction/rb03-03/.gitignore
- reconstruction/rb03-03/README.md

## 4. Module responsibility and dependency rules
| Module | Owns | Must not own |
| --- | --- | --- |
| Core | HTTP request normalization, response emission, explicit route registration, module provider contract | Domain rules, user roles, database schema |
| PublicPortal | Public route composition and public read presentation boundary | Draft/review data, operational transactions, private student data |
| Admin | Admin route namespace and future protected workspace | Authentication implementation duplicated locally; permission decisions made in UI |
| Identity | Future users, authentication, sessions, roles, permissions, assignments, SoD | Content authoring and domain transactions |
| Content | CMS pages, announcements, articles, banners, navigation, FAQ, site settings and publication lifecycle | Duplicate authoritative event/scholarship/achievement/organization transactions |
| Media | Media assets, albums, gallery items, file validation and storage policy | Authorization decisions made only from filenames or obscure public URLs |
| StudentServices | Future operational request, scholarship, achievement, organization and event processes | CMS page rendering and duplicate content publishing |

Dependency direction:
1. Core is domain-agnostic.
2. Route providers depend on Core contracts.
3. Domain modules expose application services/contracts through explicit interfaces in later work.
4. CMS public projections may consume approved read models from StudentServices; CMS must not own those operational transactions.
5. Identity is a cross-cutting security dependency. Protected actions must not execute before server-side authorization.
6. After persistence design, modules must not query another module's physical tables directly; use explicit application/read-model contracts.

## 5. Route and execution boundary
Current registered routes:
- GET / — safe scaffold landing response, not production homepage.
- GET /health — minimal non-sensitive process health response.
- GET /admin — HTTP 503 by design until authentication/session/RBAC/audit exist.
- Unknown routes — HTTP 404.

Router rejects duplicate method/path registration. Request parsing normalizes method and path. Response emits status, headers, and body. No dynamic route parameters, middleware pipeline, CSRF, sessions, database connection, or error page system is implemented in this work item.

## 6. Security defaults
- Admin route remains disabled (503) rather than exposing a login/dashboard shell without actual authentication.
- Identity boundary declares default policy DENY.
- No secrets, credentials, personal student data, or institutional identity facts are embedded.
- No PDO connection is opened and no SQL is issued.
- No file upload or writable public storage is enabled.
- No database migration is created or executed.
- A boundary constant is not evidence of a complete RBAC implementation.

## 7. Hosting shape
The scaffold expects the web document root to be reconstruction/rb03-03/public (or the contents of that directory as the deployed document root). Private application/configuration code must remain outside the document root. If a shared host cannot set a safe document root, a separate deployment packaging design is required; do not copy the entire directory into a public web root.

No host-specific rewrite, cron, mail, shell, SSH, Node.js, or remote database capability is assumed. Final hosting compatibility remains subject to a later capability check.

## 8. Verification performed
Environment: PHP CLI 8.4.24. PDO core present; pdo_mysql absent.
- PHP syntax checks: 14/14 PASS.
- Scaffold test script: 6/6 PASS.
- Health route returns 200.
- Public root route returns 200.
- Admin route returns 503 (fail-closed).
- Unknown route returns 404.
- Route inventory is deterministic.
- Duplicate route registration is rejected.
- No MySQL connection, PDO repository, browser test, production build, host deployment, authentication test, or RBAC test was performed.

## 9. Known limitations and gates
1. The existing static prototype remains separate; this scaffold does not replace or merge it into PHP.
2. No physical database schema is inferred from logical entity names. RB03-04 must reconcile domain model and schema evidence before repositories/migrations.
3. Identity and permission enforcement are not implemented; admin route stays disabled.
4. The full CMS screen set is not implemented; only boundaries are laid down.
5. BP-001/WF-001 business logic is not implemented. Its source/schema/authority gates remain in force.
6. Public page content and university master data remain unconfigured.
7. The scaffold is not production deployable or suitable for collecting personal data.

## 10. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| RB03-03-AC01 | Structure traces to accepted CMS-001/CMS-002/P65-RB.02 sources | PASS |
| RB03-03-AC02 | Public and admin boundaries are distinct | PASS |
| RB03-03-AC03 | Core HTTP/router/module contracts exist and are syntax-valid | PASS |
| RB03-03-AC04 | Domain module responsibilities and non-overlap are documented | PASS |
| RB03-03-AC05 | Identity boundary explicitly defaults to deny | PASS |
| RB03-03-AC06 | Admin route fails closed until security implementation | PASS |
| RB03-03-AC07 | No physical schema or authority is invented | PASS |
| RB03-03-AC08 | PHP syntax checks pass 14/14 | PASS |
| RB03-03-AC09 | Scaffold route tests pass 6/6 | PASS |
| RB03-03-AC10 | Hosting/private-code boundary and limitations documented | PASS |
| RB03-03-AC11 | GitHub branch artifacts read back and manifest identifiers verified | PASS — 16/16 files read back |

## 11. Final disposition
This work may be internally accepted only for the reconstructed scaffold and module-boundary scope. It must not be represented as application feature completion, authentication readiness, database readiness, production readiness, or recovery of original P64/P65 source.
