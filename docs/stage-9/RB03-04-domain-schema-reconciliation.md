# RB03-04 — Rekonsiliasi Model Domain dan Skema Database

Work ID: P65-RB.03-04
Parent: P65-RB.03 (IN PROGRESS)
Tanggal: 24 Desember 2026
Versi: 1.0
Status: ACCEPTED / CLOSED — rekonsiliasi desain, bukan persetujuan DDL untuk eksekusi
Provenance: DERIVED_FROM_ACCEPTED_SPEC + VERIFIED_LIBRARY_ARTIFACTS. Dokumen ini bukan Database Master v1.1.

## 1. Tujuan dan batas
Merekonsiliasi domain SIMKAMA, kontrak BP-001/WF-001, kandidat DATA-KMH-056, paket konsolidasi database v1.0, dan database_lengkap.sql legacy. Hasilnya adalah keputusan baseline desain, crosswalk domain-ke-tabel, daftar gap fisik, dan prasyarat implementasi.

Tidak termasuk: pemulihan source P64/P65, pembuatan DDL baru, migration, seed, perubahan data, koneksi ke database, pengujian engine, integrasi, atau deployment.

## 2. Artefak sumber yang diperiksa
| Sumber | Bukti dan identitas | Status / penggunaan |
|---|---|---|
| P65-RB.01 baseline audit | GitHub docs/stage-9/P65-RB-01-baseline-reconciliation.md; Dropbox Paper id:bGi8Yah1SZ0AAAAAAAAADQ | Menetapkan DB Master v1.1 sebagai referensi target sementara dan database_lengkap.sql sebagai legacy; DB Master v1.1 tidak tersedia untuk read-back saat RB03-04 |
| P65-RB.02 WF-001/BP-001 contract | GitHub docs/stage-9/P65-RB-02-wf-001-implementation-contract.md; blob 00256c0c0c59ff330dfd317531959e3ec4af4bf2 | Kandidat pemetaan Bab 7; 15/15 kontrak diterima, bukan skema final |
| DATA-KMH-056 v1.0 DDL | Library file TAHAP7_7-6_DATA-KMH-056_v1.0_DDL_MYSQL_MARIADB.sql; 773 baris, 41,721 bytes | Kandidat executable desain; tidak ada runtime engine verification |
| DATA-KMH-056 v1.0 migration spec | Library file TAHAP7_7-6_DATA-KMH-056_v1.0_MIGRATION_SPEC.md; 50 baris | Aturan DDL, migration, rollback, retention, hosting |
| DATA-KMH-056 v1.1 static audit addendum | Library file TAHAP7_7-6_DATA-KMH-056_v1.1_STATIC_AUDIT_ADDENDUM.docx; 2 halaman | Audit struktural atas DDL kandidat; bukan bukti file DDL v1.1 terpisah |
| Consolidated DB v1.0 | Library file DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql; 826 baris, 44,732 bytes | Paket desain yang menambahkan AUTH-KMH-064 v1.2 pada DATA-KMH-056 v1.0; bukan live dump |
| Legacy DB | Library file database_lengkap.sql; 234 baris, 11,417 bytes | Referensi kompatibilitas/migrasi saja; bukan target schema |

Catatan provenance: penelusuran Library menemukan DDL DATA-KMH-056 v1.0, audit addendum v1.1, dan consolidated DB v1.0. File bernama DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql yang disebut P65-RB.01 belum ditemukan untuk dibaca ulang. Jangan menyamakan addendum audit v1.1 dengan file SQL Database Master v1.1.

## 3. Hasil inventaris struktural
| Artefak | Tabel | Kolom | FK | Indeks eksplisit | Engine / catatan |
|---|---:|---:|---:|---:|---|
| DATA-KMH-056 v1.0 DDL | 54 | 402 | 52 | 86 | 54/54 menyatakan InnoDB; parser statis |
| Consolidated DB v1.0 | 56 | 415 | 53 | 86 | Menambahkan iam_auth_login_attempt dan iam_auth_session; FK tambahan berada inline pada iam_auth_session |
| database_lengkap.sql | 10 | 104 | Tidak dinyatakan dalam format ADD CONSTRAINT yang terdeteksi | Tidak terdeteksi CREATE INDEX eksplisit | 6 pernyataan INSERT; seed akun contoh ada |

Audit addendum DATA-KMH-056 v1.1 mencatat 54 tabel, 402 kolom, 52 FK, 86 indeks eksplisit, seluruh tabel InnoDB, dan nol temuan struktural. Addendum juga menyatakan pemeriksaan tersebut tidak menggantikan eksekusi MySQL/MariaDB. Checksum DDL yang dicatat addendum adalah 4cb6c1dd92616e728225f9c217d39bf3ba8021d771726950586ca1c12bb48884; nilai ini diperlakukan sebagai checksum tercatat pada addendum, bukan hasil hitung ulang RB03-04.

