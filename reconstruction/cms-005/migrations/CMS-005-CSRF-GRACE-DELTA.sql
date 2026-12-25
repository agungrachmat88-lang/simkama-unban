-- SIMKAMA UNBAN CMS-005 — short-lived CSRF rotation grace table.
-- Candidate migration only. Non-idempotent; apply only to a fresh disposable
-- schema after the accepted RB03-16 IAM migration. Never run on production.
-- Only one-way CSRF hashes are stored; raw CSRF tokens are never persisted.
CREATE TABLE `iam_auth_session_csrf_grace` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` BIGINT UNSIGNED NOT NULL,
  `csrf_token_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `valid_until` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_IAM_SESSION_CSRF_GRACE_HASH` (`session_id`,`csrf_token_hash`),
  KEY `IDX_IAM_SESSION_CSRF_GRACE_VALID` (`session_id`,`valid_until`),
  CONSTRAINT `FK_IAM_SESSION_CSRF_GRACE_SESSION`
    FOREIGN KEY (`session_id`) REFERENCES `iam_auth_session` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
