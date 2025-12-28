<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --accent: #38bdf8;
    --bg-dark: #020617;
    --hover: rgba(56,189,248,0.12);
    --text: #e5e7eb;
    --muted: #94a3b8;
}

body { margin: 0; }

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background:
        linear-gradient(180deg, rgba(2,6,23,0.9), rgba(2,6,23,0.95)),
        url("https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=900&q=60");
    background-size: cover;
    background-position: center;
    box-shadow: 6px 0 24px rgba(0,0,0,0.4);
    font-family: system-ui, sans-serif;
    transition: width 0.3s ease;
    overflow: hidden;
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

.sidebar.collapsed .sidebar-header {
    justify-content: center;
    padding: 0;
}

.toggle-btn {
    cursor: pointer;
    font-size: 18px;
    padding: 10px;
    border-radius: 8px;
}
.toggle-btn:hover { background: rgba(255,255,255,0.1); }

.sidebar-menu a,
.menu-group {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 22px;
    color: var(--text);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.25s ease;
    cursor: pointer;
}

.sidebar-menu a:hover,
.menu-group:hover { background: var(--hover); }

.sidebar-menu a.active,
.menu-group.active {
    background: rgba(56,189,248,0.18);
    border-left: 3px solid var(--accent);
}

.sidebar-menu i { width: 20px; text-align: center; }

.sidebar.collapsed span { display: none; }

/* Submenu */
.menu-group {
    justify-content: space-between;
    text-transform: none;
    font-size: 14px;
    font-weight: normal;
    color: var(--text);
}

.menu-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chevron { transition: transform 0.3s ease; }
.chevron.rotate { transform: rotate(180deg); }

.submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.submenu.open { max-height: 500px; }

.submenu a {
    padding-left: 46px;
    font-size: 13px;
}

/* collapsed behaviour */
.sidebar.collapsed .sidebar-menu a,
.sidebar.collapsed .menu-group {
    justify-content: center;
    padding: 14px 0;
}

.sidebar.collapsed .submenu,
.sidebar.collapsed .chevron {
    display: none;
}

.sidebar.collapsed .sidebar-menu i {
    font-size: 18px;
}

.content {
    margin-left: 260px;
    padding: 24px;
    transition: margin-left 0.3s ease;
}

.sidebar.collapsed ~ .content { margin-left: 80px; }
</style>

<?php $current = basename($_SERVER['PHP_SELF']); ?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <span>🐾 PetShop</span>
        <i class="fa-solid fa-bars toggle-btn" onclick="toggleSidebar()"></i>
    </div>

    <div class="sidebar-menu">

        <a href="admin_dashboard.php" class="<?= $current=='admin_dashboard.php'?'active':'' ?>">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
        </a>

        <div class="menu-group" id="masterMenu" onclick="toggleSubmenu()">
            <div class="menu-left">
                <i class="fa-solid fa-database"></i><span>Master Data</span>
            </div>
            <i class="fa-solid fa-chevron-down chevron" id="chevron"></i>
        </div>

        <div class="submenu" id="submenu">
            <a href="admin_produk_crud.php" class="<?= $current=='admin_produk_crud.php'?'active':'' ?>">
                <i class="fa-solid fa-cube"></i><span>Produk</span>
            </a>
            <a href="admin_pelanggan_crud.php" class="<?= $current=='admin_pelanggan_crud.php'?'active':'' ?>">
                <i class="fa-solid fa-user-group"></i><span>Pelanggan</span>
            </a>
            <a href="admin_transaksi_crud.php" class="<?= $current=='admin_transaksi_crud.php'?'active':'' ?>">
                <i class="fa-solid fa-credit-card"></i><span>Transaksi</span>
            </a>
            <a href="admin_laporan_crud.php" class="<?= $current=='admin_laporan.php'?'active':'' ?>">
                <i class="fa-solid fa-chart-simple"></i><span>Laporan</span>
            </a>
        </div>

        <a href="auth_logout.php" onclick="return confirm('Logout sekarang?')">
            <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
        </a>

    </div>
</div>

<div class="content"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const submenu = document.getElementById('submenu');
    const chevron = document.getElementById('chevron');
    const master = document.getElementById('masterMenu');

    sidebar.classList.toggle('collapsed');

    if (sidebar.classList.contains('collapsed')) {
        submenu.classList.remove('open');
        chevron.classList.remove('rotate');
        master.classList.remove('active');
    }
}

function toggleSubmenu() {
    document.getElementById('submenu').classList.toggle('open');
    document.getElementById('chevron').classList.toggle('rotate');
    document.getElementById('masterMenu').classList.toggle('active');
}

// Buka submenu otomatis jika halaman aktif
document.addEventListener("DOMContentLoaded", () => {
    const currentPage = "<?= $current ?>";
    const submenuLinks = document.querySelectorAll("#submenu a");
    let submenuActive = false;

    submenuLinks.forEach(link => {
        if(link.href.includes(currentPage)){
            link.classList.add("active");
            submenuActive = true;
        }
    });

    if(submenuActive){
        document.getElementById('submenu').classList.add('open');
        document.getElementById('chevron').classList.add('rotate');
        document.getElementById('masterMenu').classList.add('active');
    }
});
</script>
