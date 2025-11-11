<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
$pengaduan = mysqli_query($koneksi, "SELECT p.*, u.nama FROM pengaduan p JOIN users u ON p.user_id=u.id ORDER BY p.tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pengaduan | SMPM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Kelola Pengaduan</h3>
  <table class="table table-bordered mt-3">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>Nama Pelapor</th>
        <th>Judul</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($pengaduan)) {
          echo "<tr>
              <td>{$no}</td>
              <td>{$row['nama']}</td>
              <td>{$row['judul']}</td>
              <td><span class='badge bg-".($row['status']=='Selesai'?'success':($row['status']=='Diproses'?'warning':'secondary'))."'>{$row['status']}</span></td>
              <td>".date('d M Y', strtotime($row['tanggal']))."</td>
              <td><a href='detail_pengaduan.php?id={$row['id']}' class='btn btn-sm btn-primary'>Detail</a></td>
            </tr>";
          $no++;
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
