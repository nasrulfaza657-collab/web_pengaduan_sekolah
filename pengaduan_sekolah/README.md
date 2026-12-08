# Sistem Pengaduan Layanan Sekolah

Aplikasi web pengaduan layanan sekolah dengan PHP Native dan MySQL, dibuat untuk praktik Rekayasa Perangkat Lunak.

## Fitur
- Login, logout, dan daftar akun pelapor
- Hak akses Pelapor, Petugas, dan Admin
- Pengaduan dengan gambar bukti (opsional) dan status Baru, Diproses, Selesai
- Profil pengguna dengan foto
- CRUD akun, kategori, dan pengaduan oleh Admin
- Laporan yang bisa dicetak atau disimpan sebagai PDF
- Tema gelap dan animasi

## Hak Akses
| Role | Akses |
|---|---|
| Pelapor | Membuat dan memantau pengaduan miliknya |
| Petugas | Membuat pengaduan, melihat semua, mengubah status, laporan |
| Admin | Membuat pengaduan, mengubah status, CRUD data, semua laporan |

## Teknologi
PHP Native (7.4+), MySQL/MariaDB, HTML, CSS, JavaScript

## Instalasi
1. Clone atau unduh repository ini ke `htdocs` (XAMPP) atau `www` (Laragon), dengan nama folder `pengaduan_sekolah`.
2. Jalankan Apache dan MySQL.
3. Import `database.sql` melalui phpMyAdmin.
4. Sesuaikan koneksi database di `config.php` bila perlu.
5. Buka `http://localhost/pengaduan_sekolah`.

Jika memakai database versi lama tanpa kolom `bukti`, jalankan `update_database.sql`.

## Akun Demo
| Username | Password |
|---|---|
| admin | admin123 |
| petugas | 123456 |
| pelapor | 123456 |

> Akun demo hanya untuk latihan di komputer lokal. Ganti password sebelum dipakai di server.

## Struktur Database
- `users`: id, nama, username, password, role, foto
- `categories`: id, nama_kategori
- `complaints`: id, nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status, bukti

Relasi: `users` 1-N `complaints`, `categories` 1-N `complaints`.
