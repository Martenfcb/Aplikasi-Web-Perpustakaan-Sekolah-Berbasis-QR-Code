<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Peminjaman Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>📥 Ajukan Peminjaman Buku</h3>
  <form action="/peminjaman/simpan" method="post">
    <div class="mb-3">
      <label for="id_buku" class="form-label">Pilih Buku</label>
      <select name="id_buku" id="id_buku" class="form-select" required>
        <option value="">-- Pilih --</option>
        <?php foreach($buku as $b): ?>
          <option value="<?= $b['id'] ?>"><?= $b['judul'] ?> (<?= $b['stok'] ?> tersedia)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Kirim Permintaan</button>
  </form>
</div>
</body>
</html>
