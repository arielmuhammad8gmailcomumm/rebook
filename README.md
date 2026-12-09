<h1 align="center">📚 REBOOK — Marketplace Buku Bekas</h1>

<p align="center">
  Aplikasi jual-beli <b>buku fisik bekas</b> agar orang mudah menemukan buku murah di kota terdekat
  tanpa harus membeli baru, sehingga literasi lebih terjangkau.<br>
  Dibangun dengan <b>PHP Native (MVC sederhana)</b> + <b>MySQL (PDO)</b>, tanpa framework.
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white">
  <img alt="Data Demo" src="https://img.shields.io/badge/data%20demo-50%20buku-2ea44f">
</p>

> **Proyek tugas kuliah** (bukan untuk produksi). Data demo (50 buku + akun + pesanan + chat)
> **sudah disertakan** di repository, jadi tampilan langsung berisi setelah dijalankan.

---

## 📸 Tampilan Aplikasi

<table>
<tr>
<td width="50%"><img src="docs/screenshots/01-beranda.png" alt="Beranda"><br><sub><b>Beranda</b> — hero, kategori, buku di kota pengguna, buku terbaru & rekomendasi</sub></td>
<td width="50%"><img src="docs/screenshots/02-katalog.png" alt="Katalog"><br><sub><b>Katalog</b> — pencarian, filter kategori & kota, urutkan, paginasi (49 buku)</sub></td>
</tr>
<tr>
<td><img src="docs/screenshots/03-katalog-kategori.png" alt="Katalog per kategori"><br><sub><b>Filter kategori</b> — contoh kategori Kuliah &amp; Akademik</sub></td>
<td><img src="docs/screenshots/04-detail-buku.png" alt="Detail buku"><br><sub><b>Detail buku</b> — cover, kondisi, lokasi, deskripsi &amp; tombol ajukan beli</sub></td>
</tr>
<tr>
<td><img src="docs/screenshots/05-listing-saya.png" alt="Listing saya"><br><sub><b>Listing Saya</b> — buku yang dijual pengguna</sub></td>
<td><img src="docs/screenshots/06-pesanan-masuk.png" alt="Pesanan masuk"><br><sub><b>Pesanan Masuk</b> — terima / tolak / selesaikan (status pesanan)</sub></td>
</tr>
<tr>
<td><img src="docs/screenshots/07-riwayat-pesanan.png" alt="Riwayat pesanan"><br><sub><b>Riwayat</b> — pembelian dengan berbagai status</sub></td>
<td><img src="docs/screenshots/08-chat.png" alt="Chat"><br><sub><b>Chat per pesanan</b> — kontak penjual tampil setelah pesanan diterima</sub></td>
</tr>
<tr>
<td><img src="docs/screenshots/10-profil.png" alt="Profil"><br><sub><b>Profil</b> — lihat &amp; ubah data dasar</sub></td>
<td><img src="docs/screenshots/09-login.png" alt="Masuk"><br><sub><b>Masuk</b> — autentikasi dengan session &amp; CSRF</sub></td>
</tr>
</table>

---

## ✨ Fitur

- **Autentikasi**: register, login, logout (`password_hash`, regenerasi session, CSRF).
- **Beranda**: pencarian, buku terbaru, kategori, rekomendasi, dan buku dari kota pengguna.
- **Katalog**: cari judul/penulis, filter kategori & kota, urut (terbaru/terdekat/harga), paginasi.
- **Lokasi & kontak**: kota penjual tampil di tiap buku; kontak (HP/WhatsApp) muncul setelah pesanan diterima.
- **Jual buku**: tambah, edit, hapus, unggah cover (JPG/PNG/WebP maks 2 MB), "Listing Saya".
- **Pesanan**: ajukan beli, pesanan masuk, terima/tolak/selesaikan, batalkan, riwayat pembelian.
- **Chat** sederhana per pesanan (teks + gambar, non-realtime, refresh tiap 8 detik).
- **Profil**: lihat & edit informasi dasar.

---

## 🌱 Data Demo (Seed)

Repository ini menyertakan **`database/seed.sql`** yang mengisi database dengan data demo realistis
(menyerupai listing buku bekas: judul populer, harga & kondisi wajar) beserta **gambar cover**.

| Ringkasan | Jumlah |
|---|---|
| Pengguna (penjual & pembeli) | 8 |
| Kategori | 10 |
| Buku | 50 (49 tampil di katalog, 1 terjual) |
| Pesanan | 7 (pending, accepted, completed, rejected, cancelled) |
| Pesan chat | 8 |
| Cover buku | 50 (gambar dibuat khusus untuk demo) |

### Akun demo

Semua akun memakai password **`password123`**.

