<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GameModel;

class Games extends BaseController
{
    protected $helpers = ['url', 'upload'];

    private const IMG_RULE = 'is_image[image]|mime_in[image,image/png,image/jpeg,image/webp]|max_size[image,2048]';

    private function baseRules(): array
    {
        return [
            'name'          => 'required|min_length[2]|max_length[100]',
            'id_label'      => 'required|max_length[50]',
            'currency_name' => 'required|max_length[50]',
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base  = url_title($name, '-', true) ?: 'game';
        $slug  = $base;
        $i     = 2;
        $model = new GameModel();

        while ($model->where('slug', $slug)->first()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function index()
    {
        $games = (new GameModel())
            ->select('games.*, (SELECT COUNT(*) FROM products WHERE products.game_id = games.id) AS product_count', false)
            ->orderBy('games.id', 'ASC')
            ->findAll();

        return view('admin/games/index', [
            'title'  => "Kelola Game - Admin EL's Store",
            'active' => 'games',
            'games'  => $games,
        ]);
    }

    public function create()
    {
        return view('admin/games/form', [
            'title'  => "Tambah Game - Admin EL's Store",
            'active' => 'games',
            'game'   => null,
        ]);
    }

    public function store()
    {
        $rules          = $this->baseRules();
        $rules['image'] = 'uploaded[image]|' . self::IMG_RULE;

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        (new GameModel())->insert([
            'name'          => $name,
            'slug'          => $this->uniqueSlug($name),
            'image'         => save_upload_image($this->request->getFile('image'), 'games'),
            'description'   => $this->request->getPost('description'),
            'id_label'      => trim($this->request->getPost('id_label')),
            'currency_name' => trim($this->request->getPost('currency_name')),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('admin/games')->with('success', 'Game "' . $name . '" berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $game = (new GameModel())->find($id);
        if (! $game) {
            return redirect()->to('admin/games')->with('errors', ['Game tidak ditemukan.']);
        }

        return view('admin/games/form', [
            'title'  => "Ubah Game - Admin EL's Store",
            'active' => 'games',
            'game'   => $game,
        ]);
    }

    public function update($id)
    {
        $model = new GameModel();
        $game  = $model->find($id);
        if (! $game) {
            return redirect()->to('admin/games')->with('errors', ['Game tidak ditemukan.']);
        }

        $rules   = $this->baseRules();
        $file    = $this->request->getFile('image');
        $hasFile = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $rules['image'] = 'uploaded[image]|' . self::IMG_RULE;
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'          => trim($this->request->getPost('name')),
            'description'   => $this->request->getPost('description'),
            'id_label'      => trim($this->request->getPost('id_label')),
            'currency_name' => trim($this->request->getPost('currency_name')),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($hasFile) {
            $data['image'] = save_upload_image($file, 'games');
        }

        $model->update($id, $data);

        if ($hasFile) {
            delete_upload_image($game['image'], 'games');
        }

        return redirect()->to('admin/games')->with('success', 'Game "' . $data['name'] . '" berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new GameModel();
        $game  = $model->find($id);
        if (! $game) {
            return redirect()->to('admin/games')->with('errors', ['Game tidak ditemukan.']);
        }

        // Game yang sudah punya pesanan tidak boleh dihapus (riwayat transaksi harus aman)
        $used = \Config\Database::connect()->table('orders')
            ->join('products', 'products.id = orders.product_id')
            ->where('products.game_id', $id)
            ->countAllResults();

        if ($used > 0) {
            return redirect()->to('admin/games')->with('errors', [
                'Game "' . $game['name'] . '" sudah punya ' . $used . ' pesanan, jadi tidak bisa dihapus. Nonaktifkan saja lewat tombol Ubah.',
            ]);
        }

        $model->delete($id); // produk milik game ikut terhapus (CASCADE)
        delete_upload_image($game['image'], 'games');

        return redirect()->to('admin/games')->with('success', 'Game "' . $game['name'] . '" dihapus.');
    }
}