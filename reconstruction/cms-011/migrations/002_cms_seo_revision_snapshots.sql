-- CMS-011 remediation: preserve SEO metadata in the canonical CMS revision stream.
-- Candidate migration only; execute on disposable/testing schema after CMS-011 migration.
ALTER TABLE cms_content_revision
  ADD COLUMN seo_title_snapshot VARCHAR(200) NULL,
  ADD COLUMN seo_description_snapshot VARCHAR(320) NULL,
  ADD COLUMN canonical_path_snapshot VARCHAR(500) NULL,
  ADD COLUMN robots_index_snapshot TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN robots_follow_snapshot TINYINT(1) NOT NULL DEFAULT 1;
