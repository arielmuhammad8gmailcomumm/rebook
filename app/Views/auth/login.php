<div class="panel auth-card">
    <h1 class="h4 mb-1">Masuk</h1>
    <p class="text-muted mb-4">Masuk untuk membeli dan menjual buku bekas.</p>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form action="<?= url('/login') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e($old['email'] ?? '') ?>" autofocus>
            <?php partial('field_error', ['errors' => $errors, 'key' => 'email']); ?>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
            <?php partial('field_error', ['errors' => $errors, 'key' => 'password']); ?>
        </div>
        <button type="submit" class="btn btn-rebook w-100">Masuk</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">Belum punya akun? <a href="<?= url('/register') ?>">Daftar sekarang</a></p>
</div>
