<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_login'])) {
    echo "<div class='alert alert-danger'>Anda belum login!</div>";
    exit();
}

$id_order = (int)$_GET['id'];
$id_user = $_SESSION['id_user'];

// Ambil data order - pastikan milik user yang login
$query = "SELECT o.*, u.nama as nama_user, u.email as email_user, u.no_hp 
          FROM orders o 
          JOIN user u ON o.id_user = u.id_user 
          WHERE o.id_order = $id_order AND o.id_user = $id_user";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>Order tidak ditemukan!</div>";
    exit();
}

$order = mysqli_fetch_assoc($result);

// Ambil metode pembayaran dari tabel payment (Wajib ambil dari sini, bukan dari orders)
$payment_query = "SELECT metode FROM payment WHERE id_order = $id_order";
$payment_result = mysqli_query($koneksi, $payment_query);
$payment_data = mysqli_fetch_assoc($payment_result);
$metode_pembayaran = $payment_data['metode'] ?? 'Belum dipilih';

// Ambil detail produk
$detail_query = "SELECT d.*, b.judul as judul_buku, b.penulis, b.gambar
                FROM detail_order d 
                JOIN buku b ON d.id_buku = b.id_buku 
                WHERE d.id_order = $id_order";
$detail_result = mysqli_query($koneksi, $detail_query);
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
            box-shadow: 0 4px 12px rgba(45,106,79,0.1);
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
            width: 100px;
            font-weight: 500;
            color: #2d6a4f;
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
        <p>Informasi lengkap pesanan Anda</p>
        <div class="order-id-badge">
            <i class="bi bi-upc-scan"></i> ORDER #<?= str_pad($order['id_order'], 5, '0', STR_PAD_LEFT) ?>
        </div>
    </div>
    
    <!-- BODY -->
    <div class="detail-body">
        
        <!-- INFO GRID 2 KOLOM -->
        <div class="info-grid">
            <!-- INFORMASI PENGIRIMAN -->
            <div class="info-card">
                <h4><i class="bi bi-truck"></i> Informasi Pengiriman</h4>
                <div class="info-row">
                    <div class="info-label">Nama Penerima</div>
                    <div class="info-value">: <strong><?= htmlspecialchars($order['nama_user']) ?></strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. Telepon</div>
                    <div class="info-value">: <?= htmlspecialchars($order['no_hp']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">: <?= nl2br(htmlspecialchars($order['alamat_pengiriman'])) ?></div>
                </div>
            </div>
            
            <!-- INFORMASI ORDER -->
            <div class="info-card">
                <h4><i class="bi bi-receipt"></i> Informasi Order</h4>
                <div class="info-row">
                    <div class="info-label">No. Order</div>
                    <div class="info-value">: <strong>#<?= str_pad($order['id_order'], 5, '0', STR_PAD_LEFT) ?></strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tanggal Order</div>
                    <div class="info-value">: <?= date('d/m/Y H:i', strtotime($order['tanggal_order'])) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Bayar</div>
                    <div class="info-value">: <strong><?= htmlspecialchars($metode_pembayaran) ?></strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Ongkos Kirim</div>
                    <div class="info-value">: Rp <?= number_format($order['ongkir'] ?? 0, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
        
        <!-- TABEL PRODUK -->
        <div class="items-section">
            <h4><i class="bi bi-box-seam"></i> Detail Produk</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Penulis</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    while($item = mysqli_fetch_assoc($detail_result)): 
                        $subtotal = $item['harga'] * $item['jumlah'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <?php if(!empty($item['gambar']) && file_exists("../uploads/" . $item['gambar'])): ?>
                                    <img src="../uploads/<?= $item['gambar'] ?>" class="product-img" onerror="this.src='../uploads/default.png'">
                                <?php else: ?>
                                    <div class="product-img" style="background: #e8f0e8; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-journal-bookmark-fill" style="color: #2d6a4f; font-size: 20px;"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="product-name"><?= htmlspecialchars($item['judul_buku']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($item['penulis']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td style="font-weight: 600; color: #2d6a4f;">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #e8f0e8;">
                        <td colspan="4" style="text-align: right; font-weight: 700;">Grand Total</td>
                        <td style="font-weight: 800; color: #2d6a4f;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- STATUS -->
        <div class="status-footer">
            <?php
            $status_class = '';
            $status_text = '';
            $status_icon = '';
            if($order['status_order'] == 'pending') {
                $status_class = 'status-pending';
                $status_text = 'Menunggu Verifikasi Pembayaran';
                $status_icon = 'bi-clock-history';
            } elseif($order['status_order'] == 'diproses') {
                $status_class = 'status-diproses';
                $status_text = 'Pesanan sedang diproses';
                $status_icon = 'bi-gear';
            } elseif($order['status_order'] == 'dikirim') {
                $status_class = 'status-dikirim';
                $status_text = 'Pesanan sedang dikirim';
                $status_icon = 'bi-truck';
            } else {
                $status_class = 'status-selesai';
                $status_text = 'Pesanan selesai';
                $status_icon = 'bi-check2-all';
            }
            ?>
            <span class="status-badge <?= $status_class ?>">
                <i class="bi <?= $status_icon ?>"></i> Status: <?= $status_text ?>
            </span>
        </div>
    </div>
</div>

</body>
</html>