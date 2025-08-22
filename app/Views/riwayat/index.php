<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📖 Riwayat Peminjaman</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9fafb;
    }

    .navbar {
      background: linear-gradient(to right, #3f51b5, #5c6bc0);
      padding: 0.75rem 1rem;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-weight: 600;
      font-size: 1.25rem;
    }

    .btn-nav {
      margin-left: 0.5rem;
    }

    .container {
      margin-top: 2rem;
    }

    h3 {
      font-weight: 600;
      color: #333;
    }

    .table th, .table td {
      vertical-align: middle;
    }

    .table th {
      background-color: #f0f0f0;
    }

    .badge {
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">📚 Perpustakaan</a>
    <div class="ms-auto">
           <a href="/dashboard" class="btn btn-outline-light btn-sm">← 🏠 Kembali</a>
        <a href="/logout" class="btn btn-danger btn-sm">🔒 Logout</a>

    </div>
  </div>
</nav>
 
<!-- Konten -->
<div class="container">
  <h3 class="mb-4">Riwayat Peminjaman Buku</h3>

  <?php if (empty($riwayat)): ?>
    <div class="alert alert-warning">Belum ada riwayat peminjaman.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Judul Buku</th>
            <th>Kode</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($riwayat as $i => $row): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= esc($row['judul']) ?></td>
              <td><?= esc($row['kode_buku']) ?></td>
              <td><?= esc($row['tanggal_pinjam']) ?></td>
              <td><?= $row['tanggal_kembali'] ?? '<span class="text-muted">-</span>' ?></td>
              <td>
                <?php
                  switch ($row['status']) {
                    case 'disetujui': echo '<span class="badge bg-success">Disetujui</span>'; break;
                    case 'menunggu': echo '<span class="badge bg-warning text-dark">Menunggu</span>'; break;
                    case 'ditolak': echo '<span class="badge bg-danger">Ditolak</span>'; break;
                    case 'dikembalikan': echo '<span class="badge bg-primary">Dikembalikan</span>'; break;
                    default: echo esc($row['status']);
                  }
                ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
