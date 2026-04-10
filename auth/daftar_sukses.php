<?php
session_start();

if (!isset($_SESSION['registrasi_berhasil'])) {
    header("Location: register_user.php");
    exit();
}

unset($_SESSION['registrasi_berhasil']);
unset($_SESSION['nama_user']);
unset($_SESSION['email_user']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil - RumahImaji</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #d4e4d4 0%, #2d6a4f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }
        body::before { content: '📚'; position: fixed; bottom: 20px; right: 20px; font-size: 100px; opacity: 0.1; pointer-events: none; }
        body::after { content: '📖'; position: fixed; top: 20px; left: 20px; font-size: 80px; opacity: 0.1; pointer-events: none; }
        .success-card {
            background: white;
            border-radius: 32px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            animation: slideUp 0.6s ease-out;
            position: relative;
            z-index: 10;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 10px 25px rgba(34,197,94,0.3);
        }
        .success-icon i { font-size: 55px; color: white; }
        .success-card h1 { font-size: 28px; font-weight: 800; color: #1b4d3e; margin-bottom: 10px; }
        .success-card p { color: #64748b; font-size: 14px; margin-bottom: 25px; line-height: 1.6; }
        .btn-group { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn-login {
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-login:hover { background: linear-gradient(135deg, #40916c, #2d6a4f); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(45,106,79,0.3); color: white; }
        .btn-home {
            background: white;
            color: #2d6a4f;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid #2d6a4f;
        }
        .btn-home:hover { background: #2d6a4f; color: white; transform: translateY(-2px); }
        @media (max-width: 480px) {
            .success-card { padding: 30px 20px; }
            .success-card h1 { font-size: 24px; }
            .btn-group { flex-direction: column; }
            .btn-login, .btn-home { justify-content: center; }
        }
    </style>
</head>
<body>
<div class="success-card">
    <div class="success-icon"><i class="bi bi-check-lg"></i></div>
    <h1>Pendaftaran Berhasil! 🎉</h1>
    <p>Selamat, akun Anda telah berhasil dibuat di RumahImaji. Silakan login untuk mulai berbelanja!</p>
    
    <div class="btn-group">
        <a href="login_user.php" class="btn-login"><i class="bi bi-box-arrow-in-right"></i> Login Sekarang</a>
        <a href="../index.php" class="btn-home"><i class="bi bi-house-door"></i> Kembali ke Beranda</a>
    </div>
    <p class="mt-4" style="font-size: 12px; color: #94a3b8;"><i class="bi bi-shield-check"></i> Data Anda aman dan terlindungi</p>
</div>
</body>
</html>