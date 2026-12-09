<div class="section-head mt-2">
    <div>
        <h1 class="section-title">Katalog Buku</h1>
        <p class="text-muted small mb-0">
            <?= (int) $total ?> buku ditemukan<?= $filters['q'] !== '' ? ' untuk "' . e($filters['q']) . '"' : '' ?>
        </p>
    </div>
</div>

<!-- Chip kategori -->
<div class="chips mb-3">
    <a href="<?= query_url('/books', ['category' => null, 'page' => null]) ?>" class="chip <?= !$filters['category'] ? 'active' : '' ?>">Semua</a>
    <?php foreach ($categories as $cat): ?>
        <a href="<?= query_url('/books', ['category' => $cat['id'], 'page' => null]) ?>"
           class="chip <?= $filters['category'] === (int) $cat['id'] ? 'active' : '' ?>"><?= e($cat['name']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Filter -->
<form method="get" action="<?= url('/books') ?>" class="filter-bar">
    <input type="hidden" name="category" value="<?= $filters['category'] ?: '' ?>">
    <input type="search" name="q" class="form-control" placeholder="Cari judul / penulis" value="<?= e($filters['q']) ?>">
    <select name="city" class="form-select" aria-label="Kota">
        <option value="">Semua kota</option>
        <?php foreach ($cities as $city): ?>
            <option value="<?= e($city) ?>" <?= strcasecmp($filters['city'], $city) === 0 ? 'selected' : '' ?>><?= e($city) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="sort" class="form-select" aria-label="Urutkan">
        <option value="">Terbaru</option>
        <?php if (auth_user() && auth_user()['city']): ?>
            <option value="nearest" <?= $filters['sort'] === 'nearest' ? 'selected' : '' ?>>Terdekat dari <?= e(auth_user()['city']) ?></option>
        <?php endif; ?>
        <option value="cheap" <?= $filters['sort'] === 'cheap' ? 'selected' : '' ?>>Termurah</option>
        <option value="expensive" <?= $filters['sort'] === 'expensive' ? 'selected' : '' ?>>Termahal</option>
    </select>
    <button class="btn btn-rebook" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
</form>

<?php if ($books): ?>
    <div class="row g-3">
        <?php foreach ($books as $book): ?>
            <div class="col-12 col-md-6 col-xl-4"><?php partial('book_card', ['book' => $book]); ?></div>
        <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
    <nav class="mt-4" aria-label="Halaman">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= query_url('/books', ['page' => $page - 1]) ?>">&laquo;</a></li>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= query_url('/books', ['page' => $i]) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= query_url('/books', ['page' => $page + 1]) ?>">&raquo;</a></li>
        </ul>
    </nav>
    <?php endif; ?>
<?php else: ?>
    <div class="empty-state">
        <i class="bi bi-search empty-icon"></i>
        <h2 class="h5">Buku tidak ditemukan</h2>
        <p class="text-muted">Coba kata kunci lain, ganti kategori, atau pilih "Semua kota".</p>
        <a href="<?= url('/books') ?>" class="btn btn-ghost">Reset filter</a>
    </div>
<?php endif; ?>
