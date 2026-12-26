-- F02-P03: public presentation/verification metadata for existing ORMAWA and UKM master records.
-- Additive, idempotent, no seed data, no role grants, no production execution.
-- The canonical ORMAWA/UKM entities remain ormawa_organisasi and ormawa_ukm (RB03-17).
CREATE TABLE IF NOT EXISTS ormawa_public_profile (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  organisasi_id BIGINT UNSIGNED NULL,
  ukm_id BIGINT UNSIGNED NULL,
  public_summary VARCHAR(500) NULL,
  public_description TEXT NULL,
  verification_status VARCHAR(20) NOT NULL DEFAULT 'PENDING',
  disclosure_approved TINYINT(1) NOT NULL DEFAULT 0,
  publication_status VARCHAR(20) NOT NULL DEFAULT 'DRAFT',
  verified_by_user_id BIGINT UNSIGNED NULL,
  verified_at DATETIME NULL,
  disclosure_approved_by_user_id BIGINT UNSIGNED NULL,
  disclosure_approved_at DATETIME NULL,
  published_by_user_id BIGINT UNSIGNED NULL,
  published_at DATETIME NULL,
  valid_until DATETIME NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ormawa_public_profile_organization (organisasi_id),
  UNIQUE KEY uq_ormawa_public_profile_ukm (ukm_id),
  KEY ix_ormawa_public_profile_public (publication_status, verification_status, disclosure_approved, published_at, valid_until),
  CONSTRAINT fk_ormawa_public_profile_org FOREIGN KEY (organisasi_id) REFERENCES ormawa_organisasi(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_ormawa_public_profile_ukm FOREIGN KEY (ukm_id) REFERENCES ormawa_ukm(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_ormawa_public_profile_verifier FOREIGN KEY (verified_by_user_id) REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_ormawa_public_profile_discloser FOREIGN KEY (disclosure_approved_by_user_id) REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_ormawa_public_profile_publisher FOREIGN KEY (published_by_user_id) REFERENCES iam_pengguna(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT chk_ormawa_public_profile_subject CHECK ((organisasi_id IS NOT NULL AND ukm_id IS NULL) OR (organisasi_id IS NULL AND ukm_id IS NOT NULL)),
  CONSTRAINT chk_ormawa_public_profile_verification CHECK (verification_status IN ('PENDING','VERIFIED','REJECTED')),
  CONSTRAINT chk_ormawa_public_profile_publication CHECK (publication_status IN ('DRAFT','PUBLISHED','WITHDRAWN')),
  CONSTRAINT chk_ormawa_public_profile_disclosure CHECK (disclosure_approved IN (0,1)),
  CONSTRAINT chk_ormawa_public_profile_verified_evidence CHECK ((verification_status='VERIFIED' AND verified_by_user_id IS NOT NULL AND verified_at IS NOT NULL) OR (verification_status<>'VERIFIED')),
  CONSTRAINT chk_ormawa_public_profile_disclosure_evidence CHECK ((disclosure_approved=1 AND disclosure_approved_by_user_id IS NOT NULL AND disclosure_approved_at IS NOT NULL) OR (disclosure_approved=0)),
  CONSTRAINT chk_ormawa_public_profile_independent_review CHECK (disclosure_approved=0 OR verified_by_user_id<>disclosure_approved_by_user_id),
  CONSTRAINT chk_ormawa_public_profile_published_evidence CHECK ((publication_status='PUBLISHED' AND verification_status='VERIFIED' AND disclosure_approved=1 AND published_by_user_id IS NOT NULL AND published_at IS NOT NULL) OR (publication_status<>'PUBLISHED'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Independent verification and disclosure approval must be performed by different users.
-- Publication itself remains an internal, separately recorded action.
