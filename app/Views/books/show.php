<?php $user = auth_user(); ?>

<nav class="crumb" aria-label="breadcrumb">
    <a href="<?= url('/books') ?>">Katalog</a> <i class="bi bi-chevron-right"></i>
    <a href="<?= url('/books?category=' . (int) $book['category_id']) ?>"><?= e($book['category_name']) ?></a> <i class="bi bi-chevron-right"></i>
    <span><?= e($book['title']) ?></span>
</nav>

<h1 class="detail-title"><?= e($book['title']) ?></h1>
<p class="detail-author">oleh <strong><?= e($book['author']) ?></strong></p>

<div class="row g-4 mt-1">
    <!-- Cover -->
    <div class="col-12 col-md-4 col-xl-3">
        <?php partial('cover', ['book' => $book, 'class' => 'book-cover-lg']); ?>
    </div>

    <!-- Info -->
    <div class="col-12 col-md-8 col-xl-5">
        <dl class="info-list">
            <div><dt>Kategori</dt><dd><a href="<?= url('/books?category=' . (int) $book['category_id']) ?>"><?= e($book['category_name']) ?></a></dd></div>
            <div><dt>Kondisi</dt><dd><?= e(condition_label($book['condition'])) ?></dd></div>
            <div><dt>Status</dt><dd><span class="status <?= status_class($book['status']) ?>"><?= book_status_label($book['status']) ?></span></dd></div>
            <div><dt>Lokasi</dt><dd><i class="bi bi-geo-alt"></i> <?= e($book['seller_city'] ?: 'Belum diisi') ?></dd></div>
            <div><dt>Penjual</dt><dd><?= e($book['seller_name']) ?></dd></div>
            <div><dt>Dipasang</dt><dd><?= e(date_id($book['created_at'])) ?></dd></div>
        </dl>

        <h2 class="h6 mt-4">Deskripsi</h2>
        <p class="detail-desc"><?= $book['description'] ? nl2br(e($book['description'])) : '<span class="text-muted">Penjual tidak menambahkan deskripsi.</span>' ?></p>
    </div>

    <!-- Kotak harga -->
    <div class="col-12 col-xl-4">
        <aside class="buy-box">
            <div class="buy-price"><?= rupiah($book['price']) ?></div>

            <?php if ($isOwner): ?>
                <div class="alert alert-info py-2 small">Ini bukumu sendiri.</div>
                <?php if ($book['status'] === 'available'): ?>
                    <a href="<?= url('/books/' . (int) $book['id'] . '/edit') ?>" class="btn btn-rebook w-100 mb-2"><i class="bi bi-pencil"></i> Edit Buku</a>
                    <form action="<?= url('/books/' . (int) $book['id'] . '/delete') ?>" method="post" data-confirm="Hapus buku ini? Tindakan tidak bisa dibatalkan.">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-trash"></i> Hapus</button>
                    </form>
                <?php elseif ($openOrder): ?>
                    <a href="<?= url('/orders/incoming') ?>" class="btn btn-rebook w-100 mb-2">Lihat Pesanan Masuk</a>
                <?php endif; ?>

            <?php elseif ($book['status'] === 'available'): ?>
                <?php if ($user): ?>
                    <form action="<?= url('/books/' . (int) $book['id'] . '/order') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-rebook w-100 mb-2">Ajukan Beli</button>
                    </form>
                <?php else: ?>
                    <a href="<?= url('/login') ?>" class="btn btn-rebook w-100 mb-2">Masuk untuk Membeli</a>
                <?php endif; ?>

            <?php elseif ($openOrder): ?>
                <a href="<?= url('/orders/' . (int) $openOrder['id'] . '/chat') ?>" class="btn btn-rebook w-100 mb-2"><i class="bi bi-chat-dots"></i> Buka Chat Pesanan</a>
            <?php else: ?>
                <button class="btn btn-secondary w-100 mb-2" disabled><?= $book['status'] === 'sold' ? 'Sudah Terjual' : 'Sedang Dipesan' ?></button>
            <?php endif; ?>

            <ul class="buy-notes">
                <li><i class="bi bi-cash-coin"></i><span><strong>Pembayaran</strong> disepakati langsung dengan penjual.</span></li>
                <li><i class="bi bi-truck"></i><span><strong>Pengiriman / COD</strong> diatur di luar aplikasi.</span></li>
                <li><i class="bi bi-telephone"></i><span><strong>Kontak penjual</strong> muncul setelah pesananmu diterima.</span></li>
            </ul>
        </aside>
    </div>
</div>
