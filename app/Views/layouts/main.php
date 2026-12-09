<?php
$user = auth_user();

// Jumlah pesanan masuk yang menunggu (badge di sidebar). Aman jika database bermasalah.
$pendingCount = 0;
if ($user) {
    try { $pendingCount = (new Order())->countPendingIncoming($user['id']); } catch (Throwable $e) { /* abaikan */ }
}

// [path, ikon, label, tampil untuk: guest|user|all]
$menu = [
    ['/',               'bi-house-door', 'Beranda',   'all'],
    ['/books',          'bi-book',       'Katalog',   'all'],
    ['/my-books',       'bi-journals',   'Listing',   'user'],
    ['/orders/incoming','bi-inbox',      'Pesanan',   'user'],
    ['/orders/history', 'bi-bag-check',  'Riwayat',   'user'],
    ['/chats',          'bi-chat-dots',  'Chat',      'user'],
    ['/profile',        'bi-person',     'Profil',    'user'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'REBOOK') ?> · REBOOK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app">

    <!-- SIDEBAR (di mobile berubah jadi menu bawah) -->
    <aside class="sidebar">
        <a href="<?= url('/') ?>" class="brand" title="REBOOK">
            <i class="bi bi-book-half"></i>
            <span>rebook</span>
        </a>

        <nav class="side-nav">
            <?php foreach ($menu as [$path, $icon, $label, $who]):
                if ($who === 'user' && !$user) continue; ?>
                <a href="<?= url($path) ?>" class="side-link <?= is_active($path) ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?>"></i><span><?= $label ?></span>
                    <?php if ($path === '/orders/incoming' && $pendingCount > 0): ?><em class="side-badge"><?= $pendingCount ?></em><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="side-bottom">
            <?php if ($user): ?>
                <a href="<?= url('/logout') ?>" class="side-link" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
                </a>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="side-link <?= is_active('/login') ? 'active' : '' ?>">
                    <i class="bi bi-box-arrow-in-right"></i><span>Masuk</span>
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <!-- KONTEN -->
    <div class="main">
        <header class="topbar">
            <form action="<?= url('/books') ?>" method="get" class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Cari judul buku bekas…" aria-label="Cari buku">
            </form>

            <div class="topbar-actions">
                <?php if ($user): ?>
                    <span class="hello d-none d-md-inline">Halo, <strong><?= e($user['name']) ?></strong></span>
                    <a href="<?= url('/books/create') ?>" class="btn btn-sell"><i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Jual Buku</span></a>
                <?php else: ?>
                    <a href="<?= url('/login') ?>" class="btn btn-ghost">Masuk</a>
                    <a href="<?= url('/register') ?>" class="btn btn-rebook">Daftar</a>
                <?php endif; ?>
            </div>
        </header>

        <main class="content">
            <?php foreach (get_flash() as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </main>

        <footer class="footer">
            REBOOK · Buku bekas, cerita baru. Temukan buku di kota terdekatmu.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
