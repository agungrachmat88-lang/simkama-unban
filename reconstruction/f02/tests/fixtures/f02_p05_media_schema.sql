-- Disposable F-02-P05 fixture only; canonical file registry and workflow/audit shape.
-- Session fields are included only to exercise the real HTTP upload controller in CI.
ALTER TABLE iam_pengguna
  ADD COLUMN username VARCHAR(80) NOT NULL DEFAULT 'ci-gallery-user',
  ADD COLUMN status_akun VARCHAR(30) NOT NULL DEFAULT 'ACTIVE';

CREATE TABLE iam_auth_session (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 session_token_hash CHAR(64) NOT NULL,
 csrf_token_hash CHAR(64) NOT NULL,
 created_at DATETIME NOT NULL,
 last_seen_at DATETIME NOT NULL,
 expires_at DATETIME NOT NULL,
 revoked_at DATETIME NULL,
 revoke_reason VARCHAR(40) NULL,
 UNIQUE KEY uq_fixture_session_token (session_token_hash),
 KEY ix_fixture_session_user_expiry (user_id,expires_at),
 CONSTRAINT fk_fixture_session_user FOREIGN KEY (user_id) REFERENCES iam_pengguna(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Minimal IAM schema copied from the canonical RB03-17 table contract for disposable CI only.
CREATE TABLE iam_peran(id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,kode_peran VARCHAR(60) NOT NULL,nama_peran VARCHAR(120) NOT NULL,deskripsi TEXT NULL,status_aktif TINYINT NOT NULL) ENGINE=InnoDB;
CREATE TABLE iam_permission(id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,kode_permission VARCHAR(100) NOT NULL,nama_permission VARCHAR(150) NOT NULL,domain VARCHAR(60) NOT NULL,deskripsi TEXT NULL) ENGINE=InnoDB;
CREATE TABLE iam_role_permission(role_id BIGINT UNSIGNED NOT NULL,permission_id BIGINT UNSIGNED NOT NULL,PRIMARY KEY(role_id,permission_id)) ENGINE=InnoDB;
CREATE TABLE iam_penugasan_peran(id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,role_id BIGINT UNSIGNED NOT NULL,periode_mulai DATETIME NOT NULL,periode_selesai DATETIME NULL,status_penugasan VARCHAR(30) NOT NULL,assigned_by_user_id BIGINT UNSIGNED NOT NULL) ENGINE=InnoDB;
CREATE TABLE iam_cakupan_data(id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,user_role_assignment_id BIGINT UNSIGNED NOT NULL,scope_type VARCHAR(40) NOT NULL,scope_ref_type VARCHAR(60) NOT NULL,scope_ref_id BIGINT UNSIGNED NULL,valid_from DATETIME NOT NULL,valid_until DATETIME NULL) ENGINE=InnoDB;
INSERT INTO iam_peran(id,kode_peran,nama_peran,status_aktif) VALUES (1,'SUPER_ADMIN','Super Admin',1),(2,'OPERATOR_ORMAWA','Operator ORMAWA',1);
INSERT INTO iam_pengguna(id) VALUES (2),(3),(4),(5);

CREATE TABLE dokumen_lampiran (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 owner_type VARCHAR(60) NOT NULL,
 owner_id BIGINT UNSIGNED NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 storage_key VARCHAR(255) NOT NULL,
 mime_type VARCHAR(120) NOT NULL,
 size_bytes BIGINT UNSIGNED NOT NULL,
 checksum_sha256 CHAR(64) NOT NULL,
 classification VARCHAR(20) NOT NULL,
 scan_status VARCHAR(30) NOT NULL,
 uploaded_by_user_id BIGINT UNSIGNED NOT NULL,
 CONSTRAINT fk_fixture_document_uploader FOREIGN KEY (uploaded_by_user_id) REFERENCES iam_pengguna(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE workflow_riwayat_status (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 object_type VARCHAR(60) NOT NULL,
 object_id BIGINT UNSIGNED NOT NULL,
 from_status VARCHAR(40) NULL,
 to_status VARCHAR(40) NOT NULL,
 changed_by_user_id BIGINT UNSIGNED NOT NULL,
 changed_at DATETIME NOT NULL,
 reason TEXT NULL,
 CONSTRAINT fk_fixture_history_actor FOREIGN KEY (changed_by_user_id) REFERENCES iam_pengguna(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE security_audit_log (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 actor_user_id BIGINT UNSIGNED NULL,
 event_code VARCHAR(100) NOT NULL,
 object_type VARCHAR(60) NULL,
 object_id BIGINT UNSIGNED NULL,
 event_at DATETIME NOT NULL,
 ip_address VARBINARY(16) NULL,
 metadata JSON NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO iam_pengguna(id) VALUES (1);
