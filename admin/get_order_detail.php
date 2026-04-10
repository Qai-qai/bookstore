<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin_login'])) {
    exit("Akses ditolak");
}

$id_order = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data order
$query_order = "SELECT o.*, u.nama, u.email, u.alamat, u.no_hp 
                FROM orders o 
                JOIN user u ON o.id_user = u.id_user 
                WHERE o.id_order = '$id_order'";
$result_order = mysqli_query($koneksi, $query_order);
$order = mysqli_fetch_assoc($result_order);

// Cek query error
if (!$order) {
    echo "<div class='alert alert-danger'>Data pesanan tidak ditemukan</div>";
    exit();
}

// Ambil detail item pesanan
$query_items = "SELECT d.*, b.judul as nama_produk, b.gambar 
                FROM detail_order d 
                JOIN buku b ON d.id_buku = b.id_buku 
                WHERE d.id_order = '$id_order'";
$items = mysqli_query($koneksi, $query_items);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: transparent;
            line-height: 1.5;
        }
        
        /* CARD UTAMA */
        .detail-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* HEADER HIJAU GRADASI */
        .detail-header {
            background: linear-gradient(135deg, #1b4d3e, #2d6a4f, #40916c);
            padding: 20px 24px;
            border-bottom: 3px solid #95d5b2;
        }
        
        .detail-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin: 0 0 4px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .detail-header h3 i {
            color: #95d5b2;
            font-size: 20px;
        }
        
        .detail-header p {
            font-size: 12px;
            color: rgba(255,255,255,0.8);
            margin: 0;
        }
        
        .order-id-badge {
            background: rgba(255,255,255,0.15);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            color: white;
        }
        
        /* BODY */
        .detail-body {
            padding: 24px;
        }
        
        /* INFO GRID 2 KOLOM */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        
        .info-card {
            background: #f0f7f0;
            border-radius: 16px;
            padding: 16px 18px;
            border: 1px solid #c8dcc8;
            transition: all 0.3s;
        }
        
        .info-card:hover {
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.1);
        }
        
        .info-card h4 {
            font-size: 14px;
            font-weight: 700;
            color: #1b4d3e;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #c8dcc8;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-card h4 i {
            color: #2d6a4f;
            font-size: 16px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .info-label {
            width: 85px;
            font-weight: 500;
            color: #64748b;
        }
        
        .info-value {
            flex: 1;
            font-weight: 500;
            color: #1b4d3e;
        }
        
        .info-value strong {
            color: #2d6a4f;
        }
        
        /* ALAMAT */
        .alamat-text {
            font-size: 13px;
            color: #1b4d3e;
            line-height: 1.5;
        }
        
        /* TABEL PRODUK */
        .items-section {
            margin-bottom: 24px;
        }
        
        .items-section h4 {
            font-size: 14px;
            font-weight: 700;
            color: #1b4d3e;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #c8dcc8;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .items-section h4 i {
            color: #2d6a4f;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        .items-table th {
            text-align: left;
            padding: 12px;
            background: #e8f0e8;
            font-weight: 600;
            color: #1b4d3e;
            border-bottom: 2px solid #c8dcc8;
        }
        
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #c8dcc8;
            vertical-align: middle;
            color: #1b4d3e;
        }
        
        .items-table tr:last-child td {
            border-bottom: none;
        }
        
        .product-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 10px;
            background: #e8f0e8;
        }
        
        .product-name {
            font-weight: 600;
            color: #1b4d3e;
        }
        
        /* RINGKASAN PEMBAYARAN */
        .summary-card {
            background: #f0f7f0;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #c8dcc8;
            margin-bottom: 20px;
        }
        
        .summary-card h4 {
            font-size: 14px;
            font-weight: 700;
            color: #1b4d3e;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #c8dcc8;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .summary-card h4 i {
            color: #2d6a4f;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
        }
        
        .summary-row.total {
            border-top: 2px dashed #c8dcc8;
            margin-top: 8px;
            padding-top: 12px;
            font-weight: 700;
            font-size: 15px;
        }
        
        .summary-row.total .value {
            color: #2d6a4f;
            font-size: 18px;
            font-weight: 800;
        }
        
        /* STATUS BADGE */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-diproses {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .status-dikirim {
            background: #e0f2fe;
            color: #0284c7;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #059669;
        }
        
        /* FOOTER STATUS */
        .status-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            .detail-body {
                padding: 18px;
            }
            .detail-header {
                padding: 16px 20px;
            }
            .items-table th,
            .items-table td {
                padding: 8px;
            }
            .product-img {
                width: 35px;
                height: 35px;
            }
            .summary-row.total .value {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div class="detail-card">
    <!-- HEADER HIJAU GRADASI -->
    <div class="detail-header">
        <h3><i class="bi bi-receipt"></i> Detail Pesanan</h3>
        <p>Informasi lengkap pesanan customer</p>
        <div class="order-id-badge">
            <i class="bi bi-upc-scan"></i> ORDER #<?= str_pad($order['id_order'], 5, '0', STR_PAD_LEFT) ?>
        </div>
    </div>
    
    <!-- BODY -->
    <div class="detail-body">
        
        <!-- INFO GRID 2 KOLOM -->
        <div class="info-grid">
            <!-- INFORMASI CUSTOMER -->
            <div class="info-card">
                <h4><i class="bi bi-person-circle"></i> Informasi Customer</h4>
                <div class="info-row">
                    <div class="info-label">Nama</div>
                    <div class="info-value">: <strong><?= htmlspecialchars($order['nama']) ?></strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">: <?= htmlspecialchars($order['email']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. HP</div>
                    <div class="info-value">: <?= htmlspecialchars($order['no_hp'] ?? '-') ?></div>
                </div>
            </div>
            
            <!-- ALAMAT PENGIRIMAN -->
            <div class="info-card">
                <h4><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h4>
                <div class="alamat-text"><?= nl2br(htmlspecialchars($order['alamat_pengiriman'] ?? $order['alamat'] ?? '-')) ?></div>
            </div>
        </div>
        
        <!-- TABEL PRODUK -->
        <div class="items-section">
            <h4><i class="bi bi-box-seam"></i> Produk yang Dipesan</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $subtotal_produk = 0;
                    while($item = mysqli_fetch_assoc($items)): 
                        $subtotal_item = $item['subtotal'] ?? ($item['harga'] * $item['jumlah']);
                        $subtotal_produk += $subtotal_item;
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <?php if($item['gambar'] && file_exists("../uploads/" . $item['gambar'])): ?>
                                    <img src="../uploads/<?= $item['gambar'] ?>" class="product-img" onerror="this.src='../uploads/default.png'">
                                <?php else: ?>
                                    <div class="product-img" style="background: #e8f0e8; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-journal-bookmark-fill" style="color: #2d6a4f; font-size: 20px;"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="product-name"><?= htmlspecialchars($item['nama_produk']) ?></span>
                            </div>
                        </td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td style="font-weight: 600; color: #2d6a4f;">Rp <?= number_format($subtotal_item, 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- RINGKASAN PEMBAYARAN -->
        <div class="summary-card">
            <h4><i class="bi bi-calculator"></i> Ringkasan Pembayaran</h4>
            <div class="summary-row">
                <span>Subtotal Produk</span>
                <span>Rp <?= number_format($subtotal_produk, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row">
                <span>Biaya Ongkos Kirim</span>
                <span>Rp <?= number_format($order['ongkir'] ?? 0, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row total">
                <span>TOTAL PEMBAYARAN</span>
                <span class="value">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>
        
        <!-- STATUS PEMBAYARAN & ORDER -->
        <div class="status-footer">
            <span class="status-badge status-paid">
                <i class="bi bi-credit-card"></i> Pembayaran: <?= ucfirst($order['status_pembayaran']) ?>
            </span>
            <span class="status-badge 
                <?php 
                if($order['status_order'] == 'pending') echo 'status-pending';
                elseif($order['status_order'] == 'diproses') echo 'status-diproses';
                elseif($order['status_order'] == 'dikirim') echo 'status-dikirim';
                else echo 'status-selesai';
                ?>">
                <i class="bi bi-box-seam"></i> Status Pesanan: 
                <?php 
                if($order['status_order'] == 'pending') echo 'Menunggu Verifikasi';
                elseif($order['status_order'] == 'diproses') echo 'Sedang Diproses';
                elseif($order['status_order'] == 'dikirim') echo 'Sedang Dikirim';
                else echo 'Selesai';
                ?>
            </span>
        </div>
    </div>
</div>

</body>
</html>