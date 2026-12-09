<?php
// Upload gambar dengan validasi tipe + ukuran.
class Upload
{
    private const ALLOWED = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    public const MAX_BYTES = 2 * 1024 * 1024; // 2 MB

    /**
     * @return array [nama_file|null, pesan_error|null]
     * Jika user tidak memilih file: [null, null].
     */
    public static function image(array $file, string $folder): array
    {
        $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($code === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
            return [null, 'Ukuran gambar maksimal 2 MB.'];
        }
        if ($code !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return [null, 'Upload gambar gagal. Coba lagi.'];
        }
        if ($file['size'] > self::MAX_BYTES) {
            return [null, 'Ukuran gambar maksimal 2 MB.'];
        }

        // Cek tipe dari ISI file (bukan dari nama/ekstensi yang bisa dipalsukan)
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime]) || @getimagesize($file['tmp_name']) === false) {
            return [null, 'Format gambar harus JPG, PNG, atau WebP.'];
        }

        $dir = BASE_PATH . '/public/uploads/' . $folder;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = bin2hex(random_bytes(10)) . '.' . self::ALLOWED[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return [null, 'Gagal menyimpan gambar di server.'];
        }
        return [$name, null];
    }

    public static function delete(?string $name, string $folder): void
    {
        if ($name) {
            $path = BASE_PATH . '/public/uploads/' . $folder . '/' . basename($name);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
