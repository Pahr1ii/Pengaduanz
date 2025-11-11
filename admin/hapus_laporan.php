<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    $query = "DELETE FROM pengaduan WHERE id = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Laporan berhasil dihapus!');
                window.location.href = 'laporan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus laporan!');
                window.location.href = 'laporan.php';
              </script>";
    }
} else {
    header('Location: laporan.php');
    exit;
}
?>
