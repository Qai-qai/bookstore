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

// Ambil ID buku dari URL
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_buku == 0) {
    header("Location: buku.php");
    exit();
}

// Ambil data buku yang akan diedit
$buku_query = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
                                       FROM buku b 
                                       LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                       WHERE b.id_buku = $id_buku");

if (mysqli_num_rows($buku_query) == 0) {
    header("Location: buku.php");
    exit();
}

$buku = mysqli_fetch_assoc($buku_query);

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori ASC");

// Proses update buku
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    
    // Bersihkan harga dari format Rupiah
    $harga_clean = preg_replace('/[^0-9]/', '', $_POST['harga']);
    $harga = (int)$harga_clean;
    
    $stok = (int)$_POST['stok'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $id_kategori = !empty($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : NULL;
    
    // Ambil nilai rekomendasi (checkbox)
    $is_rekomendasi = isset($_POST['is_rekomendasi']) ? 1 : 0;
    
    // Validasi
    if (empty($judul)) {
        $error = "Judul buku wajib diisi!";
    } elseif ($harga <= 0) {
        $error = "Harga harus lebih dari 0!";
    } else {
        // Upload gambar baru jika ada
        $gambar = $buku['gambar']; // pakai gambar lama sebagai default
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $filesize = $_FILES['gambar']['size'];
            
            if (!in_array($ext, $allowed)) {
                $error = "Format gambar tidak valid! Gunakan: JPG, JPEG, PNG, GIF, WEBP";
            } elseif ($filesize > 5 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 5MB!";
            } else {
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                
                // Buat folder uploads jika belum ada
                if (!file_exists("../uploads")) {
                    mkdir("../uploads", 0777, true);
                }
                
                $upload_path = "../uploads/" . $new_filename;
                
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                    // Hapus gambar lama jika ada
                    if (!empty($buku['gambar']) && file_exists("../uploads/" . $buku['gambar'])) {
                        unlink("../uploads/" . $buku['gambar']);
                    }
                    $gambar = $new_filename;
                } else {
                    $error = "Gagal mengupload gambar!";
                }
            }
        }
        
        // Hapus gambar jika dicentang
        if (isset($_POST['hapus_gambar']) && $_POST['hapus_gambar'] == '1') {
            if (!empty($buku['gambar']) && file_exists("../uploads/" . $buku['gambar'])) {
                unlink("../uploads/" . $buku['gambar']);
            }
            $gambar = NULL;
        }
        
        if (empty($error)) {
            $query_update = "UPDATE buku SET 
                                judul = '$judul',
                                penulis = " . ($penulis ? "'$penulis'" : "NULL") . ",
                                harga = $harga,
                                stok = $stok,
                                deskripsi = " . ($deskripsi ? "'$deskripsi'" : "NULL") . ",
                                gambar = " . ($gambar ? "'$gambar'" : "NULL") . ",
                                id_kategori = " . ($id_kategori ? "$id_kategori" : "NULL") . ",
                                is_rekomendasi = $is_rekomendasi
                             WHERE id_buku = $id_buku";
            
            if (mysqli_query($koneksi, $query_update)) {
                $success = "Buku berhasil diperbarui!";
                echo "<script>
                        setTimeout(function() {
                            window.location.href = 'buku.php';
                        }, 1500);
                      </script>";
            } else {
                $error = "Gagal memperbarui buku: " . mysqli_error($koneksi);
            }
        }
    }
}

