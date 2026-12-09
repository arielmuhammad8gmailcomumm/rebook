# Pengujian — REBOOK

## Otomatis (`tests/e2e.py`) — 91 pemeriksaan, semua lulus

Dijalankan di PHP 8.3 + MariaDB 10.11 dengan database bersih (`rebook.sql` + `seed.sql`). Log error PHP bersih.
Cara menjalankan: lihat [`../tests/README.md`](../tests/README.md).

| Area | Yang diperiksa |
| --- | --- |
| Halaman publik | `/`, `/books`, `/login`, `/register` = 200; halaman/buku tak ada = 404; CSS & JS terbaca; folder `config/` tidak bisa dibuka |
| Keamanan | POST tanpa token CSRF = 419; output `<script>` ter-escape; halaman butuh login mengarah ke `/login` |
| Auth | Validasi register, email ganda ditolak, login salah/benar, kota dirapikan, logout |
| Buku (CRUD) | Validasi form, tambah + cover, edit, hapus, My Listings; edit/hapus buku orang lain = 403; buku yang sedang dipesan tidak bisa diedit |
| Upload | File palsu (isi PHP berekstensi `.png`) ditolak; gambar > 2 MB ditolak; berlaku untuk cover dan chat |
| Katalog | Cari judul, filter kategori, filter kota, urut terdekat/termurah/termahal, halaman di luar jangkauan |
| Pesanan | Beli buku sendiri ditolak; buku `reserved`/`sold` tidak bisa dipesan; terima, tolak, selesaikan, batalkan; aksi ganda ditolak; pihak yang tidak berhak = 403 |
| Kontak | Nomor HP tersembunyi saat `pending`, tampil setelah `accepted`, tidak tampil untuk orang ketiga |
| Chat | Hanya pembeli/penjual pesanan itu; teks + gambar; pesan kosong dan > 1000 karakter ditolak; chat tertutup setelah pesanan selesai |
| Hapus buku | Ditolak bila ada pesanan berjalan/selesai; berhasil bila hanya ada pesanan ditolak/dibatalkan, dan gambar chat ikut terhapus dari disk |
| Profil | Lihat, validasi, update (nama & kota di sesi ikut berubah) |

## Manual (dilakukan di Laragon)

Pengujian otomatis tidak melihat tampilan di browser. Centang saat dijalankan di laptop:

- [ ] Beranda, katalog, detail buku, form jual, dan dashboard tampil rapi dan mirip gambar di `referensi-desain/`
- [ ] Tampilan mobile: sidebar berubah jadi menu bawah, tidak ada elemen terpotong
- [ ] Font Lora/Inter dan Bootstrap termuat (butuh internet)
- [ ] URL rapi (`/books/5`) jalan lewat `.htaccess` di `http://rebook.test`
- [ ] Alur lengkap sekali jalan: daftar → jual → akun lain beli → terima → chat gambar → selesaikan
