<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📚 Perpustakaan QR - Premium Access</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + AdminLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #ffffff, #e0eafc);
      min-height: 100vh;
      overflow-x: hidden;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
    }

    .hero-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
      background: linear-gradient(145deg, #e0eafc, #cfdef3);
      position: relative;
      padding: 80px 0;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.25);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(10px);
      padding: 50px;
    }

    .hero-section h1 {
      font-size: 3rem;
      font-weight: 700;
      color: #2d3436;
    }

    .hero-section p {
      font-size: 1.2rem;
      color: #555;
      margin: 20px 0;
    }

    .btn-glow {
      padding: 12px 35px;
      border-radius: 30px;
      background: linear-gradient(to right, #6c5ce7, #a29bfe);
      color: white;
      font-weight: 600;
      transition: 0.3s ease;
      box-shadow: 0 0 10px #a29bfe;
    }

    .btn-glow:hover {
      box-shadow: 0 0 20px #6c5ce7;
      transform: scale(1.05);
    }

    .hero-image {
      animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
      100% { transform: translateY(0); }
    }

    footer {
      padding: 20px 0;
      text-align: center;
      background-color: #fff;
      font-size: 0.95rem;
      color: #888;
    }

    @media (max-width: 768px) {
      .hero-section h1 {
        font-size: 2rem;
      }

      .glass-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body class="hold-transition layout-top-nav">

<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
      <a href="#" class="navbar-brand text-primary">
        <i class="fas fa-book-reader me-2"></i> Perpustakaan QR
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a href="/login" class="nav-link fw-semibold text-primary">🔐 Login</a>
          </li>
          <li class="nav-item">
            <a href="/register" class="nav-link fw-semibold text-dark">📝 Register</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="content-wrapper bg-transparent">
    <section class="hero-section">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <div class="glass-card">
              <h1>Selamat Datang di <span class="text-primary">Perpustakaan QR</span></h1>
              <p>Inovasi baru dalam sistem manajemen buku dan peminjaman digital dengan teknologi QR modern.</p>
              <a href="/login" class="btn btn-glow">🚀 Mulai Sekarang</a>
            </div>
          </div>
          <div class="col-lg-6 text-center">
  <img src="https://yt3.googleusercontent.com/ytc/AIdro_l30VKKvH_Y4LMYozRFIoirDXnbo2j2RIGa3d14Ll5xdw=s900-c-k-c0x00ffffff-no-rj" 
       alt="Library Premium Illustration" 
       class="hero-image rounded-circle shadow-lg" 
       style="max-width: 320px; border: 6px solid #fff;">
</div>

        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer>
    © <?= date('Y') ?> Perpustakaan QR — Dirancang eksklusif oleh <strong>Tasya Chayrina</strong>.
  </footer>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
