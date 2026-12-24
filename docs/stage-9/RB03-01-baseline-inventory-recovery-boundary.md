# RB03-01 — Inventarisasi Baseline dan Batas Pemulihan Artefak

Work ID: P65-RB.03 / Sub-work RB03-01
Version: 1.0
Date: 24 December 2026
Status: ACCEPTED / CLOSED — internal evidence inventory only
Parent Work ID: P65-RB.03 (IN PROGRESS); Pekerjaan 65 (OPEN)

## 1. Tujuan dan batas
Menetapkan inventaris yang dapat dibuktikan atas baseline repository saat ini, spesifikasi yang tetap sah sebagai acuan, aset pengujian yang ditemukan, dan artefak yang belum dapat dipulihkan. Pekerjaan ini tidak membangun aplikasi, tidak menyusun DDL baru, tidak mengubah database, tidak menjalankan tes koneksi MySQL, dan tidak melakukan deployment.

## 2. Metode pemeriksaan
- Memeriksa GitHub repository tree pada commit main `c552b03d4fe4452269289302e8f4f6bd2edf2c0b`.
- Memeriksa branch `feature/railway-private-php-runner-v1.2` pada commit `789aa416dc7a8e95e66b69454fd6d2a334e81eef`.
- Mengambil isi file runner secara langsung dan mencatat Git blob SHA serta ukuran byte yang dilaporkan GitHub.
- Membaca ulang spesifikasi CMS-001, CMS-002, P65-RB.01 dan P65-RB.02 dari main.
- Memeriksa daftar branch, releases, dan GitHub Actions artifacts.
- Menggunakan hasil pencarian Dropbox dan restore-history yang telah didokumentasikan pada sesi pemulihan 24 Desember 2026. Hasil historis tersebut dipakai sebagai konteks tambahan, bukan bukti penghapusan permanen.

## 3. Repository main — inventaris file
Commit yang diperiksa: `c552b03d4fe4452269289302e8f4f6bd2edf2c0b`. Tree tidak truncated.

| Path | Git blob SHA | Ukuran byte | Klasifikasi | Penilaian |
| --- | --- | ---: | --- | --- |
| `.github/workflows/pages.yml` | `fb153ef1ddbb63bd43647213229565fe08da52a0` | 759 | VERIFIED_COPY | Workflow GitHub Pages; bukan runtime PHP |
| `README.md` | `2cdb78a0b94e9cb0e3f0e3593a293da782a4f3f7` | 626 | VERIFIED_COPY | Informasi repository |
| `admin-provision.html` | `d2cf65b6d4e3078af9eab425a8985eab0506c2ac` | 6898 | VERIFIED_COPY | Halaman statis; belum bukti backend aplikasi |
| `assets/app.js` | `7192a2e8961f57ae093becdf37d1daadb284786d` | 495 | VERIFIED_COPY | JavaScript statis |
| `assets/style.css` | `4589d1f3b9515a8134f73f6a7f18985fa539a7e6` | 5044 | VERIFIED_COPY | Styling statis |
| `auth-test.html` | `05a1d8eb90124f5f6b08ca7cf8b229096613a996` | 6245 | VERIFIED_COPY | Halaman uji antarmuka; bukan bukti autentikasi server-side |
| `index.html` | `b2147ba42492965bdb8fbef861791f1b02fe7b8d` | 4718 | VERIFIED_COPY | Halaman statis |
| `docs/cms/CMS-001-functional-scope-content-architecture.md` | `ddc07f0d707dae15789e6d5c04ca2fef8bb6eefc` | 20602 | ACCEPTED_SPEC | Spesifikasi ruang lingkup dan arsitektur konten |
| `docs/cms/CMS-002-admin-dashboard-public-portal-ux.md` | `72a7ed8b0af0a6ba89931870e062f8bd08ac75a5` | 32210 | ACCEPTED_SPEC | Spesifikasi UX portal dan dashboard |
| `docs/stage-9/P65-RB-01-baseline-reconciliation.md` | `de3dc9c2d7981ae97ffed0afa3ca100b36e3d73e` | 6407 | ACCEPTED_AUDIT | Laporan audit baseline; PASS WITH LIMITATIONS |
| `docs/stage-9/P65-RB-02-wf-001-implementation-contract.md` | `00256c0c0c59ff330dfd317531959e3ec4af4bf2` | 22415 | ACCEPTED_CONTRACT | Kontrak WF-001/BP-001; bukan implementasi |
| `docs/stage-9/P65-RB-03-controlled-baseline-reconstruction.md` | `9a4d27042835a740610dc47ec66ff94f71758640` | 6103 | ACTIVE_PLAN | Rencana rekonstruksi terkendali |
| `project-governance/master-project-register.md` | `aad0331f52d0eb1455d48f9f7602e84ce4ac8331` | 13953 | GOVERNANCE_SSOT | Register proyek |

