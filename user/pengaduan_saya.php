<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];
$pengaduan = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE user_id='$user_id' ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengaduan Saya | SMPM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Pengaduan Saya</h3>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Pengaduan berhasil dikirim!</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Laporan berhasil dihapus.</div>
  <?php elseif (isset($_GET['error']) && $_GET['error'] === 'not_owner'): ?>
    <div class="alert alert-danger">Kamu tidak punya izin menghapus laporan itu.</div>
  <?php elseif (isset($_GET['error']) && $_GET['error'] === 'cannot_delete'): ?>
    <div class="alert alert-warning">Laporan tidak bisa dihapus karena sudah diproses atau selesai.</div>
  <?php endif; ?>

  <table class="table table-bordered mt-3">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Foto</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($pengaduan)):
        $status = $row['status'] ?? 'Menunggu';
      ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['judul']); ?></td>
          <td>
            <span class="badge bg-<?= 
              $status == 'Selesai' ? 'success' : 
              ($status == 'Diproses' ? 'warning' : 'secondary'); ?>">
              <?= htmlspecialchars($status); ?>
            </span>
          </td>
          <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
          <td><?= $row['foto'] ? "<a href='../uploads/{$row['foto']}' target='_blank'>Lihat</a>" : "-"; ?></td>
          <td>
            <?php if ($status === 'Menunggu'): ?>
              <a href="hapus_pengaduan.php?id=<?= $row['id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin ingin menghapus laporan ini?');">
                 Hapus
              </a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>
