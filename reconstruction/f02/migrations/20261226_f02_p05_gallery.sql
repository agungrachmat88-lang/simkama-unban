-- F02-P05 gallery metadata only. The canonical dokumen_lampiran remains the sole file registry.
-- Disposable/test migration; production execution is NOT authorized.
CREATE TABLE galeri_kategori (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(100) NOT NULL,
  nama VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(500) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'ACTIVE',
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_galeri_kategori_slug (slug),
  KEY ix_galeri_kategori_status_order (status, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE galeri_foto (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  public_id CHAR(32) NOT NULL,
  slug VARCHAR(140) NOT NULL,
  kategori_id BIGINT UNSIGNED NOT NULL,
  dokumen_lampiran_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(180) NOT NULL,
  tanggal_kegiatan DATE NOT NULL,
  deskripsi TEXT NULL,
  alt_text VARCHAR(250) NOT NULL,
  publication_status VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  sort_order INT NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  unpublished_at DATETIME NULL,
  created_by_user_id BIGINT UNSIGNED NOT NULL,
  updated_by_user_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_galeri_foto_public_id (public_id),
  UNIQUE KEY uq_galeri_foto_slug (slug),
  UNIQUE KEY uq_galeri_foto_document (dokumen_lampiran_id),
  KEY ix_galeri_foto_publication (publication_status, published_at, tanggal_kegiatan, sort_order),
  KEY ix_galeri_foto_category (kategori_id, publication_status, sort_order),
  CONSTRAINT fk_galeri_foto_kategori FOREIGN KEY (kategori_id) REFERENCES galeri_kategori(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_galeri_foto_document FOREIGN KEY (dokumen_lampiran_id) REFERENCES dokumen_lampiran(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_galeri_foto_creator FOREIGN KEY (created_by_user_id) REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_galeri_foto_updater FOREIGN KEY (updated_by_user_id) REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Permission catalog only. No role grants or data scopes are created here.
INSERT INTO iam_permission (kode_permission,nama_permission,domain,deskripsi)
SELECT v.kode,v.nama,'CMS','Akses galeri sesuai penugasan peran aktif dan cakupan data GLOBAL_TECHNICAL.'
FROM (
 SELECT 'CMS_GALLERY_READ' AS kode,'Read gallery' AS nama UNION ALL
 SELECT 'CMS_GALLERY_CREATE','Create gallery content' UNION ALL
 SELECT 'CMS_GALLERY_EDIT','Edit gallery content' UNION ALL
 SELECT 'CMS_GALLERY_DELETE','Delete gallery content' UNION ALL
 SELECT 'CMS_GALLERY_PREVIEW','Preview gallery content' UNION ALL
 SELECT 'CMS_GALLERY_PUBLISH','Publish or withdraw gallery content' UNION ALL
 SELECT 'CMS_GALLERY_MEDIA_UPLOAD','Upload gallery media' UNION ALL
 SELECT 'CMS_GALLERY_REORDER','Reorder gallery content'
) v
WHERE NOT EXISTS (SELECT 1 FROM iam_permission p WHERE p.kode_permission=v.kode);
