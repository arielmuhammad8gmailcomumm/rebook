-- REBOOK - Data demo (seed). Jalankan SETELAH rebook.sql.
-- Semua akun demo memakai password: password123
-- File ini dibuat otomatis; aman dijalankan berulang (menimpa data demo).
USE rebook;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE messages;
TRUNCATE TABLE orders;
TRUNCATE TABLE books;
TRUNCATE TABLE users;
TRUNCATE TABLE categories;
SET FOREIGN_KEY_CHECKS = 1;

-- Kategori
INSERT INTO categories (id, name) VALUES
(1, 'Novel & Fiksi'),
(2, 'Komik'),
(3, 'Pelajaran Sekolah'),
(4, 'Kuliah & Akademik'),
(5, 'Agama'),
(6, 'Bisnis & Keuangan'),
(7, 'Pengembangan Diri'),
(8, 'Sains & Teknologi'),
(9, 'Anak-anak'),
(10, 'Lainnya');

-- Pengguna (password: password123)
INSERT INTO users (id, name, email, password, phone, city, address) VALUES
(1, 'Budi Santoso', 'budi@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567801', 'Malang', 'Jl. Veteran No. 12, Malang'),
(2, 'Siti Rahma', 'siti@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567802', 'Surabaya', NULL),
(3, 'Andi Pratama', 'andi@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567803', 'Malang', 'Jl. Soekarno-Hatta No. 45, Malang'),
(4, 'Dewi Lestari', 'dewi@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567804', 'Bandung', NULL),
(5, 'Rizky Hidayat', 'rizky@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567805', 'Jakarta', 'Jl. Kemang Raya No. 8, Jakarta'),
(6, 'Maya Anggraini', 'maya@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567806', 'Yogyakarta', NULL),
(7, 'Fajar Nugroho', 'fajar@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567807', 'Semarang', NULL),
(8, 'Nadia Putri', 'nadia@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567808', 'Medan', 'Jl. Gatot Subroto No. 21, Medan');

