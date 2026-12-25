-- CMS-008 additive scholarship information schema and permission catalog.
-- Idempotent. Does not grant permissions to roles or create any scholarship records.
-- Disposable development schema only; never run against production without formal approval.

CREATE TABLE IF NOT EXISTS cms_scholarship_detail (
  page_id BIGINT UNSIGNED NOT NULL,
  provider_name VARCHAR(200) NOT NULL,
  eligibility_summary TEXT NULL,
  required_documents_summary TEXT NULL,
  opening_date DATE NULL,
  closing_date DATE NULL,
  official_source_url VARCHAR(2048) NOT NULL,
  public_contact VARCHAR(200) NULL,
  source_verified_at DATE NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (page_id),
  KEY ix_cms_scholarship_opening (opening_date, page_id),
  KEY ix_cms_scholarship_closing (closing_date, page_id),
  CONSTRAINT fk_cms_scholarship_detail_page FOREIGN KEY (page_id) REFERENCES cms_page(id) ON DELETE RESTRICT,
  CONSTRAINT chk_cms_scholarship_date_window CHECK (closing_date IS NULL OR opening_date IS NULL OR closing_date >= opening_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_scholarship_revision (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  content_revision_id BIGINT UNSIGNED NOT NULL,
  provider_name VARCHAR(200) NOT NULL,
  eligibility_summary TEXT NULL,
  required_documents_summary TEXT NULL,
  opening_date DATE NULL,
  closing_date DATE NULL,
  official_source_url VARCHAR(2048) NOT NULL,
  public_contact VARCHAR(200) NULL,
  source_verified_at DATE NOT NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_scholarship_revision_content (content_revision_id),
  CONSTRAINT fk_cms_scholarship_revision_content FOREIGN KEY (content_revision_id) REFERENCES cms_content_revision(id) ON DELETE RESTRICT,
  CONSTRAINT chk_cms_scholarship_revision_dates CHECK (closing_date IS NULL OR opening_date IS NULL OR closing_date >= opening_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_SCHOLARSHIP_READ','Read scholarship information','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_SCHOLARSHIP_READ');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_SCHOLARSHIP_CREATE','Create scholarship information draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_SCHOLARSHIP_CREATE');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_SCHOLARSHIP_EDIT','Edit scholarship information draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_SCHOLARSHIP_EDIT');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_SCHOLARSHIP_PREVIEW','Preview scholarship information draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_SCHOLARSHIP_PREVIEW');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_SCHOLARSHIP_PUBLISH','Publish scholarship information','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_SCHOLARSHIP_PUBLISH');

-- Intentionally no INSERT into iam_role_permission or user/role/scope tables.
