# CMS-005 — IAM Permission Catalog Migration

File: `database/migrations/20261225_cms005_read_permissions.sql`

This migration registers two permission codes used by the protected CMS read models:

- `CMS_PAGE_READ`
- `CMS_DASHBOARD_VIEW`

It is idempotent and only inserts catalog entries when missing. It does not assign permissions to any role, alter role assignments, create users, or modify production data. An authorized IAM owner must review and separately grant the permissions to approved CMS roles through the institution's controlled IAM process.

Execution status: NOT RUN. Production migration approval: NO.
