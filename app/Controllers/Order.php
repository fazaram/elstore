<?php

namespace App\Controllers;

use App\Libraries\Midtrans;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Order extends BaseController
{
    private function requireLogin()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('login')->with('errors', ['Silakan Sign In terlebih dahulu.']);
        }
        return null;
    }

    private function findOrder(string $invoice): ?array
    {
        $model = (new OrderModel())
            ->select('orders.*, products.name AS product_name, games.name AS game_name,
                      games.image AS game_image, games.id_label,
                      payment_methods.name AS payment_name, payment_methods.type AS payment_type,
                      payment_methods.account_number, payment_methods.account_name,
                      users.name AS buyer_name, users.email AS buyer_email')
            ->join('products', 'products.id = orders.product_id')
            ->join('games', 'games.id = products.game_id')
            ->join('payment_methods', 'payment_methods.id = orders.payment_method_id')
            ->join('users', 'users.id = orders.user_id')
            ->where('orders.invoice_no', $invoice);

        // Pelanggan hanya boleh melihat pesanannya sendiri
        if (session()->get('user_role') !== 'admin') {
            $model->where('orders.user_id', session()->get('user_id'));
        }

        return $model->first();
    }

    // Cocokkan status pesanan dengan data di Midtrans (hanya pesanan online yang masih pending)
    private function syncMidtrans(array $order): array
    {
        if ($order['status'] !== 'pending' || $order['payment_type'] !== 'midtrans' || empty($order['snap_token'])) {
            return $order;
        }

        $s = (new Midtrans())->getStatus($order['invoice_no']);
        if (! $s || empty($s['transaction_status'])) {
            return $order;
        }

        // Pastikan nominal di Midtrans sama dengan total pesanan
        if ((int) round((float) ($s['gross_amount'] ?? 0)) !== (int) $order['total']) {
            return $order;
        }

        $ts    = $s['transaction_status'];
        $fraud = $s['fraud_status'] ?? 'accept';
        $new   = null;

        if ($ts === 'settlement' || ($ts === 'capture' && $fraud === 'accept')) {
            $new = 'success';
        } elseif (in_array($ts, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $new = 'cancelled';
        }

        if ($new) {
            (new OrderModel())->update($order['id'], ['status' => $new]);
            $order['status'] = $new;
        }

        return $order;
    }

    public function history()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $model = new OrderModel();
        $model->select('orders.*, games.name AS game_name, products.name AS product_name')
            ->join('products', 'products.id = orders.product_id')
            ->join('games', 'games.id = products.game_id')
            ->where('orders.user_id', session()->get('user_id'))
            ->orderBy('orders.id', 'DESC');

        return view('order/history', [
            'title'  => "Pesanan Saya - EL's Store",
            'orders' => $model->paginate(10),
            'pager'  => $model->pager,
        ]);
    }

    public function show($invoice)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($invoice);
        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $order = $this->syncMidtrans($order);

        return view('order/show', [
            'title'     => 'Invoice ' . $order['invoice_no'],
            'order'     => $order,
            'clientKey' => (new Midtrans())->clientKey(),
        ]);
    }

    // Pelanggan menekan "Saya sudah bayar" (khusus transfer manual)
    public function markPaid($invoice)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($invoice);
        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($order['status'] === 'pending' && $order['payment_type'] !== 'midtrans') {
            (new OrderModel())->update($order['id'], ['status' => 'paid']);
            return redirect()->to('order/' . $invoice)->with('success', 'Terima kasih! Pembayaranmu menunggu verifikasi admin.');
        }

        return redirect()->to('order/' . $invoice);
    }

    // JSON: token untuk membuka popup pembayaran
    public function snapToken($invoice)
    {
        if (! session()->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan Sign In terlebih dahulu.']);
        }

        $order = $this->findOrder($invoice);

        if (! $order
            || (int) $order['user_id'] !== (int) session()->get('user_id')
            || $order['status'] !== 'pending'
            || $order['payment_type'] !== 'midtrans') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Pesanan ini tidak bisa dibayar online.']);
        }

        if (! empty($order['snap_token'])) {
            return $this->response->setJSON(['token' => $order['snap_token']]);
        }

        $mt = new Midtrans();
        if (! $mt->isConfigured()) {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Kunci Midtrans belum diisi di file .env.']);
        }

        $token = $mt->createSnapToken($order);
        if (! $token) {
            return $this->response->setStatusCode(502)->setJSON(['error' => 'Gagal terhubung ke Midtrans. Cek writable/logs untuk detailnya.']);
        }

        (new OrderModel())->update($order['id'], ['snap_token' => $token]);

        return $this->response->setJSON(['token' => $token]);
    }

    // JSON: sinkronkan status dengan Midtrans (aman dipanggil via GET, karena statusnya diambil dari Midtrans, bukan dari input pengguna)
    public function checkStatus($invoice)
    {
        if (! session()->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan Sign In terlebih dahulu.']);
        }

        $order = $this->findOrder($invoice);
        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Pesanan tidak ditemukan.']);
        }

        $order = $this->syncMidtrans($order);

        return $this->response->setJSON(['status' => $order['status']]);
    }
}