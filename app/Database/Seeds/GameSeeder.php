<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // [nama, slug, file gambar, nama mata uang, [[nominal, harga], ...]]
        $games = [
            ['Valorant',        'valorant',        'valorant.jpg',        'VP',             [['125 VP', 15000], ['420 VP', 50000], ['700 VP', 80000], ['1375 VP', 150000]]],
            ['PUBG Mobile',     'pubg-mobile',     'pubg.jpg',            'UC',             [['60 UC', 15000], ['325 UC', 75000], ['660 UC', 150000], ['1800 UC', 400000]]],
            ['Free Fire',       'free-fire',       'free-fire.jpg',       'Diamond',        [['50 Diamonds', 8000], ['140 Diamonds', 20000], ['355 Diamonds', 50000], ['720 Diamonds', 100000]]],
            ['Genshin Impact',  'genshin-impact',  'genshin.jpg',         'Genesis Crystal',[['60 Genesis Crystals', 16000], ['330 Genesis Crystals', 79000], ['1090 Genesis Crystals', 249000], ['2240 Genesis Crystals', 479000]]],
            ['Mobile Legends',  'mobile-legends',  'mobile-legends.jpg',  'Diamond',        [['86 Diamonds', 22000], ['172 Diamonds', 44000], ['257 Diamonds', 66000], ['706 Diamonds', 180000]]],
            ['Roblox',          'roblox',          'roblox.jpg',          'Robux',          [['80 Robux', 15000], ['400 Robux', 75000], ['800 Robux', 150000], ['1700 Robux', 300000]]],
            ['Honkai Star Rail','honkai-star-rail','star-rail.jpg',       'Oneiric Shard',  [['60 Oneiric Shards', 16000], ['300 Oneiric Shards', 79000], ['980 Oneiric Shards', 249000], ['1980 Oneiric Shards', 479000]]],
            ['Growtopia',       'growtopia',       'growtopia.jpg',       'Gems',           [['1 Diamond Lock', 40000], ['5 Diamond Locks', 190000], ['10 Diamond Locks', 370000]]],
            ['Point Blank',     'point-blank',     'point-blank.jpg',     'PB Cash',        [['1.200 PB Cash', 10000], ['6.000 PB Cash', 50000], ['12.000 PB Cash', 100000], ['24.000 PB Cash', 200000]]],
            ['Delta Force',     'delta-force',     'delta-force.jpg',     'Delta Coins',    [['420 Delta Coins', 100000], ['840 Delta Coins', 200000], ['1680 Delta Coins', 400000]]],
        ];

        $gameIds = [];

        foreach ($games as [$name, $slug, $image, $currency, $products]) {
            $this->db->table('games')->insert([
                'name'          => $name,
                'slug'          => $slug,
                'image'         => $image,
                'description'   => 'Top up ' . $name . " cepat, aman, dan murah hanya di EL's Store. Masukkan User ID, pilih nominal, lalu selesaikan pembayaran.",
                'id_label'      => 'User ID',
                'currency_name' => $currency,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            $gameId = $this->db->insertID();
            $gameIds[$slug] = $gameId;

            foreach ($products as [$pName, $pPrice]) {
                $this->db->table('products')->insert([
                    'game_id'    => $gameId,
                    'name'       => $pName,
                    'price'      => $pPrice,
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Banner beranda (sesuai slider di Figma)
        $this->db->table('banners')->insertBatch([
            ['title' => "Top up at EL's Store and get 10% cashback. Check it now!",           'image' => 'banner-valorant.jpg',       'game_id' => $gameIds['valorant'],       'sort_order' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => "Top up 100 diamonds and receive 15 bonus diamonds for free!",        'image' => 'banner-mobile-legends.jpg', 'game_id' => $gameIds['mobile-legends'], 'sort_order' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => "Get your Robux at the best price, only at EL's Store!",              'image' => 'banner-roblox.jpg',         'game_id' => $gameIds['roblox'],         'sort_order' => 3, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}