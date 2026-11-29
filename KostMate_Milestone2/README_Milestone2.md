# KostMate — Milestone 2 (Backend API)

Paket ini melanjutkan rancangan Milestone 1. Implementasi Milestone 2 berfokus pada REST API PHP, autentikasi JWT, RBAC dua peran, PDO prepared statement, validasi, dan pengujian Postman.

## Struktur
```text
KostMate_pwd/
├── backend/
│   ├── config/
│   │   ├── database.php
│   │   └── auth.php
│   ├── routes/
│   │   └── api.php
│   ├── index.php
│   ├── .htaccess
│   ├── composer.json
│   └── .env.example
├── database/
│   └── kostmate.sql
└── postman/
    └── KostMate_Milestone2.postman_collection.json
```
Salin folder `config` dan `routes` ke dalam `backend` pada proyek yang sudah ada. Jika `backend/index.php` sudah ada, cadangkan dahulu lalu sesuaikan dengan file pada paket ini.

## 1. Persiapan database
1. Jalankan XAMPP, aktifkan Apache dan MySQL.
2. Buka phpMyAdmin, pilih tab Import, lalu impor `database/kostmate.sql`.
3. Database `kostmate` dan tabel `users` serta `rooms` akan dibuat.

## 2. Persiapan backend
Buka terminal di folder `backend`, lalu jalankan:
```bash
composer install
```
Salin `.env.example` menjadi `.env` sebagai catatan konfigurasi lokal. Salin `.env.example` menjadi `.env`, lalu isi `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `JWT_SECRET`. Paket ini memuat konfigurasi `.env` menggunakan `vlucas/phpdotenv`. `JWT_SECRET` harus berupa nilai acak minimal 32 karakter dan jangan diunggah ke GitHub.

Contoh menjalankan server pengembangan dari folder `backend`:
```bash
php -S localhost:8000 index.php
```
Jika memakai perintah tersebut, gunakan base URL `http://localhost:8000`. Jika memakai XAMPP dan folder proyek berada di `htdocs/KostMate_pwd`, base URL umumnya `http://localhost/KostMate_pwd/backend`.

## 3. Membuat akun admin pertama
Registrasi publik sengaja selalu membuat role `penghuni`; pengguna tidak bisa memilih role admin dari endpoint register. Setelah membuat akun melalui register, ubah role akun tersebut satu kali melalui phpMyAdmin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email-admin-kamu@example.com';
```
Kemudian login ulang agar token JWT memuat role terbaru. Jangan memberikan akses admin melalui form registrasi publik.

## 4. Endpoint
| Method | Endpoint | Hak akses | Fungsi |
|---|---|---|---|
| POST | `/api/register` | Publik | Registrasi penghuni |
| POST | `/api/login` | Publik | Login dan memperoleh JWT |
| GET | `/api/me` | Login | Melihat profil akun |
| GET | `/api/rooms` | Login | Melihat semua kamar |
| GET | `/api/rooms/{id}` | Login | Melihat detail kamar |
| POST | `/api/rooms` | Admin | Menambah kamar |
| PUT | `/api/rooms/{id}` | Admin | Mengubah kamar |
| DELETE | `/api/rooms/{id}` | Admin | Menghapus kamar |

Header untuk endpoint terlindungi:
```text
Authorization: Bearer TOKEN_JWT
```

## 5. RBAC
- `admin`: dapat melihat, menambah, mengubah, dan menghapus data kamar.
- `penghuni`: hanya dapat melihat daftar dan detail kamar.
- Registrasi publik selalu menghasilkan role `penghuni`.

## 6. Pengujian Postman
1. Import file `postman/KostMate_Milestone2.postman_collection.json`.
2. Atur `base_url` sesuai alamat backend.
3. Buat akun penghuni melalui Register.
4. Buat akun admin dengan cara registrasi, lalu ubah role melalui SQL pada langkah 3.
5. Jalankan Login Admin dan Login Penghuni untuk menyimpan token.
6. Jalankan request CRUD kamar.
7. Jalankan folder Skenario Error untuk melihat respons 401, 403, 404, 409, dan 422.
8. Untuk menguji 500, hentikan MySQL sementara atau gunakan nama database yang salah, lalu pulihkan setelah pengujian.

## 7. Status HTTP yang digunakan
- `200 OK`: permintaan berhasil.
- `201 Created`: data berhasil dibuat.
- `204 No Content`: preflight CORS.
- `400 Bad Request`: format permintaan/ID tidak valid.
- `401 Unauthorized`: token tidak ada/tidak valid atau kredensial salah.
- `403 Forbidden`: pengguna tidak memiliki hak akses.
- `404 Not Found`: endpoint atau data tidak ditemukan.
- `405 Method Not Allowed`: metode tidak didukung.
- `409 Conflict`: email atau nomor kamar duplikat.
- `422 Unprocessable Entity`: validasi input gagal.
- `500 Internal Server Error`: kesalahan server/database.

## Catatan penting
- Semua query yang menerima input pengguna menggunakan PDO prepared statement.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Jangan menyimpan secret JWT di source code atau mengunggah `.env` ke GitHub.
- CRUD pada milestone ini difokuskan pada entitas utama `rooms`. Tabel `rentals`, `payments`, dan `complaints` tetap mengikuti rancangan database Milestone 1 untuk pengembangan berikutnya.
- Sebelum demo, uji endpoint langsung di komputer kelompok dan sesuaikan base URL serta konfigurasi server.
