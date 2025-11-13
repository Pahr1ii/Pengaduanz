<?php
session_start();
include('../config/koneksi.php');

// Ambil semua berita
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
$total_berita = mysqli_num_rows($berita);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Terkini | SMPM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/style.css">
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            flex: 1;
        }

        .page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.25rem;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1.05rem;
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

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .news-card {
            background: #ffffff;
            border-radius: 1.25rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(30, 64, 175, 0.15);
            border-color: #3b82f6;
        }

        .news-card-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        }

        .news-card:hover .news-card-image {
            transform: scale(1.05);
        }

        .news-card-body {
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .news-date {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .news-card-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 0;
        }

        .news-card-text {
            color: #64748b;
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }

        .news-card-btn {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: auto;
        }

        .news-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .empty-state-icon {
            font-size: 5rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }

        .empty-state h4 {
            color: #1e293b;
            margin-bottom: 0.75rem;
            font-weight: 700;
        }

        .empty-state p {
            color: #64748b;
            margin-bottom: 1.5rem;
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

        .news-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .news-card:nth-child(1) { animation-delay: 0.1s; }
        .news-card:nth-child(2) { animation-delay: 0.2s; }
        .news-card:nth-child(3) { animation-delay: 0.3s; }
        .news-card:nth-child(4) { animation-delay: 0.4s; }
        .news-card:nth-child(5) { animation-delay: 0.5s; }
        .news-card:nth-child(6) { animation-delay: 0.6s; }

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

            .news-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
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
                <a href="dashboard.php" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="bi bi-newspaper"></i>
                Berita Terkini
            </h1>
            <p class="page-subtitle">Dapatkan informasi dan update terbaru seputar pengaduan masyarakat</p>
            <div class="stats-badge">
                <i class="bi bi-list-check"></i>
                Total: <?= number_format($total_berita); ?> Berita
            </div>
        </div>

        <!-- News Grid -->
        <?php if($total_berita > 0): ?>
            <div class="news-grid">
                <?php 
                mysqli_data_seek($berita, 0);
                while($row = mysqli_fetch_assoc($berita)): 
                    $path_gambar = $row['gambar'];
                    if (!str_starts_with($path_gambar, 'uploads/')) {
                        $path_gambar = 'uploads/' . $path_gambar;
                    }
                ?>
                    <div class="news-card">
                        <?php if($row['gambar']): ?>
                            <img src="../<?= htmlspecialchars($path_gambar); ?>" 
                                 class="news-card-image" 
                                 alt="<?= htmlspecialchars($row['judul']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x250/1e40af/ffffff?text=Berita" 
                                 class="news-card-image" 
                                 alt="Default">
                        <?php endif; ?>
                        <div class="news-card-body">
                            <div class="news-date">
                                <i class="bi bi-calendar3"></i>
                                <?= date('d F Y', strtotime($row['tanggal'])); ?>
                            </div>
                            <h6 class="news-card-title"><?= htmlspecialchars($row['judul']); ?></h6>
                            <p class="news-card-text"><?= substr(strip_tags($row['isi']), 0, 100); ?>...</p>
                            <a href="../detail_berita.php?id=<?= $row['id']; ?>" class="news-card-btn">
                                <span>Baca Selengkapnya</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox empty-state-icon"></i>
                <h4>Belum Ada Berita</h4>
                <p>Belum ada berita yang tersedia saat ini. Silakan kembali lagi nanti.</p>
                <a href="dashboard.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        <?php endif; ?>

        <!-- Back Button -->
        <?php if($total_berita > 0): ?>
            <div class="text-center">
                <a href="dashboard.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <small>&copy; <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
