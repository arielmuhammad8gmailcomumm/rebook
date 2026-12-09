<?php
class BookController
{
    private const PER_PAGE = 9;

    /* ---------- Katalog (publik) ---------- */
    public function index(): void
    {
        $user = auth_user();
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filters = [
            'q'        => trim($_GET['q'] ?? ''),
            'category' => (int) ($_GET['category'] ?? 0),
            'city'     => trim($_GET['city'] ?? ''),
            'sort'     => $_GET['sort'] ?? '',
            'my_city'  => $user['city'] ?? '',
        ];

        $result = (new Book())->search($filters, $page, self::PER_PAGE);

        view('books/index', [
            'title'      => 'Katalog Buku',
            'books'      => $result['items'],
            'total'      => $result['total'],
            'page'       => $page,
            'pages'      => max(1, (int) ceil($result['total'] / self::PER_PAGE)),
            'filters'    => $filters,
            'categories' => (new Category())->all(),
            'cities'     => (new Book())->cities(),
        ]);
    }

    public function show(string $id): void
    {
        $book = (new Book())->find((int) $id);
        if (!$book) {
            abort(404, 'Buku tidak ditemukan atau sudah dihapus.');
        }

        $user      = auth_user();
        $isOwner   = $user && $user['id'] === (int) $book['user_id'];
        $openOrder = null;

        // Pesanan berjalan hanya relevan untuk penjual atau pembeli buku ini
        if ($user && $book['status'] === 'reserved') {
            $order = (new Order())->openForBook((int) $book['id']);
            if ($order && ($order['buyer_id'] == $user['id'] || $order['seller_id'] == $user['id'])) {
                $openOrder = $order;
            }
        }

        view('books/show', [
            'title'     => $book['title'],
            'book'      => $book,
            'isOwner'   => $isOwner,
            'openOrder' => $openOrder,
        ]);
    }

    /* ---------- Jual buku ---------- */
    public function create(): void
    {
        require_login();
        view('books/form', [
            'title'      => 'Jual Buku',
            'mode'       => 'create',
            'action'     => url('/books/create'),
            'book'       => ['title' => '', 'author' => '', 'category_id' => '', 'price' => '', 'condition' => 'baik', 'description' => '', 'image' => null],
            'errors'     => [],
            'categories' => (new Category())->all(),
        ]);
    }

    public function store(): void
    {
        $user = require_login();
        [$data, $errors] = $this->validate();

        [$image, $imgError] = Upload::image($_FILES['image'] ?? [], 'covers');
        if ($imgError) {
            $errors['image'] = $imgError;
        }

        if ($errors) {
            Upload::delete($image, 'covers');
            $this->renderForm('create', url('/books/create'), $data + ['image' => null], $errors, 'Jual Buku');
            return;
        }

        $id = (new Book())->create($data + ['user_id' => $user['id'], 'image' => $image]);
        flash('success', 'Buku berhasil dipasang untuk dijual.');
        redirect('/books/' . $id);
    }

    /* ---------- Edit ---------- */
    public function edit(string $id): void
    {
        $book = $this->ownedBook((int) $id);
        $this->renderForm('edit', url('/books/' . $book['id'] . '/edit'), $book, [], 'Edit Buku');
    }

    public function update(string $id): void
    {
        $book = $this->ownedBook((int) $id);
        [$data, $errors] = $this->validate();

        [$newImage, $imgError] = Upload::image($_FILES['image'] ?? [], 'covers');
        if ($imgError) {
            $errors['image'] = $imgError;
        }

        if ($errors) {
            Upload::delete($newImage, 'covers');
            $this->renderForm('edit', url('/books/' . $book['id'] . '/edit'), $data + ['image' => $book['image']], $errors, 'Edit Buku');
            return;
        }

        if ($newImage) {
            Upload::delete($book['image'], 'covers'); // buang cover lama
        }
        (new Book())->update((int) $book['id'], $data + ['image' => $newImage ?? $book['image']]);

        flash('success', 'Perubahan buku disimpan.');
        redirect('/books/' . $book['id']);
    }

