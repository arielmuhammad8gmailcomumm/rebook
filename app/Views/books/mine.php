<div class="section-head mt-2">
    <h1 class="section-title">Listing Saya</h1>
    <a href="<?= url('/books/create') ?>" class="btn btn-sell btn-sm"><i class="bi bi-plus-lg"></i> Jual Buku</a>
</div>

<?php if ($books): ?>
    <div class="list-panel">
        <?php foreach ($books as $book): ?>
            <div class="list-row">
                <a href="<?= url('/books/' . (int) $book['id']) ?>"><?php partial('cover', ['book' => $book, 'class' => 'book-cover-sm']); ?></a>
                <div class="list-main">
                    <a href="<?= url('/books/' . (int) $book['id']) ?>" class="list-title"><?= e($book['title']) ?></a>
                    <div class="text-muted small"><?= e($book['author']) ?> · <?= e($book['category_name']) ?> · <?= e(condition_label($book['condition'])) ?></div>
                    <div class="mt-1"><strong><?= rupiah($book['price']) ?></strong>
                        <span class="status <?= status_class($book['status']) ?> ms-2"><?= book_status_label($book['status']) ?></span></div>
                </div>
                <div class="list-actions">
                    <a href="<?= url('/books/' . (int) $book['id']) ?>" class="btn btn-ghost btn-sm">Lihat</a>
                    <?php if ($book['status'] === 'available'): ?>
                        <a href="<?= url('/books/' . (int) $book['id'] . '/edit') ?>" class="btn btn-rebook btn-sm">Edit</a>
                        <form action="<?= url('/books/' . (int) $book['id'] . '/delete') ?>" method="post" data-confirm="Hapus &quot;<?= e($book['title']) ?>&quot;?">
                            <?= csrf_field() ?>
                            <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="bi bi-journals empty-icon"></i>
        <h2 class="h5">Belum ada buku yang kamu jual</h2>
        <p class="text-muted">Punya buku yang sudah selesai dibaca? Pasang di sini agar orang lain bisa membacanya.</p>
        <a href="<?= url('/books/create') ?>" class="btn btn-sell">Jual Buku Pertamamu</a>
    </div>
<?php endif; ?>
