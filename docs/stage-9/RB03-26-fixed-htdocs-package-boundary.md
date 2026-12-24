# P65-RB.03-26 — Fixed-htdocs Deployment Package Boundary Prototype

Work ID: P65-RB.03-26
Change Request: GOV-CR-014
Version: 1.0
Date: 2026-12-25
Provenance: NEWLY_RECONSTRUCTED
Status: REVIEW — isolated package-boundary prototype only
Parent: P65-RB.03 (OPEN)
Production approval: NO

## 1. Objective
Resolve the architecture mismatch found by RB03-25 at the package-boundary level: provider document root is fixed at htdocs, while RB03-24 assumed a nested public directory. Establish and test a package layout where htdocs is the document root and non-public PHP files remain under an explicitly denied private prefix.

## 2. Candidate package layout
```
htdocs/
  .htaccess
  index.php
  assets/                    # public static assets only
  _simkama_private/
    .htaccess                # Require all denied
    bootstrap.php            # test canary; replace with integrated app bootstrap only after review
    app/                     # future private application source
    storage/                 # future private runtime storage
```

The delivered candidate intentionally contains only a minimal bootstrap canary. It is not the integrated SIMKAMA application package and does not copy/move accepted application source.

## 3. Access-control design
- Root .htaccess denies the _simkama_private URL prefix before pass-through/rewrite.
- The private directory contains a second Require all denied control.
- Only index.php is allowed as an executable public PHP file.
- Hidden files and sensitive extensions are denied.
- Existing public static assets pass through.
- Other routes are sent to the front controller.
- Server-side require of a private PHP file is expected to work; direct HTTP retrieval of the same file must fail.

The private prefix remains physically beneath htdocs because this is the fixed document-root packaging model. Its confidentiality therefore depends on the provider honoring .htaccess/Apache authorization directives. If this is not guaranteed on the actual account, the hosting target must be rejected.

## 4. Disposable verification
GitHub Actions run 51676462938 executed Apache 2.4.72 / PHP 8.4.29 in a disposable container with htdocs mounted as /var/www/html and mod_rewrite enabled. The test verified server-side include and denied direct HTTP access.

## 5. Acceptance criteria
- AC-01 htdocs is used as the only document root in the test container.
- AC-02 the front controller is reachable.
- AC-03 PHP include from the private directory works server-side.
- AC-04 direct private bootstrap request returns 403.
- AC-05 private directory listing returns 403.
- AC-06 private .htaccess direct request returns 403.
- AC-07 non-entry PHP execution returns 403.
- AC-08 hidden and SQL files return 403.
- AC-09 directory listing is disabled.
- AC-10 static asset pass-through and unknown-route front-controller behavior are verified.
- AC-11 GitHub source, workflow, test and design/report artifacts are read back.
- AC-12 Dropbox archive copies and both project registers are synchronized and read back.

## 6. Limitations and mandatory next gates
- This is not the complete SIMKAMA application; the application bootstrap and source have not been staged into this package.
- No actual InfinityFree account test was performed.
- No DB, credential, HTTPS/cookie, upload, storage, DNS/SSL or student-data behavior was tested.
- CI .htaccess success does not prove the target provider account honors the same directives or permits this directory structure.
- Before production consideration, stage the actual application into the private subtree, verify PHP extensions and DB behavior on an approved test account, test every direct-path variant, verify HTTPS and cookie semantics, review file/storage policy and complete security review.
- If any private file is retrievable over HTTP, or .htaccess overrides are unavailable, reject this hosting option.
- Production remains NOT APPROVED.

## 7. Decision boundary
The candidate package-boundary prototype may be accepted as a tested design artifact only. It does not close the InfinityFree deployment blocker or approve deployment.
