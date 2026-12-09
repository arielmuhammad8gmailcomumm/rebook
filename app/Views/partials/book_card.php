<?php /* $book */ ?>
<article class="book-card">
    <a href="<?= url('/books/' . (int) $book['id']) ?>"><?php partial('cover', ['book' => $book]); ?></a>
    <div class="book-info">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <span class="tag"><?= e($book['category_name']) ?></span>
            <?php if ($book['status'] !== 'available'): ?>
                <span class="status <?= status_class($book['status']) ?>"><?= book_status_label($book['status']) ?></span>
            <?php endif; ?>
        </div>
        <h3 class="book-title" title="<?= e($book['title']) ?>">
            <a href="<?= url('/books/' . (int) $book['id']) ?>"><?= e($book['title']) ?></a>
        </h3>
        <p class="book-author"><?= e($book['author']) ?></p>
        <p class="book-meta"><i class="bi bi-geo-alt"></i> <?= e($book['seller_city'] ?: 'Lokasi belum diisi') ?> · <?= e(condition_label($book['condition'])) ?></p>
        <div class="book-bottom">
            <strong class="price"><?= rupiah($book['price']) ?></strong>
            <a href="<?= url('/books/' . (int) $book['id']) ?>" class="btn btn-rebook btn-sm">Lihat Detail</a>
        </div>
    </div>
</article>
