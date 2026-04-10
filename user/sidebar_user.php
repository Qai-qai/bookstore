<?php
// sidebar_user.php - User Sidebar RumahImaji
?>
<style>
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css");

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.sidebar-user {
    width: 260px;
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

.sidebar-user::-webkit-scrollbar {
    width: 4px;
}

.sidebar-user::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.1);
}

.sidebar-user::-webkit-scrollbar-thumb {
    background: #95d5b2;
    border-radius: 4px;
}

.sidebar-user .logo-area {
    padding: 25px 15px 15px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 15px;
    flex-shrink: 0;
}

.sidebar-user .logo-area i {
    font-size: 45px;
    color: #95d5b2;
    margin-bottom: 8px;
}

.sidebar-user .logo-area h2 {
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #95d5b2;
    margin: 0;
}

.sidebar-user .logo-area p {
    font-size: 10px;
    opacity: 0.7;
    margin-top: 4px;
    margin-bottom: 0;
}

.sidebar-user .menu-container {
    flex: 1;
    padding: 0 12px;
}

.sidebar-user .menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    margin-bottom: 8px;
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.sidebar-user .menu-item i {
    font-size: 18px;
    width: 24px;
}

.sidebar-user .menu-item:hover {
    background: rgba(149, 213, 178, 0.2);
    color: white;
    transform: translateX(3px);
}

.sidebar-user .menu-item.active {
    background: rgba(149, 213, 178, 0.25);
    color: #95d5b2;
    border-left: 3px solid #95d5b2;
}

.sidebar-user .clock-area {
    padding: 12px;
    margin: 10px 12px 15px;
    text-align: center;
    background: rgba(0,0,0,0.25);
    border-radius: 10px;
    flex-shrink: 0;
}

.sidebar-user .clock-area .time {
    font-size: 14px;
    font-weight: 700;
    font-family: monospace;
    letter-spacing: 1px;
}

.sidebar-user .clock-area .date {
    font-size: 10px;
    opacity: 0.7;
    margin-top: 3px;
}

.sidebar-user .user-info {
    padding: 10px 12px;
    margin: 0 12px 10px;
    background: rgba(0,0,0,0.3);
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.sidebar-user .user-info .user-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #95d5b2, #52b788);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    color: #1b4d3e;
}

.sidebar-user .user-info .user-detail {
    flex: 1;
}

.sidebar-user .user-info .user-name {
    font-size: 13px;
    font-weight: 600;
    color: #95d5b2;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-user .user-info .user-email {
    font-size: 10px;
    opacity: 0.7;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-user .logout-item {
    margin: 0 12px 20px;
    background: rgba(220,53,69,0.2);
    flex-shrink: 0;
}

.sidebar-user .logout-item:hover {
    background: rgba(220,53,69,0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar-user {
        width: 70px;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar-user.open {
        transform: translateX(0);
    }
    
    .sidebar-user .logo-area h2,
    .sidebar-user .logo-area p,
    .sidebar-user .menu-item span,
    .sidebar-user .clock-area .date,
    .sidebar-user .user-info .user-detail {
        display: none;
    }
    
    .sidebar-user .menu-item {
        justify-content: center;
        padding: 12px;
    }
    
    .sidebar-user .menu-item i {
        font-size: 20px;
        width: auto;
    }
    
    .sidebar-user .clock-area .time {
        font-size: 10px;
    }
    
    .sidebar-user .logo-area i {
        font-size: 28px;
    }
    
    .sidebar-user .logo-area {
        padding: 15px 8px;
    }
    
    .sidebar-user .user-info {
        justify-content: center;
        padding: 8px;
    }
    
    .sidebar-user .user-info .user-avatar {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .sidebar-user .clock-area {
        padding: 6px;
        margin: 5px 8px 10px;
    }
    
    .sidebar-user .logout-item {
        margin: 0 8px 15px;
    }
}

/* Tombol toggle sidebar untuk mobile */
.sidebar-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1001;
    background: #2d6a4f;
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .sidebar-toggle {
        display: block;
    }
}
</style>

<!-- Tombol toggle untuk mobile -->
<button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<div class="sidebar-user" id="sidebarUser">
    <div class="logo-area">
        <i class="bi bi-journal-bookmark-fill"></i>
        <h2>RUMAH IMAJI</h2>
        <p>Member Area</p>
    </div>
    
    <div class="menu-container">
        <a href="dashboard_user.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard_user.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="keranjang_check_out.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'keranjang_check_out.php' ? 'active' : '' ?>">
            <i class="bi bi-cart-fill"></i>
            <span>Keranjang & Checkout</span>
        </a>
        
        <a href="pesanan_saya.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'pesanan_saya.php' ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i>
            <span>Pesanan Saya</span>
        </a>
    </div>
    
    <div class="clock-area">
        <div class="time" id="userClockTime">--:--:--</div>
        <div class="date" id="userClockDate">--</div>
    </div>
    
    <a href="../auth/logout_user.php" class="menu-item logout-item">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</div>

<script>
function updateUserClock() {
    const now = new Date();
    document.getElementById('userClockTime').innerText = 
        now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    document.getElementById('userClockDate').innerText = 
        now.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
}
setInterval(updateUserClock, 1000);
updateUserClock();

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarUser');
    sidebar.classList.toggle('open');
}

// Active menu
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const links = document.querySelectorAll('.sidebar-user .menu-item');
    
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });
});

// Tutup sidebar saat klik di luar (mobile)
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebarUser');
    const toggleBtn = document.getElementById('sidebarToggle');
    
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('open');
        }
    }
});
</script>