# P65-RB.01 — Rekonsiliasi Baseline dan Audit Kelayakan Rebuild

**Proyek:** Website Kemahasiswaan Universitas Bandung (UNBAN)  
**Tahap:** 9 — Implementasi  
**Pekerjaan induk:** 65 — Implementasi Modul dan Workflow  
**Paket audit:** v1.0  
**Tanggal:** 23 Desember 2026  
**Status pekerjaan ini:** DITERIMA INTERNAL — PASS WITH LIMITATIONS  
**Status Pekerjaan 65 induk:** TETAP TERBUKA

## 1. Tujuan dan batas pekerjaan

P65-RB.01 menetapkan baseline teknis yang dapat dibuktikan untuk rebuild Pekerjaan 65. Pekerjaan ini mencakup inventarisasi artefak, pemeriksaan integritas arsip, pemeriksaan struktur source, rekonsiliasi kandidat database, serta keputusan komponen yang dipertahankan atau harus dibangun ulang.

Pekerjaan ini **tidak** mengimplementasikan CRUD domain, tidak mengubah database, tidak melakukan deployment, dan tidak menyatakan Pekerjaan 65 induk selesai.

## 2. Bukti artefak

| Artefak | Hasil pemeriksaan |
|---|---|
| Paket Pekerjaan 65 v1.1 | Arsip tersedia; ZIP integrity test PASS; 82 entri |
| Source Pekerjaan 64 v1.2 terintegrasi | Direktori source tersedia |
| Database Master v1.1 | SQL tersedia; SHA-256 dicatat pada manifest |
| `database_lengkap.sql` | SQL legacy tersedia; berbeda baseline dari Database Master |
| Paket Dokumen Tahap 3 v1.3 | Arsip tersedia; ZIP integrity test PASS; 18 entri |
| `sistem_kemahasiswaan_ub_lengkap_v2.zip` | Tidak ditemukan pada lokasi kerja saat audit |

Checksum lengkap tercantum di `MANIFEST.json`.

## 3. Hasil pemeriksaan implementasi

### 3.1 Komponen yang dipertahankan sebagai baseline

- PHP Native modular monolith dan struktur front controller/router.
- Fondasi autentikasi dan hardening dari Pekerjaan 64 v1.2.
- Katalog 25 proses BP-001 sampai BP-025.
- Daftar 16 status workflow kanonis.
- Guard transisi umum, guard SoD, dan pemeriksaan kewenangan eksplisit.
- Adapter persistence workflow generik terhadap kontrak tabel `workflow_riwayat_status`, `workflow_keputusan`, dan `security_audit_log`.
- Suite pengujian statis yang tersedia.

### 3.2 Kekurangan yang harus diperbaiki pada pekerjaan implementasi berikutnya

1. `WorkflowDefinition` masih berupa transisi umum lintas proses, bukan definisi rinci 25 workflow.
2. Matriks traceability 25 BP menunjukkan `Domain_Table_Mapping=NOT_VERIFIED`, `CRUD_Implementation=NOT_AVAILABLE`, dan `Runtime_DB_Test=NOT_EXECUTED`.
3. Adapter workflow menyimpan riwayat/keputusan/audit generik; belum memperbarui state pada tabel domain masing-masing.
4. Tidak ditemukan migration khusus Pekerjaan 65 pada source baseline yang diperiksa.
5. Pemetaan otorisasi aksi dan kewenangan kelembagaan belum boleh diasumsikan dari nama peran.
6. Uji runtime MySQL/MariaDB belum dilakukan karena PDO MySQL tidak tersedia pada lingkungan audit.

## 4. Rekonsiliasi database

Dua file SQL tersedia tetapi tidak boleh diperlakukan sebagai skema yang sama:

- `DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql`: kandidat master schema yang mengikuti desain DATA-KMH-056 dan fondasi IAM.
- `database_lengkap.sql`: skema legacy aplikasi awal.