// Fungsi format rupiah
function format_rupiah($angka) {
    return number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - <?= htmlspecialchars($buku['judul']) ?></title>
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
        }

        .content-wrapper {
            padding: 25px 30px;
        }

        /* FORM CONTAINER */
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .form-header {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            border-radius: 15px;
            padding: 20px 25px;
            margin-bottom: 25px;
        }

        .form-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .form-header p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin: 5px 0 0;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1b4d3e;
            margin-bottom: 8px;
        }

        .form-label i {
            margin-right: 6px;
            color: #2d6a4f;
        }

        .form-control, .form-select {
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2d6a4f;
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.1);
        }

        textarea.form-control {
            resize: vertical;
        }

        .image-preview {
            margin-top: 15px;
            display: none;
        }

        .image-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            border: 2px solid #e0ece0;
            padding: 5px;
        }

        .current-image {
            margin-top: 10px;
            padding: 10px;
            background: #e8f0e8;
            border-radius: 12px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34,197,94,0.3);
        }

        .btn-cancel {
            background: #64748b;
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: #475569;
            color: white;
        }

        .alert-custom {
            border-radius: 12px;
            font-size: 13px;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        .required-star {
            color: #ef4444;
            margin-left: 3px;
        }

        .form-text {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 5px;
        }

        /* Kategori Badge */
        .kategori-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .kategori-fiksi {
            background: #dbeafe;
            color: #2563eb;
        }

        .kategori-nonfiksi {
            background: #d1fae5;
            color: #059669;
        }

        .kategori-jurnal {
            background: #fef3c7;
            color: #d97706;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 12px;
            color: #ef4444;
        }

        /* Switch Rekomendasi */
        .rekomendasi-switch {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: linear-gradient(135deg, #e8f0e8, #d4e4d4);
            border-radius: 16px;
            border: 1px solid #95d5b2;
            margin: 20px 0;
        }

        .rekomendasi-switch i {
            font-size: 24px;
            color: #2d6a4f;
        }

        .rekomendasi-switch .switch-text {
            flex: 1;
        }

        .rekomendasi-switch .switch-text strong {
            color: #1b4d3e;
            font-size: 14px;
            display: block;
        }

        .rekomendasi-switch .switch-text span {
            font-size: 11px;
            color: #2d6a4f;
        }

        /* Custom Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: 0.3s;
            border-radius: 28px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #2d6a4f;
        }

        input:checked + .slider:before {
            transform: translateX(24px);
        }

        .input-group-text {
            background: #e8f0e8;
            border: 1px solid #e2e8f0;
            border-radius: 12px 0 0 12px;
        }

        .input-group-text i {
            color: #2d6a4f;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 70px;
            }
            .content-wrapper {
                padding: 15px;
            }
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- INCLUDE SIDEBAR -->
<?php include 'sidebar_admin.php'; ?>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="top-navbar">
        <div class="nav-greeting">
            <h4>📚 RumahImaji, Admin Panel</h4>
            <p>Edit data buku yang sudah ada</p>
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
        <div class="form-container">
            <!-- FORM HEADER -->
            <div class="form-header">
                <h3><i class="bi bi-pencil-fill me-2"></i> Edit Buku</h3>
                <p>Perbarui informasi buku yang dipilih</p>
            </div>

            <!-- ALERT MESSAGES -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-custom">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-custom">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $success ?>
                </div>
            <?php endif; ?>

            <!-- FORM EDIT BUKU -->
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Judul Buku -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-journal-bookmark-fill"></i> Judul Buku
                                <span class="required-star">*</span>
                            </label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" 
                                   value="<?= htmlspecialchars($buku['judul']) ?>" required>
                            <div class="form-text">Judul buku wajib diisi</div>
                        </div>

                        <!-- Penulis -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-person-fill"></i> Penulis
                            </label>
                            <input type="text" name="penulis" class="form-control" placeholder="Masukkan nama penulis"
                                   value="<?= htmlspecialchars($buku['penulis'] ?? '') ?>">
                            <div class="form-text">Opsional, bisa dikosongkan</div>
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-tags-fill"></i> Kategori
                            </label>
                            <select name="id_kategori" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                <?php 
                                // Reset pointer query
                                mysqli_data_seek($kategori_query, 0);
                                while($kategori = mysqli_fetch_assoc($kategori_query)): 
                                    $selected = ($buku['id_kategori'] == $kategori['id_kategori']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $kategori['id_kategori'] ?>" <?= $selected ?>>
                                        <?= htmlspecialchars($kategori['nama_kategori']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="form-text">Pilih kategori buku</div>
                        </div>

                        <div class="row">
                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-currency-rupee"></i> Harga
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-currency-dollar"></i>
                                    </span>
                                    <input type="text" name="harga" class="form-control" id="hargaInput" 
                                           placeholder="Masukkan harga (contoh: 50000)" 
                                           style="border-radius: 0 12px 12px 0;" 
                                           value="<?= format_rupiah($buku['harga']) ?>" required>
                                </div>
                                <div class="form-text">Masukkan angka harga tanpa titik/koma (contoh: 50000)</div>
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-box-seam-fill"></i> Stok
                                </label>
                                <input type="number" name="stok" class="form-control" placeholder="Jumlah stok tersedia"
                                       value="<?= $buku['stok'] ?>">
                                <div class="form-text">Jumlah buku yang tersedia</div>
                            </div>
                        </div>

                        <!-- SWITCH REKOMENDASI -->
                        <div class="rekomendasi-switch">
                            <i class="bi bi-star-fill"></i>
                            <div class="switch-text">
                                <strong>✨ Buku Rekomendasi</strong>
                                <span>Aktifkan jika buku ini layak menjadi rekomendasi utama untuk ditampilkan di halaman user</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="is_rekomendasi" value="1" 
                                    <?= ($buku['is_rekomendasi'] == 1) ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-file-text-fill"></i> Deskripsi
                            </label>
                            <textarea name="deskripsi" class="form-control" rows="5" 
                                      placeholder="Masukkan deskripsi buku..."><?= htmlspecialchars($buku['deskripsi'] ?? '') ?></textarea>
                            <div class="form-text">Deskripsi singkat tentang buku (opsional)</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Upload Gambar Baru -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-image-fill"></i> Ganti Cover Buku
                            </label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" id="gambarInput">
                            <div class="form-text">Format: JPG, JPEG, PNG, GIF, WEBP (Max: 5MB)</div>
                            
                            <!-- Preview Gambar Baru -->
                            <div class="image-preview" id="imagePreview" style="display: none;">
                                <img id="previewImg" src="#" alt="Preview Gambar">
                            </div>
                        </div>

                        <!-- Gambar Saat Ini -->
                        <?php if (!empty($buku['gambar']) && file_exists("../uploads/" . $buku['gambar'])): ?>
                            <div class="current-image">
                                <label class="form-label" style="font-size: 12px;">
                                    <i class="bi bi-image-fill"></i> Cover Saat Ini
                                </label>
                                <img src="../uploads/<?= $buku['gambar'] ?>" alt="Current Cover" style="max-width: 100%; border-radius: 10px; margin-top: 5px;">
                                <div class="mt-2">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="hapus_gambar" value="1">
                                        <i class="bi bi-trash-fill"></i> Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Informasi Tambahan -->
                        <div class="alert alert-light mt-3" style="border-radius: 12px; background: #e8f0e8; border: 1px solid #c8dcc8;">
                            <i class="bi bi-info-circle-fill me-2" style="color: #2d6a4f;"></i>
                            <strong style="font-size: 12px; color: #1b4d3e;">Informasi</strong>
                            <hr style="margin: 8px 0;">
                            <p style="font-size: 11px; color: #1b4d3e; margin: 0;">
                                <i class="bi bi-check-circle-fill me-1" style="color: #22c55e; font-size: 10px;"></i> 
                                ID Buku: #<?= $buku['id_buku'] ?><br>
                                <i class="bi bi-check-circle-fill me-1" style="color: #22c55e; font-size: 10px;"></i> 
                                Ditambahkan: <?= date('d/m/Y H:i', strtotime($buku['created_at'])) ?><br>
                                <i class="bi bi-star-fill me-1" style="color: #d97706; font-size: 10px;"></i> 
                                Status Rekomendasi: 
                                <?php if ($buku['is_rekomendasi'] == 1): ?>
                                    <span class="badge" style="background: #2d6a4f; color: white;">✓ Aktif</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #94a3b8; color: white;">✗ Tidak Aktif</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-3 justify-content-end">
                    <a href="buku.php" class="btn-cancel">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-save-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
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

// Preview Gambar Baru
document.getElementById('gambarInput').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const img = document.getElementById('previewImg');
    
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(event) {
            img.src = event.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(e.target.files[0]);
    } else {
        preview.style.display = 'none';
        img.src = '#';
    }
});

// Format Harga otomatis saat diketik
const hargaInput = document.getElementById('hargaInput');
if (hargaInput) {
    // Simpan nilai asli untuk diproses
    let originalValue = hargaInput.value.replace(/[^0-9]/g, '');
    
    hargaInput.addEventListener('input', function(e) {
        // Hanya izinkan angka
        let value = this.value.replace(/[^0-9]/g, '');
        if (value !== '') {
            // Format dengan titik sebagai pemisah ribuan untuk tampilan
            this.value = new Intl.NumberFormat('id-ID').format(parseInt(value));
        } else {
            this.value = '';
        }
    });
    
    // Set initial value
    if (originalValue) {
        hargaInput.value = new Intl.NumberFormat('id-ID').format(parseInt(originalValue));
    }
}
</script>

</body>
</html>