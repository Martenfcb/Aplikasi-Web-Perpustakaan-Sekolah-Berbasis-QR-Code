<!-- APPPATH/Views/buku/create.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📚 Tambah Buku</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9fb;
    }
    .header-nav {
      background-color: #fff;
      border-bottom: 1px solid #dee2e6;
      padding: 1rem 0;
      margin-bottom: 2rem;
    }
    .form-container {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.05);
      padding: 2rem;
    }
    .form-label {
      font-weight: 500;
    }
    .form-control {
      border-radius: 8px;
    }
    .btn-success {
      border-radius: 8px;
      padding: 10px 24px;
    }
  </style>
</head>
<body>

<div class="header-nav mb-4">
  <div class="container">
    <h3 class="mb-0">📚 Tambah Buku</h3>
    <p class="text-muted">Selamat datang kembali, <strong><?= esc(session('nama')) ?></strong> 👋</p>
  </div>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="container">
  <div class="form-container">
    <form action="/buku/store" method="post" enctype="multipart/form-data">
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="kode_buku" class="form-label">Kode Buku</label>
          <input type="text" name="kode_buku" id="kode_buku" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label for="judul" class="form-label">Judul</label>
          <input type="text" name="judul" id="judul" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" name="penulis" id="penulis" class="form-control">
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="tahun" class="form-label">Tahun</label>
          <input type="text" name="tahun" id="tahun" class="form-control">
        </div>
        <div class="col-md-6">
          <label for="penerbit" class="form-label">Penerbit</label>
          <input type="text" name="penerbit" id="penerbit" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="stok" class="form-label">Stok</label>
          <input type="number" name="stok" id="stok" class="form-control">
        </div>
        <div class="col-md-6">
          <label for="lokasi" class="form-label">Lokasi Rak</label>
          <input type="text" name="lokasi" id="lokasi" class="form-control">
        </div>
      </div>

      <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <input type="text" name="kategori" id="kategori" class="form-control">
      </div>

      <div class="mb-3">
        <label for="cover" class="form-label">Cover Buku (opsional)</label>
        <input type="file" name="cover" id="cover" class="form-control">
      </div>

      <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Simpan Buku</button>
        <a href="/buku" class="btn btn-secondary ms-2"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </form>
  </div>
</div>

</body>
</html>
