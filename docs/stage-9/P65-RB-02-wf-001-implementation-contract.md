# P65-RB.02 — Kontrak Implementasi WF-001 / BP-001
**Proyek:** Website Kemahasiswaan Universitas Bandung (UNBAN)  
**Tahap:** 9 — Application Development & Integration  
**Pekerjaan induk:** 65 — Implementasi Modul dan Workflow  
**Work ID:** P65-RB.02  
**Versi:** 1.0  
**Tanggal:** 24 Desember 2026  
**Status:** ACCEPTED / CLOSED — penerimaan internal atas kontrak implementasi; bukan penerimaan kode/runtime  
**Dokumen ID:** SIMKAMA-P65-WF001-IC-001

## 1. Tujuan dan batas penerimaan
Dokumen ini menetapkan kontrak implementasi terperinci untuk satu proses: BP-001 Pengelolaan Data Mahasiswa, yang dipetakan satu-ke-satu ke WF-001. Kontrak ini menurunkan SRS-KMH-001 v1.0 Approved Requirements Baseline menjadi aturan eksekusi yang dapat diterapkan dan diuji.

**Termasuk:** alur status WF-001, guard transisi, aktor konseptual, akses dan scope, aturan data, pemetaan entitas kandidat, transaksi atomik, idempotensi, konkurensi, audit, skenario uji, serta kriteria penerimaan implementasi.

**Tidak termasuk:** source-code integration ke aplikasi, migration/DDL, import database, konfigurasi kredensial, integrasi akademik eksternal, pengesahan kewenangan universitas, pengujian runtime MySQL/MariaDB, dan deployment.

Penerimaan P65-RB.02 hanya berlaku untuk kontrak implementasi ini. Pekerjaan 65 induk tetap TERBUKA.

## 2. Baseline dan sumber kebenaran
| Sumber | Versi/status | Penggunaan |
|---|---|---|
| SRS-KMH-001 | v1.0 APPROVED REQUIREMENTS BASELINE | Baseline normatif FR-001–FR-003, BP-001, UC-001, WF-001, business/system rules, status kanonis |
| WTR-KMH-001 | v1.1, diterima dan ditutup sebagai spesifikasi | Definisi 16 status, workflow, TRQ, guard transaksi |
| P65-RB.01 | Diterima internal — PASS WITH LIMITATIONS | Baseline implementasi PHP Native/PDO modular monolith; gap implementasi yang masih terbuka |
| DATA-KMH-056 / DDL | v1.0 candidate yang dapat ditemukan; bukan bukti v1.1 | Referensi konseptual kandidat tabel; tidak diperlakukan sebagai skema final |
| AUTH-KMH-064 | v1.2 additive hardening candidate | Referensi IAM; izin dan assignment aktual tetap perlu diverifikasi pada source/database baseline |

**Aturan versi:** P65-RB.01 menyebut Database Master v1.1 sebagai referensi target desain sementara. File v1.1 tersebut tidak berhasil dipulihkan pada pemeriksaan artefak saat P65-RB.02 disusun. Karena itu, rincian tabel dari DDL v1.0 hanya dicatat sebagai kandidat dan tidak boleh dipromosikan menjadi kontrak fisik final. Sebelum coding/migration, source Pekerjaan 64 v1.2, Paket Pekerjaan 65 v1.1, dan Database Master v1.1 harus dipulihkan dan dicocokkan dengan manifest/checksum.

