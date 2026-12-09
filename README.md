# rebook

Marketplace **buku bekas** berbasis PHP 8 (MVC sederhana, tanpa framework) dan MySQL.

## Fitur (Fase 2)

- Halaman beranda dengan daftar **kategori dari database**.
- Struktur MVC: Router, Controller, Model (PDO), View.
- Helper: CSRF, flash message, format rupiah.
- Skema database: `users`, `categories`, `books`, `orders`, `messages`.

## Kebutuhan

- PHP >= 8.1 (ekstensi `pdo_mysql`)
- MySQL 8 / MariaDB

## Cara menjalankan

1. Import `database/rebook.sql` ke MySQL (membuat database `rebook` + data awal).
2. Sesuaikan `config/database.php` bila perlu.
3. Arahkan web server ke folder `public/` sebagai DocumentRoot.

Dengan PHP built-in server (development):

```bash
php -S 127.0.0.1:8000 -t public router.php
```

> `router.php` melayani file statis lalu meneruskan semua URL ke `public/index.php`.

Lalu buka <http://127.0.0.1:8000>.

## Struktur

- `app/Core` — Router, Database, helpers
- `app/Controllers` — controller
- `app/Models` — model
- `app/Views` — tampilan (layout & halaman)
- `routes/web.php` — daftar route
- `config/database.php` — pengaturan koneksi
- `database/rebook.sql` — skema & data awal
- `public/` — front controller & aset