-- Buku
INSERT INTO books (id, user_id, category_id, title, author, description, price, `condition`, image, status, created_at) VALUES
(1, 1, 1, 'Laskar Pelangi', 'Andrea Hirata', 'Novel Andrea Hirata cetakan lama. Halaman lengkap, tidak ada coretan. Cover sedikit kusam karena lama disimpan.', 35000, 'baik', 'laskar-pelangi.jpg', 'reserved', DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(2, 2, 1, 'Bumi', 'Tere Liye', 'Seri Bumi #1. Beli baru, hanya dibaca sekali. Mulus tanpa lipatan.', 40000, 'seperti_baru', 'bumi.jpg', 'available', DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(3, 5, 1, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Edisi Lentera Dipantara. Kertas agak menguning wajar, isi utuh dan jilid kuat.', 55000, 'baik', 'bumi-manusia.jpg', 'available', DATE_SUB(NOW(), INTERVAL 9 HOUR)),
(4, 4, 1, 'Pulang', 'Leila S. Chudori', 'Novel tebal, kondisi baik. Ada nama pemilik lama di halaman judul.', 45000, 'baik', 'pulang.jpg', 'available', DATE_SUB(NOW(), INTERVAL 12 HOUR)),
(5, 6, 1, 'Rindu', 'Tere Liye', 'Novel Tere Liye, cover sedikit kusam namun halaman lengkap dan bersih.', 38000, 'cukup', 'rindu.jpg', 'available', DATE_SUB(NOW(), INTERVAL 15 HOUR)),
(6, 7, 1, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Novel klasik Indonesia. Tidak ada halaman hilang, sedikit bercak usia.', 42000, 'baik', 'ronggeng-dukuh-paruk.jpg', 'available', DATE_SUB(NOW(), INTERVAL 18 HOUR)),
(7, 5, 1, 'Cantik Itu Luka', 'Eka Kurniawan', 'Cetakan terbaru, seperti baru. Belum pernah dipinjamkan ke siapa pun.', 60000, 'seperti_baru', 'cantik-itu-luka.jpg', 'available', DATE_SUB(NOW(), INTERVAL 21 HOUR)),
(8, 1, 1, 'Sang Pemimpi', 'Andrea Hirata', 'Sekuel Laskar Pelangi. Cover kusam, isi masih nyaman dibaca.', 30000, 'cukup', 'sang-pemimpi.jpg', 'available', DATE_SUB(NOW(), INTERVAL 24 HOUR)),
(9, 4, 1, 'Laut Bercerita', 'Leila S. Chudori', 'Kondisi sangat baik, hanya sekali baca. Disimpan rapi di rak tertutup.', 70000, 'seperti_baru', 'laut-bercerita.jpg', 'available', DATE_SUB(NOW(), INTERVAL 27 HOUR)),
(10, 1, 1, 'Hujan', 'Tere Liye', 'Novel Tere Liye, cover lumayan mulus. Ada tulisan kecil nama pemilik di awal.', 35000, 'baik', 'hujan.jpg', 'reserved', DATE_SUB(NOW(), INTERVAL 30 HOUR)),
(11, 3, 2, 'Naruto Vol. 1', 'Masashi Kishimoto', 'Komik terjemahan. Halaman lengkap, warna masih cerah.', 15000, 'baik', 'naruto-vol-1.jpg', 'available', DATE_SUB(NOW(), INTERVAL 33 HOUR)),
(12, 3, 2, 'One Piece Vol. 1', 'Eiichiro Oda', 'Komik One Piece volume awal. Kondisi baik, tidak ada sobekan.', 18000, 'baik', 'one-piece-vol-1.jpg', 'available', DATE_SUB(NOW(), INTERVAL 36 HOUR)),
(13, 2, 2, 'Dragon Ball Vol. 1', 'Akira Toriyama', 'Komik legendaris. Cover sedikit lecek, isi lengkap.', 16000, 'cukup', 'dragon-ball-vol-1.jpg', 'sold', DATE_SUB(NOW(), INTERVAL 39 HOUR)),
(14, 1, 2, 'Detektif Conan Vol. 10', 'Gosho Aoyama', 'Komik Detektif Conan. Halaman bersih, tidak ada coretan.', 17000, 'baik', 'conan-vol-10.jpg', 'available', DATE_SUB(NOW(), INTERVAL 42 HOUR)),
(15, 8, 2, 'Doraemon Vol. 5', 'Fujiko F. Fujio', 'Ada beberapa halaman lepas di tengah, tapi masih lengkap. Cocok untuk koleksi.', 12000, 'ada_cacat', 'doraemon-vol-5.jpg', 'available', DATE_SUB(NOW(), INTERVAL 45 HOUR)),
(16, 6, 2, 'Si Juki: Lika Liku Anak Kos', 'Faza Meonk', 'Komik lucu karya Faza Meonk. Seperti baru, masih ada plastik pembungkus.', 25000, 'seperti_baru', 'si-juki.jpg', 'available', DATE_SUB(NOW(), INTERVAL 48 HOUR)),
(17, 5, 2, 'Attack on Titan Vol. 1', 'Hajime Isayama', 'Manga AoT volume 1. Kondisi baik, sedikit bekas baca.', 20000, 'baik', 'attack-on-titan-vol-1.jpg', 'available', DATE_SUB(NOW(), INTERVAL 51 HOUR)),
(18, 3, 4, 'Linear Algebra and Its Applications', 'David C. Lay', 'Buku kuliah aljabar linear. Ada coretan pensil, masih terbaca jelas.', 20000, 'ada_cacat', 'linear-algebra.jpg', 'available', DATE_SUB(NOW(), INTERVAL 54 HOUR)),
(19, 3, 3, 'Fisika Dasar SMA Kelas X', 'Tim Penyusun', 'Buku fisika SMA. Cover lecek, isi lengkap.', 25000, 'cukup', 'fisika-sma-x.jpg', 'available', DATE_SUB(NOW(), INTERVAL 57 HOUR)),
(20, 2, 3, 'Bahasa Inggris SMA Kelas XII', 'Tim Penyusun', 'Buku bahasa Inggris kelas 12. Halaman bersih, tidak ada coretan.', 18000, 'baik', 'bahasa-inggris-xii.jpg', 'available', DATE_SUB(NOW(), INTERVAL 60 HOUR)),
(21, 7, 3, 'Kimia SMA Kelas XI', 'Michael Purba', 'Buku kimia favorit. Ada stabilo di beberapa bab.', 30000, 'cukup', 'kimia-sma-xi.jpg', 'available', DATE_SUB(NOW(), INTERVAL 63 HOUR)),
(22, 3, 3, 'Biologi SMA Kelas X', 'Tim Penyusun', 'Buku biologi bergambar berwarna. Kondisi baik, isi lengkap.', 22000, 'baik', 'biologi-sma-x.jpg', 'reserved', DATE_SUB(NOW(), INTERVAL 66 HOUR)),
(23, 1, 4, 'Algoritma dan Pemrograman', 'Rinaldi Munir', 'Buku kuliah Informatika cetakan 2016. Ada catatan di beberapa halaman.', 45000, 'cukup', 'algoritma-pemrograman.jpg', 'available', DATE_SUB(NOW(), INTERVAL 69 HOUR)),
(24, 3, 4, 'Struktur Data', 'Rinaldi Munir', 'Buku referensi struktur data. Kondisi baik, isi lengkap.', 40000, 'baik', 'struktur-data.jpg', 'available', DATE_SUB(NOW(), INTERVAL 72 HOUR)),
(25, 5, 4, 'Basis Data (Database Systems)', 'Connolly & Begg', 'Buku internasional, tebal. Kondisi baik, sedikit coretan highlight.', 65000, 'baik', 'basis-data.jpg', 'reserved', DATE_SUB(NOW(), INTERVAL 75 HOUR)),
(26, 3, 4, 'Kalkulus Jilid 1', 'Edwin J. Purcell', 'Buku kalkulus kuliah. Cover lecek, isi masih lengkap.', 55000, 'cukup', 'kalkulus-1.jpg', 'available', DATE_SUB(NOW(), INTERVAL 78 HOUR)),
(27, 5, 4, 'Manajemen Pemasaran', 'Philip Kotler', 'Buku teks manajemen pemasaran. Kondisi baik, tebal.', 80000, 'baik', 'manajemen-pemasaran.jpg', 'available', DATE_SUB(NOW(), INTERVAL 81 HOUR)),
(28, 6, 4, 'The Concept of Law', 'H.L.A. Hart', 'Buku filsafat hukum klasik. Tidak ada coretan, jilid kuat.', 45000, 'baik', 'the-concept-of-law.jpg', 'available', DATE_SUB(NOW(), INTERVAL 84 HOUR)),
(29, 7, 4, 'Akuntansi Dasar', 'Tim Penyusun', 'Buku akuntansi dengan contoh soal. Cover sedikit pudar.', 50000, 'cukup', 'akuntansi-dasar.jpg', 'available', DATE_SUB(NOW(), INTERVAL 87 HOUR)),
(30, 1, 5, 'Fiqih Sunnah (Ringkasan)', 'Sayyid Sabiq', 'Edisi ringkas, halaman utuh. Cocok untuk referensi harian.', 55000, 'baik', 'fiqih-sunnah.jpg', 'available', DATE_SUB(NOW(), INTERVAL 90 HOUR)),
(31, 4, 5, 'Riyadhus Shalihin', 'Imam Nawawi', 'Kumpulan hadis pilihan. Kondisi baik, tulisan jelas.', 60000, 'baik', 'riyadhus-shalihin.jpg', 'available', DATE_SUB(NOW(), INTERVAL 93 HOUR)),
(32, 8, 5, 'Al-Qur''an Terjemahan & Tafsir Ringkas', 'Kementerian Agama', 'Al-Qur''an terjemahan, seperti baru. Masih ada kotak penyimpanan.', 85000, 'seperti_baru', 'quran-terjemahan.jpg', 'available', DATE_SUB(NOW(), INTERVAL 96 HOUR)),
(33, 6, 5, 'Sirah Nabawiyah', 'Shafiyyurrahman al-Mubarakfuri', 'Sejarah hidup Nabi. Kondisi baik, tebal, nyaman dibaca.', 70000, 'baik', 'sirah-nabawiyah.jpg', 'available', DATE_SUB(NOW(), INTERVAL 99 HOUR)),
(34, 2, 6, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Buku keuangan klasik. Cover sedikit lecet, isi bersih.', 50000, 'baik', 'rich-dad-poor-dad.jpg', 'available', DATE_SUB(NOW(), INTERVAL 102 HOUR)),
(35, 5, 6, 'The Psychology of Money', 'Morgan Housel', 'Buku finansial populer, seperti baru. Beli, baca, lalu disimpan.', 75000, 'seperti_baru', 'psychology-of-money.jpg', 'available', DATE_SUB(NOW(), INTERVAL 105 HOUR)),
(36, 7, 6, 'The Intelligent Investor', 'Benjamin Graham', 'Panduan value investing klasik. Kondisi baik.', 40000, 'baik', 'the-intelligent-investor.jpg', 'available', DATE_SUB(NOW(), INTERVAL 108 HOUR)),
(37, 3, 6, 'Bisnis Online ala Milenial', 'Tim Penyusun', 'Buku bisnis online, ada coretan ide di margin.', 30000, 'cukup', 'bisnis-online.jpg', 'available', DATE_SUB(NOW(), INTERVAL 111 HOUR)),
(38, 1, 7, 'Atomic Habits', 'James Clear', 'Edisi bahasa Indonesia. Ada sedikit stabilo di bab 3.', 60000, 'seperti_baru', 'atomic-habits.jpg', 'available', DATE_SUB(NOW(), INTERVAL 114 HOUR)),
(39, 4, 7, 'Man''s Search for Meaning', 'Viktor E. Frankl', 'Buku psikologi bermakna. Kondisi baik, tidak ada coretan.', 45000, 'baik', 'mans-search-for-meaning.jpg', 'available', DATE_SUB(NOW(), INTERVAL 117 HOUR)),
(40, 2, 7, 'How to Win Friends and Influence People', 'Dale Carnegie', 'Buku pengembangan diri klasik. Cover kusam, isi lengkap.', 50000, 'cukup', 'how-to-win-friends.jpg', 'available', DATE_SUB(NOW(), INTERVAL 120 HOUR)),
(41, 5, 7, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Buku produktivitas. Kondisi baik, isi bersih.', 55000, 'baik', 'seven-habits.jpg', 'available', DATE_SUB(NOW(), INTERVAL 123 HOUR)),
(42, 6, 7, 'Filosofi Teras', 'Henry Manampiring', 'Stoikisme untuk anak muda. Seperti baru, belum banyak dibaca.', 65000, 'seperti_baru', 'filosofi-teras.jpg', 'available', DATE_SUB(NOW(), INTERVAL 126 HOUR)),
(43, 2, 8, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Edisi terjemahan. Tidak ada halaman hilang, sedikit bercak usia.', 85000, 'baik', 'sapiens.jpg', 'available', DATE_SUB(NOW(), INTERVAL 129 HOUR)),
(44, 4, 8, 'Homo Deus', 'Yuval Noah Harari', 'Lanjutan Sapiens. Kondisi baik, tebal.', 90000, 'baik', 'homo-deus.jpg', 'available', DATE_SUB(NOW(), INTERVAL 132 HOUR)),
(45, 5, 8, 'A Brief History of Time', 'Stephen Hawking', 'Buku sains populer. Cover lecek, isi masih jelas terbaca.', 70000, 'cukup', 'brief-history-of-time.jpg', 'available', DATE_SUB(NOW(), INTERVAL 135 HOUR)),
(46, 7, 8, 'Kosmos', 'Carl Sagan', 'Buku astronomi klasik. Kondisi baik, menakjubkan.', 75000, 'baik', 'kosmos.jpg', 'available', DATE_SUB(NOW(), INTERVAL 138 HOUR)),
(47, 3, 9, 'Dongeng Nusantara', 'Tim Penyusun', 'Kumpulan dongeng bergambar. Cocok usia 5-9 tahun, seperti baru.', 25000, 'seperti_baru', 'dongeng-nusantara.jpg', 'available', DATE_SUB(NOW(), INTERVAL 141 HOUR)),
(48, 8, 9, 'Seri Cerita Anak: Si Kancil', 'Tim Penyusun', 'Cerita anak bergambar. Halaman lengkap, warna cerah.', 20000, 'baik', 'si-kancil.jpg', 'available', DATE_SUB(NOW(), INTERVAL 144 HOUR)),
(49, 1, 9, 'Ensiklopedia Anak: Tata Surya', 'Tim Penyusun', 'Buku pengetahuan anak bergambar. Kondisi baik, penuh ilustrasi.', 45000, 'baik', 'ensiklopedia-tata-surya.jpg', 'available', DATE_SUB(NOW(), INTERVAL 147 HOUR)),
(50, 2, 10, 'Buku Resep Masakan Nusantara', 'Tim Penyusun', 'Kumpulan resep masakan. Halaman bersih, ada foto menu.', 35000, 'baik', 'resep-nusantara.jpg', 'available', DATE_SUB(NOW(), INTERVAL 150 HOUR));

-- Pesanan
INSERT INTO orders (id, book_id, buyer_id, seller_id, price, status, created_at) VALUES
(1, 1, 2, 1, 35000, 'pending', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(2, 10, 5, 1, 35000, 'accepted', DATE_SUB(NOW(), INTERVAL 26 HOUR)),
(3, 13, 1, 2, 16000, 'completed', DATE_SUB(NOW(), INTERVAL 140 HOUR)),
(4, 22, 1, 3, 22000, 'accepted', DATE_SUB(NOW(), INTERVAL 50 HOUR)),
(5, 25, 1, 5, 65000, 'pending', DATE_SUB(NOW(), INTERVAL 8 HOUR)),
(6, 33, 1, 6, 70000, 'rejected', DATE_SUB(NOW(), INTERVAL 90 HOUR)),
(7, 41, 1, 5, 55000, 'cancelled', DATE_SUB(NOW(), INTERVAL 30 HOUR));

-- Pesan chat
INSERT INTO messages (id, order_id, sender_id, message, image, created_at) VALUES
(1, 2, 5, 'Halo Pak Budi, buku Hujan masih ada?', NULL, DATE_SUB(NOW(), INTERVAL 1500 MINUTE)),
(2, 2, 1, 'Halo Rizky, masih ada. Bisa COD di Malang atau dikirim via JNE.', NULL, DATE_SUB(NOW(), INTERVAL 1480 MINUTE)),
(3, 2, 5, 'COD saja Pak. Besok sore saya ke Malang.', NULL, DATE_SUB(NOW(), INTERVAL 1460 MINUTE)),
(4, 2, 1, 'Siap, nanti saya kabari titik temunya ya.', NULL, DATE_SUB(NOW(), INTERVAL 1440 MINUTE)),
(5, 4, 1, 'Halo Kak Maya, buku Biologinya masih bagus kan?', NULL, DATE_SUB(NOW(), INTERVAL 2900 MINUTE)),
(6, 4, 6, 'Halo, masih bagus. Cuma ada nama pemilik di halaman pertama.', NULL, DATE_SUB(NOW(), INTERVAL 2880 MINUTE)),
(7, 4, 1, 'Oke, tidak masalah. Saya ambil ya.', NULL, DATE_SUB(NOW(), INTERVAL 2860 MINUTE)),
(8, 4, 6, 'Baik, terima kasih sudah order. Ditunggu ya.', NULL, DATE_SUB(NOW(), INTERVAL 2840 MINUTE));
