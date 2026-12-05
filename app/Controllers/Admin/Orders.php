<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Orders extends BaseController
{
    // Perpindahan status yang diizinkan
    private const TRANSITIONS = [
        'pending' => ['paid', 'success', 'cancelled'],
        'paid'    => ['success', 'cancelled'],
    ];

    public function index()
    {
        $status = $this->request->getGet('status');
        $model  = new OrderModel();

        $model->select('orders.*, games.name AS game_name, products.name AS product_name,
                        users.name AS buyer_name, users.email AS buyer_email,
                        payment_methods.name AS payment_name')
            ->join('products', 'products.id = orders.product_id')
            ->join('games', 'games.id = products.game_id')
            ->join('users', 'users.id = orders.user_id')
            ->join('payment_methods', 'payment_methods.id = orders.payment_method_id')
            ->orderBy('orders.id', 'DESC');

        if (in_array($status, ['pending', 'paid', 'success', 'cancelled'], true)) {
            $model->where('orders.status', $status);
        } else {
            $status = '';
        }

        return view('admin/orders', [
            'title'  => "Pesanan - Admin EL's Store",
            'active' => 'orders',
            'status' => $status,
            'orders' => $model->paginate(15),
            'pager'  => $model->pager,
        ]);
    }

    public function updateStatus($id)
    {
        $newStatus = $this->request->getPost('status');
        $model     = new OrderModel();
        $order     = $model->find($id);

        if (! $order) {
            return redirect()->back()->with('errors', ['Pesanan tidak ditemukan.']);
        }

        $allowed = self::TRANSITIONS[$order['status']] ?? [];

        if (! in_array($newStatus, $allowed, true)) {
            return redirect()->back()->with('errors', ['Status pesanan ini tidak bisa diubah ke "' . esc($newStatus) . '".']);
        }

        $model->update($id, ['status' => $newStatus]);

        return redirect()->back()->with('success', 'Pesanan ' . $order['invoice_no'] . ' diubah menjadi "' . $newStatus . '".');
    }
}