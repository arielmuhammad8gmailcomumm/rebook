<?php
// Fungsi bantu kecil yang dipakai di Controller dan View.

/** Escape output agar aman dari XSS. */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** Membuat URL aplikasi: url('/books') -> http://rebook.test/books */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** URL file di folder public (css, js, uploads). */
function asset(string $path): string
{
    return url($path);
}

/** Path request tanpa folder dasar. Contoh: /books/5 */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
        $path = substr($path, strlen(BASE_URL));
    }
    $path = '/' . trim($path, '/');
    return $path === '' ? '/' : $path;
}

/** Menandai menu aktif di sidebar. */
function is_active(string $path): bool
{
    $current = request_path();
    return $path === '/' ? $current === '/' : str_starts_with($current, $path);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Render view di dalam layout. $data jadi variabel di view. */
function view(string $name, array $data = [], ?string $layout = 'main'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require APP_PATH . '/Views/' . $name . '.php';
    $content = ob_get_clean();

    if ($layout) {
        require APP_PATH . '/Views/layouts/' . $layout . '.php';
    } else {
        echo $content;
    }
}

/* ---------- Flash message (pesan sekali tampil) ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/* ---------- CSRF (melindungi form POST) ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    return isset($_POST['_token'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['_token']);
}

/* ---------- Login ---------- */
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return auth_user() !== null;
}

/* ---------- Format ---------- */
function rupiah(int|string $number): string
{
    return 'Rp ' . number_format((int) $number, 0, ',', '.');
}
