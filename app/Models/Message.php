<?php
class Message
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function forOrder(int $orderId): array
    {
        $st = $this->db->prepare(
            'SELECT m.*, u.name AS sender_name FROM messages m
             JOIN users u ON u.id = m.sender_id
             WHERE m.order_id = :id ORDER BY m.id ASC'
        );
        $st->execute(['id' => $orderId]);
        return $st->fetchAll();
    }

    public function add(int $orderId, int $senderId, ?string $text, ?string $image): void
    {
        $this->db->prepare(
            'INSERT INTO messages (order_id, sender_id, message, image) VALUES (:o, :s, :m, :i)'
        )->execute(['o' => $orderId, 's' => $senderId, 'm' => $text, 'i' => $image]);
    }

    /** Daftar percakapan milik user (satu percakapan = satu pesanan). */
    public function conversations(int $userId): array
    {
        $st = $this->db->prepare(
            'SELECT o.id AS order_id, o.status, b.title, b.image,
                    IF(o.buyer_id = :u1, se.name, bu.name) AS other_name,
                    (SELECT m.message    FROM messages m WHERE m.order_id = o.id ORDER BY m.id DESC LIMIT 1) AS last_message,
                    (SELECT m.image      FROM messages m WHERE m.order_id = o.id ORDER BY m.id DESC LIMIT 1) AS last_image,
                    (SELECT m.created_at FROM messages m WHERE m.order_id = o.id ORDER BY m.id DESC LIMIT 1) AS last_at,
                    o.created_at
             FROM orders o
             JOIN books b  ON b.id  = o.book_id
             JOIN users bu ON bu.id = o.buyer_id
             JOIN users se ON se.id = o.seller_id
             WHERE o.buyer_id = :u2 OR o.seller_id = :u3'
        );
        $st->execute(['u1' => $userId, 'u2' => $userId, 'u3' => $userId]);
        $rows = $st->fetchAll();

        // Percakapan paling baru di atas
        usort($rows, fn($a, $b) => strcmp($b['last_at'] ?? $b['created_at'], $a['last_at'] ?? $a['created_at']));
        return $rows;
    }

    /** Nama file gambar chat dari semua pesanan sebuah buku (untuk dibersihkan saat buku dihapus). */
    public function imagesForBook(int $bookId): array
    {
        $st = $this->db->prepare(
            'SELECT m.image FROM messages m
             JOIN orders o ON o.id = m.order_id
             WHERE o.book_id = :id AND m.image IS NOT NULL'
        );
        $st->execute(['id' => $bookId]);
        return $st->fetchAll(PDO::FETCH_COLUMN);
    }
}
