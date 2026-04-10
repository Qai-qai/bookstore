<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_login'])) {
    header("Location: ../auth/login_user.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];
$email = $_SESSION['email'];

// Ambil SEMUA pesanan user (termasuk COD)
$query = "SELECT o.*, p.bukti 
          FROM orders o 
          LEFT JOIN payment p ON o.id_order = p.id_order
          WHERE o.id_user = $id_user 
          ORDER BY o.tanggal_order DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya - RumahImaji</title>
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
            cursor: pointer;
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

        /* TABLE CONTAINER */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 12px 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .table-custom {
            width: 100%;
            font-size: 13px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-custom th {
            text-align: center;
            padding: 12px 10px;
            background: linear-gradient(135deg, #2d6a4f 0%, #40916c 50%, #1b4d3e 100%);
            color: white;
            font-weight: 600;
        }

        .table-custom tr th:first-child {
            border-top-left-radius: 12px;
        }

        .table-custom tr th:last-child {
            border-top-right-radius: 12px;
        }

        .table-custom td {
            padding: 12px 10px;
            border-bottom: 1px solid #e0ece0;
            color: #1b4d3e;
            vertical-align: middle;
            text-align: center;
        }

        /* KOLOM KIRI text-align left */
        .table-custom td:nth-child(2) {
            text-align: left;
        }

        .order-id {
            font-weight: 700;
            color: #2d6a4f;
            background: #e8f0e8;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-diproses { background: #dbeafe; color: #2563eb; }
        .status-dikirim { background: #e0f2fe; color: #0284c7; }
        .status-selesai { background: #d1fae5; color: #059669; }

        .btn-detail {
            background: #2d6a4f;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-detail:hover {
            background: #1b4d3e;
            transform: translateY(-1px);
        }

        .total-harga {
            font-weight: 700;
            color: #2d6a4f;
            font-size: 14px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
        }
        .empty-state i {
            font-size: 64px;
            color: #c8dcc8;
            margin-bottom: 15px;
        }
        .empty-state h5 {
            font-size: 18px;
            color: #1b4d3e;
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 13px;
            color: #94a3b8;
        }

        .modal-content {
            border-radius: 20px;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 70px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            .content-wrapper {
                padding: 15px;
            }
            .table-container {
                padding: 10px;
            }
            .table-custom {
                font-size: 11px;
            }
            .table-custom th, .table-custom td {
                padding: 8px 6px;
            }
            .top-navbar {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_user.php'; ?>

<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 RumahImaji, User Panel</h4>
            <p>Lihat status pesanan Anda</p>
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
                <h2><i class="bi bi-box-seam-fill me-2"></i> Pesanan Saya</h2>
                <p>Lihat status pesanan Anda</p>
            </div>
        </div>

        <div class="table-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $status_class = '';
                        $status_text = '';
                        
                        // Cek status pembayaran terlebih dahulu
                        if($row['status_pembayaran'] == 'belum_bayar') {
                            $status_class = 'status-pending';
                            $status_text = '💰 Menunggu Pembayaran (COD)';
                        } else {
                            // Jika sudah bayar, cek status order
                            if($row['status_order'] == 'pending') {
                                $status_class = 'status-pending';
                                $status_text = '⏳ Menunggu Verifikasi';
                            } elseif($row['status_order'] == 'menunggu_konfirmasi') {
                                $status_class = 'status-pending';
                                $status_text = '📋 Menunggu Konfirmasi Admin';
                            } elseif($row['status_order'] == 'diproses') {
                                $status_class = 'status-diproses';
                                $status_text = '📦 Sedang Diproses';
                            } elseif($row['status_order'] == 'dikirim') {
                                $status_class = 'status-dikirim';
                                $status_text = '🚚 Sedang Dikirim';
                            } elseif($row['status_order'] == 'selesai') {
                                $status_class = 'status-selesai';
                                $status_text = '✅ Selesai';
                            } else {
                                $status_class = 'status-pending';
                                $status_text = ucfirst($row['status_order']);
                            }
                        }
                    ?>
                    <tr>
                        <td><span class="order-id">#<?= str_pad($row['id_order'], 5, '0', STR_PAD_LEFT) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_order'])) ?></td>
                        <td class="total-harga">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><span class="status-badge <?= $status_class ?>"><?= $status_text ?></span></td>
                        <td>
                            <button class="btn-detail" onclick="detailOrder(<?= $row['id_order'] ?>)">
                                <i class="bi bi-eye me-1"></i> Detail
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox-fill"></i>
                <h5>Belum Ada Pesanan</h5>
                <p>Anda belum memiliki pesanan apapun</p>
                <a href="dashboard_user.php" class="btn-shop" style="background: linear-gradient(135deg, #2d6a4f, #40916c); color:white; padding:8px 25px; border-radius:30px; text-decoration:none; display:inline-block; margin-top:10px;">Belanja Sekarang</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pt-4 px-4" style="background: linear-gradient(135deg, #2d6a4f, #40916c); color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title"><i class="bi bi-receipt me-2"></i> Detail Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-4" id="modalDetailBody">
                <div class="text-center py-4">Memuat...</div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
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

function detailOrder(id) {
    $('#modalDetailBody').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div><br>Loading...</div>');
    $('#modalDetail').modal('show');
    
    fetch('get_order_detail_user.php?id=' + id)
        .then(response => response.text())
        .then(html => {
            $('#modalDetailBody').html(html);
        })
        .catch(error => {
            $('#modalDetailBody').html('<div class="alert alert-danger">Gagal memuat data</div>');
        });
}
</script>
</body>
</html>