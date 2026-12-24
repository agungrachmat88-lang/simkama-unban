-- SIMKAMA UNBAN — CONSOLIDATED RECONSTRUCTED DATABASE CANDIDATE
-- Release: SIMKAMA-DB-CANDIDATE-RB03-17 v1.0.0
-- Work: P65-RB.03-17 | Change: GOV-CR-003 | Date: 2026-12-24
-- Provenance: NEWLY_RECONSTRUCTED, composed from exact archived source blobs listed below.
-- NOT original P64 v1.2, NOT original P65 v1.1, NOT Database Master v1.1.
-- Disposable clean-schema verification only. NOT APPROVED FOR PRODUCTION.
-- No institutional accounts, roles, permissions, scopes, content or student data are seeded.
-- Does not create or select a database. Import into an explicitly disposable empty schema.
-- Exact sequence: reconstructed base v1.0 -> RB03-14 FK delta -> RB03-15 identity/CMS delta -> RB03-16 IAM security delta.
-- If importing into a non-empty database, perform identity duplicate preflight first.
-- Original component source blobs:
-- reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql | Git blob 987b94bdf07a18ebf313663b007d5a43207c0c00 | 44731 UTF-8 bytes
-- reconstruction/rb03-14/migrations/RB03-14-FK-HARDENING-DELTA.sql | Git blob 448310bfa73303d5d60e7834d1ebaeaa3c09ea9e | 2244 UTF-8 bytes
-- reconstruction/rb03-15/migrations/RB03-15-IDENTITY-CMS-DELTA.sql | Git blob 1286feb92998a5523f8ffe74fa3ebbe2a12baf1f | 7211 UTF-8 bytes
-- reconstruction/rb03-16/migrations/RB03-16-IAM-SECURITY-DELTA.sql | Git blob 2d904c9d790e7fc40a786bac51206c7c18933bf4 | 1337 UTF-8 bytes
-- No source component is silently altered in this consolidation.
SET FOREIGN_KEY_CHECKS = 1;

-- WEBSITE KEMAHASISWAAN UNIVERSITAS BANDUNG (UNBAN)
-- CONSOLIDATED DATABASE PACKAGE v1.0 (DESIGN-BASED, NOT LIVE-DATABASE DUMP)
-- Base schema: DATA-KMH-056 v1.0 (54 tables; 402 columns; 52 FKs; 86 indexes per Stage 7 audit addendum).
-- Additive authentication hardening: AUTH-KMH-064 v1.2 (2 additional tables).
-- Resulting table count: 56.
-- Target: MySQL 8.0+ / MariaDB 10.6+; verify host compatibility before use.
-- SINGLE DATABASE POLICY: this script contains no database-creation or database-selection statement.
-- Select the existing target database explicitly in phpMyAdmin before importing.
-- SAFETY: import ONLY into a new/disposable EMPTY schema or a reviewed backup copy.
-- NEVER import over an existing production database; this script is not idempotent.
-- No fabricated user accounts, role assignments, permissions, institutional master data,
-- or sample transactions are seeded. Official master data must be entered by authorized staff.
-- DDL status remains a candidate pending MySQL/MariaDB runtime validation and source-code integration.

