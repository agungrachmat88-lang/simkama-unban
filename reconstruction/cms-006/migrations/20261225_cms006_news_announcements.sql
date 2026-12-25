-- CMS-006 additive migration: news and announcement categories + permission catalog.
-- Safe to rerun. This script does NOT grant permissions to any role and must NOT be run in production.

SET @cms006_schema = DATABASE();

SET @cms006_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns
   WHERE table_schema=@cms006_schema AND table_name='cms_page' AND column_name='category')=0,
  'ALTER TABLE cms_page ADD COLUMN category VARCHAR(80) NULL AFTER page_type',
  'SELECT 1'
);
PREPARE cms006_stmt FROM @cms006_sql;
EXECUTE cms006_stmt;
DEALLOCATE PREPARE cms006_stmt;

SET @cms006_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns
   WHERE table_schema=@cms006_schema AND table_name='cms_content_revision' AND column_name='category_snapshot')=0,
  'ALTER TABLE cms_content_revision ADD COLUMN category_snapshot VARCHAR(80) NULL AFTER title_snapshot',
  'SELECT 1'
);
PREPARE cms006_stmt FROM @cms006_sql;
EXECUTE cms006_stmt;
DEALLOCATE PREPARE cms006_stmt;

INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_NEWS_READ','Read news','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_NEWS_READ');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_NEWS_CREATE','Create news draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_NEWS_CREATE');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_NEWS_EDIT','Edit news draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_NEWS_EDIT');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_NEWS_PREVIEW','Preview news draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_NEWS_PREVIEW');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_NEWS_PUBLISH','Publish news','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_NEWS_PUBLISH');

INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_ANNOUNCEMENT_READ','Read announcements','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_ANNOUNCEMENT_READ');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_ANNOUNCEMENT_CREATE','Create announcement draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_ANNOUNCEMENT_CREATE');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_ANNOUNCEMENT_EDIT','Edit announcement draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_ANNOUNCEMENT_EDIT');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_ANNOUNCEMENT_PREVIEW','Preview announcement draft','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_ANNOUNCEMENT_PREVIEW');
INSERT INTO iam_permission (kode_permission,nama_permission,domain)
SELECT 'CMS_ANNOUNCEMENT_PUBLISH','Publish announcements','CMS'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_ANNOUNCEMENT_PUBLISH');

-- Intentionally no INSERT into iam_role_permission or user/role/scope tables.
