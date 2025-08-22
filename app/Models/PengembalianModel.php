<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table = 'pengembalian'; // Pastikan nama tabel di DB
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_buku',
        'judul',
        'nama_peminjam',
        'tanggal_kembali',
        'denda'
    ];
}
