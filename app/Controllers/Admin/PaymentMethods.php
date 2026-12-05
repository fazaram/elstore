<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentMethodModel;

class PaymentMethods extends BaseController
{
    private function rules(): array
    {
        return [
            'name'           => 'required|min_length[2]|max_length[100]',
            'type'           => 'required|in_list[bank,ewallet,qris,midtrans]',
            'account_number' => 'permit_empty|max_length[50]',
            'account_name'   => 'permit_empty|max_length[100]',
            'fee'            => 'required|is_natural|less_than_equal_to[1000000]',
        ];
    }

    private function payload(): array
    {
        return [
            'name'           => trim($this->request->getPost('name')),
            'type'           => $this->request->getPost('type'),
            'account_number' => trim((string) $this->request->getPost('account_number')) ?: null,
            'account_name'   => trim((string) $this->request->getPost('account_name')) ?: null,
            'fee'            => (int) $this->request->getPost('fee'),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    public function index()
    {
        return view('admin/payments/index', [
            'title'    => "Metode Pembayaran - Admin EL's Store",
            'active'   => 'payments',
            'payments' => (new PaymentMethodModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/payments/form', [
            'title'   => "Tambah Metode Pembayaran - Admin EL's Store",
            'active'  => 'payments',
            'payment' => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new PaymentMethodModel())->insert($this->payload());

        return redirect()->to('admin/payments')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $payment = (new PaymentMethodModel())->find($id);
        if (! $payment) {
            return redirect()->to('admin/payments')->with('errors', ['Metode pembayaran tidak ditemukan.']);
        }

        return view('admin/payments/form', [
            'title'   => "Ubah Metode Pembayaran - Admin EL's Store",
            'active'  => 'payments',
            'payment' => $payment,
        ]);
    }

    public function update($id)
    {
        $model = new PaymentMethodModel();
        if (! $model->find($id)) {
            return redirect()->to('admin/payments')->with('errors', ['Metode pembayaran tidak ditemukan.']);
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Pesanan lama aman karena orders menyimpan salinan biaya saat transaksi
        $model->update($id, $this->payload());

        return redirect()->to('admin/payments')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model   = new PaymentMethodModel();
        $payment = $model->find($id);
        if (! $payment) {
            return redirect()->to('admin/payments')->with('errors', ['Metode pembayaran tidak ditemukan.']);
        }

        $used = \Config\Database::connect()->table('orders')->where('payment_method_id', $id)->countAllResults();

        if ($used > 0) {
            return redirect()->to('admin/payments')->with('errors', [
                'Metode "' . $payment['name'] . '" sudah dipakai ' . $used . ' pesanan, jadi tidak bisa dihapus. Nonaktifkan saja lewat tombol Ubah.',
            ]);
        }

        $model->delete($id);

        return redirect()->to('admin/payments')->with('success', 'Metode "' . $payment['name'] . '" dihapus.');
    }
}