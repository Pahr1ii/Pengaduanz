<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];

// Statistik pengaduan user
$jml_pengaduan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pengaduan WHERE user_id=$user_id"))['jml'];
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pengaduan WHERE user_id=$user_id AND status='Selesai'"))['jml'];

// Ambil berita terbaru
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna | SMPM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
       
       
        

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e40af 100%) !important;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.3);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
            color: #ffffff !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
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

        .stat-card.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, #ffffff 0%, #6ee7b7 100%);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
        }

        .stat-card.primary .stat-icon,
        .stat-card.success .stat-icon {
            background: rgba(255, 255, 255, 0.25);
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
            opacity: 0.9;
            margin: 0;
        }

       
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .action-btn {
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1.05rem;
            border-radius: 0.75rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
        }

        .action-btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.4);
        }

        .action-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(30, 64, 175, 0.5);
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
        }

        .action-btn-secondary {
            background: #ffffff;
            color: #1e40af;
            border: 2px solid #1e40af;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
        }

        .action-btn-secondary:hover {
            background: #1e40af;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }

       
        .news-section {
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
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
            margin-top: 4rem;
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

        .welcome-section,
        .stat-card,
        .news-card {
            animation: fadeInUp 0.6s ease-out;
        }

       
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }

            .main-container {
                padding: 1rem;
            }

            .welcome-section,
            .news-section {
                padding: 1.5rem;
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
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1 class="welcome-title">Halo, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</h1>
            <p class="welcome-subtitle">Selamat datang di sistem pengaduan masyarakat. Kelola pengaduan Anda dengan mudah dan efisien.</p>
        </div>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="stat-number"><?= number_format($jml_pengaduan); ?></div>
                        <div class="stat-label">Pengaduan Anda</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-number"><?= number_format($selesai); ?></div>
                        <div class="stat-label">Telah Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="tambah_pengaduan.php" class="action-btn action-btn-primary">
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Pengaduan</span>
            </a>
            <a href="pengaduan_saya.php" class="action-btn action-btn-secondary">
                <i class="bi bi-list-ul"></i>
                <span>Lihat Pengaduan Saya</span>
            </a>
        </div>

        <!-- Berita Terbaru -->
        <div class="news-section">
            <h4 class="section-title">
                <i class="bi bi-newspaper"></i>
                <span>Berita Terbaru</span>
            </h4>
            <div class="row g-4">
                <?php if (mysqli_num_rows($berita) > 0): ?>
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
                                    <img src="../<?= htmlspecialchars($path_gambar); ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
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
                        <p class="text-muted text-center">Belum ada berita terbaru.</p>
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
