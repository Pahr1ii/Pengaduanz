<?php
session_start();
include '../config/koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Validasi ID
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}
$id = intval($_GET['id']);

// Proses update status jika form disubmit
$allowed_status = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];
$update_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $new_status = trim($_POST['status']);
    if (!in_array($new_status, $allowed_status, true)) {
        $update_msg = 'Status tidak valid.';
    } else {
        $stmt = $koneksi->prepare("UPDATE pengaduan SET status = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('si', $new_status, $id);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: detail_pengaduan.php?id={$id}&updated=1");
                exit();
            } else {
                $update_msg = 'Gagal memperbarui status: ' . htmlspecialchars($koneksi->error);
                $stmt->close();
            }
        } else {
            $update_msg = 'Gagal menyiapkan query: ' . htmlspecialchars($koneksi->error);
        }
    }
}

// Ambil data pengaduan
$sql = "SELECT p.*, u.nama AS nama_pelapor
        FROM pengaduan p
        LEFT JOIN users u ON p.user_id = u.id
        WHERE p.id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "Pengaduan tidak ditemukan.";
    exit();
}

$row = $res->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pengaduan - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head>
<body class="bg-light">
<div class="container mt-4">
  <a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Status berhasil diperbarui.</div>
  <?php endif; ?>

  <?php if ($update_msg): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($update_msg) ?></div>
  <?php endif; ?>

  <div class="card mb-3">
    <div class="card-body">
      <h4 class="card-title"><?= htmlspecialchars($row['judul'] ?? $row['judul_pengaduan'] ?? 'Judul tidak tersedia') ?></h4>
      <p><strong>Pelapor:</strong> <?= htmlspecialchars($row['nama_pelapor'] ?? '-') ?></p>
      <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($row['tanggal'] ?? $row['tanggal_pengaduan'] ?? date('Y-m-d H:i'))) ?></p>
      <p><strong>Status sekarang:</strong>
        <span class="badge bg-<?= ($row['status']=='Selesai') ? 'success' : (($row['status']=='Diproses') ? 'warning' : (($row['status']=='Ditolak') ? 'danger' : 'secondary')) ?>">
          <?= htmlspecialchars($row['status']) ?>
        </span>
      </p>
      <hr>
      <p><?= nl2br(htmlspecialchars($row['isi'] ?? $row['isi_pengaduan'] ?? '-')) ?></p>

      <!-- 🔍 BAGIAN LIHAT FILE -->
  <?php if (!empty($row['foto'])): ?>
  <hr>
  <p><strong>Bukti / Lampiran:</strong></p>

  <?php
  $uploadPath = trim($row['foto']);
  if (strpos($uploadPath, 'uploads/') === 0) {
      $filePath = '../' . $uploadPath;
  } else {
      $filePath = '../uploads/' . $uploadPath;
  }

  $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
  ?>

  <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
    <img src="<?= htmlspecialchars($filePath) ?>" class="img-fluid rounded border mb-3" style="max-width: 420px;">
  <?php elseif ($ext === 'pdf'): ?>
    <iframe src="<?= htmlspecialchars($filePath) ?>" width="100%" height="500px" class="border rounded mb-3"></iframe>
  <?php else: ?>
    <p class="text-muted">File tidak bisa dipratinjau (<?= strtoupper($ext) ?>).</p>
  <?php endif; ?>

  <a href="<?= htmlspecialchars($filePath) ?>" download class="btn btn-outline-primary btn-sm">
    📥 Unduh File
  </a>
<?php else: ?>
  <p class="text-muted mt-3">Tidak ada file yang dikirim oleh user.</p>
<?php endif; ?>
    </div>
  </div>

  <!-- Form ubah status -->
  <div class="card">
    <div class="card-body">
      <h5>Ubah Status Pengaduan</h5>
      <form method="post" class="row g-3 align-items-center">
        <div class="col-auto">
          <select name="status" class="form-select" required>
            <?php foreach ($allowed_status as $st): ?>
              <option value="<?= $st ?>" <?= ($row['status'] === $st) ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-success">Update Status</button>
        </div>
      </form>
      <small class="text-muted d-block mt-2">Status diubah oleh admin. Pastikan memilih status sesuai alur.</small>
    </div>
  </div>
</div>
</body>
</html>
