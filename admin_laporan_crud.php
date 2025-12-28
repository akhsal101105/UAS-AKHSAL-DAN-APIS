<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth_admin_login.php");
    exit;
}

include 'config.php';

// Ambil tanggal filter
$from_date = $_GET['from'] ?? date('Y-m-01'); // awal bulan
$to_date = $_GET['to'] ?? date('Y-m-d');      // hari ini

// Ambil transaksi sesuai filter
$data_transaksi_res = mysqli_query($conn, "
    SELECT t.id, t.produk_id, t.total, t.status, t.created_at, p.nama AS nama_pelanggan
    FROM transaksi t
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id
    WHERE DATE(t.created_at) BETWEEN '$from_date' AND '$to_date'
    ORDER BY t.created_at ASC
");

// Ambil produk untuk mapping nama dan harga
$produk_list = [];
$produk_res = mysqli_query($conn, "SELECT * FROM produk");
while($pr = mysqli_fetch_assoc($produk_res)){
    $produk_list[$pr['id']] = $pr;
}

// Statistik & data chart
$total_transaksi = 0;
$total_pendapatan = 0;
$total_produk_terjual = 0;

$chart_labels = [];
$chart_pendapatan = [];
$chart_jumlah_transaksi = [];

$transaksi_per_tanggal = [];

while($t = mysqli_fetch_assoc($data_transaksi_res)){
    $total_transaksi++;
    $total_pendapatan += $t['total'];
    $total_produk_terjual += count(explode(',', $t['produk_id']));

    $tgl = date('d M', strtotime($t['created_at']));
    if(!in_array($tgl, $chart_labels)) $chart_labels[] = $tgl;

    if(!isset($transaksi_per_tanggal[$tgl])){
        $transaksi_per_tanggal[$tgl] = ['pendapatan'=>0, 'jumlah'=>0];
    }
    $transaksi_per_tanggal[$tgl]['pendapatan'] += $t['total'];
    $transaksi_per_tanggal[$tgl]['jumlah'] += 1;
}

// Persiapkan data chart
foreach($chart_labels as $lbl){
    $chart_pendapatan[] = $transaksi_per_tanggal[$lbl]['pendapatan'];
    $chart_jumlah_transaksi[] = $transaksi_per_tanggal[$lbl]['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Transaksi | PetShop</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: system-ui, sans-serif; margin:0; background:#f3f4f6; }
.content { margin-left:260px; padding:32px; transition: margin-left 0.3s ease; }
h2 { color:#111827; margin-bottom:16px; }
.stats { display:flex; gap:20px; margin-bottom:32px; flex-wrap:wrap; }
.stat-card { flex:1; background:#fff; padding:20px; border-radius:18px; box-shadow:0 16px 36px rgba(0,0,0,.08); text-align:center; transition: transform 0.2s; }
.stat-card:hover { transform: translateY(-4px); }
.stat-card h3 { margin:0; font-size:22px; color:#111827; }
.stat-card p { margin:8px 0 0 0; color:#6b7280; font-size:14px; }
.box { background:#fff; border-radius:18px; padding:24px; box-shadow:0 16px 36px rgba(0,0,0,.08); margin-bottom:32px; }
table { width:100%; border-collapse:collapse; margin-top:16px; }
table th, table td { padding:12px; border-bottom:1px solid #e5e7eb; font-size:14px; text-align:left; }
table th { background:#f9fafb; color:#374151; }
table tr:hover { background:#f9fafb; }
.badge { padding:6px 12px; border-radius:999px; font-size:12px; font-weight:600; }
.badge.selesai { background:#dcfce7; color:#166534; }
.badge.pending { background:#fef3c7; color:#92400e; }
.badge.batal { background:#fee2e2; color:#991b1b; }
.empty { text-align:center; padding:40px; color:#6b7280; }
.filter { display:flex; gap:12px; margin-bottom:16px; align-items:center; flex-wrap:wrap; }
.filter input { padding:8px 12px; border-radius:8px; border:1px solid #ccc; }
.filter button { padding:8px 14px; border-radius:8px; border:none; background:#2563eb; color:#fff; cursor:pointer; transition: background 0.2s; }
.filter button:hover { background:#1d4ed8; }
</style>
</head>
<body>

<?php include 'partials/admin_sidebar.php'; ?>

<div class="content">
    <h2>Laporan Transaksi</h2>

    <!-- Filter Tanggal -->
    <form method="GET" class="filter">
        <label>Dari: <input type="date" name="from" value="<?= $from_date ?>"></label>
        <label>Sampai: <input type="date" name="to" value="<?= $to_date ?>"></label>
        <button type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>

    <!-- Statistik -->
    <div class="stats">
        <div class="stat-card">
            <h3><?= $total_transaksi ?></h3>
            <p>Total Transaksi</p>
        </div>
        <div class="stat-card">
            <h3>Rp <?= number_format($total_pendapatan,0,',','.') ?></h3>
            <p>Total Pendapatan</p>
        </div>
        <div class="stat-card">
            <h3><?= $total_produk_terjual ?></h3>
            <p>Total Produk Terjual</p>
        </div>
    </div>

    <!-- Grafik -->
    <div class="box">
        <canvas id="chartPendapatan"></canvas>
    </div>

    <!-- Tabel -->
    <div class="box">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
            <?php if(count($chart_labels) == 0): ?>
                <tr>
                    <td colspan="7" class="empty"><i class="fa-solid fa-receipt" style="font-size:24px;"></i><br>Belum ada transaksi</td>
                </tr>
            <?php
            else:
                $no=1;
                mysqli_data_seek($data_transaksi_res,0);
                $data_transaksi_res = mysqli_query($conn, "
                    SELECT t.id, t.produk_id, t.total, t.status, t.created_at, p.nama AS nama_pelanggan
                    FROM transaksi t
                    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id
                    WHERE DATE(t.created_at) BETWEEN '$from_date' AND '$to_date'
                    ORDER BY t.created_at ASC
                ");
                while($t=mysqli_fetch_assoc($data_transaksi_res)):
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>#TRX<?= str_pad($t['id'],5,'0',STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($t['nama_pelanggan'] ?? '-') ?></td>
                    <td>
                        <?php
                        $produk_ids = explode(',', $t['produk_id']);
                        $produk_names = [];
                        foreach($produk_ids as $pid){
                            if(isset($produk_list[$pid])){
                                $produk_names[] = $produk_list[$pid]['nama'] . " (Rp " . number_format($produk_list[$pid]['harga'],0,',','.') . ")";
                            }
                        }
                        echo implode(', ', $produk_names);
                        ?>
                    </td>
                    <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
                    <td><span class="badge <?= $t['status'] ?>"><?= ucfirst($t['status']) ?></span></td>
                    <td><?= date('d M Y H:i', strtotime($t['created_at'])) ?></td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('chartPendapatan').getContext('2d');

// gradient
const gradient = ctx.createLinearGradient(0,0,0,400);
gradient.addColorStop(0,'rgba(37,99,235,0.8)');
gradient.addColorStop(1,'rgba(37,99,235,0.3)');

const chartPendapatan = new Chart(ctx, {
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [
            {
                type: 'bar',
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($chart_pendapatan) ?>,
                backgroundColor: gradient,
                borderColor: 'rgba(37,99,235,1)',
                borderWidth: 1,
                yAxisID: 'y'
            },
            {
                type: 'line',
                label: 'Jumlah Transaksi',
                data: <?= json_encode($chart_jumlah_transaksi) ?>,
                borderColor: '#f97316',
                backgroundColor: '#f97316',
                borderWidth: 2,
                fill: false,
                tension: 0.3,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position:'top' },
            tooltip: {
                callbacks: {
                    label: function(context){
                        if(context.dataset.type === 'bar'){
                            return 'Pendapatan: Rp ' + context.raw.toLocaleString('id-ID');
                        } else {
                            return 'Jumlah Transaksi: ' + context.raw;
                        }
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero:true,
                position:'left',
                title: { display:true, text:'Pendapatan (Rp)' }
            },
            y1: {
                beginAtZero:true,
                position:'right',
                grid: { drawOnChartArea: false },
                title: { display:true, text:'Jumlah Transaksi' }
            }
        }
    }
});
</script>

</body>
</html>