| Nama | Email | Kota |
|---|---|---|
| Budi Santoso | `budi@rebook.test` | Malang |
| Siti Rahma | `siti@rebook.test` | Surabaya |
| Andi Pratama | `andi@rebook.test` | Malang |
| Dewi Lestari | `dewi@rebook.test` | Bandung |
| Rizky Hidayat | `rizky@rebook.test` | Jakarta |
| Maya Anggraini | `maya@rebook.test` | Yogyakarta |
| Fajar Nugroho | `fajar@rebook.test` | Semarang |
| Nadia Putri | `nadia@rebook.test` | Medan |

> Tip untuk melihat banyak menu: login sebagai **Budi Santoso** (`budi@rebook.test`). Ia punya
> listing, pesanan masuk, riwayat, dan chat — persis seperti pada tangkapan layar di atas.

### Daftar 50 buku

<details>
<summary><b>Klik untuk melihat tabel lengkap 50 buku</b></summary>

| # | Judul | Penulis | Kategori | Kondisi | Harga | Kota | Penjual | Status |
|--:|---|---|---|---|---:|---|---|---|
| 1 | Laskar Pelangi | Andrea Hirata | Novel & Fiksi | Baik | Rp 35.000 | Malang | Budi Santoso | Dipesan |
| 2 | Bumi | Tere Liye | Novel & Fiksi | Seperti Baru | Rp 40.000 | Surabaya | Siti Rahma | Tersedia |
| 3 | Bumi Manusia | Pramoedya Ananta Toer | Novel & Fiksi | Baik | Rp 55.000 | Jakarta | Rizky Hidayat | Tersedia |
| 4 | Pulang | Leila S. Chudori | Novel & Fiksi | Baik | Rp 45.000 | Bandung | Dewi Lestari | Tersedia |
| 5 | Rindu | Tere Liye | Novel & Fiksi | Cukup | Rp 38.000 | Yogyakarta | Maya Anggraini | Tersedia |
| 6 | Ronggeng Dukuh Paruk | Ahmad Tohari | Novel & Fiksi | Baik | Rp 42.000 | Semarang | Fajar Nugroho | Tersedia |
| 7 | Cantik Itu Luka | Eka Kurniawan | Novel & Fiksi | Seperti Baru | Rp 60.000 | Jakarta | Rizky Hidayat | Tersedia |
| 8 | Sang Pemimpi | Andrea Hirata | Novel & Fiksi | Cukup | Rp 30.000 | Malang | Budi Santoso | Tersedia |
| 9 | Laut Bercerita | Leila S. Chudori | Novel & Fiksi | Seperti Baru | Rp 70.000 | Bandung | Dewi Lestari | Tersedia |
| 10 | Hujan | Tere Liye | Novel & Fiksi | Baik | Rp 35.000 | Malang | Budi Santoso | Dipesan |
| 11 | Naruto Vol. 1 | Masashi Kishimoto | Komik | Baik | Rp 15.000 | Malang | Andi Pratama | Tersedia |
| 12 | One Piece Vol. 1 | Eiichiro Oda | Komik | Baik | Rp 18.000 | Malang | Andi Pratama | Tersedia |
| 13 | Dragon Ball Vol. 1 | Akira Toriyama | Komik | Cukup | Rp 16.000 | Surabaya | Siti Rahma | Terjual |
| 14 | Detektif Conan Vol. 10 | Gosho Aoyama | Komik | Baik | Rp 17.000 | Malang | Budi Santoso | Tersedia |
| 15 | Doraemon Vol. 5 | Fujiko F. Fujio | Komik | Ada Cacat | Rp 12.000 | Medan | Nadia Putri | Tersedia |
| 16 | Si Juki: Lika Liku Anak Kos | Faza Meonk | Komik | Seperti Baru | Rp 25.000 | Yogyakarta | Maya Anggraini | Tersedia |
| 17 | Attack on Titan Vol. 1 | Hajime Isayama | Komik | Baik | Rp 20.000 | Jakarta | Rizky Hidayat | Tersedia |
| 18 | Linear Algebra and Its Applications | David C. Lay | Kuliah & Akademik | Ada Cacat | Rp 20.000 | Malang | Andi Pratama | Tersedia |
| 19 | Fisika Dasar SMA Kelas X | Tim Penyusun | Pelajaran Sekolah | Cukup | Rp 25.000 | Malang | Andi Pratama | Tersedia |
| 20 | Bahasa Inggris SMA Kelas XII | Tim Penyusun | Pelajaran Sekolah | Baik | Rp 18.000 | Surabaya | Siti Rahma | Tersedia |
| 21 | Kimia SMA Kelas XI | Michael Purba | Pelajaran Sekolah | Cukup | Rp 30.000 | Semarang | Fajar Nugroho | Tersedia |
| 22 | Biologi SMA Kelas X | Tim Penyusun | Pelajaran Sekolah | Baik | Rp 22.000 | Malang | Andi Pratama | Dipesan |
| 23 | Algoritma dan Pemrograman | Rinaldi Munir | Kuliah & Akademik | Cukup | Rp 45.000 | Malang | Budi Santoso | Tersedia |
| 24 | Struktur Data | Rinaldi Munir | Kuliah & Akademik | Baik | Rp 40.000 | Malang | Andi Pratama | Tersedia |
| 25 | Basis Data (Database Systems) | Connolly & Begg | Kuliah & Akademik | Baik | Rp 65.000 | Jakarta | Rizky Hidayat | Dipesan |
| 26 | Kalkulus Jilid 1 | Edwin J. Purcell | Kuliah & Akademik | Cukup | Rp 55.000 | Malang | Andi Pratama | Tersedia |
| 27 | Manajemen Pemasaran | Philip Kotler | Kuliah & Akademik | Baik | Rp 80.000 | Jakarta | Rizky Hidayat | Tersedia |
| 28 | The Concept of Law | H.L.A. Hart | Kuliah & Akademik | Baik | Rp 45.000 | Yogyakarta | Maya Anggraini | Tersedia |
| 29 | Akuntansi Dasar | Tim Penyusun | Kuliah & Akademik | Cukup | Rp 50.000 | Semarang | Fajar Nugroho | Tersedia |
| 30 | Fiqih Sunnah (Ringkasan) | Sayyid Sabiq | Agama | Baik | Rp 55.000 | Malang | Budi Santoso | Tersedia |
| 31 | Riyadhus Shalihin | Imam Nawawi | Agama | Baik | Rp 60.000 | Bandung | Dewi Lestari | Tersedia |
| 32 | Al-Qur'an Terjemahan & Tafsir Ringkas | Kementerian Agama | Agama | Seperti Baru | Rp 85.000 | Medan | Nadia Putri | Tersedia |
| 33 | Sirah Nabawiyah | Shafiyyurrahman al-Mubarakfuri | Agama | Baik | Rp 70.000 | Yogyakarta | Maya Anggraini | Tersedia |
| 34 | Rich Dad Poor Dad | Robert T. Kiyosaki | Bisnis & Keuangan | Baik | Rp 50.000 | Surabaya | Siti Rahma | Tersedia |
| 35 | The Psychology of Money | Morgan Housel | Bisnis & Keuangan | Seperti Baru | Rp 75.000 | Jakarta | Rizky Hidayat | Tersedia |
| 36 | The Intelligent Investor | Benjamin Graham | Bisnis & Keuangan | Baik | Rp 40.000 | Semarang | Fajar Nugroho | Tersedia |
| 37 | Bisnis Online ala Milenial | Tim Penyusun | Bisnis & Keuangan | Cukup | Rp 30.000 | Malang | Andi Pratama | Tersedia |
| 38 | Atomic Habits | James Clear | Pengembangan Diri | Seperti Baru | Rp 60.000 | Malang | Budi Santoso | Tersedia |
| 39 | Man's Search for Meaning | Viktor E. Frankl | Pengembangan Diri | Baik | Rp 45.000 | Bandung | Dewi Lestari | Tersedia |
| 40 | How to Win Friends and Influence People | Dale Carnegie | Pengembangan Diri | Cukup | Rp 50.000 | Surabaya | Siti Rahma | Tersedia |
| 41 | The 7 Habits of Highly Effective People | Stephen R. Covey | Pengembangan Diri | Baik | Rp 55.000 | Jakarta | Rizky Hidayat | Tersedia |
| 42 | Filosofi Teras | Henry Manampiring | Pengembangan Diri | Seperti Baru | Rp 65.000 | Yogyakarta | Maya Anggraini | Tersedia |
| 43 | Sapiens: Riwayat Singkat Umat Manusia | Yuval Noah Harari | Sains & Teknologi | Baik | Rp 85.000 | Surabaya | Siti Rahma | Tersedia |
| 44 | Homo Deus | Yuval Noah Harari | Sains & Teknologi | Baik | Rp 90.000 | Bandung | Dewi Lestari | Tersedia |
| 45 | A Brief History of Time | Stephen Hawking | Sains & Teknologi | Cukup | Rp 70.000 | Jakarta | Rizky Hidayat | Tersedia |
| 46 | Kosmos | Carl Sagan | Sains & Teknologi | Baik | Rp 75.000 | Semarang | Fajar Nugroho | Tersedia |
| 47 | Dongeng Nusantara | Tim Penyusun | Anak-anak | Seperti Baru | Rp 25.000 | Malang | Andi Pratama | Tersedia |
| 48 | Seri Cerita Anak: Si Kancil | Tim Penyusun | Anak-anak | Baik | Rp 20.000 | Medan | Nadia Putri | Tersedia |
| 49 | Ensiklopedia Anak: Tata Surya | Tim Penyusun | Anak-anak | Baik | Rp 45.000 | Malang | Budi Santoso | Tersedia |
| 50 | Buku Resep Masakan Nusantara | Tim Penyusun | Lainnya | Baik | Rp 35.000 | Surabaya | Siti Rahma | Tersedia |

