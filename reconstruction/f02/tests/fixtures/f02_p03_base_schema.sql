-- Disposable CI fixture only. Never import into production.
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS mahasiswa_prestasi_publication;
DROP TABLE IF EXISTS ormawa_public_profile;
DROP TABLE IF EXISTS mahasiswa_prestasi;
DROP TABLE IF EXISTS ormawa_ukm;
DROP TABLE IF EXISTS ormawa_organisasi;
DROP TABLE IF EXISTS iam_pengguna;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE iam_pengguna(id BIGINT UNSIGNED NOT NULL PRIMARY KEY) ENGINE=InnoDB;
CREATE TABLE ormawa_organisasi(
 id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 kode_organisasi VARCHAR(50) NOT NULL,
 nama VARCHAR(200) NOT NULL,
 jenis VARCHAR(50) NOT NULL,
 status_organisasi VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE ormawa_ukm(
 id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 kode_ukm VARCHAR(50) NOT NULL,
 nama VARCHAR(200) NOT NULL,
 bidang VARCHAR(100) NOT NULL,
 status_ukm VARCHAR(40) NOT NULL,
 organisasi_id BIGINT UNSIGNED NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mahasiswa_prestasi(
 id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 mahasiswa_id BIGINT UNSIGNED NOT NULL,
 nama_prestasi VARCHAR(200) NOT NULL,
 level_prestasi VARCHAR(40) NOT NULL,
 penyelenggara VARCHAR(200) NOT NULL,
 tanggal_prestasi DATE NOT NULL,
 status_verifikasi VARCHAR(30) NOT NULL,
 bukti_dokumen_id BIGINT UNSIGNED NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
