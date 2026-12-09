# Pengujian otomatis

`e2e.py` menguji alur lengkap lewat HTTP (register → jual → beli → terima → selesai → chat → profil),
termasuk aturan akses, validasi, upload palsu/terlalu besar, dan escape XSS. Total **91 pemeriksaan**.

## Cara menjalankan (Laragon)

1. Import `database/rebook.sql` (database bersih; **menghapus data lama**). `seed.sql` boleh dilewati.
2. Pastikan `http://rebook.test` terbuka.
3. Butuh Python 3 + `requests`:
   ```
   pip install requests
   python tests/e2e.py
   ```
4. Alamat lain: `set REBOOK_URL=http://localhost/REBOOK` (Windows) lalu jalankan lagi.

Hasil akhir: `PASS 91  FAIL 0`. Tes membuat akun dan buku contoh baru tiap dijalankan
(email memakai penanda waktu), jadi aman diulang tanpa reset database.
