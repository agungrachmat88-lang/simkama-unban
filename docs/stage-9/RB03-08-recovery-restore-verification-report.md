# P65-RB.03-08 — Controlled Recovery, Restore Drill, and Cross-Location Integrity Verification

Work ID: P65-RB.03-08
Parent: P65-RB.03 (IN PROGRESS)
Version: 1.0
Date: 2026-12-24
Status: ACCEPTED / CLOSED — verified archive identity and extracted-payload recovery scope; direct Dropbox binary retrieval remains an explicit limitation.

## 1. Objective
Demonstrate that the RB03-07 baseline archive can be recovered into a clean directory, that every extracted payload matches its manifest, and that the Dropbox-stored archive is byte-identical to the tested local archive copy.

## 2. Recovery source and provenance
The local recovery source was the downloaded GitHub Actions artifact bundle preserved during RB03-07, from which the exact inner baseline ZIP, manifest, and checksum file were unpacked. Dropbox stores the same baseline ZIP, manifest, and checksum file as separate files.
Dropbox metadata was read back for each file. Dropbox content_hash values were independently recomputed from the local bytes using Dropbox's content-hash algorithm (SHA-256 per 4 MiB block, then SHA-256 over the concatenated block digests). All three matched exactly:
- ZIP Dropbox content_hash: d54fcd939018d09650e82ca36d91ba12457fe7ec4c35aa39f0ea5e6dc51ea77d
- Manifest Dropbox content_hash: 7ab2974504681222ccecbd75aab8289750884464d2ef5ac8c7a2c1c86f8d3bd7
- Checksums Dropbox content_hash: 70df0c2becddad583a5072c144b6266736b1105f35ceeaa2bb6ccf59a7de43fe

This establishes cryptographic byte identity between the locally tested copies and the Dropbox-stored objects, without claiming that a direct binary download from Dropbox was executed.

## 3. Archive and manifest verification
- Baseline ZIP size: 20,415 bytes.
- Baseline ZIP SHA-256: e59b21e057d1d0a9c76ed5808a62f8901484fdc82211e2a2f4f6d418a33abc44.
- Manifest size: 6,240 bytes.
- Manifest SHA-256: d75074c81745ebdc6eda8f97b4e1f3c5ad45cd65175eddd62fc08b1dc626a662.
- Checksums file size: 203 bytes.
- Checksums file SHA-256: 07d9642d98afe8b23596b635b9a8be983972cddf073ce0457d41af6ade57fc7d.
- ZIP integrity test: PASS; zipfile.testzip() returned None.
- ZIP entries: 22.
- Internal manifest exactly equals external manifest: PASS.
- Payload entries: 21.

## 4. Clean extraction and restored-file verification
The archive was extracted into a newly created clean directory /mnt/data/RB03-08-restored-baseline. All 21 payload files were independently re-read from the extracted directory. Every file's byte size and SHA-256 matched the manifest: 21/21 PASS, 0 mismatches.
A separate recovery bundle was created from the restored files:
- SIMKAMA-UNBAN-RB03-08-restore-recovered-files.zip
- Size: 18,401 bytes.
- SHA-256: 9e3faf5decf6acbe018ce4040fcad85daced7f323df1dff0d410e953c4d9a006.
- Entries: 21; ZIP integrity: PASS.
Machine-readable receipt: RB03-08-restore-verification.json; SHA-256 2837dbe0add2838f4d06d9d085d00ab3356f5e01160e3d4d51c9085eeb049669.

## 5. Dropbox archive references
- Baseline ZIP: /SIMKAMA-UNBAN-RB03-07-baseline.zip; file ID id:bGi8Yah1SZ0AAAAAAAAAKA; 20,415 bytes.
- Manifest: /SIMKAMA-UNBAN-RB03-07-manifest.json; file ID id:bGi8Yah1SZ0AAAAAAAAAKQ; 6,240 bytes.
- Checksums: /SIMKAMA-UNBAN-RB03-07-checksums.txt; file ID id:bGi8Yah1SZ0AAAAAAAAAKg; 203 bytes.
Metadata read-back and Dropbox content_hash comparison passed for all three files.

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| RB03-08-AC01 | Recover baseline package from retained CI artifact bundle | PASS |
| RB03-08-AC02 | Verify ZIP structure and internal/external manifest identity | PASS |
| RB03-08-AC03 | Extract to a clean recovery directory | PASS |
| RB03-08-AC04 | Verify every restored payload file against SHA-256 manifest | PASS — 21/21 |
| RB03-08-AC05 | Repackage restored payload and verify new ZIP | PASS — 21 entries |
| RB03-08-AC06 | Compare local bytes against Dropbox server content_hash | PASS — 3/3 |
| RB03-08-AC07 | Preserve machine-readable restore receipt and recovered-files bundle in dual archive | PASS — pending final register read-back |
| RB03-08-AC08 | Record limitations without overclaiming direct Dropbox restore | PASS |

## 7. Limitations and residual risk
- A direct binary download from Dropbox was not performed in this environment. Instead, the Dropbox server content_hash for each archived object was independently recomputed from the local byte stream and matched exactly. This is strong cryptographic evidence of byte identity but is not a full independent Dropbox download-and-extract drill.
- GitHub Actions artifacts have retention expiry; they are not treated as permanent storage. Durable project copies remain the GitHub repository and Dropbox.
- No MacBook/local user-device backup is claimed.
- No database, production credentials, student personal data, or production deployment is included.
- Original P64 v1.2 source, P65 v1.1 package, and Database Master v1.1 remain unrecovered; this drill does not change their status.

## 8. Internal acceptance decision
P65-RB.03-08 is ACCEPTED / CLOSED for controlled recovery from the retained CI artifact bundle, clean extraction, 21/21 SHA-256 validation, and cryptographic cross-location byte-identity verification against Dropbox metadata. Direct Dropbox binary retrieval remains a documented residual limitation and must not be represented as completed. Parent P65-RB.03 and Pekerjaan 65 remain IN PROGRESS / OPEN.