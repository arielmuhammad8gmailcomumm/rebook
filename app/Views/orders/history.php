<div class="section-head mt-2">
    <h1 class="section-title">Riwayat Pembelian</h1>
    <span class="text-muted small">Buku yang kamu ajukan</span>
</div>
<?php if ($orders): ?>
    <div class="d-grid gap-3">
        <?php foreach ($orders as $order): partial('order_card', ['order' => $order, 'role' => 'buyer']); endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="bi bi-bag-check empty-icon"></i>
        <h2 class="h5">Belum ada riwayat pembelian</h2>
        <p class="text-muted">Temukan buku bekas yang kamu cari di katalog.</p>
        <a href="<?= url('/books') ?>" class="btn btn-rebook">Jelajahi Katalog</a>
    </div>
<?php endif; ?>
