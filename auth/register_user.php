<?php
include "../koneksi.php";
session_start();

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Email tidak valid!";
        header("Location: register_user.php");
        exit;
    }
    
    // Cek email sudah terdaftar
    $check_email = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: register_user.php");
        exit;
    }
    
    // Validasi nomor HP (maksimal 13 digit)
    if (!empty($no_hp)) {
        $no_hp_clean = preg_replace('/[^0-9]/', '', $no_hp);
        if (strlen($no_hp_clean) > 13) {
            $_SESSION['error'] = "Nomor Handphone maksimal 13 digit!";
            header("Location: register_user.php");
            exit;
        }
    }
    
    // Validasi password
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter!";
        header("Location: register_user.php");
        exit;
    }
    
    if ($password != $confirm_password) {
        $_SESSION['error'] = "Password tidak cocok!";
        header("Location: register_user.php");
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Simpan ke database
    $query = "INSERT INTO user (nama, email, password, alamat, no_hp, created_at) 
              VALUES ('$nama', '$email', '$hashed_password', '$alamat', '$no_hp', NOW())";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['registrasi_berhasil'] = true;
        $_SESSION['nama_user'] = $nama;
        $_SESSION['email_user'] = $email;
        header("Location: daftar_sukses.php");
        exit;
    } else {
        $_SESSION['error'] = "Registrasi gagal: " . mysqli_error($koneksi);
        header("Location: register_user.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Member - RumahImaji</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #d4e4d4 0%, #2d6a4f 60%, #1b4d3e 100%);
            min-height: 100vh;
            padding: 40px 0;
            position: relative;
        }
        body::before { content: '📚'; position: fixed; bottom: 20px; right: 20px; font-size: 120px; opacity: 0.08; pointer-events: none; z-index: 0; }
        body::after { content: '📖'; position: fixed; bottom: 20px; left: 20px; font-size: 100px; opacity: 0.08; pointer-events: none; z-index: 0; }
        .register-container { max-width: 950px; margin: 0 auto; position: relative; z-index: 1; }
        .register-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(5px);
            border-radius: 40px;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid rgba(149, 213, 178, 0.3);
        }
        .register-header {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            color: white;
            padding: 2.2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .register-header::before { content: '📚'; position: absolute; font-size: 140px; opacity: 0.1; right: -25px; top: -25px; transform: rotate(15deg); }
        .register-header::after { content: '⭐'; position: absolute; font-size: 90px; opacity: 0.08; left: -20px; bottom: -20px; }
        .register-title { font-weight: 800; margin-bottom: .6rem; font-size: 32px; position: relative; z-index: 2; }
        .register-header p { font-size: 17px; opacity: 0.95; position: relative; z-index: 2; margin-bottom: 0; }
        .register-body { padding: 2.5rem; }
        .form-label { font-weight: 600; color: #1b4d3e; margin-bottom: .5rem; font-size: 14px; }
        .form-control, .form-select {
            border-radius: 14px;
            padding: .8rem 1.2rem;
            border: 2px solid #c8dcc8;
            transition: .25s;
            font-size: 14px;
            background: #f0f7f0;
            font-family: 'Poppins', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2d6a4f;
            box-shadow: 0 0 0 4px rgba(45,106,79,.15);
            background: white;
        }
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .form-control {
            padding-right: 45px;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #2d6a4f;
            font-size: 1.2rem;
            background: none;
            border: none;
            z-index: 10;
        }
        .toggle-password:hover {
            color: #40916c;
        }
        .btn-submit {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            color: white;
            font-weight: 700;
            padding: 1rem 2rem;
            border-radius: 16px;
            border: none;
            width: 100%;
            font-size: 16px;
            transition: .3s;
            margin-bottom: 12px;
            font-family: 'Poppins', sans-serif;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(45,106,79,.4); }
        .btn-back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 1rem 2rem;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-back-home:hover { background: linear-gradient(135deg, #40916c, #2d6a4f); transform: translateY(-3px); box-shadow: 0 15px 35px rgba(45,106,79,.3); color: white; }
        .button-group { display: flex; flex-direction: column; gap: 12px; margin-top: 25px; }
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .login-link a {
            color: #2d6a4f;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .login-link a:hover {
            text-decoration: underline;
            color: #1b4d3e;
        }
        .info-box {
            background: #f0f7f0;
            border-left: 5px solid #2d6a4f;
            padding: 1rem 1.2rem;
            border-radius: 14px;
            margin-bottom: 1.8rem;
            font-size: 13px;
            color: #1b4d3e;
        }
        .info-box p { margin-bottom: 0; }
        .required::after { content: " *"; color: #dc3545; font-weight: 700; }
        .alert { border-radius: 14px; font-size: 13px; margin-bottom: 20px; padding: 0.8rem 1.2rem; }
        .row.g-4 { --bs-gutter-y: 1.2rem; --bs-gutter-x: 1.2rem; }
        .form-check { margin-bottom: 1.2rem !important; margin-top: 0.5rem !important; }
        .form-check-label { font-size: 13px; }
        small { font-size: 11px; }
        textarea.form-control { resize: vertical; }
        .text-muted { color: #2d6a4f !important; opacity: 0.7; }
        @media (max-width: 768px) {
            .register-body { padding: 1.8rem; }
            .register-title { font-size: 24px; }
            .btn-submit, .btn-back-home { font-size: 14px; padding: 0.8rem; }
            .register-header { padding: 1.5rem; }
            .register-header p { font-size: 14px; }
            .register-container { max-width: 95%; }
        }
    </style>
</head>
<body>

<div class="container register-container">
    <div class="register-card">
        <div class="register-header">
            <h1 class="register-title">📚 Daftar Member Baru</h1>
            <p>RumahImaji - Tempat Baca, Tempat Berimajinasi</p>
        </div>
        
        <div class="register-body">
            
            <div class="info-box">
                <p class="mb-0"><i class="bi bi-info-circle me-2"></i>Bergabunglah menjadi member RumahImaji untuk mendapatkan berbagai keuntungan seperti diskon khusus, poin reward, dan akses pre-order buku terbaru!</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" required placeholder="Masukkan nama lengkap Anda">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label required">Email</label>
                        <input type="email" class="form-control" name="email" required placeholder="contoh: nama@email.com">
                        <small class="text-muted" style="color: #2d6a4f;">Masukkan email yang aktif</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">No. Handphone</label>
                        <input type="tel" class="form-control" name="no_hp" id="no_hp" placeholder="081234567890" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,13)">
                        <small class="text-muted" style="color: #2d6a4f;">Maksimal 13 digit angka</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label required">Password</label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" name="password" id="password" required placeholder="Minimal 6 karakter">
                            <button type="button" class="toggle-password" data-target="password">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label required">Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" name="confirm_password" id="confirm_password" required placeholder="Ketik ulang password">
                            <button type="button" class="toggle-password" data-target="confirm_password">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <div id="passwordMatch" style="font-size: 12px; margin-top: 6px;"></div>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
                    </div>
                </div>

                <div class="form-check mb-4 mt-2">
                    <input class="form-check-input" type="checkbox" required id="agreeTerms" style="width: 17px; height: 17px;">
                    <label class="form-check-label" for="agreeTerms" style="color: #1b4d3e;">
                        Saya menyetujui Syarat & Ketentuan dan Kebijakan Privasi RumahImaji.
                    </label>
                </div>
                
                <div class="button-group">
                    <button type="submit" name="register" class="btn-submit">
                        <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                    </button>
                    
                    <a href="../index.php" class="btn-back-home">
                        <i class="bi bi-house-door me-2"></i>Kembali ke Beranda Toko
                    </a>
                </div>
                
                <div class="login-link">
                    <a href="login_user.php"><i class="bi bi-box-arrow-in-right me-1"></i>Sudah punya akun? Login disini</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Password match checker
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const matchDiv = document.getElementById('passwordMatch');
    
    function checkPasswordMatch() {
        if (passwordInput.value === confirmInput.value && passwordInput.value !== '') {
            matchDiv.innerHTML = '<i class="bi bi-check-circle-fill" style="color: #28a745;"></i> Password cocok';
            matchDiv.style.color = '#28a745';
        } else if (confirmInput.value !== '') {
            matchDiv.innerHTML = '<i class="bi bi-x-circle-fill" style="color: #dc3545;"></i> Password tidak cocok';
            matchDiv.style.color = '#dc3545';
        } else {
            matchDiv.innerHTML = '';
        }
    }
    
    if (confirmInput) {
        confirmInput.addEventListener('input', checkPasswordMatch);
        passwordInput.addEventListener('input', checkPasswordMatch);
    }
    
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        });
    });
    
    // Validasi nomor HP di form sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const noHp = document.getElementById('no_hp');
        if (noHp.value.length > 0) {
            const cleanNumber = noHp.value.replace(/[^0-9]/g, '');
            if (cleanNumber.length > 13) {
                e.preventDefault();
                alert('Nomor Handphone maksimal 13 digit!');
                return false;
            }
        }
    });
</script>
</body>
</html>