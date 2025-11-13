<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];

// Statistik pengaduan user
$jml_pengaduan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pengaduan WHERE user_id=$user_id"))['jml'];
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pengaduan WHERE user_id=$user_id AND status='Selesai'"))['jml'];

// Ambil berita terbaru
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pengguna | SMPM</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">SMPM</a>
    <div class="d-flex">
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
  <h2>Halo, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</h2>
  <p class="text-muted">Selamat datang di sistem pengaduan masyarakat.</p>

  <!-- Statistik -->
  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card bg-primary text-white mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $jml_pengaduan; ?></h4>
          <p>Pengaduan Anda</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-success text-white mb-3 shadow-sm">
        <div class="card-body text-center">
          <h4><?= $selesai; ?></h4>
          <p>Telah Selesai</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Aksi cepat -->
  <a href="tambah_pengaduan.php" class="btn btn-primary">+ Tambah Pengaduan</a>
  <a href="pengaduan_saya.php" class="btn btn-secondary">Lihat Pengaduan Saya</a>

  <!-- Berita Terbaru -->
  <h4 class="mt-5">📰 Berita Terbaru</h4>
  <div class="row mt-3">
    <?php if (mysqli_num_rows($berita) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($berita)): ?>
        <div class="col-md-3 mb-3">
          <div class="card shadow-sm h-100">
            <?php
              $path_gambar = $row['gambar'];
              // Cegah path ganda seperti uploads/uploads/...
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

<footer class="bg-primary text-white text-center py-3 mt-4">
  <small>© <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM</small>
</footer>

</body>
</html>
