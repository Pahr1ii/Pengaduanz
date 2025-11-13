<?php
include 'config/koneksi.php';

// Ambil statistik untuk ditampilkan
$total_pengaduan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan"))['total'];
$pengaduan_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status='Selesai'"))['total'];
$pengaduan_proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status='Diproses'"))['total'];

// Ambil 3 berita terbaru
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===============================
     NAVIGATION BAR
================================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-megaphone-fill me-2"></i>SMPM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <li class="nav-item ms-2">
                    <a class="btn btn-light btn-sm" href="auth/login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <a class="btn btn-outline-light btn-sm" href="auth/register.php">Daftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===============================
     HERO SECTION
================================= -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="hero-title">Sistem Manajemen Pengaduan Masyarakat</h1>
                <p class="hero-subtitle">Sampaikan aspirasi dan keluhan Anda dengan mudah, cepat, dan transparan. Kami siap membantu menyelesaikan masalah Anda.</p>
                <div class="hero-buttons">
                    <a href="auth/register.php" class="btn btn-primary btn-lg me-2">
                        <i class="bi bi-pencil-square me-2"></i>Buat Pengaduan
                    </a>
                    <a href="#tentang" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&h=600&fit=crop" alt="Pengaduan Masyarakat" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     STATISTIK SECTION
================================= -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h3 class="stat-number"><?= number_format($total_pengaduan) ?></h3>
                    <p class="stat-label">Total Pengaduan</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3 class="stat-number"><?= number_format($pengaduan_proses) ?></h3>
                    <p class="stat-label">Dalam Proses</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h3 class="stat-number"><?= number_format($pengaduan_selesai) ?></h3>
                    <p class="stat-label">Telah Selesai</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     TENTANG SECTION
================================= -->
<section class="about-section" id="tentang">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Tentang SMPM</h2>
            <p class="section-subtitle">Sistem yang memudahkan masyarakat dalam menyampaikan pengaduan</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4>Cepat & Mudah</h4>
                    <p>Proses pengaduan yang simple dan cepat. Cukup daftar, login, dan sampaikan keluhan Anda dalam hitungan menit.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Aman & Terpercaya</h4>
                    <p>Data Anda dijamin keamanannya. Setiap pengaduan akan ditangani secara profesional dan rahasia.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Transparan</h4>
                    <p>Pantau status pengaduan Anda secara real-time. Dari menunggu, diproses, hingga selesai.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     CARA KERJA SECTION
================================= -->
<section class="how-it-works-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Cara Menggunakan</h2>
            <p class="section-subtitle">4 Langkah mudah untuk menyampaikan pengaduan Anda</p>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h5>Daftar Akun</h5>
                    <p>Buat akun dengan email dan password Anda</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </div>
                    <h5>Login</h5>
                    <p>Masuk ke dashboard menggunakan akun Anda</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5>Buat Pengaduan</h5>
                    <p>Tulis pengaduan Anda dengan lengkap dan jelas</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <div class="step-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h5>Tunggu Proses</h5>
                    <p>Pantau status dan tunggu penyelesaian dari admin</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     BERITA SECTION
================================= -->
<section class="news-section" id="berita">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Berita Terkini</h2>
            <p class="section-subtitle">Informasi dan update terbaru seputar pengaduan masyarakat</p>
        </div>
        <div class="row">
            <?php if(mysqli_num_rows($berita) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($berita)): ?>
                    <?php 
                        $path_gambar = $row['gambar'];
                        if (!str_starts_with($path_gambar, 'uploads/')) {
                            $path_gambar = 'uploads/' . $path_gambar;
                        }
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="news-card">
                            <?php if($row['gambar']): ?>
                                <img src="<?= htmlspecialchars($path_gambar); ?>" alt="<?= htmlspecialchars($row['judul']); ?>" class="news-image">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x250/1e40af/ffffff?text=Berita" alt="Default" class="news-image">
                            <?php endif; ?>
                            <div class="news-content">
                                <div class="news-date">
                                    <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($row['tanggal'])); ?>
                                </div>
                                <h5 class="news-title"><?= htmlspecialchars($row['judul']); ?></h5>
                                <p class="news-excerpt"><?= substr(strip_tags($row['isi']), 0, 100); ?>...</p>
                                <a href="detail_berita.php?id=<?= $row['id']; ?>" class="news-link">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada berita tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===============================
     KONTAK SECTION
