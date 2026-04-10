<?php
session_start();
require_once 'koneksi.php';

// Ambil parameter kategori dari URL
$kategori_terpilih = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// Pagination untuk kategori
$limit_kategori = 10;
$page_kategori = isset($_GET['page_kategori']) ? (int)$_GET['page_kategori'] : 1;
$offset_kategori = ($page_kategori - 1) * $limit_kategori;

// Ambil data buku rekomendasi (LIMIT 15 untuk tampil 3 baris x 5 kolom)
$query2 = "SELECT b.*, k.nama_kategori FROM buku b 
           LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
           WHERE b.is_rekomendasi = 1 LIMIT 15";
$result2 = mysqli_query($koneksi, $query2);
$buku_rekomendasi = [];
while($row = mysqli_fetch_assoc($result2)) {
    $buku_rekomendasi[] = $row;
}

// Ambil semua kategori untuk ditampilkan
$query3 = "SELECT * FROM kategori";
$result3 = mysqli_query($koneksi, $query3);
$kategori = [];
while($row = mysqli_fetch_assoc($result3)) {
    $kategori[] = $row;
}

// Ambil nama kategori yang dipilih
$nama_kategori_terpilih = '';
foreach($kategori as $kat) {
    if($kat['id_kategori'] == $kategori_terpilih) {
        $nama_kategori_terpilih = $kat['nama_kategori'];
        break;
    }
}

// Ambil buku berdasarkan kategori yang dipilih (DENGAN PAGINATION)
$buku_per_kategori = [];
$total_buku_kategori = 0;
$total_pages_kategori = 0;

if($kategori_terpilih > 0) {
    $query_total = "SELECT COUNT(*) as total FROM buku WHERE id_kategori = $kategori_terpilih";
    $result_total = mysqli_query($koneksi, $query_total);
    $total_buku_kategori = mysqli_fetch_assoc($result_total)['total'];
    $total_pages_kategori = ceil($total_buku_kategori / $limit_kategori);
    
    $query_buku_kategori = "SELECT b.*, k.nama_kategori FROM buku b 
                            LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                            WHERE b.id_kategori = $kategori_terpilih 
                            ORDER BY b.id_buku DESC
                            LIMIT $offset_kategori, $limit_kategori";
    $result_buku_kategori = mysqli_query($koneksi, $query_buku_kategori);
    while($row = mysqli_fetch_assoc($result_buku_kategori)) {
        $buku_per_kategori[] = $row;
    }
}

// Ambil jumlah cart (jika user login)
$cartTotal = 0;
if(isset($_SESSION['user_id'])) {
    $query4 = "SELECT SUM(jumlah) as total FROM cart WHERE id_user = '" . $_SESSION['user_id'] . "' AND status = 'aktif'";
    $result4 = mysqli_query($koneksi, $query4);
    $cartData = mysqli_fetch_assoc($result4);
    $cartTotal = $cartData['total'] ?? 0;
}

