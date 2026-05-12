# Six Videos

Six Videos adalah prototype aplikasi platform video berbasis Laravel. UI dibuat dengan tema dominan hijau dan background putih, terinspirasi dari pola aplikasi video modern seperti YouTube.

Saat ini project berfokus pada tampilan dan alur utama aplikasi. Data video, forum, studio, dan auth masih menggunakan data contoh di Blade.

## Fitur

- Halaman utama video dengan sidebar, kategori, video unggulan, dan rekomendasi.
- Halaman detail video dengan player, metadata, subscribe, like, save, deskripsi, komentar, dan rekomendasi.
- Halaman upload video dengan dropzone, progress simulasi, metadata, thumbnail, visibility, dan draft preview.
- Halaman Creator Studio untuk manajemen konten video pengguna.
- Halaman Shorts dengan feed vertikal, aksi like/comment/save/share, mute, dan antrian shorts.
- Halaman forum diskusi dengan thread, kategori, composer diskusi, tag populer, dan panel thread terpilih.
- Halaman login dan register untuk UI autentikasi pengguna.

## Stack

- Laravel 13
- PHP 8.3+
- Vite
- Tailwind CSS 4
- Alpine.js

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Atau untuk development dengan Vite:

```bash
composer run dev
```

## Route Utama

| Halaman | URL |
| --- | --- |
| Home | `/` |
| Detail Video | `/watch/{seed?}` |
| Upload Video | `/upload` |
| Creator Studio | `/studio` |
| Shorts | `/shorts` |
| Forum | `/forum` |
| Login | `/login` |
| Register | `/register` |

## Struktur View Penting

```text
resources/views/
|-- welcome.blade.php
|-- auth/
|   |-- login.blade.php
|   `-- register.blade.php
|-- forum/
|   `-- index.blade.php
|-- studio/
|   `-- index.blade.php
`-- videos/
    |-- show.blade.php
    |-- shorts.blade.php
    `-- upload.blade.php
```

## Catatan Pengembangan

- Form login, register, upload, komentar, dan forum belum terhubung ke database atau controller POST.
- Tombol interaktif tertentu memakai Alpine.js untuk state UI sementara.
- Thumbnail dan gambar preview memakai `picsum.photos` sebagai placeholder.
- Jika `.env` memakai `SESSION_DRIVER=database` atau `CACHE_STORE=database`, pastikan migration sudah dijalankan.

## Build

```bash
npm run build
php artisan view:cache
```
