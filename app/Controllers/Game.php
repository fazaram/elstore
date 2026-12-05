<?php

namespace App\Controllers;

use App\Models\GameModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Game extends BaseController
{
    public function detail($slug)
    {
        $game = (new GameModel())
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (! $game) {
            throw PageNotFoundException::forPageNotFound('Game tidak ditemukan.');
        }

        $products = (new ProductModel())
            ->where('game_id', $game['id'])
            ->where('is_active', 1)
            ->orderBy('price', 'ASC')
            ->findAll();

        return view('game/detail', [
            'title'    => $game['name'] . " - EL's Store",
            'game'     => $game,
            'products' => $products,
        ]);
    }
}