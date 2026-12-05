<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GameModel;
use App\Models\ProductModel;

class Products extends BaseController
{
    private function rules(): array
    {
        return [
            'game_id' => 'required|is_not_unique[games.id]',
            'name'    => 'required|min_length[2]|max_length[100]',
            'price'   => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
        ];
    }

    public function index()
    {
        $gameId = (int) $this->request->getGet('game');

        $model = (new ProductModel())
            ->select('products.*, games.name AS game_name, games.currency_name')
            ->join('games', 'games.id = products.game_id')
            ->orderBy('games.id', 'ASC')
            ->orderBy('products.price', 'ASC');

        if ($gameId > 0) {
            $model->where('products.game_id', $gameId);
        }

        return view('admin/products/index', [
            'title'    => "Kelola Produk - Admin EL's Store",
            'active'   => 'products',
            'products' => $model->findAll(),
            'games'    => (new GameModel())->orderBy('id', 'ASC')->findAll(),
            'gameId'   => $gameId,
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'        => "Tambah Produk - Admin EL's Store",
            'active'       => 'products',
            'product'      => null,
            'games'        => (new GameModel())->orderBy('name', 'ASC')->findAll(),
            'selectedGame' => (int) $this->request->getGet('game'),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gameId = (int) $this->request->getPost('game_id');

        (new ProductModel())->insert([
            'game_id'   => $gameId,
            'name'      => trim($this->request->getPost('name')),
            'price'     => (int) $this->request->getPost('price'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('admin/products?game=' . $gameId)->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('errors', ['Produk tidak ditemukan.']);
        }

        return view('admin/products/form', [
            'title'        => "Ubah Produk - Admin EL's Store",
            'active'       => 'products',
            'product'      => $product,
            'games'        => (new GameModel())->orderBy('name', 'ASC')->findAll(),
            'selectedGame' => 0,
        ]);
    }

    public function update($id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('errors', ['Produk tidak ditemukan.']);
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gameId = (int) $this->request->getPost('game_id');

        // Harga di pesanan lama aman karena orders menyimpan salinan harga
        $model->update($id, [
            'game_id'   => $gameId,
            'name'      => trim($this->request->getPost('name')),
            'price'     => (int) $this->request->getPost('price'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('admin/products?game=' . $gameId)->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('errors', ['Produk tidak ditemukan.']);
        }

        $used = \Config\Database::connect()->table('orders')->where('product_id', $id)->countAllResults();

        if ($used > 0) {
            return redirect()->back()->with('errors', [
                'Produk "' . $product['name'] . '" sudah dipakai ' . $used . ' pesanan, jadi tidak bisa dihapus. Nonaktifkan saja lewat tombol Ubah.',
            ]);
        }

        $model->delete($id);

        return redirect()->back()->with('success', 'Produk "' . $product['name'] . '" dihapus.');
    }
}