================================= -->
<section class="contact-section" id="kontak">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h2 class="section-title">Hubungi Kami</h2>
                <p class="section-subtitle mb-4">Ada pertanyaan? Jangan ragu untuk menghubungi kami</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <h6>Alamat</h6>
                            <p>Jl. Contoh No. 123, Surakarta, Jawa Tengah</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <h6>Telepon</h6>
                            <p>+62 271 123 4567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <h6>Email</h6>
                            <p>info@smpm.go.id</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <h6>Jam Operasional</h6>
                            <p>Senin - Jumat: 08.00 - 16.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================
     FOOTER
================================= -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">
                    <i class="bi bi-megaphone-fill me-2"></i>SMPM
                </h5>
                <p class="footer-text">Sistem Manajemen Pengaduan Masyarakat adalah platform resmi untuk menyampaikan aspirasi dan keluhan masyarakat kepada pemerintah.</p>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">Tautan Cepat</h5>
                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#berita">Berita</a></li>
                    <li><a href="auth/login.php">Login</a></li>
                    <li><a href="auth/register.php">Registrasi</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="footer-title">Ikuti Kami</h5>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="footer-text mt-3">Dapatkan update terbaru dengan mengikuti media sosial kami</p>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom">
            <p class="mb-0">&copy; <?= date('Y'); ?> Sistem Manajemen Pengaduan Masyarakat. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom CSS untuk halaman index -->
<style>
/* ============================================
   VARIABLES - Professional Dark Blue Theme
   ============================================ */
:root {
    --blue-dark: #0f172a;
    --blue-darker: #1e293b;
    --blue-primary: #1e40af;
    --blue-medium: #2563eb;
    --blue-light: #3b82f6;
    --blue-accent: #60a5fa;
    --blue-lighter: #93c5fd;
    --blue-50: #eff6ff;
    --blue-100: #dbeafe;
    --blue-200: #bfdbfe;
}

/* ============================================
   GLOBAL STYLES
   ============================================ */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.6;
    color: #1e293b;
    overflow-x: hidden;
}

/* Navbar Professional Dark Blue */
.navbar {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e40af 100%) !important;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.3);
    padding: 1rem 0;
    transition: all 0.3s ease;
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 0.5px;
    color: #ffffff !important;
}

.nav-link {
    color: rgba(255, 255, 255, 0.9) !important;
    font-weight: 500;
    transition: all 0.3s ease;
    margin: 0 0.5rem;
}

.nav-link:hover,
.nav-link.active {
    color: #60a5fa !important;
    transform: translateY(-2px);
}

.btn-light {
    background: #ffffff !important;
    color: #1e40af !important;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-light:hover {
    background: #f1f5f9 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
}

.btn-outline-light {
    border: 2px solid rgba(255, 255, 255, 0.8);
    color: #ffffff !important;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    border-color: #60a5fa;
    color: #60a5fa !important;
}

/* ============================================
   HERO SECTION - Professional Blue
   ============================================ */
.hero-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 30%, #1e40af 100%);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(59,130,246,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.hero-section .container {
    position: relative;
    z-index: 1;
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
    animation: fadeInUp 0.8s ease-out;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2.5rem;
    line-height: 1.8;
    animation: fadeInUp 1s ease-out;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    animation: fadeInUp 1.2s ease-out;
}

.hero-buttons .btn-primary {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    border: none;
    padding: 0.875rem 2rem;
    font-weight: 600;
    font-size: 1.05rem;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.4);
    transition: all 0.3s ease;
}

.hero-buttons .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(30, 64, 175, 0.5);
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.hero-buttons .btn-outline-primary {
    border: 2px solid rgba(255, 255, 255, 0.8);
    color: #ffffff;
    padding: 0.875rem 2rem;
    font-weight: 600;
    font-size: 1.05rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.hero-buttons .btn-outline-primary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: #ffffff;
    color: #ffffff;
    transform: translateY(-3px);
}

.hero-image img {
    border-radius: 1.5rem;
    width: 100%;
    height: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: fadeInRight 1s ease-out;
}

/* ============================================
   STATS SECTION
   ============================================ */
.stats-section {
    padding: 80px 0;
    background: linear-gradient(to bottom, #ffffff 0%, #f8fafc 100%);
    position: relative;
    margin-top: -50px;
    z-index: 2;
}

.stat-card {
    padding: 2.5rem 1.5rem;
    background: #ffffff;
    border-radius: 1rem;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 30px rgba(30, 64, 175, 0.15);
}

.stat-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2.25rem;
    color: white;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
}

