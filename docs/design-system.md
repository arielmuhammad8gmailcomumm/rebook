# Design System — REBOOK

## Referensi

| Referensi | Yang diambil |
| --- | --- |
| **Readify** | Layout dashboard dengan sidebar ikon, search bar besar, kartu buku horizontal, chip kategori, baris "Rekomendasi" |
| **Colophon Books** | Halaman detail: cover besar di kiri, info di tengah, kotak harga + tombol aksi di kanan, breadcrumb, judul serif |
| **BookSwap** | Form jual buku dua kolom (field kiri, upload gambar kanan dengan preview), navbar sederhana dengan tombol "Create Listing" |

> Gambar referensi ada di folder [`referensi-desain/`](referensi-desain/README.md).

## Identitas visual

**Warna**

| Peran | Hex |
| --- | --- |
| Utama (biru tua) | `#2B3A67` |
| Latar (krem lembut) | `#F7F5F0` |
| Kartu | `#FFFFFF` (putih) |
| Aksen (tombol jual, status tersedia) | `#4C9A6A` |

**Tipografi**

- Judul: **Lora** (serif — kesan buku).
- Isi: **Inter** (mudah dibaca).

**Aturan komponen**

- Kartu putih, sudut membulat **12px**, bayangan tipis, banyak ruang kosong.
- Tanpa animasi berlebihan.
- **Responsive:** di mobile sidebar berubah jadi navbar atas + menu hamburger.
- **Perubahan dari referensi:** tombol "Add to Cart" → **"Ajukan Beli"** (tanpa keranjang / pembayaran).
  Rating, bintang, dan Gift Cards **tidak dipakai**.

## Aset

- Satu file `public/css/style.css` untuk seluruh gaya.
- Satu file `public/js/app.js` untuk preview gambar + toggle menu (opsional auto-refresh chat).
- Bootstrap via **CDN** (butuh internet saat dijalankan).

## Catatan verifikasi

Pengujian otomatis tidak mencakup tampilan visual. Saat menjalankan di Laragon, bandingkan warna, jarak, dan sidebar dengan gambar di `referensi-desain/`, lalu sesuaikan `public/css/style.css` bila perlu.
