<?php
// Front controller: semua request masuk lewat file ini.

const BASE_PATH = __DIR__ . '/..';
const APP_PATH  = BASE_PATH . '/app';
const APP_DEBUG = true;            // ubah ke false jika sudah dikumpulkan/dipublikasikan

// Folder dasar URL. Kosong jika dibuka lewat http://rebook.test
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$rootDir   = preg_replace('#/public$#', '', $scriptDir);
$reqPath   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
define('BASE_URL', ($scriptDir !== '' && str_starts_with($reqPath, $scriptDir)) ? $scriptDir : $rootDir);

// Autoload sederhana untuk Core, Controllers, Models
spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Controllers', 'Models'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_PATH . '/Core/helpers.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

try {
    $router = new Router();
    require BASE_PATH . '/routes/web.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'], request_path());
} catch (PDOException $ex) {
    http_response_code(500);
    view('errors/message', [
        'title' => 'Database bermasalah',
        'code'  => '500',
        'text'  => APP_DEBUG
            ? 'Koneksi/query database gagal: ' . $ex->getMessage() . ' — pastikan MySQL Laragon menyala dan rebook.sql sudah di-import.'
            : 'Terjadi masalah pada database.',
    ]);
}
