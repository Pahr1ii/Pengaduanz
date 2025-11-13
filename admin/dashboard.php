<?php
session_start();
include '../config/koneksi.php';

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Statistik ringkasan
$total_pengaduan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan"))['total'];
$proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Diproses'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Selesai'"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role='user'"))['total'];

// Berita terbaru
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SMPM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
            flex: 1;
        }

        .welcome-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.25rem;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .welcome-title {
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

        .welcome-subtitle {
            color: #64748b;
            font-size: 1.05rem;
            margin: 0;
        }

        .stats-container {
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(30, 64, 175, 0.15);
            border-color: #3b82f6;
        }

        .stat-card.primary {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: #ffffff;
        }

        .stat-card.primary::before {
            background: linear-gradient(90deg, #ffffff 0%, #93c5fd 100%);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, #ffffff 0%, #fde68a 100%);
        }

        .stat-card.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, #ffffff 0%, #6ee7b7 100%);
        }

        .stat-card.secondary {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: #ffffff;
        }

        .stat-card.secondary::before {
            background: linear-gradient(90deg, #ffffff 0%, #cbd5e1 100%);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .stat-label {
            font-size: 1.05rem;
            font-weight: 500;
            opacity: 0.95;
            margin: 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .table-container {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 2.5rem;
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

        .news-section {
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .news-card {
            background: #ffffff;
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(30, 64, 175, 0.15);
            border-color: #3b82f6;
        }

        .news-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .news-card:hover img {
            transform: scale(1.05);
        }

        .news-card-body {
            padding: 1.5rem;
        }

        .news-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-card-text {
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-card-btn {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .news-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
        }

        .view-all-btn {
            text-align: right;
            margin-top: 1.5rem;
        }

        .view-all-link {
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .view-all-link:hover {
            color: #2563eb;
            gap: 0.75rem;
        }

        footer {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: rgba(255, 255, 255, 0.9);
            padding: 2rem 0;
            margin-top: auto;
            text-align: center;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #3b82f6 50%, transparent 100%);
        }

        footer small {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card,
        .news-card {
            animation: fadeInUp 0.6s ease-out;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 1rem auto;
            }

            .welcome-section {
                padding: 1.5rem;
            }

            .welcome-title {
                font-size: 1.5rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-shield-check me-2"></i>Admin SMPM
            </a>
            <div class="d-flex gap-2">
                <a href="data_user.php" class="btn btn-light btn-sm">
                    <i class="bi bi-people me-1"></i>Kelola User
                </a>
                <a href="../auth/logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1 class="welcome-title">
                <i class="bi bi-speedometer2"></i>
                Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?> 👋
            </h1>
            <p class="welcome-subtitle">Ini adalah halaman utama admin untuk mengelola sistem pengaduan masyarakat.</p>
        </div>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="stat-number"><?= number_format($total_pengaduan); ?></div>
                        <div class="stat-label">Total Pengaduan</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="stat-number"><?= number_format($proses); ?></div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-number"><?= number_format($selesai); ?></div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card secondary">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-number"><?= number_format($total_user); ?></div>
                        <div class="stat-label">Jumlah Pengguna</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaduan Terbaru -->
        <div class="section-header">
            <h4 class="section-title">
                <i class="bi bi-list-ul"></i>
                Pengaduan Terbaru
            </h4>
            <a href="laporan.php" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-gear me-1"></i>Kelola Semua Laporan
            </a>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $pengaduan = mysqli_query($koneksi, "
                            SELECT p.*, u.nama 
                            FROM pengaduan p 
                            JOIN users u ON p.user_id = u.id 
                            ORDER BY p.tanggal DESC LIMIT 5
                        ");
                        if (mysqli_num_rows($pengaduan) > 0):
                            while ($row = mysqli_fetch_assoc($pengaduan)): 
                                $status = $row['status'] ?? 'Menunggu';
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower(str_replace(' ', '', $status)); ?>">
                                        <i class="bi bi-<?= 
                                            $status == 'Selesai' ? 'check-circle' : 
                                            ($status == 'Diproses' ? 'clock-history' : 'hourglass-split'); ?>"></i>
                                        <?= htmlspecialchars($status); ?>
                                    </span>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= date('d M Y', strtotime($row['tanggal'])); ?>
                                </td>
                                <td>
                                    <a href="detail_pengaduan.php?id=<?= $row['id']; ?>" class="btn-detail">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox d-block mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                                    Belum ada pengaduan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Berita Terbaru -->
        <div class="news-section">
            <div class="section-header" style="padding: 0; background: transparent; box-shadow: none; border: none; margin-bottom: 1.5rem;">
                <h4 class="section-title">
                    <i class="bi bi-newspaper"></i>
                    Berita Terbaru
                </h4>
            </div>
            <div class="row g-4">
                <?php 
                mysqli_data_seek($berita, 0);
                if (mysqli_num_rows($berita) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($berita)): ?>
                        <?php
                            $path_gambar = $row['gambar'];
                            if (!str_starts_with($path_gambar, 'uploads/')) {
                                $path_gambar = 'uploads/' . $path_gambar;
                            }
                        ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="news-card">
                                <?php if($row['gambar']): ?>
                                    <img src="../<?= htmlspecialchars($path_gambar); ?>" 
                                         alt="<?= htmlspecialchars($row['judul']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x250/1e40af/ffffff?text=Berita" alt="Default">
                                <?php endif; ?>
                                <div class="news-card-body">
                                    <h6 class="news-card-title"><?= htmlspecialchars($row['judul']); ?></h6>
                                    <p class="news-card-text"><?= substr(strip_tags($row['isi']), 0, 80); ?>...</p>
                                    <a href="../detail_berita.php?id=<?= $row['id']; ?>" class="news-card-btn">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-muted text-center py-4">
                            <i class="bi bi-inbox d-block mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                            Belum ada berita terbaru.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="view-all-btn">
                <a href="berita.php" class="view-all-link">
                    <span>Lihat Semua Berita</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <small>&copy; <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
