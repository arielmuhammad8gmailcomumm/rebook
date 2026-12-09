<div class="section-head mt-2">
    <h1 class="section-title">Profil Saya</h1>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="panel text-center">
            <div class="avatar"><?= e(mb_strtoupper(mb_substr($account['name'], 0, 1))) ?></div>
            <h2 class="h5 mb-0"><?= e($account['name']) ?></h2>
            <div class="text-muted small mb-3"><?= e($account['email']) ?></div>
            <div class="text-muted small mb-3"><i class="bi bi-geo-alt"></i> <?= e($account['city'] ?: 'Kota belum diisi') ?> · Bergabung <?= e(date_id($account['created_at'])) ?></div>
            <div class="stat-row">
                <div><strong><?= (int) $stats['books'] ?></strong><span>Buku dijual</span></div>
                <div><strong><?= (int) $stats['sold'] ?></strong><span>Terjual</span></div>
                <div><strong><?= (int) $stats['bought'] ?></strong><span>Dibeli</span></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <form action="<?= url('/profile') ?>" method="post" class="panel" novalidate>
            <?= csrf_field() ?>
            <h2 class="h6 mb-3">Informasi dasar</h2>

            <div class="mb-3">
                <label class="form-label" for="name">Nama lengkap <span class="req">*</span></label>
                <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($form['name']) ?>">
                <?php partial('field_error', ['errors' => $errors, 'key' => 'name']); ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" class="form-control" value="<?= e($account['email']) ?>" disabled>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e((string) $form['phone']) ?>">
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'phone']); ?>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="city">Kota <span class="req">*</span></label>
                    <input type="text" id="city" name="city" list="city-list" class="form-control <?= isset($errors['city']) ? 'is-invalid' : '' ?>" value="<?= e((string) $form['city']) ?>">
                    <datalist id="city-list"><?php foreach (city_suggestions() as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist>
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'city']); ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="address">Alamat</label>
                <textarea id="address" name="address" rows="3" class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" placeholder="Opsional. Patokan lokasi untuk COD."><?= e((string) $form['address']) ?></textarea>
                <?php partial('field_error', ['errors' => $errors, 'key' => 'address']); ?>
            </div>

            <button type="submit" class="btn btn-rebook">Simpan Perubahan</button>
        </form>
    </div>
</div>