// Ambil nama user jika login
$userName = $_SESSION['nama'] ?? '';
$userEmail = $_SESSION['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RumahImaji - Toko Buku Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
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

        /* NAVBAR */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left {
            display: flex;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: #2d6a4f;
            text-decoration: none;
            transition: all 0.3s;
        }

        .logo:hover {
            color: #1b4d3e;
        }

        .logo span {
            color: #40916c;
        }

        .nav-center {
            display: flex;
            gap: 2.5rem;
            align-items: center;
            margin-left: 4rem;
        }

        .nav-center a {
            text-decoration: none;
            color: #2d4a3e;
            font-weight: 500;
            transition: color 0.3s;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .nav-center a:hover {
            color: #2d6a4f;
        }

        .nav-right {
            display: flex;
            gap: 1.5rem;
            align-items: center;
            margin-left: auto;
            padding-left: 2rem;
        }

        .search-form {
            display: flex;
            background: #e8f0e8;
            border-radius: 50px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .search-form:focus-within {
            box-shadow: 0 0 0 2px rgba(45,106,79,0.2);
        }

        .search-form input {
            padding: 0.6rem 1rem;
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.85rem;
            width: 180px;
            font-family: 'Poppins', sans-serif;
        }

        .search-form button {
            background: #2d6a4f;
            border: none;
            padding: 0 1rem;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-form button:hover {
            background: #1b4d3e;
        }

        .btn-register {
            background: #2d6a4f;
            color: white !important;
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.9rem;
            display: inline-block;
        }

        .btn-register:hover {
            background: #1b4d3e;
            transform: translateY(-2px);
            color: white !important;
        }

        .dropdown-login {
            position: relative;
            display: inline-block;
        }

        .btn-login-dropdown {
            background: #2d6a4f;
            color: white !important;
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            cursor: pointer;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-login-dropdown:hover {
            background: #1b4d3e;
            transform: translateY(-2px);
        }

        .dropdown-login-content {
            position: absolute;
            top: 45px;
            right: 0;
            background: white;
            min-width: 160px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 100;
        }

        .dropdown-login:hover .dropdown-login-content {
            opacity: 1;
            visibility: visible;
        }

        .dropdown-login-content a {
            display: block;
            padding: 10px 20px;
            color: #2d4a3e;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .dropdown-login-content a:hover {
            background: #e8f0e8;
            color: #2d6a4f;
        }

        .dropdown-login-content a:first-child {
            border-radius: 12px 12px 0 0;
        }

        .dropdown-login-content a:last-child {
            border-radius: 0 0 12px 12px;
        }

        .profile-dropdown {
            position: relative;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .avatar:hover {
            transform: scale(1.05);
        }
        
        .dropdown-menu-profile {
            position: absolute;
            top: 50px;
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
            color: #2d4a3e;
            font-size: 14px;
        }
        
        .dropdown-header .user-email {
            font-size: 12px;
            color: #64748b;
        }
        
        .dropdown-item-custom {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #2d4a3e;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }
        
        .dropdown-item-custom:hover {
            background: #f0f7f0;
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

        /* HERO CAROUSEL */
        .hero-carousel {
            width: 100%;
            height: 550px;
            position: relative;
            margin-bottom: 50px;
        }

        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .slide-content h1 {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInUp 0.8s ease;
        }

        .slide-content p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .swiper-button-next, .swiper-button-prev {
            color: #95d5b2;
            background: rgba(0,0,0,0.3);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: rgba(0,0,0,0.5);
            color: #52b788;
        }

        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 18px;
        }

        .swiper-pagination-bullet {
            background: white;
            opacity: 0.7;
        }

        .swiper-pagination-bullet-active {
            background: #95d5b2;
            opacity: 1;
        }

        /* CONTAINER */
        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5%;
        }

        /* REKOMENDASI SECTION */
        .rekomendasi-section {
            text-align: center;
            margin-bottom: 50px;
            scroll-margin-top: 80px;
        }

        .rekomendasi-section h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2d4a3e;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .rekomendasi-section h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #95d5b2;
        }

        .rekomendasi-desc {
            color: #40916c;
            margin-bottom: 30px;
            font-size: 14px;
        }

        /* Buku Grid */
        .buku-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .buku-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .buku-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .buku-image {
            height: 180px;
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 42px;
            overflow: hidden;
        }

        .buku-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .buku-info {
            padding: 12px;
        }

        .buku-judul {
            font-size: 13px;
            font-weight: 700;
            color: #2d4a3e;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .buku-penulis {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .buku-harga {
            font-size: 14px;
            font-weight: 700;
            color: #2d6a4f;
        }

        .btn-lihat-semua {
            text-align: center;
            margin-top: 20px;
        }

        .btn-lihat-semua a {
            background: #2d6a4f;
            color: white;
            padding: 12px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-lihat-semua a:hover {
            background: #1b4d3e;
            transform: translateY(-2px);
        }

        /* Kategori Section */
        .kategori-section {
            text-align: center;
            margin-bottom: 50px;
            scroll-margin-top: 80px;
        }

        .kategori-section h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2d4a3e;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .kategori-section h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #95d5b2;
        }

        .kategori-desc {
            color: #40916c;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 900px;
            margin: 0 auto;
        }

        .kategori-item {
            background: white;
            padding: 25px 15px;
            text-align: center;
            border-radius: 16px;
            transition: all 0.3s;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-decoration: none;
            display: block;
        }

        .kategori-item:hover {
            background: #2d6a4f;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .kategori-item i {
            font-size: 40px;
            margin-bottom: 12px;
            display: block;
            color: #95d5b2;
            transition: all 0.3s;
        }

        .kategori-item:hover i {
            color: white;
            transform: scale(1.05);
        }

        .kategori-item span {
            font-size: 16px;
            font-weight: 600;
            color: #2d4a3e;
            transition: all 0.3s;
        }

        .kategori-item:hover span {
            color: white;
        }

        /* HASIL KATEGORI */
        .hasil-kategori {
            margin: 30px 0 50px 0;
            padding: 20px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            scroll-margin-top: 80px;
        }

        .hasil-kategori-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0ece0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .hasil-kategori-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hasil-kategori-title i {
            font-size: 28px;
            color: #95d5b2;
            background: #e8f0e8;
            padding: 12px;
            border-radius: 50%;
        }

        .hasil-kategori-title h3 {
            font-size: 22px;
            font-weight: 700;
            color: #2d4a3e;
            margin: 0;
        }

        .hasil-kategori-title .total-buku {
            font-size: 13px;
            color: #40916c;
            background: #e8f0e8;
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: 10px;
        }

        .back-home-btn {
            background: #e8f0e8;
            color: #2d6a4f;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-home-btn:hover {
            background: #2d6a4f;
            color: white;
        }

        .empty-kategori {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-kategori i {
            font-size: 64px;
            color: #c8dcc8;
            margin-bottom: 20px;
        }

        .empty-kategori h4 {
            font-size: 20px;
            color: #2d4a3e;
            margin-bottom: 10px;
        }

        .empty-kategori p {
            color: #40916c;
            margin-bottom: 20px;
        }

        .empty-kategori a {
            background: #2d6a4f;
            color: white;
            padding: 10px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-block;
        }

        .empty-kategori a:hover {
            background: #1b4d3e;
        }

        /* Pagination */
        .pagination-kategori {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
        }

        .pagination-kategori a, .pagination-kategori span {
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .pagination-kategori a {
            background: white;
            color: #2d4a3e;
            border: 1px solid #e2e8f0;
        }

        .pagination-kategori a:hover {
            background: #2d6a4f;
            color: white;
            border-color: #2d6a4f;
        }

        .pagination-kategori .active {
            background: #2d6a4f;
            color: white;
            border: 1px solid #2d6a4f;
        }

        .pagination-kategori .disabled {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        /* FOOTER */
        .footer {
            background: #1b3d2f;
            color: #c8dcc8;
            padding: 50px 5% 25px;
            margin-top: 50px;
            scroll-margin-top: 20px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 60px;
            margin-bottom: 35px;
        }

        .footer-section h4 {
            color: #95d5b2;
            font-size: 18px;
            margin-bottom: 18px;
            font-weight: 600;
            position: relative;
            display: inline-block;
        }

        .footer-section h4:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: #95d5b2;
        }

        .footer-section p {
            font-size: 13px;
            line-height: 1.8;
            color: #b8d0b8;
            margin-bottom: 12px;
        }

        .contact-info p {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .contact-info i {
            font-size: 16px;
            width: 20px;
            color: #95d5b2;
        }

        .copyright {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 12px;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 1100px) {
            .buku-grid { grid-template-columns: repeat(4, 1fr); }
            .nav-center { gap: 1.5rem; margin-left: 2rem; }
            .nav-right { gap: 1rem; padding-left: 1rem; }
        }

        @media (max-width: 900px) {
            .nav-container { 
                flex-direction: column; 
                gap: 15px;
            }
            .nav-center { 
                margin-left: 0;
                justify-content: center;
            }
            .nav-right { 
                margin-left: 0;
                justify-content: center;
                padding-left: 0;
            }
            .buku-grid { grid-template-columns: repeat(3, 1fr); }
            .kategori-grid { 
                grid-template-columns: repeat(2, 1fr);
                max-width: 600px;
            }
            .hero-carousel { height: 400px; }
            .slide-content h1 { font-size: 32px; }
            .hasil-kategori-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .footer-container {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }
            .footer-section h4:after {
                left: 50%;
                transform: translateX(-50%);
            }
            .contact-info p {
                justify-content: center;
            }
        }

        @media (max-width: 600px) {
            .buku-grid { grid-template-columns: repeat(2, 1fr); }
            .kategori-grid { 
                grid-template-columns: 1fr;
                max-width: 280px;
            }
            .hero-carousel { height: 300px; }
            .slide-content h1 { font-size: 24px; }
            .slide-content p { font-size: 14px; }
            .nav-center { flex-wrap: wrap; gap: 1rem; }
            .nav-right { flex-wrap: wrap; gap: 0.8rem; }
            .search-form input { width: 140px; }
            .pagination-kategori a, .pagination-kategori span {
                padding: 6px 12px;
                font-size: 12px;
            }
            .hasil-kategori {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-left">
            <a href="index.php" class="logo">Rumah<span>Imaji</span></a>
        </div>
        
        <div class="nav-center">
            <a href="index.php" class="nav-link-home">Beranda</a>
            <a href="#rekomendasi" class="nav-link-scroll">Rekomendasi</a>
            <a href="#kategori" class="nav-link-scroll">Kategori</a>
            <a href="#footer" class="nav-link-scroll">Kontak</a>
        </div>
        
        <div class="nav-right">
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="avatar">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                    <div class="dropdown-menu-profile">
                        <div class="dropdown-header">
                            <div class="user-name"><?= htmlspecialchars($userName) ?></div>
                            <div class="user-email"><?= htmlspecialchars($userEmail) ?></div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="user/profile_user.php" class="dropdown-item-custom">
                            <i class="bi bi-person-circle"></i> Profil Saya
                        </a>
                        <a href="user/keranjang_check_out.php" class="dropdown-item-custom">
                            <i class="bi bi-cart-fill"></i> Keranjang 
                            <?php if($cartTotal > 0): ?>
                                <span style="background:#2d6a4f; color:white; padding:2px 8px; border-radius:20px; margin-left:auto;"><?= $cartTotal ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="auth/logout_user.php" class="dropdown-item-custom logout-item">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="auth/register_user.php" class="btn-register">Registrasi</a>
                <div class="dropdown-login">
                    <span class="btn-login-dropdown">Login <i class="bi bi-chevron-down"></i></span>
                    <div class="dropdown-login-content">
                        <a href="auth/login_user.php"><i class="bi bi-person me-2"></i> Login User</a>
                        <a href="auth/login_admin.php"><i class="bi bi-shield-lock-fill me-2"></i> Login Admin</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- HERO CAROUSEL SLIDER -->
<div class="hero-carousel">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide" style="background-image: url('https://i.pinimg.com/1200x/67/47/19/674719f1a6386a484853eaaf01ab2153.jpg'); background-size: cover; background-position: center;">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Selamat Datang di RumahImaji</h1>
                        <p>Temukan ribuan koleksi buku terbaik dari berbagai genre</p>
                    </div>
                </div>
            </div>
            <div class="swiper-slide" style="background-image: url('https://i.pinimg.com/1200x/8d/00/fc/8d00fc17f0178162845195e7b5ea34a0.jpg'); background-size: cover; background-position: center;">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Baca, Belajar, Tumbuh</h1>
                        <p>Dapatkan inspirasi baru dari setiap halaman buku</p>
                    </div>
                </div>
            </div>
            <div class="swiper-slide" style="background-image: url('https://i.pinimg.com/736x/bb/7c/d2/bb7cd26cd91578563338ea66a821af1b.jpg'); background-size: cover; background-position: center;">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Koleksi buku habis?</h1>
                        <p>Baca di RumahImaji, hati senang, pikiran berprestasi</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<div class="container-custom">
    
    <!-- REKOMENDASI SECTION -->
    <div id="rekomendasi" class="rekomendasi-section">
        <h2>Rekomendasi</h2>
        <p class="rekomendasi-desc">Buku pilihan terbaik untuk Anda</p>
        
        <?php if(count($buku_rekomendasi) > 0): ?>
        <div class="buku-grid">
            <?php foreach($buku_rekomendasi as $buku): ?>
            <div class="buku-card" onclick="window.location.href='user/detail_buku_user.php?id=<?= $buku['id_buku'] ?>'">
                <div class="buku-image">
                    <?php if(!empty($buku['gambar']) && file_exists('uploads/' . $buku['gambar'])): ?>
                        <img src="uploads/<?= $buku['gambar'] ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                    <?php else: ?>
                        <i class="bi bi-journal-bookmark-fill"></i>
                    <?php endif; ?>
                </div>
                <div class="buku-info">
                    <div class="buku-judul"><?= htmlspecialchars(substr($buku['judul'], 0, 25)) ?></div>
                    <div class="buku-penulis"><?= htmlspecialchars($buku['penulis'] ?? 'Unknown') ?></div>
                    <div class="buku-harga">Rp <?= number_format($buku['harga'], 0, ',', '.') ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="btn-lihat-semua">
            <a href="user/dashboard_user.php?rekomendasi=1">Lihat Selengkapnya →</a>
        </div>
        <?php else: ?>
            <p style="text-align:center; color:#40916c;">Belum ada buku rekomendasi.</p>
        <?php endif; ?>
    </div>

    <!-- KATEGORI SECTION (hanya tampil jika tidak ada kategori yang dipilih) -->
    <?php if($kategori_terpilih == 0): ?>
    <div id="kategori" class="kategori-section">
        <h2>Kategori Buku</h2>
        <p class="kategori-desc">Temukan buku berdasarkan kategori</p>
        <div class="kategori-grid">
            <?php foreach($kategori as $kat): ?>
            <a href="?kategori=<?= $kat['id_kategori'] ?>" class="kategori-item" id="kategori-<?= $kat['id_kategori'] ?>">
                <i class="bi bi-book-half"></i>
                <span><?= htmlspecialchars($kat['nama_kategori']) ?></span>
            </a>
            <?php endforeach; ?>
            
            <?php if(count($kategori) < 3): ?>
                <?php for($i = count($kategori); $i < 3; $i++): ?>
                <div class="kategori-item" onclick="window.location.href='user/dashboard_user.php'">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span>Lihat Semua</span>
                </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- HASIL BUKU BERDASARKAN KATEGORI -->
    <?php if($kategori_terpilih > 0): ?>
    <div id="hasil-kategori" class="hasil-kategori">
        <div class="hasil-kategori-header">
            <div class="hasil-kategori-title">
                <i class="bi bi-book-half"></i>
                <div>
                    <h3>Kategori: <?= htmlspecialchars($nama_kategori_terpilih) ?></h3>
                </div>
                <span class="total-buku"><?= $total_buku_kategori ?> buku</span>
            </div>
            <a href="index.php" class="back-home-btn">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
        
        <?php if(count($buku_per_kategori) > 0): ?>
            <div class="buku-grid">
                <?php foreach($buku_per_kategori as $buku): ?>
                <div class="buku-card" onclick="window.location.href='user/detail_buku_user.php?id=<?= $buku['id_buku'] ?>'">
                    <div class="buku-image">
                        <?php if(!empty($buku['gambar']) && file_exists('uploads/' . $buku['gambar'])): ?>
                            <img src="uploads/<?= $buku['gambar'] ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                        <?php else: ?>
                            <i class="bi bi-journal-bookmark-fill"></i>
                        <?php endif; ?>
                    </div>
                    <div class="buku-info">
                        <div class="buku-judul"><?= htmlspecialchars(substr($buku['judul'], 0, 25)) ?></div>
                        <div class="buku-penulis"><?= htmlspecialchars($buku['penulis'] ?? 'Unknown') ?></div>
                        <div class="buku-harga">Rp <?= number_format($buku['harga'], 0, ',', '.') ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if($total_pages_kategori > 1): ?>
            <div class="pagination-kategori">
                <?php if($page_kategori > 1): ?>
                    <a href="?kategori=<?= $kategori_terpilih ?>&page_kategori=<?= $page_kategori - 1 ?>#hasil-kategori">&laquo; Sebelumnya</a>
                <?php else: ?>
                    <span class="disabled">&laquo; Sebelumnya</span>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages_kategori; $i++): ?>
                    <?php if($i == $page_kategori): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?kategori=<?= $kategori_terpilih ?>&page_kategori=<?= $i ?>#hasil-kategori"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if($page_kategori < $total_pages_kategori): ?>
                    <a href="?kategori=<?= $kategori_terpilih ?>&page_kategori=<?= $page_kategori + 1 ?>#hasil-kategori">Selanjutnya &raquo;</a>
                <?php else: ?>
                    <span class="disabled">Selanjutnya &raquo;</span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="empty-kategori">
                <i class="bi bi-emoji-frown"></i>
                <h4>Belum Ada Buku</h4>
                <p>Maaf, untuk kategori <strong><?= htmlspecialchars($nama_kategori_terpilih) ?></strong> belum tersedia buku.</p>
                <a href="index.php">Kembali ke Beranda</a>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<!-- FOOTER -->
<footer class="footer" id="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h4>📚 RumahImaji</h4>
            <p>RumahImaji hadir sebagai ruang nyaman bagi para pecinta buku dari berbagai kalangan. Lebih dari sekadar toko buku online, RumahImaji adalah gerbang menuju dunia imajinasi, pengetahuan, dan inspirasi tanpa batas.
                Dengan koleksi ribuan buku berkualitas dari berbagai genre RumahImaji berkomitmen untuk menjadi mitra terpercaya dalam perjalanan intelektual Anda.</p>
        </div>
        
        <div class="footer-section">
            <h4>Kontak Kami</h4>
            <div class="contact-info">
                <p><i class="bi bi-geo-alt-fill"></i> Jl. Nusantara Raya No.9, Jakarta Pusat</p>
                <p><i class="bi bi-telephone-fill"></i> +62 857 1218 4143</p>
                <p><i class="bi bi-envelope-fill"></i> RumahImaji@gmail.com</p>
                <p><i class="bi bi-clock-fill"></i> Senin - Jumat, 07.30 - 19.30 WIB</p>
                <p><i class="bi bi-clock-fill"></i> Sabtu - Minggu, 07.30 - 20.00 WIB</p>
            </div>
        </div>
    </div>
    
    <div class="copyright">
        &copy; 2024 RumahImaji. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
// Initialize Swiper Carousel
const swiper = new Swiper('.heroSwiper', {
    loop: true,
    autoplay: {
        delay: 4000,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    effect: 'fade',
    fadeEffect: {
        crossFade: true
    }
});

// Smooth scroll untuk semua anchor link
document.querySelectorAll('.nav-link-scroll, a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        
        // Skip jika href hanya '#' atau kosong
        if (!href || href === '#' || href === 'index.php') {
            return;
        }
        
        // Cek apakah ini anchor link (dimulai dengan #)
        if (href.startsWith('#')) {
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offset = 80; // Offset untuk navbar sticky
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - offset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        }
    });
});

// Handle untuk link Beranda (reset ke halaman utama tanpa filter)
const homeLink = document.querySelector('.nav-link-home');
if (homeLink) {
    homeLink.addEventListener('click', function(e) {
        // Jika sedang di halaman dengan parameter kategori
        if (window.location.search.includes('kategori')) {
            e.preventDefault();
            window.location.href = 'index.php';
        }
    });
}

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

// Scroll ke hasil kategori jika ada parameter kategori di URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const kategoriParam = urlParams.get('kategori');
    
    if (kategoriParam && kategoriParam !== '0') {
        const hasilKategori = document.getElementById('hasil-kategori');
        if (hasilKategori) {
            setTimeout(() => {
                const offset = 80;
                const elementPosition = hasilKategori.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - offset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }, 300);
        }
    }
});
</script>

</body>
</html>