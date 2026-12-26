-- SIMKAMA UNBAN CMS-011 — additive page SEO metadata
-- Candidate migration only. Apply to a disposable copy for validation first.
-- Never run against production without separate approval and backup.
-- MySQL 8.0+ / InnoDB. Does not alter cms_page or publication state.

CREATE TABLE cms_page_seo (
  page_id BIGINT UNSIGNED NOT NULL,
  seo_title VARCHAR(200) NULL,
  seo_description VARCHAR(320) NULL,
  canonical_path VARCHAR(500) NULL,
  robots_index TINYINT(1) NOT NULL DEFAULT 1,
  robots_follow TINYINT(1) NOT NULL DEFAULT 1,
  updated_by_user_id BIGINT UNSIGNED NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (page_id),
  KEY IDX_CMS_PAGE_SEO_ROBOTS (robots_index),
  CONSTRAINT FK_CMS_PAGE_SEO_PAGE FOREIGN KEY (page_id)
    REFERENCES cms_page(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT FK_CMS_PAGE_SEO_ACTOR FOREIGN KEY (updated_by_user_id)
    REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT CHK_CMS_PAGE_SEO_ROBOTS_INDEX CHECK (robots_index IN (0,1)),
  CONSTRAINT CHK_CMS_PAGE_SEO_ROBOTS_FOLLOW CHECK (robots_follow IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
