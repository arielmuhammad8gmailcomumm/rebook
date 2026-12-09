<div class="section-head mt-2">
    <h1 class="section-title">Pesanan Masuk</h1>
    <span class="text-muted small">Pembeli yang mengajukan bukumu</span>
</div>
<?php if ($orders): ?>
    <div class="d-grid gap-3">
        <?php foreach ($orders as $order): partial('order_card', ['order' => $order, 'role' => 'seller']); endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="bi bi-inbox empty-icon"></i>
        <h2 class="h5">Belum ada pesanan masuk</h2>
        <p class="text-muted">Pesanan akan muncul di sini saat ada yang mengajukan pembelian bukumu.</p>
        <a href="<?= url('/my-books') ?>" class="btn btn-ghost">Lihat Listing Saya</a>
    </div>
<?php endif; ?>
