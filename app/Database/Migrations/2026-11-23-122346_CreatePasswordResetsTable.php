<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasswordResetsTable extends Migration
{
 public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
        'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
        'expires_at' => ['type' => 'DATETIME'],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addKey('email');
    $this->forge->addKey('token_hash');
    $this->forge->createTable('password_resets');
}

public function down()
{
    $this->forge->dropTable('password_resets');
}
}
