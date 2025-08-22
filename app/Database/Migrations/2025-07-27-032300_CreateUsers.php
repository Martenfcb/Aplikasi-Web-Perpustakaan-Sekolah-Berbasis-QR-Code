<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
   public function up()
{
    $this->forge->addField([
        'id'        => ['type' => 'INT', 'auto_increment' => true],
        'username'  => ['type' => 'VARCHAR', 'constraint' => 100],
        'password'  => ['type' => 'VARCHAR', 'constraint' => 255],
        'nama'      => ['type' => 'VARCHAR', 'constraint' => 100],
        'role'      => ['type' => 'ENUM', 'constraint' => ['pustakawan', 'guru', 'siswa', 'kepsek']],
        'created_at'=> ['type' => 'DATETIME', 'null' => true],
        'updated_at'=> ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('users');
}

    public function down()
    {
        //
    }
}
