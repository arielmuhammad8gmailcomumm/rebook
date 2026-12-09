-- REBOOK - Data contoh untuk demo (OPSIONAL). Jalankan SETELAH rebook.sql.
-- Semua akun contoh memakai password: password123
USE rebook;

INSERT INTO users (id, name, email, password, phone, city, address) VALUES
(1, 'Budi Santoso', 'budi@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567801', 'Malang',   'Jl. Veteran, Malang'),
(2, 'Siti Rahma',   'siti@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567802', 'Surabaya', NULL),
(3, 'Andi Pratama', 'andi@rebook.test', '$2y$10$RZprMuWsOD/737l9JVAUKeCX1WuI09J.slJAh3L/O4SgonwZSxhju', '081234567803', 'Malang',   NULL);

INSERT INTO books (user_id, category_id, title, author, description, price, `condition`, status, created_at) VALUES
(1, 1, 'Laskar Pelangi',             'Andrea Hirata',   'Novel inspiratif tentang sepuluh anak Belitung. Halaman utuh, tidak ada coretan.', 35000, 'baik',         'available', NOW() - INTERVAL 1 DAY),
(1, 7, 'Atomic Habits',              'James Clear',     'Edisi bahasa Indonesia. Ada sedikit stabilo di bab 3.',                              60000, 'seperti_baru', 'available', NOW() - INTERVAL 2 DAY),
(1, 4, 'Algoritma dan Pemrograman',  'Rinaldi Munir',   'Buku kuliah Informatika, cetakan 2016.',                                             45000, 'cukup',        'available', NOW() - INTERVAL 3 DAY),
(2, 1, 'Bumi',                       'Tere Liye',       'Seri Bumi buku pertama. Kondisi sangat baik.',                                       40000, 'seperti_baru', 'available', NOW() - INTERVAL 4 DAY),
(2, 6, 'Rich Dad Poor Dad',          'Robert Kiyosaki', 'Cover sedikit lecet, isi lengkap.',                                                  50000, 'baik',         'available', NOW() - INTERVAL 5 DAY),
(2, 8, 'Sapiens',                    'Yuval Noah Harari','Edisi terjemahan. Tidak ada halaman hilang.',                                       85000, 'baik',         'available', NOW() - INTERVAL 6 DAY),
(3, 3, 'Matematika SMA Kelas XI',    'Tim Penyusun',    'Buku pelajaran, ada coretan pensil di beberapa halaman.',                            20000, 'ada_cacat',    'available', NOW() - INTERVAL 7 DAY),
(3, 2, 'Naruto Vol. 1',              'Masashi Kishimoto','Komik terjemahan, kondisi baik.',                                                    15000, 'baik',         'available', NOW() - INTERVAL 8 DAY),
(3, 9, 'Dongeng Nusantara',          'Tim Penyusun',    'Cocok untuk anak usia 5-9 tahun, gambar berwarna.',                                  25000, 'seperti_baru', 'available', NOW() - INTERVAL 9 DAY),
(1, 5, 'Fiqih Sunnah (Ringkasan)',   'Sayyid Sabiq',    'Edisi ringkas, halaman utuh.',                                                       55000, 'baik',         'available', NOW() - INTERVAL 10 DAY);