-- Website Kemahasiswaan UNBAN | Pekerjaan 56
-- DATA-KMH-056 v1.0 | Executable DDL candidate
-- Generated from DATA-KMH-053 v1.1 and DATA-KMH-054 v1.0; audit rules DATA-KMH-055 v1.0
-- Target: MySQL 8.0+ / MariaDB 10.6+ (InnoDB, utf8mb4); verify actual host before deployment.
-- SINGLE DATABASE POLICY: this script does not CREATE DATABASE or USE a database.
-- SAFETY: do not run against production; disposable local schema only.
-- CHECK candidates are intentionally not emitted: workbook marks them CONDITIONAL and has no approved expression/catalog.
-- Business UNIQUE candidates are not emitted until official uniqueness scope/collation decisions are confirmed.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE `mahasiswa_identitas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `identifier_resmi` VARCHAR(100) NOT NULL,
  `sumber_identitas` VARCHAR(100) NOT NULL,
  `verified_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mahasiswa_profil` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `nama_tampil` VARCHAR(200) NOT NULL,
  `email` VARCHAR(254) NULL,
  `telepon` VARCHAR(40) NULL,
  `alamat_ringkas` TEXT NULL,
  `updated_by_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mahasiswa_status_akademik` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `status_akademik` VARCHAR(40) NOT NULL,
  `tanggal_efektif` DATE NOT NULL,
  `sumber_status` VARCHAR(100) NOT NULL,
  `verified_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mahasiswa_riwayat_akademik` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `fakultas_id` BIGINT UNSIGNED NULL,
  `program_studi_id` BIGINT UNSIGNED NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `jenis_peristiwa` VARCHAR(50) NOT NULL,
  `tanggal_peristiwa` DATE NULL,
  `sumber_referensi` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ref_fakultas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `status_aktif` TINYINT NOT NULL,
  `source_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ref_program_studi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fakultas_id` BIGINT UNSIGNED NOT NULL,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `status_aktif` TINYINT NOT NULL,
  `source_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ref_periode_akademik` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_periode` VARCHAR(40) NOT NULL,
  `nama_periode` VARCHAR(100) NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `status_periode` VARCHAR(30) NOT NULL,
  `source_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_pengguna` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(254) NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `status_akun` VARCHAR(40) NOT NULL,
  `last_login_at` DATETIME NULL,
  `mahasiswa_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_peran` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_peran` VARCHAR(60) NOT NULL,
  `nama_peran` VARCHAR(120) NOT NULL,
  `deskripsi` TEXT NULL,
  `status_aktif` TINYINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_permission` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_permission` VARCHAR(100) NOT NULL,
  `nama_permission` VARCHAR(150) NOT NULL,
  `domain` VARCHAR(60) NOT NULL,
  `deskripsi` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_penugasan_peran` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `periode_mulai` DATETIME NOT NULL,
  `periode_selesai` DATETIME NULL,
  `status_penugasan` VARCHAR(30) NOT NULL,
  `assigned_by_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_cakupan_data` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_role_assignment_id` BIGINT UNSIGNED NOT NULL,
  `scope_type` VARCHAR(40) NOT NULL,
  `scope_ref_type` VARCHAR(60) NOT NULL,
  `scope_ref_id` BIGINT UNSIGNED NULL,
  `valid_from` DATETIME NOT NULL,
  `valid_until` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_delegasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `delegator_user_id` BIGINT UNSIGNED NOT NULL,
  `delegate_user_id` BIGINT UNSIGNED NOT NULL,
  `scope_code` VARCHAR(80) NOT NULL,
  `basis_ref` VARCHAR(150) NOT NULL,
  `valid_from` DATETIME NOT NULL,
  `valid_until` DATETIME NOT NULL,
  `revoked_at` DATETIME NULL,
  `status_delegasi` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ormawa_organisasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_organisasi` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `jenis` VARCHAR(50) NOT NULL,
  `status_organisasi` VARCHAR(40) NOT NULL,
  `approval_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ormawa_ukm` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_ukm` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `bidang` VARCHAR(100) NOT NULL,
  `status_ukm` VARCHAR(40) NOT NULL,
  `organisasi_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ormawa_kepengurusan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisasi_id` BIGINT UNSIGNED NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `nama_periode` VARCHAR(100) NOT NULL,
  `mulai` DATE NOT NULL,
  `selesai` DATE NOT NULL,
  `dasar_penetapan_ref` VARCHAR(150) NULL,
  `status` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ormawa_keanggotaan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisasi_id` BIGINT UNSIGNED NOT NULL,
  `ukm_id` BIGINT UNSIGNED NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `tanggal_gabung` DATE NOT NULL,
  `tanggal_keluar` DATE NULL,
  `status_keanggotaan` VARCHAR(30) NOT NULL,
  `verified_by_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ormawa_program_kerja` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisasi_id` BIGINT UNSIGNED NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `judul` VARCHAR(200) NOT NULL,
  `versi` INT NOT NULL,
  `tanggal_mulai` DATE NULL,
  `tanggal_selesai` DATE NULL,
  `status_review` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kegiatan_mahasiswa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisasi_id` BIGINT UNSIGNED NULL,
  `program_kerja_id` BIGINT UNSIGNED NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `nama_kegiatan` VARCHAR(200) NOT NULL,
  `mulai` DATETIME NOT NULL,
  `selesai` DATETIME NOT NULL,
  `lokasi` VARCHAR(255) NULL,
  `status_kegiatan` VARCHAR(40) NOT NULL,
  `approval_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kegiatan_partisipasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kegiatan_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `status_partisipasi` VARCHAR(30) NOT NULL,
  `bukti_ref` VARCHAR(150) NULL,
  `verified_by_user_id` BIGINT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `beasiswa_program` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_program` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `penyelenggara` VARCHAR(200) NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `syarat` TEXT NOT NULL,
  `kuota` INT NULL,
  `status_program` VARCHAR(30) NOT NULL,
  `source_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `beasiswa_pengajuan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `program_beasiswa_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `status_pengajuan` VARCHAR(40) NOT NULL,
  `applicant_note` TEXT NULL,
  `privacy_notice_version` VARCHAR(40) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `beasiswa_evaluasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengajuan_beasiswa_id` BIGINT UNSIGNED NOT NULL,
  `evaluator_user_id` BIGINT UNSIGNED NOT NULL,
  `kriteria_ref` VARCHAR(100) NOT NULL,
  `score` DECIMAL(8,2) NULL,
  `recommendation` VARCHAR(40) NOT NULL,
  `evaluated_at` DATETIME NOT NULL,
  `notes_private` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `beasiswa_penetapan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengajuan_beasiswa_id` BIGINT UNSIGNED NOT NULL,
  `keputusan_id` BIGINT UNSIGNED NULL,
  `hasil` VARCHAR(30) NOT NULL,
  `tanggal_penetapan` DATE NOT NULL,
  `dokumen_keputusan_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mahasiswa_prestasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `nama_prestasi` VARCHAR(200) NOT NULL,
  `level_prestasi` VARCHAR(40) NOT NULL,
  `penyelenggara` VARCHAR(200) NOT NULL,
  `tanggal_prestasi` DATE NOT NULL,
  `status_verifikasi` VARCHAR(30) NOT NULL,
  `bukti_dokumen_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pendanaan_proposal` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisasi_id` BIGINT UNSIGNED NULL,
  `pengusul_user_id` BIGINT UNSIGNED NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `judul` VARCHAR(200) NOT NULL,
  `versi` INT NOT NULL,
  `nilai_diajukan` DECIMAL(16,2) NOT NULL,
  `status_proposal` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pendanaan_penilaian` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `proposal_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_user_id` BIGINT UNSIGNED NOT NULL,
  `kriteria_ref` VARCHAR(100) NOT NULL,
  `score` DECIMAL(8,2) NULL,
  `rekomendasi` VARCHAR(40) NOT NULL,
  `conflict_declared` TINYINT NOT NULL,
  `reviewed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pendanaan_penyaluran` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `proposal_id` BIGINT UNSIGNED NOT NULL,
  `nilai_disetujui` DECIMAL(16,2) NOT NULL,
  `nilai_disalurkan` DECIMAL(16,2) NOT NULL,
  `tanggal_penyaluran` DATE NULL,
  `transaction_ref` VARCHAR(150) NULL,
  `status_rekonsiliasi` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pendanaan_lpj` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `penyaluran_id` BIGINT UNSIGNED NOT NULL,
  `submitted_by_user_id` BIGINT UNSIGNED NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `nilai_realisasi` DECIMAL(16,2) NOT NULL,
  `status_pemeriksaan` VARCHAR(40) NOT NULL,
  `reviewer_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pembinaan_catatan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `pembina_user_id` BIGINT UNSIGNED NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `jenis_pembinaan` VARCHAR(60) NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `ringkasan_terbatas` TEXT NOT NULL,
  `tindak_lanjut` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `layanan_konsultasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `petugas_user_id` BIGINT UNSIGNED NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `requested_at` DATETIME NOT NULL,
  `scheduled_at` DATETIME NULL,
  `status_layanan` VARCHAR(40) NOT NULL,
  `catatan_private` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `layanan_kesejahteraan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `petugas_user_id` BIGINT UNSIGNED NULL,
  `jenis_layanan` VARCHAR(60) NOT NULL,
  `requested_at` DATETIME NOT NULL,
  `status_layanan` VARCHAR(40) NOT NULL,
  `referral_ref` VARCHAR(150) NULL,
  `data_private` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kemahasiswaan_pengaduan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pelapor_mahasiswa_id` BIGINT UNSIGNED NULL,
  `anonymous_flag` TINYINT NOT NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `status_pengaduan` VARCHAR(40) NOT NULL,
  `assigned_user_id` BIGINT UNSIGNED NULL,
  `identity_vault_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kemahasiswaan_aspirasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NULL,
  `anonymous_flag` TINYINT NOT NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `isi` TEXT NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `status_aspirasi` VARCHAR(40) NOT NULL,
  `moderated_by_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kemahasiswaan_kasus` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `case_code` VARCHAR(60) NOT NULL,
  `subject_ref_type` VARCHAR(50) NOT NULL,
  `subject_ref_id` BIGINT UNSIGNED NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `opened_at` DATETIME NOT NULL,
  `status_kasus` VARCHAR(40) NOT NULL,
  `confidentiality_level` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kemahasiswaan_tindak_lanjut_kasus` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kasus_id` BIGINT UNSIGNED NOT NULL,
  `action_type` VARCHAR(60) NOT NULL,
  `dasar_tindakan` TEXT NOT NULL,
  `pelaksana_user_id` BIGINT UNSIGNED NOT NULL,
  `action_at` DATETIME NOT NULL,
  `outcome` TEXT NULL,
  `status_tindakan` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kompetensi_program` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_program` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `penyelenggara` VARCHAR(200) NOT NULL,
  `periode_id` BIGINT UNSIGNED NULL,
  `target` TEXT NULL,
  `status_program` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kompetensi_keikutsertaan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `program_kompetensi_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `tanggal_mulai` DATE NULL,
  `tanggal_selesai` DATE NULL,
  `hasil` VARCHAR(100) NULL,
  `status_verifikasi` VARCHAR(30) NOT NULL,
  `bukti_dokumen_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mobilitas_mahasiswa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `institusi_mitra_id` BIGINT UNSIGNED NOT NULL,
  `jenis_mobilitas` VARCHAR(60) NOT NULL,
  `mulai` DATE NOT NULL,
  `selesai` DATE NOT NULL,
  `status_mobilitas` VARCHAR(40) NOT NULL,
  `approval_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ref_institusi_mitra` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_mitra` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `jenis_institusi` VARCHAR(60) NOT NULL,
  `negara` VARCHAR(100) NULL,
  `status_kerja_sama` VARCHAR(40) NOT NULL,
  `agreement_ref` VARCHAR(150) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `alumni` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` BIGINT UNSIGNED NULL,
  `identifier_alumni` VARCHAR(100) NULL,
  `tahun_lulus` SMALLINT NULL,
  `kontak_terbarui_at` DATETIME NULL,
  `privacy_notice_version` VARCHAR(40) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tracer_respons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `alumni_id` BIGINT UNSIGNED NOT NULL,
  `instrument_version` VARCHAR(40) NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `consent_status` VARCHAR(30) NOT NULL,
  `response_payload` JSON NOT NULL,
  `status_validasi` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `konten_informasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `body` LONGTEXT NOT NULL,
  `kategori` VARCHAR(80) NOT NULL,
  `author_user_id` BIGINT UNSIGNED NOT NULL,
  `status_publikasi` VARCHAR(30) NOT NULL,
  `published_at` DATETIME NULL,
  `valid_until` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dokumen_lampiran` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_type` VARCHAR(60) NOT NULL,
  `owner_id` BIGINT UNSIGNED NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `storage_key` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(120) NOT NULL,
  `size_bytes` BIGINT UNSIGNED NOT NULL,
  `checksum_sha256` CHAR(64) NOT NULL,
  `classification` VARCHAR(20) NOT NULL,
  `scan_status` VARCHAR(30) NOT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sistem_notifikasi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `recipient_user_id` BIGINT UNSIGNED NOT NULL,
  `channel` VARCHAR(30) NOT NULL,
  `template_code` VARCHAR(80) NOT NULL,
  `subject` VARCHAR(200) NULL,
  `payload_minimal` JSON NOT NULL,
  `status_pengiriman` VARCHAR(30) NOT NULL,
  `sent_at` DATETIME NULL,
  `read_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `workflow_tugas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `object_type` VARCHAR(60) NOT NULL,
  `object_id` BIGINT UNSIGNED NOT NULL,
  `assigned_user_id` BIGINT UNSIGNED NULL,
  `assigned_role_id` BIGINT UNSIGNED NULL,
  `due_at` DATETIME NULL,
  `status_tugas` VARCHAR(30) NOT NULL,
  `created_by_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `workflow_keputusan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `object_type` VARCHAR(60) NOT NULL,
  `object_id` BIGINT UNSIGNED NOT NULL,
  `decision_type` VARCHAR(50) NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `decision_by_user_id` BIGINT UNSIGNED NOT NULL,
  `decided_at` DATETIME NOT NULL,
  `basis_ref` VARCHAR(150) NULL,
  `notes` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `workflow_riwayat_status` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `object_type` VARCHAR(60) NOT NULL,
  `object_id` BIGINT UNSIGNED NOT NULL,
  `from_status` VARCHAR(40) NULL,
  `to_status` VARCHAR(40) NOT NULL,
  `changed_by_user_id` BIGINT UNSIGNED NOT NULL,
  `changed_at` DATETIME NOT NULL,
  `reason` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `security_audit_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_user_id` BIGINT UNSIGNED NULL,
  `event_code` VARCHAR(100) NOT NULL,
  `object_type` VARCHAR(60) NULL,
  `object_id` BIGINT UNSIGNED NULL,
  `event_at` DATETIME NOT NULL,
  `ip_address` VARBINARY(16) NULL,
  `metadata` JSON NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `evaluasi_layanan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_code` VARCHAR(60) NOT NULL,
  `respondent_ref` VARCHAR(100) NULL,
  `instrument_version` VARCHAR(40) NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `score` DECIMAL(8,2) NULL,
  `feedback` TEXT NULL,
  `privacy_level` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pelaporan_indikator` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `indicator_code` VARCHAR(80) NOT NULL,
  `indicator_name` VARCHAR(200) NOT NULL,
  `period_id` BIGINT UNSIGNED NULL,
  `formula_version` VARCHAR(40) NOT NULL,
  `value_numeric` DECIMAL(20,4) NULL,
  `value_text` VARCHAR(255) NULL,
  `source_snapshot_ref` VARCHAR(150) NOT NULL,
  `calculated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_reference_config` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `config_key` VARCHAR(100) NOT NULL,
  `config_value` TEXT NOT NULL,
  `value_type` VARCHAR(30) NOT NULL,
  `effective_from` DATETIME NOT NULL,
  `effective_until` DATETIME NULL,
  `changed_by_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `integration_exchange_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `integration_code` VARCHAR(80) NOT NULL,
  `direction` VARCHAR(20) NOT NULL,
  `source_system` VARCHAR(100) NOT NULL,
  `target_system` VARCHAR(100) NOT NULL,
  `correlation_id` VARCHAR(100) NOT NULL,
  `payload_hash` CHAR(64) NULL,
  `status_exchange` VARCHAR(30) NOT NULL,
  `attempted_at` DATETIME NOT NULL,
  `response_code` VARCHAR(40) NULL,
  `error_code` VARCHAR(80) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_role_permission` (
  `role_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `ref_program_studi` ADD CONSTRAINT `FK_REF_PROGRAM_STUDI_FAKULTAS_ID` FOREIGN KEY (`fakultas_id`) REFERENCES `ref_fakultas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_profil` ADD CONSTRAINT `FK_MAHASISWA_PROFIL_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_status_akademik` ADD CONSTRAINT `FK_MAHASISWA_STATUS_AKADEMIK_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_riwayat_akademik` ADD CONSTRAINT `FK_MAHASISWA_RIWAYAT_AKADEMIK_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_penugasan_peran` ADD CONSTRAINT `FK_IAM_PENUGASAN_PERAN_USER_ID` FOREIGN KEY (`user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_penugasan_peran` ADD CONSTRAINT `FK_IAM_PENUGASAN_PERAN_ROLE_ID` FOREIGN KEY (`role_id`) REFERENCES `iam_peran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_delegasi` ADD CONSTRAINT `FK_IAM_DELEGASI_DELEGATOR_USER_ID` FOREIGN KEY (`delegator_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_kepengurusan` ADD CONSTRAINT `FK_ORMAWA_KEPENGURUSAN_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_keanggotaan` ADD CONSTRAINT `FK_ORMAWA_KEANGGOTAAN_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_keanggotaan` ADD CONSTRAINT `FK_ORMAWA_KEANGGOTAAN_UKM_ID` FOREIGN KEY (`ukm_id`) REFERENCES `ormawa_ukm` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_program_kerja` ADD CONSTRAINT `FK_ORMAWA_PROGRAM_KERJA_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kegiatan_mahasiswa` ADD CONSTRAINT `FK_KEGIATAN_MAHASISWA_PROGRAM_KERJA_ID` FOREIGN KEY (`program_kerja_id`) REFERENCES `ormawa_program_kerja` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kegiatan_partisipasi` ADD CONSTRAINT `FK_KEGIATAN_PARTISIPASI_KEGIATAN_ID` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan_mahasiswa` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kegiatan_partisipasi` ADD CONSTRAINT `FK_KEGIATAN_PARTISIPASI_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `beasiswa_pengajuan` ADD CONSTRAINT `FK_BEASISWA_PENGAJUAN_PROGRAM_BEASISWA_ID` FOREIGN KEY (`program_beasiswa_id`) REFERENCES `beasiswa_program` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `beasiswa_evaluasi` ADD CONSTRAINT `FK_BEASISWA_EVALUASI_PENGAJUAN_BEASISWA_ID` FOREIGN KEY (`pengajuan_beasiswa_id`) REFERENCES `beasiswa_pengajuan` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `beasiswa_penetapan` ADD CONSTRAINT `FK_BEASISWA_PENETAPAN_PENGAJUAN_BEASISWA_ID` FOREIGN KEY (`pengajuan_beasiswa_id`) REFERENCES `beasiswa_pengajuan` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `beasiswa_penetapan` ADD CONSTRAINT `FK_BEASISWA_PENETAPAN_KEPUTUSAN_ID` FOREIGN KEY (`keputusan_id`) REFERENCES `workflow_keputusan` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_prestasi` ADD CONSTRAINT `FK_MAHASISWA_PRESTASI_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_penilaian` ADD CONSTRAINT `FK_PENDANAAN_PENILAIAN_PROPOSAL_ID` FOREIGN KEY (`proposal_id`) REFERENCES `pendanaan_proposal` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_penyaluran` ADD CONSTRAINT `FK_PENDANAAN_PENYALURAN_PROPOSAL_ID` FOREIGN KEY (`proposal_id`) REFERENCES `pendanaan_proposal` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_lpj` ADD CONSTRAINT `FK_PENDANAAN_LPJ_PENYALURAN_ID` FOREIGN KEY (`penyaluran_id`) REFERENCES `pendanaan_penyaluran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pembinaan_catatan` ADD CONSTRAINT `FK_PEMBINAAN_CATATAN_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `layanan_konsultasi` ADD CONSTRAINT `FK_LAYANAN_KONSULTASI_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `layanan_kesejahteraan` ADD CONSTRAINT `FK_LAYANAN_KESEJAHTERAAN_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kemahasiswaan_pengaduan` ADD CONSTRAINT `FK_KEMAHASISWAAN_PENGADUAN_PELAPOR_MAHASISWA_ID` FOREIGN KEY (`pelapor_mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kemahasiswaan_aspirasi` ADD CONSTRAINT `FK_KEMAHASISWAAN_ASPIRASI_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kemahasiswaan_tindak_lanjut_kasus` ADD CONSTRAINT `FK_KEMAHASISWAAN_TINDAK_LANJUT_KASUS_KASUS_ID` FOREIGN KEY (`kasus_id`) REFERENCES `kemahasiswaan_kasus` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kompetensi_keikutsertaan` ADD CONSTRAINT `FK_KOMPETENSI_KEIKUTSERTAAN_PROGRAM_KOMPETENSI_ID` FOREIGN KEY (`program_kompetensi_id`) REFERENCES `kompetensi_program` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kompetensi_keikutsertaan` ADD CONSTRAINT `FK_KOMPETENSI_KEIKUTSERTAAN_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mobilitas_mahasiswa` ADD CONSTRAINT `FK_MOBILITAS_MAHASISWA_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mobilitas_mahasiswa` ADD CONSTRAINT `FK_MOBILITAS_MAHASISWA_INSTITUSI_MITRA_ID` FOREIGN KEY (`institusi_mitra_id`) REFERENCES `ref_institusi_mitra` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `alumni` ADD CONSTRAINT `FK_ALUMNI_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `tracer_respons` ADD CONSTRAINT `FK_TRACER_RESPONS_ALUMNI_ID` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `konten_informasi` ADD CONSTRAINT `FK_KONTEN_INFORMASI_AUTHOR_USER_ID` FOREIGN KEY (`author_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `dokumen_lampiran` ADD CONSTRAINT `FK_DOKUMEN_LAMPIRAN_UPLOADED_BY_USER_ID` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `sistem_notifikasi` ADD CONSTRAINT `FK_SISTEM_NOTIFIKASI_RECIPIENT_USER_ID` FOREIGN KEY (`recipient_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `security_audit_log` ADD CONSTRAINT `FK_SECURITY_AUDIT_LOG_ACTOR_USER_ID` FOREIGN KEY (`actor_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_riwayat_akademik` ADD CONSTRAINT `FK_MAHASISWA_RIWAYAT_AKADEMIK_FAKULTAS_ID` FOREIGN KEY (`fakultas_id`) REFERENCES `ref_fakultas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `mahasiswa_riwayat_akademik` ADD CONSTRAINT `FK_MAHASISWA_RIWAYAT_AKADEMIK_PROGRAM_STUDI_ID` FOREIGN KEY (`program_studi_id`) REFERENCES `ref_program_studi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_pengguna` ADD CONSTRAINT `FK_IAM_PENGGUNA_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_cakupan_data` ADD CONSTRAINT `FK_IAM_CAKUPAN_DATA_USER_ROLE_ASSIGNMENT_ID` FOREIGN KEY (`user_role_assignment_id`) REFERENCES `iam_penugasan_peran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_delegasi` ADD CONSTRAINT `FK_IAM_DELEGASI_DELEGATE_USER_ID` FOREIGN KEY (`delegate_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_ukm` ADD CONSTRAINT `FK_ORMAWA_UKM_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `ormawa_keanggotaan` ADD CONSTRAINT `FK_ORMAWA_KEANGGOTAAN_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `kegiatan_mahasiswa` ADD CONSTRAINT `FK_KEGIATAN_MAHASISWA_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `beasiswa_pengajuan` ADD CONSTRAINT `FK_BEASISWA_PENGAJUAN_MAHASISWA_ID` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa_identitas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_proposal` ADD CONSTRAINT `FK_PENDANAAN_PROPOSAL_ORGANISASI_ID` FOREIGN KEY (`organisasi_id`) REFERENCES `ormawa_organisasi` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_penilaian` ADD CONSTRAINT `FK_PENDANAAN_PENILAIAN_REVIEWER_USER_ID` FOREIGN KEY (`reviewer_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `pendanaan_lpj` ADD CONSTRAINT `FK_PENDANAAN_LPJ_REVIEWER_USER_ID` FOREIGN KEY (`reviewer_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_role_permission` ADD CONSTRAINT `FK_IAM_ROLE_PERMISSION_ROLE_ID` FOREIGN KEY (`role_id`) REFERENCES `iam_peran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE `iam_role_permission` ADD CONSTRAINT `FK_IAM_ROLE_PERMISSION_PERMISSION_ID` FOREIGN KEY (`permission_id`) REFERENCES `iam_permission` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT;

-- Candidate indexes: remove exact FK-support duplicates and primary-key duplicates.

CREATE INDEX `IDX_MAHASISWA_PROFIL_EMAIL` ON `mahasiswa_profil` (`email`);
CREATE INDEX `IDX_MAHASISWA_STATUS_AKADEMIK_STATUS_AKADEMIK` ON `mahasiswa_status_akademik` (`status_akademik`);
CREATE INDEX `IDX_MAHASISWA_STATUS_AKADEMIK_TANGGAL_EFEKTIF` ON `mahasiswa_status_akademik` (`tanggal_efektif`);
CREATE INDEX `IDX_MAHASISWA_STATUS_AKADEMIK_SUMBER_STATUS` ON `mahasiswa_status_akademik` (`sumber_status`);
CREATE INDEX `IDX_MAHASISWA_RIWAYAT_AKADEMIK_PERIODE_ID` ON `mahasiswa_riwayat_akademik` (`periode_id`);
CREATE INDEX `IDX_MAHASISWA_RIWAYAT_AKADEMIK_TANGGAL_PERISTIWA` ON `mahasiswa_riwayat_akademik` (`tanggal_peristiwa`);
CREATE INDEX `IDX_REF_FAKULTAS_KODE` ON `ref_fakultas` (`kode`);
CREATE INDEX `IDX_REF_FAKULTAS_STATUS_AKTIF` ON `ref_fakultas` (`status_aktif`);
CREATE INDEX `IDX_REF_PROGRAM_STUDI_KODE` ON `ref_program_studi` (`kode`);
CREATE INDEX `IDX_REF_PROGRAM_STUDI_STATUS_AKTIF` ON `ref_program_studi` (`status_aktif`);
CREATE INDEX `IDX_REF_PERIODE_AKADEMIK_KODE_PERIODE` ON `ref_periode_akademik` (`kode_periode`);
CREATE INDEX `IDX_REF_PERIODE_AKADEMIK_NAMA_PERIODE` ON `ref_periode_akademik` (`nama_periode`);
CREATE INDEX `IDX_REF_PERIODE_AKADEMIK_TANGGAL_MULAI` ON `ref_periode_akademik` (`tanggal_mulai`);
CREATE INDEX `IDX_REF_PERIODE_AKADEMIK_TANGGAL_SELESAI` ON `ref_periode_akademik` (`tanggal_selesai`);
CREATE INDEX `IDX_REF_PERIODE_AKADEMIK_STATUS_PERIODE` ON `ref_periode_akademik` (`status_periode`);
CREATE INDEX `IDX_IAM_PENGGUNA_USERNAME` ON `iam_pengguna` (`username`);
CREATE INDEX `IDX_IAM_PENGGUNA_EMAIL` ON `iam_pengguna` (`email`);
CREATE INDEX `IDX_IAM_PENGGUNA_STATUS_AKUN` ON `iam_pengguna` (`status_akun`);
CREATE INDEX `IDX_IAM_PERAN_KODE_PERAN` ON `iam_peran` (`kode_peran`);
CREATE INDEX `IDX_IAM_PERAN_STATUS_AKTIF` ON `iam_peran` (`status_aktif`);
CREATE INDEX `IDX_IAM_PERMISSION_KODE_PERMISSION` ON `iam_permission` (`kode_permission`);
CREATE INDEX `IDX_IAM_PENUGASAN_PERAN_PERIODE_MULAI` ON `iam_penugasan_peran` (`periode_mulai`);
CREATE INDEX `IDX_IAM_PENUGASAN_PERAN_PERIODE_SELESAI` ON `iam_penugasan_peran` (`periode_selesai`);
CREATE INDEX `IDX_IAM_PENUGASAN_PERAN_STATUS_PENUGASAN` ON `iam_penugasan_peran` (`status_penugasan`);
CREATE INDEX `IDX_IAM_CAKUPAN_DATA_VALID_FROM` ON `iam_cakupan_data` (`valid_from`);
CREATE INDEX `IDX_IAM_CAKUPAN_DATA_VALID_UNTIL` ON `iam_cakupan_data` (`valid_until`);
CREATE INDEX `IDX_IAM_DELEGASI_VALID_FROM` ON `iam_delegasi` (`valid_from`);
CREATE INDEX `IDX_IAM_DELEGASI_VALID_UNTIL` ON `iam_delegasi` (`valid_until`);
CREATE INDEX `IDX_IAM_DELEGASI_STATUS_DELEGASI` ON `iam_delegasi` (`status_delegasi`);
CREATE INDEX `IDX_ORMAWA_ORGANISASI_KODE_ORGANISASI` ON `ormawa_organisasi` (`kode_organisasi`);
CREATE INDEX `IDX_ORMAWA_ORGANISASI_STATUS_ORGANISASI` ON `ormawa_organisasi` (`status_organisasi`);
CREATE INDEX `IDX_ORMAWA_UKM_KODE_UKM` ON `ormawa_ukm` (`kode_ukm`);
CREATE INDEX `IDX_ORMAWA_UKM_STATUS_UKM` ON `ormawa_ukm` (`status_ukm`);
CREATE INDEX `IDX_ORMAWA_KEPENGURUSAN_PERIODE_ID` ON `ormawa_kepengurusan` (`periode_id`);
CREATE INDEX `IDX_ORMAWA_KEPENGURUSAN_NAMA_PERIODE` ON `ormawa_kepengurusan` (`nama_periode`);
CREATE INDEX `IDX_ORMAWA_KEPENGURUSAN_STATUS` ON `ormawa_kepengurusan` (`status`);
CREATE INDEX `IDX_ORMAWA_KEANGGOTAAN_TANGGAL_GABUNG` ON `ormawa_keanggotaan` (`tanggal_gabung`);
CREATE INDEX `IDX_ORMAWA_KEANGGOTAAN_TANGGAL_KELUAR` ON `ormawa_keanggotaan` (`tanggal_keluar`);
CREATE INDEX `IDX_ORMAWA_KEANGGOTAAN_STATUS_KEANGGOTAAN` ON `ormawa_keanggotaan` (`status_keanggotaan`);
CREATE INDEX `IDX_ORMAWA_PROGRAM_KERJA_PERIODE_ID` ON `ormawa_program_kerja` (`periode_id`);
CREATE INDEX `IDX_ORMAWA_PROGRAM_KERJA_TANGGAL_MULAI` ON `ormawa_program_kerja` (`tanggal_mulai`);
CREATE INDEX `IDX_ORMAWA_PROGRAM_KERJA_TANGGAL_SELESAI` ON `ormawa_program_kerja` (`tanggal_selesai`);
CREATE INDEX `IDX_ORMAWA_PROGRAM_KERJA_STATUS_REVIEW` ON `ormawa_program_kerja` (`status_review`);
CREATE INDEX `IDX_KEGIATAN_MAHASISWA_PERIODE_ID` ON `kegiatan_mahasiswa` (`periode_id`);
CREATE INDEX `IDX_KEGIATAN_MAHASISWA_STATUS_KEGIATAN` ON `kegiatan_mahasiswa` (`status_kegiatan`);
CREATE INDEX `IDX_KEGIATAN_PARTISIPASI_STATUS_PARTISIPASI` ON `kegiatan_partisipasi` (`status_partisipasi`);
CREATE INDEX `IDX_BEASISWA_PROGRAM_KODE_PROGRAM` ON `beasiswa_program` (`kode_program`);
CREATE INDEX `IDX_BEASISWA_PROGRAM_PERIODE_ID` ON `beasiswa_program` (`periode_id`);
CREATE INDEX `IDX_BEASISWA_PROGRAM_STATUS_PROGRAM` ON `beasiswa_program` (`status_program`);
CREATE INDEX `IDX_BEASISWA_PENGAJUAN_STATUS_PENGAJUAN` ON `beasiswa_pengajuan` (`status_pengajuan`);
CREATE INDEX `IDX_BEASISWA_PENETAPAN_TANGGAL_PENETAPAN` ON `beasiswa_penetapan` (`tanggal_penetapan`);
CREATE INDEX `IDX_MAHASISWA_PRESTASI_TANGGAL_PRESTASI` ON `mahasiswa_prestasi` (`tanggal_prestasi`);
CREATE INDEX `IDX_MAHASISWA_PRESTASI_STATUS_VERIFIKASI` ON `mahasiswa_prestasi` (`status_verifikasi`);
CREATE INDEX `IDX_PENDANAAN_PROPOSAL_PERIODE_ID` ON `pendanaan_proposal` (`periode_id`);
CREATE INDEX `IDX_PENDANAAN_PROPOSAL_STATUS_PROPOSAL` ON `pendanaan_proposal` (`status_proposal`);
CREATE INDEX `IDX_PENDANAAN_PENYALURAN_TANGGAL_PENYALURAN` ON `pendanaan_penyaluran` (`tanggal_penyaluran`);
CREATE INDEX `IDX_PENDANAAN_PENYALURAN_STATUS_REKONSILIASI` ON `pendanaan_penyaluran` (`status_rekonsiliasi`);
CREATE INDEX `IDX_PENDANAAN_LPJ_STATUS_PEMERIKSAAN` ON `pendanaan_lpj` (`status_pemeriksaan`);
CREATE INDEX `IDX_PEMBINAAN_CATATAN_PERIODE_ID` ON `pembinaan_catatan` (`periode_id`);
CREATE INDEX `IDX_PEMBINAAN_CATATAN_TANGGAL` ON `pembinaan_catatan` (`tanggal`);
CREATE INDEX `IDX_LAYANAN_KONSULTASI_STATUS_LAYANAN` ON `layanan_konsultasi` (`status_layanan`);
CREATE INDEX `IDX_LAYANAN_KESEJAHTERAAN_STATUS_LAYANAN` ON `layanan_kesejahteraan` (`status_layanan`);
CREATE INDEX `IDX_KEMAHASISWAAN_PENGADUAN_STATUS_PENGADUAN` ON `kemahasiswaan_pengaduan` (`status_pengaduan`);
CREATE INDEX `IDX_KEMAHASISWAAN_ASPIRASI_STATUS_ASPIRASI` ON `kemahasiswaan_aspirasi` (`status_aspirasi`);
CREATE INDEX `IDX_KEMAHASISWAAN_KASUS_STATUS_KASUS` ON `kemahasiswaan_kasus` (`status_kasus`);
CREATE INDEX `IDX_KEMAHASISWAAN_TINDAK_LANJUT_KASUS_STATUS_TINDAKAN` ON `kemahasiswaan_tindak_lanjut_kasus` (`status_tindakan`);
CREATE INDEX `IDX_KOMPETENSI_PROGRAM_KODE_PROGRAM` ON `kompetensi_program` (`kode_program`);
CREATE INDEX `IDX_KOMPETENSI_PROGRAM_PERIODE_ID` ON `kompetensi_program` (`periode_id`);
CREATE INDEX `IDX_KOMPETENSI_PROGRAM_STATUS_PROGRAM` ON `kompetensi_program` (`status_program`);
CREATE INDEX `IDX_KOMPETENSI_KEIKUTSERTAAN_TANGGAL_MULAI` ON `kompetensi_keikutsertaan` (`tanggal_mulai`);
CREATE INDEX `IDX_KOMPETENSI_KEIKUTSERTAAN_TANGGAL_SELESAI` ON `kompetensi_keikutsertaan` (`tanggal_selesai`);
CREATE INDEX `IDX_KOMPETENSI_KEIKUTSERTAAN_STATUS_VERIFIKASI` ON `kompetensi_keikutsertaan` (`status_verifikasi`);
CREATE INDEX `IDX_MOBILITAS_MAHASISWA_STATUS_MOBILITAS` ON `mobilitas_mahasiswa` (`status_mobilitas`);
CREATE INDEX `IDX_REF_INSTITUSI_MITRA_KODE_MITRA` ON `ref_institusi_mitra` (`kode_mitra`);
CREATE INDEX `IDX_REF_INSTITUSI_MITRA_STATUS_KERJA_SAMA` ON `ref_institusi_mitra` (`status_kerja_sama`);
CREATE INDEX `IDX_TRACER_RESPONS_CONSENT_STATUS` ON `tracer_respons` (`consent_status`);
CREATE INDEX `IDX_TRACER_RESPONS_STATUS_VALIDASI` ON `tracer_respons` (`status_validasi`);
CREATE INDEX `IDX_KONTEN_INFORMASI_STATUS_PUBLIKASI` ON `konten_informasi` (`status_publikasi`);
CREATE INDEX `IDX_KONTEN_INFORMASI_PUBLISHED_AT` ON `konten_informasi` (`published_at`);
CREATE INDEX `IDX_KONTEN_INFORMASI_VALID_UNTIL` ON `konten_informasi` (`valid_until`);
CREATE INDEX `IDX_DOKUMEN_LAMPIRAN_SCAN_STATUS` ON `dokumen_lampiran` (`scan_status`);
CREATE INDEX `IDX_SISTEM_NOTIFIKASI_STATUS_PENGIRIMAN` ON `sistem_notifikasi` (`status_pengiriman`);
CREATE INDEX `IDX_WORKFLOW_TUGAS_STATUS_TUGAS` ON `workflow_tugas` (`status_tugas`);
CREATE INDEX `IDX_WORKFLOW_RIWAYAT_STATUS_FROM_STATUS` ON `workflow_riwayat_status` (`from_status`);
CREATE INDEX `IDX_WORKFLOW_RIWAYAT_STATUS_TO_STATUS` ON `workflow_riwayat_status` (`to_status`);
CREATE INDEX `IDX_INTEGRATION_EXCHANGE_LOG_STATUS_EXCHANGE` ON `integration_exchange_log` (`status_exchange`);

-- End of schema DDL. No database creation, seed data, or production mutation.
SET FOREIGN_KEY_CHECKS = 1;

-- -------------------------------------------------------------------------
-- AUTH-KMH-064 v1.2: ADDITIVE AUTHENTICATION HARDENING
-- Requires the iam_pengguna table from DATA-KMH-056 above.
-- Reuses security_audit_log; does not create a duplicate audit table.
-- -------------------------------------------------------------------------
-- AUTH-KMH-064 v1.2 additive migration
-- Apply ONLY after backup and schema review on a disposable local copy of the SAME database schema.
-- No CREATE DATABASE/USE; no production execution is authorized by this artifact.
-- MySQL 8.0+ / MariaDB 10.6+; InnoDB; utf8mb4.

CREATE TABLE `iam_auth_login_attempt` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `identity_hash` CHAR(64) NOT NULL,
  `ip_hash` CHAR(64) NOT NULL,
  `attempted_at` DATETIME NOT NULL,
  `succeeded` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `IDX_IAM_AUTH_ATTEMPT_LOOKUP` (`identity_hash`,`ip_hash`,`attempted_at`),
  KEY `IDX_IAM_AUTH_ATTEMPT_RETENTION` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iam_auth_session` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `session_token_hash` CHAR(64) NOT NULL,
  `created_at` DATETIME NOT NULL,
  `last_seen_at` DATETIME NOT NULL,
  `expires_at` DATETIME NULL,
  `revoked_at` DATETIME NULL,
  `revoke_reason` VARCHAR(80) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_IAM_AUTH_SESSION_TOKEN` (`session_token_hash`),
  KEY `IDX_IAM_AUTH_SESSION_USER_ACTIVE` (`user_id`,`revoked_at`,`expires_at`),
  CONSTRAINT `FK_IAM_AUTH_SESSION_USER` FOREIGN KEY (`user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Existing security_audit_log is reused; its columns are actor_user_id,event_code,
-- object_type,object_id,event_at,ip_address,metadata. No duplicate audit table.

-- ===== BEGIN RB03-14 FK HARDENING DELTA =====
-- SIMKAMA UNBAN — RB03-14 FK hardening delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED migration proposal derived from RB03-04 findings and verified v1.0 consolidated schema.
-- This is NOT Database Master v1.1 and is NOT approved for production execution.
-- Preconditions:
-- 1) Import exact consolidated DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql into an empty disposable schema.
-- 2) Confirm all eight constraint names below do not already exist.
-- 3) Ensure actor/period references are valid before applying to any populated database.
-- 4) Apply once only; this file is intentionally not idempotent.
-- Delete/update policy: RESTRICT to preserve referential and audit history.

ALTER TABLE `mahasiswa_riwayat_akademik`
  ADD CONSTRAINT `FK_MAHASISWA_RIWAYAT_AKADEMIK_PERIODE_ID`
  FOREIGN KEY (`periode_id`) REFERENCES `ref_periode_akademik` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE `iam_penugasan_peran`
  ADD CONSTRAINT `FK_IAM_PENUGASAN_PERAN_ASSIGNED_BY_USER_ID`
  FOREIGN KEY (`assigned_by_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE `mahasiswa_profil`
  ADD CONSTRAINT `FK_MAHASISWA_PROFIL_UPDATED_BY_USER_ID`
  FOREIGN KEY (`updated_by_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE `workflow_tugas`
  ADD CONSTRAINT `FK_WORKFLOW_TUGAS_ASSIGNED_USER_ID`
  FOREIGN KEY (`assigned_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT,
  ADD CONSTRAINT `FK_WORKFLOW_TUGAS_ASSIGNED_ROLE_ID`
  FOREIGN KEY (`assigned_role_id`) REFERENCES `iam_peran` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT,
  ADD CONSTRAINT `FK_WORKFLOW_TUGAS_CREATED_BY_USER_ID`
  FOREIGN KEY (`created_by_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE `workflow_keputusan`
  ADD CONSTRAINT `FK_WORKFLOW_KEPUTUSAN_DECISION_BY_USER_ID`
  FOREIGN KEY (`decision_by_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE `workflow_riwayat_status`
  ADD CONSTRAINT `FK_WORKFLOW_RIWAYAT_STATUS_CHANGED_BY_USER_ID`
  FOREIGN KEY (`changed_by_user_id`) REFERENCES `iam_pengguna` (`id`)
  ON UPDATE RESTRICT ON DELETE RESTRICT;


-- ===== BEGIN RB03-15 IDENTITY + CMS PERSISTENCE DELTA =====
-- SIMKAMA UNBAN RB03-15 — Identity + CMS persistence candidate delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED from accepted CMS-001/CMS-002 and RB03-04 findings.
-- NOT the original Database Master v1.1. NOT approved for production.
-- Preconditions: empty disposable DB imported from consolidated v1.0 + RB03-14 FK delta.
-- This migration is non-idempotent; inspect table/index names before applying.
-- Do not run against production.

-- Login identifier policy: username is globally unique, canonical lowercase ASCII.
-- The application must normalize and validate before writes. Binary collation prevents
-- database-specific case-folding differences; exact normalized value is unique.
ALTER TABLE `iam_pengguna`
  MODIFY `username` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  ADD UNIQUE KEY `UQ_IAM_PENGGUNA_USERNAME` (`username`);

-- Email is contact metadata only in this release; it is NOT a login identifier.
-- No unique email constraint is introduced until verified identity ownership,
-- shared-address policy, normalization and account-recovery rules are institutionally approved.

CREATE TABLE `cms_page` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `summary` VARCHAR(500) NULL,
  `body` LONGTEXT NOT NULL,
  `page_type` VARCHAR(40) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'DRAFT',
  `author_user_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_user_id` BIGINT UNSIGNED NULL,
  `published_at` DATETIME NULL,
  `valid_until` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_PAGE_SLUG` (`slug`),
  KEY `IDX_CMS_PAGE_STATUS_PUBLISHED` (`status`,`published_at`),
  CONSTRAINT `FK_CMS_PAGE_AUTHOR` FOREIGN KEY (`author_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_PAGE_REVIEWER` FOREIGN KEY (`reviewer_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_content_revision` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_id` BIGINT UNSIGNED NOT NULL,
  `version_no` INT UNSIGNED NOT NULL,
  `slug_snapshot` VARCHAR(220) NOT NULL,
  `title_snapshot` VARCHAR(200) NOT NULL,
  `body_snapshot` LONGTEXT NOT NULL,
  `status_snapshot` VARCHAR(30) NOT NULL,
  `changed_by_user_id` BIGINT UNSIGNED NOT NULL,
  `change_note` VARCHAR(500) NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_REVISION_PAGE_VERSION` (`page_id`,`version_no`),
  CONSTRAINT `FK_CMS_REVISION_PAGE` FOREIGN KEY (`page_id`) REFERENCES `cms_page` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_REVISION_ACTOR` FOREIGN KEY (`changed_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_navigation` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nav_code` VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'ACTIVE',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_NAVIGATION_CODE` (`nav_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_navigation_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `navigation_id` BIGINT UNSIGNED NOT NULL,
  `parent_item_id` BIGINT UNSIGNED NULL,
  `page_id` BIGINT UNSIGNED NULL,
  `label` VARCHAR(120) NOT NULL,
  `target_type` VARCHAR(20) NOT NULL,
  `target_value` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_NAV_ITEM_ORDER` (`navigation_id`,`parent_item_id`,`sort_order`),
  CONSTRAINT `FK_CMS_NAV_ITEM_NAV` FOREIGN KEY (`navigation_id`) REFERENCES `cms_navigation` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_NAV_ITEM_PARENT` FOREIGN KEY (`parent_item_id`) REFERENCES `cms_navigation_item` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_NAV_ITEM_PAGE` FOREIGN KEY (`page_id`) REFERENCES `cms_page` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_banner` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `summary` VARCHAR(500) NULL,
  `image_document_id` BIGINT UNSIGNED NOT NULL,
  `alt_text` VARCHAR(255) NOT NULL,
  `cta_label` VARCHAR(80) NULL,
  `cta_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  `starts_at` DATETIME NULL,
  `ends_at` DATETIME NULL,
  `created_by_user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_BANNER_STATUS_WINDOW` (`status`,`starts_at`,`ends_at`),
  CONSTRAINT `FK_CMS_BANNER_DOCUMENT` FOREIGN KEY (`image_document_id`) REFERENCES `dokumen_lampiran` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_BANNER_ACTOR` FOREIGN KEY (`created_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_faq_category` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_FAQ_CATEGORY_SLUG` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_faq` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `question` VARCHAR(500) NOT NULL,
  `answer` LONGTEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  `published_at` DATETIME NULL,
  `author_user_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CMS_FAQ_PUBLIC` (`status`,`category_id`,`sort_order`),
  CONSTRAINT `FK_CMS_FAQ_CATEGORY` FOREIGN KEY (`category_id`) REFERENCES `cms_faq_category` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT `FK_CMS_FAQ_AUTHOR` FOREIGN KEY (`author_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_site_setting` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value_text` LONGTEXT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  `updated_by_user_id` BIGINT UNSIGNED NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UQ_CMS_SITE_SETTING_KEY` (`setting_key`),
  CONSTRAINT `FK_CMS_SITE_SETTING_ACTOR` FOREIGN KEY (`updated_by_user_id`) REFERENCES `iam_pengguna` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ===== BEGIN RB03-16 IAM SECURITY DELTA =====
-- SIMKAMA UNBAN RB03-16 — IAM security foundation delta v1.0
-- Provenance: NEWLY_RECONSTRUCTED from accepted RB03-02, RB03-03, RB03-04,
-- P65-RB.02 implementation contract and verified consolidated DB v1.0.
-- NOT the missing Database Master v1.1. NOT production-approved.
-- Preconditions: empty disposable schema imported from base v1.0 + RB03-14 + RB03-15.
-- Non-idempotent: inspect before applying; never run on production.

-- A CSRF secret is stored only as a one-way hash. Existing sessions with NULL
-- CSRF hashes are invalidated by the application and must authenticate again.
ALTER TABLE `iam_auth_session`
  ADD COLUMN `csrf_token_hash` CHAR(64) NULL AFTER `session_token_hash`;

-- Two independent rate-limit buckets per failed login: canonical identity and
-- source IP. Only keyed HMAC fingerprints are stored; never store raw usernames/IPs.
CREATE TABLE `iam_login_throttle` (
  `bucket_type` VARCHAR(12) NOT NULL,
  `bucket_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `failure_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `window_started_at` DATETIME NOT NULL,
  `blocked_until` DATETIME NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`bucket_type`,`bucket_hash`),
  KEY `IDX_IAM_LOGIN_THROTTLE_BLOCKED` (`blocked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- End of consolidated reconstructed candidate.