    /* ---------- Hapus ---------- */
    public function delete(string $id): void
    {
        $book = $this->ownedBook((int) $id, false);

        if ((new Order())->hasBlocking((int) $book['id'])) {
            flash('danger', 'Buku ini punya pesanan yang sedang berjalan atau sudah selesai, jadi tidak bisa dihapus.');
            redirect('/my-books');
        }

        // Catat gambar chat dulu, karena pesan ikut terhapus bersama pesanan lamanya
        $chatImages = (new Message())->imagesForBook((int) $book['id']);

        (new Book())->delete((int) $book['id']);
        Upload::delete($book['image'], 'covers');
        foreach ($chatImages as $chatImage) {
            Upload::delete($chatImage, 'chat');
        }
        flash('success', 'Buku "' . $book['title'] . '" dihapus.');
        redirect('/my-books');
    }

    /* ---------- Listing milik sendiri ---------- */
    public function mine(): void
    {
        $user = require_login();
        view('books/mine', [
            'title' => 'Listing Saya',
            'books' => (new Book())->byUser($user['id']),
        ]);
    }

    /* ---------- Bagian privat ---------- */

    /** Ambil buku milik user yang sedang login, selain itu tolak (403/404). */
    private function ownedBook(int $id, bool $mustBeAvailable = true): array
    {
        $user = require_login();
        $book = (new Book())->find($id);

        if (!$book) {
            abort(404, 'Buku tidak ditemukan.');
        }
        if ((int) $book['user_id'] !== $user['id']) {
            abort(403, 'Kamu hanya bisa mengubah atau menghapus bukumu sendiri.');
        }
        if ($mustBeAvailable && $book['status'] !== 'available') {
            flash('warning', 'Buku yang sedang dipesan atau sudah terjual tidak bisa diedit.');
            redirect('/books/' . $book['id']);
        }
        return $book;
    }

    private function renderForm(string $mode, string $action, array $book, array $errors, string $title): void
    {
        view('books/form', [
            'title'      => $title,
            'mode'       => $mode,
            'action'     => $action,
            'book'       => $book,
            'errors'     => $errors,
            'categories' => (new Category())->all(),
        ]);
    }

    /** Validasi input form buku. @return array [data, errors] */
    private function validate(): array
    {
        $data = [
            'title'       => trim($_POST['title'] ?? ''),
            'author'      => trim($_POST['author'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'price'       => preg_replace('/\D/', '', $_POST['price'] ?? ''),
            'condition'   => $_POST['condition'] ?? '',
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = [];

        if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
            $errors['title'] = 'Judul wajib diisi (maksimal 200 karakter).';
        }
        if ($data['author'] === '' || mb_strlen($data['author']) > 150) {
            $errors['author'] = 'Penulis wajib diisi (maksimal 150 karakter).';
        }

        $validCategory = false;
        foreach ((new Category())->all() as $c) {
            if ((int) $c['id'] === $data['category_id']) $validCategory = true;
        }
        if (!$validCategory) {
            $errors['category_id'] = 'Pilih kategori yang tersedia.';
        }

        if ($data['price'] === '' || (int) $data['price'] < 1000 || (int) $data['price'] > 99999999) {
            $errors['price'] = 'Harga harus antara Rp 1.000 dan Rp 99.999.999.';
        }
        if (!array_key_exists($data['condition'], conditions())) {
            $errors['condition'] = 'Pilih kondisi buku.';
        }
        if (mb_strlen($data['description']) > 2000) {
            $errors['description'] = 'Deskripsi maksimal 2000 karakter.';
        }

        $data['price']       = (int) $data['price'];
        $data['description'] = $data['description'] === '' ? null : $data['description'];
        return [$data, $errors];
    }
}
