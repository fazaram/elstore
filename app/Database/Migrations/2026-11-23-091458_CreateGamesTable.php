<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGamesTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
        'slug'          => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
        'image'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'description'   => ['type' => 'TEXT', 'null' => true],
        'id_label'      => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'User ID'],
        'currency_name' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Diamond'],
        'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        'created_at'    => ['type' => 'DATETIME', 'null' => true],
        'updated_at'    => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('games');
}

public function down()
{
    $this->forge->dropTable('games');
}
}
