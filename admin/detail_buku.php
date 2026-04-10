<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}

$admin_username = $_SESSION['username'];
$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$admin_username'");
$data_admin = mysqli_fetch_assoc($query);

// Ambil ID buku dari URL
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_buku == 0) {
    header("Location: buku.php");
    exit();
}

// Ambil detail buku
$buku_query = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
                                       FROM buku b 
                                       LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                       WHERE b.id_buku = $id_buku");

if (mysqli_num_rows($buku_query) == 0) {
    header("Location: buku.php");
    exit();
}

$buku = mysqli_fetch_assoc($buku_query);

// Format harga ke Rupiah
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk mendapatkan badge kategori
function get_kategori_badge($kategori) {
    if ($kategori == 'Fiksi') {
        return '<span class="kategori-badge kategori-fiksi"><i class="bi bi-book-fill me-1"></i> ' . $kategori . '</span>';
    } elseif ($kategori == 'Nonfiksi') {
        return '<span class="kategori-badge kategori-nonfiksi"><i class="bi bi-journal-bookmark-fill me-1"></i> ' . $kategori . '</span>';
    } elseif ($kategori == 'Jurnal') {
        return '<span class="kategori-badge kategori-jurnal"><i class="bi bi-newspaper me-1"></i> ' . $kategori . '</span>';
    } else {
        return '<span class="kategori-badge kategori-default"><i class="bi bi-tag-fill me-1"></i> ' . ($kategori ?? 'Tidak Berkategori') . '</span>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku - <?= htmlspecialchars($buku['judul']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f7f0;
            overflow-x: hidden;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .top-navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .nav-greeting h4 {
            font-size: 18px;
            font-weight: 600;
            color: #1b4d3e;
            margin: 0;
        }

        .nav-greeting p {
            font-size: 12px;
            color: #2d6a4f;
            margin: 0;
        }

        .nav-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-profile .date-time {
            text-align: right;
        }

        .nav-profile .date-time .time {
            font-size: 14px;
            font-weight: 600;
            color: #1b4d3e;
        }

        .nav-profile .date-time .date {
            font-size: 11px;
            color: #2d6a4f;
        }

        .nav-profile .avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .content-wrapper {
            padding: 25px 30px;
        }

        /* DETAIL CONTAINER */
        .detail-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .detail-header {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .detail-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .detail-header p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin: 5px 0 0;
        }

        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }

        .detail-body {
            padding: 30px;
        }

        /* BOOK DETAIL GRID */
        .book-detail-grid {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 30px;
        }

        /* BOOK COVER */
        .book-cover-large {
            background: #e8f0e8;
            border-radius: 16px;
            overflow: hidden;
            text-align: center;
            padding: 20px;
            border: 1px solid #c8dcc8;
        }

        .book-cover-large img {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border-radius: 10px;
        }

        .book-cover-large .no-image {
            padding: 50px 20px;
            text-align: center;
            color: #cbd5e1;
        }

        .book-cover-large .no-image i {
            font-size: 70px;
            margin-bottom: 10px;
            color: #2d6a4f;
            opacity: 0.5;
        }

        .book-cover-large .no-image p {
            font-size: 12px;
            margin: 0;
            color: #2d6a4f;
        }

        /* BOOK INFO - UKURAN DIPERKECIL (HANYA BAGIAN KANAN) */
        .book-info-section {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .info-group {
            border-bottom: 1px solid #e0ece0;
            padding-bottom: 12px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 500;
            color: #1b4d3e;
        }

        .book-title-large {
            font-size: 20px;
            font-weight: 700;
            color: #1b4d3e;
            margin: 0 0 5px;
        }

        .book-author-large {
            font-size: 13px;
            color: #2d6a4f;
            margin-bottom: 10px;
        }

        .book-price-large {
            font-size: 22px;
            font-weight: 700;
            color: #2d6a4f;
        }

        .book-stock-large {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 18px;
            font-size: 12px;
            font-weight: 600;
        }

        .stock-available {
            background: #d1fae5;
            color: #059669;
        }

        .stock-low {
            background: #fef3c7;
            color: #d97706;
        }

        .stock-out {
            background: #fee2e2;
            color: #dc2626;
        }

        .deskripsi-box {
            background: #e8f0e8;
            border-radius: 12px;
            padding: 12px 15px;
            margin-top: 5px;
        }

        .deskripsi-box p {
            font-size: 13px;
            color: #1b4d3e;
            line-height: 1.5;
            margin: 0;
        }

        /* Kategori Badge */
        .kategori-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 18px;
            font-size: 12px;
            font-weight: 600;
        }

        .kategori-fiksi {
            background: #dbeafe;
            color: #2563eb;
        }

        .kategori-nonfiksi {
            background: #d1fae5;
            color: #059669;
        }

        .kategori-jurnal {
            background: #fef3c7;
            color: #d97706;
        }

        .kategori-default {
            background: #e2e8f0;
            color: #64748b;
        }

        /* META INFO - DIPERKECIL */
        .meta-info {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
            padding: 10px 12px;
            background: #e8f0e8;
            border-radius: 10px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #1b4d3e;
        }

        .meta-item i {
            font-size: 12px;
            color: #2d6a4f;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 70px;
            }
            .content-wrapper {
                padding: 15px;
            }
            .detail-body {
                padding: 20px;
            }
            .book-detail-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .book-cover-large {
                max-width: 220px;
                margin: 0 auto;
            }
            .detail-header {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

<!-- INCLUDE SIDEBAR -->
<?php include 'sidebar_admin.php'; ?>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 RumahImaji, Admin Panel</h4>
            <p>Detail informasi buku</p>
        </div>
        <div class="nav-profile">
            <div class="date-time">
                <div class="time" id="navTime">--:--</div>
                <div class="date" id="navDate">--</div>
            </div>
            <div class="avatar">
                <?= strtoupper(substr($data_admin['nama'] ?? 'A', 0, 1)) ?>
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="detail-container">
            <!-- HEADER (UKURAN NORMAL) -->
            <div class="detail-header">
                <div>
                    <h3><i class="bi bi-info-circle-fill me-2"></i> Detail Buku</h3>
                    <p>Informasi lengkap tentang buku yang dipilih</p>
                </div>
                <a href="buku.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- BODY -->
            <div class="detail-body">
                <div class="book-detail-grid">
                    <!-- Bagian Cover Buku (UKURAN NORMAL) -->
                    <div class="book-cover-large">
                        <?php if (!empty($buku['gambar']) && file_exists("../uploads/" . $buku['gambar'])): ?>
                            <img src="../uploads/<?= $buku['gambar'] ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                        <?php else: ?>
                            <div class="no-image">
                                <i class="bi bi-journal-bookmark-fill"></i>
                                <p>Tidak ada cover</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Bagian Informasi Buku (UKURAN DIPERKECIL) -->
                    <div class="book-info-section">
                        <div>
                            <h1 class="book-title-large"><?= htmlspecialchars($buku['judul']) ?></h1>
                            <div class="book-author-large">
                                <i class="bi bi-person-fill me-1"></i> 
                                <?= htmlspecialchars($buku['penulis'] ?? 'Penulis tidak diketahui') ?>
                            </div>
                            <div class="book-price-large">
                                <?= format_rupiah($buku['harga']) ?>
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Kategori</div>
                            <div class="info-value">
                                <?= get_kategori_badge($buku['nama_kategori']) ?>
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Status Stok</div>
                            <div class="info-value">
                                <?php 
                                if ($buku['stok'] > 10) {
                                    $stock_class = 'stock-available';
                                    $stock_text = 'Tersedia';
                                } elseif ($buku['stok'] > 0) {
                                    $stock_class = 'stock-low';
                                    $stock_text = 'Stok Terbatas';
                                } else {
                                    $stock_class = 'stock-out';
                                    $stock_text = 'Habis';
                                }
                                ?>
                                <span class="book-stock-large <?= $stock_class ?>">
                                    <i class="bi bi-box-seam-fill me-1"></i>
                                    <?= $stock_text ?> (<?= $buku['stok'] ?> pcs)
                                </span>
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Deskripsi</div>
                            <div class="deskripsi-box">
                                <?php if (!empty($buku['deskripsi'])): ?>
                                    <p><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
                                <?php else: ?>
                                    <p class="text-muted"><i class="bi bi-file-text"></i> Belum ada deskripsi untuk buku ini.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Meta Informasi -->
                        <div class="meta-info">
                            <div class="meta-item">
                                <i class="bi bi-calendar3"></i>
                                <span>Ditambahkan: <?= date('d/m/Y', strtotime($buku['created_at'])) ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-hash"></i>
                                <span>ID Buku: #<?= $buku['id_buku'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateNavClock() {
    const now = new Date();
    document.getElementById('navTime').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('navDate').innerText = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}
setInterval(updateNavClock, 1000);
updateNavClock();
</script>

</body>
</html>