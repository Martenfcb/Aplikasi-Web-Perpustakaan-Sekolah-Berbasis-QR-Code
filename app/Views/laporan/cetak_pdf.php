<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Buku</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #e4e4e4;
        }
        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>Laporan Peminjaman & Pengembalian Buku</h2>
    <p><strong>Tanggal Cetak:</strong> <?= date('d-m-Y H:i') ?></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($dataPeminjaman as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($p['kode_buku']) ?></td>
                    <td><?= esc($p['judul']) ?></td>
                    <td><?= esc($p['nama_peminjam']) ?></td>
                    <td><?= esc($p['tanggal_pinjam']) ?></td>
                    <td><?= esc($p['tanggal_kembali']) ?? '-' ?></td>
                    <td>
                        <?= isset($p['denda']) && $p['denda'] !== null 
                            ? 'Rp ' . number_format($p['denda'], 0, ',', '.') 
                            : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        &copy; <?= date('Y') ?> Perpustakaan QR - Laporan dicetak otomatis.
    </div>

</body>
</html>
