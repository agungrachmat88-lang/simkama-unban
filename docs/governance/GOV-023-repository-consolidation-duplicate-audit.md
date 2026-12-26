# GOV-023 — Repository Consolidation and Duplicate Audit

Date: 26 December 2026
Scope: GitHub repository `agungrachmat88-lang/simkama-unban`, default branch snapshot audited before this change.
Status: PARTIAL — one redundant CI workflow removed on a review branch; remaining historical and database artifacts retained pending semantic/provenance review.

## 1. Inventory and exact-duplicate check

- 304 tracked files were enumerated from the recursive Git tree on `main`.
- 0 groups of files shared an identical Git blob SHA. Therefore no byte-identical duplicate files were detected in that snapshot.
- Inventory included 30 GitHub Actions workflow files, 96 files under `docs/`, and 17 SQL files.

An identical-blob scan does not prove semantic uniqueness. Similarity, schema lineage, historical provenance and workflow behavior require separate review.

## 2. Consolidation executed

Removed `.github/workflows/rb03-11-package.yml` from this maintenance branch only.

Reason:
- It and `.github/workflows/rb03-11-package-v2.yml` both trigger on pushes to `main` and manual dispatch.
- Both call the same `scripts/build_rb03_11_package.py`.
- Both upload the same three artifact paths under the same artifact name.
- The older workflow checks out mutable `main`, while v2 checks out the exact triggering commit (`github.sha`). The latter gives reproducible commit-bound provenance and is retained as the canonical RB03-11 package workflow.

The removal does not delete previous workflow runs or their artifacts. The retained workflow must be verified after merge by a future normal run; no run was deliberately triggered for this cleanup.

## 3. Database SQL files — no deletion

The 17 SQL files are not established duplicates merely because they share tables or schema fragments. In particular:
- RB03-11 is a distinct consolidated v1.0 candidate with its own provenance and explicit historical limitations.
- RB03-12 is a DDL evidence copy/runtime input.
- RB03-14, RB03-15, RB03-16 and RB03-18/RB03-21 contain incremental schema deltas.
- RB03-17 is the reconstructed consolidated technical candidate assembled from identified earlier components.
- RB03-30 is a testing-only canonical bootstrap bundle, not a production schema or replacement for the source history.
- CMS migration SQL files represent module-specific additions.

Deleting these would risk breaking build/test references, erasing provenance, or removing required migration history. The selected technical integration baseline remains RB03-17 as documented in GOV-CR-017/RB03-30; RB03-30 remains test-only. No production schema is approved by this audit.

## 4. Documentation and workflow history — retained

The 96 `docs/` files include specifications, stage reports, verification records, acceptance evidence and governance decisions. Later reports supersede some earlier status snapshots, but that is not sufficient evidence that the earlier records are duplicates. Historical reports and CI workflows are retained unless a reference/dependency audit proves safe retirement.

Other workflows with similar naming are not automatically duplicates: they cover different stages, checks or artifact purposes. They require run-history and dependency mapping before any retirement.

## 5. Safety and validation

- Change is isolated on `maintenance/repository-consolidation-audit`; default branch `main` is unchanged.
- PR #39 (RB03-31 MySQL/MariaDB E2E runner issue) is not modified, closed or merged by this cleanup.
- No production database, live data, deployment, credentials, secrets, or historical artifacts were changed.
- No new workflow run was triggered intentionally; this avoids unnecessary GitHub Actions consumption.
- Review the diff and YAML syntax before merging. Post-merge verify that the retained RB03-11 v2 workflow runs once and produces the expected package artifact.

## 6. Disposition

- Exact duplicate files: none detected in the audited main snapshot.
- Redundant workflow: one removed on maintenance branch; canonical v2 retained.
- Database SQL and historical documentation: retained pending dependency/provenance audit.
- Overall status: OPEN / PARTIAL, not FULL PASS. Further semantic deduplication requires dependency mapping and controlled validation.
