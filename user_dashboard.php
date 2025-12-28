<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: auth_user_login.php");
    exit;
}

include 'partials/user_sidebar.php';

// username optional (kalau ada)
$username = $_SESSION['username'] ?? 'User';
?>

<style>
.dashboard {
    padding: 24px;
    font-family: system-ui, sans-serif;
}

.dashboard-header h2 {
    font-size: 26px;
    color: #0f172a;
}

.dashboard-header span {
    color: #38bdf8;
}

/* WELCOME */
.welcome-card {
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #020617;
    padding: 28px;
    border-radius: 18px;
    box-shadow: 0 20px 40px rgba(0,0,0,.15);
    margin-bottom: 28px;
    animation: fadeUp .6s ease;
}

.welcome-card h3 {
    font-size: 22px;
    margin-bottom: 6px;
}

.welcome-card p {
    font-size: 14px;
    opacity: .9;
}

/* GRID */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: #ffffff;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 12px 30px rgba(0,0,0,.08);
    transition: .3s;
    animation: fadeUp .7s ease;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 22px 45px rgba(0,0,0,.12);
}

.card i {
    font-size: 28px;
    color: #38bdf8;
    margin-bottom: 14px;
}

.card h4 {
    margin: 0;
    font-size: 16px;
    color: #0f172a;
}

.card p {
    font-size: 13px;
    color: #64748b;
    margin-top: 6px;
}

/* ANIMATION */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: none; }
}
</style>

<div class="content">
    <div class="dashboard">

        <!-- HEADER -->
        <div class="dashboard-header">
            <h2>Dashboard <span>User</span></h2>
        </div>

        <!-- WELCOME -->
        <div class="welcome-card">
            <h3>👋 Selamat Datang, <?= htmlspecialchars($username) ?></h3>
            <p>Kelola aktivitas petshop dengan cepat dan mudah.</p>
        </div>

        <!-- MENU -->
        <div class="dashboard-grid">

            <div class="card" onclick="location.href='user_produk_view.php'">
                <i class="fa-solid fa-cube"></i>
                <h4>Lihat Produk</h4>
                <p>Jelajahi produk petshop yang tersedia</p>
            </div>

            <div class="card" onclick="location.href='user_pelanggan_view.php'">
                <i class="fa-solid fa-user"></i>
                <h4>Data Pelanggan</h4>
                <p>Isi data pelanggan untuk transaksi</p>
            </div>

            <div class="card" onclick="location.href='user_transaksi_view.php'">
                <i class="fa-solid fa-credit-card"></i>
                <h4>Pesanan</h4>
                <p>Buat dan kelola pesanan</p>
            </div>

            <div class="card" onclick="location.href='auth_logout.php'">
                <i class="fa-solid fa-right-from-bracket"></i>
                <h4>Logout</h4>
                <p>Keluar dari sistem dengan aman</p>
            </div>

        </div>

    </div>
</div>
