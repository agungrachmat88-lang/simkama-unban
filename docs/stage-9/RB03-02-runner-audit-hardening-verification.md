# RB03-02 — Audit, Hardening, and Verification of PHP/PDO Test Runner

Work ID: P65-RB.03-02
Parent: P65-RB.03 (IN PROGRESS)
Date: 24 December 2026
Version: 1.0
Status: ACCEPTED / CLOSED — candidate test asset only
Repository branch: feature/railway-private-php-runner-v1.2
Branch commit after changes: a6198326f4a91477c566ccb91bc05e50c1341bd2

## 1. Objective and boundary
Inspect the existing PHP/PDO MySQL runner, correct the identified defect, add deterministic offline unit tests, preserve its isolation boundaries, and decide whether it is safe to reuse as a candidate test harness. This work does not provision Railway, create or connect to a MySQL service, run schema migrations, test the application, or deploy anything.

## 2. Source and change provenance
The runner was preserved on its existing feature branch; no merge to main was performed.

| File | Git blob SHA after change | SHA-256 of verified local copy | Classification |
| --- | --- | --- | --- |
| railway-runner/runner_lib.php | bc3ee62a3af61a9358e7402a7b0776f6c57ce7a0 | e2bdfec2bb2e4fe60430b859ad93d7c3b5b2290ab83bf0780f12b1fe4af5da4f | NEWLY_RECONSTRUCTED helper |
| railway-runner/tests/railway_runner.php | ab08825b6d8ea740ce45b1b70747e7058eb58ccc | 9c6391c57192fd366fd2f2de9fe0ee334a8dd888a420abb3e551868920b7b8e6 | REVISED runner |
| railway-runner/tests/runner_lib_test.php | 3314751ec63dfb10b44e8e25aa3104830855b158 | 0ace33dbc43e0f5ee16fa6d4e35a0c757fd3a763d67a1ebc6dc49bc7e22e5fb1 | NEWLY_RECONSTRUCTED tests |
| railway-runner/README.md | 0db93b813e4553dacdbd51453793fab980dc4606 | not separately hashed in this report | REVISED documentation |
| railway-runner/Dockerfile | 286c2aeda7d5cb5a4ee5a91a3156f5b47b0e0a7a | unchanged | VERIFIED_COPY |
| railway-runner/railway.json | 1abca02d5b1716a654f4d0174ccb57b122d5fbe5 | unchanged | VERIFIED_COPY |

Local Git object hashes for the three PHP files were compared to the GitHub blob SHAs and matched exactly. SHA-256 values are recorded from the exact local files.

## 3. Defect found and correction
Original defect: README documented `EXPECTED_MYSQL_MAJOR=8`, but the runner did not read this variable and hard-coded a MySQL 8 version prefix check.

Correction:
- Added `validateRunnerConfig()` to validate required settings, host format, port range, database identifier, and expected major.
- Added `mysqlVersionMatchesExpectedMajor()` and compare the parsed server major to the configured expected major (default 8).
- Restrict database names to alphanumeric/underscore to prevent DSN delimiter injection.
- Preserve PDO exception mode, native prepares, and connection timeout.
- Avoid printing raw PDO exception messages that may expose connection details.
- Preserve read-only schema inventory queries; no DDL/DML added.
- Reclassify the six identity/RBAC table-name candidates as diagnostics only. They cannot be a pass/fail acceptance gate until canonical DDL is recovered and reconciled.
- Update README with accurate variable behavior, commands, diagnostic status, and test limitations.

## 4. Tests actually executed
Environment: PHP CLI 8.4.24. Local CLI has PDO core but does not have `pdo_mysql`.

| Test | Result |
| --- | --- |
| `php -l runner_lib.php` | PASS — no syntax errors |
| `php -l tests/railway_runner.php` | PASS — no syntax errors |
| `php -l tests/runner_lib_test.php` | PASS — no syntax errors |
| `php tests/runner_lib_test.php` | PASS — 8 passed, 0 failed |
| Runner preflight with local runtime lacking pdo_mysql | Expected FAIL closed with `pdo_mysql extension is missing`, exit 1 |
| Git object identity check for 3 PHP files | PASS — local Git blob IDs match GitHub blob SHAs |

Unit test coverage:
1. Expected major parsed.
2. Port normalized to integer.
3. Matching major accepted.
4. Mismatching major rejected.
5. Non-numeric-prefixed version rejected.
6. Zero expected major rejected.
7. DSN delimiter in DB name rejected.
8. Out-of-range port rejected.

No live MySQL connection was attempted. No Railway service was provisioned or invoked. No database credentials were supplied or stored. Docker was not available in the local environment, so no image build is claimed.

## 5. Security and reuse assessment
Safe to preserve and reuse as a CANDIDATE isolated CLI test harness after a controlled test database and private network are provisioned. Do not use it as production application runtime.

Safety properties observed:
- CLI-only; no HTTP listener.
- Environment-based credentials; no secrets committed.
- PDO native prepares and exception mode.
- Connection error output suppresses exception detail.
- Read-only information_schema and SELECT inventory.
- No schema mutations.
- Identity/RBAC table-name check remains diagnostic, not a canonical schema assertion.

Remaining external prerequisites for a live integration run:
- Approved isolated MySQL test service and private hostname.
- Least-privilege test account and secret injected only through service variables.
- Canonical schema DDL and approved table/permission mapping.
- Actual runner execution with captured logs and no production data.

## 6. Acceptance criteria
| ID | Criterion | Result |
| --- | --- | --- |
| RB03-02-AC01 | Existing runner and configuration inspected | PASS |
| RB03-02-AC02 | EXPECTED_MYSQL_MAJOR defect corrected and documented | PASS |
| RB03-02-AC03 | DB name/port/host/major validation hardened | PASS |
| RB03-02-AC04 | Error output does not expose raw PDO exception details | PASS |
| RB03-02-AC05 | Schema-name assumptions downgraded to diagnostic | PASS |
| RB03-02-AC06 | PHP syntax checks pass | PASS — 3/3 |
| RB03-02-AC07 | Offline unit tests pass | PASS — 8/8 |
| RB03-02-AC08 | GitHub branch files read back and local Git object IDs match | PASS — 3/3 PHP files |
| RB03-02-AC09 | No live DB/Docker result falsely claimed; remaining prerequisites documented | PASS |

## 7. Final internal decision
ACCEPTED / CLOSED for P65-RB.03-02. The runner is approved for preservation and candidate use in a future isolated integration environment, not as evidence of a successful MySQL connection or application/RBAC test.

Parent P65-RB.03 remains IN PROGRESS. Pekerjaan 65 remains OPEN. No subsequent sub-work has been started by this acceptance.
