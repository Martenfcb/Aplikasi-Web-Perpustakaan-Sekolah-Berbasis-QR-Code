<?php

namespace App\Controllers;

use App\Models\BukuModel;

class RakBuku extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();

        // Ambil filter lokasi/kategori dari URL
        $lokasi = $this->request->getGet('lokasi');
        $kategori = $this->request->getGet('kategori');

        $query = $bukuModel;

        if ($lokasi) {
            $query = $query->where('lokasi', $lokasi);
        }

        if ($kategori) {
            $query = $query->where('kategori', $kategori);
        }

        $data['buku'] = $query->findAll();

        // Ambil semua lokasi dan kategori unik untuk filter dropdown
        $data['lokasiList'] = $bukuModel->select('lokasi')->distinct()->findAll();
        $data['kategoriList'] = $bukuModel->select('kategori')->distinct()->findAll();

        return view('rak/index', $data);
    }
}
