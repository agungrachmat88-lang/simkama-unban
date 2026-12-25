-- CMS-006 candidate-only additive metadata migration.
-- Re-runnable on MySQL 8 / MariaDB: add columns and indexes only when absent.
-- Do not execute against production. The RB03-17 database is a reconstructed candidate.
SET @cms006_has_category = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_page' AND COLUMN_NAME = 'category'
);
SET @cms006_sql = IF(@cms006_has_category = 0,
  'ALTER TABLE cms_page ADD COLUMN category VARCHAR(80) NULL AFTER page_type',
  'SELECT 1');
PREPARE cms006_stmt FROM @cms006_sql; EXECUTE cms006_stmt; DEALLOCATE PREPARE cms006_stmt;

SET @cms006_has_revision_category = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_content_revision' AND COLUMN_NAME = 'category_snapshot'
);
SET @cms006_sql = IF(@cms006_has_revision_category = 0,
  'ALTER TABLE cms_content_revision ADD COLUMN category_snapshot VARCHAR(80) NULL AFTER title_snapshot',
  'SELECT 1');
PREPARE cms006_stmt FROM @cms006_sql; EXECUTE cms006_stmt; DEALLOCATE PREPARE cms006_stmt;

SET @cms006_has_index = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_page' AND INDEX_NAME = 'IDX_CMS_PAGE_PUBLIC_TYPE'
);
SET @cms006_sql = IF(@cms006_has_index = 0,
  'CREATE INDEX IDX_CMS_PAGE_PUBLIC_TYPE ON cms_page (page_type, status, published_at, valid_until, id)',
  'SELECT 1');
PREPARE cms006_stmt FROM @cms006_sql; EXECUTE cms006_stmt; DEALLOCATE PREPARE cms006_stmt;