</details>

> Cover buku adalah gambar ilustrasi yang dibuat khusus untuk demo (**bebas hak cipta**), tersimpan di
> `public/uploads/covers/` dan ikut di-commit sehingga tetap muncul di komputer lain.

---

## 🚀 Menjalankan (Laragon)

1. Pastikan **Laragon** terpasang (PHP 8.1+, MySQL 8, Apache). Ekstensi: `pdo_mysql`, `mbstring`, `fileinfo`.
2. Letakkan folder `REBOOK` di `C:\laragon\www\`.
3. Start Laragon (**Apache + MySQL**), klik kanan Laragon → **Reload** (agar `rebook.test` dibuat).
4. **Import database — urutannya penting:**
   1. Jalankan **`database/rebook.sql`** → membuat database `rebook`, tabel, dan 10 kategori.
   2. Jalankan **`database/seed.sql`** → mengisi **50 buku, 8 pengguna, 7 pesanan, 8 chat**.
   (Bisa lewat HeidiSQL atau phpMyAdmin.)
5. Buka **http://rebook.test** (atau `http://localhost/REBOOK`).
6. Login dengan `budi@rebook.test` / `password123` untuk melihat semua menu.

Jika perlu mengubah koneksi database, edit `config/database.php` (default: user `root`, password kosong).

