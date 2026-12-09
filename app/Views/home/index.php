<!-- Hero -->
<section class="hero">
    <div>
        <span class="chip-soft"><i class="bi bi-geo-alt"></i> Temukan buku di kotamu</span>
        <h1 class="hero-title">Buku bekas berkualitas,<br>harga lebih ramah.</h1>
        <p class="hero-text">Tidak perlu beli baru untuk bisa membaca. Cari buku bekas dari penjual terdekat, atau jual buku lamamu dan bantu lebih banyak orang membaca.</p>
        <form action="<?= url('/books') ?>" method="get" class="hero-search">
            <input type="search" name="q" class="form-control" placeholder="Judul atau penulis buku…">
            <button class="btn btn-rebook" type="submit"><i class="bi bi-search"></i> Cari</button>
        </form>
    </div>
    <div class="hero-art d-none d-lg-flex"><i class="bi bi-journal-richtext"></i></div>
</section>

<!-- Kategori -->
<section class="mb-4">
    <div class="section-head">
        <h2 class="section-title">Kategori</h2>
        <a href="<?= url('/books') ?>" class="view-all">Lihat semua</a>
    </div>
    <div class="chips">
        <a href="<?= url('/books') ?>" class="chip active">Semua</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= url('/books?category=' . (int) $cat['id']) ?>" class="chip"><?= e($cat['name']) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Buku di kota user (hanya jika login & ada isinya) -->
<?php if ($nearby): ?>
<section class="mb-4">
    <div class="section-head">
        <h2 class="section-title"><i class="bi bi-geo-alt-fill text-success"></i> Di <?= e(auth_user()['city']) ?></h2>
        <a href="<?= url('/books?city=' . urlencode(auth_user()['city'])) ?>" class="view-all">Lihat semua</a>
    </div>
    <div class="row g-3">
        <?php foreach ($nearby as $book): ?>
            <div class="col-12 col-md-6 col-xl-4"><?php partial('book_card', ['book' => $book]); ?></div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Buku terbaru -->
<section class="mb-4">
    <div class="section-head">
        <h2 class="section-title">Buku Terbaru</h2>
        <a href="<?= url('/books') ?>" class="view-all">Lihat semua</a>
    </div>
    <?php if ($latest): ?>
        <div class="row g-3">
            <?php foreach ($latest as $book): ?>
                <div class="col-12 col-md-6 col-xl-4"><?php partial('book_card', ['book' => $book]); ?></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="panel text-center text-muted">Belum ada buku. <a href="<?= url('/books/create') ?>">Jadilah yang pertama menjual!</a></div>
    <?php endif; ?>
</section>

<!-- Rekomendasi -->
<?php if ($recommended): ?>
<section class="mb-4">
    <div class="section-head">
        <h2 class="section-title">Rekomendasi</h2>
        <a href="<?= url('/books') ?>" class="view-all">Lihat semua</a>
    </div>
    <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-5">
        <?php foreach ($recommended as $book): ?>
            <div class="col"><?php partial('book_mini', ['book' => $book]); ?></div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
