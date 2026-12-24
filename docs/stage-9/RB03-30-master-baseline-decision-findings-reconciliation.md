# P65-RB.03-30 — Master Baseline Decision and Findings Reconciliation Report

Work ID: P65-RB.03-30  
Change Request: GOV-CR-017  
Version: 1.0  
Date: 25 December 2026  
Provenance: NEWLY_RECONSTRUCTED reconciliation based on accepted RB03-04, RB03-11, RB03-12, RB03-14, RB03-15, RB03-17 and RB03-29 evidence.  
Status: ACCEPTED / CLOSED — internal technical baseline decision and parent-register reconciliation only.  
Production schema approval: NO.

## 1. Objective

The parent execution sequence and historical RB03-04 findings were not fully synchronized with the later accepted technical work. The original Database Master v1.1 SQL/manifest remain unrecovered, but a distinct reconstructed database candidate has passed clean-import verification on MySQL and MariaDB. This work records an internal technical replacement decision, reconciles the findings, and updates the parent execution sequence through RB03-29.

## 2. Internal technical baseline decision

Decision GOV-CR-017: designate SIMKAMA-DB-CANDIDATE-RB03-17 v1.0.0 as the controlled technical integration baseline for continued application development.

Identity and limitations:
- This is a NEWLY_RECONSTRUCTED candidate, not the missing original Database Master v1.1, P64 v1.2 or P65 v1.1 package.
- The candidate SQL is derived from the archived consolidated v1.0 base plus accepted RB03-14 FK, RB03-15 identity/CMS and RB03-16 IAM deltas.
- The candidate passed disposable MySQL 8.0.46 and MariaDB 10.11.20 clean-import checks with 24/24 assertions on each engine.
- The verified candidate inventory is 65 tables, 492 columns, 73 foreign keys and 169 secondary indexes on both engines.
- This decision authorizes technical integration and further disposable testing only. It does not freeze a production schema, authorize a production migration, seed institutional roles/data, or approve deployment.
- The historical Database Master v1.1 remains NOT RECOVERED. If later recovered, it must be compared through controlled change review; do not overwrite this candidate or relabel it as the historical original.

## 3. Checksum disposition

The embedded sha256 field in the RB03-11 validation JSON is untyped and does not match the independently computed hashes of the available DDL, consolidated SQL or validation JSON. RB03-15 explicitly classified it as UNTRUSTED / UNRESOLVED HISTORICAL METADATA and generated a new byte-derived integrity manifest for the actual candidate inputs.

Decision: the untyped historical value is not an integrity anchor and does not block use of the new candidate manifest. Its unknown historical subject is preserved, not guessed or overwritten. Future source verification must use the independent RB03-15/RB03-17 manifests and exact source bytes.

## 4. RB03-04 finding reconciliation

| Finding | Original issue | Current disposition | Evidence / remaining boundary |
| --- | --- | --- | --- |
| F01 | Original Database Master v1.1 and manifest unavailable | RESOLVED FOR TECHNICAL INTEGRATION BY GOV-CR-017; original remains NOT RECOVERED | RB03-17 candidate formally selected as reconstructed technical baseline only |
| F02 | No MySQL/MariaDB runtime verification | CLOSED FOR CANDIDATE BASELINE | RB03-17 clean import on MySQL 8.0.46 and MariaDB 10.11.20; 24/24 each |
| F03 | Missing period/actor foreign keys | CLOSED FOR EIGHT IDENTIFIED REFERENCES | RB03-14 adds and tests eight constraints on both engines; residual constraints not inferred |
| F04 | Polymorphic references cannot be protected by ordinary FKs | CLOSED FOR SERVICE-GUARD DESIGN | RB03-15 allowlists record/scope types, target-existence checks and fail-closed behavior; ownership/permission/scope still enforced by caller |
| F05 | Username/email/business uniqueness unclear | PARTIALLY RESOLVED | RB03-15 globally unique canonical username; email remains non-unique and not a login/recovery key; other business keys remain conditional and must not be guessed |
| F06 | Institutional authority and official master data unverified | PENDING EXTERNAL VERIFICATION | Default-deny; no fabricated role/authority/seed; authorized university owner must verify |
| F07 | Legacy schema not equivalent to candidate | OUT OF SCOPE FOR GREENFIELD TECHNICAL BASELINE; MIGRATION GATE REMAINS OPEN IF LEGACY DATA MUST BE PRESERVED | database_lengkap.sql remains separate; no automatic ETL or import authorized |
| F08 | CMS persistence gap | CLOSED FOR CANDIDATE PERSISTENCE MODEL | RB03-15 adds eight CMS tables and verifies CRUD-level persistence constraints on both engines; full publication/media UI integration remains future application work |

No finding is silently deleted. Partial or external dispositions remain explicitly visible.

## 5. Parent execution sequence correction

The parent master execution sequence must list RB03-01 through RB03-29 in order, with:
- RB03-01 to RB03-04 accepted in their bounded scopes;
- RB03-05 still IN PROGRESS pending integrated application/database workflow validation;
- RB03-06 to RB03-29 accepted in their bounded scopes;
- parent P65-RB.03 remains OPEN until the remaining end-to-end integration and completeness gates pass.

RB03-27, RB03-28 and RB03-29 are not merely append-only report references; they are included in the reconciled execution history. No previously CLOSED item is reopened.

## 6. Acceptance criteria

| ID | Criterion | Result |
| --- | --- | --- |
| AC-01 | Candidate provenance and original-artifact distinction preserved | PASS |
| AC-02 | Internal technical baseline replacement decision documented | PASS |
| AC-03 | Production schema freeze and migration explicitly excluded | PASS |
| AC-04 | Historical untyped checksum classified and new integrity manifest adopted | PASS |
| AC-05 | F01-F08 reconciled to current evidence and remaining boundaries | PASS |
| AC-06 | MySQL/MariaDB runtime evidence cross-referenced | PASS |
| AC-07 | Parent execution sequence reconciled through RB03-30 | PASS |
| AC-08 | RB03-05 remains open; no premature parent closure | PASS |
| AC-09 | Dropbox/GitHub report and parent register read-back | PASS |

## 7. Remaining parent work

Only the following technical gate is activated next: integrated end-to-end verification of the packaged HTTP application against the reconstructed candidate database using synthetic test identities and data on disposable MySQL/MariaDB. This is RB03-05 continuation, not a repeat of earlier component tests.

External institutional approval, actual InfinityFree account validation, production secrets, production database migration and official master-data verification remain separate gates and are not fabricated by this decision.

## 8. Final acceptance

P65-RB.03-30: ACCEPTED / CLOSED. Dropbox report revision 2, parent Paper plan revision 37, GitHub report and parent register read back; GitHub PR #3 merged to main.  
GOV-CR-017: APPROVED internally for technical integration baseline only.  
Parent P65-RB.03: IN PROGRESS / OPEN.  
Production schema: NOT APPROVED / NOT FROZEN.
