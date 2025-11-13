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
/* Hero Section */
.hero-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f9fafb 0%, #e5e7eb 100%);
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1.125rem;
    color: var(--text-secondary);
    margin-bottom: 2rem;
    line-height: 1.7;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.hero-image img {
    border-radius: 1rem;
    width: 100%;
    height: auto;
}

/* Stats Section */
.stats-section {
    padding: 60px 0;
    background: white;
}

.stat-card {
    padding: 2rem 1rem;
}

.stat-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1rem;
    color: var(--text-secondary);
    margin: 0;
}

/* About Section */
.about-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f9fafb 0%, #e5e7eb 100%);
}

.section-header {
    margin-bottom: 3rem;
}

.section-title {
    font-size: 2.25rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.125rem;
    color: var(--text-secondary);
}

.feature-card {
    padding: 2rem;
    background: white;
    border-radius: 1rem;
    border: 1px solid var(--border-color);
    height: 100%;
    transition: var(--transition);
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.75rem;
    margin-bottom: 1.5rem;
}

.feature-card h4 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--text-primary);
}

.feature-card p {
    color: var(--text-secondary);
    line-height: 1.7;
    margin: 0;
}

/* How It Works Section */
.how-it-works-section {
    padding: 80px 0;
    background: white;
}

.step-card {
    text-align: center;
    padding: 2rem 1rem;
    position: relative;
}

.step-number {
    position: absolute;
    top: 0;
    right: 1rem;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.25rem;
}

.step-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    margin: 0 auto 1.5rem;
}

.step-card h5 {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: var(--text-primary);
}

.step-card p {
    color: var(--text-secondary);
    margin: 0;
}

/* News Section */
.news-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f9fafb 0%, #e5e7eb 100%);
}

.news-card {
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    border: 1px solid var(--border-color);
    height: 100%;
    transition: var(--transition);
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.news-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.news-content {
    padding: 1.5rem;
}

.news-date {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: 0.75rem;
}

.news-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.news-excerpt {
    color: var(--text-secondary);
    margin-bottom: 1rem;
    line-height: 1.6;
}

.news-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
}

.news-link:hover {
    color: var(--primary-dark);
    gap: 0.75rem;
}

/* Contact Section */
.contact-section {
    padding: 80px 0;
    background: white;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.contact-item {
    display: flex;
    gap: 1rem;
}

.contact-item i {
    font-size: 1.5rem;
    color: var(--primary);
    flex-shrink: 0;
}

.contact-item h6 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: var(--text-primary);
}

.contact-item p {
    color: var(--text-secondary);
    margin: 0;
}

.contact-form-wrapper {
    background: var(--gray-50);
    padding: 2rem;
    border-radius: 1rem;
    border: 1px solid var(--border-color);
}

/* Footer */
.footer {
    background: var(--gray-900);
    color: var(--gray-300);
    padding: 60px 0 30px;
}

.footer-title {
    color: white;
    font-weight: 600;
    margin-bottom: 1.5rem;
    font-size: 1.125rem;
}

.footer-text {
    color: var(--gray-400);
    line-height: 1.7;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.75rem;
}

.footer-links a {
    color: var(--gray-400);
    text-decoration: none;
    transition: var(--transition);
}

.footer-links a:hover {
    color: white;
    padding-left: 5px;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--gray-800);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    text-decoration: none;
    transition: var(--transition);
}

.social-link:hover {
    background: var(--primary);
    transform: translateY(-3px);
}

.footer-divider {
    border-color: var(--gray-800);
    margin: 2rem 0 1.5rem;
}

.footer-bottom {
    text-align: center;
}

.footer-bottom p {
    color: var(--gray-500);
    font-size: 0.875rem;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .hero-buttons {
        flex-direction: column;
    }
    
    .hero-buttons .btn {
        width: 100%;
    }
}
</style>

</body>
</html>