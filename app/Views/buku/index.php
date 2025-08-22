<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Buku - Perpustakaan QR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    /* Minimalist sticky header */
.header-nav {
  position: sticky;
  top: 0;
  z-index: 999;
  background: linear-gradient(135deg, #3a7bd5, #00d2ff);
  padding: 0.75rem 1rem;
  color: white;
  border-radius: 0 0 0.75rem 0.75rem;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  backdrop-filter: blur(6px);
  transition: all 0.3s ease-in-out;
}

.header-nav h3 {
  font-size: 1.25rem;
  margin: 0;
  font-weight: 600;
}

.header-nav p {
  font-size: 0.9rem;
  margin-bottom: 0.5rem;
}

/* Shortcut nav card */
.nav-shortcuts .dashboard-card {
  padding: 0.75rem;
  font-size: 0.9rem;
}
.dashboard-icon {
  font-size: 1.5rem;
  margin-right: 0.75rem;
}
  .card-book {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
    border-radius: 16px;
    overflow: hidden;
  }

  .card-book:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .cover-img {
    height: 220px;
    object-fit: cover;
    border-bottom: 1px solid #e9ecef;
  }

  .card-body h5 {
    font-weight: 600;
    font-size: 1.1rem;
  }

  .card-footer .btn {
    font-size: 0.85rem;
  }

  .btn-outline-secondary:hover {
    background-color: #f0f0f0;
  }

  @media (max-width: 576px) {
    .card-body h5 {
      font-size: 1rem;
    }
  }
    /* Sticky header */
.header-nav {
  position: sticky;
  top: 0;
  z-index: 999;
  background: linear-gradient(135deg, #3a7bd5, #00d2ff);
  padding: 1.5rem 1rem;
  color: white;
  border-radius: 0 0 1rem 1rem;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(8px);
  transition: all 0.4s ease-in-out;
}

/* Hover card shortcut */
.nav-shortcuts .dashboard-card {
  background-color: rgba(255, 255, 255, 0.9);
  border-radius: 12px;
  padding: 1rem;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  align-items: center;
  text-decoration: none;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}
.nav-shortcuts .dashboard-card:hover {
  transform: translateY(-6px) scale(1.02);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
}

/* Animate icon bounce on hover */
.dashboard-card i {
  transition: transform 0.3s ease;
}
.dashboard-card:hover i {
  transform: scale(1.2) rotate(-2deg);
}

/* Responsive grid */
.nav-shortcuts .col-6 {
  min-width: 150px;
}

  </style>
</head>
<body>

<div class="header-nav mb-4">

 <!-- Tombol Kembali ke Beranda -->
  <a href="/dashboard" class="btn btn-sm btn-light position-absolute top-0 start-0 m-3" title="Kembali ke Beranda">
    <i class="bi bi-house-door-fill"></i>
  </a>
  <div class="container">
    <h3>📚 Daftar Buku</h3>
    <p class="mb-3">Selamat datang kembali, <strong><?= esc(session('nama')) ?></strong> 👋</p>
  <?php $role = session('role'); ?>
    <?php if ($role === 'pustakawan'): ?>
    <div class="row g-3 nav-shortcuts">
      <div class="col-6 col-md-4 col-lg-2">
        <a href="/buku" class="dashboard-card text-dark">
          <i class="bi bi-book dashboard-icon text-primary"></i><div>Kelola Buku</div>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="/peminjaman/validasi" class="dashboard-card text-dark">
          <i class="bi bi-check-circle dashboard-icon text-warning"></i><div>Validasi</div>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="/rak" class="dashboard-card text-dark">
          <i class="bi bi-box dashboard-icon text-success"></i><div>Rak Buku</div>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="/laporan" class="dashboard-card text-dark">
          <i class="bi bi-bar-chart dashboard-icon text-info"></i><div>Laporan</div>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="/pengembalian" class="dashboard-card text-dark">
          <i class="bi bi-arrow-return-left dashboard-icon text-danger"></i><div>Pengembalian</div>
        </a>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">📖 Koleksi Buku</h4>
    <a href="/buku/create" class="btn btn-primary">➕ Tambah Buku</a>
  </div>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <?php if(empty($buku)): ?>
    <div class="alert alert-warning text-center">Belum ada data buku.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach($buku as $b): ?>
        <div class="col">
          <div class="card shadow-sm h-100 card-book">
            <?php if ($b['cover']): ?>
              <img src="/uploads/covers/<?= $b['cover'] ?>" class="card-img-top cover-img" alt="<?= $b['judul'] ?>">
            <?php else: ?>
              <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:180px;">Tanpa Cover</div>
            <?php endif; ?>

            <div class="card-body">
              <h5 class="card-title"><?= esc($b['judul']) ?></h5>
              <p class="mb-1"><strong>Kode:</strong> <?= esc($b['kode_buku']) ?></p>
              <p class="mb-1"><strong>Penulis:</strong> <?= esc($b['penulis']) ?></p>
              <p class="mb-1"><strong>Tahun:</strong> <?= esc($b['tahun']) ?></p>
              <p class="mb-1"><strong>Stok:</strong> <?= esc($b['stok']) ?></p>
              <p class="mb-1"><strong>Lokasi:</strong> <?= esc($b['lokasi'] ?? '-') ?></p>
            </div>

            <div class="card-footer bg-white border-0 d-flex justify-content-between">
              <div class="btn-group btn-group-sm">
                <a href="/buku/edit/<?= $b['id'] ?>" class="btn btn-outline-warning">✏️ Edit</a>
                <a href="/buku/delete/<?= $b['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus buku ini?')">🗑️ Hapus</a>
              </div>
              <a href="/buku/qrcode/<?= $b['id'] ?>" class="btn btn-outline-secondary btn-sm">🔳 QR</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Optional scroll header effect
  const header = document.querySelector('.header-nav');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) {
      header.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.2)';
    } else {
      header.style.boxShadow = '0 4px 10px rgba(0, 0, 0, 0.1)';
    }
  });
</script>

</body>
</html>
