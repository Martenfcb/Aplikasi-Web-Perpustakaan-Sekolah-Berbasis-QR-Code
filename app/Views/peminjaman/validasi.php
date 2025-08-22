<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>✅ Validasi Peminjaman</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
.header-nav {
  background: linear-gradient(to right, #ffffff, #f4f6f9);
  border-bottom: 1px solid #dee2e6;
  padding: 2rem 0 1.5rem;
  border-radius: 0 0 16px 16px;
}

.dashboard-card {
  background: #ffffff;
  border-radius: 14px;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: 0.3s;
  border: 1px solid #e3e6ea;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
}
.dashboard-card:hover {
  background-color: #eef4ff;
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
}

    .dashboard-icon {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }
    .table thead {
      background-color: #f0f4f8;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .btn-sm {
      padding: 0.3rem 0.6rem;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<!-- Modern Header -->
<header class="header-nav shadow-sm mb-4">
  <div class="container">
     <!-- Tombol Kembali ke Beranda -->
  <a href="/dashboard" class="btn btn-sm btn-light position-absolute top-0 start-0 m-3" title="Kembali ke Beranda">
    <i class="bi bi-house-door-fill">Home</i>
  </a>
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
      <div>
        <h3 class="fw-bold mb-1 text-primary">📚 Validasi Peminjaman</h3>
        <p class="text-muted mb-3 mb-md-0">
          Selamat datang kembali, <strong><?= esc(session('nama')) ?></strong> 👋
        </p>
      </div>
      <div class="d-none d-md-block">
        <div class="user-info text-end">
          <span class="badge rounded-pill bg-light text-dark px-3 py-2">
            <?= esc(session('role')) ?>
          </span>
        </div>
      </div>
    </div>

    <?php $role = session('role'); ?>
    <?php if ($role === 'pustakawan'): ?>
      <div class="row g-3 mt-3 nav-shortcuts">
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <a href="/buku" class="dashboard-card text-dark">
            <i class="bi bi-book dashboard-icon text-primary"></i>
            <div>Kelola Buku</div>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <a href="/peminjaman/validasi" class="dashboard-card text-dark">
            <i class="bi bi-check-circle dashboard-icon text-warning"></i>
            <div>Validasi</div>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <a href="/rak" class="dashboard-card text-dark">
            <i class="bi bi-box dashboard-icon text-success"></i>
            <div>Kategori Buku</div>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <a href="/laporan" class="dashboard-card text-dark">
            <i class="bi bi-bar-chart dashboard-icon text-info"></i>
            <div>Laporan</div>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <a href="/pengembalian" class="dashboard-card text-dark">
            <i class="bi bi-arrow-return-left dashboard-icon text-danger"></i>
            <div>Pengembalian</div>
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</header>

<!-- Content -->
<div class="container mb-5">
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-3">Daftar Permintaan Peminjaman</h5>
      <div class="table-responsive">
        <table class="table align-middle table-bordered table-hover">
          <thead>
            <tr>
              <th>Peminjam</th>
              <th>Judul Buku</th>
              <th>Tgl Pinjam</th>
              <th>Status</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($peminjaman as $p): ?>
              <tr>
                <td><?= esc($p['nama_user']) ?></td>
                <td><?= esc($p['judul']) ?></td>
                <td><?= esc($p['tanggal_pinjam']) ?></td>
                <td>
                  <?php
                    switch($p['status']) {
                      case 'menunggu': echo '<span class="badge bg-warning text-dark">Menunggu</span>'; break;
                      case 'disetujui': echo '<span class="badge bg-success">Disetujui</span>'; break;
                      case 'ditolak': echo '<span class="badge bg-danger">Ditolak</span>'; break;
                    }
                  ?>
                </td>
                <td class="text-center">
                  <?php if ($p['status'] == 'menunggu'): ?>
                    <a href="/peminjaman/setuju/<?= $p['id'] ?>" class="btn btn-success btn-sm me-1">
                      <i class="bi bi-check-lg"></i> Setujui
                    </a>
                    <a href="/peminjaman/tolak/<?= $p['id'] ?>" class="btn btn-danger btn-sm">
                      <i class="bi bi-x-lg"></i> Tolak
                    </a>
                  <?php else: ?>
                    <span class="text-muted">Selesai</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($peminjaman)): ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Tidak ada data peminjaman.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html>
