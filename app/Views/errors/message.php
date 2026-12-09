<div class="empty-state">
    <div class="empty-code"><?= e($code ?? '') ?></div>
    <h1 class="h4 mb-2"><?= e($title ?? 'Oops') ?></h1>
    <p class="text-muted mb-4"><?= e($text ?? '') ?></p>
    <a href="<?= url('/') ?>" class="btn btn-rebook">Kembali ke Beranda</a>
</div>
