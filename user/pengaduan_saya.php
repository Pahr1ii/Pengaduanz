<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];
$pengaduan = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE user_id='$user_id' ORDER BY tanggal DESC");
$total_pengaduan = mysqli_num_rows($pengaduan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Saya | SMPM</title>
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

        .main-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.25rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
            margin: 0;
        }

        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .table-container {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: #ffffff;
        }

        .table thead th {
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
        }

        .table tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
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

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-detail {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
            color: #ffffff;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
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
            margin-top: 2rem;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.3);
            color: #ffffff;
        }

        .photo-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .photo-link:hover {
            color: #1e40af;
            gap: 0.75rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h4 {
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-detail,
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

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="bi bi-file-earmark-text"></i>
                Daftar Pengaduan Saya
            </h1>
            <p class="page-subtitle">Kelola dan pantau status pengaduan yang telah Anda kirimkan</p>
            <div class="stats-badge">
                <i class="bi bi-list-check"></i>
                Total: <?= number_format($total_pengaduan); ?> Pengaduan
            </div>
        </div>

        <!-- Alerts -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success animate-fade-in">
                <i class="bi bi-check-circle me-2"></i>
                Pengaduan berhasil dikirim!
            </div>
        <?php elseif (isset($_GET['deleted'])): ?>
            <div class="alert alert-success animate-fade-in">
                <i class="bi bi-check-circle me-2"></i>
                Laporan berhasil dihapus.
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'not_owner'): ?>
            <div class="alert alert-danger animate-fade-in">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Kamu tidak punya izin menghapus laporan itu.
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'cannot_delete'): ?>
            <div class="alert alert-warning animate-fade-in">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Laporan tidak bisa dihapus karena sudah diproses atau selesai.
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'not_found'): ?>
            <div class="alert alert-danger animate-fade-in">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Pengaduan tidak ditemukan.
            </div>
        <?php endif; ?>

        <!-- Table Container -->
        <?php if ($total_pengaduan > 0): ?>
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($pengaduan, 0);
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($pengaduan)):
                                $status = $row['status'] ?? 'Menunggu';
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['judul']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower(str_replace(' ', '', $status)); ?>">
                                            <i class="bi bi-<?= 
                                                $status == 'Selesai' ? 'check-circle' : 
                                                ($status == 'Diproses' ? 'clock-history' : 
                                                ($status == 'Ditolak' ? 'x-circle' : 'hourglass-split')); ?>"></i>
                                            <?= htmlspecialchars($status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= date('d M Y', strtotime($row['tanggal'])); ?>
                                    </td>
                                    <td>
                                        <?php if ($row['foto']): ?>
                                            <a href="../uploads/<?= htmlspecialchars($row['foto']); ?>" 
                                               target="_blank" 
                                               class="photo-link">
                                                <i class="bi bi-image"></i>
                                                Lihat Foto
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="detail_pengaduan.php?id=<?= $row['id']; ?>" 
                                               class="btn-detail">
                                                <i class="bi bi-eye"></i>
                                                Detail
                                            </a>
                                            <?php if ($status === 'Menunggu'): ?>
                                                <a href="hapus_pengaduan.php?id=<?= $row['id']; ?>" 
                                                   class="btn-delete"
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini? Tindakan ini tidak dapat dibatalkan.');">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Belum Ada Pengaduan</h4>
                    <p>Anda belum mengirimkan pengaduan apapun. Klik tombol di bawah untuk membuat pengaduan baru.</p>
                    <a href="tambah_pengaduan.php" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>
                        Buat Pengaduan Baru
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Back Button -->
        <a href="dashboard.php" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

