<?php
session_start();
include '../config/koneksi.php';

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Hapus user jika ada parameter id
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    // Pastikan admin tidak menghapus dirinya sendiri
    if ($id == $_SESSION['id']) {
        echo "<script>alert('Anda tidak dapat menghapus akun admin yang sedang login!'); window.location='data_user.php';</script>";
        exit();
    }

    $stmt = $koneksi->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('User berhasil dihapus!'); window.location='data_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user!'); window.location='data_user.php';</script>";
    }
    $stmt->close();
    exit();
}

// Ambil semua user dengan role user
$users = mysqli_query($koneksi, "SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola User | Admin SMPM</title>
  <link rel="stylesheet" href="../assets/style.css">
  <script>
    function konfirmasiHapus(nama, id) {
        if (confirm("Yakin ingin menghapus user '" + nama + "' ?")) {
            window.location.href = "data_user.php?hapus=" + id;
        }
    }
  </script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin SMPM</a>
    <div class="d-flex">
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>👥 Kelola Pengguna</h3>
    <a href="dashboard.php" class="btn btn-secondary btn-sm">← Kembali</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle shadow-sm">
      <thead class="table-primary text-center">
        <tr>
          <th width="60">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Tanggal Daftar</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        if (mysqli_num_rows($users) > 0): 
            while ($row = mysqli_fetch_assoc($users)): ?>
            <tr>
              <td class="text-center"><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['email']); ?></td>
              <td><?= isset($row['tanggal_daftar']) ? date('d M Y', strtotime($row['tanggal_daftar'])) : '-'; ?></td>
              <td class="text-center">
                <button class="btn btn-sm btn-danger" onclick="konfirmasiHapus('<?= htmlspecialchars($row['nama']); ?>', <?= $row['id']; ?>)">
                  Hapus
                </button>
              </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada pengguna terdaftar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