Perbandingan statis menunjukkan consolidated v1.0 mempertahankan 54 tabel inti, menambah dua tabel autentikasi, 13 kolom, dan satu FK inline. Tidak ada tabel inti yang hilang. Tidak ada perubahan yang dijalankan pada file sumber.

## 4. Keputusan baseline desain
1. DATA-KMH-056 v1.0 adalah kandidat struktur domain yang paling rinci dan dapat dibaca ulang dalam arsip aktif.
2. Consolidated DB v1.0 adalah paket desain konsolidasi kandidat yang menambahkan dua tabel hardening autentikasi; ia bukan live dump dan belum menjadi schema runtime terverifikasi.
3. DATA-KMH-056 v1.1 static audit addendum hanya bukti audit struktural terhadap DDL kandidat; tidak membuktikan tersedianya SQL Database Master v1.1.
4. database_lengkap.sql tetap baseline legacy terpisah. Tidak digabung, tidak dipromosikan, dan tidak dipakai sebagai pengganti consolidated schema.
5. Sampai file Database Master v1.1 dan manifest aslinya dipulihkan atau ada keputusan change-control yang menyatakan baseline penggantinya, schema final untuk integrasi Pekerjaan 65 berstatus NOT FROZEN.
6. Tidak ada DDL, migration, query, seed, atau data produksi yang dibuat/dijalankan oleh RB03-04.

## 5. Crosswalk domain ke tabel kandidat
| Domain / kapabilitas | Tabel kandidat DATA-KMH-056 / consolidated | Legacy terkait | Hasil rekonsiliasi |
|---|---|---|---|
| Identitas dan profil mahasiswa | mahasiswa_identitas, mahasiswa_profil, mahasiswa_status_akademik, mahasiswa_riwayat_akademik | users, mahasiswa_profil | Parsial; struktur identitas dan akun dipisah pada target; legacy menyatukan NIM/NIP, akun, dan role |
| Referensi akademik | ref_fakultas, ref_program_studi, ref_periode_akademik | fakultas, prodi | Konsep sepadan, tetapi nama, tipe, referensi, dan key berbeda; bukan rename otomatis |
| IAM dan RBAC | iam_pengguna, iam_peran, iam_permission, iam_role_permission, iam_penugasan_peran, iam_cakupan_data, iam_delegasi | users.role | Tidak kompatibel langsung; target memisahkan principal, role, permission, assignment, scope, dan delegation |
| Organisasi mahasiswa | ormawa_organisasi, ormawa_ukm, ormawa_kepengurusan, ormawa_keanggotaan, ormawa_program_kerja | organisasi, pembina_organisasi, anggota_organisasi | Parsial; periode dan dasar penetapan pada target perlu rekonsiliasi record legacy |
| Kegiatan mahasiswa | kegiatan_mahasiswa, kegiatan_partisipasi | kegiatan | Tidak satu-ke-satu; legacy menyatukan alur approval/LPJ di satu tabel, target memisahkan event dan partisipasi |
| Beasiswa | beasiswa_program, beasiswa_pengajuan, beasiswa_evaluasi, beasiswa_penetapan | Tidak ada | Domain target baru; perlu aturan program, eligibility, evaluator, keputusan dan dasar kewenangan |
| Prestasi | mahasiswa_prestasi | prestasi | Parsial; status, verifikasi, bukti dokumen, dan relasi organisasi perlu mapping per kolom |
| Pendanaan organisasi | pendanaan_proposal, pendanaan_penilaian, pendanaan_penyaluran, pendanaan_lpj | Tidak ada | Domain target baru; memerlukan kebijakan keuangan, reviewer, dan rekonsiliasi transaksi |
| Pembinaan dan layanan | pembinaan_catatan, layanan_konsultasi, layanan_kesejahteraan | Tidak ada | Domain target baru; klasifikasi privasi dan akses perlu dikunci |
| Pengaduan, aspirasi, kasus | kemahasiswaan_pengaduan, kemahasiswaan_aspirasi, kemahasiswaan_kasus, kemahasiswaan_tindak_lanjut_kasus | Tidak ada | Domain target baru; anonimitas, kerahasiaan, akses kasus dan retensi perlu kebijakan |
| Kompetensi dan mobilitas | kompetensi_program, kompetensi_keikutsertaan, mobilitas_mahasiswa, ref_institusi_mitra | Tidak ada | Domain target baru; sumber verifikasi dan mitra resmi belum dikonfirmasi |
| Alumni dan tracer | alumni, tracer_respons | Tidak ada | Domain target baru; consent, privasi, dan retensi perlu keputusan |
| CMS / informasi publik | konten_informasi | pengaturan_beranda | Parsial; konten_informasi tidak otomatis mencakup semua tipe CMS-001/002 seperti navigasi, FAQ, halaman, banner, dan versi publikasi |
| Dokumen dan media | dokumen_lampiran | foto/logo/file_proposal/file_lpj/file_bukti sebagai path | Perubahan model signifikan; storage_key dan klasifikasi target perlu migrasi terkontrol, bukan salin path |
| Notifikasi | sistem_notifikasi | Tidak ada | Domain target baru; kanal, template, payload minimal dan status pengiriman perlu kebijakan |
| Workflow dan audit | workflow_tugas, workflow_keputusan, workflow_riwayat_status, security_audit_log | Status kolom pada prestasi/kegiatan | Target menyediakan jejak generik; relasi object_type/object_id bersifat polimorfik dan perlu allowlist/service guard |
| Evaluasi, indikator, integrasi | evaluasi_layanan, pelaporan_indikator, system_reference_config, integration_exchange_log | pengaturan_beranda (tidak setara) | Target domain baru; formula, sumber, endpoint, pemilik dan retensi belum dibuktikan |