Keputusan teknis: Database Master v1.1 menjadi **referensi target desain sementara**, sedangkan `database_lengkap.sql` menjadi **referensi legacy untuk analisis kompatibilitas/migrasi**. Tidak ada penggabungan, perubahan, atau eksekusi SQL dalam P65-RB.01. Source aplikasi legacy yang cocok dengan SQL tersebut belum ditemukan; oleh karena itu tidak boleh ada klaim bahwa keduanya sudah terintegrasi.

## 5. Baseline rebuild yang ditetapkan

| Area | Baseline |
|---|---|
| Bahasa/framework | PHP Native |
| Data access | PDO |
| Database target | Satu database MySQL/MariaDB yang telah ditetapkan |
| Arsitektur | Modular Monolith |
| Proses bisnis | BP-001..BP-025 |
| Workflow | WF-001..WF-025; definisi rinci harus direkonsiliasi |
| Status | 16 status kanonis |
| Audit | `security_audit_log` sesuai kontrak desain |
| Aturan keamanan | Default deny, server-side authority, SoD, prepared statements |
| Hosting | Tidak ada perubahan/deployment pada pekerjaan ini |

## 6. Keputusan source of truth

Urutan prioritas untuk rebuild:
1. Baseline SRS, proses bisnis, workflow, dan desain data yang telah tersedia di artefak proyek.
2. Source Pekerjaan 64 v1.2 sebagai baseline implementasi aktif.
3. Implementasi Pekerjaan 65 v1.1 sebagai bahan audit/seleksi, bukan dianggap final.
4. SQL legacy sebagai bahan kompatibilitas, bukan target schema otomatis.
5. Paket Tahap 3 v1.3 sebagai referensi dokumen dan tata kelola, bukan source aplikasi.

Tidak ditemukan dasar untuk mengganti baseline tersebut dengan source ZIP aplikasi asli karena file tersebut tidak tersedia dalam lokasi audit.

## 7. Batas validasi

Validasi yang dibuktikan dari eksekusi ulang:
- PHP 8.4.24 CLI tersedia.
- Route registration: PASS.
- Smoke route: PASS.
- Static security: 7/7 PASS.
- Security hardening: 9/9 PASS.
- Fail-closed session: 2/2 PASS.
- Module/workflow: 14/14 PASS.
- Workflow persistence contract: 12/12 PASS.
- SQL contract: 7 pemeriksaan PASS; proses Python mengeluarkan gangguan startup tambahan yang tidak dianggap sebagai bukti runtime database.

Tidak dilakukan:
- MySQL/MariaDB runtime integration.
- Pengujian PDO MySQL.
- Uji hosting InfinityFree.
- Pengujian CRUD transaksi domain 25 proses.
- Pengujian end-to-end per peran.

## 8. Finding closure

| ID | Temuan | Keputusan P65-RB.01 |
|---|---|---|
| RB01-F01 | Source ZIP aplikasi awal tidak ditemukan | Dicatat sebagai keterbatasan; tidak menghalangi penetapan baseline teknis yang tersedia |
| RB01-F02 | Legacy SQL dan master SQL berbeda | Dipisahkan sebagai legacy reference vs target design |
| RB01-F03 | CRUD 25 proses belum tersedia | Diteruskan sebagai kebutuhan implementasi Pekerjaan 65 |
| RB01-F04 | Workflow rinci per proses belum tersedia di source | Diteruskan sebagai kebutuhan implementasi Pekerjaan 65 |
| RB01-F05 | Runtime MySQL tidak dapat diuji | Diteruskan sebagai batas validasi; tidak ada klaim runtime PASS |

## 9. Status penerimaan

**P65-RB.01: DITERIMA INTERNAL — PASS WITH LIMITATIONS.**

Pekerjaan rekonsiliasi baseline ini selesai dan ditutup berdasarkan bukti artefak serta pemeriksaan yang tersedia.

**Pekerjaan 65 induk: BELUM DITUTUP.** Penutupan induk memerlukan implementasi workflow rinci dan CRUD domain, pemetaan tabel/permission yang terverifikasi, pengujian integrasi database, dan regresi. Pekerjaan berikutnya belum dimulai dalam paket ini.