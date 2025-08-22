<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>📝 Registrasi - Perpustakaan QR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, #dfe9f3, #e4ecf5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            animation: fadeInUp 0.7s ease-in-out;
        }

        .form-control, select.form-control {
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.85);
        }

        .btn-primary {
            background: linear-gradient(to right, #6c5ce7, #a29bfe);
            border: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #5e50d3;
            transform: scale(1.03);
        }

        label { font-weight: 500; }

        .footer-text { font-size: 0.9rem; color: #888; }

        .register-card h4 {
            font-weight: 700;
            color: #2d3436;
        }

        .logo-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert { max-width: 500px; margin: 10px auto; }
    </style>
</head>
<body>

<div class="container">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?php
            $errors = session()->getFlashdata('error');
            if (is_array($errors)) {
                foreach ($errors as $e) {
                    echo "<div>- $e</div>";
                }
            } else {
                echo $errors;
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="register-card mx-auto text-center">
        <img src="https://yt3.googleusercontent.com/ytc/AIdro_l30VKKvH_Y4LMYozRFIoirDXnbo2j2RIGa3d14Ll5xdw=s900-c-k-c0x00ffffff-no-rj" class="logo-img" alt="Logo">
        <h4 class="mb-4">Registrasi Pengguna Baru</h4>

        <form action="/register" method="post" class="text-start">
            <div class="mb-3">
                <label for="nama">👤 Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" required value="<?= old('nama') ?>">
            </div>
            <div class="mb-3">
                <label for="username">🆔 Username</label>
                <input type="text" name="username" id="username" class="form-control" required value="<?= old('username') ?>">
            </div>
            <div class="mb-3">
                <label for="password">🔒 Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="role">🎓 Role / Aktor</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="">-- Pilih Aktor --</option>
                    <option value="pustakawan" <?= old('role') == 'pustakawan' ? 'selected' : '' ?>>📚 Pustakawan</option>
                    <option value="guru" <?= old('role') == 'guru' ? 'selected' : '' ?>>👨‍🏫 Guru</option>
                    <option value="siswa" <?= old('role') == 'siswa' ? 'selected' : '' ?>>🎒 Siswa</option>
                    <option value="kepsek" <?= old('role') == 'kepsek' ? 'selected' : '' ?>>🎓 Kepala Sekolah</option>
                    <option value="wakil" <?= old('role') == 'wakil' ? 'selected' : '' ?>>🎓 Wakil Kepala Sekolah</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">🚀 Daftar Sekarang</button>
        </form>

        <div class="text-center mt-3">
            <a href="/login" class="text-decoration-none">Sudah punya akun? <strong>Login di sini</strong></a>
            <a href="/" class="btn btn-outline-dark w-100 mt-2">
                <i class="fas fa-home me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <p class="text-center mt-3 footer-text">© <?= date('Y') ?> Perpustakaan QR • Marten Shandra</p>
</div>

</body>
</html>
