# JobFinder Bandung

Portal lowongan kerja berbasis Laravel 12, disusun dengan modul HMVC `Lowongan` dan `Lamaran`. Antarmuka menggunakan HTML Blade tanpa stylesheet; proses tambah, ubah, dan hapus lamaran memakai jQuery AJAX dan `FormData`.

## Persiapan

1. Siapkan PHP 8.2+, Composer, MySQL, dan Node.js yang tersedia di PATH.
2. Buat database MySQL bernama `jobfinder` (misalnya melalui phpMyAdmin).
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` jika konfigurasi MySQL berbeda.
4. Jalankan perintah berikut dari root proyek:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

`composer.json` menggabungkan autoload Composer modul dari `Modules/*/composer.json`. Setelah mengubah file autoload modul, jalankan `composer dump-autoload`.

## Akun demo

Seeder membuat dua akun untuk pengujian:

| Role | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@jobfinder.test` | `password` |
| Pelamar | `pelamar@jobfinder.test` | `password` |

Ganti kata sandi akun demo sebelum aplikasi digunakan di lingkungan publik.
Untuk menguji pengiriman lamaran, login sebagai admin dan tambahkan lowongan terlebih dahulu.

## Fitur

- Registrasi, login, dan logout; registrasi selalu memberi role `pelamar`.
- Dashboard admin menampilkan jumlah lowongan dan lamaran; dashboard pelamar menampilkan lamarannya sendiri.
- Lowongan: pencarian, pagination 10 data, serta CRUD yang hanya dapat diakses admin.
- Lamaran: daftar JSON, CRUD AJAX, upload CV PDF/DOC/DOCX maksimal 2 MB, dan tautan CV.
- Middleware role membatasi akses. Pelamar hanya dapat melihat atau mengubah lamaran miliknya; admin dapat melihat dan menghapus seluruh lamaran.

Jalankan pengujian terisolasi dengan `php artisan test`. Konfigurasi PHPUnit menggunakan SQLite in-memory, sehingga pengujian tidak memakai database MySQL aplikasi.
