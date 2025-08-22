<?php

namespace App\Controllers;

use App\Models\BukuModel;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Buku extends BaseController
{
    protected $buku;

    public function __construct()
    {
        $this->buku = new BukuModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data['buku'] = $this->buku->findAll();
        return view('buku/index', $data);
    }

    public function create()
    {
        return view('buku/create');
    }

    public function store()
    {
        $kode_buku = $this->request->getPost('kode_buku');

        // Cek apakah kode_buku sudah ada
        if ($this->buku->where('kode_buku', $kode_buku)->first()) {
            return redirect()->back()->withInput()->with('error', 'Kode buku sudah terdaftar.');
        }

        $file = $this->request->getFile('cover');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/covers', $fileName);
        }

        $this->buku->save([
            'kode_buku' => $kode_buku,
            'judul'     => $this->request->getPost('judul'),
            'penulis'   => $this->request->getPost('penulis'),
            'tahun'     => $this->request->getPost('tahun'),
            'penerbit'  => $this->request->getPost('penerbit'),
            'stok'      => $this->request->getPost('stok'),
            'lokasi'    => $this->request->getPost('lokasi'),
            'kategori'  => $this->request->getPost('kategori'),
            'cover'     => $fileName
        ]);

        return redirect()->to('/buku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['buku'] = $this->buku->find($id);
        if (!$data['buku']) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan.');
        }
        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        $file = $this->request->getFile('cover');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/covers', $fileName);
            $data['cover'] = $fileName;
        }

        $this->buku->update($id, $data);

        return redirect()->to('/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->buku->delete($id);
        return redirect()->to('/buku')->with('success', 'Data buku berhasil dihapus.');
    }

    public function qrcode($id)
    {
        $buku = $this->buku->find($id);

        if (!$buku) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Buku tidak ditemukan');
        }

        $kode = $buku['kode_buku'];
        $qrPath = WRITEPATH . '../public/qrcodes/' . $kode . '.png';
        $qrData = base_url('pinjam/' . $kode);

        if (!file_exists($qrPath)) {
            $result = Builder::create()
                ->writer(new PngWriter())
                ->data($qrData)
                ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->size(300)
                ->margin(10)
                ->build();

            $result->saveToFile($qrPath);
        }

        return view('buku/qrcode', [
            'buku' => $buku,
            'qr'   => base_url("qrcodes/{$kode}.png")
        ]);
    }
}
