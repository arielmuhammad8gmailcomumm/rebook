<?php
class ProfileController
{
    public function index(): void
    {
        $this->render([], null);
    }

    public function update(): void
    {
        $auth = require_login();

        $input = [
            'name'    => trim($_POST['name'] ?? ''),
            'phone'   => preg_replace('/[\s\-]/', '', $_POST['phone'] ?? ''),
            'city'    => trim($_POST['city'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
        ];
        $errors = [];

        if (mb_strlen($input['name']) < 3 || mb_strlen($input['name']) > 100) {
            $errors['name'] = 'Nama harus 3–100 karakter.';
        }
        if (!preg_match('/^(\+?62|0)8[0-9]{8,12}$/', $input['phone'])) {
            $errors['phone'] = 'Nomor HP tidak valid (contoh: 081234567890).';
        }
        if ($input['city'] === '' || mb_strlen($input['city']) > 80) {
            $errors['city'] = 'Kota wajib diisi (maksimal 80 karakter).';
        }
        if (mb_strlen($input['address']) > 500) {
            $errors['address'] = 'Alamat maksimal 500 karakter.';
        }

        if ($errors) {
            $this->render($errors, $input);
            return;
        }

        $input['city']    = mb_convert_case($input['city'], MB_CASE_TITLE, 'UTF-8');
        $input['address'] = $input['address'] === '' ? null : $input['address'];
        (new User())->updateProfile($auth['id'], $input);

        // Perbarui data di session agar sidebar/topbar langsung ikut berubah
        $_SESSION['user']['name'] = $input['name'];
        $_SESSION['user']['city'] = $input['city'];

        flash('success', 'Profil berhasil diperbarui.');
        redirect('/profile');
    }

    private function render(array $errors, ?array $input): void
    {
        $auth    = require_login();
        $account = (new User())->find($auth['id']);

        view('profile/index', [
            'title'   => 'Profil Saya',
            'account' => $account,
            'form'    => $input ?? $account,
            'errors'  => $errors,
            'stats'   => (new User())->stats($auth['id']),
        ]);
    }
}
