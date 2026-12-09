<?php
$otherName  = $isBuyer ? $order['seller_name']  : $order['buyer_name'];
$otherPhone = $isBuyer ? $order['seller_phone'] : $order['buyer_phone'];
$showContact = in_array($order['status'], ['accepted', 'completed'], true);
?>
<div class="chat-box">
    <div class="chat-head">
        <a href="<?= url('/chats') ?>" class="btn btn-sm btn-ghost"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-grow-1 min-w-0">
            <strong><?= e($otherName) ?></strong>
            <div class="small text-muted text-truncate">
                <a href="<?= url('/books/' . (int) $order['book_id']) ?>"><?= e($order['book_title']) ?></a> · <?= rupiah($order['price']) ?>
            </div>
        </div>
        <span class="status <?= status_class($order['status']) ?>"><?= order_status_label($order['status']) ?></span>
    </div>

    <?php if ($showContact): ?>
        <div class="chat-notice"><i class="bi bi-telephone"></i> Kontak <?= $isBuyer ? 'penjual' : 'pembeli' ?>: <strong><?= e($otherPhone ?: '-') ?></strong>
            <?php if ($w = wa_link($otherPhone)): ?> · <a href="<?= e($w) ?>" target="_blank" rel="noopener">Buka WhatsApp</a><?php endif; ?></div>
    <?php else: ?>
        <div class="chat-notice"><i class="bi bi-lock"></i> Nomor HP baru terlihat setelah pesanan diterima penjual.</div>
    <?php endif; ?>

    <div class="chat-messages" id="chat-messages" data-url="<?= url('/orders/' . (int) $order['id'] . '/chat') ?>">
        <?php if (!$messages): ?>
            <div class="text-center text-muted small my-4">Belum ada pesan. Mulai percakapan untuk menanyakan kondisi buku atau kesepakatan COD.</div>
        <?php endif; ?>
        <?php foreach ($messages as $m): $mine = (int) $m['sender_id'] === $me; ?>
            <div class="bubble-row <?= $mine ? 'mine' : '' ?>">
                <div class="bubble">
                    <?php if ($m['image']): ?>
                        <a href="<?= e(cover_url($m['image'], 'chat')) ?>" target="_blank"><img src="<?= e(cover_url($m['image'], 'chat')) ?>" alt="Gambar chat" class="bubble-img" loading="lazy"></a>
                    <?php endif; ?>
                    <?php if ($m['message']): ?><div><?= nl2br(e($m['message'])) ?></div><?php endif; ?>
                    <div class="bubble-time"><?= e(date_id($m['created_at'])) ?> · <?= e(time_id($m['created_at'])) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($canSend): ?>
        <form action="<?= url('/orders/' . (int) $order['id'] . '/chat') ?>" method="post" enctype="multipart/form-data" class="chat-form" id="chat-form">
            <?= csrf_field() ?>
            <label for="chat-image" class="btn btn-ghost" title="Kirim gambar"><i class="bi bi-image"></i></label>
            <input type="file" id="chat-image" name="image" accept="image/jpeg,image/png,image/webp" class="d-none">
            <input type="text" name="message" id="chat-text" class="form-control" placeholder="Tulis pesan…" maxlength="1000" autocomplete="off">
            <button type="submit" class="btn btn-rebook"><i class="bi bi-send"></i></button>
        </form>
        <div class="chat-file small text-muted" id="chat-file"></div>
    <?php else: ?>
        <div class="chat-notice closed">Chat ditutup karena pesanan sudah <?= e(strtolower(order_status_label($order['status']))) ?>.</div>
    <?php endif; ?>
</div>
