<?php
session_start();
include('../config/koneksi.php');

// ✅ Cegah akses tanpa login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Tambah berita baru
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../uploads/";
        $fileName = time() . '_' . basename($_FILES['gambar']['name']);
        $targetFile = $targetDir . $fileName;

        // ✅ Upload file dan simpan hanya nama file-nya di database (bukan path lengkap)
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $gambar = $fileName;
        }
    }

    $query = "INSERT INTO berita (judul, isi, gambar) VALUES ('$judul', '$isi', '$gambar')";
    mysqli_query($koneksi, $query);
    header("Location: berita.php?msg=Berita berhasil ditambahkan");
    exit();
}

// Hapus berita
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM berita WHERE id='$id'"));

    // ✅ Hapus file jika ada
    if ($data && !empty($data['gambar']) && file_exists("../uploads/" . $data['gambar'])) {
        unlink("../uploads/" . $data['gambar']);
    }

    mysqli_query($koneksi, "DELETE FROM berita WHERE id='$id'");
    header("Location: berita.php?msg=Berita dihapus");
    exit();
}

$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">Admin Panel - Berita</span>
    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
        <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Tambah Berita Baru</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul berita" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="isi" rows="4" class="form-control" placeholder="Tulis isi berita..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>
                <button type="submit" name="tambah" class="btn btn-success">
                    <i class="bi bi-upload"></i> Publikasikan
                </button>
            </form>
        </div>
    </div>

    <h5 class="mb-3 fw-bold">Daftar Berita</h5>
    <div class="table-responsive shadow-sm bg-white rounded">
        <table class="table table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($berita)): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td class="text-center"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                    <td class="text-center">
                        <?php if($row['gambar']): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" width="80" class="img-thumbnail rounded">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus berita ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
