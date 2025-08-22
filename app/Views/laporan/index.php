<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📊 Laporan - Perpustakaan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #343a40;
    }
    .navbar-brand, .navbar-nav .nav-link {
      color: #fff;
    }
    .navbar-brand:hover, .navbar-nav .nav-link:hover {
      color: #ffc107;
    }
    h3 {
      font-weight: 600;
      color: #333;
    }
    .btn-custom {
      border-radius: 8px;
      font-weight: 500;
      padding: 8px 18px;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
    }
    .table th {
      text-align: center;
    }
    @media(max-width: 576px) {
      h3 {
        font-size: 1.25rem;
      }
      .btn-custom {
        font-size: 0.9rem;
        padding: 6px 12px;
      }
    }
  </style>
</head>
<body>

<!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <a href="/dashboard" class="btn btn-sm btn-light position-absolute top-0 start-0 m-3" title="Kembali ke Beranda">
    <i class="bi bi-house-door-fill">Home</i>
  </a>
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
      📚 Perpustakaan
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav gap-2">
        <li class="nav-item">
          <a class="btn btn-outline-light" href="/dashboard">
            ⬅️ Kembali
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light text-danger" href="/logout" onclick="return confirm('Yakin ingin logout?')">
            🔒 Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<!-- Content -->
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h3 class="mb-2">📊 Laporan Peminjaman & Pengembalian</h3>
    <div>
      <a href="/laporan/exportPdf" class="btn btn-danger btn-custom me-2">🧾 Ekspor PDF</a>
      <a href="/laporan/exportExcel" class="btn btn-success btn-custom">📊 Ekspor Excel</a>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-body">
      <div class="row text-center">
        <div class="col-md-6 mb-2">
          <h5 class="mb-1 text-muted">Total Peminjaman</h5>
          <p class="fs-5 fw-semibold text-primary"><?= $totalPinjam ?></p>
        </div>
        <div class="col-md-6 mb-2">
          <h5 class="mb-1 text-muted">Total Pengembalian</h5>
          <p class="fs-5 fw-semibold text-success"><?= $totalKembali ?></p>
        </div>
      </div>
    </div>
  </div>
<!-- Filter Form -->
<div class="card mb-4">
  <div class="card-body">
    <form method="get" action="/laporan" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label for="judul" class="form-label">Judul Buku</label>
        <input type="text" name="judul" id="judul" class="form-control" value="<?= esc($_GET['judul'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label for="peminjam" class="form-label">Nama Peminjam</label>
        <input type="text" name="peminjam" id="peminjam" class="form-control" value="<?= esc($_GET['peminjam'] ?? '') ?>">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
      </div>
      <div class="col-md-2 d-grid">
        <a href="/laporan" class="btn btn-secondary">🔁 Reset</a>
      </div>
    </form>
  </div>
</div>


 <div class="table-responsive">
  <table class="table table-hover table-bordered align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>Kode Buku</th>
        <th>Judul Buku</th>
        <th>Peminjam</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Denda</th> <!-- Tambahan -->
      </tr>
    </thead>
    <tbody>
      <?php foreach($dataPeminjaman as $p): ?>
        <tr>
          <td><?= $p['kode_buku'] ?></td>
          <td><?= $p['judul'] ?></td>
          <td><?= $p['nama_peminjam'] ?></td>
          <td><?= $p['tanggal_pinjam'] ?></td>
          <td><?= $p['tanggal_kembali'] ?></td>
   <td>
  <?= isset($p['denda']) ? 'Rp ' . number_format($p['denda'], 0, ',', '.') : '-' ?>
</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
