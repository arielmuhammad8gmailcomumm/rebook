<div class="section-head mt-2">
    <h1 class="section-title">Chat</h1>
    <span class="text-muted small">Satu percakapan untuk setiap pesanan</span>
</div>
<?php if ($chats): ?>
    <div class="list-panel">
        <?php foreach ($chats as $c): ?>
            <a href="<?= url('/orders/' . (int) $c['order_id'] . '/chat') ?>" class="list-row chat-row">
                <?php partial('cover', ['book' => ['title' => $c['title'], 'image' => $c['image']], 'class' => 'book-cover-sm']); ?>
                <div class="list-main">
                    <div class="d-flex justify-content-between gap-2">
                        <span class="list-title"><?= e($c['other_name']) ?></span>
                        <span class="text-muted small"><?= $c['last_at'] ? e(date_id($c['last_at'])) : '' ?></span>
                    </div>
                    <div class="text-muted small text-truncate"><?= e($c['title']) ?></div>
                    <div class="small text-truncate">
                        <?php if ($c['last_image'] && !$c['last_message']): ?><i class="bi bi-image"></i> Gambar
                        <?php elseif ($c['last_message']): ?><?= e($c['last_message']) ?>
                        <?php else: ?><span class="text-muted">Belum ada pesan</span><?php endif; ?>
                    </div>
                </div>
                <span class="status <?= status_class($c['status']) ?>"><?= order_status_label($c['status']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="bi bi-chat-dots empty-icon"></i>
        <h2 class="h5">Belum ada percakapan</h2>
        <p class="text-muted">Chat dibuka otomatis saat kamu mengajukan pembelian atau ada yang memesan bukumu.</p>
    </div>
<?php endif; ?>
