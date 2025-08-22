<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\BukuModel;
use App\Models\UserModel;

class Pengembalian extends BaseController
{
    protected $peminjaman;
    protected $pengembalian;
    protected $buku;
    protected $user;

    public function __construct()
    {
        $this->peminjaman   = new PeminjamanModel();
        $this->pengembalian = new PengembalianModel();
        $this->buku         = new BukuModel();
        $this->user         = new UserModel();
    }

    /**
     * Halaman daftar buku yang sedang dipinjam
     */
    public function index()
{
    $userId = session()->get('id'); // Ambil ID user dari session
    $role   = session()->get('role'); // Kalau ada role, bisa dipakai untuk filter

    $builder = $this->peminjaman
        ->select('peminjaman.*, buku.judul, buku.kode_buku, users.nama as nama_user')
        ->join('buku', 'buku.id = peminjaman.id_buku')
        ->join('users', 'users.id = peminjaman.id_user')
        ->where('peminjaman.status', 'disetujui');

    // ✅ Kalau role siswa, hanya tampilkan data pinjaman dia sendiri
    if ($role === 'siswa') {
        $builder->where('peminjaman.id_user', $userId);
    }

    $data['peminjaman'] = $builder->findAll();

    return view('pengembalian/index', $data);
}


    /**
     * Kembalikan buku berdasarkan ID peminjaman
     */
    public function kembalikan($id)
    {
        $peminjaman = $this->getPeminjamanDetail($id);

        if (!$peminjaman) {
            return redirect()->back()->with('error', '❌ Data peminjaman tidak ditemukan.');
        }

        if ($peminjaman['status'] === 'dikembalikan') {
            return redirect()->back()->with('info', 'ℹ️ Buku ini sudah dikembalikan sebelumnya.');
        }

        // Hitung denda jika melewati batas waktu (opsional)
        $denda = $this->hitungDenda($peminjaman['tanggal_pinjam']);

        // Simpan ke tabel pengembalian
        $this->pengembalian->save([
            'kode_buku'       => $peminjaman['kode_buku'],
            'judul'           => $peminjaman['judul'],
            'nama_peminjam'   => $peminjaman['nama_user'],
            'tanggal_kembali' => date('Y-m-d'),
            'denda'           => $denda
        ]);

        // Update status di tabel peminjaman
        $this->peminjaman->update($id, [
            'status'           => 'dikembalikan',
            'tanggal_kembali'  => date('Y-m-d')
        ]);

        // Tambah stok buku
        $this->buku->update($peminjaman['id_buku'], [
            'stok' => $peminjaman['stok'] + 1
        ]);

        return redirect()->to('/pengembalian')->with('success', '✅ Buku berhasil dikembalikan.');
    }

    /**
     * Kembalikan buku via QR Code
     */
    public function kembalikanViaQR($kode_buku)
    {
        $peminjaman = $this->peminjaman
            ->select('peminjaman.*, buku.stok, buku.judul, buku.kode_buku, users.nama as nama_user')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->join('users', 'users.id = peminjaman.id_user')
            ->where('buku.kode_buku', $kode_buku)
            ->where('peminjaman.status', 'disetujui')
            ->first();

        if (!$peminjaman) {
            return redirect()->to('/pengembalian')->with('error', '❌ Buku tidak ditemukan atau tidak sedang dipinjam.');
        }

        return $this->kembalikan($peminjaman['id']);
    }

    /**
     * Ambil detail peminjaman lengkap
     */
    private function getPeminjamanDetail($id)
    {
        return $this->peminjaman
            ->select('peminjaman.*, buku.stok, buku.judul, buku.kode_buku, buku.id as id_buku, users.nama as nama_user')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->join('users', 'users.id = peminjaman.id_user')
            ->where('peminjaman.id', $id)
            ->first();
    }

    /**
     * Hitung denda (contoh: Rp 1000 per hari keterlambatan)
     */
    private function hitungDenda($tanggalPinjam)
    {
        $batasHari = 7; // misal batas pinjam 7 hari
        $hariTerlewat = (strtotime(date('Y-m-d')) - strtotime($tanggalPinjam)) / 86400 - $batasHari;
        return ($hariTerlewat > 0) ? $hariTerlewat * 1000 : 0;
    }
}
