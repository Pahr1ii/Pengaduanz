<?php
session_start();
include '../config/koneksi.php';

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT p.*, u.nama AS nama_pelapor 
          FROM pengaduan p 
          JOIN users u ON p.user_id = u.id";

if ($filter_status != '') {
    $query .= " WHERE p.status = '$filter_status'";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <h2>Laporan Pengaduan</h2>
        <a href="dashboard.php" class="btn btn-secondary">⬅ Kembali</a>
    </header>

    <form method="GET" action="" class="mb-3">
        <label>Filter Status:</label>
        <select name="status" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <option value="">Semua</option>
            <option value="Menunggu" <?= $filter_status=='Menunggu'?'selected':'' ?>>Menunggu</option>
            <option value="Diproses" <?= $filter_status=='Diproses'?'selected':'' ?>>Diproses</option>
            <option value="Selesai" <?= $filter_status=='Selesai'?'selected':'' ?>>Selesai</option>
            <option value="Ditolak" <?= $filter_status=='Ditolak'?'selected':'' ?>>Ditolak</option>
        </select>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$no}</td>
                            <td>".htmlspecialchars($row['nama_pelapor'])."</td>
                            <td>".htmlspecialchars($row['judul'])."</td>
                            <td>".date('d M Y', strtotime($row['tanggal']))."</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='hapus_laporan.php?id={$row['id']}' 
                                   onclick='return confirm(\"Yakin ingin menghapus laporan ini?\");' 
                                   class='btn btn-danger btn-sm'>Hapus</a>
                            </td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>Tidak ada laporan ditemukan</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
