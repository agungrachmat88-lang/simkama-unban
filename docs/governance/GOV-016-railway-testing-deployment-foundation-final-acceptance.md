# GOV-016 — Railway Testing Deployment Foundation — Final Acceptance Report

**Date:** 25 December 2026  
**Work ID:** GOV-016  
**Acceptance ID:** ACC-GOV-016  
**Status:** ACCEPTED / CLOSED — testing deployment only  
**Production approval:** NO

## 1. Scope

Prepare and validate a reproducible Apache/PHP 8.4 fixed-htdocs container and deploy a separate application preview service to the existing SIMKAMA Railway testing environment. Preserve the existing MySQL testing service and its volume. No production migration, production credentials, student data, institutional user provisioning, or production domain/deployment is included.

## 2. Implementation

- Added root `Dockerfile`: multi-stage build based on `php:8.4-apache`, builds the accepted RB03-29 fixed-htdocs package, enables Apache rewrite/headers, and installs `mysqli` and `pdo_mysql`.
- Added `.dockerignore` excluding repository metadata, local environment files and build output while retaining required SQL migration files in the build context.
- Added `.github/workflows/gov-016-railway-runtime.yml` to validate package build, PHP syntax, Docker image build, homepage response and private source denial.
- Merged PR #22 using squash; merge commit: `5ab35f93d83028aa960253d188ef019c4658e8f2`.

## 3. CI evidence

GitHub Actions run `51730470892` — **SUCCESS**. Job `package-and-image` succeeded, including:
1. Fixed-htdocs package build.
2. PHP source syntax verification.
3. Apache/PHP 8.4 container build.
4. Runtime HTTP verification of homepage and admin shell.
5. Private subtree/bootstrap source denial (403).

## 4. Railway testing deployment

Project: `SIMKAMA-UNBAN-MYSQL84-TEST`  
Environment: `testing`  
Application service: `simkama-web-preview`  
Service ID: `ffd3dd95-cbe9-406a-8d13-20f09119a41f`  
Deployment ID: `92236b99-ec5c-401c-858d-930887266644`  
Deployment status: **SUCCESS**  
Preview URL: https://simkama-web-preview-testing.up.railway.app/  
Railway domain target port: 80.

### Railway verifier evidence

- Homepage verifier `f316195b-655a-4df1-8387-5a1529fdeb1b`: **VERIFIED**. Browser opened the public preview, observed page title `SIMKAMA UNBAN | Universitas Bandung`, confirmed visible text `SIMKAMA` and `body`.
- Private-source verifier `358c78e5-f9a1-4801-8764-207fca98a7f9`: **VERIFIED**. Public GET to `/_simkama_private/reconstruction/rb03-28/bootstrap.php` returned HTTP 403.

### Existing MySQL service preservation

After deployment, Railway status confirms:
- `mysql84-simkama` remains present.
- Existing deployment `8bde0031-360f-4bc8-927b-f0a73c89bfb5` remains SUCCESS.
- Existing volume `simkama-mysql84-data`, 500 MB, mount `/var/lib/mysql`, remains attached.
- New application service has no volume and no environment variables configured.

The homepage preview is intentionally static and does not depend on database connectivity. Database-backed routes remain subject to the existing backend configuration and must not be treated as production-ready.

## 5. Acceptance matrix

| Criterion | Result | Evidence |
| --- | --- | --- |
| GOV16-01 Reproducible PHP 8.4 fixed-htdocs container | PASS | Dockerfile and successful CI image build |
| GOV16-02 Package and PHP syntax checks | PASS | GitHub Actions run 51730470892 |
| GOV16-03 Homepage serves publicly | PASS | Railway browser verifier f316195b-655a-4df1-8387-5a1529fdeb1b |
| GOV16-04 Private application source is denied | PASS | Railway HTTP verifier 358c78e5-f9a1-4801-8764-207fca98a7f9, HTTP 403 |
| GOV16-05 Separate application service deployed to testing | PASS | Railway deployment 92236b99-ec5c-401c-858d-930887266644 SUCCESS |
| GOV16-06 Existing MySQL testing service and volume preserved | PASS | Post-deploy Railway environment status |
| GOV16-07 Production boundary preserved | PASS | No production project/domain/credentials/migration or student data touched |
| GOV16-08 Evidence recorded | PASS | GitHub report, CI run and Railway verifier records |

## 6. Final decision

**ACC-GOV-016: ACCEPTED / CLOSED — 8/8 criteria PASS.**

The temporary public homepage preview is available at https://simkama-web-preview-testing.up.railway.app/.

CMS-011 remains REGISTERED / NOT STARTED. GOV-016 did not start or modify CMS-011. The existing MySQL service remains testing-only. The new application service has no database credentials configured; therefore database-backed pages and administrative operations are not certified as functional through this preview.

**Production approval: NO.** No official domain, production data, role provisioning, production database migration, backup/recovery certification, or institutional production sign-off is implied by this acceptance.
