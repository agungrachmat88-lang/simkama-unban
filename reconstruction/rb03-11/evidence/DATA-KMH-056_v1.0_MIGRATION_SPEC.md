# DATA-KMH-056 v1.0 — Spesifikasi DDL dan Migrasi

**Proyek:** Website Kemahasiswaan Universitas Bandung (UNBAN)  
**Tahap:** 7 — Data Architecture & Database Engineering  
**Status:** Kandidat executable; belum diverifikasi pada engine MySQL/MariaDB aktual.

## 1. Baseline dan cakupan
DDL diturunkan dari DATA-KMH-053 v1.1, DATA-KMH-054 v1.0, DATA-KMH-055 v1.0, SRS-KMH-001 v1.0, dan ARCH-KMH-MASTER-001 v1.0. Baseline satu database dipertahankan. Script tidak membuat database, tidak memilih database, tidak memasukkan data awal, dan tidak menyentuh produksi.

- 53 tabel entitas (ENT-001–ENT-053), 400 kolom.
- 1 tabel junction teknis `iam_role_permission` dengan PK komposit.
- 52 foreign key: 50 dari register Pekerjaan 54 ditambah 2 FK junction.
- InnoDB, utf8mb4, `utf8mb4_unicode_ci`; target kompatibilitas desain MySQL 8.0+ / MariaDB 10.6+.
- Semua FK menggunakan `ON DELETE RESTRICT ON UPDATE RESTRICT` sebagai default konservatif Pekerjaan 55.

## 2. Keputusan implementasi
1. `id BIGINT UNSIGNED` pada 53 tabel entitas menjadi `AUTO_INCREMENT PRIMARY KEY`.
2. `iam_role_permission` memakai `(role_id, permission_id)` sebagai composite primary key.
3. `workflow_object_document` tidak dibuat karena pada DATA-KMH-052 hanya alternatif opsional; belum ada kebutuhan/keputusan untuk mengaktifkannya. Relasi polimorfik existing tetap membutuhkan allowlist, validasi keberadaan target, scope/ownership check, dan audit di service layer.
4. CHECK candidates tidak dieksekusi karena daftar Pekerjaan 54 berstatus CONDITIONAL dan tidak memuat ekspresi normatif/katalog yang disahkan. Validasi format/kosakata tetap di service layer sampai referensi resmi disediakan.
5. UNIQUE business candidates tidak dipaksakan karena cakupan unik, issuer, lifecycle, collation, atau scope masih conditional. Constraint teknis junction tetap enforced.
6. Index yang identik dengan FK-supporting index dihilangkan untuk mencegah duplikasi. Index lainnya yang tervalidasi tetap dibuat.

## 3. Urutan migrasi
- M0 — backup/restore dan verifikasi target dilakukan oleh operator; bukan bagian script.
- M1 — jalankan DDL pada schema disposable lokal kosong.
- M2 — jalankan pemeriksaan metadata: tabel, kolom, PK, FK, index.
- M3 — jalankan test integritas negatif/positif.
- M4 — review hasil, perbaiki migration baru dengan versi baru; jangan edit migration yang sudah diterapkan.
- M5 — deployment produksi hanya setelah persetujuan eksplisit dan verifikasi hosting; tidak termasuk pekerjaan ini.

## 4. Rollback
DDL MySQL/MariaDB dapat melakukan implicit commit. Karena itu rollback tidak dijanjikan sebagai transaksi tunggal. Pada disposable schema, rollback dilakukan dengan membuang schema disposable secara eksplisit oleh operator setelah bukti disimpan. Pada produksi, gunakan backup tervalidasi dan migration kompensasi; jangan gunakan `DROP DATABASE` otomatis.

## 5. Retensi dan audit
Tidak ada angka retensi yang ditetapkan. Tidak ada scheduled purge, cascade delete, atau penghapusan otomatis. Sampai kebijakan resmi tersedia: default deny untuk pemusnahan; data/audit dipertahankan; akses dibatasi; legal hold mengunci proses disposal. Konfigurasi masa retensi, dasar kebijakan, pemilik data, tanggal efektif, persetujuan, status legal hold, dan bukti disposal perlu dikelola melalui konfigurasi terkontrol setelah keputusan institusi.

## 6. Kompatibilitas hosting
Script menggunakan InnoDB, PK/FK, BTREE index, unsigned integer, DATETIME/JSON/teks sesuai inventory. Halaman resmi InfinityFree saat ini memasarkan PHP 8.4 dan MySQL 8.0 / MariaDB 11.4; forum dukungan pengguna pada Juni 2025 menyebut MariaDB 10.6.19. Namun, jawaban admin forum pada Januari 2017 menyebut InnoDB tidak tersedia pada free hosting saat itu. Bukti ini tidak cukup untuk menyimpulkan engine akun saat ini: versi server yang dipasarkan tidak membuktikan InnoDB aktif pada akun tertentu.

Sebelum deployment, jalankan `TAHAP7_7-6_DATA-KMH-056_v1.0_HOSTING_CAPABILITY_PROBE.sql` pada database yang sudah ada, tanpa membuat database baru. `SHOW ENGINES` harus menunjukkan InnoDB `YES` atau `DEFAULT`; `SELECT VERSION()` harus dicatat; verifikasi charset/collation, dukungan JSON, batas panjang index, privilege ALTER/CREATE/INDEX, dan PDO MySQL driver PHP. Jika InnoDB tidak tersedia, DDL ini tidak kompatibel karena FK tidak dapat ditegakkan; jangan mengganti engine ke MyISAM diam-diam. Tidak ada klaim hosting-compatible sampai hasil akun aktual tersedia.

## 7. Larangan
Jangan jalankan pada database produksi atau staging. Jangan membuat database permanen tambahan atau database bernama `_test`. Pengujian lokal hanya pada instance/schema disposable sementara.


## 8. Bukti publik hosting yang ditinjau
- InfinityFree homepage: https://www.infinityfree.com/ — mencantumkan PHP 8.4 dan MySQL 8.0 / MariaDB 11.4 (diakses 23-12-2026).
- InfinityFree support forum, 04-06-2025: https://forum.infinityfree.com/t/how-to-learn-mysql-version-that-i-use/111369 — laporan pengguna menyebut `10.6.19-MariaDB`; jawaban forum menyatakan free hosting menggunakan MariaDB 10.6.
- InfinityFree support forum, 18-01-2017: https://forum.infinityfree.com/t/innodb/6341 — jawaban admin saat itu menyatakan InnoDB tidak tersedia di free hosting. Karena bukti ini lama dan tidak konsisten dengan informasi pemasaran versi terbaru, status InnoDB akun aktual wajib diuji langsung.