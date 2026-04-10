<?php
session_start();
include "../koneksi.php";

// Cek login
if (!isset($_SESSION['user_login'])) {
    header("Location: ../auth/login_user.php");
    exit();
}

// Cek apakah ada data pembayaran sukses
if (!isset($_SESSION['pembayaran_sukses'])) {
    header("Location: dashboard_user.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama'];
$email = $_SESSION['email'];
$no_wa = isset($_SESSION['no_hp']) ? $_SESSION['no_hp'] : 'Belum diisi';
$data = $_SESSION['pembayaran_sukses'];
$checkout = $data['checkout_data'];
$id_order = $data['id_order'];

// Ambil status dari database
$query_status = mysqli_query($koneksi, "SELECT status_order FROM orders WHERE id_order = '$id_order'");
$status_data = mysqli_fetch_assoc($query_status);
$current_status = $status_data['status_order'] ?? 'pending';

// Generate invoice
$invoice = 'INV-' . date('Ymd') . '-' . str_pad($id_order, 5, '0', STR_PAD_LEFT);

// HAPUS SESSION AGAR TIDAK MUNCUL LAGI SAAT REFRESH
unset($_SESSION['pembayaran_sukses']);

// NO WA ADMIN
$no_wa_admin = "+62 838-5714-4725";
$no_wa_admin_clean = "6283857144725";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Berhasil - RumahImaji</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AUTO REDIRECT KE pesanan_saya.php SETELAH 10 DETIK -->
    <meta http-equiv="refresh" content="10;url=pesanan_saya.php">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f7f0; overflow-x: hidden; }

        :root {
            --hijau-dark: #1b4d3e;
            --hijau-primary: #2d6a4f;
            --hijau-light: #40916c;
            --hijau-soft: #52b788;
            --hijau-accent: #95d5b2;
            --hijau-gradient: linear-gradient(135deg, #1b4d3e 0%, #2d6a4f 100%);
        }

        .main-content { margin-left: 260px; min-height: 100vh; padding: 25px 30px; }

        /* TOP NAVBAR */
        .top-navbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 99; }
        .nav-greeting h4 { font-size: 18px; font-weight: 600; color: #1b4d3e; margin: 0; }
        .nav-greeting p { font-size: 12px; color: #2d6a4f; margin: 0; }
        .nav-profile { display: flex; align-items: center; gap: 20px; }
        .nav-profile .date-time { text-align: right; }
        .nav-profile .date-time .time { font-size: 14px; font-weight: 600; color: #1b4d3e; }
        .nav-profile .date-time .date { font-size: 11px; color: #2d6a4f; }
        .nav-profile .avatar { width: 45px; height: 45px; background: linear-gradient(135deg, #2d6a4f, #40916c); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; cursor: pointer; position: relative; }
        
        /* Dropdown Profile */
        .profile-dropdown { position: relative; }
        .dropdown-menu-profile { position: absolute; top: 55px; right: 0; background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); width: 250px; opacity: 0; visibility: hidden; transition: all 0.3s ease; z-index: 1000; }
        .profile-dropdown.active .dropdown-menu-profile { opacity: 1; visibility: visible; }
        .dropdown-header { padding: 16px; border-bottom: 1px solid #e0ece0; }
        .dropdown-header .user-name { font-weight: 700; color: #1b4d3e; font-size: 14px; }
        .dropdown-header .user-email { font-size: 12px; color: #64748b; word-break: break-all; }
        .dropdown-item-custom { padding: 12px 16px; display: flex; align-items: center; gap: 12px; color: #1b4d3e; text-decoration: none; transition: 0.3s; font-size: 14px; }
        .dropdown-item-custom:hover { background: #e8f0e8; }
        .dropdown-item-custom i { width: 20px; color: #2d6a4f; }
        .dropdown-divider { height: 1px; background: #e0ece0; margin: 5px 0; }

        .page-header {
            background: var(--hijau-gradient);
            border-radius: 20px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(45,106,79,0.2);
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
            color: rgba(255,255,255,0.8); 
            margin: 5px 0 0; 
        }

        .btn-dashboard {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 20px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .btn-dashboard:hover { background: rgba(255,255,255,0.3); color: white; transform: translateY(-2px); }

        .success-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(45,106,79,0.1);
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .body-content { padding: 32px 30px 36px 30px; }

        .badge-check { text-align: center; margin-bottom: 20px; }
        .circle-check {
            width: 85px; height: 85px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px auto;
            animation: pulse 0.8s ease-out;
        }
        @keyframes pulse {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .circle-check i { font-size: 48px; color: #4caf50; }
        .badge-check h3 {
            font-size: 22px; font-weight: 800;
            background: var(--hijau-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .thankyou { text-align: center; margin-bottom: 28px; padding-bottom: 16px; border-bottom: 1px dashed #c8dcc8; }
        .thankyou h4 { font-size: 20px; font-weight: 700; color: var(--hijau-dark); margin-bottom: 6px; }
        .thankyou p { font-size: 13px; color: #94a3b8; margin: 0; }

        .detail-box {
            background: #f0f7f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #c8dcc8;
            transition: all 0.3s;
        }
        .detail-box:hover { border-color: var(--hijau-soft); box-shadow: 0 4px 12px rgba(45,106,79,0.1); }

        .detail-title {
            font-size: 15px; font-weight: 700; color: var(--hijau-dark);
            margin-bottom: 16px; display: flex; align-items: center; gap: 10px;
            padding-bottom: 10px; border-bottom: 2px solid #c8dcc8;
        }
        .detail-title i { color: var(--hijau-primary); font-size: 18px; }

        .detail-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; }
        .detail-row:not(:last-child) { border-bottom: 1px dashed #c8dcc8; }
        .detail-label { font-size: 12px; font-weight: 500; color: #2d6a4f; }
        .detail-value { font-size: 13px; font-weight: 600; color: #1b4d3e; }
        .detail-value.total { color: #2d6a4f; font-size: 17px; font-weight: 800; }

        .status-badge { padding: 5px 14px; border-radius: 40px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-diproses { background: #dbeafe; color: #2563eb; }
        .status-dikirim { background: #e0f2fe; color: #0284c7; }
        .status-selesai { background: #d1fae5; color: #059669; }

        .info-upload {
            background: #e8f0e8;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 20px;
            border-left: 4px solid var(--hijau-primary);
        }
        .info-upload p { font-size: 12px; margin-bottom: 6px; color: #1b4d3e; }
        .info-upload p i { color: var(--hijau-primary); margin-right: 6px; }
        .info-upload small { font-size: 11px; color: #2d6a4f; }

        /* COUNTDOWN TIMER */
        .countdown-box {
            background: #e8f0e8;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #c8dcc8;
        }
        .countdown-timer {
            font-size: 28px;
            font-weight: 800;
            color: #2d6a4f;
            font-family: monospace;
        }

        /* WA ADMIN BUTTON */
        .btn-wa-admin {
            width: 100%;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn-wa-admin:hover { 
            background: linear-gradient(135deg, #20b859, #0e6b5e); 
            transform: translateY(-2px); 
            color: white; 
        }
        .btn-wa-admin i { font-size: 20px; }

        .notif-box {
            background: #e8f0e8;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 25px;
            border: 1px solid #c8dcc8;
        }
        .notif-box p { font-size: 12px; font-weight: 700; margin-bottom: 12px; color: var(--hijau-dark); display: flex; align-items: center; gap: 8px; }
        .contact-info { display: flex; flex-wrap: wrap; gap: 20px; font-size: 12px; }
        .contact-info span {
            display: inline-flex; align-items: center; gap: 8px; color: #1b4d3e;
            background: white; padding: 6px 14px; border-radius: 40px; border: 1px solid #c8dcc8;
        }

        .button-group { display: flex; gap: 12px; }
        .btn-primary-custom {
            flex: 1; background: var(--hijau-gradient); color: white;
            border: none; padding: 12px; border-radius: 12px; font-size: 13px; font-weight: 600;
            text-decoration: none; text-align: center; transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-primary-custom:hover { 
            background: linear-gradient(135deg, #40916c, #2d6a4f); 
            transform: translateY(-2px); 
            color: white; 
        }
        .btn-secondary-custom {
            flex: 1; background: #e8f0e8; color: #1b4d3e; border: 1px solid #c8dcc8;
            padding: 12px; border-radius: 12px; font-size: 13px; font-weight: 600;
            text-decoration: none; text-align: center; transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-secondary-custom:hover { background: #d4e4d4; transform: translateY(-2px); color: #1b4d3e; }

        @media (max-width: 992px) {
            .main-content { margin-left: 70px; padding: 15px; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; }
            .btn-dashboard { width: 100%; justify-content: center; }
            .top-navbar { padding: 12px 20px; }
        }
        @media (max-width: 768px) {
            .top-navbar { flex-direction: column; gap: 10px; }
            .nav-greeting p { display: none; }
        }
        @media (max-width: 576px) {
            .main-content { margin-left: 0; padding: 15px; }
            .body-content { padding: 24px 20px; }
            .button-group { flex-direction: column; gap: 10px; }
            .circle-check { width: 70px; height: 70px; }
            .circle-check i { font-size: 38px; }
            .badge-check h3 { font-size: 18px; }
            .thankyou h4 { font-size: 18px; }
            .countdown-timer { font-size: 22px; }
        }
    </style>
</head>
<body>

<?php include 'sidebar_user.php'; ?>

<div class="main-content">
    <!-- TOP NAVBAR -->
    <div class="top-navbar">
        <div class="nav-greeting"><h4>📚 RumahImaji, User Panel</h4><p>Konfirmasi pembayaran berhasil</p></div>
        <div class="nav-profile">
            <div class="date-time"><div class="time" id="navTime">--:--</div><div class="date" id="navDate">--</div></div>
            <div class="profile-dropdown" id="profileDropdown">
                <div class="avatar"><?= strtoupper(substr($nama_user, 0, 1)) ?></div>
                <div class="dropdown-menu-profile">
                    <div class="dropdown-header"><div class="user-name"><?= htmlspecialchars($nama_user) ?></div><div class="user-email"><?= htmlspecialchars($email) ?></div></div>
                    <div class="dropdown-divider"></div>
                    <a href="profile_user.php" class="dropdown-item-custom"><i class="bi bi-person-circle"></i> Profil Saya</a>
                </div>
            </div>
        </div>
    </div>

    <div class="page-header">
        <div class="header-title">
            <h2><i class="bi bi-check-circle-fill me-2"></i> Konfirmasi Pembayaran</h2>
            <p>Pesanan Anda telah berhasil kami terima</p>
        </div>
        <div class="header-actions">
            <a href="dashboard_user.php" class="btn-dashboard">
                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="success-card">
        <div class="body-content">
            <div class="badge-check">
                <div class="circle-check"><i class="bi bi-check-lg"></i></div>
                <h3>BERHASIL</h3>
            </div>

            <div class="thankyou">
                <h4>🎉 Terima kasih sudah berbelanja!</h4>
                <p>Pesanan Anda telah kami terima</p>
            </div>

            <!-- COUNTDOWN TIMER -->
            <div class="countdown-box">
                <p><i class="bi bi-hourglass-split"></i> <strong>Mengalihkan ke halaman Pesanan Saya</strong></p>
                <div class="countdown-timer" id="countdown">10</div>
                <small class="text-muted">Anda akan dialihkan secara otomatis...</small>
            </div>

            <div class="detail-box">
                <div class="detail-title">
                    <i class="bi bi-receipt"></i>
                    <span>Detail Pesanan</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">No. Pesanan</span>
                    <span class="detail-value"><?= $invoice ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Total Bayar</span>
                    <span class="detail-value total">Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Tanggal Order</span>
                    <span class="detail-value"><?= date('d/m/Y H:i', strtotime($data['waktu'])) ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">
                        <?php if($current_status == 'pending'): ?>
                            <span class="status-badge status-pending"><i class="bi bi-clock-history"></i> MENUNGGU VERIFIKASI</span>
                        <?php elseif($current_status == 'diproses'): ?>
                            <span class="status-badge status-diproses"><i class="bi bi-truck"></i> SEDANG DIPROSES</span>
                        <?php elseif($current_status == 'dikirim'): ?>
                            <span class="status-badge status-dikirim"><i class="bi bi-send"></i> SEDANG DIKIRIM</span>
                        <?php else: ?>
                            <span class="status-badge status-selesai"><i class="bi bi-check-circle"></i> SELESAI</span>
                        <?php endif; ?>
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Metode Bayar</span>
                    <span class="detail-value"><?= htmlspecialchars($data['metode_pembayaran']) ?></span>
                </div>
            </div>

            <div class="info-upload">
                <p><i class="bi bi-cloud-upload-fill"></i> <strong>Bukti pembayaran sudah diupload.</strong></p>
                <p>✅ Admin akan melakukan verifikasi maksimal <strong>2x24 jam</strong></p>
                <small>💡 Status pesanan akan diperbarui setelah diverifikasi</small>
            </div>

            <!-- TOMBOL KONTAK ADMIN -->
            <a href="https://wa.me/<?= $no_wa_admin_clean ?>?text=Halo%20Admin%20RumahImaji,%20saya%20<?= urlencode($nama_user) ?>%20dengan%20no%20pesanan%20<?= urlencode($invoice) ?>%20ingin%20menanyakan%20status%20pesanan%20saya." 
               target="_blank" 
               class="btn-wa-admin">
                <i class="bi bi-whatsapp"></i> Hubungi Admin via WhatsApp
            </a>

            <div class="notif-box">
                <p><i class="bi bi-bell-fill"></i> Notifikasi akan dikirim ke:</p>
                <div class="contact-info">
                    <span><i class="bi bi-whatsapp" style="color: #25D366;"></i> <?= htmlspecialchars($no_wa) ?></span>
                    <span><i class="bi bi-envelope-fill" style="color: #ea4335;"></i> <?= htmlspecialchars($email) ?></span>
                </div>
            </div>

            <div class="button-group">
                <a href="pesanan_saya.php" class="btn-primary-custom" id="skipBtn">
                    <i class="bi bi-arrow-right-circle"></i> LANGSUNG KE PESANAN SAYA
                </a>
                <a href="dashboard_user.php" class="btn-secondary-custom">
                    <i class="bi bi-house-door"></i> KEMBALI KE TOKO
                </a>
            </div>
        </div>
    </div>
</div>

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
    profileDropdown.addEventListener('click', function(e) { e.stopPropagation(); this.classList.toggle('active'); });
}
document.addEventListener('click', function() { if (profileDropdown) profileDropdown.classList.remove('active'); });

// COUNTDOWN TIMER 10 DETIK
let countdown = 10;
const countdownElement = document.getElementById('countdown');
const skipBtn = document.getElementById('skipBtn');

const timer = setInterval(function() {
    countdown--;
    countdownElement.textContent = countdown;
    
    if (countdown <= 0) {
        clearInterval(timer);
        window.location.href = 'pesanan_saya.php';
    }
}, 1000);

// Klik tombol skip akan langsung redirect
if(skipBtn) {
    skipBtn.addEventListener('click', function(e) {
        clearInterval(timer);
    });
}
</script>
</body>
</html>