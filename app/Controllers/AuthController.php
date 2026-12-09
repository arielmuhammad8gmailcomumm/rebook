<?php
class AuthController
{
    public function showLogin(): void
    {
        require_guest();
        view('auth/login', ['title' => 'Masuk', 'errors' => [], 'old' => []], 'auth');
    }

    public function login(): void
    {
        require_guest();

        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Masukkan email yang valid.';
        }
        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        }

        if (!$errors) {
            $user = (new User())->findByEmail($email);
            // Pesan sengaja sama untuk email salah / password salah
            if (!$user || !password_verify($password, $user['password'])) {
                $errors['general'] = 'Email atau password salah.';
            }
        }

        if ($errors) {
            view('auth/login', ['title' => 'Masuk', 'errors' => $errors, 'old' => ['email' => $email]], 'auth');
            return;
        }

        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user'] = [
            'id'   => (int) $user['id'],
            'name' => $user['name'],
            'city' => $user['city'],
        ];

        $next = $_SESSION['intended'] ?? '/';
        unset($_SESSION['intended']);
        flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        redirect($next);
    }

    public function showRegister(): void
    {
        require_guest();
        view('auth/register', ['title' => 'Daftar', 'errors' => [], 'old' => []], 'auth');
    }

    public function register(): void
    {
        require_guest();

        $old = [
            'name'  => trim($_POST['name'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'phone' => preg_replace('/[\s\-]/', '', $_POST['phone'] ?? ''),
            'city'  => trim($_POST['city'] ?? ''),
        ];
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        $errors   = [];

        if (mb_strlen($old['name']) < 3 || mb_strlen($old['name']) > 100) {
            $errors['name'] = 'Nama harus 3–100 karakter.';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif ((new User())->findByEmail($old['email'])) {
            $errors['email'] = 'Email sudah terdaftar. Silakan masuk.';
        }
        if (!preg_match('/^(\+?62|0)8[0-9]{8,12}$/', $old['phone'])) {
            $errors['phone'] = 'Nomor HP tidak valid (contoh: 081234567890).';
        }
        if ($old['city'] === '' || mb_strlen($old['city']) > 80) {
            $errors['city'] = 'Kota wajib diisi (maksimal 80 karakter).';
        }
        if (strlen($password) < 6) {
            $errors['password'] = 'Password minimal 6 karakter.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Konfirmasi password tidak sama.';
        }

        if ($errors) {
            view('auth/register', ['title' => 'Daftar', 'errors' => $errors, 'old' => $old], 'auth');
            return;
        }

        $old['city']     = mb_convert_case($old['city'], MB_CASE_TITLE, 'UTF-8');
        $old['password'] = $password;
        (new User())->create($old);

        flash('success', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('/login');
    }

    public function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['intended']);
        session_regenerate_id(true);
        flash('success', 'Kamu sudah keluar.');
        redirect('/');
    }
}
