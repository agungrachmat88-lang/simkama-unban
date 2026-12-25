-- CMS-011 additive SEO metadata migration.
-- Idempotent; disposable/testing schema only. No IAM grants and no production execution.
SET @cms011_schema = DATABASE();

SET @cms011_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=@cms011_schema AND table_name='cms_page' AND column_name='seo_title')=0,
  'ALTER TABLE cms_page ADD COLUMN seo_title VARCHAR(200) NULL AFTER title',
  'DO 0'
);
PREPARE cms011_stmt FROM @cms011_sql; EXECUTE cms011_stmt; DEALLOCATE PREPARE cms011_stmt;

SET @cms011_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=@cms011_schema AND table_name='cms_page' AND column_name='seo_description')=0,
  'ALTER TABLE cms_page ADD COLUMN seo_description VARCHAR(320) NULL AFTER seo_title',
  'DO 0'
);
PREPARE cms011_stmt FROM @cms011_sql; EXECUTE cms011_stmt; DEALLOCATE PREPARE cms011_stmt;

SET @cms011_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=@cms011_schema AND table_name='cms_content_revision' AND column_name='seo_title_snapshot')=0,
  'ALTER TABLE cms_content_revision ADD COLUMN seo_title_snapshot VARCHAR(200) NULL AFTER title_snapshot',
  'DO 0'
);
PREPARE cms011_stmt FROM @cms011_sql; EXECUTE cms011_stmt; DEALLOCATE PREPARE cms011_stmt;

SET @cms011_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=@cms011_schema AND table_name='cms_content_revision' AND column_name='seo_description_snapshot')=0,
  'ALTER TABLE cms_content_revision ADD COLUMN seo_description_snapshot VARCHAR(320) NULL AFTER seo_title_snapshot',
  'DO 0'
);
PREPARE cms011_stmt FROM @cms011_sql; EXECUTE cms011_stmt; DEALLOCATE PREPARE cms011_stmt;
