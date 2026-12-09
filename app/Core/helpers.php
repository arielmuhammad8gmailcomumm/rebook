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

/* ======================= Fase 3-8: helper tambahan ======================= */

/** Menampilkan potongan view (partial) tanpa layout. */
function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require APP_PATH . '/Views/partials/' . $name . '.php';
}

/** Hentikan request dengan halaman error (403, 404, dst). */
function abort(int $code, string $text = ''): never
{
    $titles = [403 => 'Akses ditolak', 404 => 'Tidak ditemukan'];
    http_response_code($code);
    view('errors/message', [
        'title' => $titles[$code] ?? 'Terjadi kesalahan',
        'code'  => (string) $code,
        'text'  => $text,
    ]);
    exit;
}

/** Wajib login. Setelah login, user dikembalikan ke halaman tujuan. */
function require_login(): array
{
    $user = auth_user();
    if (!$user) {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            $_SESSION['intended'] = request_path();
        }
        flash('warning', 'Silakan masuk terlebih dahulu.');
        redirect('/login');
    }
    return $user;
}

/** Halaman khusus tamu (login/register). */
function require_guest(): void
{
    if (is_logged_in()) {
        redirect('/');
    }
}

/** Membuat URL dengan query string: query_url('/books', ['page' => 2]) */
function query_url(string $path, array $override = []): string
{
    $params = array_filter(
        array_merge($_GET, $override),
        fn($v) => $v !== null && $v !== ''
    );
    return url($path) . ($params ? '?' . http_build_query($params) : '');
}

/* ---------- Label ---------- */
function conditions(): array
{
    return [
        'seperti_baru' => 'Seperti Baru',
        'baik'         => 'Baik',
        'cukup'        => 'Cukup',
        'ada_cacat'    => 'Ada Cacat',
    ];
}

function condition_label(string $key): string
{
    return conditions()[$key] ?? $key;
}

function book_status_label(string $status): string
{
    return ['available' => 'Tersedia', 'reserved' => 'Dipesan', 'sold' => 'Terjual'][$status] ?? $status;
}

function order_status_label(string $status): string
{
    return [
        'pending'   => 'Menunggu',
        'accepted'  => 'Diterima',
        'rejected'  => 'Ditolak',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ][$status] ?? $status;
}

/** Kelas warna badge untuk status buku maupun pesanan. */
function status_class(string $status): string
{
    return [
        'available' => 'st-green', 'accepted' => 'st-blue', 'completed' => 'st-green',
        'reserved'  => 'st-amber', 'pending'  => 'st-amber',
        'sold'      => 'st-gray',  'cancelled' => 'st-gray',
        'rejected'  => 'st-red',
    ][$status] ?? 'st-gray';
}

function city_suggestions(): array
{
    return ['Jakarta', 'Bandung', 'Surabaya', 'Malang', 'Batu', 'Yogyakarta', 'Semarang', 'Solo',
            'Medan', 'Makassar', 'Denpasar', 'Palembang', 'Depok', 'Bekasi', 'Tangerang', 'Bogor',
            'Sidoarjo', 'Kediri', 'Jember', 'Pontianak', 'Balikpapan', 'Banjarmasin'];
}

/* ---------- Tanggal & kontak ---------- */
function date_id(?string $datetime): string
{
    if (!$datetime) return '-';
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($datetime);
    return date('j', $t) . ' ' . $months[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}

function time_id(?string $datetime): string
{
    return $datetime ? date('H:i', strtotime($datetime)) : '';
}

/** Link WhatsApp dari nomor HP (08xx -> 628xx). */
function wa_link(?string $phone, string $text = ''): ?string
{
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if ($digits === '') return null;
    if (str_starts_with($digits, '0')) $digits = '62' . substr($digits, 1);
    return 'https://wa.me/' . $digits . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

/* ---------- Cover buku ---------- */
function cover_url(?string $image, string $folder = 'covers'): ?string
{
    return $image ? asset('uploads/' . $folder . '/' . rawurlencode($image)) : null;
}

/** Warna cover pengganti (jika buku belum punya gambar), konsisten per judul. */
function cover_color(string $title): string
{
    $colors = ['#2B3A67', '#4C9A6A', '#B5651D', '#7A4E8A', '#2F6F8F', '#8C4A4A', '#5B6B3A'];
    return $colors[crc32($title) % count($colors)];
}
