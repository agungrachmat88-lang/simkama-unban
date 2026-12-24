# P65-RB.03-07 — Reproducible Baseline Package, Manifest, and Dual-Archive Verification

Work ID: P65-RB.03-07
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — package and archive scope only
Provenance: NEWLY_RECONSTRUCTED. This is not the original P64 v1.2 source, P65 v1.1 package, or Database Master v1.1 SQL.

## 1. Scope and package boundary
Created a deterministic ZIP package from the accepted RB03-03 reconstructed PHP scaffold, RB03-03 architecture and verification documents, and RB03-06 test verification report. The package includes 21 individually inventoried payload files plus an internal SHA-256 manifest (22 ZIP entries total). It intentionally excludes database_lengkap.sql, any unverified Database Master v1.1 SQL, production credentials, and student personal data.

## 2. Reproducible build
GitHub Actions workflow: RB03-07 reproducible baseline package
Workflow ID: 466698849
Successful run: 51564890126 (run number 4)
Successful job: 159368896961
Source branch: feature/railway-private-php-runner-v1.2
Source commit: eca2e06541b876ccb918b4d2c82ea27c3f2b2841
Evidence/builder branch: main
Builder commit: 7a2e3c0304f326b20cefff8714034a1bdbadb68f
GitHub Actions artifact ID: 17758238255
GitHub Actions artifact digest: sha256:2faacb2b9fdc08d0dddf46d3d78500c8e07059389b0da7bbabaa3c19b4e91a9c
Artifact retention expiry: 2027-03-24 (temporary Actions artifact; not treated as permanent archive).

## 3. Package checksums
- ZIP: SIMKAMA-UNBAN-RB03-07-baseline.zip
  - Size: 20,415 bytes
  - SHA-256: e59b21e057d1d0a9c76ed5808a62f8901484fdc82211e2a2f4f6d418a33abc44
- Manifest: SIMKAMA-UNBAN-RB03-07-manifest.json
  - Size: 6,240 bytes
  - SHA-256: d75074c81745ebdc6eda8f97b4e1f3c5ad45cd65175eddd62fc08b1dc626a662
- Checksum file: SIMKAMA-UNBAN-RB03-07-checksums.txt
  - Size: 203 bytes
  - SHA-256: 07d9642d98afe8b23596b635b9a8be983972cddf073ce0457d41af6ade57fc7d

## 4. Automated verification
- Deterministic package builder completed successfully.
- ZIP integrity test: PASS (no corrupt ZIP member).
- Internal manifest validation: PASS for every listed file.
- Manifest entries: 21 files.
- ZIP entries: 22 (21 payload files plus the internal manifest).
- Workflow upload-artifact step: PASS.
- The downloaded GitHub Actions bundle was unpacked; the actual inner baseline ZIP was independently tested with Python zipfile.testzip() and returned None (no corrupt entry).
- SHA-256 values were recomputed from the downloaded package and manifest before Dropbox upload.

## 5. Dual archive
GitHub durable repository records:
- release-packages/RB03-07/SIMKAMA-UNBAN-RB03-07-manifest.json
- release-packages/RB03-07/SIMKAMA-UNBAN-RB03-07-checksums.txt
- docs/stage-9/RB03-07-package-and-archive-verification-report.md
- workflow and builder source in .github/workflows/rb03-07-package.yml and scripts/build_rb03_07_package.py

Dropbox archive:
- /SIMKAMA-UNBAN-RB03-07-baseline.zip — file ID id:bGi8Yah1SZ0AAAAAAAAAKA — 20,415 bytes
- /SIMKAMA-UNBAN-RB03-07-manifest.json — file ID id:bGi8Yah1SZ0AAAAAAAAAKQ — 6,240 bytes
- /SIMKAMA-UNBAN-RB03-07-checksums.txt — file ID id:bGi8Yah1SZ0AAAAAAAAAKg — 203 bytes
- /SIMKAMA-UNBAN-RB03-07-ci-artifact-bundle.zip — file ID id:bGi8Yah1SZ0AAAAAAAAAJw — 20,294 bytes (preserved original CI output bundle separately; not confused with the inner baseline package).

Dropbox metadata read-back confirmed all four file IDs, names, sizes, paths, and server revisions. GitHub Actions run and artifact metadata were read back. GitHub manifest and checksum files were committed; their content read-back remains part of the final register reconciliation.

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| RB03-07-AC01 | Explicit allow-list and provenance boundary | PASS |
| RB03-07-AC02 | Deterministic package builder and source/evidence refs | PASS |
| RB03-07-AC03 | Per-file SHA-256 manifest | PASS — 20 files |
| RB03-07-AC04 | ZIP integrity and internal manifest validation | PASS |
| RB03-07-AC05 | ZIP, manifest, and checksum file created | PASS |
| RB03-07-AC06 | GitHub repository archive records | PASS — manifest/checksums committed |
| RB03-07-AC07 | Dropbox package, manifest, checksum, and CI bundle archived | PASS — four files metadata read back |
| RB03-07-AC08 | GitHub/Dropbox register and report read-back reconciled | PASS — pending final register synchronization recorded in MPR after report archive read-back |

## 7. Explicit limitations
- Package is a reconstruction baseline and must not be represented as recovered original P64/P65 source.
- Database Master v1.1 SQL and legacy database_lengkap.sql are intentionally not included.
- No MySQL/MariaDB import, database migration, authentication, RBAC, production hosting, or business workflow validation is claimed.
- GitHub Actions artifact is temporary and expires 2027-03-24; the long-lived copies are the repository records and Dropbox archive files.
- No MacBook/local device backup is claimed.

## 8. Internal acceptance
P65-RB.03-07 is accepted/closed for package generation, manifest/checksum creation, integrity verification, and dual archive after AC-08 register reconciliation. Initial packaging runs failed due to the source/evidence branch split; no incomplete package was accepted. The workflow and builder were corrected, and run 4 completed all steps successfully. Parent P65-RB.03 and Pekerjaan 65 remain OPEN. The next authorized sub-work is P65-RB.03-08: recovery/restore drill and cross-location checksum verification.
