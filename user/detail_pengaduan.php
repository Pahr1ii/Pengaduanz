<?php
session_start();
include '../config/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

// Validasi ID
if (!isset($_GET['id'])) {
    header('Location: pengaduan_saya.php');
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['id'];

// Ambil data pengaduan milik user ini
$sql = "SELECT * FROM pengaduan WHERE id = ? AND user_id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: pengaduan_saya.php?error=not_found");
    exit();
}

$row = $res->fetch_assoc();
$stmt->close();

$status = $row['status'] ?? 'Menunggu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan | SMPM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e40af 100%) !important;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.3);
        }

        .navbar-brand {
            font-weight: 700;
            color: #ffffff !important;
        }

        .detail-container {
            max-width: 900px;
            margin: 2rem auto;
        }

        .detail-card {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .detail-header {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: #ffffff;
            padding: 2rem;
            position: relative;
        }

        .detail-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }

        .detail-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        .detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            opacity: 0.95;
        }

        .meta-item i {
            font-size: 1.1rem;
        }

        .detail-body {
            padding: 2.5rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-menunggu {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: #ffffff;
        }

        .status-diproses {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
        }

        .status-selesai {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
        }

        .status-ditolak {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
        }

        .content-section {
            margin-top: 2rem;
        }

        .content-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
        }

        .content-text {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #1e293b;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .photo-section {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e2e8f0;
        }

        .photo-preview {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.1);
            transition: transform 0.3s ease;
            max-width: 100%;
        }

        .photo-preview:hover {
            transform: scale(1.02);
        }

        .photo-preview img {
            width: 100%;
            height: auto;
            display: block;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e2e8f0;
        }

        .btn-back {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.3);
            color: #ffffff;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            color: #ffffff;
        }

        .info-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #2563eb;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-top: 1.5rem;
        }

        .info-box p {
            margin: 0;
            color: #1e40af;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .detail-container {
                margin: 1rem;
            }

            .detail-body {
                padding: 1.5rem;
            }

            .detail-title {
                font-size: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-back,
            .btn-delete {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-megaphone-fill me-2"></i>SMPM
            </a>
            <div class="d-flex">
                <a href="../auth/logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Detail Content -->
    <div class="detail-container">
        <div class="detail-card">
            <!-- Header -->
            <div class="detail-header">
                <h1 class="detail-title"><?= htmlspecialchars($row['judul']); ?></h1>
                <div class="detail-meta">
                    <div class="meta-item">
                        <i class="bi bi-calendar3"></i>
                        <span><?= date('d F Y, H:i', strtotime($row['tanggal'])); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="bi bi-info-circle"></i>
                        <span class="status-badge status-<?= strtolower(str_replace(' ', '', $status)); ?>">
                            <i class="bi bi-<?= 
                                $status == 'Selesai' ? 'check-circle' : 
                                ($status == 'Diproses' ? 'clock-history' : 
                                ($status == 'Ditolak' ? 'x-circle' : 'hourglass-split')); ?>"></i>
                            <?= htmlspecialchars($status); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="detail-body">
                <!-- Content -->
                <div class="content-section">
                    <div class="content-label">
                        <i class="bi bi-file-text me-2"></i>Isi Pengaduan
                    </div>
                    <div class="content-text">
                        <?= nl2br(htmlspecialchars($row['isi'])); ?>
                    </div>
                </div>

                <!-- Photo -->
                <?php if (!empty($row['foto'])): ?>
                    <div class="photo-section">
                        <div class="content-label">
                            <i class="bi bi-image me-2"></i>Bukti / Lampiran
                        </div>
                        <div class="photo-preview">
                            <a href="../uploads/<?= htmlspecialchars($row['foto']); ?>" target="_blank">
                                <img src="../uploads/<?= htmlspecialchars($row['foto']); ?>" 
                                     alt="Bukti Pengaduan" 
                                     class="img-fluid">
                            </a>
                        </div>
                        <p class="text-muted mt-2" style="font-size: 0.875rem;">
                            <i class="bi bi-info-circle me-1"></i>
                            Klik gambar untuk melihat dalam ukuran penuh
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Info Box -->
                <?php if ($status === 'Menunggu'): ?>
                    <div class="info-box">
                        <p>
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Status:</strong> Pengaduan Anda sedang menunggu untuk diproses oleh admin. 
                            Anda dapat menghapus pengaduan ini jika belum diproses.
                        </p>
                    </div>
                <?php elseif ($status === 'Diproses'): ?>
                    <div class="info-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-left-color: #f59e0b;">
                        <p style="color: #92400e;">
                            <i class="bi bi-clock-history me-2"></i>
                            <strong>Status:</strong> Pengaduan Anda sedang dalam proses penanganan oleh admin. 
                            Mohon tunggu hingga selesai.
                        </p>
                    </div>
                <?php elseif ($status === 'Selesai'): ?>
                    <div class="info-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-left-color: #10b981;">
                        <p style="color: #065f46;">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Status:</strong> Pengaduan Anda telah selesai ditangani. Terima kasih telah menggunakan layanan kami.
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="pengaduan_saya.php" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Daftar
                    </a>
                    <?php if ($status === 'Menunggu'): ?>
                        <a href="hapus_pengaduan.php?id=<?= $row['id']; ?>" 
                           class="btn-delete"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini? Tindakan ini tidak dapat dibatalkan.');">
                            <i class="bi bi-trash"></i>
                            Hapus Pengaduan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

