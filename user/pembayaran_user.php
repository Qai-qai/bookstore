<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_login'])) {
    header("Location: ../auth/login_user.php");
    exit();
}

if (!isset($_SESSION['checkout_data'])) {
    header("Location: checkout_user.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama'];
$email = $_SESSION['email'];
$checkout = $_SESSION['checkout_data'];
$cart_items = $checkout['cart_items'];

// Ambil tanggal checkout dari session
$tanggal_checkout = isset($_SESSION['tanggal_checkout']) ? $_SESSION['tanggal_checkout'] : date('Y-m-d');

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['konfirmasi_pembayaran'])) {
    $nama_pengirim = mysqli_real_escape_string($koneksi, $_POST['nama_pengirim']);
    $metode_pembayaran = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);
    $tanggal_transfer = mysqli_real_escape_string($koneksi, $_POST['tanggal_transfer']);
    $jumlah_transfer = (int)str_replace('.', '', $_POST['jumlah_transfer']);
    
    // Jika COD, tidak perlu validasi tanggal transfer dan upload bukti
    $is_cod = ($metode_pembayaran == 'COD');
    
    if (!$is_cod && $tanggal_transfer != $tanggal_checkout) {
        $error_message = "❌ Tanggal transfer harus sesuai dengan tanggal checkout, yaitu " . date('d/m/Y', strtotime($tanggal_checkout));
    } else {
        $file_name = null;
        
        // Proses upload bukti hanya jika bukan COD
        if (!$is_cod) {
            $target_dir = "../uploads/bukti_pembayaran/";
            if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
            
            $file_name = time() . '_' . basename($_FILES["bukti_pembayaran"]["name"]);
            $target_file = $target_dir . $file_name;
            $uploadOk = 1;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            if ($_FILES["bukti_pembayaran"]["size"] > 2 * 1024 * 1024) { $error_message = "❌ Ukuran file maksimal 2MB!"; $uploadOk = 0; }
            if ($file_type != "jpg" && $file_type != "jpeg" && $file_type != "png" && $file_type != "pdf") { $error_message = "❌ Hanya file JPG, JPEG, PNG, atau PDF!"; $uploadOk = 0; }
            
            if ($uploadOk && !move_uploaded_file($_FILES["bukti_pembayaran"]["tmp_name"], $target_file)) {
                $error_message = "❌ Gagal mengupload bukti pembayaran!";
                $uploadOk = 0;
            }
        }
        
        if ($is_cod || (!isset($uploadOk) || $uploadOk)) {
            $tanggal_order = date('Y-m-d H:i:s');
            $total_harga = $checkout['grand_total'];
            
            // Untuk COD, status pembayaran = 'belum_bayar', status_order = 'menunggu_konfirmasi'
            $status_order = $is_cod ? 'menunggu_konfirmasi' : 'pending';
            $status_pembayaran = $is_cod ? 'belum_bayar' : 'sudah_bayar';
            $alamat_pengiriman = $checkout['alamat_lengkap'] . ", " . $checkout['kota'] . ", " . $checkout['kode_pos'];
            $ongkir = $checkout['ongkir'];
            
            $query_order = "INSERT INTO orders (id_user, tanggal_order, total_harga, status_order, status_pembayaran, alamat_pengiriman, metode_pembayaran, ongkir) 
                            VALUES ('$id_user', '$tanggal_order', '$total_harga', '$status_order', '$status_pembayaran', '$alamat_pengiriman', '$metode_pembayaran', '$ongkir')";
            
            if (mysqli_query($koneksi, $query_order)) {
                $id_order = mysqli_insert_id($koneksi);
                
                foreach($cart_items as $item) {
                    $id_buku = $item['id_buku'];
                    $jumlah = $item['jumlah'];
                    $harga = $item['harga'];
                    
                    $query_detail = "INSERT INTO detail_order (id_order, id_buku, jumlah, harga) VALUES ('$id_order', '$id_buku', '$jumlah', '$harga')";
                    mysqli_query($koneksi, $query_detail);
                    mysqli_query($koneksi, "UPDATE buku SET stok = stok - $jumlah WHERE id_buku = $id_buku");
                }
                
                // Simpan ke payment hanya jika bukan COD
                if (!$is_cod) {
                    $stmt = mysqli_prepare($koneksi, "INSERT INTO payment (id_user, id_order, nama_pengirim, metode, jumlah, bukti, tanggal_bayar, status) 
                                                      VALUES (?, ?, ?, ?, ?, ?, NOW(), 'pending')");
                    mysqli_stmt_bind_param($stmt, "iissss", $id_user, $id_order, $nama_pengirim, $metode_pembayaran, $jumlah_transfer, $file_name);
                    mysqli_stmt_execute($stmt);
                    $id_payment = mysqli_insert_id($koneksi);
                    mysqli_stmt_close($stmt);
                } else {
                    $id_payment = null;
                }
                
                mysqli_query($koneksi, "DELETE FROM cart WHERE id_user = $id_user AND status = 'aktif'");
                
                $unique_code = $is_cod ? 0 : rand(100, 999);
                $total_bayar = $checkout['grand_total'] + $unique_code;
                
                $_SESSION['pembayaran_sukses'] = [
                    'id_payment' => $id_payment,
                    'id_order' => $id_order,
                    'nama_pengirim' => $nama_pengirim,
                    'metode_pembayaran' => $metode_pembayaran,
                    'tanggal_transfer' => $tanggal_transfer,
                    'jumlah_transfer' => $jumlah_transfer,
                    'bukti_pembayaran' => $file_name,
                    'checkout_data' => $checkout,
                    'unique_code' => $unique_code,
                    'total_bayar' => $total_bayar,
                    'waktu' => date('Y-m-d H:i:s'),
                    'is_cod' => $is_cod
                ];
                unset($_SESSION['checkout_data']);
                unset($_SESSION['tanggal_checkout']);
                header("Location: rekapan_pembayaran.php");
                exit();
            } else {
                $error_message = "❌ Gagal menyimpan order: " . mysqli_error($koneksi);
            }
        }
    }
}

