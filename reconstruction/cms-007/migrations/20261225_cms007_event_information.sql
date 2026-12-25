-- CMS-007 additive EVENT metadata and permission catalog.
-- Idempotent. This migration never grants a permission to a role and must not be run in production.

CREATE TABLE IF NOT EXISTS cms_event_detail (
  page_id BIGINT UNSIGNED NOT NULL,
  event_start_at_utc DATETIME NOT NULL,
  event_end_at_utc DATETIME NOT NULL,
  timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Jakarta',
  venue VARCHAR(255) NOT NULL,
  organizer VARCHAR(200) NOT NULL,
  registration_url VARCHAR(2048) NULL,
  contact_display VARCHAR(200) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (page_id),
  KEY ix_cms_event_detail_start (event_start_at_utc, page_id),
  KEY ix_cms_event_detail_end (event_end_at_utc, page_id),
  CONSTRAINT fk_cms_event_detail_page FOREIGN KEY (page_id) REFERENCES cms_page(id) ON DELETE RESTRICT,
  CONSTRAINT chk_cms_event_detail_chronology CHECK (event_end_at_utc > event_start_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_event_revision (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  page_id BIGINT UNSIGNED NOT NULL,
  content_revision_id BIGINT UNSIGNED NOT NULL,
  event_start_at_utc DATETIME NOT NULL,
  event_end_at_utc DATETIME NOT NULL,
  timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Jakarta',
  venue VARCHAR(255) NOT NULL,
  organizer VARCHAR(200) NOT NULL,
  registration_url VARCHAR(2048) NULL,
  contact_display VARCHAR(200) NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_event_revision_content (content_revision_id),
  KEY ix_cms_event_revision_page (page_id, content_revision_id),
  CONSTRAINT fk_cms_event_revision_page FOREIGN KEY (page_id) REFERENCES cms_page(id) ON DELETE RESTRICT,
  CONSTRAINT fk_cms_event_revision_content FOREIGN KEY (content_revision_id) REFERENCES cms_content_revision(id) ON DELETE RESTRICT,
  CONSTRAINT chk_cms_event_revision_chronology CHECK (event_end_at_utc > event_start_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_EVENT_READ','Read event agenda records','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_EVENT_READ');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_EVENT_CREATE','Create event drafts','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_EVENT_CREATE');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_EVENT_EDIT','Edit event drafts','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_EVENT_EDIT');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_EVENT_PREVIEW','Preview event drafts','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_EVENT_PREVIEW');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_EVENT_PUBLISH','Publish event records','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_EVENT_PUBLISH');

-- Intentionally no INSERT into iam_role_permission or user/role/scope tables.
