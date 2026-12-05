<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('payment_methods')->insertBatch([
            // Transfer manual: pelanggan klik "Saya Sudah Bayar", admin yang mengonfirmasi
            ['name' => 'BCA Transfer', 'type' => 'bank', 'account_number' => '1234567890', 'account_name' => "EL's Store", 'fee' => 2500, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            // Pembayaran online lewat Midtrans Sandbox (VA, QRIS, e-wallet, kartu)
            ['name' => 'Bayar Online (VA, QRIS, E-Wallet, Kartu)', 'type' => 'midtrans', 'account_number' => null, 'account_name' => null, 'fee' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}