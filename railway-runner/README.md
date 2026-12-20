# SIMKAMA UNBAN — Railway Private PHP Test Runner

## Tujuan
Runner CLI PHP 8.4 dengan ekstensi pdo_mysql untuk environment testing yang sama dengan MySQL 8.4.

## Environment variables
Atur melalui Railway service variables:
- DB_HOST = hostname internal MySQL (Railway private domain reference)
- DB_PORT = 3306
- DB_NAME = simkama_test
- DB_USER = akun database pengujian dengan hak minimum
- DB_PASSWORD = secret reference dari service database
- EXPECTED_MYSQL_MAJOR = 8

Jangan membuat public domain atau TCP proxy. Jangan menggunakan root untuk pengujian aplikasi. Jangan menyimpan kredensial di repository.

## Eksekusi
Jalankan sekali sebagai proses CLI:
php tests/railway_runner.php

Service ini tidak membuka port dan tidak melayani HTTP. Restart policy NEVER mencegah eksekusi berulang otomatis.

## Batasan
Runner membuktikan ekstensi, konektivitas privat, versi server, dan inventaris skema. Runner tidak menjalankan pengujian autentikasi/RBAC end-to-end. Pengujian tersebut memerlukan fixture akun, role assignment, permission, dan sesi dari baseline resmi. Tidak ada perubahan skema yang dilakukan.
