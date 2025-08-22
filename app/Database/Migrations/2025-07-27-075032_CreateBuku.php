<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBuku extends Migration
{
  public function up()
{
    $this->forge->addField([
        'id'        => ['type' => 'INT', 'auto_increment' => true],
        'kode_buku' => ['type' => 'VARCHAR', 'constraint' => 20],
        'judul'     => ['type' => 'VARCHAR', 'constraint' => 150],
        'penulis'   => ['type' => 'VARCHAR', 'constraint' => 100],
        'tahun'     => ['type' => 'YEAR'],
        'penerbit'  => ['type' => 'VARCHAR', 'constraint' => 100],
        'stok'      => ['type' => 'INT'],
        'lokasi'    => ['type' => 'VARCHAR', 'constraint' => 100],
        'kategori'  => ['type' => 'VARCHAR', 'constraint' => 100],
        'cover'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'created_at'=> ['type' => 'DATETIME', 'null' => true],
        'updated_at'=> ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('buku');
}


    public function down()
    {
        //
    }
}