## 6. Rekonsiliasi kandidat WF-001/BP-001
Seluruh 13 nama tabel kandidat pada P65-RB.02 ditemukan di DDL DATA-KMH-056 v1.0:
- mahasiswa_identitas
- mahasiswa_profil
- mahasiswa_status_akademik
- mahasiswa_riwayat_akademik
- ref_fakultas
- ref_program_studi
- ref_periode_akademik
- iam_pengguna
- iam_penugasan_peran
- iam_cakupan_data
- workflow_riwayat_status
- workflow_keputusan
- security_audit_log

Kolom yang dicantumkan pada kontrak untuk identitas, profil, status akademik, riwayat, IAM assignment, scope, workflow dan audit ditemukan pada kandidat fisik untuk nama kolom inti yang dinyatakan. Namun hasil ini hanya konsistensi terhadap DDL DATA-KMH-056 v1.0, bukan konfirmasi Database Master v1.1.

Temuan mapping yang harus ditutup sebelum kode WF-001:
1. mahasiswa_riwayat_akademik.periode_id ada, tetapi tidak ditemukan FK ke ref_periode_akademik.
2. iam_penugasan_peran.assigned_by_user_id ada, tetapi tidak ditemukan FK ke iam_pengguna.
3. mahasiswa_profil.updated_by_user_id ada, tetapi tidak ditemukan FK ke iam_pengguna.
4. workflow_tugas.assigned_user_id, assigned_role_id, created_by_user_id; workflow_keputusan.decision_by_user_id; dan workflow_riwayat_status.changed_by_user_id tidak memiliki FK eksplisit ke IAM.
5. workflow memakai object_type/object_id polimorfik; iam_cakupan_data memakai scope_ref_type/scope_ref_id. Keberadaan target harus dijamin oleh allowlist dan service-layer validation.
6. iam_pengguna.username NOT NULL tetapi belum memiliki UNIQUE constraint pada DDL ini. Email juga belum unik. Login tidak boleh diaktifkan dengan asumsi uniqueness sebelum aturan issuer, normalisasi, collation, lifecycle, dan scope diputuskan.
7. Business UNIQUE dan CHECK candidates memang tidak diterbitkan karena statusnya conditional pada artefak desain sumber. Jangan menambahkannya dengan tebakan.
8. iam_penugasan_peran, iam_permission, scope, dan SoD harus dipadankan dengan katalog permission/assignment yang sah; tidak ada data role/permission seed resmi.

Disposition: WF-001/BP-001 tetap NOT IMPLEMENTED. Tabel kandidat tersedia, tetapi kontrak fisik dan otoritas belum cukup untuk repository, query mutasi, atau migration.

## 7. Risiko khusus legacy
database_lengkap.sql berisi 10 tabel dan 104 kolom terdeteksi. Ia memiliki enam statement INSERT yang menanam akun contoh dan role ENUM (super_admin, pimpinan, operator, pembina, pengurus, mahasiswa) serta data contoh lain. Kredensial seed tidak boleh dipakai atau dipromosikan. File ini tidak boleh diimpor ke target, dan tidak boleh dijadikan sumber otoritas role/akun.

Perbandingan nama menunjukkan hanya mahasiswa_profil yang sama persis; tabel lainnya berbeda nama dan/atau tanggung jawab. Kesamaan nama satu tabel tidak membuktikan kompatibilitas kolom, key, atau data. Legacy crosswalk di atas adalah pemetaan konseptual, bukan instruksi ETL. Tidak ada pemindahan data yang diotorisasi.

