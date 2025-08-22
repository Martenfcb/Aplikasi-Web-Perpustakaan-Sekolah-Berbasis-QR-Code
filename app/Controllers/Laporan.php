<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        $peminjamanModel = new PeminjamanModel();
        $pengembalianModel = new PengembalianModel();

        $judul = $this->request->getGet('judul');
        $peminjam = $this->request->getGet('peminjam');

        $data['dataPeminjaman'] = $peminjamanModel->getLaporanPeminjamanFiltered($judul, $peminjam);
        $data['dataPengembalian'] = $pengembalianModel->findAll();

        $data['totalPinjam'] = count($data['dataPeminjaman']);
        $data['totalKembali'] = count(array_filter($data['dataPeminjaman'], fn($d) => !empty($d['tanggal_kembali'])));

        return view('laporan/index', $data);
    }

    public function exportPdf()
    {
        $peminjamanModel = new PeminjamanModel();

        $judul = $this->request->getGet('judul');
        $peminjam = $this->request->getGet('peminjam');

        $data['dataPeminjaman'] = $peminjamanModel->getLaporanPeminjamanFiltered($judul, $peminjam);

        $dompdf = new Dompdf();
        $html = view('laporan/cetak_pdf', $data);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan-peminjaman.pdf', ['Attachment' => false]);
    }

    public function exportExcel()
    {
        $peminjamanModel = new PeminjamanModel();

        $judul = $this->request->getGet('judul');
        $peminjam = $this->request->getGet('peminjam');

        $dataPeminjaman = $peminjamanModel->getLaporanPeminjamanFiltered($judul, $peminjam);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Kode Buku');
        $sheet->setCellValue('B1', 'Judul');
        $sheet->setCellValue('C1', 'Peminjam');
        $sheet->setCellValue('D1', 'Tanggal Pinjam');
        $sheet->setCellValue('E1', 'Tanggal Kembali');
        $sheet->setCellValue('F1', 'Denda');

        $row = 2;
        foreach ($dataPeminjaman as $item) {
            $sheet->setCellValue('A' . $row, $item['kode_buku']);
            $sheet->setCellValue('B' . $row, $item['judul']);
            $sheet->setCellValue('C' . $row, $item['nama_peminjam']);
            $sheet->setCellValue('D' . $row, $item['tanggal_pinjam']);
            $sheet->setCellValue('E' . $row, $item['tanggal_kembali'] ?? '-');
            $sheet->setCellValue('F' . $row, isset($item['denda']) ? $item['denda'] : '-');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_peminjaman.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=$filename");
        $writer->save("php://output");
    }
}
