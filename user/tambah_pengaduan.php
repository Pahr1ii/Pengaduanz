<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = htmlspecialchars($_POST['judul']);
    $isi = htmlspecialchars($_POST['isi']);
    $user_id = $_SESSION['id'];

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../uploads/";
        $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        }
    }

    $query = "INSERT INTO pengaduan (user_id, judul, isi, foto) VALUES ('$user_id', '$judul', '$isi', '$foto')";
    mysqli_query($koneksi, $query);

    header("Location: pengaduan_saya.php?success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pengaduan | SMPM</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
   
   * {
            margin: 20px;
            padding: 0;
        }
  </style>
</head>
<body>
<div class="container mt-5">
  <h3>Buat Pengaduan Baru</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Judul Pengaduan</label>
      <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Isi Pengaduan</label>
      <textarea name="isi" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
      <label>Foto Bukti (opsional)</label>
      <input type="file" name="foto" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
