<?php
session_start();
include '../config/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

// Pastikan ada ID pengaduan
if (!isset($_GET['id'])) {
    header("Location: pengaduan_saya.php");
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['id'];

// Cek apakah laporan benar milik user ini dan status masih "Menunggu"
$cek = $koneksi->prepare("SELECT foto, status FROM pengaduan WHERE id = ? AND user_id = ?");
$cek->bind_param("ii", $id, $user_id);
$cek->execute();
$res = $cek->get_result();

if ($res->num_rows === 0) {
    // Kalau bukan milik dia, redirect
    $cek->close();
    header("Location: pengaduan_saya.php?error=not_owner");
    exit();
}

$data = $res->fetch_assoc();
$cek->close();

// Cek apakah status masih "Menunggu"
$status = $data['status'] ?? 'Menunggu';
if ($status !== 'Menunggu') {
    header("Location: pengaduan_saya.php?error=cannot_delete");
    exit();
}

// Hapus file foto kalau ada
if (!empty($data['foto'])) {
    $filePath = "../uploads/" . $data['foto'];
    if (file_exists($filePath)) {
        unlink($filePath); // hapus file fisik
    }
}

// Hapus data di database
$del = $koneksi->prepare("DELETE FROM pengaduan WHERE id = ? AND user_id = ? AND status = 'Menunggu'");
$del->bind_param("ii", $id, $user_id);
if ($del->execute()) {
    $del->close();
    header("Location: pengaduan_saya.php?deleted=1");
} else {
    $del->close();
    header("Location: pengaduan_saya.php?error=cannot_delete");
}
exit();
?>
