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
