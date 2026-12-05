<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTable extends Migration
{
   public function up()
{
    $this->forge->addField([
        'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'invoice_no'        => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
        'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'product_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'payment_method_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'game_user_id'      => ['type' => 'VARCHAR', 'constraint' => 100],
        'game_server'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        'price'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'service_fee'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        'payment_fee'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        'total'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'success', 'cancelled'], 'default' => 'pending'],
        'created_at'        => ['type' => 'DATETIME', 'null' => true],
        'updated_at'        => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'CASCADE');
    $this->forge->addForeignKey('payment_method_id', 'payment_methods', 'id', 'RESTRICT', 'CASCADE');
    $this->forge->createTable('orders');
}

public function down()
{
    $this->forge->dropTable('orders');
}
}
