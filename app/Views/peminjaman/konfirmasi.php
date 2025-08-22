<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Peminjaman</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-white">
<div class="container py-5">
  <h3 class="mb-4">📖 Konfirmasi Peminjaman</h3>

  <div class="card">
    <div class="card-body">
      <h5><?= $buku['judul'] ?></h5>
      <p><strong>Kode:</strong> <?= $buku['kode_buku'] ?></p>
      <p><strong>Penulis:</strong> <?= $buku['penulis'] ?></p>
      <p><strong>Stok:</strong> <?= $buku['stok'] ?></p>

      <a href="/scan-qr/pinjam/<?= $buku['kode_buku'] ?>" class="btn btn-primary">Konfirmasi Peminjaman</a>
      <a href="/scan-qr" class="btn btn-secondary">Batal</a>
    </div>
  </div>
</div>
</body>
</html>
