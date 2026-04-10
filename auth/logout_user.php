<?php
session_start();

// Proses logout jika ada parameter confirm=yes
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    // Hapus semua session variables
    $_SESSION = array();
    
    // Hapus session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    
    // Hancurkan session
    session_destroy();
    
    // Redirect ke login
    header("Location: login_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout Member - RumahImaji</title>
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
    background: #1a2e25;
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
    background: rgba(29, 78, 56, 0.55);
    z-index: -1;
}

.logout-box {
    width: 100%;
    max-width: 420px;
    background: rgba(255, 255, 255, 0.97);
    backdrop-filter: blur(12px);
    border-radius: 28px;
    padding: 40px 35px;
    text-align: center;
    box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 10;
    border: 1px solid rgba(255, 255, 255, 0.5);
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

.icon-circle {
    width: 75px;
    height: 75px;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: -65px auto 20px;
    box-shadow: 0 12px 25px rgba(45, 106, 79, 0.4);
}

.icon-circle i {
    color: white;
    font-size: 32px;
}

.logout-box h5 {
    font-weight: 800;
    margin-bottom: 15px;
    color: #1b4d3e;
    font-size: 1.6rem;
    font-family: 'Poppins', sans-serif;
}

.logout-box p {
    color: #2d6a4f;
    margin-bottom: 30px;
    font-size: 0.95rem;
    font-weight: 500;
}

.button-group {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-bottom: 20px;
}

.btn-logout {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 0.95rem;
    color: white;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}

.btn-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(45, 106, 79, 0.5);
    background: linear-gradient(135deg, #40916c, #2d6a4f);
}

.btn-cancel {
    flex: 1;
    padding: 12px;
    border: 2px solid #2d6a4f;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.95rem;
    color: #2d6a4f;
    background: transparent;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}

.btn-cancel:hover {
    background: #2d6a4f;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(45, 106, 79, 0.3);
}

.btn-back {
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
    box-shadow: 0 8px 20px rgba(45, 106, 79, 0.3);
}

.book-deco {
    position: fixed;
    bottom: 20px;
    right: 20px;
    font-size: 60px;
    opacity: 0.15;
    z-index: 0;
    pointer-events: none;
    animation: float 6s ease-in-out infinite;
}

.book-deco-left {
    position: fixed;
    bottom: 20px;
    left: 20px;
    font-size: 50px;
    opacity: 0.15;
    z-index: 0;
    pointer-events: none;
    animation: float 5s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

#logoutTransition {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    z-index: 9999;
    clip-path: circle(0% at 50% 50%);
    transition: 0.8s cubic-bezier(0.77, 0, 0.18, 1);
    pointer-events: none;
}

#logoutTransition.active {
    clip-path: circle(150% at 50% 50%);
}

@media (max-width: 480px) {
    .logout-box {
        padding: 35px 25px;
        max-width: 95%;
    }
    
    .icon-circle {
        width: 60px;
        height: 60px;
        margin-top: -55px;
    }
    
    .icon-circle i {
        font-size: 26px;
    }
    
    .logout-box h5 {
        font-size: 1.3rem;
    }
    
    .logout-box p {
        font-size: 0.85rem;
    }
    
    .btn-logout, .btn-cancel {
        padding: 10px;
        font-size: 0.85rem;
    }
    
    .book-deco, .book-deco-left {
        font-size: 40px;
    }
}

@media (max-width: 768px) {
    button, .btn {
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

<div class="book-deco">📚</div>
<div class="book-deco-left">📖</div>

<div class="logout-box">
    <div class="icon-circle">
        <i class="bi bi-box-arrow-right"></i>
    </div>

    <h5>Logout Member</h5>
    <p>Apakah Anda yakin ingin keluar dari akun RumahImaji Anda?</p>

    <div class="button-group">
        <button class="btn-logout" onclick="logoutYes()">
            <i class="bi bi-check-lg"></i> Ya, Logout
        </button>
        <button class="btn-cancel" onclick="logoutNo()">
            <i class="bi bi-x-lg"></i> Batal
        </button>
    </div>
    <a href="javascript:void(0)" onclick="logoutNo()" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<div id="logoutTransition"></div>

<script>
function logoutYes() {
    // Tambahkan animasi transition
    const transition = document.getElementById('logoutTransition');
    transition.classList.add('active');
    
    // Redirect ke halaman yang sama dengan parameter confirm=yes
    setTimeout(() => {
        window.location.href = "?confirm=yes";
    }, 800);
}

function logoutNo() {
    // Kembali ke dashboard member
    window.location.href = "../user/dashboard_user.php";
}

// Jika user menekan tombol ESC, batalkan logout
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        logoutNo();
    }
});

// Focus ke tombol logout saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.querySelector('.btn-logout');
    if (logoutBtn) {
        logoutBtn.focus();
    }
});

// Handle touch devices
if ('ontouchstart' in window) {
    const buttons = document.querySelectorAll('button, .btn');
    buttons.forEach(button => {
        button.addEventListener('focus', function() {
            setTimeout(() => {
                window.scrollTo(0, 0);
            }, 100);
        });
    });
}

// Cegah klik kanan pada tombol
document.querySelectorAll('button, .btn').forEach(elem => {
    elem.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
});
</script>

</body>
</html>