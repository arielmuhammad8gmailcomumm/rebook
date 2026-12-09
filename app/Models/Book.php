<?php
class Book
{
    private PDO $db;

    // Query dasar: buku + nama kategori + data penjual (nama & kota)
    private const BASE = 'SELECT b.*, c.name AS category_name, u.name AS seller_name, u.city AS seller_city
                          FROM books b
                          JOIN categories c ON c.id = b.category_id
                          JOIN users u      ON u.id = b.user_id';

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE b.id = :id');
        $st->execute(['id' => $id]);
        return $st->fetch() ?: null;
    }

    /** Buku terbaru yang masih tersedia. */
    public function latest(int $limit): array
    {
        return $this->fetchList(self::BASE . ' WHERE b.status = "available" ORDER BY b.created_at DESC, b.id DESC LIMIT :lim', [], $limit);
    }

    /** Rekomendasi sederhana: buku tersedia yang dipilih acak. */
    public function recommended(int $limit): array
    {
        return $this->fetchList(self::BASE . ' WHERE b.status = "available" ORDER BY RAND() LIMIT :lim', [], $limit);
    }

    /** Buku tersedia dari penjual di kota yang sama. */
    public function nearby(string $city, int $limit, int $excludeUserId = 0): array
    {
        return $this->fetchList(
            self::BASE . ' WHERE b.status = "available" AND u.city = :city AND b.user_id <> :uid
                           ORDER BY b.created_at DESC LIMIT :lim',
            ['city' => $city, 'uid' => $excludeUserId],
            $limit
        );
    }

    /**
     * Katalog: pencarian + filter + urutan + paginasi.
     * @return array ['items' => [...], 'total' => n]
     */
    public function search(array $f, int $page, int $perPage): array
    {
        $where  = ['b.status IN ("available","reserved")'];
        $params = [];

        if (($f['q'] ?? '') !== '') {
            $where[] = '(b.title LIKE :q1 OR b.author LIKE :q2)';
            $params['q1'] = $params['q2'] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $where[] = 'b.category_id = :cat';
            $params['cat'] = (int) $f['category'];
        }
        if (($f['city'] ?? '') !== '') {
            $where[] = 'u.city = :city';
            $params['city'] = $f['city'];
        }
        $whereSql = ' WHERE ' . implode(' AND ', $where);

        // Total data (untuk paginasi)
        $st = $this->db->prepare('SELECT COUNT(*) FROM books b JOIN users u ON u.id = b.user_id' . $whereSql);
        $st->execute($params);
        $total = (int) $st->fetchColumn();

        // Urutan
        $orderParams = [];
        if (($f['sort'] ?? '') === 'nearest' && !empty($f['my_city'])) {
            $order = ' ORDER BY (u.city = :mycity) DESC, b.created_at DESC';
            $orderParams['mycity'] = $f['my_city'];
        } elseif (($f['sort'] ?? '') === 'cheap') {
            $order = ' ORDER BY b.price ASC, b.id DESC';
        } elseif (($f['sort'] ?? '') === 'expensive') {
            $order = ' ORDER BY b.price DESC, b.id DESC';
        } else {
            $order = ' ORDER BY b.created_at DESC, b.id DESC';
        }

        $items = $this->fetchList(
            self::BASE . $whereSql . $order . ' LIMIT :lim OFFSET :off',
            $params + $orderParams,
            $perPage,
            ($page - 1) * $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    /** Daftar kota penjual yang punya buku di katalog. */
    public function cities(): array
    {
        return $this->db->query(
            'SELECT DISTINCT u.city FROM books b JOIN users u ON u.id = b.user_id
             WHERE b.status IN ("available","reserved") AND u.city IS NOT NULL AND u.city <> ""
             ORDER BY u.city'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function byUser(int $userId): array
    {
        return $this->fetchList(self::BASE . ' WHERE b.user_id = :uid ORDER BY b.created_at DESC, b.id DESC', ['uid' => $userId]);
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO books (user_id, category_id, title, author, description, price, `condition`, image)
             VALUES (:user_id, :category_id, :title, :author, :description, :price, :condition, :image)'
        );
        $st->execute($d);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $st = $this->db->prepare(
            'UPDATE books SET category_id = :category_id, title = :title, author = :author,
                    description = :description, price = :price, `condition` = :condition, image = :image
             WHERE id = :id'
        );
        $st->execute($d + ['id' => $id]);
    }

    /** Hapus buku beserta pesanan lama yang sudah ditolak/dibatalkan. */
    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM orders WHERE book_id = :id')->execute(['id' => $id]);
            $this->db->prepare('DELETE FROM books WHERE id = :id')->execute(['id' => $id]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Menjalankan SELECT dengan parameter biasa + LIMIT/OFFSET bertipe integer. */
    private function fetchList(string $sql, array $params, ?int $limit = null, int $offset = 0): array
    {
        $st = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $st->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        if ($limit !== null) {
            $st->bindValue(':lim', $limit, PDO::PARAM_INT);
            if (str_contains($sql, ':off')) {
                $st->bindValue(':off', $offset, PDO::PARAM_INT);
            }
        }
        $st->execute();
        return $st->fetchAll();
    }
}
