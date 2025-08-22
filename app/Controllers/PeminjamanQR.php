<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\PeminjamanModel;

class PeminjamanQR extends BaseController
{
    public function scan()
    {
        return view('peminjaman/scan_qr');
    }

    public function proses()
    {
        $kode = $this->request->getPost('kode_buku');
        $bukuModel = new BukuModel();
        $buku = $bukuModel->where('kode_buku', $kode)->first();

        if (!$buku) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }

        return view('peminjaman/konfirmasi', ['buku' => $buku]);
    }

    public function pinjam($kode)
    {
        $bukuModel = new BukuModel();
        $pinjamModel = new PeminjamanModel();

        $buku = $bukuModel->where('kode_buku', $kode)->first();

        if (!$buku || $buku['stok'] <= 0) {
            return redirect()->to('/scan-qr')->with('error', 'Buku tidak tersedia.');
        }

        $pinjamModel->insert([
            'kode_buku' => $kode,
            'judul' => $buku['judul'],
            'nama_peminjam' => session()->get('nama'), // asumsi login
            'tanggal_pinjam' => date('Y-m-d'),
            'status' => 'menunggu'
        ]);

        return redirect()->to('/scan-qr')->with('success', 'Permintaan peminjaman dikirim.');
    }
    
}
