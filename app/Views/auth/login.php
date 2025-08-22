<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>🔐 Login - Perpustakaan QR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">


    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #8e9eab, #eef2f3);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            animation: fadeInUp 0.8s ease;
        }

        .login-card h4 {
            font-weight: 700;
            color: #2d3436;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.8);
        }

        .btn-primary {
            border-radius: 30px;
            background: linear-gradient(to right, #6c5ce7, #a29bfe);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #5e50d3;
            transform: scale(1.03);
        }

        .btn-outline-secondary {
            border-radius: 30px;
            font-weight: 500;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        .logo-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .alert {
            max-width: 400px;
            margin: 20px auto;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="login-card text-center mx-auto">
        <img src="https://yt3.googleusercontent.com/ytc/AIdro_l30VKKvH_Y4LMYozRFIoirDXnbo2j2RIGa3d14Ll5xdw=s900-c-k-c0x00ffffff-no-rj" class="logo-img" alt="Logo">
        <h4 class="mb-4">Login ke <span class="text-primary">Perpustakaan QR</span></h4>

        <form action="/login" method="post">
            <div class="mb-3 text-start">
                <label for="username" class="form-label">👤 Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">🔒 Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">Masuk Sekarang</button>
        </form>

      <hr class="my-4">
<a href="/register" class="btn btn-outline-secondary w-100">Belum punya akun? Daftar</a>
<a href="/" class="btn btn-outline-dark w-100 mt-2">
  <i class="fas fa-home me-1"></i> Kembali ke Beranda
</a>


    <p class="footer-text">© <?= date('Y') ?> Perpustakaan QR • Marten Shandra</p>
</div>

</body>
</html>
