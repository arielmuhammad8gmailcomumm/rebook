<?php
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $st->execute(['id' => $id]);
        return $st->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $st->execute(['email' => $email]);
        return $st->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO users (name, email, password, phone, city)
             VALUES (:name, :email, :password, :phone, :city)'
        );
        $st->execute([
            'name'     => $d['name'],
            'email'    => $d['email'],
            'password' => password_hash($d['password'], PASSWORD_DEFAULT),
            'phone'    => $d['phone'],
            'city'     => $d['city'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $d): void
    {
        $st = $this->db->prepare(
            'UPDATE users SET name = :name, phone = :phone, city = :city, address = :address WHERE id = :id'
        );
        $st->execute([
            'name' => $d['name'], 'phone' => $d['phone'], 'city' => $d['city'],
            'address' => $d['address'], 'id' => $id,
        ]);
    }

    /** Statistik singkat untuk halaman profil. */
    public function stats(int $id): array
    {
        $st = $this->db->prepare(
            'SELECT
               (SELECT COUNT(*) FROM books  WHERE user_id   = :a) AS books,
               (SELECT COUNT(*) FROM orders WHERE seller_id = :b AND status = "completed") AS sold,
               (SELECT COUNT(*) FROM orders WHERE buyer_id  = :c AND status = "completed") AS bought'
        );
        $st->execute(['a' => $id, 'b' => $id, 'c' => $id]);
        return $st->fetch();
    }
}
