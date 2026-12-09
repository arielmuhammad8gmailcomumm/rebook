-- REBOOK - Marketplace Buku Bekas
-- Cara import: HeidiSQL / phpMyAdmin (Laragon) -> jalankan seluruh file ini.
-- PERHATIAN: file ini menghapus tabel lama lalu membuatnya ulang (data ikut hilang).

CREATE DATABASE IF NOT EXISTS rebook CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rebook;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS messages, orders, books, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. USERS
CREATE TABLE users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    password   VARCHAR(255) NOT NULL,           -- hasil password_hash()
    phone      VARCHAR(20)  NULL,
    city       VARCHAR(80)  NULL,               -- kota, dipakai untuk lokasi buku
    address    TEXT         NULL,
    role       ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_city (city)
) ENGINE=InnoDB;

-- 2. CATEGORIES
CREATE TABLE categories (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(60)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

-- 3. BOOKS
-- Catatan: `condition` adalah kata khusus di MySQL, jadi SELALU pakai backtick.
CREATE TABLE books (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NOT NULL,          -- penjual
    category_id INT UNSIGNED NOT NULL,
    title       VARCHAR(200) NOT NULL,
    author      VARCHAR(150) NOT NULL,
    description TEXT         NULL,
    price       INT UNSIGNED NOT NULL,          -- rupiah, tanpa desimal
    `condition` ENUM('seperti_baru','baik','cukup','ada_cacat') NOT NULL DEFAULT 'baik',
    image       VARCHAR(255) NULL,              -- nama file di public/uploads/covers
    status      ENUM('available','reserved','sold') NOT NULL DEFAULT 'available',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_books_status (status),
    KEY idx_books_title (title),
    CONSTRAINT fk_books_user     FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. ORDERS
CREATE TABLE orders (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    book_id    INT UNSIGNED NOT NULL,
    buyer_id   INT UNSIGNED NOT NULL,
    seller_id  INT UNSIGNED NOT NULL,
    price      INT UNSIGNED NOT NULL,           -- harga saat dipesan
    status     ENUM('pending','accepted','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_orders_buyer (buyer_id),
    KEY idx_orders_seller (seller_id),
    CONSTRAINT fk_orders_book   FOREIGN KEY (book_id)   REFERENCES books(id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_buyer  FOREIGN KEY (buyer_id)  REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_seller FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. MESSAGES (chat sederhana per pesanan, dipakai di Fase 7)
CREATE TABLE messages (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id   INT UNSIGNED NOT NULL,
    sender_id  INT UNSIGNED NOT NULL,
    message    TEXT         NULL,
    image      VARCHAR(255) NULL,               -- nama file di public/uploads/chat
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_order (order_id),
    CONSTRAINT fk_messages_order  FOREIGN KEY (order_id)  REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data awal kategori
INSERT INTO categories (name) VALUES
('Novel & Fiksi'), ('Komik'), ('Pelajaran Sekolah'), ('Kuliah & Akademik'),
('Agama'), ('Bisnis & Keuangan'), ('Pengembangan Diri'), ('Sains & Teknologi'),
('Anak-anak'), ('Lainnya');
