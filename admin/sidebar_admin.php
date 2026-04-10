<style>
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css");

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #1b4d3e, #2d6a4f, #40916c);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    color: #fff;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 20px rgba(0,0,0,0.2);
    z-index: 1000;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.1);
}

.sidebar::-webkit-scrollbar-thumb {
    background: #95d5b2;
    border-radius: 4px;
}

.sidebar .logo-area {
    padding: 25px 15px 15px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 15px;
    flex-shrink: 0;
}

.sidebar .logo-area i {
    font-size: 45px;
    color: #95d5b2;
    margin-bottom: 8px;
}

.sidebar .logo-area h2 {
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #95d5b2;
    margin: 0;
}

.sidebar .logo-area p {
    font-size: 10px;
    opacity: 0.7;
    margin-top: 4px;
    margin-bottom: 0;
}

.sidebar .menu-container {
    flex: 1;
    padding: 0 12px;
}

.sidebar .menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    margin-bottom: 6px;
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.sidebar .menu-item i {
    font-size: 18px;
    width: 24px;
}

.sidebar .menu-item:hover {
    background: rgba(149, 213, 178, 0.2);
    color: white;
    transform: translateX(3px);
}

.sidebar .menu-item.active {
    background: rgba(149, 213, 178, 0.25);
    color: #95d5b2;
    border-left: 3px solid #95d5b2;
}

.sidebar .clock-area {
    padding: 12px;
    margin: 10px 12px 15px;
    text-align: center;
    background: rgba(0,0,0,0.25);
    border-radius: 10px;
    flex-shrink: 0;
}

.sidebar .clock-area .time {
    font-size: 16px;
    font-weight: 700;
    font-family: monospace;
    letter-spacing: 1px;
}

.sidebar .clock-area .date {
    font-size: 10px;
    opacity: 0.7;
    margin-top: 3px;
}

.sidebar .logout-item {
    margin: 0 12px 20px;
    background: rgba(220,53,69,0.2);
    flex-shrink: 0;
}

.sidebar .logout-item:hover {
    background: rgba(220,53,69,0.4);
}

@media (max-width: 768px) {
    .sidebar {
        width: 70px;
    }
    
    .sidebar .logo-area h2,
    .sidebar .logo-area p,
    .sidebar .menu-item span,
    .sidebar .clock-area .date {
        display: none;
    }
    
    .sidebar .menu-item {
        justify-content: center;
        padding: 12px;
    }
    
    .sidebar .menu-item i {
        font-size: 20px;
        width: auto;
    }
    
    .sidebar .clock-area .time {
        font-size: 11px;
    }
    
    .sidebar .logo-area i {
        font-size: 28px;
    }
    
    .sidebar .logo-area {
        padding: 15px 8px;
    }
    
    .sidebar .clock-area {
        padding: 8px;
        margin: 8px 8px 12px;
    }
    
    .sidebar .logout-item {
        margin: 0 8px 15px;
    }
}
</style>

<div class="sidebar">
    <div class="logo-area">
        <i class="bi bi-journal-bookmark-fill"></i>
        <h2>RUMAH IMAJI</h2>
        <p>Admin Panel</p>
    </div>
    
    <div class="menu-container">
        <!-- PERBAIKAN HREF: dashboard_admin.php -->
        <a href="dashboard_admin.php" class="menu-item dashboard">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        
        <!-- PERBAIKAN HREF: buku.php -->
        <a href="buku.php" class="menu-item buku">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Data Buku</span>
        </a>
        
        <!-- PERBAIKAN HREF: member_admin.php -->
        <a href="member_admin.php" class="menu-item user">
            <i class="bi bi-people-fill"></i>
            <span>Member</span>
        </a>
        
        <!-- PERBAIKAN HREF: orders.php -->
        <a href="pesanan_admin.php" class="menu-item orders">
            <i class="bi bi-cart-fill"></i>
            <span>Pesanan</span>
        </a>
    </div>
    
    <div class="clock-area">
        <div class="time" id="clockTime">--:--:--</div>
        <div class="date" id="clockDate">--</div>
    </div>
    
    <!-- PERBAIKAN HREF: logout_admin.php -->
    <a href="../auth/logout_admin.php" class="menu-item logout-item">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</div>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById('clockTime').innerText = 
        now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    document.getElementById('clockDate').innerText = 
        now.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
}
setInterval(updateClock, 1000);
updateClock();

// Active menu - perbaikan biar detect member_admin.php
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const links = document.querySelectorAll('.sidebar .menu-item');
    
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
        // Buat member_admin.php tetap aktif
        if (currentPage === 'member_admin.php' && href === 'member_admin.php') {
            link.classList.add('active');
        }
        // Buat user.php (kalo masih ada) tetap kena
        if (currentPage === 'user.php' && href === 'member_admin.php') {
            link.classList.add('active');
        }
    });
});
</script>