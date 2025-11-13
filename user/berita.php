<?php
session_start();
include('../config/koneksi.php');

// Ambil semua berita
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Terkini</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        main {
            flex: 1;
        }
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 12px 0;
            margin-top: auto;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#003366;">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">📰 Berita Terkini</span>
    <a href="dashboard.php" class="btn btn-light btn-sm">Kembali</a>
  </div>
</nav>

<main class="container py-4">
    <div class="row">
        <?php if(mysqli_num_rows($berita) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($berita)): ?>
                <?php 
                    $path_gambar = $row['gambar'];
                    if (!str_starts_with($path_gambar, 'uploads/')) {
                        $path_gambar = 'uploads/' . $path_gambar;
                    }
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm">
                        <?php if($row['gambar']): ?>
                            <img src="../<?= htmlspecialchars($path_gambar); ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="Gambar Berita">
                        <?php else: ?>
                            <img src="../uploads/default-image.jpg" class="card-img-top" style="height:180px; object-fit:cover;" alt="Gambar Default">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?= htmlspecialchars($row['judul']); ?></h6>
                            <p class="card-text small flex-grow-1"><?= substr(strip_tags($row['isi']), 0, 80); ?>...</p>
                            <a href="../detail_berita.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm mt-auto">Baca</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted text-center">Belum ada berita tersedia.</p>
        <?php endif; ?>
    </div>
</main>

<footer class="bg-primary text-white text-center py-3 mt-4">
  <small>© <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM</small>
</footer>

</body>
</html>
