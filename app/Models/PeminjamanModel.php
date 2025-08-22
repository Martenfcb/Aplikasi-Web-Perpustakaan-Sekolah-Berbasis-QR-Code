<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_user', 'id_buku', 'tanggal_pinjam', 'tanggal_kembali', 'status',
        'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua peminjaman dengan data relasi user dan buku
     */
    public function getAllWithRelasi()
    {
        return $this->select('peminjaman.*, users.nama AS nama_user, buku.judul, buku.kode_buku')
            ->join('users', 'users.id = peminjaman.id_user')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
            ->findAll();
    }

    /**
     * Ambil riwayat peminjaman berdasarkan user tertentu
     */
    public function getRiwayatByUser($userId)
    {
        return $this->select('peminjaman.*, buku.judul, buku.kode_buku')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->where('peminjaman.id_user', $userId)
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
            ->findAll();
    }

    /**
     * Ambil laporan peminjaman dengan filter judul buku & nama peminjam
     */
    public function getLaporanPeminjamanFiltered($judul = null, $peminjam = null)
    {
        $builder = $this->select('
                peminjaman.*, 
                buku.kode_buku, 
                buku.judul, 
                users.nama AS nama_peminjam
            ')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->join('users', 'users.id = peminjaman.id_user')
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC');

        if (!empty($judul)) {
            $builder->like('buku.judul', $judul);
        }

        if (!empty($peminjam)) {
            $builder->like('users.nama', $peminjam);
        }

        return $builder->findAll();
    }
}
