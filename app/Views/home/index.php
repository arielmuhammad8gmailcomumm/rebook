<?php
// Data contoh HANYA untuk pratinjau desain (Fase 2). Di Fase 5 diganti data dari database.
$sample = [
    ['Laskar Pelangi',          'Andrea Hirata', 'Novel & Fiksi',      35000, 'Malang',   '#2B3A67'],
    ['Atomic Habits',           'James Clear',   'Pengembangan Diri',  60000, 'Surabaya', '#4C9A6A'],
    ['Algoritma dan Pemrograman','Rinaldi Munir', 'Kuliah & Akademik', 45000, 'Malang',   '#B5651D'],
];
?>

<!-- Hero -->
<section class="hero">
    <div>
        <span class="chip-soft"><i class="bi bi-geo-alt"></i> Cari buku di kotamu</span>
        <h1 class="hero-title">Buku bekas berkualitas,<br>harga lebih ramah.</h1>
        <p class="hero-text">Temukan buku yang kamu cari tanpa harus beli baru. Jual buku lamamu, dan bantu lebih banyak orang membaca.</p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= url('/books') ?>" class="btn btn-rebook">Jelajahi Buku</a>
            <a href="<?= url('/books/create') ?>" class="btn btn-ghost">Jual Bukumu</a>
        </div>
    </div>
    <div class="hero-art d-none d-lg-flex"><i class="bi bi-journal-richtext"></i></div>
</section>

<!-- Kategori (data nyata dari database -> membuktikan koneksi PDO jalan) -->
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

<!-- Pratinjau kartu buku (gaya "New Release" Readify) -->
<section class="mb-4">
    <div class="section-head">
        <h2 class="section-title">Buku Terbaru</h2>
        <span class="text-muted small">Pratinjau desain · data contoh</span>
    </div>
    <div class="row g-3">
        <?php foreach ($sample as [$title, $author, $cat, $price, $city, $color]): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <article class="book-card">
                <div class="book-cover" style="background: <?= $color ?>"><span><?= e($title) ?></span></div>
                <div class="book-info">
                    <span class="tag"><?= e($cat) ?></span>
                    <h3 class="book-title"><?= e($title) ?></h3>
                    <p class="book-author"><?= e($author) ?></p>
                    <p class="book-meta"><i class="bi bi-geo-alt"></i> <?= e($city) ?> · Kondisi Baik</p>
                    <div class="book-bottom">
                        <strong class="price"><?= rupiah($price) ?></strong>
                        <a href="#" class="btn btn-rebook btn-sm">Ajukan Beli</a>
                    </div>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
</section>