## 3. Traceability kebutuhan
| Requirement | Pernyataan baseline | Konsekuensi implementasi WF-001 |
|---|---|---|
| FR-001 | Kelola profil/data mahasiswa | Create/update hanya oleh principal yang berwenang; setiap perubahan tercatat dan scope diterapkan |
| FR-002 | Validasi identitas dan status mahasiswa | Validasi identifier, format, kelengkapan, dan keunikan sebelum simpan; uniqueness scope tidak boleh ditebak |
| FR-003 | Cari dan telusuri data mahasiswa | Semua hasil pencarian wajib dibatasi data scope principal |
| BP-001 | Pengelolaan Data Mahasiswa | Mencakup permintaan tambah/koreksi/status data, verifikasi, review, dan penutupan |
| UC-001 | Use case domain BP-001 | Implementasi harus mendukung aktor, trigger, prasyarat, alur utama/alternatif, dan pascakondisi UC-001 |
| BR-DAT-001 | Validitas data | Validasi authoritative dilakukan di server |
| BR-DAT-002 | Keunikan identitas — CONDITIONAL | Tidak mengaktifkan unique constraint bisnis sampai identifier resmi dan ruang lingkup unik dikonfirmasi |
| BR-DAT-003 | Sumber data — CONDITIONAL | Simpan provenance saat sumber tersedia; jangan mengklaim integrasi akademik otomatis |
| BR-DAT-004 | Koreksi data | Nilai sebelumnya, pelaku, waktu, alasan, dan versi harus dapat ditelusuri |
| BR-DAT-005 | Minimisasi data | Hanya atribut yang diperlukan untuk tujuan BP-001 |
| BR-DAT-006 | Klasifikasi data — CONDITIONAL | Default akses konservatif sampai klasifikasi final disahkan |
| BR-DAT-007 | Retensi — PENDING INSTITUTIONAL | Tidak membuat durasi retensi/pemusnahan sendiri |
| BR-DAT-008 | Konsistensi relasi | Referensi fakultas/prodi/periode tidak boleh yatim atau diakses di luar scope |
| BR-GOV-002 | Kewenangan formal — PENDING INSTITUTIONAL | Approval/rejection formal ditahan jika mandat tidak dapat diverifikasi |
| BR-GOV-003 | Separation of Duties | Pengaju tidak boleh memverifikasi atau menyetujui pengajuannya sendiri |
| BR-GOV-004/005 | Least privilege dan assignment | Akses harus berdasarkan permission, scope, assignment, dan masa berlaku |

## 4. Aktor dan batas otorisasi
Aktor berikut adalah aktor konseptual SRS, bukan pengesahan struktur jabatan atau mandat aktual:
- ACT-011 Mahasiswa: membuat permintaan perubahan pada data dirinya sendiri; tidak boleh mengubah data akademik resmi secara langsung.
- ACT-005 Operator Kemahasiswaan: menangani permintaan hanya dalam scope/assignment aktif yang dapat dibuktikan.
- ACT-002 Admin Universitas: dapat melakukan tugas administratif hanya jika permission dan scope aktual telah dikonfigurasi serta diverifikasi.

**Tidak ada hak yang diberikan hanya karena nama role.** Kode permission untuk aksi WF-001 harus diambil dari katalog permission dan assignment yang benar-benar ada pada baseline aplikasi. Jika permission, scope, assignment, delegasi, atau kewenangan tidak dapat diverifikasi, aksi ditolak (default deny) atau transaksi ditahan ON_HOLD sesuai konteks. Jangan membuat permission aktif baru berdasarkan label usulan pada dokumen ini.

### 4.1 Matriks aksi
| Aksi | Mahasiswa | Operator | Admin Universitas |
|---|---|---|---|
| Melihat data diri | Hanya S-SELF bila akun terhubung dan sah | Hanya scope/assignment aktif | Hanya bila permission dan scope terbukti |
| Membuat permintaan koreksi data diri | Diizinkan sebagai pengajuan, bukan perubahan data resmi | Dapat membantu sesuai assignment | Dapat membantu sesuai assignment |
| Memverifikasi identitas/sumber | Tidak boleh untuk pengajuan sendiri | Hanya jika ditugaskan dan sumber valid tersedia | Hanya jika otoritas verifikasi terbukti |
| Meninjau perubahan | Tidak boleh atas pengajuan sendiri | Sesuai assignment dan SoD | Sesuai assignment dan SoD |
| Menyetujui perubahan status akademik resmi | Tidak | Tidak otomatis; default deny | Hanya jika mandat formal terverifikasi; selain itu ON_HOLD |
| Mencari data | Hanya scope yang sah | Scope tugas | Scope yang sah; tidak otomatis seluruh data |
| Menutup transaksi | Tidak | Hanya jika diberi permission dan syarat selesai | Hanya jika diberi permission dan syarat selesai |

## 5. Definisi alur WF-001
Alur normatif SRS:
DRAFT → SUBMITTED → UNDER_VERIFICATION → (REVISION_REQUIRED → RESUBMITTED) → UNDER_REVIEW → (PENDING_APPROVAL → APPROVED | REJECTED) atau COMPLETED → CLOSED.

