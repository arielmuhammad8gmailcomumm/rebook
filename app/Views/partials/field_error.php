<?php /* $errors, $key */ if (!empty($errors[$key])): ?>
    <div class="invalid-feedback d-block"><?= e($errors[$key]) ?></div>
<?php endif; ?>
