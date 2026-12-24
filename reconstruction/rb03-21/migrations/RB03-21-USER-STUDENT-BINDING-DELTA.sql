-- P65-RB.03-21 — verified IAM user-to-student binding candidate delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED under GOV-CR-007.
-- Disposable MySQL 8.0 / MariaDB 10.11 only. NOT production approved.
-- No identity rows are seeded. Existing iam_pengguna.mahasiswa_id is LEGACY_UNVERIFIED and intentionally ignored.
-- Non-idempotent migration; apply only after RB03-17 candidate + RB03-18 BP001 delta in a new empty disposable schema.

CREATE TABLE `iam_pengguna_mahasiswa_binding` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `binding_status` VARCHAR(20) NOT NULL DEFAULT 'PENDING',
  `source_code` VARCHAR(40) NULL,
  `source_reference` VARCHAR(255) NULL,
  `verified_by_user_id` BIGINT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  `valid_from` DATETIME NOT NULL,
  `valid_until` DATETIME NULL,
  `created_by_user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  `revoked_at` DATETIME NULL,
  `revocation_reason` VARCHAR(500) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_IAM_STUDENT_BINDING_USER` (`user_id`),
  UNIQUE KEY `UQ_IAM_STUDENT_BINDING_STUDENT` (`mahasiswa_id`),
  KEY `IDX_IAM_STUDENT_BINDING_STATUS_VALIDITY` (`binding_status`,`valid_from`,`valid_until`),
  KEY `IDX_IAM_STUDENT_BINDING_VERIFIER` (`verified_by_user_id`),
  CONSTRAINT `FK_IAM_STUDENT_BINDING_USER` FOREIGN KEY (`user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_IAM_STUDENT_BINDING_STUDENT` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_IAM_STUDENT_BINDING_VERIFIER` FOREIGN KEY (`verified_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_IAM_STUDENT_BINDING_CREATOR` FOREIGN KEY (`created_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_pengguna_mahasiswa_binding_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `binding_id` BIGINT UNSIGNED NOT NULL,
  `event_code` VARCHAR(40) NOT NULL,
  `previous_status` VARCHAR(20) NULL,
  `new_status` VARCHAR(20) NOT NULL,
  `actor_user_id` BIGINT UNSIGNED NOT NULL,
  `source_reference` VARCHAR(255) NULL,
  `event_at` DATETIME NOT NULL,
  `snapshot` JSON NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_IAM_BINDING_HISTORY_BINDING_TIME` (`binding_id`,`event_at`),
  KEY `IDX_IAM_BINDING_HISTORY_ACTOR` (`actor_user_id`),
  CONSTRAINT `FK_IAM_BINDING_HISTORY_BINDING` FOREIGN KEY (`binding_id`) REFERENCES `iam_pengguna_mahasiswa_binding` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_IAM_BINDING_HISTORY_ACTOR` FOREIGN KEY (`actor_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
