<?php
session_set_cookie_params(0); // Session hilang saat browser ditutup
session_start();
include '../koneksi.php';

// Cek login - PERBAIKI PATH REDIRECT
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../auth/login_admin.php");
    exit();
}

$admin_username = $_SESSION['username'];
$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$admin_username'");
$data_admin = mysqli_fetch_assoc($query);

// ================= STATISTIK =================
$total_member = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user"))['total'];
$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders"))['total'];
$pesanan_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders WHERE status_order = 'pending'"))['total'];

// Data Member Terbaru
$member_terbaru = mysqli_query($koneksi, "SELECT * FROM user ORDER BY created_at DESC LIMIT 5");

// Data Pesanan Terbaru
$pesanan_terbaru = mysqli_query($koneksi, "SELECT o.*, u.nama FROM orders o LEFT JOIN user u ON o.id_user = u.id_user ORDER BY o.tanggal_order DESC LIMIT 5");

date_default_timezone_set('Asia/Jakarta');
$last_update = date('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - RumahImaji</title>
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

        /* STATS GRID - Kotak Hijau dengan Tulisan Putih */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(45, 106, 79, 0.3);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(45, 106, 79, 0.4);
        }

        .stat-info h6 {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 5px;
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 24px;
            color: white;
        }

        /* TWO COLUMNS - TETAP PUTIH (TIDAK DIUBAH) */
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .card-custom {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0ece0;
        }

        .card-header-custom h5 {
            font-size: 16px;
            font-weight: 700;
            color: #1b4d3e;
            margin: 0;
        }

        .card-header-custom a {
            color: #2d6a4f;
            font-size: 12px;
            text-decoration: none;
        }

        .card-header-custom a:hover {
            text-decoration: underline;
        }

        .table-custom {
            width: 100%;
            font-size: 13px;
        }

        .table-custom th {
            color: #94a3b8;
            font-weight: 600;
            padding-bottom: 10px;
            text-align: left;
        }

        .table-custom td {
            padding: 12px 0;
            border-bottom: 1px solid #e0ece0;
            color: #334155;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success { background: #d1fae5; color: #059669; }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-info { background: #dbeafe; color: #2563eb; }
        .badge-primary { background: #e0e7ff; color: #4338ca; }

        /* QUICK ACTIONS - Kotak Hijau dengan Tulisan Putih */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-btn {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(45, 106, 79, 0.3);
            display: block;
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(45, 106, 79, 0.4);
        }

        .action-btn i {
            font-size: 32px;
            color: white;
            margin-bottom: 10px;
        }

        .action-btn h6 {
            font-size: 14px;
            font-weight: 600;
            color: white;
            margin: 0;
        }

        .action-btn p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
            margin: 5px 0 0;
        }

        /* INFO SYSTEM */
        .info-system {
            background: white;
            border-radius: 16px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #1b4d3e;
        }

        .info-item i {
            font-size: 14px;
            color: #2d6a4f;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 70px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            .two-columns {
                grid-template-columns: 1fr;
            }
            .quick-actions {
                grid-template-columns: 1fr;
            }
            .top-navbar {
                padding: 12px 20px;
            }
            .content-wrapper {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 Selamat datang, <?= htmlspecialchars($data_admin['nama'] ?? 'Admin') ?>!</h4>
            <p>Kelola toko buku RumahImaji dengan mudah di sini</p>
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
        
        <!-- STATISTIK CARD - HIJAU TULISAN PUTIH -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h6>Total Member</h6>
                    <h3><?= number_format($total_member) ?></h3>
                </div>
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h6>Total Buku</h6>
                    <h3><?= number_format($total_buku) ?></h3>
                </div>
                <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h6>Total Pesanan</h6>
                    <h3><?= number_format($total_pesanan) ?></h3>
                </div>
                <div class="stat-icon"><i class="bi bi-cart-fill"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h6>Pending</h6>
                    <h3><?= number_format($pesanan_pending) ?></h3>
                </div>
                <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
            </div>
        </div>

        <!-- MEMBER & PESANAN TERBARU - TETAP PUTIH (TIDAK DIUBAH) -->
        <div class="two-columns">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h5><i class="bi bi-person-plus-fill me-2"></i> Member Terbaru</h5>
                    <a href="member_admin.php">Lihat Semua →</a>
                </div>
                <table class="table-custom">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($member_terbaru)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($member_terbaru) == 0): ?>
                        <tr><td colspan="3" class="text-center py-3">Belum ada member</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-custom">
                <div class="card-header-custom">
                    <h5><i class="bi bi-cart-fill me-2"></i> Pesanan Terbaru</h5>
                    <a href="pesanan_admin.php">Lihat Semua →</a>
                </div>
                <table class="table-custom">
                    <thead>
                        <tr><th>Member</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($pesanan_terbaru)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama'] ?? 'Guest') ?></td>
                            <td>Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.') ?></td>
                            <td>
                                <span class="badge-status 
                                    <?= $row['status_order'] == 'selesai' ? 'badge-success' : 
                                       ($row['status_order'] == 'pending' ? 'badge-warning' : 
                                       ($row['status_order'] == 'diproses' ? 'badge-info' : 'badge-primary')) ?>">
                                    <?= strtoupper($row['status_order'] ?? 'PENDING') ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal_order'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($pesanan_terbaru) == 0): ?>
                        <tr><td colspan="4" class="text-center py-3">Belum ada pesanan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- QUICK ACTIONS - HIJAU TULISAN PUTIH -->
        <div class="quick-actions">
            <a href="tambah_buku.php" class="action-btn">
                <i class="bi bi-plus-circle-fill"></i>
                <h6>Tambah Buku</h6>
                <p>Menambahkan buku baru</p>
            </a>
            <a href="pesanan_admin.php" class="action-btn">
                <i class="bi bi-cart-fill"></i>
                <h6>Lihat Pesanan</h6>
                <p>Kelola pesanan masuk</p>
            </a>
            <a href="member_admin.php" class="action-btn">
                <i class="bi bi-people-fill"></i>
                <h6>Kelola Member</h6>
                <p>Lihat data member</p>
            </a>
        </div>

        <!-- INFO SYSTEM -->
        <div class="info-system">
            <div class="info-item"><i class="bi bi-shield-check"></i> Status: <strong style="color:#22c55e;">Berjalan Normal</strong></div>
            <div class="info-item"><i class="bi bi-database"></i> Database: <strong>Terkoneksi</strong></div>
            <div class="info-item"><i class="bi bi-clock-history"></i> Last Update: <?= $last_update ?></div>
            <div class="info-item"><i class="bi bi-person-badge"></i> Admin: <?= htmlspecialchars($data_admin['username'] ?? 'Admin') ?></div>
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