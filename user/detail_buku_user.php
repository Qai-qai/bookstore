<?php
session_start();
include "../koneksi.php";

// Cek login user
if (!isset($_SESSION['user_login'])) {
    header("Location: ../auth/login_user.php");
    exit();
}

$nama = $_SESSION['nama'];
$email = $_SESSION['email'];
$id_user = $_SESSION['id_user'];

// Ambil ID buku dari URL
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_buku == 0) {
    header("Location: dashboard_user.php");
    exit();
}

// Ambil detail buku
$buku_query = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
                                       FROM buku b 
                                       LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                       WHERE b.id_buku = $id_buku");

if (mysqli_num_rows($buku_query) == 0) {
    header("Location: dashboard_user.php");
    exit();
}

$buku = mysqli_fetch_assoc($buku_query);

// Format harga ke Rupiah
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            cursor: pointer;
            position: relative;
        }

        /* Dropdown Menu Profile */
        .profile-dropdown {
            position: relative;
        }
        
        .dropdown-menu-profile {
            position: absolute;
            top: 55px;
            right: 0;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 250px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .profile-dropdown.active .dropdown-menu-profile {
            opacity: 1;
            visibility: visible;
        }
        
        .dropdown-header {
            padding: 16px;
            border-bottom: 1px solid #e0ece0;
        }
        
        .dropdown-header .user-name {
            font-weight: 700;
            color: #1b4d3e;
            font-size: 14px;
        }
        
        .dropdown-header .user-email {
            font-size: 12px;
            color: #64748b;
            word-break: break-all;
        }
        
        .dropdown-item-custom {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1b4d3e;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }
        
        .dropdown-item-custom:hover {
            background: #e8f0e8;
        }
        
        .dropdown-item-custom i {
            width: 20px;
            color: #2d6a4f;
        }
        
        .dropdown-divider {
            height: 1px;
            background: #e0ece0;
            margin: 5px 0;
        }
        
        .logout-item {
            color: #dc2626;
        }
        
        .logout-item i {
            color: #dc2626;
        }

        .content-wrapper {
            padding: 25px 30px;
        }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 20px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(45, 106, 79, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-title h2 {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .header-title p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin: 5px 0 0;
        }

        .btn-back {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 24px;
            border-radius: 40px;
            color: white;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            transform: translateX(-3px);
        }

        /* DETAIL BODY */
        .detail-body {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .book-detail-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
        }

        .book-cover-large {
            background: #e8f0e8;
            border-radius: 20px;
            overflow: hidden;
            text-align: center;
            padding: 25px;
            border: 1px solid #c8dcc8;
        }

        .book-cover-large img {
            width: 100%;
            max-height: 350px;
            object-fit: contain;
            border-radius: 12px;
        }

        .book-cover-large .no-image {
            padding: 60px 20px;
            text-align: center;
            color: #cbd5e1;
        }

        .book-cover-large .no-image i {
            font-size: 80px;
            margin-bottom: 15px;
            color: #2d6a4f;
            opacity: 0.5;
        }

        .book-info-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .book-title-large {
            font-size: 26px;
            font-weight: 800;
            color: #1b4d3e;
            margin: 0 0 8px;
        }

        .book-author-large {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .book-price-large {
            font-size: 28px;
            font-weight: 800;
            color: #2d6a4f;
            margin-top: 5px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 10px 0;
        }

        .info-card {
            background: #f0f7f0;
            border-radius: 16px;
            padding: 12px 16px;
            border: 1px solid #c8dcc8;
        }

        .info-card .label {
            font-size: 11px;
            color: #2d6a4f;
            margin-bottom: 4px;
        }

        .info-card .value {
            font-size: 14px;
            font-weight: 600;
            color: #1b4d3e;
        }

        /* Deskripsi Box */
        .deskripsi-box {
            background: #f0f7f0;
            border-radius: 16px;
            padding: 15px 20px;
            border: 1px solid #c8dcc8;
        }

        .deskripsi-box p {
            font-size: 14px;
            color: #1b4d3e;
            line-height: 1.6;
            margin: 0;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #2d6a4f;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .book-detail-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .book-cover-large {
                max-width: 280px;
                margin: 0 auto;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }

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
            .book-title-large {
                font-size: 22px;
            }
            .book-price-large {
                font-size: 24px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .nav-greeting p {
                display: none;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_user.php'; ?>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 RumahImaji, User Panel</h4>
            <p>Jelajahi koleksi buku favorit Anda di sini</p>
        </div>
        <div class="nav-profile">
            <div class="date-time">
                <div class="time" id="navTime">--:--</div>
                <div class="date" id="navDate">--</div>
            </div>
            <div class="profile-dropdown" id="profileDropdown">
                <div class="avatar">
                    <?= strtoupper(substr($nama, 0, 1)) ?>
                </div>
                <div class="dropdown-menu-profile">
                    <div class="dropdown-header">
                        <div class="user-name"><?= htmlspecialchars($nama) ?></div>
                        <div class="user-email"><?= htmlspecialchars($email) ?></div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="profile_user.php" class="dropdown-item-custom">
                        <i class="bi bi-person-circle"></i> Profil Saya
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        
        <div class="page-header">
            <div class="header-title">
                <h2><i class="bi bi-info-circle-fill me-2"></i> Detail Buku</h2>
                <p>Informasi lengkap tentang koleksi buku pilihan Anda</p>
            </div>
            <a href="dashboard_user.php" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="detail-body">
            <div class="book-detail-grid">
                <!-- Cover Buku -->
                <div class="book-cover-large">
                    <?php 
                    $gambar_path = "";
                    if (!empty($buku['gambar'])) {
                        if (file_exists("../uploads/" . $buku['gambar'])) {
                            $gambar_path = "../uploads/" . $buku['gambar'];
                        } elseif (file_exists("../auth/uploads/" . $buku['gambar'])) {
                            $gambar_path = "../auth/uploads/" . $buku['gambar'];
                        }
                    }
                    
                    if (!empty($gambar_path)): ?>
                        <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                    <?php else: ?>
                        <div class="no-image">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <p>Tidak ada cover</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Informasi Buku -->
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

                    <!-- Info Grid -->
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="label"><i class="bi bi-tag-fill me-1"></i> Kategori</div>
                            <div class="value"><?= htmlspecialchars($buku['nama_kategori'] ?? 'Tidak Berkategori') ?></div>
                        </div>
                        <div class="info-card">
                            <div class="label"><i class="bi bi-box-seam me-1"></i> Status Stok</div>
                            <div class="value">
                                <?php 
                                if ($buku['stok'] > 10) {
                                    echo '<span style="color: #059669;">✓ Tersedia</span>';
                                } elseif ($buku['stok'] > 0) {
                                    echo '<span style="color: #d97706;">⚠ Stok Terbatas</span>';
                                } else {
                                    echo '<span style="color: #dc2626;">✗ Habis</span>';
                                }
                                ?>
                                <span style="font-size: 12px; color: #64748b; margin-left: 5px;">(<?= $buku['stok'] ?> pcs)</span>
                            </div>
                        </div>
                        <div class="info-card">
                            <div class="label"><i class="bi bi-upc-scan me-1"></i> ID Buku</div>
                            <div class="value">#<?= str_pad($buku['id_buku'], 4, '0', STR_PAD_LEFT) ?></div>
                        </div>
                        <div class="info-card">
                            <div class="label"><i class="bi bi-calendar3 me-1"></i> Ditambahkan</div>
                            <div class="value">
                                <?php 
                                if (!empty($buku['created_at'])) {
                                    echo date('d/m/Y', strtotime($buku['created_at']));
                                } else {
                                    echo '-';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <div class="info-label"><i class="bi bi-file-text-fill me-1"></i> Deskripsi Buku</div>
                        <div class="deskripsi-box">
                            <?php if (!empty($buku['deskripsi'])): ?>
                                <p><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
                            <?php else: ?>
                                <p class="text-muted"><i class="bi bi-info-circle"></i> Belum ada deskripsi untuk buku ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Jam dan Tanggal Real-time
function updateNavClock() {
    const now = new Date();
    document.getElementById('navTime').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('navDate').innerText = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}
setInterval(updateNavClock, 1000);
updateNavClock();

// Dropdown profile toggle
const profileDropdown = document.getElementById('profileDropdown');
if (profileDropdown) {
    profileDropdown.addEventListener('click', function(e) {
        e.stopPropagation();
        this.classList.toggle('active');
    });
}

document.addEventListener('click', function() {
    if (profileDropdown) {
        profileDropdown.classList.remove('active');
    }
});
</script>

</body>
</html>