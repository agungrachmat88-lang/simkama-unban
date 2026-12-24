# SIMKAMA UNBAN — Railway Private PHP Test Runner

## Tujuan
Runner CLI PHP 8.4 dengan ekstensi `pdo_mysql` untuk pemeriksaan konektivitas privat dan inventaris skema pada database PENGUJIAN terisolasi. Runner tidak melayani HTTP dan tidak mengubah skema.

## Environment variables
Atur melalui Railway service variables:
- `DB_HOST` = hostname internal MySQL (private networking)
- `DB_PORT` = `3306` (default)
- `DB_NAME` = nama database pengujian; hanya huruf, angka, dan underscore
- `DB_USER` = akun database pengujian dengan hak minimum
- `DB_PASSWORD` = secret reference dari service database
- `EXPECTED_MYSQL_MAJOR` = major version yang diharapkan (default `8`)

Runner memvalidasi `EXPECTED_MYSQL_MAJOR` dan menolak server dengan major version berbeda. Jangan membuat public domain atau TCP proxy. Jangan menggunakan akun root. Jangan menyimpan kredensial di repository atau log.

## Eksekusi
Jalankan sekali sebagai proses CLI:

```sh
php tests/railway_runner.php
```

Uji unit helper tanpa koneksi database:

```sh
php tests/runner_lib_test.php
```

Service ini tidak membuka port dan tidak melayani HTTP. Restart policy `NEVER` mencegah eksekusi berulang otomatis.

## Pemeriksaan yang dilakukan
- Ketersediaan ekstensi `pdo_mysql`.
- Validasi format host, port, nama database, kredensial, dan expected major.
- Koneksi PDO dengan native prepares dan timeout.
- Kesesuaian major version MySQL dengan `EXPECTED_MYSQL_MAJOR`.
- Database aktif sesuai `DB_NAME`.
- Inventaris tabel, foreign key, dan primary key.
- Spot-check nama tabel identity/RBAC sebagai DIAGNOSTIK saja, bukan acceptance gate, sampai DDL kanonis disetujui.

## Batasan
Runner tidak menjalankan pengujian autentikasi/RBAC end-to-end. Pengujian tersebut memerlukan fixture akun, role assignment, permission, dan sesi yang ditetapkan berdasarkan baseline resmi. Runner tidak menjalankan DDL/DML. Koneksi MySQL nyata hanya dapat dinyatakan PASS setelah dieksekusi pada service pengujian dengan kredensial dan database terisolasi.