> Untuk **mengulang** data demo, cukup jalankan `seed.sql` lagi (isi otomatis di-reset lalu diisi ulang).

### Kenapa data tidak hilang saat dibuka di laptop lain?

Database MySQL **tidak** ikut tersimpan di Git, jadi "data" disertakan dalam bentuk yang bisa dipulihkan:

- `database/rebook.sql` → **struktur** database & kategori.
- `database/seed.sql` → **seluruh data demo** (pengguna, 50 buku, pesanan, chat).
- `public/uploads/covers/*.jpg` → **50 gambar cover** yang dipakai seed (ikut di-commit).

Selama import `rebook.sql` lalu `seed.sql` dijalankan, tampilan akan **identik** dengan tangkapan layar
di atas — di laptop mana pun.

---

## 🗺️ ERD

```mermaid
erDiagram
    USERS ||--o{ BOOKS : "menjual"
    CATEGORIES ||--o{ BOOKS : "mengelompokkan"
    BOOKS ||--o{ ORDERS : "dipesan"
    USERS ||--o{ ORDERS : "buyer_id"
    USERS ||--o{ ORDERS : "seller_id"
    ORDERS ||--o{ MESSAGES : "punya chat"
    USERS ||--o{ MESSAGES : "sender_id"
```

Status buku: `available`, `reserved`, `sold`.
Status pesanan: `pending`, `accepted`, `rejected`, `completed`, `cancelled`.

### Alur pesanan

```
Ajukan beli (buku: reserved)
   ├─ penjual TOLAK    -> rejected   (buku: available)
   ├─ pembeli BATALKAN -> cancelled  (buku: available)
   └─ penjual TERIMA   -> accepted   (kontak terlihat)
          ├─ penjual SELESAIKAN     -> completed (buku: sold)
          └─ pembeli/penjual BATALKAN -> cancelled (buku: available)
```

---

## 🧭 Route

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

---

## 🗂️ Struktur Folder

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
├── docs/             ERD, skema DB, route, desain, setup, pengujian, screenshots, referensi desain
└── tests/            e2e.py (pengujian otomatis)
```

---

## 🔒 Keamanan

PDO prepared statements, `password_hash`/`password_verify`, validasi input di Controller,
`htmlspecialchars` untuk semua output, token **CSRF** di setiap form POST, folder
`app/`, `config/`, `database/`, `routes/` ditutup dari akses browser, validasi upload berdasarkan
isi file (bukan ekstensi), pengecekan kepemilikan di setiap aksi edit/hapus/pesanan/chat, serta
`session_regenerate_id` saat login.

---

## 🧪 Pengujian

Tersedia `tests/e2e.py` (skrip pengujian end-to-end). Lihat [`tests/README.md`](tests/README.md)
dan [`docs/TESTING.md`](docs/TESTING.md).

---

## 📝 Catatan

- Fitur barter, payment gateway, kurir, rating, dan wishlist belum dibuat (sesuai ruang lingkup tugas).
- Pembayaran & pengiriman disepakati di luar aplikasi.
- Mengubah `APP_DEBUG` di `public/index.php` menjadi `false` menyembunyikan detail error database.