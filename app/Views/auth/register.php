<div class="panel auth-card">
    <h1 class="h4 mb-1">Buat Akun</h1>
    <p class="text-muted mb-4">Gratis. Satu akun bisa jadi pembeli sekaligus penjual.</p>

    <form action="<?= url('/register') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label" for="name">Nama lengkap <span class="req">*</span></label>
            <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($old['name'] ?? '') ?>" autofocus>
            <?php partial('field_error', ['errors' => $errors, 'key' => 'name']); ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Email <span class="req">*</span></label>
            <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($old['email'] ?? '') ?>">
            <?php partial('field_error', ['errors' => $errors, 'key' => 'email']); ?>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($old['phone'] ?? '') ?>" placeholder="081234567890">
                <?php partial('field_error', ['errors' => $errors, 'key' => 'phone']); ?>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="city">Kota <span class="req">*</span></label>
                <input type="text" id="city" name="city" list="city-list" class="form-control <?= isset($errors['city']) ? 'is-invalid' : '' ?>" value="<?= e($old['city'] ?? '') ?>" placeholder="Contoh: Malang">
                <datalist id="city-list">
                    <?php foreach (city_suggestions() as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?>
                </datalist>
                <?php partial('field_error', ['errors' => $errors, 'key' => 'city']); ?>
            </div>
        </div>
        <div class="form-text mb-3">Nomor HP hanya terlihat oleh lawan transaksi setelah pesanan diterima. Kota tampil di buku yang kamu jual agar pembeli sekitar mudah menemukannya.</div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label class="form-label" for="password">Password <span class="req">*</span></label>
                <input type="password" id="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                <?php partial('field_error', ['errors' => $errors, 'key' => 'password']); ?>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="password_confirm">Ulangi password <span class="req">*</span></label>
                <input type="password" id="password_confirm" name="password_confirm" class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>">
                <?php partial('field_error', ['errors' => $errors, 'key' => 'password_confirm']); ?>
            </div>
        </div>

        <button type="submit" class="btn btn-rebook w-100">Daftar</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="<?= url('/login') ?>">Masuk</a></p>
</div>