Hasil: tree main yang diperiksa tidak memuat source PHP aplikasi modular, migration/DDL Database Master v1.1, ZIP P64 v1.2, atau ZIP P65 v1.1.

## 4. Branch runner — inventaris aset
Branch: `feature/railway-private-php-runner-v1.2`
Commit: `789aa416dc7a8e95e66b69454fd6d2a334e81eef`
Tree: tidak truncated.

| Path | Git blob SHA | Ukuran byte | Klasifikasi |
| --- | --- | ---: | --- |
| `railway-runner/README.md` | `ae0d73687855f9333b80359328b352be7a42e1bf` | 1117 | VERIFIED_COPY — runner documentation |
| `railway-runner/Dockerfile` | `286c2aeda7d5cb5a4ee5a91a3156f5b47b0e0a7a` | 187 | VERIFIED_COPY — PHP 8.4 CLI + pdo_mysql |
| `railway-runner/railway.json` | `1abca02d5b1716a654f4d0174ccb57b122d5fbe5` | 193 | VERIFIED_COPY — Railway build/restart configuration |
| `railway-runner/tests/railway_runner.php` | `85d1ada3b0d711d0bcef828b5a61266f54b14dc1` | 3016 | VERIFIED_COPY — CLI connectivity/schema inventory runner |

### 4.1 Hasil inspeksi isi runner
- Dockerfile menggunakan `php:8.4-cli-bookworm` dan memasang `pdo_mysql`.
- README menyatakan runner CLI untuk MySQL 8.x, tidak membuka port, menggunakan environment variables, dan tidak menjalankan perubahan schema.
- Script memeriksa ekstensi `pdo_mysql`, variabel koneksi wajib, format host/port, koneksi PDO, versi server yang diawali `8.`, database aktif, inventaris tabel/foreign key/primary key, dan pemeriksaan nama tabel identity/RBAC.
- Script hanya menjalankan query SELECT terhadap database. Tidak ditemukan perintah DDL/DML dalam script yang diperiksa.
- Defect dokumentasi/implementasi teridentifikasi: README menyebut `EXPECTED_MYSQL_MAJOR=8`, tetapi script tidak membaca variabel tersebut dan menggunakan regex hard-coded `^8\.`. Hal ini harus diperbaiki atau diselaraskan sebelum runner dipakai sebagai alat validasi resmi.
- Pemeriksaan nama tabel identity/RBAC bersifat diagnostik: tabel yang hilang menghasilkan WARN, bukan FAIL. Ini harus dipertimbangkan sebelum hasil runner dijadikan acceptance gate.
- Tidak ada runtime test yang dijalankan dalam RB03-01. Ketersediaan file runner bukan bukti bahwa service Railway, koneksi MySQL, atau skema database telah diuji.

Keputusan: simpan branch runner sebagai aset kandidat terpisah. Jangan merge ke main atau menggunakannya untuk menyatakan MySQL pass sebelum inspeksi/perbaikan khusus dan eksekusi terkontrol pada sub-work berikutnya.

## 5. Repository metadata
- Branch yang terdaftar: `main`, `feature/homepage-login`, `feature/railway-private-php-runner-v1.2`.
- GitHub releases: 0.
- GitHub Actions artifacts: total_count 0.
- Branch runner berisi aset pengujian, bukan source P64/P65 yang hilang.