$unique_code = rand(100, 999);
$total_bayar = $checkout['grand_total'] + $unique_code;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - RumahImaji</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f7f0; overflow-x: hidden; }
        .main-content { margin-left: 260px; min-height: 100vh; }
        
        /* TOP NAVBAR - SAMA DENGAN KERANJANG */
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
        
        .content-wrapper { padding: 25px 30px 30px 30px; }
        
        /* PAGE HEADER - SAMA DENGAN KERANJANG */
        .page-header { background: linear-gradient(135deg, #2d6a4f, #40916c); border-radius: 20px; padding: 20px 25px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(45, 106, 79, 0.2); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header-title h2 { font-size: 20px; font-weight: 700; color: white; margin: 0; }
        .header-title p { font-size: 12px; color: rgba(255, 255, 255, 0.8); margin: 5px 0 0; }
        .btn-back { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); padding: 10px 24px; border-radius: 40px; color: white; font-weight: 500; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s; }
        .btn-back:hover { background: rgba(255,255,255,0.3); color: white; transform: translateX(-3px); }
        
        /* PAYMENT CARD */
        .payment-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .section { padding: 20px 28px; border-bottom: 1px solid #e0ece0; }
        .section-title { font-size: 17px; font-weight: 700; color: #1b4d3e; margin-bottom: 18px; display: flex; align-items: center; gap: 10px; border-left: 4px solid #2d6a4f; padding-left: 14px; }
        .section-title i { color: #2d6a4f; font-size: 20px; }
        
        .info-box { background: #f0f7f0; border-radius: 16px; padding: 16px 20px; margin-bottom: 20px; border: 1px solid #c8dcc8; }
        .info-box h6 { font-weight: 700; color: #1b4d3e; margin-bottom: 12px; font-size: 15px; }
        .data-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .data-item { background: white; padding: 10px 12px; border-radius: 12px; border: 1px solid #c8dcc8; }
        .data-item .label { font-size: 10px; color: #2d6a4f; margin-bottom: 4px; }
        .data-item .value { font-size: 13px; font-weight: 600; color: #1b4d3e; }
        
        .cart-list { max-height: 250px; overflow-y: auto; margin-bottom: 15px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #e0ece0; }
        .cart-item-info { flex: 1; }
        .cart-item-title { font-weight: 600; font-size: 14px; color: #1b4d3e; }
        .cart-item-price { font-size: 11px; color: #2d6a4f; margin-top: 2px; }
        .cart-item-qty { font-size: 13px; color: #40916c; margin: 0 15px; font-weight: 500; }
        .cart-item-total { font-weight: 700; color: #2d6a4f; font-size: 14px; }
        
        .ringkasan-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; color: #1b4d3e; padding: 4px 0; }
        .divider { border-top: 1px dashed #c8dcc8; margin: 10px 0; }
        
        .total-box { background: linear-gradient(135deg, #e8f0e8, #d4e4d4); border-radius: 16px; padding: 16px 20px; text-align: center; margin: 15px 0; border: 1px solid #2d6a4f; }
        .total-amount { font-size: 32px; font-weight: 800; color: #2d6a4f; }
        
        /* PAYMENT METHODS */
        .payment-methods { margin-bottom: 20px; }
        .method-tab { display: flex; gap: 12px; margin-bottom: 20px; border-bottom: 2px solid #c8dcc8; padding-bottom: 0; flex-wrap: wrap; }
        .method-btn { padding: 10px 24px; background: none; border: none; font-weight: 700; font-size: 14px; color: #2d6a4f; cursor: pointer; border-radius: 30px; transition: all 0.3s; }
        .method-btn.active { color: white; background: #2d6a4f; }
        .method-btn:hover:not(.active) { background: #e8f0e8; color: #40916c; }
        
        .bank-list, .ewallet-list { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .bank-card, .ewallet-card { background: white; border-radius: 16px; padding: 15px; border: 2px solid #c8dcc8; transition: all 0.2s; cursor: pointer; text-align: center; }
        .bank-card:hover, .ewallet-card:hover { border-color: #2d6a4f; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(45,106,79,0.15); }
        .bank-card.selected, .ewallet-card.selected { border-color: #2d6a4f; background: linear-gradient(135deg, #f0f7f0, #e8f0e8); }
        .bank-logo, .ewallet-logo { font-size: 32px; margin-bottom: 8px; }
        .bank-name, .ewallet-name { font-weight: 700; color: #1b4d3e; font-size: 13px; margin-bottom: 5px; }
        .account-number { font-size: 12px; font-weight: 700; color: #2d6a4f; font-family: monospace; letter-spacing: 1px; }
        .account-holder { font-size: 9px; color: #2d6a4f; margin-top: 4px; }
        
        .cod-card { background: #f0f7f0; border-radius: 16px; padding: 16px 20px; text-align: center; border: 1px solid #c8dcc8; transition: all 0.3s; max-width: 100%; }
        .cod-card:hover { border-color: #2d6a4f; box-shadow: 0 4px 12px rgba(45,106,79,0.08); }
        .cod-icon { font-size: 40px; color: #2d6a4f; margin-bottom: 8px; }
        .cod-title { font-size: 16px; font-weight: 700; color: #1b4d3e; margin-bottom: 4px; }
        .cod-desc { color: #64748b; margin-bottom: 12px; font-size: 11px; }
        .cod-info { background: white; border-radius: 12px; padding: 12px; text-align: left; margin-top: 12px; border: 1px solid #c8dcc8; display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .cod-info-item { display: flex; gap: 8px; padding: 6px 8px; border-radius: 10px; background: #f0f7f0; }
        .cod-info-item i { font-size: 16px; color: #2d6a4f; min-width: 24px; }
        .cod-info-item div { flex: 1; }
        .cod-info-item strong { display: block; color: #1b4d3e; font-size: 11px; margin-bottom: 2px; }
        .cod-info-item p { font-size: 10px; color: #64748b; margin: 0; line-height: 1.3; }
        
        .method-content { display: none; }
        .method-content.active { display: block; }
        
        /* FORM */
        .form-group { margin-bottom: 16px; }
        .form-group label { font-size: 13px; font-weight: 600; color: #1b4d3e; margin-bottom: 6px; display: block; }
        .form-group label i { margin-right: 6px; color: #2d6a4f; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1.5px solid #c8dcc8; border-radius: 12px; font-size: 13px; font-family: 'Poppins', sans-serif; transition: all 0.3s; background: #f0f7f0; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #2d6a4f; box-shadow: 0 0 0 3px rgba(45,106,79,0.1); background: white; }
        .form-group input[readonly] { background: #e8f0e8; color: #2d6a4f; font-weight: 600; }
        
        .upload-card { background: #f0f7f0; border-radius: 20px; padding: 20px; margin: 20px 0; border: 1px solid #c8dcc8; }
        .upload-area { border: 2px dashed #c8dcc8; border-radius: 16px; padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s; background: white; }
        .upload-area:hover { border-color: #2d6a4f; background: #f0f7f0; }
        .upload-area i { font-size: 48px; color: #2d6a4f; margin-bottom: 12px; }
        .upload-area .upload-title { font-size: 14px; font-weight: 500; color: #1b4d3e; }
        .upload-area .upload-format { font-size: 11px; color: #2d6a4f; margin-top: 5px; }
        .info-upload { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: #e8f0e8; border-radius: 12px; margin-top: 15px; }
        .btn-eye-small { background: linear-gradient(135deg, #2d6a4f, #40916c); color: white; border: none; border-radius: 30px; padding: 6px 16px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
        .btn-remove-small { background: #ef4444; color: white; border: none; border-radius: 30px; padding: 6px 16px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; margin-left: 8px; }
        
        .checklist-wrapper { margin-top: 20px; padding-top: 15px; border-top: 1px solid #c8dcc8; }
        .btn-kirim { width: 100%; padding: 14px; background: linear-gradient(135deg, #2d6a4f, #40916c); color: white; border: none; font-size: 15px; font-weight: 700; border-radius: 14px; cursor: pointer; transition: 0.3s; margin-bottom: 12px; }
        .btn-kirim:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(45,106,79,0.35); background: linear-gradient(135deg, #40916c, #52b788); }
        .btn-kirim:disabled { background: #cbd5e1; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-kembali { width: 100%; padding: 12px; background: #e8f0e8; color: #1b4d3e; border: 1px solid #c8dcc8; font-size: 14px; font-weight: 600; border-radius: 14px; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
        .btn-kembali:hover { background: #d4e4d4; color: #2d6a4f; }
        
        .catatan { background: #e8f0e8; padding: 12px 16px; border-radius: 14px; font-size: 12px; color: #1b4d3e; margin-top: 15px; border-left: 4px solid #2d6a4f; }
        .info-tanggal { background: #e8f0e8; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; border-left: 4px solid #2d6a4f; font-size: 13px; }
        
        .cart-list::-webkit-scrollbar { width: 5px; }
        .cart-list::-webkit-scrollbar-track { background: #e8f0e8; border-radius: 10px; }
        .cart-list::-webkit-scrollbar-thumb { background: #2d6a4f; border-radius: 10px; }
        .hidden-row { display: none !important; }
        
        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 15px; } .bank-list, .ewallet-list { grid-template-columns: repeat(2, 1fr); } .data-row { grid-template-columns: repeat(2, 1fr); } .cod-info { grid-template-columns: 1fr; } .top-navbar { padding: 12px 20px; } }
        @media (max-width: 768px) { .section { padding: 15px 20px; } .bank-list, .ewallet-list { grid-template-columns: 1fr; } .data-row { grid-template-columns: 1fr; } .method-tab { gap: 8px; } .method-btn { padding: 8px 18px; font-size: 12px; } .page-header { flex-direction: column; align-items: flex-start; } .top-navbar { flex-direction: column; gap: 10px; } .nav-greeting p { display: none; } }
    </style>
</head>
<body>

<?php include 'sidebar_user.php'; ?>

<div class="main-content">
    <!-- TOP NAVBAR - SAMA DENGAN KERANJANG -->
    <div class="top-navbar">
        <div class="nav-greeting"><h4>📚 RumahImaji, User Panel</h4><p>Lengkapi data pembayaran Anda</p></div>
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

    <div class="content-wrapper">
        <!-- PAGE HEADER - SAMA DENGAN KERANJANG -->
        <div class="page-header">
            <div class="header-title">
                <h2><i class="bi bi-credit-card-fill me-2"></i> Konfirmasi Pembayaran</h2>
                <p>Silakan pilih metode pembayaran yang tersedia</p>
            </div>
            <a href="checkout_user.php" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Checkout
            </a>
        </div>
        
        <div class="payment-card">
            <div class="section">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?= $error_message ?></div>
                <?php endif; ?>
                
                <div class="info-tanggal" id="infoTanggal">
                    <i class="bi bi-calendar-check"></i>
                    <strong>Tanggal Checkout:</strong> <?= date('d F Y', strtotime($tanggal_checkout)) ?>
                    <br>
                    <small id="infoTanggalText">⚠️ Tanggal transfer harus sama dengan tanggal checkout di atas!</small>
                </div>
                
                <!-- DATA PENERIMA -->
                <div class="info-box">
                    <h6><i class="bi bi-person-bounding-box"></i> Data Penerima</h6>
                    <div class="data-row">
                        <div class="data-item"><div class="label">📛 Nama Lengkap</div><div class="value"><?= htmlspecialchars($checkout['nama_penerima']) ?></div></div>
                        <div class="data-item"><div class="label">📱 No. Telepon</div><div class="value"><?= htmlspecialchars($checkout['no_hp']) ?></div></div>
                        <div class="data-item"><div class="label">📍 Alamat</div><div class="value"><?= htmlspecialchars($checkout['alamat_lengkap']) ?></div></div>
                        <div class="data-item"><div class="label">🏙️ Kota</div><div class="value"><?= htmlspecialchars($checkout['kota']) ?></div></div>
                        <div class="data-item"><div class="label">📮 Kode Pos</div><div class="value"><?= htmlspecialchars($checkout['kode_pos']) ?></div></div>
                        <div class="data-item"><div class="label">🚚 Kurir</div><div class="value"><?= htmlspecialchars($checkout['kurir']) ?> (Rp <?= number_format($checkout['ongkir'], 0, ',', '.') ?>)</div></div>
                    </div>
                </div>
                
                <!-- RINGKASAN PESANAN -->
                <div class="info-box">
                    <h6><i class="bi bi-receipt"></i> Ringkasan Pesanan</h6>
                    <div class="cart-list">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <div class="cart-item-title"><?= htmlspecialchars($item['judul']) ?></div>
                                <div class="cart-item-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?> / pcs</div>
                            </div>
                            <div class="cart-item-qty">x<?= $item['jumlah'] ?></div>
                            <div class="cart-item-total">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="divider"></div>
                    <div class="ringkasan-item"><span>📚 Subtotal</span><span>Rp <?= number_format($checkout['subtotal'], 0, ',', '.') ?></span></div>
                    <div class="ringkasan-item"><span>🚚 Ongkos Kirim</span><span>Rp <?= number_format($checkout['ongkir'], 0, ',', '.') ?></span></div>
                    <div class="ringkasan-item text-muted" id="uniqueCodeRow"><span>🔢 Kode Unik</span><span>Rp <?= number_format($unique_code, 0, ',', '.') ?></span></div>
                </div>
                
                <!-- TOTAL BOX -->
                <div class="total-box" id="totalBox">
                    <h5>💰 TOTAL YANG HARUS DIBAYAR</h5>
                    <div class="total-amount" id="totalAmount">Rp <?= number_format($total_bayar, 0, ',', '.') ?></div>
                    <small id="uniqueCodeInfo">*Sudah termasuk kode unik Rp <?= number_format($unique_code, 0, ',', '.') ?></small>
                </div>
                
                <!-- PAYMENT METHODS -->
                <div class="payment-methods">
                    <div class="method-tab">
                        <button type="button" class="method-btn active" data-method="bank"><i class="bi bi-bank2"></i> BANK TRANSFER</button>
                        <button type="button" class="method-btn" data-method="ewallet"><i class="bi bi-wallet2"></i> E-WALLET</button>
                        <button type="button" class="method-btn" data-method="cod"><i class="bi bi-cash-stack"></i> COD</button>
                    </div>
                    
                    <div id="bank-method" class="method-content active">
                        <div class="bank-list">
                            <div class="bank-card" data-bank="BCA"><div class="bank-logo">🏦</div><div class="bank-name">BANK BCA</div><div class="account-number">123 456 7890</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="bank-card" data-bank="Mandiri"><div class="bank-logo">🏦</div><div class="bank-name">BANK MANDIRI</div><div class="account-number">987 654 3210</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="bank-card" data-bank="BNI"><div class="bank-logo">🏦</div><div class="bank-name">BANK BNI</div><div class="account-number">555 123 4567</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="bank-card" data-bank="BRI"><div class="bank-logo">🏦</div><div class="bank-name">BANK BRI</div><div class="account-number">888 765 4321</div><div class="account-holder">a.n RumahImaji</div></div>
                        </div>
                    </div>
                    
                    <div id="ewallet-method" class="method-content">
                        <div class="ewallet-list">
                            <div class="ewallet-card" data-ewallet="OVO"><div class="ewallet-logo">📱</div><div class="ewallet-name">OVO</div><div class="account-number">0838 5714 4725</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="ewallet-card" data-ewallet="GoPay"><div class="ewallet-logo">📱</div><div class="ewallet-name">GoPay</div><div class="account-number">0838 5714 4725</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="ewallet-card" data-ewallet="Dana"><div class="ewallet-logo">📱</div><div class="ewallet-name">Dana</div><div class="account-number">0838 5714 4725</div><div class="account-holder">a.n RumahImaji</div></div>
                            <div class="ewallet-card" data-ewallet="ShopeePay"><div class="ewallet-logo">📱</div><div class="ewallet-name">ShopeePay</div><div class="account-number">0838 5714 4725</div><div class="account-holder">a.n RumahImaji</div></div>
                        </div>
                    </div>
                    
                    <div id="cod-method" class="method-content">
                        <div class="cod-card">
                            <div class="cod-icon"><i class="bi bi-cash-stack"></i></div>
                            <div class="cod-title">Cash On Delivery</div>
                            <div class="cod-desc">Bayar di tempat saat pesanan tiba</div>
                            <div class="cod-info">
                                <div class="cod-info-item"><i class="bi bi-info-circle-fill"></i><div><strong>Cara Pembayaran</strong><p>Bayar langsung ke kurir</p></div></div>
                                <div class="cod-info-item"><i class="bi bi-clock-history"></i><div><strong>Waktu Bayar</strong><p>Saat pesanan tiba</p></div></div>
                                <div class="cod-info-item"><i class="bi bi-cash-coin"></i><div><strong>Metode</strong><p>Tunai</p></div></div>
                                <div class="cod-info-item"><i class="bi bi-shield-check"></i><div><strong>Keamanan</strong><p>Bayar setelah terima</p></div></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- FORM -->
                <form method="POST" action="" enctype="multipart/form-data" id="paymentForm">
                    <div class="section-title" style="margin-top: 0;">📋 Form Konfirmasi</div>
                    
                    <div class="row g-3">
                        <div class="col-md-6"><div class="form-group"><label><i class="bi bi-person"></i> Nama Pengirim</label><input type="text" name="nama_pengirim" id="nama_pengirim" required placeholder="Nama sesuai rekening" value="<?= htmlspecialchars($nama_user) ?>"></div></div>
                        <div class="col-md-6"><div class="form-group"><label><i class="bi bi-credit-card"></i> Metode Pembayaran</label><select name="metode_pembayaran" id="metode_pembayaran" required><option value="">-- Pilih Metode --</option><option value="BCA">BCA Transfer</option><option value="Mandiri">Mandiri Transfer</option><option value="BNI">BNI Transfer</option><option value="BRI">BRI Transfer</option><option value="OVO">OVO</option><option value="GoPay">GoPay</option><option value="Dana">Dana</option><option value="ShopeePay">ShopeePay</option><option value="COD">COD (Cash On Delivery)</option></select></div></div>
                        <div class="col-md-6" id="tanggalTransferRow"><div class="form-group"><label><i class="bi bi-calendar"></i> Tanggal Transfer</label><input type="date" name="tanggal_transfer" id="tanggal_transfer" required value="<?= $tanggal_checkout ?>"><small class="text-muted">*Tanggal transfer harus sama dengan tanggal checkout</small></div></div>
                        <div class="col-md-6" id="jumlahTransferRow"><div class="form-group"><label><i class="bi bi-cash"></i> Jumlah Transfer</label><input type="text" name="jumlah_transfer" id="jumlah_transfer" required value="<?= number_format($total_bayar, 0, ',', '.') ?>" readonly><small class="text-muted">*Jumlah transfer sudah ditentukan</small></div></div>
                    </div>
                    
                    <!-- UPLOAD (hanya untuk non-COD) -->
                    <div id="uploadSection" class="upload-card">
                        <div class="upload-area" id="uploadArea"><i class="bi bi-cloud-upload"></i><p class="upload-title"><strong>Klik atau drag & drop file</strong></p><p class="upload-format">Format: JPG, PNG, PDF (Max 2MB)</p><div id="fileName" class="file-name"></div></div>
                        <input type="file" name="bukti_pembayaran" id="fileInput" accept="image/jpeg,image/png,application/pdf" style="display: none;">
                        <div class="info-upload" id="infoUpload" style="display: none;"><span class="file-info-text" id="fileInfoText"></span><div><button type="button" class="btn-eye-small" id="eyeIconBtn"><i class="bi bi-eye-fill"></i> Preview</button><button type="button" class="btn-remove-small" id="removeFileBtn"><i class="bi bi-trash-fill"></i> Hapus</button></div></div>
                    </div>
                    
                    <div class="checklist-wrapper"><div class="form-check"><input class="form-check-input" type="checkbox" id="confirmCheck" required><label class="form-check-label" for="confirmCheck" id="confirmCheckLabel">Saya menyatakan bahwa data yang saya masukkan adalah benar dan saya telah melakukan pembayaran sesuai total yang tertera</label></div></div>
                    
                    <button type="submit" name="konfirmasi_pembayaran" class="btn-kirim" id="kirimBtn" disabled><i class="bi bi-send-check"></i> <span id="btnText">KONFIRMASI PEMBAYARAN</span></button>
                    
                    <div class="catatan" id="catatan"><i class="bi bi-info-circle-fill me-2"></i><strong>⚠️ Perhatian!</strong><br>• Transfer sesuai dengan total yang harus dibayar: <strong>Rp <?= number_format($total_bayar, 0, ',', '.') ?></strong><br>• Upload bukti transfer yang jelas (foto screenshot atau foto bukti transfer)<br>• Pesanan akan diproses setelah pembayaran diverifikasi admin (1x24 jam)</div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- FLOATING PREVIEW MODAL -->
<div class="floating-overlay" id="floatingOverlay" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;"></div>
<div id="floatingPreview" style="display: none; position: fixed; top:50%; left:50%; transform:translate(-50%,-50%); width:85%; max-width:500px; background:white; border-radius:20px; z-index:1001; overflow:hidden;">
    <div style="background: linear-gradient(135deg, #2d6a4f, #40916c); color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;">
        <h5 style="margin:0; font-size:16px;"><i class="bi bi-eye"></i> Preview Bukti Transfer</h5>
        <button type="button" id="closeFloatingBtn" style="background:rgba(255,255,255,0.2); border:none; color:white; font-size:20px; cursor:pointer; width:32px; height:32px; border-radius:50%;">&times;</button>
    </div>
    <div id="floatingBody" style="padding:20px; text-align:center; max-height:60vh; overflow-y:auto; background:#f8fafc;"></div>
    <div style="padding:12px 20px; background:white; border-top:1px solid #c8dcc8; display:flex; justify-content:space-between;"><div id="floatingFileInfo" style="font-size:12px; color:#666;"></div><button type="button" id="removeFromFloatingBtn" style="background:#ef4444; color:white; border:none; padding:6px 15px; border-radius:25px; font-size:12px; cursor:pointer;">Hapus File</button></div>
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

// Tab methods
const methodBtns = document.querySelectorAll('.method-btn');
const bankMethod = document.getElementById('bank-method');
const ewalletMethod = document.getElementById('ewallet-method');
const codMethod = document.getElementById('cod-method');
const metodeSelect = document.getElementById('metode_pembayaran');
const tanggalTransferRow = document.getElementById('tanggalTransferRow');
const jumlahTransferRow = document.getElementById('jumlahTransferRow');
const uploadSection = document.getElementById('uploadSection');
const uniqueCodeRow = document.getElementById('uniqueCodeRow');
const totalAmount = document.getElementById('totalAmount');
const uniqueCodeInfo = document.getElementById('uniqueCodeInfo');
const infoTanggal = document.getElementById('infoTanggal');
const infoTanggalText = document.getElementById('infoTanggalText');
const catatan = document.getElementById('catatan');
const btnText = document.getElementById('btnText');
const kirimBtn = document.getElementById('kirimBtn');
const confirmCheckLabel = document.getElementById('confirmCheckLabel');
const tanggalTransferInput = document.getElementById('tanggal_transfer');
const jumlahTransferInput = document.getElementById('jumlah_transfer');

// Data total asli
const originalTotal = <?= $checkout['grand_total'] ?>;
const originalUniqueCode = <?= $unique_code ?>;

function updateForCOD(isCOD) {
    if (isCOD) {
        tanggalTransferRow.classList.add('hidden-row');
        jumlahTransferRow.classList.add('hidden-row');
        uploadSection.classList.add('hidden-row');
        uniqueCodeRow.classList.add('hidden-row');
        totalAmount.innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(originalTotal);
        uniqueCodeInfo.style.display = 'none';
        infoTanggalText.innerHTML = '✓ Untuk COD, Anda akan membayar saat pesanan tiba';
        catatan.innerHTML = `<i class="bi bi-info-circle-fill me-2"></i><strong>📦 Informasi COD!</strong><br>• Anda akan membayar sebesar <strong>Rp ${new Intl.NumberFormat('id-ID').format(originalTotal)}</strong> saat pesanan tiba<br>• Siapkan uang tunai atau metode pembayaran lain yang diterima kurir<br>• Pesanan akan segera diproses setelah admin mengkonfirmasi`;
        btnText.innerHTML = 'KONFIRMASI PESANAN COD';
        confirmCheckLabel.innerHTML = 'Saya menyatakan bahwa data yang saya masukkan adalah benar dan saya setuju dengan ketentuan COD (membayar di tempat saat pesanan tiba)';
        if (fileInput) fileInput.required = false;
        if (tanggalTransferInput) tanggalTransferInput.required = false;
        if (jumlahTransferInput) jumlahTransferInput.value = '0';
    } else {
        tanggalTransferRow.classList.remove('hidden-row');
        jumlahTransferRow.classList.remove('hidden-row');
        uploadSection.classList.remove('hidden-row');
        uniqueCodeRow.classList.remove('hidden-row');
        totalAmount.innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(originalTotal + originalUniqueCode);
        uniqueCodeInfo.style.display = 'block';
        uniqueCodeInfo.innerHTML = `*Sudah termasuk kode unik Rp ${new Intl.NumberFormat('id-ID').format(originalUniqueCode)}`;
        infoTanggalText.innerHTML = '⚠️ Tanggal transfer harus sama dengan tanggal checkout di atas!';
        catatan.innerHTML = `<i class="bi bi-info-circle-fill me-2"></i><strong>⚠️ Perhatian!</strong><br>• Transfer sesuai dengan total yang harus dibayar: <strong>Rp ${new Intl.NumberFormat('id-ID').format(originalTotal + originalUniqueCode)}</strong><br>• Upload bukti transfer yang jelas (foto screenshot atau foto bukti transfer)<br>• Pesanan akan diproses setelah pembayaran diverifikasi admin (1x24 jam)`;
        btnText.innerHTML = 'KONFIRMASI PEMBAYARAN';
        if (fileInput) fileInput.required = true;
        if (tanggalTransferInput) tanggalTransferInput.required = true;
        if (jumlahTransferInput) jumlahTransferInput.value = new Intl.NumberFormat('id-ID').format(originalTotal + originalUniqueCode);
        confirmCheckLabel.innerHTML = 'Saya menyatakan bahwa data yang saya masukkan adalah benar dan saya telah melakukan pembayaran sesuai total yang tertera';
    }
}

methodBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const method = btn.dataset.method;
        methodBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        if (method === 'bank') { bankMethod.classList.add('active'); ewalletMethod.classList.remove('active'); codMethod.classList.remove('active'); updateForCOD(false); if (metodeSelect.value !== 'COD') metodeSelect.value = ''; }
        else if (method === 'ewallet') { bankMethod.classList.remove('active'); ewalletMethod.classList.add('active'); codMethod.classList.remove('active'); updateForCOD(false); if (metodeSelect.value !== 'COD') metodeSelect.value = ''; }
        else if (method === 'cod') { bankMethod.classList.remove('active'); ewalletMethod.classList.remove('active'); codMethod.classList.add('active'); updateForCOD(true); metodeSelect.value = 'COD'; }
        checkForm();
    });
});

// Bank cards
const bankCards = document.querySelectorAll('.bank-card');
bankCards.forEach(card => {
    card.addEventListener('click', () => {
        bankCards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        metodeSelect.value = card.dataset.bank;
        updateForCOD(false);
        methodBtns.forEach(btn => { if (btn.dataset.method === 'bank') { document.querySelector('.method-btn.active')?.classList.remove('active'); btn.classList.add('active'); bankMethod.classList.add('active'); ewalletMethod.classList.remove('active'); codMethod.classList.remove('active'); } });
        checkForm();
    });
});

// E-wallet cards
const ewalletCards = document.querySelectorAll('.ewallet-card');
ewalletCards.forEach(card => {
    card.addEventListener('click', () => {
        ewalletCards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        metodeSelect.value = card.dataset.ewallet;
        updateForCOD(false);
        methodBtns.forEach(btn => { if (btn.dataset.method === 'ewallet') { document.querySelector('.method-btn.active')?.classList.remove('active'); btn.classList.add('active'); bankMethod.classList.remove('active'); ewalletMethod.classList.add('active'); codMethod.classList.remove('active'); } });
        checkForm();
    });
});

// Upload file
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const fileName = document.getElementById('fileName');
const confirmCheck = document.getElementById('confirmCheck');
const eyeIconBtn = document.getElementById('eyeIconBtn');
const removeFileBtn = document.getElementById('removeFileBtn');
const infoUpload = document.getElementById('infoUpload');
const fileInfoText = document.getElementById('fileInfoText');

let selectedFile = null;
let currentFileDataUrl = null;

function handleFile(file) {
    const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    if (!validTypes.includes(file.type)) { alert('Format harus JPG, PNG, atau PDF!'); fileInput.value = ''; return; }
    if (file.size > 2 * 1024 * 1024) { alert('Ukuran maksimal 2MB!'); fileInput.value = ''; return; }
    selectedFile = file;
    fileName.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
    uploadArea.style.borderColor = '#2d6a4f';
    uploadArea.style.background = '#f0f7f0';
    fileInfoText.innerHTML = file.name;
    infoUpload.style.display = 'flex';
    const reader = new FileReader();
    reader.onload = e => currentFileDataUrl = e.target.result;
    reader.readAsDataURL(file);
    checkForm();
}

function removeFile() {
    selectedFile = null;
    currentFileDataUrl = null;
    fileInput.value = '';
    fileName.innerHTML = '';
    uploadArea.style.borderColor = '#c8dcc8';
    uploadArea.style.background = 'white';
    infoUpload.style.display = 'none';
    checkForm();
}

if (uploadArea) uploadArea.addEventListener('click', () => fileInput.click());
if (fileInput) fileInput.addEventListener('change', e => { if (e.target.files.length) handleFile(e.target.files[0]); });
if (removeFileBtn) removeFileBtn.addEventListener('click', () => removeFile());
confirmCheck.addEventListener('change', () => checkForm());

function checkForm() {
    const isCOD = metodeSelect.value === 'COD';
    if (isCOD) { kirimBtn.disabled = !confirmCheck.checked; }
    else { kirimBtn.disabled = !(confirmCheck.checked && selectedFile && metodeSelect.value !== ''); }
}

// Floating preview
const floatingPreview = document.getElementById('floatingPreview');
const floatingOverlay = document.getElementById('floatingOverlay');
const floatingBody = document.getElementById('floatingBody');
const floatingFileInfo = document.getElementById('floatingFileInfo');
const closeFloatingBtn = document.getElementById('closeFloatingBtn');
const removeFromFloatingBtn = document.getElementById('removeFromFloatingBtn');

function showFloatingPreview() {
    if (!selectedFile || !currentFileDataUrl) return;
    if (selectedFile.type.startsWith('image/')) { floatingBody.innerHTML = `<img src="${currentFileDataUrl}" style="max-width:100%; max-height:50vh; border-radius:12px;">`; }
    else if (selectedFile.type === 'application/pdf') { floatingBody.innerHTML = `<div><i class="bi bi-file-pdf" style="font-size:80px; color:#ef4444;"></i><p><strong>${selectedFile.name}</strong></p><p>Ukuran: ${(selectedFile.size / 1024).toFixed(1)} KB</p><a href="${currentFileDataUrl}" target="_blank" style="background:#2d6a4f; color:white; padding:8px 20px; border-radius:30px; text-decoration:none;">Buka PDF</a></div>`; }
    floatingFileInfo.innerHTML = `${selectedFile.name} (${(selectedFile.size / 1024).toFixed(1)} KB)`;
    floatingPreview.style.display = 'block';
    floatingOverlay.style.display = 'block';
}

function hideFloatingPreview() { floatingPreview.style.display = 'none'; floatingOverlay.style.display = 'none'; }
if (eyeIconBtn) eyeIconBtn.addEventListener('click', () => showFloatingPreview());
if (closeFloatingBtn) closeFloatingBtn.addEventListener('click', hideFloatingPreview);
if (floatingOverlay) floatingOverlay.addEventListener('click', hideFloatingPreview);
if (removeFromFloatingBtn) removeFromFloatingBtn.addEventListener('click', () => { removeFile(); hideFloatingPreview(); });

metodeSelect.addEventListener('change', function() {
    if (this.value === 'COD') {
        updateForCOD(true);
        methodBtns.forEach(btn => { if (btn.dataset.method === 'cod') { document.querySelector('.method-btn.active')?.classList.remove('active'); btn.classList.add('active'); bankMethod.classList.remove('active'); ewalletMethod.classList.remove('active'); codMethod.classList.add('active'); } });
    } else if (this.value !== '') {
        updateForCOD(false);
        const isBank = ['BCA', 'Mandiri', 'BNI', 'BRI'].includes(this.value);
        const isEwallet = ['OVO', 'GoPay', 'Dana', 'ShopeePay'].includes(this.value);
        if (isBank) {
            methodBtns.forEach(btn => { if (btn.dataset.method === 'bank') { document.querySelector('.method-btn.active')?.classList.remove('active'); btn.classList.add('active'); bankMethod.classList.add('active'); ewalletMethod.classList.remove('active'); codMethod.classList.remove('active'); } });
            bankCards.forEach(card => { if (card.dataset.bank === this.value) card.click(); });
        } else if (isEwallet) {
            methodBtns.forEach(btn => { if (btn.dataset.method === 'ewallet') { document.querySelector('.method-btn.active')?.classList.remove('active'); btn.classList.add('active'); bankMethod.classList.remove('active'); ewalletMethod.classList.add('active'); codMethod.classList.remove('active'); } });
            ewalletCards.forEach(card => { if (card.dataset.ewallet === this.value) card.click(); });
        }
    }
    checkForm();
});

checkForm();
</script>
</body>
</html>