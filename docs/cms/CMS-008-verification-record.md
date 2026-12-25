# CMS-008 — Verification and Evidence Record

**Work ID:** CMS-008  
**Acceptance ID:** ACC-CMS-008  
**Status:** ACCEPTED / CLOSED — all G1–G10 PASS  
**PR:** #19 — merged to main  
**Merge commit:** 2b88ece23f2b47128abd2132c3bfc22fd1477603  
**Validated PR head:** e4a33edb7dc44519d6877d1b6a05e6da6fdfa3ae  
**Production approval:** NO

## 1. CI run

GitHub Actions run 51713381236 — SUCCESS. All four jobs completed successfully.

### PHP and HTTP contracts
- CMS-003 HTTP contract: 7/7 PASS.
- CMS-004 HTTP/rendering contract: 13/13 PASS.
- CMS-005 HTTP contract: 19/19 PASS.
- CMS-006 HTTP API contract: 8/8 PASS.
- CMS-007 HTTP contract: 14/14 PASS.
- CMS-008 HTTP contract: 14/14 PASS.

### Disposable MySQL integration
- CMS-008 migration idempotence, zero role grants, least privilege, exact-scope RBAC, lifecycle, immutable type, revisions, expiry, HTTPS source, source verification date, derived scholarship state and safe public list/detail: PASS.
- CMS-007 event integration: PASS.
- CMS-006 editorial integration: PASS.
- CMS-005 admin workspace: 25/25 PASS.
- CMS-003 lifecycle: 18/18 PASS.
- CMS-004 published-only rendering: 7/7 PASS.

### Chromium browser
- CMS-005: 24/24 assertions PASS.
- CMS-006: 22 assertions PASS.
- CMS-007: 21 assertions PASS.
- CMS-008: 22 assertions PASS, including permission-aware navigation/actions, structured editor, preview, publish confirmation, responsive mobile view, keyboard navigation and no local/session storage token persistence.

### Fixed-htdocs package
- Package build and clean-package verification: PASS.
- CMS-008 runtime, README and migration included.
- CMS-008 test harness excluded.
- PHP syntax checks on integrated package: PASS.

## 2. Independent artifact verification

GitHub artifact ID 17820610276, simkama-unban-cms-008-scholarship-candidate:
- Outer ZIP size 276,076 bytes.
- Outer ZIP SHA-256: 8ce242461c12bd3033e7bfedbfb48e7aadfcca8eb4b5b06364096ded2ab93a6a.
- Inner fixed-htdocs ZIP size 154,737 bytes.
- Inner ZIP SHA-256: 971e1efb751594655a24fc3c68d1b53462c4c204d175e5e4bc3aa0f974a0c5bd.
- Independently checked 74/74 manifest entries; zero mismatches.
- CMS-008 package contains README, migration, service, HTTP controller and public controller.
- CMS-008 tests directory is absent from the runtime package.

## 3. Security and scope verification

- Migration executed twice on disposable MySQL and created exactly five CMS_SCHOLARSHIP permission catalog entries.
- Migration did not insert any role grants.
- Exact SYSTEM/SYSTEM/1 scope and active assignment checks enforced.
- Author cannot publish own draft; a distinct authorized actor is required.
- Metadata revisions and content revisions commit transactionally.
- Official source URL must be HTTPS, have a valid host and no embedded credentials.
- Source verification date is required and cannot be future-dated.
- Opening/closing date chronology validated.
- Public content requires SCHOLARSHIP type, PUBLISHED state, publication start and non-expired publication window.
- Plain text is escaped; outbound links use noopener noreferrer.
- No applicant data, documents, application or selection workflow was created.
- No official scholarship records were seeded.
- No production migration, role grant, provisioning, hosting upload or deployment.

## 4. Archive and acceptance

- GitHub PR #19: https://github.com/agungrachmat88-lang/simkama-unban/pull/19
- GitHub merge commit: 2b88ece23f2b47128abd2132c3bfc22fd1477603
- GitHub CI run: https://github.com/agungrachmat88-lang/simkama-unban/actions/runs/51713381236
- Dropbox verification record: id:bGi8Yah1SZ0AAAAAAAABcA
- Dropbox merged-main source snapshot: id:bGi8Yah1SZ0AAAAAAAABdA (revision 1).
- Dropbox final acceptance report: id:bGi8Yah1SZ0AAAAAAAABbg
- Dropbox Master Project Register: id:bGi8Yah1SZ0AAAAAAAAABw
- GitHub Master Project Register: project-governance/master-project-register.md

**Final result:** ACC-CMS-008 ACCEPTED / CLOSED — 10/10 gates PASS. Production approval remains NO.
