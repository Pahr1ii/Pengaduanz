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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark" style="background-color:#003366;">
  <div class="container-fluid">
    <span class="navbar-brand">Berita Terkini</span>
    <a href="dashboard.php" class="btn btn-light btn-sm">Kembali</a>
  </div>
</nav>

<div class="container py-4">
    <div class="row">
        <?php if(mysqli_num_rows($berita) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($berita)): ?>
                <?php 
                    // Normalisasi path gambar
                    $gambarRelatif = ltrim($row['gambar'], '/'); 
                    $gambarPath = "../" . $gambarRelatif; // pastikan path gambar benar
                    
                    // Cek apakah path gambar benar, jika tidak tambahkan 'uploads/'
                    $path_gambar = $row['gambar'];
                    if (!str_starts_with($path_gambar, 'uploads/')) {
                        $path_gambar = 'uploads/' . $path_gambar;
                    }
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <!-- Tampilkan gambar jika ada -->
                        <?php if($row['gambar']): ?>
                            <img src="../<?= htmlspecialchars($path_gambar); ?>" class="card-img-top" style="height:150px; object-fit:cover;" alt="Gambar Berita">
                        <?php else: ?>
                            <img src="../uploads/default-image.jpg" class="card-img-top" style="height:150px; object-fit:cover;" alt="Gambar Default">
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
            <p class="text-muted text-center">Belum ada berita tersedia.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