## 8. Register finding dan keputusan yang belum boleh diasumsikan
| Finding ID | Temuan | Risiko | Perlakuan |
|---|---|---|---|
| RB03-04-F01 | Database Master v1.1 dan manifest asli belum dapat dibaca ulang | Baseline target resmi belum dapat dibuktikan | OPEN — gate sebelum schema freeze |
| RB03-04-F02 | Runtime MySQL/MariaDB belum dijalankan; pdo_mysql tidak tersedia di runtime audit terdahulu | Sintaks, engine, FK, JSON, collation, privilege belum runtime-verified | OPEN — gate sebelum integrasi |
| RB03-04-F03 | FK periode dan sejumlah actor-reference tidak lengkap pada DDL kandidat | Orphan reference / actor traceability | OPEN — review desain terkontrol, jangan tambahkan FK tanpa keputusan |
| RB03-04-F04 | Relasi polimorfik workflow, scope, dokumen dan kasus | FK tidak dapat menjamin target/ownership | OPEN — allowlist, target validation, scope guard, audit wajib di service |
| RB03-04-F05 | Username/email uniqueness dan business keys belum diputuskan | Login ambigu / duplikasi identitas bisnis | OPEN — kebijakan issuer, scope, normalisasi, collation wajib ditetapkan |
| RB03-04-F06 | Otoritas status akademik, role assignment, keputusan beasiswa/pendanaan, dan data master institusi belum diverifikasi | Eskalasi kewenangan atau perubahan data tidak sah | PENDING INSTITUTIONAL — default deny; master data configurable/verification state |
| RB03-04-F07 | Legacy dan target schema tidak ekuivalen | Migrasi kehilangan makna atau salah relasi | OPEN — mapping ETL dan data profiling terpisah diperlukan |
| RB03-04-F08 | CMS-001/002 memiliki content types lebih rinci dari satu tabel konten informasi | Gap CMS persistence | OPEN — model konten rinci sebelum CRUD CMS |

## 9. Keputusan desain dan larangan
- Kandidat struktur yang dipakai untuk desain lanjutan adalah DATA-KMH-056 v1.0 / consolidated DB v1.0, dengan status CANDIDATE — NOT FROZEN.
- Database Master v1.1 tetap harus dipulihkan dan dibandingkan; bila tidak tersedia, penggantian baseline hanya melalui Change Request yang mencatat alasan, dampak, dan persetujuan internal yang sesuai.
- database_lengkap.sql hanya legacy; jangan merge, rename, atau import sebagai schema baru.
- Tidak ada seed user, role, permission, fakultas, prodi, periode, organisasi, atau data resmi yang boleh dibuat dari contoh/tebakan.
- Jangan implementasikan login sampai uniqueness, credential lifecycle, status akun, recovery, session, dan audit policy dikonfirmasi.
- Jangan implementasikan mutasi status akademik, keputusan, pendanaan, atau beasiswa sebelum pemilik data dan otoritas diverifikasi.
- Tidak ada SQL yang dijalankan, tidak ada schema dibuat, tidak ada data dibaca dari produksi, dan tidak ada deployment.

## 10. Acceptance criteria RB03-04
| ID | Kriteria | Hasil |
|---|---|---|
| AC01 | Seluruh artefak database yang tersedia dan relevan ditelusuri | PASS |
| AC02 | Database Master v1.1 dibedakan dari DDL v1.0 dan audit addendum v1.1 | PASS |
| AC03 | Inventaris tabel/kolom/FK/index dihitung dari konten arsip | PASS |
| AC04 | Consolidated v1.0 direkonsiliasi dengan DATA-KMH-056 v1.0 | PASS |
| AC05 | Domain utama dipetakan ke tabel kandidat | PASS |
| AC06 | Legacy dipisahkan dari target dan risiko seed diidentifikasi | PASS |
| AC07 | 13 tabel kandidat WF-001 diperiksa keberadaannya | PASS |
| AC08 | Gap FK, polimorfik, uniqueness, dan otoritas dicatat | PASS |
| AC09 | Tidak membuat DDL/migration/seed atau mengubah database | PASS |
| AC10 | Batas runtime dan hosting tidak dilebihkan | PASS |
| AC11 | Findings, dependency, dan keputusan desain didokumentasikan | PASS |
| AC12 | GitHub dan Dropbox archive read-back serta register reconciliation | PASS — 4 artefak read-back; GitHub dan Dropbox MPR/plan direkonsiliasi |

## 11. Keputusan akhir ruang lingkup
RB03-04 dapat diterima sebagai pekerjaan rekonsiliasi desain dan identifikasi gap setelah AC12 lulus. Penerimaan ini tidak membekukan schema, tidak menutup findings F01–F08, dan tidak mengizinkan integrasi database. Parent P65-RB.03 dan Pekerjaan 65 tetap OPEN.
