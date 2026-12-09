<?php
class Order
{
    private PDO $db;

    // Pesanan + judul buku + data pembeli + data penjual
    private const BASE = 'SELECT o.*, b.title AS book_title, b.image AS book_image,
                                 bu.name AS buyer_name,  bu.city AS buyer_city,  bu.phone AS buyer_phone,
                                 se.name AS seller_name, se.city AS seller_city, se.phone AS seller_phone
                          FROM orders o
                          JOIN books b  ON b.id  = o.book_id
                          JOIN users bu ON bu.id = o.buyer_id
                          JOIN users se ON se.id = o.seller_id';

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE o.id = :id');
        $st->execute(['id' => $id]);
        return $st->fetch() ?: null;
    }

    public function incoming(int $sellerId): array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE o.seller_id = :id ORDER BY o.created_at DESC, o.id DESC');
        $st->execute(['id' => $sellerId]);
        return $st->fetchAll();
    }

    public function history(int $buyerId): array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE o.buyer_id = :id ORDER BY o.created_at DESC, o.id DESC');
        $st->execute(['id' => $buyerId]);
        return $st->fetchAll();
    }

    /** Pesanan yang masih berjalan (pending/accepted) untuk sebuah buku. */
    public function openForBook(int $bookId): ?array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE o.book_id = :id AND o.status IN ("pending","accepted") ORDER BY o.id DESC LIMIT 1');
        $st->execute(['id' => $bookId]);
        return $st->fetch() ?: null;
    }

    /** Apakah buku punya pesanan yang tidak boleh hilang (berjalan atau selesai)? */
    public function hasBlocking(int $bookId): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM orders WHERE book_id = :id AND status IN ("pending","accepted","completed")');
        $st->execute(['id' => $bookId]);
        return (int) $st->fetchColumn() > 0;
    }

    /**
     * Membuat pesanan baru. Mengunci baris buku supaya dua pembeli
     * tidak bisa memesan buku yang sama pada saat bersamaan.
     * @return int|string id pesanan, atau pesan error (string)
     */
    public function createForBook(int $bookId, int $buyerId): int|string
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT id, user_id, price, status FROM books WHERE id = :id FOR UPDATE');
            $st->execute(['id' => $bookId]);
            $book = $st->fetch();

            if (!$book) {
                $this->db->rollBack();
                return 'Buku tidak ditemukan.';
            }
            if ((int) $book['user_id'] === $buyerId) {
                $this->db->rollBack();
                return 'Kamu tidak bisa membeli bukumu sendiri.';
            }
            if ($book['status'] !== 'available') {
                $this->db->rollBack();
                return $book['status'] === 'sold' ? 'Buku ini sudah terjual.' : 'Buku ini sedang dipesan pembeli lain.';
            }

            $this->db->prepare(
                'INSERT INTO orders (book_id, buyer_id, seller_id, price) VALUES (:b, :buyer, :seller, :price)'
            )->execute(['b' => $bookId, 'buyer' => $buyerId, 'seller' => $book['user_id'], 'price' => $book['price']]);
            $orderId = (int) $this->db->lastInsertId();

            $this->db->prepare('UPDATE books SET status = "reserved" WHERE id = :id')->execute(['id' => $bookId]);
            $this->db->commit();
            return $orderId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Ubah status pesanan + status buku sekaligus (satu transaksi).
     * $from = status yang diizinkan sebelum perubahan, mencegah proses ganda.
     */
    public function changeStatus(int $orderId, int $bookId, array $from, string $newStatus, string $bookStatus): bool
    {
        $this->db->beginTransaction();
        try {
            $in = implode(',', array_fill(0, count($from), '?'));
            $st = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ? AND status IN ($in)");
            $st->execute(array_merge([$newStatus, $orderId], $from));

            if ($st->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }
            $this->db->prepare('UPDATE books SET status = :s WHERE id = :id')->execute(['s' => $bookStatus, 'id' => $bookId]);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function countPendingIncoming(int $sellerId): int
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM orders WHERE seller_id = :id AND status = "pending"');
        $st->execute(['id' => $sellerId]);
        return (int) $st->fetchColumn();
    }
}
