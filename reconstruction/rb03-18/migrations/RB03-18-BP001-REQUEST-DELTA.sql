-- SIMKAMA UNBAN RB03-18 — BP-001 profile-correction vertical slice delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED under GOV-CR-004 from accepted RB03-17 candidate and P65-RB.02 contract.
-- Disposable CI/test schemas only. NOT approved for production.
-- No institutional accounts, roles, permissions, scopes or student data are seeded.
-- Profile correction only. Academic status changes and official approval/rejection are excluded.
-- Non-idempotent migration. Apply only after the exact RB03-17 v1.0.0 candidate on a new empty disposable schema.

CREATE TABLE `bp001_permintaan_data` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `requester_user_id` BIGINT UNSIGNED NOT NULL,
  `request_type` VARCHAR(40) NOT NULL,
  `requested_changes` JSON NOT NULL,
  `status` VARCHAR(40) NOT NULL DEFAULT 'DRAFT',
  `request_reason` TEXT NOT NULL,
  `idempotency_key_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `payload_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `row_version` INT UNSIGNED NOT NULL DEFAULT 1,
  `current_revision_no` INT UNSIGNED NOT NULL DEFAULT 1,
  `verification_basis_ref` VARCHAR(150) NULL,
  `verified_by_user_id` BIGINT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  `hold_reason` TEXT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_BP001_REQUESTER_IDEMPOTENCY` (`requester_user_id`,`idempotency_key_hash`),
  KEY `IDX_BP001_STUDENT_STATUS_UPDATED` (`mahasiswa_id`,`status`,`updated_at`),
  KEY `IDX_BP001_REQUESTER_STATUS_UPDATED` (`requester_user_id`,`status`,`updated_at`),
  CONSTRAINT `FK_BP001_REQUEST_STUDENT` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_BP001_REQUEST_REQUESTER` FOREIGN KEY (`requester_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_BP001_REQUEST_VERIFIER` FOREIGN KEY (`verified_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bp001_permintaan_versi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id` BIGINT UNSIGNED NOT NULL,
  `version_no` INT UNSIGNED NOT NULL,
  `requested_changes` JSON NOT NULL,
  `reason` TEXT NOT NULL,
  `created_by_user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_BP001_REQUEST_VERSION` (`request_id`,`version_no`),
  CONSTRAINT `FK_BP001_VERSION_REQUEST` FOREIGN KEY (`request_id`) REFERENCES `bp001_permintaan_data` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_BP001_VERSION_ACTOR` FOREIGN KEY (`created_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
