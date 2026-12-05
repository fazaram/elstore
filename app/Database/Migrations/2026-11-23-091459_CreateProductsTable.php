<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
   public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'game_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
        'price'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
        'updated_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addForeignKey('game_id', 'games', 'id', 'CASCADE', 'CASCADE');
    $this->forge->createTable('products');
}

public function down()
{
    $this->forge->dropTable('products');
}
}
