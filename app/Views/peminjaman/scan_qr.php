<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📷 Scan QR Buku</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://unpkg.com/html5-qrcode"></script>

  <style>
    body { background-color: #f7f9fc; font-family: 'Segoe UI', sans-serif; }
    .scanner-wrapper { background-color: #fff; padding: 2rem; border-radius: 1rem; max-width: 800px; margin: 2rem auto; }
    #reader { border: 3px dashed #2196f3; border-radius: 12px; background-color: #fafafa; padding: 10px; min-height: 300px; }
    .navbar { background: linear-gradient(90deg, #0d6efd, #0b5ed7); }
    .navbar-brand { font-weight: bold; }
    .notif { position: fixed; top: 20px; right: 20px; background: #28a745; color: white; padding: 10px 16px; border-radius: 8px; font-weight: 500; z-index: 9999; display: none; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">📚 Perpustakaan</a>
    <div class="collapse navbar-collapse justify-content-end">
      <div class="d-flex gap-2">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-light btn-sm">← Kembali</a>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="scanner-wrapper">
  <h4 class="text-center text-primary mb-4"><i class="bi bi-qr-code-scan me-2"></i>Scan QR Buku</h4>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger text-center"><?= session()->getFlashdata('error') ?></div>
  <?php elseif (session()->getFlashdata('success')): ?>
    <div class="alert alert-success text-center"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <div id="reader" class="w-100"></div>
  <p class="text-center text-muted mt-3">📱 Arahkan kamera ke QR Code buku untuk meminjam</p>
</div>

<div id="notif" class="notif">✅ Berhasil memindai QR!</div>

<audio id="beep" src="https://www.soundjay.com/buttons/sounds/beep-07.mp3" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const scanner = new Html5Qrcode("reader");
  const config = { fps: 10, qrbox: 250 };

  function showNotif() {
    const notif = document.getElementById('notif');
    notif.style.display = 'block';
    setTimeout(() => notif.style.display = 'none', 2000);
  }

  function onScanSuccess(decodedText) {
    document.getElementById('beep').play();
    showNotif();

    scanner.stop().then(() => {
      setTimeout(() => {
        let finalCode = decodedText;

        // Kalau QR berisi URL lengkap, ambil kode terakhir
        if (decodedText.includes("/")) {
          const parts = decodedText.split("/");
          finalCode = parts.pop() || parts.pop(); // ambil terakhir
        }

        // Redirect aman pakai base_url
        window.location.href = "<?= base_url('pinjam') ?>/" + encodeURIComponent(finalCode);
      }, 1500);
    });
  }

  Html5Qrcode.getCameras().then(cameras => {
    if (cameras && cameras.length) {
      scanner.start({ facingMode: "environment" }, config, onScanSuccess)
        .catch(err => alert("Tidak dapat mengakses kamera: " + err));
    } else {
      alert("Tidak ada kamera terdeteksi.");
    }
  });
</script>
</body>
</html>
