<?php $current = basename($_SERVER['PHP_SELF']); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --accent: #38bdf8;
    --hover: rgba(56,189,248,0.12);
    --text: #e5e7eb;
}

body { margin: 0; }

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    /* Background image dengan overlay tipis supaya lebih jelas */
    background:
        linear-gradient(180deg, rgba(2,6,23,0.5), rgba(2,6,23,0.3)),
        url("https://images.unsplash.com/photo-1592194996308-7b43878e84a6?auto=format&fit=crop&w=900&q=60");
    background-size: cover;
    background-position: center;
    font-family: system-ui, sans-serif;
    transition: width 0.3s ease;
    overflow: hidden;
    filter: brightness(1.1) contrast(1.1);
}

.sidebar.collapsed { width: 80px; }

.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    color: white;
    font-weight: 600;
    height: 64px;
    box-sizing: border-box;
}

.toggle-btn {
    cursor: pointer;
    font-size: 18px;
    padding: 10px;
    border-radius: 8px;
}
.toggle-btn:hover { background: rgba(255,255,255,0.1); }

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 22px;
    color: var(--text);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.25s ease;
}

.sidebar-menu a:hover { background: var(--hover); }

.sidebar-menu a.active { 
    background: rgba(56,189,248,0.18);
    border-left: 3px solid var(--accent);
}

.sidebar-menu i { width: 20px; text-align: center; }

.sidebar.collapsed span { display: none; }

.content {
    margin-left: 260px;
    padding: 24px;
    transition: margin-left 0.3s ease;
}

.sidebar.collapsed ~ .content { margin-left: 80px; }
</style>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <span>🐾 PetShop</span>
        <i class="fa-solid fa-bars toggle-btn" onclick="toggleSidebar()"></i>
    </div>

    <div class="sidebar-menu">
        <a href="user_dashboard.php" class="<?= $current=='user_dashboard.php'?'active':'' ?>">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
        </a>

        <a href="user_produk_view.php" class="<?= $current=='user_produk_view.php'?'active':'' ?>">
            <i class="fa-solid fa-cube"></i><span>Lihat Produk</span>
        </a>

        <!-- Menu Pelanggan -->
        <a href="user_pelanggan_view.php" class="<?= $current=='user_pelanggan_view.php'?'active':'' ?>">
            <i class="fa-solid fa-user"></i><span>Pelanggan</span>
        </a>

        <a href="user_transaksi_view.php" class="<?= $current=='user_transaksi_view.php'?'active':'' ?>">
            <i class="fa-solid fa-credit-card"></i><span>Pesanan</span>
        </a>

        <a href="auth_logout.php" onclick="return confirm('Logout sekarang?')">
            <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
        </a>
    </div>
</div>

<div class="content"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
}

// Aktifkan menu yang sedang dibuka
document.addEventListener("DOMContentLoaded", () => {
    const currentPage = "<?= $current ?>";
    const links = document.querySelectorAll(".sidebar-menu a");
    links.forEach(link => {
        if(link.href.includes(currentPage)){
            link.classList.add("active");
        }
    });
});
</script>
