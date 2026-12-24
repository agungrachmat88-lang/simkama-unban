# GOV-005 — Artifact Continuity and Recovery Control Standard

Work ID: GOV-005
Change Request: GOV-CR-001
Version: 1.0
Date: 2026-12-24
Status: IN PROGRESS
Owner: AI project delivery under delegated internal PO authority
Project: SIMKAMA UNBAN
Repository: agungrachmat88-lang/simkama-unban

## 1. Purpose and authority
This standard establishes preventive and detective controls so project artifacts are identifiable, recoverable, independently verifiable, and never dependent on chat history or a single storage location. It supplements the existing Master Project Register (MPR) and does not reopen or replace previously CLOSED work.

## 2. Mandatory artifact identity
Every deliverable receives a unique Artifact ID and records: Work ID, title, semantic version, provenance class, creation/update date (UTC), canonical GitHub repository/path/ref, Git commit SHA, Git blob SHA, Dropbox file/document ID and revision where applicable, SHA-256 of exported bytes where applicable, status, dependencies, and verification evidence. No artifact may be described as archived until its storage operation succeeds and read-back succeeds.

## 3. Provenance classes
Use only: RECOVERED_ORIGINAL, VERIFIED_COPY, DERIVED_FROM_ACCEPTED_SPEC, NEWLY_RECONSTRUCTED, and UNRESOLVED. Preserve original files as immutable evidence. Reconstructed material must never impersonate an original package.

## 4. Dual archive protocol
For every source, SQL, specification, report, manifest, test evidence, and release package:
1. Write the canonical version to GitHub with a unique path/version and commit.
2. Save a corresponding archive copy or Paper record in Dropbox.
3. Read back both locations after writing.
4. Compare exact text or file SHA-256 where byte-equivalent copies are intended; otherwise record the transformation and relationship.
5. Record both locations and verification results in the MPR.
6. Do not close the Work ID until all required copies and evidence are verified.

## 5. Release manifest and checksum
Every package/release must include MANIFEST.json (or a documented equivalent) listing relative path, byte size, SHA-256, provenance class, source reference, and build/test role for each file. Generate SHA-256 from actual bytes, not filenames or metadata. Verify every entry after packaging and after archive retrieval. Include a manifest checksum and package checksum. Never place secrets, live credentials, or unencrypted student personal data in archives.

## 6. Append-only change control
Never silently overwrite an accepted artifact. Any correction creates a new version or a narrowly scoped revision with a Change Request, defect evidence, impact assessment, old/new checksums, and register update. Retain prior versions and commit history. CLOSED work is reopened only for a proven defect or approved controlled change.

## 7. Recovery and backup controls
Maintain GitHub as version-controlled source and Dropbox as independent archive. Maintain an artifact index and recovery instructions in both locations. Before any destructive or replacement operation, verify at least one recoverable prior copy and preserve its checksum. Periodically perform read-back/recovery drills. Local device backup is recorded only when independently evidenced; do not claim it from cloud copies.

## 8. Failure handling
If one archive write or read-back fails, mark the artifact ARCHIVE-DEGRADED and the Work ID REVIEW/BLOCKED as appropriate; do not report completion. Retry only after checking the exact operation outcome and current destination state. Never create duplicate files blindly after an uncertain write. If copies diverge, preserve both, identify the authoritative commit/revision, compare content and hashes, and record a reconciliation decision.

## 9. Acceptance criteria
- AC-01 Unique Artifact IDs and Work IDs are assigned.
- AC-02 Provenance and source references are recorded.
- AC-03 GitHub write and read-back are verified.
- AC-04 Dropbox write and read-back are verified.
- AC-05 Checksums are generated from actual bytes where byte-level comparison applies.
- AC-06 MPR work, artifact, acceptance, and change records are synchronized.
- AC-07 Prior accepted artifacts remain preserved.
- AC-08 Recovery instructions and failure handling are documented.
- AC-09 No unsupported backup, test, or archive claims are made.

## 10. Current scope and limitations
This standard is being established now. It does not retroactively prove that every historical artifact has byte-identical copies or a checksum. Historical entries will be audited in a separate controlled inventory, without rewriting CLOSED work. Dropbox Paper and GitHub text read-back prove accessible content, not a full disaster-recovery restore of binary packages. A MacBook/local backup is not claimed.

## 11. Decision
GOV-005 remains IN PROGRESS until the standard is archived in GitHub and Dropbox, read back from both, and reconciled into both MPR copies.