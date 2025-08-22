<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📊 Dashboard - Perpustakaan QR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
:root {
  --bg: #ffffff;
  --text: #222222;
  --card: #ffffff;
  --header: #007bff;
  --sidebar: #f8f9fa;
  --accent: #28a745;
}

body {
  background-color: var(--bg);
  color: var(--text);
  font-family: 'Segoe UI', sans-serif;
  transition: background 0.4s ease, color 0.4s ease;
}

.header-bar {
  background: linear-gradient(to right, var(--header), #2980b9);
  color: white;
  padding: 2rem 1rem;
  border-radius: 0 0 20px 20px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  position: relative;
}

.header-bar h1 {
  font-weight: 600;
  font-size: 2.2rem;
}

.dashboard-card {
  background-color: var(--card);
  border-radius: 16px;
  padding: 2rem 1rem;
  text-align: center;
  transition: all 0.3s ease;
  box-shadow: 0 8px 16px rgba(0,0,0,0.08);
  min-height: 140px;
  color: var(--text);
}

.dashboard-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.dashboard-icon {
  font-size: 2.4rem;
  margin-bottom: 10px;
}

.section-title {
  font-size: 1.6rem;
  font-weight: 600;
  color: var(--text);
  position: relative;
  margin-bottom: 2rem;
  text-align: center;
}

.section-title::after {
  content: "";
  width: 60px;
  height: 3px;
  background-color: var(--accent);
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  border-radius: 4px;
}

.footer {
  text-align: center;
  font-size: 0.9rem;
  color: #777;
  margin-top: 4rem;
  padding: 1rem;
  border-top: 1px solid #ddd;
}

.badge-role {
  background-color: var(--accent);
  font-size: 0.85rem;
  padding: 4px 10px;
  border-radius: 1rem;
  color: #fff;
  margin-left: 0.5rem;
}

.clock-box {
  font-size: 1rem;
  margin-top: 5px;
  color: #ffffffcc;
}

/* DARK MODE */
body.dark-mode {
  background-color: #121212;
  color: #ffffff;
}

body.dark-mode .header-bar {
  background: linear-gradient(to right, #0866c4ff, #1a252f);
}

body.dark-mode .dashboard-card {
  background-color: #1f1f1f;
  color: #ffffff;
  box-shadow: 0 0 12px rgba(0, 180, 216, 0.4);
}

body.dark-mode .dashboard-card:hover {
  box-shadow: 0 10px 25px rgba(255, 255, 255, 0.08);
}

body.dark-mode .dashboard-icon {
  color: #00d1ff !important;
}

body.dark-mode .footer {
  border-top: 1px solid #444;
  color: #aaa;
}
  </style>
</head>
<body>

<!-- Header -->
<div class="header-bar animate__animated animate__fadeInDown position-relative">
  <!-- Tombol Kembali -->
  <a href="/dashboard" class="btn btn-sm btn-light position-absolute top-0 start-0 m-3" title="Beranda">
    <i class="bi bi-house-door-fill"></i>
  </a>

  <!-- Tombol Tema -->
  <button id="themeToggle" class="btn btn-sm btn-light position-absolute top-0 end-0 m-3" title="Ganti Tema">
    <i class="bi bi-moon-fill" id="themeIcon"></i>
  </button>

  <h1>📚 Perpustakaan QR</h1>
  <p class="mb-0">
    👋 Selamat Datang, <strong><?= esc(session('nama')) ?></strong>
    <span class="badge-role"><?= strtoupper($role) ?></span>
  </p>
  <div id="clock" class="clock-box"></div>
</div>

<!-- Dashboard Menu -->
<div class="container py-5 animate__animated animate__fadeInUp">
  <div class="section-title">📌 Menu Utama</div>
  <div class="row g-4 justify-content-center">

    <?php if ($role === 'pustakawan'): ?>
      <!-- Menu Pustakawan -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/buku" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-journal-text dashboard-icon text-primary"></i>
            <div>Kelola Buku</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/peminjaman/validasi" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-shield-check dashboard-icon text-warning"></i>
            <div>Validasi Peminjaman</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/rak" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-map dashboard-icon text-success"></i>
            <div>Kategori Buku</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/laporan" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-clipboard-data dashboard-icon text-info"></i>
            <div>Laporan Peminjaman</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/pengembalian" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-arrow-counterclockwise dashboard-icon text-danger"></i>
            <div>Pengembalian Buku</div>
          </div>
        </a>
      </div>

    <?php elseif ($role === 'guru' || $role === 'siswa'): ?>
      <!-- Menu Guru / Siswa -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/scan-qr" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-qr-code-scan dashboard-icon text-primary"></i>
            <div>Pinjam via QR</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/rak" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-bookshelf dashboard-icon text-success"></i>
            <div>Lokasi Rak Buku</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/riwayat" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-clock-history dashboard-icon text-info"></i>
            <div>Riwayat Pinjam</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/pengembalian" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-arrow-return-left dashboard-icon text-danger"></i>
            <div>Pengembalian Buku</div>
          </div>
        </a>
      </div>

    <?php elseif ($role === 'kepsek' || $role === 'wakil'): ?>
      <!-- Menu Kepsek & Wakil -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/laporan" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-bar-chart dashboard-icon text-info"></i>
            <div>Lihat Laporan</div>
          </div>
        </a>
      </div>

    <?php elseif ($role === 'admin'): ?>
      <!-- Menu Admin -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/users" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-people-fill dashboard-icon text-primary"></i>
            <div>Kelola Pengguna</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="/settings" class="text-decoration-none">
          <div class="dashboard-card">
            <i class="bi bi-gear-fill dashboard-icon text-warning"></i>
            <div>Pengaturan Sistem</div>
          </div>
        </a>
      </div>

    <?php else: ?>
      <!-- Fallback kalau role tidak dikenali -->
      <div class="col-12">
        <div class="alert alert-warning text-center">
          Role <strong><?= esc($role) ?></strong> belum memiliki menu khusus.
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Logout -->
  <div class="text-center mt-5">
    <a href="/logout" class="btn btn-outline-danger px-4 py-2 rounded-pill">
      <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
  </div>
</div>

<!-- Footer -->
<div class="footer">
  &copy; <?= date('Y') ?> Perpustakaan QR | Made with 💙 for Education
</div>

<!-- Script Jam & Tema -->
<script>
function updateClock() {
  const now = new Date();
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const time = now.toLocaleTimeString('id-ID');
  const date = now.toLocaleDateString('id-ID', options);
  document.getElementById('clock').innerHTML = `${date} • ${time}`;
}
setInterval(updateClock, 1000);
updateClock();

const toggleBtn = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

function applyTheme(mode) {
  if (mode === 'dark') {
    document.body.classList.add('dark-mode');
    themeIcon.classList.replace('bi-sun-fill', 'bi-moon-fill');
  } else {
    document.body.classList.remove('dark-mode');
    themeIcon.classList.replace('bi-moon-fill', 'bi-sun-fill');
  }
}

const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
  applyTheme(savedTheme);
} else {
  applyTheme(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
}

toggleBtn.addEventListener('click', () => {
  const isDark = document.body.classList.toggle('dark-mode');
  localStorage.setItem('theme', isDark ? 'dark' : 'light');
  themeIcon.classList.toggle('bi-sun-fill');
  themeIcon.classList.toggle('bi-moon-fill');
});
</script>

</body>
</html>
