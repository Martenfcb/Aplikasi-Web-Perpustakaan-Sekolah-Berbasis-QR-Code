<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📚 Pengembalian Buku</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      background: linear-gradient(90deg, #0d6efd, #0b5ed7);
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 1.4rem;
    }
    .btn-logout, .btn-back {
      margin-left: 10px;
    }
    .table th {
      background-color: #f1f1f1;
    }
    .container {
      max-width: 960px;
    }
  </style>
</head>
<body>

<!-- Navbar/Header -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">📚 Perpustakaan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <div class="d-flex">
        <a href="/dashboard" class="btn btn-light btn-sm btn-back">← Kembali</a>
        <a href="/logout" class="btn btn-danger btn-sm btn-logout">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container py-5">
  <h3 class="mb-4">📖 Daftar Buku Belum Dikembalikan</h3>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info"><?= session()->getFlashdata('info') ?></div>
  <?php endif; ?>

  <?php if (empty($peminjaman)): ?>
    <div class="alert alert-info">Tidak ada buku yang perlu dikembalikan.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>Judul</th>
            <th>Kode Buku</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Perkiraan Denda</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($peminjaman as $p): 
            // Hitung denda
            $tanggalPinjam = strtotime($p['tanggal_pinjam']);
            $batasHari = 3;
            $hariTerlewat = (floor((time() - $tanggalPinjam)/86400)) - $batasHari;
            $denda = ($hariTerlewat > 0) ? $hariTerlewat * 2000 : 0;
          ?>
            <tr>
              <td><?= esc($p['judul']) ?></td>
              <td><?= esc($p['kode_buku']) ?></td>
              <td><?= esc($p['nama_user']) ?></td>
              <td><?= esc($p['tanggal_pinjam']) ?></td>
              <td><?= 'Rp ' . number_format($denda, 0, ',', '.') ?></td>
              <td>
                <a href="/pengembalian/kembalikan/<?= $p['id'] ?>" class="btn btn-success btn-sm"
                   onclick="return confirm('Yakin ingin mengembalikan buku ini? Denda: Rp <?= $denda ?>')">
                  Kembalikan
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
