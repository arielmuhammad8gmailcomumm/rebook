# REBOOK — Cara Pemasangan & Menjalankan

REBOOK adalah aplikasi web jual-beli buku bekas (marketplace) berbasis **PHP native (MVC) + MySQL**.
Panduan ini menjelaskan cara memasang dan menjalankannya di komputer kamu.

---

## 1. Kebutuhan (Prasyarat)

| Kebutuhan | Keterangan |
| --- | --- |
| **PHP 8.1+** | Ekstensi wajib: `pdo_mysql`, `mbstring`, `fileinfo`, `openssl` |
| **MySQL / MariaDB** | Versi 5.7+ / 10.4+ |
| **Web server** | Pilih salah satu: **Laragon** (disarankan), **XAMPP**, atau **PHP built-in server** (tanpa Apache) |

> Proyek ini tidak butuh Composer/NPM — tidak ada dependensi tambahan.

---

## 2. Isi Paket

```
REBOOK/
├─ app/                     kode aplikasi (Controllers, Core, Models, Views)
├─ config/
│  └─ database.php          pengaturan koneksi database
├─ database/
│  ├─ rebook.sql            skema database (import PERTAMA)
│  └─ seed.sql              data contoh: 8 user, 10 kategori, 50 buku, dll (import KEDUA)
├─ docs/
│  └─ screenshots/          10 screenshot aplikasi (dipakai di README)
├─ public/                  document root — index.php, css, js, uploads/covers (50 sampul)
├─ routes/web.php           daftar rute
├─ router.php               router untuk PHP built-in server
├─ jalankan.bat             jalan cepat di Windows (built-in server)
├─ .htaccess                URL rapi (perlu mod_rewrite di Apache)
└─ README.md
```

---

## 3. Langkah Singkat (ringkas)

1. Ekstrak folder `REBOOK` ke web root.
2. Buat database `rebook`, lalu import `database/rebook.sql` **kemudian** `database/seed.sql`.
3. Sesuaikan `config/database.php` bila user/password MySQL kamu berbeda.
4. Jalankan lewat Apache (Laragon/XAMPP) atau `jalankan.bat`.
5. Login dengan akun demo (lihat bagian 6).

---

## 4A. Cara Menjalankan — Laragon / XAMPP (Apache)

### Laragon
1. Ekstrak ke `C:\laragon\www\REBOOK`.
2. Buka **Laragon** → klik **Start All** (Apache + MySQL menyala).
3. Klik kanan ikon Laragon → **Reload** (agar virtual host `rebook.test` dibuat).
4. Buka **HeidiSQL** (tombol *Database* di Laragon) atau phpMyAdmin, lalu import database (bagian 5).
5. Buka `http://rebook.test`. Jika belum muncul, coba `http://localhost/REBOOK`.

### XAMPP
1. Ekstrak ke `C:\xampp\htdocs\REBOOK`.
2. Jalankan **XAMPP Control Panel** → **Start** Apache dan MySQL.
3. Import database (bagian 5).
4. Buka `http://localhost/REBOOK` (file `.htaccess` di root otomatis mengarah ke `public/`).

> **Catatan document root:** kode publik berada di folder `public/`. File `.htaccess` di root
> mengarahkan request ke `public/`, jadi cukup akses lewat folder proyek. Untuk produksi,
> lebih disarankan mengarahkan document root langsung ke `REBOOK/public`.

---

## 4B. Cara Menjalankan — PHP Built-in Server (tanpa Apache)

Cocok untuk cek cepat tanpa memasang Apache.

**Windows (paling mudah):** klik dua kali `jalankan.bat`.

**Manual (semua OS), dari dalam folder REBOOK:**

```bash
php -S 127.0.0.1:8000 -t public router.php
```

Lalu buka **http://127.0.0.1:8000**.

> Syarat: perintah `php` sudah bisa dipanggil dari terminal (`php -v` menampilkan versi).

---

## 5. Membuat & Mengimpor Database

### Cara A — lewat GUI (HeidiSQL / phpMyAdmin) *(disarankan untuk pemula)*
1. Buat database baru bernama **`rebook`** dengan collation `utf8mb4_general_ci`.
2. Pilih database `rebook` → tab **Query / SQL** → jalankan isi file **`database/rebook.sql`**.
3. Masih di database `rebook`, jalankan isi file **`database/seed.sql`** (mengisi 50 buku + sampul).

### Cara B — lewat terminal/CLI

```bash
# 1) buat database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS rebook CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 2) import skema, lalu data contoh
mysql -u root rebook < database/rebook.sql
mysql -u root rebook < database/seed.sql
```

> Urutan penting: **`rebook.sql` dulu, baru `seed.sql`**.
> `seed.sql` bersifat idempoten (memakai `TRUNCATE`), jadi aman dijalankan berulang.
> Bila MySQL kamu pakai password, tambahkan `-p`.

### Pengaturan koneksi
Semua pengaturan ada di **`config/database.php`** (default Laragon: user `root`, password kosong):

```php
'host'   => '127.0.0.1',
'port'   => 3306,
'dbname' => 'rebook',
'user'   => 'root',
'pass'   => '',
```

Ubah `user`/`pass`/`port` bila berbeda.

---

## 6. Akun Demo

Semua akun memakai password yang sama: **`password123`**

| Email | Kota |
| --- | --- |
| `budi@rebook.test` | Malang (katalog paling banyak) |
| `siti@rebook.test` | Surabaya |
| `andi@rebook.test` | Malang |
| `dewi@rebook.test` | Bandung |
| `rizky@rebook.test` | Jakarta |
| `maya@rebook.test` | Yogyakarta |
| `fajar@rebook.test` | Semarang |
| `nadia@rebook.test` | Medan |

Data contoh berisi: **8 user, 10 kategori, 50 buku (dengan 50 sampul asli di `public/uploads/covers/`), 7 pesanan, 8 pesan chat.**

---

## 7. Troubleshooting

| Gejala | Penyebab & Solusi |
| --- | --- |
| Halaman lain tampil **404 Not Found** (mis. `/books/5`) | `mod_rewrite` belum aktif. Di Laragon/XAMPP aktifkan `mod_rewrite`, lalu **Reload/restart Apache**. |
| **SQLSTATE: Connection refused / Access denied** | MySQL belum jalan, atau `user`/`pass` di `config/database.php` salah. |
| **Unknown database 'rebook'** | Database belum dibuat / belum diimport. Jalankan bagian 5. |
| Tampilan tanpa CSS / link rusak | Akses lewat document root `public/` — gunakan `http://localhost/REBOOK` (Apache) atau `php -S ... -t public router.php`. |
| Sampul buku tidak muncul | Pastikan folder `public/uploads/covers/` ikut ter-ekstrak dan berisi 50 file `.jpg`. |
| Port 8000 dipakai | Ganti, mis. `php -S 127.0.0.1:8080 -t public router.php`. |

---

## 8. Catatan

- Ini proyek untuk keperluan tugas/pembelajaran. **Gambar sampul buku** berasal dari sumber publik
  (Open Library / Google Books) dan hak ciptanya milik pemilik/penerbit masing-masing.
- Struktur & penjelasan lebih lanjut ada di `README.md` dan folder `docs/`.
