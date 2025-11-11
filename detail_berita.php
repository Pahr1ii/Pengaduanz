<?php
session_start();
include __DIR__ . '/config/koneksi.php';

// Cek parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $koneksi->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container mt-5 text-center'><h5>Berita tidak ditemukan.</h5></div>";
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();

// --- Cek lokasi file gambar ---
$gambarURL = '';
if (!empty($row['gambar'])) {
    // Hilangkan path '../' kalau ada
    $cleanPath = str_replace('../', '', $row['gambar']);

    // Tambahkan 'uploads/' kalau belum ada
    if (!str_starts_with($cleanPath, 'uploads/')) {
        $cleanPath = 'uploads/' . basename($cleanPath);
    }

    // Cek file fisiknya
    if (file_exists(__DIR__ . '/' . $cleanPath)) {
        $gambarURL = $cleanPath;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($row['judul']) ?> | SMPM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <a href="javascript:history.back()" class="btn btn-secondary mb-3">← Kembali</a>

  <div class="card shadow-sm">
    <?php if ($gambarURL): ?>
      <img src="<?= htmlspecialchars($gambarURL) ?>" class="card-img-top" alt="Gambar Berita" style="max-height:400px; object-fit:cover;">
    <?php else: ?>
      <div class="text-center text-muted p-3">
        <small>⚠️ Gambar tidak ditemukan untuk berita ini.</small>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <h3 class="card-title"><?= htmlspecialchars($row['judul']) ?></h3>
      <p class="text-muted"><small><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></small></p>
      <hr>
      <p style="white-space: pre-line;"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
    </div>
  </div>
</div>
</body>
</html>
