# Tahapan Pengerjaan — REBOOK

| Fase | Isi | Hasil | Status |
| --- | --- | --- | --- |
| 1 | Analisis referensi, finalisasi fitur, ERD, struktur MVC | Dokumen di folder `docs/` | Selesai |
| 2 | SQL, koneksi PDO, Router, struktur proyek, layout dasar | Halaman dasar tampil | Selesai |
| 3 | Register, login, logout | Bisa daftar dan masuk | Selesai |
| 4 | CRUD buku + upload cover | Bisa jual, edit, hapus | Selesai |
| 5 | Homepage, katalog, cari, filter, urut, paginasi | Tampilan sesuai desain | Selesai |
| 6 | Sistem pesanan | Alur beli sampai selesai | Selesai |
| 7 | Chat sederhana per pesanan (teks + gambar) | Kirim pesan per pesanan | Selesai |
| 8 | Profil, testing, perbaikan bug, README | Siap dikumpulkan | Selesai |

## Catatan

- Setelah permintaan **kota + chat sederhana**, urutan fase disesuaikan: Chat = Fase 7, Profil/testing/README = Fase 8.
- Tabel ada **5**: `users`, `categories`, `books`, `orders`, `messages`.
- **Wishlist** sengaja belum dibuat (opsional di prompt, dan butuh tabel baru sehingga perlu persetujuan).
- **Barter** hanya rencana pengembangan masa depan.

## Prinsip kerja

- Kode lengkap per file, tidak setengah jadi.
- Setiap fase diuji sebelum lanjut.
- Sederhana: tanpa framework, tanpa abstraksi berlebihan.