Interpretasi implementasi:
1. DRAFT: permintaan disusun; belum ada perubahan resmi pada master data.
2. SUBMITTED: pemohon mengirim permintaan eksplisit. Simpan snapshot permintaan dan identitas principal.
3. UNDER_VERIFICATION: verifikator yang sah memeriksa identitas, kelengkapan, bukti, sumber, dan scope.
4. REVISION_REQUIRED: data/bukti tidak cukup; alasan dan daftar kekurangan wajib diberikan.
5. RESUBMITTED: pemohon mengirim versi perbaikan; versi sebelumnya tetap tersimpan.
6. UNDER_REVIEW: pemeriksaan substantif oleh reviewer berbeda dari pengaju, sesuai assignment dan scope.
7. PENDING_APPROVAL: hanya digunakan bila ada keputusan formal yang diwajibkan dan approver dengan mandat aktif dapat diverifikasi.
8. APPROVED / REJECTED: hanya oleh approver berwenang yang dapat dibuktikan. Tidak ada approval implisit.
9. COMPLETED: perubahan yang diperbolehkan telah diterapkan atau permintaan selesai tanpa approval formal tambahan. Data resmi hanya berubah setelah bukti dan otoritas verifikasi yang dipersyaratkan terpenuhi.
10. CLOSED: pemeriksaan administratif selesai; tidak ada perubahan normal setelah penutupan.
11. ON_HOLD: status penahanan ketika sumber resmi, kewenangan, assignment, kebijakan, atau prasyarat penting belum tersedia. Catat alasan dan prasyarat pelepasan.

### 5.1 Aturan percabangan wajib
- Jika kewenangan formal untuk mengubah status akademik tidak dapat dibuktikan, jangan masuk ke APPROVED; gunakan ON_HOLD.
- Jika perubahan hanya menyentuh atribut profil yang dapat diperbarui oleh pemilik data dan tidak memerlukan approval formal, alur dapat menuju COMPLETED setelah verifikasi yang ditentukan.
- Klaim pemohon bukan bukti sumber akademik/identitas resmi.
- Status akademik resmi tidak boleh diturunkan dari permintaan pengguna, nilai dropdown, atau role pengguna.
- REJECTED memerlukan dasar, alasan, aktor berwenang, dan audit. Jika aktor penolak tidak terbukti berwenang, penolakan tidak boleh dilakukan.
- Pengajuan ulang setelah REJECTED, CLOSED, atau CANCELLED bukan reopen diam-diam; gunakan transaksi baru sesuai aturan institusi.

## 6. Guard dan invariants
Setiap transisi wajib memeriksa:
1. Principal authenticated dan session valid.
2. Permission eksplisit aktif untuk aksi dan objek.
3. Scope objek sesuai S-SELF/S-ASSIGN/S-FAK/S-UNIV yang benar-benar diberikan; scope tidak diturunkan dari input pengguna.
4. Assignment aktif, penerima benar, periode berlaku, tidak dicabut, dan mencakup BP-001.
5. SoD: actor pengaju tidak boleh menjadi verifikator/reviewer/approver untuk transaksi yang sama.
6. Data version/row version cocok; perubahan bersamaan ditolak sebagai conflict.
7. Alasan wajib untuk revision, hold, reject, correction, dan keputusan substantif.
8. Sumber/provenance dan bukti verifikasi tersedia untuk perubahan atribut resmi.
9. Status transition diizinkan oleh state machine WF-001, bukan hanya daftar status global.
10. Audit dan workflow history dapat ditulis secara atomik bersama perubahan domain.

Invariant data:
- Tidak ada hard delete pada identitas, status, atau riwayat akademik dalam alur normal.
- Nilai lama tidak ditimpa tanpa jejak perubahan.
- Identifier resmi tidak diasumsikan unik global sebelum issuer dan uniqueness scope disahkan.
- Tidak boleh ada update lintas mahasiswa hanya dengan mengganti ID pada request.
- Foreign/reference IDs harus divalidasi terhadap data master yang ada dan scope-nya.
- Field yang belum memiliki sumber/owner/aturan resmi tetap read-only, pending, atau tidak tersedia untuk perubahan.

