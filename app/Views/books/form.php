<div class="section-head mt-2">
    <h1 class="section-title"><?= $mode === 'create' ? 'Jual Buku' : 'Edit Buku' ?></h1>
    <a href="<?= url('/my-books') ?>" class="view-all">&larr; Listing saya</a>
</div>

<form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Kolom kiri: data buku -->
        <div class="col-12 col-lg-7">
            <div class="panel">
                <div class="mb-3">
                    <label class="form-label" for="title">Judul buku <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($book['title']) ?>" maxlength="200">
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'title']); ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="author">Penulis <span class="req">*</span></label>
                    <input type="text" id="author" name="author" class="form-control <?= isset($errors['author']) ? 'is-invalid' : '' ?>" value="<?= e($book['author']) ?>" maxlength="150">
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'author']); ?>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="category_id">Kategori <span class="req">*</span></label>
                        <select id="category_id" name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= (int) $book['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php partial('field_error', ['errors' => $errors, 'key' => 'category_id']); ?>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="condition">Kondisi <span class="req">*</span></label>
                        <select id="condition" name="condition" class="form-select <?= isset($errors['condition']) ? 'is-invalid' : '' ?>">
                            <?php foreach (conditions() as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $book['condition'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php partial('field_error', ['errors' => $errors, 'key' => 'condition']); ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="price">Harga <span class="req">*</span></label>
                    <div class="input-group <?= isset($errors['price']) ? 'is-invalid' : '' ?>">
                        <span class="input-group-text">Rp</span>
                        <input type="text" inputmode="numeric" id="price" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= e((string) $book['price']) ?>" placeholder="35000">
                    </div>
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'price']); ?>
                </div>

                <div class="mb-0">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="5" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" maxlength="2000" placeholder="Contoh: halaman utuh, ada sedikit coretan di bab 2, cetakan 2015."><?= e((string) $book['description']) ?></textarea>
                    <?php partial('field_error', ['errors' => $errors, 'key' => 'description']); ?>
                </div>
            </div>
        </div>

        <!-- Kolom kanan: upload cover -->
        <div class="col-12 col-lg-5">
            <div class="panel">
                <label class="form-label">Foto cover</label>
                <label for="image" class="dropzone" id="dropzone">
                    <div id="dz-empty" class="<?= !empty($book['image']) ? 'd-none' : '' ?>">
                        <i class="bi bi-cloud-arrow-up dz-icon"></i>
                        <div>Tarik &amp; lepas gambar, atau <u>pilih file</u></div>
                        <small class="text-muted">JPG, PNG, atau WebP · maksimal 2 MB</small>
                    </div>
                    <img id="dz-preview" class="<?= empty($book['image']) ? 'd-none' : '' ?>" alt="Pratinjau cover"
                         src="<?= !empty($book['image']) ? e(cover_url($book['image'])) : '' ?>">
                </label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="d-none">
                <?php partial('field_error', ['errors' => $errors, 'key' => 'image']); ?>
                <div class="invalid-feedback d-block" id="dz-error"></div>
                <?php if ($mode === 'edit'): ?>
                    <div class="form-text">Kosongkan jika tidak ingin mengganti cover.</div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-sell flex-grow-1"><?= $mode === 'create' ? 'Pasang untuk Dijual' : 'Simpan Perubahan' ?></button>
                <a href="<?= url('/my-books') ?>" class="btn btn-ghost">Batal</a>
            </div>
        </div>
    </div>
</form>
