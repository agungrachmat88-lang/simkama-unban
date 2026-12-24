# RB03-26 — Fixed htdocs Package Boundary Candidate

Provenance: NEWLY_RECONSTRUCTED. Candidate only; not production-ready.

## Layout
```
htdocs/
  .htaccess
  index.php
  assets/                         # public static assets only
  _simkama_private/
    .htaccess                     # deny all HTTP access
    bootstrap.php                 # placeholder for private application bootstrap
    app/                          # private PHP source, config loader and migrations
    storage/                      # private runtime storage; never user-served
```

## Security boundary
- Configure the hosting document root as htdocs (the provider's fixed root).
- Only htdocs/index.php is an executable public PHP entry point.
- htdocs/_simkama_private contains application source, configuration loader, migrations and non-public runtime files.
- The root .htaccess explicitly denies requests for the private prefix before static-file pass-through or front-controller rewrite.
- The private directory has its own Require all denied rule as defense in depth.
- PHP include/require from index.php remains server-side and is tested separately from HTTP retrieval.
- Never store secrets in source control. Production secrets must be supplied using an account-supported secret mechanism only after its security properties are verified.
- User uploads must not be stored in a web-executable path. This prototype does not define an approved student-document storage service.

## Deployment gate
This package is not approved for production. Before any provider use, verify on the actual account: Apache/.htaccess override behavior, PHP version and extensions, private-path denial, direct-file denial, HTTPS/cookie behavior, DB connectivity/limits, upload and inode limits, and backup/recovery. If direct private-path requests are not reliably denied, reject this hosting target.

## Local verification
Run:
`bash reconstruction/rb03-26/tests/htdocs_package_boundary.sh`

The GitHub Actions workflow runs the same assertions in disposable Apache 2.4 / PHP 8.4. It does not contact InfinityFree.
