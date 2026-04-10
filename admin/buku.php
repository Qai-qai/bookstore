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

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query buku dengan pencarian
if (!empty($search)) {
    $buku_query = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
                                          FROM buku b 
                                          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                          WHERE b.judul LIKE '%$search%' 
                                          OR b.penulis LIKE '%$search%'
                                          OR k.nama_kategori LIKE '%$search%'
                                          ORDER BY b.id_buku DESC 
                                          LIMIT $offset, $limit");
    
    $total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total 
                                           FROM buku b 
                                           LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                           WHERE b.judul LIKE '%$search%' 
                                           OR b.penulis LIKE '%$search%'
                                           OR k.nama_kategori LIKE '%$search%'");
} else {
    $buku_query = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
                                          FROM buku b 
                                          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                          ORDER BY b.id_buku DESC 
                                          LIMIT $offset, $limit");
    
    $total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku");
}

$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Proses Hapus buku - HANYA BISA HAPUS JIKA STOK = 0
if (isset($_POST['delete_id'])) {
    $id_buku = (int)$_POST['delete_id'];
    
    // Cek stok buku sebelum hapus
    $cek_stok = mysqli_query($koneksi, "SELECT stok, judul, gambar FROM buku WHERE id_buku = $id_buku");
    $buku_data = mysqli_fetch_assoc($cek_stok);
    
    if (!$buku_data) {
        echo json_encode(['success' => false, 'message' => 'Buku tidak ditemukan']);
        exit();
    }
    
    // Jika stok masih lebih dari 0, TIDAK BOLEH HAPUS
    if ($buku_data['stok'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Buku dengan stok tersedia tidak dapat dihapus! Stok saat ini: ' . $buku_data['stok']]);
        exit();
    }
    
    // Jika stok = 0, boleh hapus
    // Hapus file gambar jika ada
    if ($buku_data['gambar']) {
        $paths_to_check = [
            "../uploads/" . $buku_data['gambar'],
            "../assets/" . $buku_data['gambar'],
            "../auth/uploads/" . $buku_data['gambar'],
            "uploads/" . $buku_data['gambar'],
            "assets/" . $buku_data['gambar']
        ];
        
        foreach ($paths_to_check as $path) {
            if (file_exists($path)) {
                unlink($path);
                break;
            }
        }
    }
    
    // Hapus dari database
    if (mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = $id_buku")) {
        echo json_encode(['success' => true, 'message' => 'Buku berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus buku']);
    }
    exit();
}

// Fungsi untuk mendapatkan URL gambar yang benar
function getImageUrl($gambar) {
    if (empty($gambar)) {
        return '';
    }
    
    $paths = [
        '../uploads/' . $gambar,
        '../assets/' . $gambar,
        '../assets/uploads/' . $gambar,
        '../auth/uploads/' . $gambar,
        'uploads/' . $gambar,
        'assets/' . $gambar
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }
    
    return '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - RumahImaji</title>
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            padding: 10px 15px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            width: 250px;
            background: rgba(255,255,255,0.9);
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: #95d5b2;
            background: white;
            box-shadow: 0 0 0 3px rgba(149, 213, 178, 0.2);
        }

        .search-box button {
            background: white;
            border: none;
            padding: 0 18px;
            border-radius: 12px;
            color: #2d6a4f;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s;
        }

        .search-box button:hover {
            background: #e8f0e8;
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: 10px 22px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34,197,94,0.3);
            color: white;
        }

        .btn-reset {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0 18px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .book-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(45, 106, 79, 0.15);
        }

        .book-cover {
            height: 220px;
            background: linear-gradient(135deg, #e8f0e8, #d4e4d4);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-cover .no-image {
            text-align: center;
            color: #cbd5e1;
        }

        .book-cover .no-image i {
            font-size: 48px;
            margin-bottom: 10px;
            color: #2d6a4f;
            opacity: 0.5;
        }

        .book-cover .no-image p {
            font-size: 11px;
            margin: 0;
            color: #2d6a4f;
        }

        .book-info {
            padding: 15px;
        }

        .book-title {
            font-size: 14px;
            font-weight: 700;
            color: #1b4d3e;
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-clamp: 2;
            overflow: hidden;
        }

        .book-author {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .book-price {
            font-size: 15px;
            font-weight: 700;
            color: #2d6a4f;
            margin-bottom: 10px;
        }

        .book-stock {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .book-stock span {
            font-weight: 600;
        }

        .book-stock .stock-available {
            color: #22c55e;
        }

        .book-stock .stock-out {
            color: #ef4444;
        }

        .book-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 5px;
        }

        .btn-detail {
            background: #e8f0e8;
            border: none;
            padding: 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            color: #1b4d3e;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-detail:hover {
            background: #2d6a4f;
            color: white;
        }

        .btn-action-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-edit {
            background: #3b82f6;
            color: white;
            padding: 8px 0;
            border-radius: 10px;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex: 1;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 8px 0;
            border-radius: 10px;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex: 1;
        }

        .btn-delete:hover:not(:disabled) {
            background: #dc2626;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            opacity: 0.7;
            transform: none;
        }

        .delete-disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
        }

        .pagination a, .pagination span {
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .pagination a {
            background: white;
            color: #1b4d3e;
            border: 1px solid #e2e8f0;
        }

        .pagination a:hover {
            background: #2d6a4f;
            color: white;
            border-color: #2d6a4f;
        }

        .pagination .active {
            background: #2d6a4f;
            color: white;
            border: 1px solid #2d6a4f;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e1;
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

        @media (max-width: 992px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-actions {
                width: 100%;
                flex-direction: column;
            }
            .search-box {
                width: 100%;
            }
            .search-box input {
                flex: 1;
                width: auto;
            }
            .btn-add {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 70px;
            }
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 15px;
            }
            .content-wrapper {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 RumahImaji, Admin Panel</h4>
            <p>Kelola data buku dengan mudah di sini</p>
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
        
        <div class="page-header">
            <div class="header-title">
                <h2><i class="bi bi-journal-bookmark-fill me-2"></i> Data Buku</h2>
                <p>Kelola semua koleksi buku yang tersedia di RumahImaji</p>
            </div>
            <div class="header-actions">
                <form method="GET" action="" class="search-box">
                    <input type="text" name="search" placeholder="Cari buku..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="buku.php" class="btn-reset"><i class="bi bi-x-lg me-1"></i> Reset</a>
                    <?php endif; ?>
                </form>
                <a href="tambah_buku.php" class="btn-add">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Buku
                </a>
            </div>
        </div>

        <?php if (mysqli_num_rows($buku_query) > 0): ?>
            <div class="books-grid">
                <?php while($buku = mysqli_fetch_assoc($buku_query)): 
                    $gambar_url = getImageUrl($buku['gambar']);
                    $stok_habis = ($buku['stok'] <= 0);
                ?>
                    <div class="book-card" id="book-<?= $buku['id_buku'] ?>">
                        <div class="book-cover">
                            <?php if (!empty($gambar_url)): ?>
                                <img src="<?= $gambar_url ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                    <p>No Cover</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="book-info">
                            <div class="book-title"><?= htmlspecialchars($buku['judul']) ?></div>
                            <div class="book-author">
                                <i class="bi bi-person-fill me-1"></i> <?= htmlspecialchars($buku['penulis'] ?? 'Unknown') ?>
                            </div>
                            <div class="book-price">
                                Rp <?= number_format($buku['harga'], 0, ',', '.') ?>
                            </div>
                            <div class="book-stock">
                                Stok: 
                                <?php if ($stok_habis): ?>
                                    <span class="stock-out"><?= $buku['stok'] ?></span> tersisa (Habis)
                                <?php else: ?>
                                    <span class="stock-available"><?= $buku['stok'] ?></span> tersisa
                                <?php endif; ?>
                            </div>
                            <div class="book-actions">
                                <a href="detail_buku.php?id=<?= $buku['id_buku'] ?>" class="btn-detail">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat Selengkapnya
                                </a>
                                <div class="btn-action-group">
                                    <a href="edit_buku.php?id=<?= $buku['id_buku'] ?>" class="btn-edit">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </a>
                                    <?php if ($stok_habis): ?>
                                        <!-- Stok habis -> Boleh hapus -->
                                        <button type="button" class="btn-delete" onclick="confirmDelete(<?= $buku['id_buku'] ?>, '<?= addslashes($buku['judul']) ?>')">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    <?php else: ?>
                                        <!-- Stok masih ada -> Tidak boleh hapus -->
                                        <button type="button" class="btn-delete" disabled title="Buku dengan stok tersedia tidak dapat dihapus">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">&laquo; Sebelumnya</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">Selanjutnya &raquo;</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox-fill"></i>
                <h5>Belum Ada Buku</h5>
                <p>Silakan tambah buku baru dengan mengklik tombol "Tambah Buku"</p>
            </div>
        <?php endif; ?>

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

function confirmDelete(id, judul) {
    Swal.fire({
        title: 'Hapus Buku?',
        html: `Apakah anda yakin ingin menghapus buku <b>"${judul}"</b>?<br><small class="text-danger">⚠️ Tindakan ini tidak dapat dibatalkan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        background: '#fff',
        color: '#1b4d3e'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                text: 'Sedang memproses',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'delete_id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: data.message || 'Buku berhasil dihapus',
                        icon: 'success',
                        confirmButtonColor: '#2d6a4f',
                        background: '#fff',
                        color: '#1b4d3e',
                        timer: 1500,
                        showConfirmButton: true
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message || 'Buku gagal dihapus',
                        icon: 'error',
                        confirmButtonColor: '#2d6a4f'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan',
                    icon: 'error',
                    confirmButtonColor: '#2d6a4f'
                });
            });
        }
    });
}
</script>

</body>
</html>