<?php

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\GameModel;

class Home extends BaseController
{
    public function index()
    {
        $keyword   = trim((string) $this->request->getGet('q'));
        $gameModel = new GameModel();

        $gameModel->where('is_active', 1);
        if ($keyword !== '') {
            $gameModel->like('name', $keyword);
        }

        $data = [
            'title'   => "EL's Store - Top Up Game",
            'keyword' => $keyword,
            'banners' => (new BannerModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
            'games'   => $gameModel->orderBy('id', 'ASC')->findAll(),
        ];

        return view('home', $data);
    }
}