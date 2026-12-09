<?php
// Router untuk PHP built-in server (mode development tanpa Apache).
// Jalankan dari folder proyek:  php -S 127.0.0.1:8000 -t public router.php
// File statis (css/js/uploads) dilayani apa adanya; sisanya masuk ke front controller.

$publicDir = realpath(__DIR__ . '/public');
$uri       = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$file      = realpath($publicDir . $uri);

if ($uri !== '/' && $file !== false && is_file($file) && str_starts_with($file, $publicDir)) {
    return false; // biarkan server mengirim file statis
}

require $publicDir . '/index.php';
