-- SIMKAMA UNBAN RB03-16 — IAM security foundation delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED from accepted RB03-02, RB03-03, RB03-04,
-- P65-RB.02 implementation contract and verified consolidated DB v1.0.
-- NOT the missing Database Master v1.1. NOT production-approved.
-- Preconditions: empty disposable schema imported from base v1.0 + RB03-14 + RB03-15.
-- Non-idempotent: inspect before applying; never run on production.

-- A CSRF secret is stored only as a one-way hash. Existing sessions with NULL
-- CSRF hashes are invalidated by the application and must authenticate again.
ALTER TABLE `iam_auth_session`
  ADD COLUMN `csrf_token_hash` CHAR(64) NULL AFTER `session_token_hash`;

-- Two independent rate-limit buckets per failed login: canonical identity and
-- source IP. Only keyed HMAC fingerprints are stored; never store raw usernames/IPs.
CREATE TABLE `iam_login_throttle` (
  `bucket_type` VARCHAR(12) NOT NULL,
  `bucket_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `failure_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `window_started_at` DATETIME NOT NULL,
  `blocked_until` DATETIME NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`bucket_type`,`bucket_hash`),
  KEY `IDX_IAM_LOGIN_THROTTLE_BLOCKED` (`blocked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
