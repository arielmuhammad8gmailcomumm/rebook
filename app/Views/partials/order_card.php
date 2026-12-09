<?php
/* $order, $role = 'seller' | 'buyer' */
$isSeller = $role === 'seller';
$otherName  = $isSeller ? $order['buyer_name']  : $order['seller_name'];
$otherCity  = $isSeller ? $order['buyer_city']  : $order['seller_city'];
$otherPhone = $isSeller ? $order['buyer_phone'] : $order['seller_phone'];
$showContact = in_array($order['status'], ['accepted', 'completed'], true);
$wa = $showContact ? wa_link($otherPhone, 'Halo, saya ' . ($isSeller ? 'penjual' : 'pembeli') . ' buku "' . $order['book_title'] . '" di REBOOK.') : null;
?>
<div class="order-card">
    <div class="d-flex gap-3">
        <a href="<?= url('/books/' . (int) $order['book_id']) ?>">
            <?php partial('cover', ['book' => ['title' => $order['book_title'], 'image' => $order['book_image']], 'class' => 'book-cover-sm']); ?>
        </a>
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <a href="<?= url('/books/' . (int) $order['book_id']) ?>" class="list-title"><?= e($order['book_title']) ?></a>
                <span class="status <?= status_class($order['status']) ?>"><?= order_status_label($order['status']) ?></span>
            </div>
            <div class="text-muted small mb-1">Pesanan #<?= (int) $order['id'] ?> · <?= e(date_id($order['created_at'])) ?> · <strong class="text-dark"><?= rupiah($order['price']) ?></strong></div>
            <div class="small"><?= $isSeller ? 'Pembeli' : 'Penjual' ?>: <strong><?= e($otherName) ?></strong>
                <?php if ($otherCity): ?><span class="text-muted">· <i class="bi bi-geo-alt"></i> <?= e($otherCity) ?></span><?php endif; ?></div>

            <?php if ($showContact): ?>
                <div class="contact-box mt-2">
                    <i class="bi bi-telephone"></i> <?= e($otherPhone ?: '-') ?>
                    <?php if ($wa): ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-sell btn-sm ms-2"><i class="bi bi-whatsapp"></i> WhatsApp</a><?php endif; ?>
                </div>
            <?php elseif ($order['status'] === 'pending'): ?>
                <div class="text-muted small mt-2"><i class="bi bi-lock"></i> Kontak tampil setelah pesanan diterima.</div>
            <?php endif; ?>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?= url('/orders/' . (int) $order['id'] . '/chat') ?>" class="btn btn-ghost btn-sm"><i class="bi bi-chat-dots"></i> Chat</a>

                <?php if ($isSeller && $order['status'] === 'pending'): ?>
                    <form action="<?= url('/orders/' . (int) $order['id'] . '/accept') ?>" method="post"><?= csrf_field() ?><button class="btn btn-sell btn-sm">Terima</button></form>
                    <form action="<?= url('/orders/' . (int) $order['id'] . '/reject') ?>" method="post" data-confirm="Tolak pesanan ini?"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm">Tolak</button></form>
                <?php endif; ?>

                <?php if ($isSeller && $order['status'] === 'accepted'): ?>
                    <form action="<?= url('/orders/' . (int) $order['id'] . '/complete') ?>" method="post" data-confirm="Tandai pesanan selesai dan buku terjual?"><?= csrf_field() ?><button class="btn btn-rebook btn-sm">Selesaikan</button></form>
                <?php endif; ?>

                <?php if ((!$isSeller && in_array($order['status'], ['pending', 'accepted'], true)) || ($isSeller && $order['status'] === 'accepted')): ?>
                    <form action="<?= url('/orders/' . (int) $order['id'] . '/cancel') ?>" method="post" data-confirm="Batalkan pesanan ini? Buku akan kembali tersedia."><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm">Batalkan</button></form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
