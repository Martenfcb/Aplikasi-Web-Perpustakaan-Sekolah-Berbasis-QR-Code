<h4>📖 Riwayat Peminjaman Anda</h4>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Judul Buku</th>
      <th>Kode Buku</th>
      <th>Tanggal Pinjam</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($riwayat as $r): ?>
      <tr>
        <td><?= esc($r['judul']) ?></td>
        <td><?= esc($r['kode_buku']) ?></td>
        <td><?= esc($r['tanggal_pinjam']) ?></td>
        <td>
          <?php if ($r['status'] == 'menunggu'): ?>
            <span class="badge bg-warning text-dark">Menunggu</span>
          <?php elseif ($r['status'] == 'disetujui'): ?>
            <span class="badge bg-success">Disetujui</span>
          <?php elseif ($r['status'] == 'ditolak'): ?>
            <span class="badge bg-danger">Ditolak</span>
          <?php else: ?>
            <span class="badge bg-secondary">Dikembalikan</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
