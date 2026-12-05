<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBannersTable extends Migration
{
   public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'title'      => ['type' => 'VARCHAR', 'constraint' => 150],
        'image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'game_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
        'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
        'updated_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addForeignKey('game_id', 'games', 'id', 'SET NULL', 'CASCADE');
    $this->forge->createTable('banners');
}

public function down()
{
    $this->forge->dropTable('banners');
}
}
