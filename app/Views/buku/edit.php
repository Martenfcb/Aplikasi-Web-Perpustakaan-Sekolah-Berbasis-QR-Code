<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Buku | Perpustakaan QR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .header-nav {
      background: #fff;
      border-bottom: 1px solid #e0e0e0;
      padding: 1.5rem 0;
      margin-bottom: 2rem;
    }
    .form-container {
      background: #fff;
      border-radius: 16px;
      padding: 2.5rem;
      box-shadow: 0 10px 40px rgba(0,0,0,0.04);
      max-width: 880px;
      margin: auto;
    }
    .form-floating > label {
      padding-left: 0.75rem;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn {
      border-radius: 8px;
    }
    .cover-preview img {
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      max-height: 140px;
    }
    .form-title {
      font-weight: 600;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header-nav">
  <div class="container">
    <h3 class="form-title mb-1"><i class="bi bi-pencil-square me-1 text-primary"></i>Edit Buku</h3>
    <small class="text-muted">Selamat datang kembali, <strong><?= esc(session('nama')) ?></strong>.</small>
  </div>
</div>

<!-- Form -->
<div class="container">
  <div class="form-container">
    <form action="/buku/update/<?= $buku['id'] ?>" method="post" enctype="multipart/form-data" class="row g-3">

      <?php
      $fields = [
        ['kode_buku', 'Kode Buku', 'text'],
        ['judul', 'Judul Buku', 'text'],
        ['penulis', 'Penulis', 'text'],
        ['tahun', 'Tahun Terbit', 'text'],
        ['penerbit', 'Penerbit', 'text'],
        ['stok', 'Jumlah Stok', 'number'],
        ['lokasi', 'Lokasi Rak', 'text'],
        ['kategori', 'Kategori', 'text'],
      ];
      foreach ($fields as $f):
      ?>
        <div class="col-md-6">
          <div class="form-floating">
            <input
              type="<?= $f[2] ?>"
              name="<?= $f[0] ?>"
              id="<?= $f[0] ?>"
              class="form-control"
              placeholder="<?= $f[1] ?>"
              value="<?= esc($buku[$f[0]]) ?>"
              <?= in_array($f[0], ['kode_buku', 'judul']) ? 'required' : '' ?>
            >
            <label for="<?= $f[0] ?>"><?= $f[1] ?></label>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Cover -->
      <div class="col-12">
        <label for="cover" class="form-label">Ganti Cover Buku (opsional)</label>
        <input type="file" name="cover" class="form-control" id="cover">
        <?php if ($buku['cover']): ?>
          <div class="cover-preview mt-3">
            <small class="text-muted d-block mb-1">Cover saat ini:</small>
            <img src="/uploads/covers/<?= esc($buku['cover']) ?>" alt="Cover Buku">
          </div>
        <?php endif; ?>
      </div>

      <!-- Action Buttons -->
      <div class="col-12 d-flex justify-content-between pt-3">
        <a href="/buku" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary px-4">
          <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
      </div>

    </form>
  </div>
</div>

</body>
</html>
