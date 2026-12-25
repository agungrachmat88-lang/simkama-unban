# CMS-005 module

**Status:** ACCEPTED / CLOSED — 10/10 criteria PASS.  
**Acceptance:** ACC-CMS-005.  
**Production approval:** NO.

CMS-005 adds the browser-based admin workspace for CMS Pages only.

## Contents

- `migrations/CMS-005-CSRF-GRACE-DELTA.sql`: candidate-only short-lived CSRF hash grace table. Apply only to disposable/test schema; do not run in production without a separate approved migration.
- `tests/http_contract.php`: auth session bootstrap, Origin, CSRF and protected CMS read route contracts.
- `tests/mysql_admin_workspace.php`: actual MySQL integration for cookie session rehydration, CSRF rotation/grace, exact IAM assignment/scope, dashboard aggregates and bounded page list/detail.

The page lifecycle itself remains in the accepted CMS-003 service. The CMS-005 UI uses its existing create/update/preview/publish contracts and does not introduce new content states or workflow semantics.

## Browser shell

- Root `/admin.html`
- `/assets/admin.css`
- `/assets/admin.js`

The browser keeps the CSRF token in memory only. The HttpOnly session bearer is sent by the browser cookie and is never exposed to JavaScript. Session bootstrap is POST, HTTPS-origin-bound and cookie-only. The UI never treats hidden buttons as authorization; every API enforces server-side permission and active scope.

## Test command

```sh
php reconstruction/cms-005/tests/http_contract.php
php reconstruction/cms-005/tests/mysql_admin_workspace.php
node reconstruction/cms-005/tests/admin-ui.spec.js
```

The browser test uses Playwright Chromium and a controlled API fixture. Backend/MySQL tests independently exercise the actual PHP services and PDO-backed session and authorization behavior.

## Production boundary

No production migration, role/user/permission seed, official content, student data, hosting upload or deployment is authorized by this module.
