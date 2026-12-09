# Environment & Setup — Laragon

## Lingkungan yang dipilih

Pengguna memakai **Laragon** (bukan XAMPP).

| Item | Nilai |
| --- | --- |
| Folder proyek | `C:\laragon\www\REBOOK` |
| URL utama | `http://rebook.test` (virtual host otomatis Laragon) |
| URL fallback | `http://localhost/REBOOK` |
| Document root | folder `public/` |
| URL rapi | `.htaccess` (2 file) → mis. `/books/5` |
| MySQL user | `root` |
| MySQL password | (kosong) — bawaan Laragon |
| DB config | `config/database.php` |
| Import DB | HeidiSQL / phpMyAdmin dari `database/rebook.sql` |

## Langkah menjalankan

1. Start **Laragon** (Apache + MySQL), lalu klik kanan Laragon → **Reload** supaya virtual host
   `rebook.test` dibuat.
2. Buka **HeidiSQL** (tombol Database di Laragon) → tab Query → jalankan isi `database/rebook.sql`.
3. Buka `http://rebook.test`. Kalau belum muncul, coba `http://localhost/REBOOK`.

Bila `config/database.php` tidak diubah, koneksi memakai user `root` tanpa password (sesuai Laragon).

## Catatan pengujian

- Pengujian alur lengkap dijalankan di **PHP 8.3 + MariaDB 10.11** (lihat [TESTING.md](TESTING.md)).
- Ekstensi yang dipakai: `pdo_mysql`, `mbstring`, `fileinfo` (aktif bawaan Laragon).
- `.htaccess` Apache sungguhan hanya bisa dicek di Laragon: bila URL rapi (mis. `/books/5`) tidak jalan,
  pastikan `mod_rewrite` aktif dan Apache sudah di-**Reload**.
