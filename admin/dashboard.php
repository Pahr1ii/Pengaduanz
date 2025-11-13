<?php
session_start();
include '../config/koneksi.php';

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Statistik ringkasan
$total_pengaduan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan"))['total'];
$proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Diproses'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Selesai'"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role='user'"))['total'];

// Berita terbaru
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin | SMPM</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    footer {
      margin-top: auto;
      background-color: #003366;
      color: white;
      text-align: center;
      padding: 12px 0;
      font-size: 0.9rem;
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Admin SMPM</a>
    <div class="d-flex gap-2">
      <a href="data_user.php" class="btn btn-light btn-sm">Kelola User</a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Konten utama -->
<div class="container mt-4 mb-5">
  <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</h2>
  <p class="text-muted">Ini adalah halaman utama admin untuk mengelola sistem pengaduan.</p>

  <!-- Statistik -->
  <div class="row mt-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $total_pengaduan; ?></h4>
          <p>Total Pengaduan</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $proses; ?></h4>
          <p>Diproses</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $selesai; ?></h4>
          <p>Selesai</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-secondary mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $total_user; ?></h4>
          <p>Jumlah Pengguna</p>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔗 Tombol ke Laporan Pengaduan -->
  <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h4>📋 Pengaduan Terbaru</h4>
    <a href="laporan.php" class="btn btn-outline-primary btn-sm">Kelola Semua Laporan</a>
  </div>

  <!-- Pengaduan Terbaru -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped mt-2">
      <thead class="table-primary text-center">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Judul</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $pengaduan = mysqli_query($koneksi, "
          SELECT p.*, u.nama 
          FROM pengaduan p 
          JOIN users u ON p.user_id = u.id 
          ORDER BY p.tanggal DESC LIMIT 5
        ");
        if (mysqli_num_rows($pengaduan) > 0):
          while ($row = mysqli_fetch_assoc($pengaduan)): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['judul']); ?></td>
              <td class="text-center">
                <span class="badge bg-<?= $row['status']=='Selesai'?'success':($row['status']=='Diproses'?'warning':'secondary'); ?>">
                  <?= htmlspecialchars($row['status']); ?>
                </span>
              </td>
              <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
              <td class="text-center">
                <a href="detail_pengaduan.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
              </td>
            </tr>
          <?php endwhile;
        else: ?>
          <tr><td colspan="6" class="text-center text-muted">Belum ada pengaduan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Berita Terbaru -->
  <h4 class="mt-5">📰 Berita Terbaru</h4>
  <div class="row mt-3">
    <?php if (mysqli_num_rows($berita) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($berita)): ?>
        <div class="col-md-3 mb-3">
          <div class="card shadow-sm h-100">
            <?php
              $path_gambar = $row['gambar'];
              if (!str_starts_with($path_gambar, 'uploads/')) {
                  $path_gambar = 'uploads/' . $path_gambar;
              }
            ?>
            <?php if($row['gambar']): ?>
              <img src="../<?= htmlspecialchars($path_gambar); ?>" class="card-img-top" style="height:150px; object-fit:cover;">
            <?php endif; ?>
            <div class="card-body">
              <h6 class="card-title"><?= htmlspecialchars($row['judul']); ?></h6>
              <p class="card-text small"><?= substr(strip_tags($row['isi']), 0, 80); ?>...</p>
              <a href="../detail_berita.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Baca</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-muted">Belum ada berita terbaru.</p>
    <?php endif; ?>
  </div>

  <div class="text-end">
    <a href="berita.php" class="btn btn-outline-primary btn-sm">Lihat Semua Berita</a>
  </div>
</div>

<!-- 🔹 Footer -->
<footer class="bg-primary text-white text-center py-3 mt-4">
  <small>© <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
