# Database Schema — REBOOK

Database: `rebook` (MySQL/MariaDB). Import dari `database/rebook.sql` (5 tabel + 10 kategori awal).

> `rebook.sql` **menghapus tabel lama** saat di-import ulang — jangan jalankan bila sudah ada data penting.

## users

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR | nama |
| email | VARCHAR UNIQUE | login |
| password | VARCHAR | di-hash `password_hash()` |
| phone | VARCHAR | nomor HP / WhatsApp; tampil hanya setelah pesanan `accepted` |
| city | VARCHAR | kota → menentukan lokasi buku & "Buku di kota Anda" |
| address | TEXT | alamat |
| role | VARCHAR | peran user |
| created_at | DATETIME | |

## categories

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR | nama kategori |

Data awal: **10 kategori**.

## books

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT PK AUTO_INCREMENT | |
| user_id | INT FK → users.id | penjual |
| category_id | INT FK → categories.id | |
| title | VARCHAR | judul |
| author | VARCHAR | penulis |
| description | TEXT | deskripsi |
| price | INT | harga (format `rupiah()`) |
| condition | VARCHAR | **kata kunci MySQL → pakai backtick `` `condition` ``** |
| image | VARCHAR | path cover; upload ke `public/uploads/` |
| status | VARCHAR | `available` / `reserved` / `sold` |
| created_at | DATETIME | |

## orders

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT PK AUTO_INCREMENT | |
| book_id | INT FK → books.id | |
| buyer_id | INT FK → users.id | pembeli |
| seller_id | INT FK → users.id | penjual |
| price | INT | harga saat transaksi |
| status | VARCHAR | `pending` / `accepted` / `rejected` / `completed` / `cancelled` |
| created_at | DATETIME | |

Constraint penting: **`ON DELETE RESTRICT`** pada relasi buku–pesanan → buku yang punya pesanan
tidak bisa dihapus (menjaga riwayat).

## messages

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT PK AUTO_INCREMENT | |
| order_id | INT FK → orders.id | terikat pada satu pesanan |
| sender_id | INT FK → users.id | pengirim |
| message | TEXT | teks (boleh kosong jika ada gambar) |
| image | VARCHAR | path gambar; format JPG/PNG/WebP, maks 2 MB, nama di-random |
| created_at | DATETIME | |

Aturan: minimal salah satu dari `message` atau `image` harus terisi.

## Upload

- Cover buku: `public/uploads/`
- Gambar chat: `public/uploads/chat/`
- Validasi tipe & ukuran file di controller; nama file di-random.
