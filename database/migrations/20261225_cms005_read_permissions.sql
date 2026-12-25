-- CMS-005 read permissions. Catalog only: no role grants are created here.
-- Apply through the institution's controlled IAM migration process after review.
-- Idempotent: existing permission codes are preserved.
INSERT INTO iam_permission (kode_permission,nama_permission,domain,deskripsi)
SELECT 'CMS_PAGE_READ','Membaca daftar dan detail halaman CMS','CMS','Membaca metadata dan isi halaman CMS melalui workspace pengelola.'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_PAGE_READ');

INSERT INTO iam_permission (kode_permission,nama_permission,domain,deskripsi)
SELECT 'CMS_DASHBOARD_VIEW','Melihat ringkasan dashboard CMS','CMS','Melihat agregat status draft, halaman terbit, dan masa tayang CMS.'
WHERE NOT EXISTS (SELECT 1 FROM iam_permission WHERE kode_permission='CMS_DASHBOARD_VIEW');

-- Intentionally omitted: INSERT into iam_role_permission.
-- Role/permission grants require an authorized institutional IAM owner decision.
