<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📦 Rak Buku</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --bg: #f4f6f9;
      --card-bg: #fff;
      --text: #212529;
    }

    @media (prefers-color-scheme: dark) {
      :root {
        --bg: #121212;
        --card-bg: #1f1f1f;
        --text: #f1f1f1;
      }
    }

    body {
      background-color: var(--bg);
      color: var(--text);
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #0d6efd, #0b5ed7);
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.4rem;
    }

    .dashboard-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 1rem;
      text-align: center;
      transition: 0.2s ease;
      border: 1px solid #dee2e6;
    }

    .dashboard-card:hover {
      background-color: #e9f1ff;
      box-shadow: 0 4px 16px rgba(0,0,0,0.05);
      text-decoration: none;
    }

    .cover-img {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
    }

    .filter-form .form-select {
      border-radius: 0.5rem;
    }

    .header-sub {
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body>

<!-- Navbar/Header -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <a href="/dashboard" class="btn btn-sm btn-light position-absolute top-0 start-0 m-3" title="Kembali ke Beranda">
    <i class="bi bi-house-door-fill">Home</i>
  </a>
  <div class="container">
    <a class="navbar-brand" href="#">📚 Perpustakaan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <div class="d-flex gap-2">
        <a href="/dashboard" class="btn btn-outline-light btn-sm">← Kembali</a>
        <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- Header Content -->
<div class="container mt-4">
  <div class="header-sub">
    <h3 class="mb-1">📦 Lokasi Rak Buku</h3>
    <p class="mb-3">Selamat datang kembali, <strong><?= esc(session('nama')) ?></strong> 👋</p>
  </div>

<!-- Filter -->
<form class="row g-2 align-items-center mb-4 filter-form" method="get">
  <div class="col-md-10 d-flex gap-2">
    <!-- Kategori -->
    <select name="kategori" class="form-select filter-select" onchange="this.form.submit()">
      <option value="">📚 Semua Kategori</option>
      <?php foreach($kategoriList as $k): ?>
        <option value="<?= $k['kategori'] ?>" <?= ($k['kategori'] == @$_GET['kategori']) ? 'selected' : '' ?>>
          <?= $k['kategori'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- Tombol Reset -->
  <div class="col-md-2">
    <a href="/rak" class="btn btn-reset w-100">🔄 Reset</a>
  </div>
</form>

<style>
/* Wrapper Form */
.filter-form {
  background: #ffffff;
  padding: 15px 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}
.filter-form:hover {
  box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

/* Dropdown Styling */
.filter-select {
  border-radius: 8px;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  background-color: #f9fafb;
  font-weight: 500;
  transition: all 0.3s ease;
}
.filter-select:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 4px rgba(99,102,241,0.2);
  background-color: #ffffff;
}

/* Tombol Reset */
.btn-reset {
  background: #f3f4f6;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  padding: 10px 12px;
  font-weight: 500;
  transition: all 0.3s ease;
}
.btn-reset:hover {
  background: #e5e7eb;
  border-color: #9ca3af;
}
</style>



  <!-- Buku List -->
  <?php if(empty($buku)): ?>
    <div class="alert alert-warning text-center">🚫 Tidak ada buku di rak ini.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
      <?php foreach($buku as $b): ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <?php if ($b['cover']): ?>
              <img src="/uploads/covers/<?= $b['cover'] ?>" class="cover-img w-100" alt="<?= $b['judul'] ?>">
            <?php else: ?>
              <div class="bg-secondary text-white text-center d-flex align-items-center justify-content-center cover-img">
                Tanpa Cover
              </div>
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= esc($b['judul']) ?></h5>
              <p class="mb-1"><i class="bi bi-upc-scan me-1"></i><strong>Kode:</strong> <?= esc($b['kode_buku']) ?></p>
              <p class="mb-1"><i class="bi bi-geo me-1"></i><strong>Rak:</strong> <?= esc($b['lokasi']) ?></p>
              <p class="mb-1"><i class="bi bi-tag me-1"></i><strong>Kategori:</strong> <?= esc($b['kategori']) ?></p>
              <p class="mb-1"><i class="bi bi-archive me-1"></i><strong>Stok:</strong> <?= esc($b['stok']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
