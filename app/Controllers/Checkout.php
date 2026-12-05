<?php

namespace App\Controllers;

use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;
use App\Models\ProductModel;

class Checkout extends BaseController
{
    private const SERVICE_FEE = 1000; // biaya layanan tetap (Rp)

    private function requireLogin()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('login')->with('errors', ['Silakan Sign In dulu sebelum membeli.']);
        }
        return null;
    }

    // Produk aktif DAN milik game yang aktif
    private function findActiveProduct($id): ?array
    {
        return (new ProductModel())
            ->select('products.*')
            ->join('games', 'games.id = products.game_id')
            ->where('products.id', (int) $id)
            ->where('products.is_active', 1)
            ->where('games.is_active', 1)
            ->first();
    }

    // Halaman ringkasan + pilih metode pembayaran
    public function review()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $rules = [
            'product_id'   => 'required|is_natural_no_zero',
            'game_user_id' => 'required|max_length[100]',
            'game_server'  => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $product = $this->findActiveProduct($this->request->getPost('product_id'));

        if (! $product) {
            return redirect()->to('/')->with('errors', ['Produk tidak ditemukan atau sedang tidak dijual.']);
        }

        $payments = (new PaymentMethodModel())->where('is_active', 1)->orderBy('id', 'ASC')->findAll();

        if (empty($payments)) {
            return redirect()->back()->withInput()->with('errors', ['Belum ada metode pembayaran yang aktif. Hubungi admin.']);
        }

        $game = (new GameModel())->find($product['game_id']);

        return view('checkout/review', [
            'title'        => "Checkout - EL's Store",
            'game'         => $game,
            'product'      => $product,
            'payments'     => $payments,
            'game_user_id' => trim((string) $this->request->getPost('game_user_id')),
            'game_server'  => trim((string) $this->request->getPost('game_server')),
            'service_fee'  => self::SERVICE_FEE,
        ]);
    }

    // Simpan pesanan (pakai database transaction)
    public function process()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $rules = [
            'product_id'        => 'required|is_natural_no_zero',
            'payment_method_id' => 'required|is_natural_no_zero',
            'game_user_id'      => 'required|max_length[100]',
            'game_server'       => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/')->with('errors', $this->validator->getErrors());
        }

        $product = $this->findActiveProduct($this->request->getPost('product_id'));
        $payment = (new PaymentMethodModel())
            ->where('is_active', 1)
            ->find($this->request->getPost('payment_method_id'));

        if (! $product || ! $payment) {
            return redirect()->to('/')->with('errors', ['Produk atau metode pembayaran tidak valid.']);
        }

        // Semua angka dihitung dari database, bukan dari form
        $price      = (int) $product['price'];
        $serviceFee = self::SERVICE_FEE;
        $paymentFee = (int) $payment['fee'];
        $total      = $price + $serviceFee + $paymentFee;
        $invoice    = 'EL' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

        $db = \Config\Database::connect();
        $db->transStart();

        (new OrderModel())->insert([
            'invoice_no'        => $invoice,
            'user_id'           => session()->get('user_id'),
            'product_id'        => $product['id'],
            'payment_method_id' => $payment['id'],
            'game_user_id'      => trim((string) $this->request->getPost('game_user_id')),
            'game_server'       => trim((string) $this->request->getPost('game_server')) ?: null,
            'price'             => $price,
            'service_fee'       => $serviceFee,
            'payment_fee'       => $paymentFee,
            'total'             => $total,
            'status'            => 'pending',
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/')->with('errors', ['Gagal membuat pesanan, silakan coba lagi.']);
        }

        return redirect()->to('order/' . $invoice)->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }
}