## 7. Pemetaan data kandidat dan batas fisik
Pemetaan berikut berasal dari DDL candidate v1.0 yang dapat diperiksa. Ini bukan konfirmasi bahwa tabel tersebut identik dengan Database Master v1.1 yang disebut P65-RB.01.

| Konsep | Tabel kandidat | Penggunaan WF-001 | Status pemetaan |
|---|---|---|---|
| Identitas mahasiswa | mahasiswa_identitas | identifier_resmi, sumber_identitas, verified_at | CANDIDATE — perlu cocokkan v1.1 |
| Profil mahasiswa | mahasiswa_profil | nama_tampil, email, telepon, alamat_ringkas, updated_by_user_id | CANDIDATE — perlu cocokkan v1.1 |
| Status akademik | mahasiswa_status_akademik | status_akademik, tanggal_efektif, sumber_status, verified_at | CANDIDATE — kewenangan status masih pending |
| Riwayat akademik | mahasiswa_riwayat_akademik | jenis_peristiwa, tanggal_peristiwa, referensi sumber, relasi akademik | CANDIDATE — perlu cocokkan v1.1 |
| Referensi fakultas | ref_fakultas | referensi fakultas | CANDIDATE |
| Referensi program studi | ref_program_studi | relasi fakultas/prodi | CANDIDATE |
| Referensi periode akademik | ref_periode_akademik | periode efektif | CANDIDATE |
| Principal pengguna | iam_pengguna | actor/user reference | CANDIDATE |
| Penugasan role | iam_penugasan_peran | role, masa berlaku, pemberi assignment | CANDIDATE |
| Scope data | iam_cakupan_data | pembatasan data | CANDIDATE |
| Riwayat workflow | workflow_riwayat_status | from/to status dan jejak transisi | contract-level; kolom fisik wajib cocokkan v1.1 |
| Keputusan workflow | workflow_keputusan | keputusan dan alasan | contract-level; kolom fisik wajib cocokkan v1.1 |
| Audit keamanan | security_audit_log | actor, action, target, waktu, konteks aman | contract-level; kolom fisik wajib cocokkan v1.1 |

**Larangan:** jangan membuat migration atau query produksi berdasarkan tabel kandidat ini sebelum Database Master v1.1 dan source P64/P65 berhasil dipulihkan, checksum diverifikasi, dan mapping fisik direkonsiliasi.

## 8. Kontrak layanan aplikasi
Implementasi nanti harus menyediakan komponen terpisah dengan tanggung jawab berikut:
- StudentDataRequestService: create draft, submit, resubmit, cancel, and close request.
- StudentDataVerificationService: validate required fields, evidence, source, identity, and references.
- StudentDataReviewService: perform independent review and record outcome.
- StudentDataDecisionService: apply approval/rejection only when formal authority is configured and verified; otherwise fail closed.
- StudentDataRepository: scoped reads and writes through PDO prepared statements.
- WorkflowTransitionGuard: validates WF-001 transition, assignment, scope, SoD, version, and required reason.
- WorkflowAuditWriter: append transition, decision, and security audit records.
- StudentDataSearchService: enforce scope before query and pagination; no post-filter-only authorization.

All service methods must receive a server-derived principal/context. They must not trust actor ID, scope, role, status, or approver supplied in request payload.

## 9. Atomic transaction and reliability contract
For any mutation that changes master data:
1. Begin database transaction.
2. Re-read target row and version under appropriate lock/optimistic concurrency guard.
3. Revalidate principal, permission, scope, assignment, SoD, and current state.
4. Validate payload and source provenance.
5. Persist versioned domain change and/or history.
6. Persist workflow transition and decision where applicable.
7. Persist security audit event.
8. Commit only if all required writes succeed; otherwise rollback all.
9. Return success only after commit is confirmed.

Idempotency:
- A repeated submission with the same idempotency key and same actor/request returns the original result without duplicate transaction.
- Reuse of a key with different payload is rejected as conflict.
- Duplicate protection must not invent business uniqueness rules for student identifiers.

Concurrency:
- Stale version or concurrent decision produces a conflict response and requires refresh/review.
- Only one final decision may be recorded for a given state/version.
- A retry after timeout is safe only when idempotency is enforced and transaction outcome can be determined.

