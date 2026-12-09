# Halaman & Route — REBOOK

Pola: `Router` mencocokkan **GET/POST** ke `Controller@method`, mendukung parameter seperti `/books/{id}`.
Setiap POST wajib menyertakan CSRF token (`<?= csrf_field() ?>`); Router menolak POST tanpa token.

## Halaman utama

| Halaman | Route | Method | Keterangan |
| --- | --- | --- | --- |
| Homepage | `/` | GET | Search, buku terbaru, kategori, rekomendasi, "Buku di kota Anda" |
| Katalog | `/books` | GET | Semua buku + cari judul + filter kategori + filter kota |
| Detail buku | `/books/{id}` | GET | Cover, info, harga, kota penjual, tombol **Ajukan Beli** |
| Register | `/register` | GET/POST | |
| Login | `/login` | GET/POST | |
| Logout | `/logout` | GET | |
| Jual buku | `/books/create` | GET/POST | Form + upload cover |
| Edit buku | `/books/{id}/edit` | GET/POST | |
| Hapus buku | `/books/{id}/delete` | POST | |
| My Listings | `/my-books` | GET | Buku milik sendiri |
| Ajukan beli | `/books/{id}/order` | POST | Buku → `reserved`, pesanan → `pending` |
| Pesanan masuk | `/orders/incoming` | GET | Terima / tolak / selesai |
| Riwayat pembelian | `/orders/history` | GET | Batalkan jika masih `pending` |
| Profil | `/profile` | GET/POST | Lihat & edit |
| Daftar chat | `/chats` | GET | Daftar percakapan |
| Ruang chat per pesanan | `/orders/{id}/chat` | GET | Aktif sejak `pending` sampai `completed` |
| Kirim pesan | `/orders/{id}/chat` | POST | Teks dan/atau gambar |

## Alur pengguna

1. **Pembeli:** homepage → cari/filter → detail → login → **Ajukan Beli** → buku `reserved`, pesanan `pending`.
2. **Penjual:** Pesanan Masuk → **Terima** (kontak pembeli muncul) atau **Tolak** (buku kembali `available`).
3. Bertemu/kirim di luar aplikasi → penjual klik **Selesaikan** → buku `sold`.
4. **Penjual:** Jual Buku → form + upload cover → muncul di My Listings → edit / hapus.

## Aturan akses

- Tidak bisa beli buku sendiri.
- Buku `sold` / `reserved` tidak bisa dipesan.
- Hanya penjual: terima / tolak / selesaikan.
- Hanya pembeli: batalkan.
- Nomor HP tampil hanya setelah `accepted`.

## Struktur MVC (referensi)

```
REBOOK/
├─ app/
│  ├─ Core/        Database.php, Router.php, helpers.php
│  ├─ Controllers/ HomeController, AuthController, BookController, OrderController,
│  │               ChatController, ProfileController
│  ├─ Models/      User, Book, Category, Order, Message
│  └─ Views/
│     ├─ layouts/  main.php (sidebar+navbar), auth.php (tanpa sidebar)
│     ├─ home/ books/ auth/ orders/ chats/ profile/
├─ config/         database.php
├─ database/       rebook.sql
├─ public/         index.php, css/style.css, js/app.js, uploads/ (+, uploads/chat/)
├─ routes/         web.php
└─ .htaccess (2 file: root + public/)
```

Helper: `e()`, `url()`, `view()`, `flash()`, `csrf_field()`, `rupiah()`.
