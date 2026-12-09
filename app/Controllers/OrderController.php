<?php
class OrderController
{
    /** Pembeli mengajukan pembelian. */
    public function store(string $bookId): void
    {
        $user   = require_login();
        $result = (new Order())->createForBook((int) $bookId, $user['id']);

        if (is_string($result)) {
            flash('danger', $result);
            redirect('/books/' . (int) $bookId);
        }

        flash('success', 'Pengajuan terkirim! Tunggu penjual menerima pesananmu. Kamu bisa chat penjual untuk bertanya.');
        redirect('/orders/' . $result . '/chat');
    }

    /** Pesanan masuk (untuk penjual). */
    public function incoming(): void
    {
        $user = require_login();
        view('orders/incoming', [
            'title'  => 'Pesanan Masuk',
            'orders' => (new Order())->incoming($user['id']),
        ]);
    }

    /** Riwayat pembelian (untuk pembeli). */
    public function history(): void
    {
        $user = require_login();
        view('orders/history', [
            'title'  => 'Riwayat Pembelian',
            'orders' => (new Order())->history($user['id']),
        ]);
    }

    /* ---------- Aksi penjual ---------- */
    public function accept(string $id): void   { $this->sellerAction((int) $id, ['pending'],  'accepted',  'reserved',  'Pesanan diterima. Kontak pembeli kini terlihat.'); }
    public function reject(string $id): void   { $this->sellerAction((int) $id, ['pending'],  'rejected',  'available', 'Pesanan ditolak. Buku kembali tersedia.'); }
    public function complete(string $id): void { $this->sellerAction((int) $id, ['accepted'], 'completed', 'sold',      'Pesanan selesai. Buku ditandai terjual.'); }

    /** Pembatalan: pembeli (pending/accepted) atau penjual (accepted). */
    public function cancel(string $id): void
    {
        $user  = require_login();
        $order = $this->findOrder((int) $id);

        $isBuyer  = (int) $order['buyer_id'] === $user['id'];
        $isSeller = (int) $order['seller_id'] === $user['id'];

        $allowed = ($isBuyer && in_array($order['status'], ['pending', 'accepted'], true))
                || ($isSeller && $order['status'] === 'accepted');
        if (!$isBuyer && !$isSeller) {
            abort(403, 'Pesanan ini bukan milikmu.');
        }

        if ($allowed && (new Order())->changeStatus((int) $order['id'], (int) $order['book_id'], ['pending', 'accepted'], 'cancelled', 'available')) {
            flash('success', 'Pesanan dibatalkan. Buku kembali tersedia.');
        } else {
            flash('danger', 'Pesanan ini tidak bisa dibatalkan.');
        }
        redirect($isBuyer ? '/orders/history' : '/orders/incoming');
    }

    /* ---------- Bagian privat ---------- */
    private function sellerAction(int $id, array $from, string $newStatus, string $bookStatus, string $okMessage): void
    {
        $user  = require_login();
        $order = $this->findOrder($id);

        if ((int) $order['seller_id'] !== $user['id']) {
            abort(403, 'Hanya penjual buku ini yang bisa memproses pesanan.');
        }

        if (in_array($order['status'], $from, true)
            && (new Order())->changeStatus((int) $order['id'], (int) $order['book_id'], $from, $newStatus, $bookStatus)) {
            flash('success', $okMessage);
        } else {
            flash('danger', 'Status pesanan ini tidak bisa diubah lagi.');
        }
        redirect('/orders/incoming');
    }

    private function findOrder(int $id): array
    {
        $order = (new Order())->find($id);
        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }
        return $order;
    }
}
