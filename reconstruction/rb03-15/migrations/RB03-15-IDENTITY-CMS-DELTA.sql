-- SIMKAMA UNBAN RB03-15 — Identity + CMS persistence candidate delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED from accepted CMS-001/CMS-002 and RB03-04 findings.
-- NOT the original Database Master v1.1. NOT approved for production.
-- Preconditions: empty disposable DB imported from consolidated v1.0 + RB03-14 FK delta.
-- This migration is non-idempotent; inspect table/index names before applying.
-- Do not run against production.

-- Login identifier policy: username is globally unique, canonical lowercase ASCII.
-- The application must normalize and validate before writes. Binary collation prevents
-- database-specific case-folding differences; exact normalized value is unique.
ALTER TABLE `iam_pengguna`
  MODIFY `username` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  ADD UNIQUE KEY `UQ_IAM_PENGGUNA_USERNAME` (`username`);

-- Email is contact metadata only in this release; it is NOT a login identifier.
-- No unique email constraint is introduced until verified identity ownership,
-- shared-address policy, normalization and account-recovery rules are institutionally approved.

CREATE TABLE `cms_page` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `summary` VARCHAR(500) NULL,
  `body` LONGTEXT NOT NULL,
  `page_type` VARCHAR(40) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'DRAFT',
  `author_user_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_user_id` BIGINT UNSIGNED NULL,
  `published_at` DATETIME NULL,
  `valid_until` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_PAGE_SLUG` (`slug`),
  KEY `IDX_CMS_PAGE_STATUS_PUBLISHED` (`status`,`published_at`),
  CONSTRAINT `FK_CMS_PAGE_AUTHOR` FOREIGN KEY (`author_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_PAGE_REVIEWER` FOREIGN KEY (`reviewer_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_content_revision` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_id` BIGINT UNSIGNED NOT NULL,
  `version_no` INT UNSIGNED NOT NULL,
  `slug_snapshot` VARCHAR(220) NOT NULL,
  `title_snapshot` VARCHAR(200) NOT NULL,
  `body_snapshot` LONGTEXT NOT NULL,
  `status_snapshot` VARCHAR(30) NOT NULL,
  `changed_by_user_id` BIGINT UNSIGNED NOT NULL,
  `change_note` VARCHAR(500) NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_REVISION_PAGE_VERSION` (`page_id`,`version_no`),
  CONSTRAINT `FK_CMS_REVISION_PAGE` FOREIGN KEY (`page_id`) REFERENCES `cms_page` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_REVISION_ACTOR` FOREIGN KEY (`changed_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_navigation` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nav_code` VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'ACTIVE',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_NAVIGATION_CODE` (`nav_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_navigation_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `navigation_id` BIGINT UNSIGNED NOT NULL,
  `parent_item_id` BIGINT UNSIGNED NULL,
  `page_id` BIGINT UNSIGNED NULL,
  `label` VARCHAR(120) NOT NULL,
  `target_type` VARCHAR(20) NOT NULL,
  `target_value` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_NAV_ITEM_ORDER` (`navigation_id`,`parent_item_id`,`sort_order`),
  CONSTRAINT `FK_CMS_NAV_ITEM_NAV` FOREIGN KEY (`navigation_id`) REFERENCES `cms_navigation` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_NAV_ITEM_PARENT` FOREIGN KEY (`parent_item_id`) REFERENCES `cms_navigation_item` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_NAV_ITEM_PAGE` FOREIGN KEY (`page_id`) REFERENCES `cms_page` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_banner` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `summary` VARCHAR(500) NULL,
  `image_document_id` BIGINT UNSIGNED NOT NULL,
  `alt_text` VARCHAR(255) NOT NULL,
  `cta_label` VARCHAR(80) NULL,
  `cta_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  `starts_at` DATETIME NULL,
  `ends_at` DATETIME NULL,
  `created_by_user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_BANNER_STATUS_WINDOW` (`status`,`starts_at`,`ends_at`),
  CONSTRAINT `FK_CMS_BANNER_DOCUMENT` FOREIGN KEY (`image_document_id`) REFERENCES `dokumen_lampiran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_BANNER_ACTOR` FOREIGN KEY (`created_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_faq_category` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_FAQ_CATEGORY_SLUG` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_faq` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `question` VARCHAR(500) NOT NULL,
  `answer` LONGTEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  `published_at` DATETIME NULL,
  `author_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_FAQ_PUBLIC` (`status`,`category_id`,`sort_order`),
  CONSTRAINT `FK_CMS_FAQ_CATEGORY` FOREIGN KEY (`category_id`) REFERENCES `cms_faq_category` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_FAQ_AUTHOR` FOREIGN KEY (`author_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_site_setting` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value_text` LONGTEXT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  `updated_by_user_id` BIGINT UNSIGNED NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_SITE_SETTING_KEY` (`setting_key`),
  CONSTRAINT `FK_CMS_SITE_SETTING_ACTOR` FOREIGN KEY (`updated_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