.stat-icon.bg-primary {
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
}

.stat-icon.bg-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
}

.stat-icon.bg-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1.05rem;
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

/* ============================================
   ABOUT SECTION
   ============================================ */
.about-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.section-header {
    margin-bottom: 4rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.125rem;
    color: #64748b;
    font-weight: 400;
}

.feature-card {
    padding: 2.5rem;
    background: #ffffff;
    border-radius: 1.25rem;
    border: 1px solid #e2e8f0;
    height: 100%;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(30, 64, 175, 0.15);
    border-color: #3b82f6;
}

.feature-icon {
    width: 70px;
    height: 70px;
    border-radius: 1rem;
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
}

.feature-card h4 {
    font-size: 1.375rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #1e293b;
}

.feature-card p {
    color: #64748b;
    line-height: 1.8;
    margin: 0;
    font-size: 1rem;
}

/* ============================================
   HOW IT WORKS SECTION
   ============================================ */
.how-it-works-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #ffffff;
}

.how-it-works-section .section-title {
    background: linear-gradient(135deg, #ffffff 0%, #93c5fd 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.how-it-works-section .section-subtitle {
    color: rgba(255, 255, 255, 0.8);
}

.step-card {
    text-align: center;
    padding: 2.5rem 1.5rem;
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 1.25rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    height: 100%;
}

.step-card:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-5px);
    border-color: rgba(59, 130, 246, 0.5);
}

.step-number {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.25rem;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.4);
}

.step-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2.25rem;
    margin: 0 auto 1.5rem;
    box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
}

.step-card h5 {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    color: #ffffff;
}

.step-card p {
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
    line-height: 1.7;
}

/* ============================================
   NEWS SECTION
   ============================================ */
.news-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.news-card {
    background: #ffffff;
    border-radius: 1.25rem;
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

.news-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-card:hover .news-image {
    transform: scale(1.05);
}

.news-content {
    padding: 2rem;
}

.news-date {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.75rem;
    font-weight: 500;
}

.news-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.news-excerpt {
    color: #64748b;
    margin-bottom: 1.25rem;
    line-height: 1.7;
}

.news-link {
    color: #1e40af;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.news-link:hover {
    color: #2563eb;
    gap: 0.75rem;
}

/* ============================================
   CONTACT SECTION
   ============================================ */
.contact-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.contact-item {
    display: flex;
    gap: 1.25rem;
    padding: 1.5rem;
    background: #ffffff;
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.contact-item:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.1);
    border-color: #3b82f6;
}

.contact-item i {
    font-size: 1.75rem;
    color: #1e40af;
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border-radius: 0.75rem;
}

.contact-item h6 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #1e293b;
}

.contact-item p {
    color: #64748b;
    margin: 0;
    line-height: 1.6;
}

/* ============================================
   FOOTER - Professional Dark Blue
   ============================================ */
.footer {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: rgba(255, 255, 255, 0.9);
    padding: 80px 0 30px;
    position: relative;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, #3b82f6 50%, transparent 100%);
}

.footer-title {
    color: #ffffff;
    font-weight: 700;
    margin-bottom: 1.5rem;
    font-size: 1.25rem;
}

.footer-text {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.8;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.875rem;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.footer-links a:hover {
    color: #60a5fa;
    padding-left: 8px;
    transform: translateX(5px);
}

.social-links {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.social-link {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.25rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.social-link:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    transform: translateY(-5px) scale(1.1);
    border-color: #3b82f6;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.4);
}

.footer-divider {
    border-color: rgba(255, 255, 255, 0.1);
    margin: 2.5rem 0 1.5rem;
}

.footer-bottom {
    text-align: center;
    padding: 1.5rem 0;
    background: linear-gradient(135deg, #0a0f1c 0%, #0f172a 100%);
    border-radius: 1rem 1rem 0 0;
    margin-top: 2rem;
}

.footer-bottom p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    margin: 0;
}

/* ============================================
   ANIMATIONS
   ============================================ */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.25rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .hero-buttons {
        flex-direction: column;
    }
    
    .hero-buttons .btn {
        width: 100%;
    }
    
    .stats-section {
        margin-top: -30px;
    }
    
    .stat-card {
        margin-bottom: 1.5rem;
    }
}
</style>

</body>
</html>