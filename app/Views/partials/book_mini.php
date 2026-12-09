<?php /* $book */ ?>
<a href="<?= url('/books/' . (int) $book['id']) ?>" class="book-mini">
    <?php partial('cover', ['book' => $book]); ?>
    <strong title="<?= e($book['title']) ?>"><?= e($book['title']) ?></strong>
    <small><?= e($book['author']) ?></small>
    <div class="mini-price"><?= rupiah($book['price']) ?></div>
    <small><i class="bi bi-geo-alt"></i> <?= e($book['seller_city'] ?: '-') ?></small>
</a>
