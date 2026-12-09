<?php
class ChatController
{
    public function index(): void
    {
        $user = require_login();
        view('chats/index', [
            'title' => 'Chat',
            'chats' => (new Message())->conversations($user['id']),
        ]);
    }

    public function show(string $orderId): void
    {
        $user  = require_login();
        $order = $this->myOrder((int) $orderId, $user['id']);

        $isBuyer = (int) $order['buyer_id'] === $user['id'];
        view('chats/show', [
            'title'    => 'Chat · ' . $order['book_title'],
            'order'    => $order,
            'messages' => (new Message())->forOrder((int) $order['id']),
            'me'       => $user['id'],
            'isBuyer'  => $isBuyer,
            'canSend'  => in_array($order['status'], ['pending', 'accepted'], true),
            'errors'   => [],
        ]);
    }

    public function send(string $orderId): void
    {
        $user  = require_login();
        $order = $this->myOrder((int) $orderId, $user['id']);

        if (!in_array($order['status'], ['pending', 'accepted'], true)) {
            flash('warning', 'Chat sudah ditutup karena pesanan ini sudah ' . strtolower(order_status_label($order['status'])) . '.');
            redirect('/orders/' . $order['id'] . '/chat');
        }

        $text   = trim($_POST['message'] ?? '');
        $errors = [];
        if (mb_strlen($text) > 1000) {
            $errors['message'] = 'Pesan maksimal 1000 karakter.';
        }

        [$image, $imgError] = Upload::image($_FILES['image'] ?? [], 'chat');
        if ($imgError) {
            $errors['image'] = $imgError;
        }
        if ($text === '' && !$image && !$errors) {
            $errors['message'] = 'Tulis pesan atau pilih gambar terlebih dahulu.';
        }

        if ($errors) {
            Upload::delete($image, 'chat');
            flash('danger', implode(' ', $errors));
            redirect('/orders/' . $order['id'] . '/chat');
        }

        (new Message())->add((int) $order['id'], $user['id'], $text === '' ? null : $text, $image);
        redirect('/orders/' . $order['id'] . '/chat');
    }

    /** Hanya pembeli atau penjual dari pesanan ini yang boleh membuka chat. */
    private function myOrder(int $id, int $userId): array
    {
        $order = (new Order())->find($id);
        if (!$order) {
            abort(404, 'Percakapan tidak ditemukan.');
        }
        if ((int) $order['buyer_id'] !== $userId && (int) $order['seller_id'] !== $userId) {
            abort(403, 'Percakapan ini bukan milikmu.');
        }
        return $order;
    }
}
