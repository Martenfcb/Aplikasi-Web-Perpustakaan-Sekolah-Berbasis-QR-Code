<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePeminjaman extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'auto_increment' => true],
        'id_user'    => ['type' => 'INT'],
        'id_buku'    => ['type' => 'INT'],
        'tanggal_pinjam' => ['type' => 'DATE'],
        'tanggal_kembali' => ['type' => 'DATE', 'null' => true],
        'status'     => ['type' => 'ENUM', 'constraint' => ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'], 'default' => 'menunggu'],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
        'updated_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('peminjaman');
}


    public function down()
    {
        //
    }
}