## 10. Error and hold contract
| Condition | Required outcome |
|---|---|
| Unauthenticated | Reject; no protected data returned |
| Missing permission/scope/assignment | Deny by default; safe error and security audit |
| Unverified official source | Remain UNDER_VERIFICATION or ON_HOLD; do not mutate official data |
| Unknown authority for status change | ON_HOLD with reason/prerequisite; no guessed approver |
| Missing required field | Validation error; preserve safe draft |
| Invalid or out-of-scope reference | Reject without leaking protected object existence |
| Duplicate identifier where scope policy unknown | Flag for review; do not enforce invented global uniqueness |
| Duplicate request/idempotency replay | Return prior result or conflict according to key/payload match |
| Stale version/concurrent write | Conflict; no overwrite |
| Audit/workflow persistence failure | Roll back domain mutation |
| DB timeout/connection loss | No success claim; safe retry only after outcome/idempotency check |

## 11. WF-001 implementation test catalogue
All cases below are **NOT EXECUTED**. They are acceptance scenarios for future code/runtime tests.

| Test ID | Scenario | Expected result |
|---|---|---|
| WF001-T01 | Mahasiswa creates draft for own profile correction | Draft saved; no official master-data mutation |
| WF001-T02 | Student submits request with required data complete | DRAFT → SUBMITTED; submission snapshot recorded |
| WF001-T03 | Missing required identity field | Validation fails; state unchanged |
| WF001-T04 | Identifier format invalid | Server rejects; no persistence of official change |
| WF001-T05 | Attempt to update another student's record | Denied; no data disclosure |
| WF001-T06 | Operator without active assignment | Denied by default |
| WF001-T07 | Operator with active assignment and matching scope | Permitted only for configured actions |
| WF001-T08 | Applicant attempts self-verification | Denied by SoD guard |
| WF001-T09 | Verifier finds incomplete evidence | UNDER_VERIFICATION → REVISION_REQUIRED with reason |
| WF001-T10 | Applicant resubmits corrected version | REVISION_REQUIRED → RESUBMITTED; prior version preserved |
| WF001-T11 | Resubmitted request re-enters verification | RESUBMITTED → UNDER_VERIFICATION |
| WF001-T12 | Valid evidence and authorized reviewer | Transition to UNDER_REVIEW; review event recorded |
| WF001-T13 | Approval required but no verified approver assignment | ON_HOLD; no APPROVED transition |
| WF001-T14 | Non-formal profile update completes after verification | COMPLETED only if process policy permits |
| WF001-T15 | Attempt to set official academic status from user input only | Denied/ON_HOLD; status unchanged |
| WF001-T16 | Correction updates master data | Previous value, new value, actor, time, reason, source, and version traceable |
| WF001-T17 | Same idempotency key and same payload retried | No duplicate request or transition |
| WF001-T18 | Same idempotency key with different payload | Conflict; no overwrite |
| WF001-T19 | Two actors update same version concurrently | Second mutation conflicts; no lost update |
| WF001-T20 | Audit write fails during domain update | Entire transaction rolls back |
| WF001-T21 | Search with limited scope | Results restricted before pagination/count |
| WF001-T22 | Search with no matching scope | No protected record metadata leaked |
| WF001-T23 | Unauthorized rejection attempt | Denied; state remains unchanged |
| WF001-T24 | Close completed request | COMPLETED → CLOSED only with close permission and prerequisites |
| WF001-T25 | Attempt normal update after CLOSED | Denied; correction requires controlled new transaction |
| WF001-T26 | Official source integration unavailable | No false synchronization success; request remains pending/ON_HOLD |
| WF001-T27 | Foreign key/reference to nonexistent prodi/fakultas | Reject; no orphan relation |
| WF001-T28 | Retention/purge request without approved retention rule | No purge; escalate/hold pending institutional policy |

