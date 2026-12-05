<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\GameModel;

class Banners extends BaseController
{
    protected $helpers = ['upload'];

    private const IMG_RULE = 'is_image[image]|mime_in[image,image/png,image/jpeg,image/webp]|max_size[image,2048]';

    private function baseRules(): array
    {
        return [
            'title'      => 'required|min_length[3]|max_length[150]',
            'game_id'    => 'permit_empty|is_not_unique[games.id]',
            'sort_order' => 'permit_empty|is_natural|less_than_equal_to[999]',
        ];
    }

    public function index()
    {
        $banners = (new BannerModel())
            ->select('banners.*, games.name AS game_name')
            ->join('games', 'games.id = banners.game_id', 'left')
            ->orderBy('banners.sort_order', 'ASC')
            ->findAll();

        return view('admin/banners/index', [
            'title'   => "Kelola Banner - Admin EL's Store",
            'active'  => 'banners',
            'banners' => $banners,
        ]);
    }

    public function create()
    {
        return view('admin/banners/form', [
            'title'  => "Tambah Banner - Admin EL's Store",
            'active' => 'banners',
            'banner' => null,
            'games'  => (new GameModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules          = $this->baseRules();
        $rules['image'] = 'uploaded[image]|' . self::IMG_RULE;

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new BannerModel())->insert([
            'title'      => trim($this->request->getPost('title')),
            'image'      => save_upload_image($this->request->getFile('image'), 'banners'),
            'game_id'    => $this->request->getPost('game_id') ?: null,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('admin/banners')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $banner = (new BannerModel())->find($id);
        if (! $banner) {
            return redirect()->to('admin/banners')->with('errors', ['Banner tidak ditemukan.']);
        }

        return view('admin/banners/form', [
            'title'  => "Ubah Banner - Admin EL's Store",
            'active' => 'banners',
            'banner' => $banner,
            'games'  => (new GameModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model  = new BannerModel();
        $banner = $model->find($id);
        if (! $banner) {
            return redirect()->to('admin/banners')->with('errors', ['Banner tidak ditemukan.']);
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
            'title'      => trim($this->request->getPost('title')),
            'game_id'    => $this->request->getPost('game_id') ?: null,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($hasFile) {
            $data['image'] = save_upload_image($file, 'banners');
        }

        $model->update($id, $data);

        if ($hasFile) {
            delete_upload_image($banner['image'], 'banners');
        }

        return redirect()->to('admin/banners')->with('success', 'Banner berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model  = new BannerModel();
        $banner = $model->find($id);
        if (! $banner) {
            return redirect()->to('admin/banners')->with('errors', ['Banner tidak ditemukan.']);
        }

        $model->delete($id);
        delete_upload_image($banner['image'], 'banners');

        return redirect()->to('admin/banners')->with('success', 'Banner dihapus.');
    }
}