<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth_admin_login.php");
    exit;
}

include 'config.php';

/* =========================
   QUERY DASHBOARD
========================= */

$total_produk = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM produk")
)['total'];

$total_pelanggan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM pelanggan")
)['total'];

$total_transaksi = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM transaksi")
)['total'];

$total_pendapatan = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) total 
        FROM transaksi 
        WHERE status='selesai'
    ")
)['total'] ?? 0;

$pendapatan_hari_ini = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) total 
        FROM transaksi 
        WHERE DATE(created_at)=CURDATE()
        AND status='selesai'
    ")
)['total'] ?? 0;

$pendapatan_bulan_ini = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) total 
        FROM transaksi 
        WHERE MONTH(created_at)=MONTH(CURDATE())
        AND YEAR(created_at)=YEAR(CURDATE())
        AND status='selesai'
    ")
)['total'] ?? 0;

$transaksi_terbaru = mysqli_query($conn,"
    SELECT id, pelanggan_id, total, status, created_at
    FROM transaksi
    ORDER BY created_at DESC
    LIMIT 5
");

include __DIR__ . '/partials/admin_sidebar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin | PetShop</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    margin:0;
    background:#f3f4f6;
    font-family:system-ui, sans-serif;
}

/* =========================
   PERBAIKAN DI SINI
========================= */
.content{
    margin-left:240px;
    padding:16px 32px 32px 32px; /* ATAS DIPERKECIL */
}

/* HEADER */
.dashboard-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px; /* DIKECILKAN */
}

.dashboard-header h2{
    margin:0;
    font-size:26px;
    color:#111827;
}

.dashboard-header span{
    font-size:14px;
    color:#6b7280;
}

/* GRID */
.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:24px;
    margin-bottom:36px;
}

/* STAT CARD */
.stat-card{
    background:linear-gradient(135deg,#ffffff,#f9fafb);
    border-radius:20px;
    padding:26px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 18px 40px rgba(0,0,0,.08);
    transition:.3s ease;
}

.stat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 28px 60px rgba(0,0,0,.12);
}

.stat-text .label{
    font-size:14px;
    color:#6b7280;
}

.stat-text .value{
    font-size:34px;
    font-weight:800;
    margin-top:6px;
    color:#111827;
}

.stat-icon{
    width:64px;
    height:64px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:#fff;
}

.bg-blue{background:#2563eb;}
.bg-purple{background:#7c3aed;}
.bg-green{background:#16a34a;}
.bg-sky{background:#0ea5e9;}
.bg-emerald{background:#10b981;}
.bg-amber{background:#f59e0b;}

.box{
    background:#fff;
    border-radius:20px;
    padding:26px;
    box-shadow:0 16px 36px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:14px;
}

table th, table td{
    padding:12px;
    font-size:14px;
    border-bottom:1px solid #e5e7eb;
}

table th{
    background:#f9fafb;
}
</style>
</head>

<body>

<div class="content">

    <!-- HEADER -->
    <div class="dashboard-header">
        <div>
            <h2>Dashboard Admin</h2>
            <span>Ringkasan sistem PetShop</span>
        </div>
        <span><?= date('l, d F Y') ?></span>
    </div>

    <!-- STAT -->
    <div class="dashboard-grid">

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Total Produk</div>
                <div class="value"><?= $total_produk ?></div>
            </div>
            <div class="stat-icon bg-blue"><i class="fa-solid fa-box"></i></div>
        </div>

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Total Pelanggan</div>
                <div class="value"><?= $total_pelanggan ?></div>
            </div>
            <div class="stat-icon bg-purple"><i class="fa-solid fa-users"></i></div>
        </div>

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Total Transaksi</div>
                <div class="value"><?= $total_transaksi ?></div>
            </div>
            <div class="stat-icon bg-green"><i class="fa-solid fa-receipt"></i></div>
        </div>

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Pendapatan Hari Ini</div>
                <div class="value">Rp <?= number_format($pendapatan_hari_ini,0,',','.') ?></div>
            </div>
            <div class="stat-icon bg-sky"><i class="fa-solid fa-calendar-day"></i></div>
        </div>

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Pendapatan Bulan Ini</div>
                <div class="value">Rp <?= number_format($pendapatan_bulan_ini,0,',','.') ?></div>
            </div>
            <div class="stat-icon bg-emerald"><i class="fa-solid fa-chart-line"></i></div>
        </div>

        <div class="stat-card">
            <div class="stat-text">
                <div class="label">Total Pendapatan</div>
                <div class="value">Rp <?= number_format($total_pendapatan,0,',','.') ?></div>
            </div>
            <div class="stat-icon bg-amber"><i class="fa-solid fa-wallet"></i></div>
        </div>

    </div>

    <!-- TRANSAKSI -->
    <div class="box">
        <h3>Transaksi Terbaru</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
            <?php while($t=mysqli_fetch_assoc($transaksi_terbaru)): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= $t['pelanggan_id'] ?></td>
                <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
                <td><?= ucfirst($t['status']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($t['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
