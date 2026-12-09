<?php /* $book (array), $class (opsional) */ $src = cover_url($book['image'] ?? null); ?>
<?php if ($src): ?>
    <div class="book-cover <?= e($class ?? '') ?>"><img src="<?= e($src) ?>" alt="Cover <?= e($book['title']) ?>" loading="lazy"></div>
<?php else: ?>
    <div class="book-cover <?= e($class ?? '') ?>" style="background: <?= cover_color($book['title']) ?>"><span><?= e($book['title']) ?></span></div>
<?php endif; ?>
