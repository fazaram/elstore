<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $revenue = (new OrderModel())->selectSum('total')->where('status', 'success')->first();

        $stats = [
            'orders'    => (new OrderModel())->countAllResults(),
            'pending'   => (new OrderModel())->where('status', 'pending')->countAllResults(),
            'paid'      => (new OrderModel())->where('status', 'paid')->countAllResults(),
            'success'   => (new OrderModel())->where('status', 'success')->countAllResults(),
            'revenue'   => (int) ($revenue['total'] ?? 0),
            'customers' => (new UserModel())->where('role', 'customer')->countAllResults(),
            'games'     => (new GameModel())->countAllResults(),
        ];

        $latest = (new OrderModel())
            ->select('orders.*, games.name AS game_name, products.name AS product_name, users.name AS buyer_name')
            ->join('products', 'products.id = orders.product_id')
            ->join('games', 'games.id = products.game_id')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.id', 'DESC')
            ->findAll(5);

        return view('admin/dashboard', [
            'title'  => "Dashboard - Admin EL's Store",
            'active' => 'dashboard',
            'stats'  => $stats,
            'latest' => $latest,
        ]);
    }
}