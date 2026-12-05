<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentMethodsTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'name'           => ['type' => 'VARCHAR', 'constraint' => 100],
        'type'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'bank'],
        'account_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        'account_name'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        'fee'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        'created_at'     => ['type' => 'DATETIME', 'null' => true],
        'updated_at'     => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('payment_methods');
}

public function down()
{
    $this->forge->dropTable('payment_methods');
}
}
