# Sistem Inventaris Barang Kampus (PHP + MySQL) #

Aplikasi web dinamis berbasis PHP 8 (PDO), MySQL (3NF), dan Bootstrap 5 untuk pengelolaan data inveentaris barang kampus.

# Fitur Utamab #
- Auteentifikasi Login ('password_hash()', 'password_veerify()', `session_regenerate_id(true)`)
- Skema basis data 3NF (`users`, `kategori`, `barang`) dengan foreign key dan data awal `BR001–BR005`
- CRUD barang (`create`, `read` + `JOIN` + pencarian, `edit`, `delete` via POST + modal konfirmasi Bootstrap 5)
- Proteksi session, PDO prepared statements (`ATTR_EMULATE_PREPARES => false`), CSRF token, output escaping (`htmlspecialchars`), dan validasi sisi server

# Cara Menjalankan di Lokal #
1. Import database:
    mysql\bin\mysql.exe -u root < htdocs\inventaris_kampus\database\db_inventaris_kampus.sql

2. jalankan seerver PHP dari 'C:\xampp':
    php\php.exe -S 127.0.0.1:8000 -t htdocs\inventaris_kampus

3. Buka http://127.0.0.1:8000/auth/login.php

## Akun Uji Coba
- Username: `admin`
- Password: `Admin123!`