## 6. Spesifikasi dan bukti yang dipertahankan
- CMS-001 v1.0: diterima internal, mengatur scope dan content architecture; bukan implementasi.
- CMS-002 v1.0: diterima internal, mengatur UX dan skenario; bukan bukti browser/device test.
- P65-RB.01 v1.0: laporan audit baseline dengan status PASS WITH LIMITATIONS; mencatat bahwa paket P65 v1.1, source P64 v1.2 terintegrasi, dan Database Master v1.1 pernah tersedia saat audit sebelumnya. Laporan tersebut juga membedakan `database_lengkap.sql` sebagai SQL legacy.
- P65-RB.02 v1.0: kontrak WF-001/BP-001 diterima untuk dokumen kontrak; 28 skenario uji belum dieksekusi dan tidak ada klaim integrasi kode.
- MPR: P65-RB.03 adalah pekerjaan induk rekonstruksi aktif.

## 7. Batas pemulihan dan keputusan
1. Source P64 v1.2, ZIP P65 v1.1, dan Database Master v1.1 tidak tersedia pada repository main yang diperiksa maupun pada pencarian arsip Dropbox yang telah dicatat.
2. Tidak ditemukan GitHub release atau Actions artifact yang dapat dipakai untuk memulihkan paket.
3. Riwayat Dropbox yang diperiksa tidak membuktikan penghapusan atau pemindahan file tersebut. Karena itu statusnya adalah NOT RECOVERED / LOCATION UNCONFIRMED, bukan DELETED atau PERMANENTLY LOST.
4. Jangan menamai hasil rekonstruksi sebagai P64 v1.2, P65 v1.1, atau Database Master v1.1 asli.
5. `database_lengkap.sql` tetap diperlakukan sebagai artefak legacy terpisah; jangan menggabungkan atau mengeksekusinya sebagai pengganti Database Master v1.1.
6. Spesifikasi CMS-001, CMS-002, P65-RB.01, P65-RB.02 dan repository assets yang terverifikasi tetap dipertahankan.
7. Rekonstruksi aplikasi dan database harus dibuat sebagai versi baru, disertai provenance map, manifest, checksum SHA-256, test evidence dan batasan eksplisit.
8. Tidak ada perubahan pada hosting, database produksi, kredensial, atau data mahasiswa.

## 8. Kriteria penerimaan dan hasil
| ID | Kriteria | Hasil |
| --- | --- | --- |
| RB03-01-AC01 | Repository main diperiksa sampai tree lengkap | PASS — tree tidak truncated |
| RB03-01-AC02 | Branch runner diperiksa sampai tree lengkap | PASS — tree tidak truncated |
| RB03-01-AC03 | File runner diambil dan isi diperiksa | PASS — 4 file dibaca |
| RB03-01-AC04 | Spesifikasi/audit/kontrak diterima diidentifikasi | PASS — 4 dokumen ditemukan dan dibaca |
| RB03-01-AC05 | Release dan Actions artifacts diperiksa | PASS — tidak ada release/artifact |
| RB03-01-AC06 | Missing-source status tidak dilebih-lebihkan | PASS — NOT RECOVERED / LOCATION UNCONFIRMED |
| RB03-01-AC07 | Risiko runner yang terlihat dicatat | PASS — mismatch EXPECTED_MYSQL_MAJOR dan warning-only table spot-check |
| RB03-01-AC08 | Batas pekerjaan dan larangan perubahan produksi dicatat | PASS |

## 9. Catatan penerimaan
**Keputusan internal:** ACCEPTED / CLOSED untuk sub-work RB03-01 saja.
**Status parent P65-RB.03:** tetap IN PROGRESS.
**Status parent Pekerjaan 65:** tetap OPEN.
**Bukan bagian dari penerimaan ini:** perbaikan runner, implementasi PHP, pembuatan schema, pengujian koneksi MySQL, ZIP rekonstruksi, deployment, atau validasi produksi.

Git blob SHA yang dicatat di atas adalah identifier Git object, bukan SHA-256 file. SHA-256 artefak final akan dihitung saat paket rekonstruksi dibuat dan dimanifestkan.