## 12. Acceptance criteria P65-RB.02
| ID | Kriteria | Hasil pemeriksaan dokumen |
|---|---|---|
| AC-01 | Work item dibatasi pada BP-001/WF-001 | PASS |
| AC-02 | FR-001–FR-003 ditelusurkan | PASS |
| AC-03 | Workflow status dan percabangan bersyarat jelas | PASS |
| AC-04 | Default-deny dan authority guard ditegaskan | PASS |
| AC-05 | Scope, assignment, dan SoD ditentukan | PASS |
| AC-06 | Tidak mengasumsikan jabatan/kewenangan institusi | PASS |
| AC-07 | Mapping data kandidat dibedakan dari skema final | PASS |
| AC-08 | Tidak mempromosikan DDL v1.0 menjadi Database Master v1.1 | PASS |
| AC-09 | Riwayat, provenance, dan koreksi terlindungi | PASS |
| AC-10 | Idempotensi dan konkurensi ditentukan | PASS |
| AC-11 | Kegagalan transaksi dan audit bersifat fail-closed | PASS |
| AC-12 | 28 skenario uji dapat diverifikasi dan tidak diklaim dieksekusi | PASS |
| AC-13 | Batas implementasi/runtime dinyatakan jelas | PASS |
| AC-14 | Kebutuhan pemulihan source P64/P65 dan DB Master v1.1 dicatat sebagai gate coding | PASS |
| AC-15 | Tidak ada perubahan database/produksi atau klaim deployment | PASS |

**Hasil inspeksi dokumen:** 15/15 kriteria kontrak implementasi terpenuhi.

## 13. Gate sebelum implementasi kode
Coding WF-001 belum boleh diintegrasikan ke aplikasi aktif sampai:
1. Source Pekerjaan 64 v1.2 dipulihkan dan diverifikasi terhadap manifest/checksum.
2. Paket Pekerjaan 65 v1.1 dipulihkan dan dibandingkan dengan source P64.
3. Database Master v1.1 dipulihkan; tabel/kolom/FK aktual dicocokkan dengan mapping kandidat di Bab 7.
4. Permission catalog, assignment, scope, dan otoritas perubahan data mahasiswa ditautkan ke bukti baseline yang sah.
5. Lingkungan MySQL/MariaDB lokal/staging yang diizinkan tersedia untuk pengujian; tidak menjalankan migration terhadap produksi.
6. Tidak ada klaim integrasi eksternal akademik sebelum endpoint, kontrak, akses, dan pemilik sumber dikonfirmasi.

## 14. Temuan terbuka dan disposition
| Finding | Kondisi | Disposition |
|---|---|---|
| P65-RB02-F01 | Source P64/P65 tidak tersedia pada repository yang sedang digunakan untuk CMS; file harus dipulihkan dari arsip kerja yang tervalidasi | OPEN — gate sebelum code integration |
| P65-RB02-F02 | Database Master v1.1 disebut pada P65-RB.01 tetapi tidak ditemukan untuk dibaca ulang pada lokasi aktif | OPEN — mapping fisik belum final |
| P65-RB02-F03 | Identifier resmi dan uniqueness scope belum disahkan | CONDITIONAL — tidak mengaktifkan unique rule |
| P65-RB02-F04 | Pemilik sumber akademik dan otoritas perubahan status belum dibuktikan | PENDING INSTITUTIONAL — default deny/ON_HOLD |
| P65-RB02-F05 | Runtime MySQL/PDO dan hosting belum diuji | NOT EXECUTED — tidak ada klaim runtime PASS |

Temuan di atas tidak menggagalkan penerimaan **dokumen kontrak**; seluruhnya merupakan gate eksplisit sebelum implementasi kode dan penutupan Pekerjaan 65 induk.

## 15. Final acceptance record
**Internal Product Owner decision:** ACCEPTED  
**Work ID:** P65-RB.02  
**Status:** CLOSED — Kontrak implementasi WF-001/BP-001 selesai diperiksa dan ditetapkan.  
**Acceptance basis:** AC-01–AC-15 PASS by document inspection.  
**Test execution:** 28 skenario dirumuskan; seluruhnya NOT EXECUTED.  
**Code integration:** NOT EXECUTED — source P64/P65 belum tersedia dalam repository aktif.  
**Database runtime:** NOT EXECUTED — tidak ada klaim koneksi MySQL/MariaDB.  
**Parent Work 65:** TETAP TERBUKA.  
**Next work:** Tidak dimulai pada siklus ini. Work ID baru hanya ditetapkan setelah pemulihan source baseline dan review dependensi.  
**Reopen rule:** P65-RB.02 hanya dibuka kembali jika ada cacat terbukti pada kontrak ini atau approved Change Request.
