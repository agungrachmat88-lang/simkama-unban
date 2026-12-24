# SIMKAMA UNBAN — Portal Kemahasiswaan

Prototipe website Sistem Informasi Kemahasiswaan Universitas Bandung.

## Portal publik

Frontend publik saat ini masih berupa MVP statis pada `index.html`, dengan aset di `assets/`. Tidak memerlukan build step untuk melihat prototipe.

## Backend reconstructed candidate

Repository juga memuat backend PHP 8.4/MySQL sebagai kandidat teknis hasil rekonstruksi, termasuk autentikasi/sesi, identity binding, BP-001, dan CMS Page Management API (CMS-003). Komponen backend berjalan melalui konfigurasi environment dan database; keberadaan source serta hasil uji terisolasi bukan bukti bahwa layanan sudah diaktifkan pada hosting produksi.

CMS-003 saat ini menyediakan API untuk draft halaman, edit draft, protected preview, publikasi oleh aktor berbeda, revision history, audit, dan public read untuk konten terpublikasi. Dashboard/editor admin berbasis browser, media management, news/announcement, scheduler, dan modul CMS lainnya belum selesai.

## Menjalankan frontend statis

Buka `index.html` di browser. Tidak memerlukan build step atau dependency.

## Deployment dan data

- Paket fixed-htdocs tersedia sebagai kandidat deployment.
- Akun hosting aktual, HTTPS/cookie behavior, database production, dan backup/recovery belum disertifikasi.
- Tidak ada role/permission universitas atau akun operator resmi yang diprovisikan.
- Migrasi database lama, produksi schema freeze, deployment, dan penggunaan data mahasiswa sebenarnya belum disetujui.
- Jangan gunakan untuk mengumpulkan data pribadi atau transaksi resmi sampai otorisasi kelembagaan, kebijakan privasi, backend produksi, kontrol keamanan, dan persetujuan deployment selesai.
