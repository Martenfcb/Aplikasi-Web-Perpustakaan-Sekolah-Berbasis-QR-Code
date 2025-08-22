<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class Peminjaman extends BaseController
{
    public function form()
    {
        $bukuModel = new BukuModel();
        $data['buku'] = $bukuModel->findAll();
        return view('peminjaman/form', $data);
    }

    public function simpan()
    {
        if (!session()->get('id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $bukuModel = new BukuModel();
        $pinjamModel = new PeminjamanModel();

        $buku = $bukuModel->find($this->request->getPost('id_buku'));
        if (!$buku) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }

        if ($buku['stok'] < 1) {
            return redirect()->back()->with('error', 'Stok buku habis.');
        }

        // Cek apakah user sudah meminjam buku ini dan belum dikembalikan
        $existing = $pinjamModel
            ->where('id_user', session()->get('id'))
            ->where('id_buku', $buku['id'])
            ->where('status !=', 'dikembalikan')
            ->first();

        if ($existing) {
            return redirect()->to('/riwayat')->with('info', 'Kamu sudah meminjam buku ini.');
        }

        $tanggalPinjam   = date('Y-m-d');
        $tanggalKembali  = date('Y-m-d', strtotime('+3 days', strtotime($tanggalPinjam)));

        $pinjamModel->save([
            'id_user'         => session()->get('id'),
            'id_buku'         => $buku['id'],
            'tanggal_pinjam'  => $tanggalPinjam,
            'tanggal_kembali' => $tanggalKembali,
            'status'          => 'menunggu'
        ]);

        return redirect()->to('/riwayat')->with('success', 'Permintaan peminjaman dikirim.');
    }

    public function validasi()
    {
        $model = new PeminjamanModel();
        $data['peminjaman'] = $model->getAllWithRelasi();
        return view('peminjaman/validasi', $data);
    }

    public function setuju($id)
    {
        $model = new PeminjamanModel();
        $peminjaman = $model->find($id);

        if ($peminjaman) {
            $model->update($id, ['status' => 'disetujui']);
            
            // Kurangi stok buku
            $bukuModel = new BukuModel();
            $buku = $bukuModel->find($peminjaman['id_buku']);
            if ($buku && $buku['stok'] > 0) {
                $bukuModel->update($buku['id'], ['stok' => $buku['stok'] - 1]);
            }
        }

        return redirect()->to('/peminjaman/validasi')->with('success', 'Peminjaman disetujui.');
    }

    public function tolak($id)
    {
        $model = new PeminjamanModel();
        $model->update($id, ['status' => 'ditolak']);
        return redirect()->to('/peminjaman/validasi')->with('info', 'Peminjaman ditolak.');
    }

    public function riwayat()
    {
        $model = new PeminjamanModel();
        $userId = session()->get('id');
        $data['riwayat'] = $model->getRiwayatByUser($userId);
        return view('peminjaman/riwayat', $data);
    }

    // Pinjam via QR Code
    public function pinjamViaQR($kode_buku)
    {
        if (!session()->get('id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $bukuModel = new BukuModel();
        $pinjamModel = new PeminjamanModel();

        $buku = $bukuModel->where('kode_buku', $kode_buku)->first();

        if (!$buku) {
            return redirect()->to('/dashboard')->with('error', 'Buku tidak ditemukan.');
        }

        if ($buku['stok'] < 1) {
            return redirect()->to('/dashboard')->with('error', 'Stok buku habis.');
        }

        $existing = $pinjamModel
            ->where('id_user', session()->get('id'))
            ->where('id_buku', $buku['id'])
            ->where('status !=', 'dikembalikan')
            ->first();

        if ($existing) {
            return redirect()->to('/riwayat')->with('info', 'Kamu sudah meminjam buku ini.');
        }

        $tanggalPinjam   = date('Y-m-d');
        $tanggalKembali  = date('Y-m-d', strtotime('+3 days', strtotime($tanggalPinjam)));

        $pinjamModel->insert([
            'id_user'         => session()->get('id'),
            'id_buku'         => $buku['id'],
            'tanggal_pinjam'  => $tanggalPinjam,
            'tanggal_kembali' => $tanggalKembali,
            'status'          => 'menunggu'
        ]);

        return redirect()->to('/riwayat')->with('success', 'Permintaan peminjaman berhasil dikirim.');
    }
}
