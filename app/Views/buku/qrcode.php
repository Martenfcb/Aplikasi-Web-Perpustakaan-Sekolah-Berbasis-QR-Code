<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>QR Code Buku</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons (optional for extra icons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .qr-card {
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
      padding: 40px 30px;
      max-width: 600px;
      margin: 60px auto;
      animation: fadeInDown 0.5s ease;
    }
    .qr-card img {
      max-width: 240px;
      margin: 20px auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .btn {
      border-radius: 8px;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="qr-card text-center">
    <h4 class="text-primary mb-3"><i class="bi bi-qr-code-scan"></i> QR Code Buku</h4>

    <div class="text-start mb-4">
      <p><strong>📘 Judul:</strong> <?= esc($buku['judul']) ?></p>
      <p><strong>✍️ Penulis:</strong> <?= esc($buku['penulis']) ?></p>
      <p><strong>📅 Tahun:</strong> <?= esc($buku['tahun']) ?></p>
      <p><strong>🏢 Penerbit:</strong> <?= esc($buku['penerbit']) ?></p>
      <p><strong>📦 Stok:</strong> <?= esc($buku['stok']) ?></p>
      <p><strong>📍 Lokasi:</strong> <?= esc($buku['lokasi']) ?></p>
    </div>

    <img src="<?= $qr ?>" alt="QR Buku" class="img-fluid">

    <div class="mt-4 d-flex justify-content-center gap-3">
      <a href="/buku" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <a href="<?= $qr ?>" download class="btn btn-success">
        <i class="bi bi-download"></i> Download QR
      </a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
