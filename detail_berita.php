<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';

// Validasi ID berita
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $koneksi->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container mt-5 text-center'><h5>Berita tidak ditemukan.</h5></div>";
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();

// Cek lokasi gambar
$gambarURL = '';
if (!empty($row['gambar'])) {
    $cleanPath = str_replace('../', '', $row['gambar']);
    if (!str_starts_with($cleanPath, 'uploads/')) {
        $cleanPath = 'uploads/' . basename($cleanPath);
    }
    if (file_exists(__DIR__ . '/' . $cleanPath)) {
        $gambarURL = $cleanPath;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars(substr(strip_tags($row['isi']), 0, 160)) ?>">
    <title><?= htmlspecialchars($row['judul']) ?> | SMP Muhammadiyah Jomok</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--gray-50);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--gray-800);
        }

        
        .navbar {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .container-fluid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: opacity 0.3s ease;
        }

        .navbar-brand:hover {
            opacity: 0.9;
        }

      
        .content-wrapper {
            max-width: 900px;
            margin: 3rem auto;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .content-wrapper:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        }

     
        .card-img-top {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            display: block;
            background: var(--gray-100);
        }

        
        .card-body {
            padding: 2.5rem;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
        }

        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-back:hover {
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-back:active {
            transform: translateX(0);
        }

       
        .card-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        @media (max-width: 768px) {
            .card-title {
                font-size: 1.5rem;
            }
        }

        
        .meta-info {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .meta-info::before {
            content: "📅";
            font-size: 1rem;
        }

      
        .divider {
            border: none;
            border-top: 2px solid var(--gray-200);
            margin: 1.5rem 0 2rem 0;
        }

     
        .card-body .content-text {
            color: var(--gray-800);
            line-height: 1.9;
            font-size: 1.05rem;
            text-align: justify;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .card-body .content-text p {
            margin-bottom: 1rem;
        }

       
        footer {
            text-align: center;
            padding: 2rem 0;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: var(--white);
            margin-top: 4rem;
            font-size: 0.9rem;
        }

        footer small {
            opacity: 0.9;
        }

       
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-wrapper {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
   
    <nav class="navbar" role="navigation" aria-label="Navigasi utama">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand" aria-label="Kembali ke halaman utama">
                SMPM
            </a>
        </div>
    </nav>

    <main class="content-wrapper" role="main">
        <?php if ($gambarURL): ?>
            <img 
                src="<?= htmlspecialchars($gambarURL) ?>" 
                alt="<?= htmlspecialchars($row['judul']) ?>" 
                class="card-img-top"
                loading="lazy"
            >
        <?php endif; ?>

        <div class="card-body">
            <a href="javascript:history.back()" class="btn-back" aria-label="Kembali ke halaman sebelumnya">
                <span>←</span>
                <span>Kembali</span>
            </a>
            
            <h1 class="card-title"><?= htmlspecialchars($row['judul']) ?></h1>
            
            <div class="meta-info">
                <span>Dipublikasikan pada <?= date('d F Y, H:i', strtotime($row['tanggal'])) ?></span>
            </div>
            
            <hr class="divider">
            
            <div class="content-text">
                <?= nl2br(htmlspecialchars($row['isi'])) ?>
            </div>
        </div>
    </main>

   
    <footer role="contentinfo">
        <small>&copy; <?= date('Y') ?> Sistem Pengaduan Masyarakat - SMPM. All rights reserved.</small>
    </footer>
</body>
</html>
