# CMS-010 — Public Navigation Management Foundation

**Status:** IMPLEMENTED — all CMS-010 CI gates PASS; final acceptance pending merge and archive read-back.  
**Production approval:** NO.

## Runtime contract

- Admin read: `GET /api/v1/cms/navigation` requires `CMS_NAVIGATION_READ`.
- Admin create: `POST /api/v1/cms/navigation/items` requires `CMS_NAVIGATION_MANAGE`, same-origin HTTPS Origin and CSRF.
- Admin update: `PUT /api/v1/cms/navigation/items/{id}` requires the same server-side controls.
- Public read: `GET /api/v1/public/navigation` returns only visible, valid root items and one level of children.

The stable primary navigation is stored as `nav_code=PRIMARY`. It is created lazily on the first authorized item save; no institutional labels or destinations are seeded. The static homepage navigation remains the fallback and is not replaced by an unapproved dataset.

## Target policy

- ROUTE: exact allowlist `/`, `/news`, `/announcements`, `/agenda`, `/beasiswa`, `/faq`.
- PAGE: existing `cms_page` with type GENERAL/SERVICE/PROFILE/FAQ, PUBLISHED status, published_at not in the future and valid_until absent or in the future. Public links resolve to canonical `/pages/{slug}`.
- EXTERNAL: HTTPS and exact host allowlist from `CMS_NAVIGATION_EXTERNAL_HOSTS`. The default allowlist is empty.

Maximum 50 items, root plus one child level, same-navigation parent only, no duplicate sibling labels, deterministic sort order, no cycles and no private/legacy routes.

## Permissions

`CMS_NAVIGATION_READ` and `CMS_NAVIGATION_MANAGE` are evaluated against an active IAM role assignment and exact SYSTEM/SYSTEM/1 scope. The module does not seed permissions, grant roles or provision users. Session bootstrap exposes effective permission flags; all reads and writes re-check authorization server-side.

## Tests

```sh
php -l reconstruction/cms-010/src/CmsNavigationService.php
php -l reconstruction/cms-010/src/CmsNavigationHttpController.php
php reconstruction/cms-010/tests/mysql_navigation.php
```

The MySQL integration test uses a disposable database and synthetic users/roles only. It covers target allowlists, publication windows, external host restrictions, hierarchy, duplicate labels, scope/permissions, CSRF, Origin and audit events.

## Production boundary

No production DDL, official menu dataset, role grant, account provisioning, real student/staff data, hosting upload or deployment is authorized.
