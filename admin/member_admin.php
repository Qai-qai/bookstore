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

// Query member dengan pencarian
if (!empty($search)) {
    $user_query = mysqli_query($koneksi, "SELECT * FROM user 
                                          WHERE nama LIKE '%$search%' 
                                          OR email LIKE '%$search%'
                                          OR no_hp LIKE '%$search%'
                                          ORDER BY id_user DESC 
                                          LIMIT $offset, $limit");
    
    $total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user 
                                           WHERE nama LIKE '%$search%' 
                                           OR email LIKE '%$search%'
                                           OR no_hp LIKE '%$search%'");
} else {
    $user_query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id_user DESC LIMIT $offset, $limit");
    $total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user");
}

$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Proses Hapus member
if (isset($_POST['delete_id'])) {
    $id_user = (int)$_POST['delete_id'];
    
    if (mysqli_query($koneksi, "DELETE FROM user WHERE id_user = $id_user")) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Member - RumahImaji</title>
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
            background: #f0f7f0;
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
        }

        .search-box input:focus {
            border-color: #95d5b2;
            background: white;
            box-shadow: 0 0 0 3px rgba(149, 213, 178, 0.2);
        }

        .search-box button {
            background: white;
            border: none;
            padding: 0 20px;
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

        .btn-reset {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0 20px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            line-height: 40px;
        }

        .btn-reset:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }

        /* TABLE CONTAINER - CARD DIPERKECIL */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 12px 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow-x: auto;
            margin-bottom: 20px;
        }

        .table-custom {
            width: 100%;
            font-size: 13px;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* HEADER GRADASI HIJAU + SUDUT LENGKUNG */
        .table-custom th {
            text-align: center;
            padding: 12px 10px;
            background: linear-gradient(135deg, #2d6a4f 0%, #40916c 50%, #1b4d3e 100%);
            color: white;
            font-weight: 600;
        }

        /* SUDUT LENGKUNG HEADER */
        .table-custom tr th:first-child {
            border-top-left-radius: 12px;
        }

        .table-custom tr th:last-child {
            border-top-right-radius: 12px;
        }

        .table-custom td {
            padding: 10px 10px;
            border-bottom: 1px solid #e0ece0;
            color: #1b4d3e;
            vertical-align: middle;
            text-align: left;
        }

        /* KOLOM NO dan AKSI di tengah */
        .table-custom td:first-child {
            text-align: center;
        }

        .table-custom td:last-child {
            text-align: center;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-2px);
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

        /* ============================================ */
        /* SWEETALERT POPUP - LENGKUNG + BACKGROUND HIJAU */
        /* ============================================ */
        .swal2-popup {
            border-radius: 24px !important;
            background: linear-gradient(135deg, #e8f0e8, #d4e4d4) !important;
            padding: 20px !important;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }

        .swal2-title {
            color: #1b4d3e !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            font-size: 22px !important;
        }

        .swal2-html-container {
            color: #2d6a4f !important;
            font-family: 'Poppins', sans-serif !important;
            font-size: 14px !important;
        }

        .swal2-confirm {
            background: #ef4444 !important;
            border-radius: 50px !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            padding: 10px 28px !important;
            border: none !important;
        }

        .swal2-cancel {
            background: #e2e8f0 !important;
            color: #1b4d3e !important;
            border-radius: 50px !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            padding: 10px 28px !important;
            border: none !important;
        }

        .swal2-confirm:hover {
            background: #dc2626 !important;
            transform: scale(1.02);
        }

        .swal2-cancel:hover {
            background: #cbd5e1 !important;
            transform: scale(1.02);
        }

        .swal2-icon.swal2-warning {
            border-color: #f5e6d3 !important;
            color: #f5e6d3 !important;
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
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            .content-wrapper {
                padding: 15px;
            }
            .table-container {
                padding: 15px;
            }
            .table-custom {
                font-size: 11px;
            }
            .table-custom th, .table-custom td {
                padding: 10px 8px;
            }
            .top-navbar {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 Member Management - RumahImaji</h4>
            <p>Kelola data member yang terdaftar</p>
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
                <h2><i class="bi bi-people-fill me-2"></i> Data Member</h2>
                <p>Kelola semua member yang terdaftar di RumahImaji</p>
            </div>
            <div class="header-actions">
                <form method="GET" action="" class="search-box">
                    <input type="text" name="search" placeholder="Cari member..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="member_admin.php" class="btn-reset"><i class="bi bi-x-lg me-1"></i> Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <?php if (mysqli_num_rows($user_query) > 0): ?>
            <div class="table-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Tgl Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = $offset + 1;
                        while($user = mysqli_fetch_assoc($user_query)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($user['nama']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['no_hp'] ?? '-') ?></td>
                            <td><?= htmlspecialchars(substr($user['alamat'] ?? '-', 0, 40)) . (strlen($user['alamat'] ?? '') > 40 ? '...' : '') ?></td>
                            <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <button type="button" class="btn-delete" onclick="confirmDelete(<?= $user['id_user'] ?>, '<?= addslashes($user['nama']) ?>')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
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
                <h5>Belum Ada Member</h5>
                <p>Belum ada member yang terdaftar di RumahImaji</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateNavClock() {
    const now = new Date();
    document.getElementById('navTime').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('navDate').innerText = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}
setInterval(updateNavClock, 1000);
updateNavClock();

// FUNGSI HAPUS - TIDAK DIUBAH (TETAP JALAN)
function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Hapus Member?',
        html: `Apakah anda yakin ingin menghapus member <b>"${nama}"</b>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#2d6a4f',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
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
                        text: 'Member berhasil dihapus',
                        icon: 'success',
                        confirmButtonColor: '#2d6a4f',
                        timer: 1500,
                        showConfirmButton: true
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Member gagal dihapus',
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