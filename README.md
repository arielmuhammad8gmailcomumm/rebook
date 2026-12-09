# REBOOK — Marketplace Buku Bekas

Aplikasi web jual-beli **buku fisik bekas** agar orang mudah menemukan buku murah di kota terdekat tanpa harus membeli baru, sehingga literasi lebih terjangkau.
Dibuat dengan **PHP Native (MVC sederhana) + MySQL (PDO)**, tanpa framework.

## Fitur
- Register, login, logout (`password_hash`, session)
- Homepage: search, buku terbaru, kategori, rekomendasi, buku di kota pengguna
- Katalog: cari judul/penulis, filter kategori & kota, urut (terbaru / terdekat / harga), paginasi
- Lokasi: kota penjual tampil di setiap buku; kontak (HP/WhatsApp) baru terlihat setelah pesanan diterima
- Jual buku: tambah, edit, hapus, upload cover (JPG/PNG/WebP, maks. 2 MB), listing saya
- Pesanan: ajukan beli, pesanan masuk, terima / tolak / selesaikan, batalkan, riwayat pembelian
- Chat sederhana per pesanan (teks + gambar, bukan real-time; pesan baru dimuat ulang tiap 8 detik)
- Profil: lihat dan edit informasi dasar

## Menjalankan di Laragon
1. Salin folder `REBOOK` ke `C:\laragon\www\`.
2. Start Laragon (Apache + MySQL), lalu klik kanan Laragon → **Reload** agar `rebook.test` dibuat.
3. Buka **HeidiSQL** dan jalankan `database/rebook.sql`. (Opsional, untuk demo: lalu jalankan `database/seed.sql`.)
4. Buka `http://rebook.test` (atau `http://localhost/REBOOK`).
5. Jika perlu, ubah akses database di `config/database.php` (default: user `root`, password kosong).

Ekstensi PHP yang dipakai: `pdo_mysql`, `mbstring`, `fileinfo` (aktif bawaan Laragon).

**Akun demo** (jika `seed.sql` dijalankan, password semuanya `password123`):
`budi@rebook.test` (Malang), `siti@rebook.test` (Surabaya), `andi@rebook.test` (Malang).

## ERD
```mermaid
erDiagram
    USERS ||--o{ BOOKS : "menjual"
    CATEGORIES ||--o{ BOOKS : "mengelompokkan"
    BOOKS ||--o{ ORDERS : "dipesan"
    USERS ||--o{ ORDERS : "buyer_id"
    USERS ||--o{ ORDERS : "seller_id"
    ORDERS ||--o{ MESSAGES : "punya chat"
    USERS ||--o{ MESSAGES : "sender_id"

    USERS { int id PK
            varchar name
            varchar email UK
            varchar password
            varchar phone
            varchar city
            text address
            varchar role
            datetime created_at }
    CATEGORIES { int id PK
                 varchar name }
    BOOKS { int id PK
            int user_id FK
            int category_id FK
            varchar title
            varchar author
            text description
            int price
            varchar condition
            varchar image
            varchar status
            datetime created_at }
    ORDERS { int id PK
             int book_id FK
             int buyer_id FK
             int seller_id FK
             int price
             varchar status
             datetime created_at }
    MESSAGES { int id PK
               int order_id FK
               int sender_id FK
               text message
               varchar image
               datetime created_at }
```

Status buku: `available`, `reserved`, `sold`. Status pesanan: `pending`, `accepted`, `rejected`, `completed`, `cancelled`.

## Alur pesanan
```
Ajukan beli (buku: reserved)
   ├─ penjual TOLAK    -> rejected   (buku: available)
   ├─ pembeli BATALKAN -> cancelled  (buku: available)
   └─ penjual TERIMA   -> accepted   (kontak terlihat)
          ├─ penjual SELESAIKAN -> completed (buku: sold)
          └─ pembeli/penjual BATALKAN -> cancelled (buku: available)
```

## Struktur Folder
```
REBOOK/
├── app/
│   ├── Controllers/  Auth, Home, Book, Order, Chat, Profile
│   ├── Models/       User, Book, Category, Order, Message
│   ├── Views/        layouts, partials, home, auth, books, orders, chats, profile, errors
│   └── Core/         Database (PDO), Router, Upload, helpers
├── config/database.php
├── public/           index.php, css, js, uploads (covers, chat)
├── routes/web.php
├── database/         rebook.sql, seed.sql
├── docs/             ERD, skema DB, route, desain, fase, setup Laragon, pengujian, gambar referensi
└── tests/            e2e.py (91 pemeriksaan otomatis)
```

## Route
| Method | Path | Keterangan |
|---|---|---|
| GET | `/` | Homepage |
| GET/POST | `/login`, `/register` | Masuk, daftar |
| GET | `/logout` | Keluar |
| GET | `/books` | Katalog + cari + filter |
| GET | `/books/{id}` | Detail buku |
| GET/POST | `/books/create` | Jual buku |
| GET/POST | `/books/{id}/edit` | Edit buku (pemilik) |
| POST | `/books/{id}/delete` | Hapus buku (pemilik) |
| GET | `/my-books` | Listing saya |
| POST | `/books/{id}/order` | Ajukan beli |
| GET | `/orders/incoming`, `/orders/history` | Pesanan masuk, riwayat pembelian |
| POST | `/orders/{id}/accept\|reject\|complete\|cancel` | Proses pesanan |
| GET/POST | `/orders/{id}/chat` | Chat pesanan |
| GET | `/chats` | Daftar chat |
| GET/POST | `/profile` | Lihat dan edit profil |

## Dokumentasi & Pengujian
- Rancangan (Fase 1): [`docs/`](docs/) — ERD, skema database, daftar halaman/route, design system, tahapan fase, referensi desain.
- Pengujian (Fase 8): [`docs/TESTING.md`](docs/TESTING.md) dan [`tests/README.md`](tests/README.md). Hasil terakhir: **91 pemeriksaan lulus**.

## Keamanan
PDO prepared statements, `password_hash`/`password_verify`, validasi input di Controller, `htmlspecialchars` untuk semua output, token CSRF di setiap form POST, folder `app/`, `config/`, `database/`, `routes/` ditutup dari akses browser, validasi upload berdasarkan isi file (bukan ekstensi), pengecekan kepemilikan di setiap aksi edit/hapus/pesanan/chat, dan `session_regenerate_id` saat login.

## Catatan
- Fitur barter, payment gateway, kurir, rating, dan wishlist belum dibuat (sesuai ruang lingkup tugas).
- Pembayaran dan pengiriman dilakukan di luar aplikasi sesuai kesepakatan pembeli dan penjual.
- Mengubah `APP_DEBUG` di `public/index.php` menjadi `false` menyembunyikan detail error database.
