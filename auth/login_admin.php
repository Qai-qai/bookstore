<?php
session_set_cookie_params(0); // Session hilang saat browser ditutup
session_start();
include "../koneksi.php";

// Cek kalo udah login, redirect ke dashboard
if(isset($_SESSION['admin_login'])){
    header("Location: ../admin/dashboard_admin.php");
    exit;
}

$error = "";

// PROSES LOGIN ADA DI SINI (GAK PAKE FILE LAIN!)
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
    $admin = mysqli_fetch_assoc($query);

    if($admin){
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_login'] = true;
            $_SESSION['id_admin'] = $admin['id_admin'];
            $_SESSION['username'] = $admin['username'];
            
            header("Location: ../admin/dashboard_admin.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin - RumahImaji</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    padding: 20px;
}

.bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('../assets/bookstore-bg.jpg') center center / cover no-repeat;
    z-index: -2;
    filter: blur(3px);
    transform: scale(1);
}

.bg-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(29, 78, 56, 0.75), rgba(45, 106, 79, 0.6));
    z-index: -1;
}

.login-container {
    max-width: 1100px;
    width: 100%;
    position: relative;
    z-index: 10;
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-card {
    display: flex;
    flex-direction: row;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(10px);
    border-radius: 32px;
    overflow: hidden;
    box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.login-branding {
    flex: 1;
    background: linear-gradient(135deg, #1b4d3e, #2d6a4f, #40916c);
    padding: 40px 30px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border-right: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.login-branding::before {
    content: "📚";
    position: absolute;
    font-size: 200px;
    opacity: 0.1;
    bottom: -30px;
    right: -30px;
    transform: rotate(-15deg);
}

.login-branding::after {
    content: "📖";
    position: absolute;
    font-size: 150px;
    opacity: 0.1;
    top: -20px;
    left: -20px;
    transform: rotate(10deg);
}

.logo-wrapper {
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
}

.logo-wrapper i {
    font-size: 80px;
    color: white;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
    transition: transform 0.3s ease;
}

.logo-wrapper i:hover {
    transform: scale(1.05);
}

.login-title {
    font-weight: 800;
    font-size: 1.8rem;
    color: white;
    margin-bottom: 8px;
    position: relative;
    z-index: 2;
}

.login-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.admin-badge {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    color: white;
    padding: 5px 16px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
}

.store-name {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
    margin-top: 10px;
    position: relative;
    z-index: 2;
}

.store-name i {
    color: #95d5b2;
}

.login-form {
    flex: 1.2;
    padding: 40px 35px;
    background: white;
}

.form-header {
    text-align: center;
    margin-bottom: 25px;
}

.form-header h2 {
    font-weight: 700;
    font-size: 1.5rem;
    color: #1b4d3e;
    margin-bottom: 5px;
}

.form-header p {
    color: #2d6a4f;
    font-size: 0.8rem;
    font-weight: 500;
}

.icon-circle {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 20px rgba(45, 106, 79, 0.3);
}

.icon-circle i {
    color: white;
    font-size: 32px;
}

.input-group {
    margin-bottom: 20px;
}

.input-group-text {
    background: #f0f7f0;
    border: 1px solid #c8dcc8;
    border-right: none;
    border-radius: 14px 0 0 14px;
    color: #2d6a4f;
    padding-left: 18px;
    padding-right: 18px;
    font-size: 1rem;
}

.form-control {
    border: 1px solid #c8dcc8;
    border-left: none;
    background: #f0f7f0;
    border-radius: 0 14px 14px 0;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.form-control:focus {
    box-shadow: none;
    background: white;
    border-color: #2d6a4f;
}

.input-group:focus-within .input-group-text {
    background: white;
    border-color: #2d6a4f;
}

.password-toggle-btn {
    background: #f0f7f0;
    border: 1px solid #c8dcc8;
    border-left: none;
    border-radius: 0 14px 14px 0;
    color: #2d6a4f;
    cursor: pointer;
    padding: 0 15px;
    transition: all 0.3s;
}

.password-toggle-btn:hover {
    background: white;
    color: #40916c;
}

.btn-login {
    margin-top: 10px;
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    color: white;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    transition: all 0.3s ease;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(45, 106, 79, 0.4);
    background: linear-gradient(135deg, #40916c, #2d6a4f);
}

.btn-back {
    margin-top: 15px;
    width: 100%;
    padding: 11px;
    border: 2px solid #2d6a4f;
    border-radius: 14px;
    font-weight: 600;
    color: #2d6a4f;
    background: transparent;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}

.btn-back:hover {
    background: #2d6a4f;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(45, 106, 79, 0.25);
}

.alert {
    border-radius: 14px;
    font-size: 0.8rem;
    padding: 10px 15px;
    margin-bottom: 20px;
    border: none;
    background: #fee2e2;
    color: #991b1b;
    display: flex;
    align-items: center;
    gap: 8px;
}

#loginTransition {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    z-index: 9999;
    clip-path: circle(0% at 50% 50%);
    transition: 0.8s cubic-bezier(0.77, 0, 0.18, 1);
}

#loginTransition.active {
    clip-path: circle(150% at 50% 50%);
}

@media (max-width: 768px) {
    .login-card {
        flex-direction: column;
    }
    
    .login-branding {
        border-right: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        padding: 30px 20px;
    }
    
    .login-form {
        padding: 30px 25px;
    }
    
    .login-title {
        font-size: 1.5rem;
    }
    
    .logo-wrapper i {
        font-size: 60px;
    }
}

@media (max-width: 480px) {
    .login-form {
        padding: 25px 20px;
    }
    
    .form-header h2 {
        font-size: 1.3rem;
    }
    
    .icon-circle {
        width: 55px;
        height: 55px;
    }
    
    .icon-circle i {
        font-size: 26px;
    }
    
    .btn-login, .btn-back {
        font-size: 0.9rem;
    }
}

@media (max-width: 768px) {
    input, select, textarea {
        font-size: 16px !important;
    }
}

* {
    -webkit-tap-highlight-color: transparent;
}
</style>
</head>

<body>

<div class="bg"></div>
<div class="bg-overlay"></div>

<div class="login-container">
    <div class="login-card">
        
        <div class="login-branding">
            <div class="logo-wrapper">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <h1 class="login-title">RUMAH IMAJI</h1>
            <p class="login-subtitle">Kelola Toko Buku Digital</p>
            <div class="admin-badge">
                <i class="bi bi-shield-lock-fill"></i> Admin Panel
            </div>
            <div class="store-name">
                <i class="bi bi-trophy-fill"></i> RumahImaji<br>
                <i class="bi bi-star-fill" style="font-size: 0.6rem;"></i> Tempat Baca, Tempat Berimajinasi
            </div>
        </div>
        
        <div class="login-form">
            <div class="icon-circle">
                <i class="bi bi-book-half"></i>
            </div>
            
            <div class="form-header">
                <h2>Login Admin</h2>
                <p>Masuk ke panel administrator RumahImaji</p>
            </div>

            <?php if($error != ""): ?>
                <div class="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Username Admin" required autocomplete="off">
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <button type="button" class="password-toggle-btn" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button type="submit" name="login" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>MASUK KE DASHBOARD
                </button>

                <a href="../index.php" class="btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda Toko
                </a>
            </form>
        </div>
        
    </div>
</div>

<div id="loginTransition"></div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const eyeIcon = togglePassword.querySelector('i');

if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        if (type === 'text') {
            eyeIcon.className = 'bi bi-eye-slash';
            togglePassword.setAttribute('title', 'Sembunyikan password');
        } else {
            eyeIcon.className = 'bi bi-eye';
            togglePassword.setAttribute('title', 'Tampilkan password');
        }
        
        passwordInput.focus();
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const usernameInput = document.querySelector('input[name="username"]');
    if (usernameInput) {
        usernameInput.focus();
    }
});

if ('ontouchstart' in window) {
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            setTimeout(() => {
                window.scrollTo(0, 0);
            }, 100);
        });
    });
}
</script>

</body>
</html>