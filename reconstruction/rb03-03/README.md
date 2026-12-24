# SIMKAMA UNBAN — Reconstructed PHP Application Skeleton

Status: reconstructed scaffold only (RB03-03). This is not the original P64 v1.2 or P65 v1.1 source package.

## Runtime
- PHP 8.4 CLI/web SAPI
- No framework or Composer dependency in this initial skeleton
- No database connection or physical schema is configured yet
- Timezone default: Asia/Jakarta

## Local smoke test
```sh
php -S 127.0.0.1:8080 -t public
```
Routes: `/`, `/health`, `/admin`. The admin route intentionally returns HTTP 503 until authentication, session, RBAC, permission and audit controls are implemented. Do not expose this scaffold as a production application.

## Static scaffold tests
```sh
php tests/scaffold_test.php
```

## Shared-hosting deployment shape
Set the document root to `public/` where supported. If the host cannot set a document root, deployment packaging must be redesigned so `app/`, `config/`, and private files are not web-accessible. No assumption is made about `.htaccess`, cron, shell access, or host-specific features.

## Module boundaries
- `Core`: request, response, router, module contract.
- `PublicPortal`: public read/presentation route boundary.
- `Admin`: protected workspace route boundary; currently fail-closed.
- `Identity`: future authentication, sessions, RBAC and SoD boundary.
- `Content`: CMS content types and publication lifecycle boundary.
- `Media`: media assets, galleries, validation and storage boundary.
- `StudentServices`: future operational domains; CMS must consume approved public projections, not duplicate transactions.

## Explicit non-implementation
No login, user provisioning, role/permission enforcement engine, PDO repository, SQL migration, CRUD, upload, scheduler, email, student transaction, official university master data, or external integration is enabled. These remain gated by schema reconciliation and subsequent work items.
