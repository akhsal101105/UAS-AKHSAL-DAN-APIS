<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth_admin_login.php"); 
    exit;
}
include 'config.php';

/* ===============================
   PROSES CRUD
================================ */

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

// Hapus transaksi
if ($action == 'hapus' && $id) {
    mysqli_query($conn, "DELETE FROM transaksi WHERE id='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Edit / detail
$edit = false;
$transaksi = null;
if (in_array($action, ['edit', 'detail']) && $id) {
    $edit = ($action == 'edit');
    $transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transaksi WHERE id='$id'"));
    if ($transaksi) $produk_array = explode(',', $transaksi['produk_id']);
}

// PROSES FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pelanggan_id = $_POST['pelanggan_id'];
    $produk_id = $_POST['produk_id'];
    $qty = $_POST['qty'];
    $status = $_POST['status'];
    $tgl_transaksi = $_POST['tgl_transaksi'] ?? date('Y-m-d');

    $total = 0;
    foreach ($produk_id as $i => $pid) {
        $harga = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM produk WHERE id='$pid'"))['harga'] ?? 0;
        $total += $harga * intval($qty[$i]);
    }

    $produk_csv = implode(',', $produk_id);

    if (isset($_POST['tambah'])) {
        mysqli_query($conn, "INSERT INTO transaksi(pelanggan_id, produk_id, total, status, created_at) VALUES('$pelanggan_id','$produk_csv','$total','$status','$tgl_transaksi')");
    } elseif (isset($_POST['update']) && $id) {
        mysqli_query($conn, "UPDATE transaksi SET pelanggan_id='$pelanggan_id', produk_id='$produk_csv', total='$total', status='$status', created_at='$tgl_transaksi' WHERE id='$id'");
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Filter tanggal (GET)
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = '';
if ($tgl_awal && $tgl_akhir) {
    $where = "WHERE DATE(t.created_at) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

// Ambil data transaksi sesuai filter
$data = mysqli_query($conn, "
    SELECT t.id, t.total, t.status, t.created_at, p.nama AS nama_pelanggan, t.produk_id
    FROM transaksi t
    LEFT JOIN pelanggan p ON t.pelanggan_id=p.id
    $where
    ORDER BY t.created_at DESC
");

// Ambil pelanggan & produk
$pelanggan_list = [];
$pelanggan_list_result = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama ASC");
while ($pl = mysqli_fetch_assoc($pelanggan_list_result)) $pelanggan_list[] = $pl;

$produk_list = [];
$produk_list_result = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama ASC");
while ($pr = mysqli_fetch_assoc($produk_list_result)) $produk_list[] = $pr;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Transaksi | PetShop</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body { margin:0; font-family:system-ui; background:#f3f4f6; }
.content { margin-left:260px; padding:32px; }
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-header h2 { margin:0; font-size:26px; color:#111827; }
.page-header span { font-size:14px; color:#6b7280; }
.box { background:#fff; border-radius:18px; padding:24px; box-shadow:0 16px 36px rgba(0,0,0,.08); }
table { width:100%; border-collapse:collapse; margin-top:16px; font-size:14px; }
table th, table td { padding:12px 14px; border-bottom:1px solid #e5e7eb; text-align:left; }
table th { background:#f9fafb; color:#374151; font-weight:600; }
table tr:hover { background:#f1f5f9; }
.badge { padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600; display:inline-block; }
.badge.selesai { background:#dcfce7; color:#166534; }
.badge.pending { background:#fef3c7; color:#92400e; }
.badge.batal { background:#fee2e2; color:#991b1b; }
.action-btn { padding:5px 10px; border-radius:6px; text-decoration:none; color:#fff; font-size:13px; display:inline-flex; align-items:center; gap:4px; }
.btn-detail { background:#0ea5e9; } .btn-detail:hover { background:#0284c7; }
.btn-hapus { background:#ef4444; } .btn-hapus:hover { background:#dc2626; }
.btn-add { padding:10px 18px; background:#2563eb; color:#fff; border-radius:12px; text-decoration:none; font-size:14px; display:flex; align-items:center; gap:8px; box-shadow:0 10px 24px rgba(37,99,235,.25); }
.btn-add:hover { background:#1d4ed8; }
form { background:#fff; padding:24px; border-radius:12px; box-shadow:0 10px 24px rgba(0,0,0,.08); margin-bottom:20px; }
form label { font-weight:600; margin-top:10px; display:block; }
form input, form select { padding:10px; margin-top:6px; margin-bottom:12px; width:100%; border-radius:8px; border:1px solid #ccc; font-size:14px; }
form button.submitBtn { padding:10px 20px; border:none; border-radius:8px; background:#2563eb; color:#fff; cursor:pointer; font-size:14px; margin-right:10px; }
form button.submitBtn:hover { background:#1d4ed8; }
form a.cancelBtn { padding:10px 20px; text-decoration:none; border-radius:8px; background:#ef4444; color:#fff; font-weight:bold; }
form a.cancelBtn:hover { background:#dc2626; }
.empty { text-align:center; padding:40px; color:#6b7280; }

/* Produk item */
.produkItem { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
.produkItem select { flex:1; }
.produkItem input.qtyInput { width:60px; }
.produkItem button { width:32px; height:32px; border:none; border-radius:6px; cursor:pointer; font-size:16px; color:#fff; display:flex; justify-content:center; align-items:center; }
.produkItem button.removeProduk { background:#ef4444; }
.produkItem button.removeProduk:hover { background:#dc2626; }
.produkItem button.addProduk { background:#10b981; }
.produkItem button.addProduk:hover { background:#059669; }
#total { font-weight:bold; background:#f9fafb; }
</style>
</head>
<body>

<?php include 'partials/admin_sidebar.php'; ?>

<div class="content">
    <div class="page-header">
        <div>
            <h2>Manajemen Transaksi</h2>
            <span>CRUD All-in-One</span>
        </div>
        <a href="?action=tambah" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Transaksi</a>
    </div>

    <!-- FILTER TANGGAL -->
    <form method="GET" style="margin-bottom:16px; display:flex; gap:12px; align-items:center;">
        <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal) ?>" required>
        <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir) ?>" required>
        <button type="submit" class="submitBtn">Filter</button>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="cancelBtn">Reset</a>
    </form>

    <?php if (in_array($action, ['tambah', 'edit'])): ?>
    <form method="POST" id="transaksiForm">
        <label>Pelanggan</label>
        <select name="pelanggan_id" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php foreach ($pelanggan_list as $p): ?>
                <option value="<?= $p['id'] ?>" <?= ($transaksi && $transaksi['pelanggan_id'] == $p['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Produk</label>
        <div id="produkContainer">
            <div class="produkItem">
                <select name="produk_id[]" class="produkSelect" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($produk_list as $pr): ?>
                        <option value="<?= $pr['id'] ?>" data-harga="<?= $pr['harga'] ?>" <?= ($transaksi && in_array($pr['id'], $produk_array ?? [])) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pr['nama']) ?> (Rp <?= number_format($pr['harga'],0,',','.') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="qty[]" value="1" min="1" class="qtyInput">
                <button type="button" class="removeProduk"><i class="fa-solid fa-minus"></i></button>
                <button type="button" class="addProduk"><i class="fa-solid fa-plus"></i></button>
            </div>
        </div>

        <label>Tanggal Transaksi</label>
        <input type="date" name="tgl_transaksi" value="<?= $transaksi['created_at'] ?? date('Y-m-d') ?>" required>

        <label>Total</label>
        <input type="text" name="total" id="total" placeholder="0" readonly>

        <label>Status</label>
        <select name="status" required>
            <?php foreach (['pending','selesai','batal'] as $s): ?>
                <option value="<?= $s ?>" <?= ($transaksi && $transaksi['status'] == $s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <?php if ($action=='edit'): ?>
            <button type="submit" name="update" class="submitBtn"><i class="fa-solid fa-pen"></i> Update</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="cancelBtn"><i class="fa-solid fa-ban"></i> Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="submitBtn"><i class="fa-solid fa-plus"></i> Tambah</button>
        <?php endif; ?>
    </form>
    <?php endif; ?>

<script>
function attachRemoveEvent(){
    document.querySelectorAll('.removeProduk').forEach(btn=>{
        btn.onclick = function(){
            if(document.querySelectorAll('.produkItem').length > 1){
                this.parentElement.remove();
                hitungTotal();
            }
        };
    });
}

function attachAddEvent() {
    document.querySelectorAll('.addProduk').forEach(btn=>{
        btn.onclick = function(){
            let container = document.getElementById('produkContainer');
            let newItem = this.parentElement.cloneNode(true);
            newItem.querySelector('select').value = '';
            newItem.querySelector('.qtyInput').value = 1;
            container.appendChild(newItem);
            attachRemoveEvent();
            attachAddEvent();
            hitungTotal();
        };
    });
}

function hitungTotal(){
    let total = 0;
    document.querySelectorAll('.produkItem').forEach(item=>{
        let select = item.querySelector('.produkSelect');
        let qty = parseInt(item.querySelector('.qtyInput').value) || 0;
        let harga = parseInt(select.selectedOptions[0]?.dataset?.harga) || 0;
        total += harga * qty;
    });
    document.getElementById('total').value = new Intl.NumberFormat('id-ID', { style:'currency', currency:'IDR' }).format(total);
}

attachRemoveEvent();
attachAddEvent();
document.getElementById('produkContainer').addEventListener('change', hitungTotal);
document.getElementById('produkContainer').addEventListener('input', hitungTotal);
window.addEventListener('load', hitungTotal);
</script>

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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($data) == 0): ?>
            <tr>
                <td colspan="8" class="empty"><i class="fa-solid fa-receipt" style="font-size:24px;"></i><br>Belum ada transaksi</td>
            </tr>
        <?php else: $no=1; while($t=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>#TRX<?= str_pad($t['id'],5,'0',STR_PAD_LEFT) ?></td>
                <td><?= $t['nama_pelanggan'] ?? '-' ?></td>
                <td>
                    <?php
                    $produk_ids = explode(',', $t['produk_id']);
                    $produk_names = [];
                    foreach ($produk_ids as $pid) {
                        $pr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama FROM produk WHERE id='$pid'"));
                        if ($pr) $produk_names[] = $pr['nama'];
                    }
                    echo implode(', ', $produk_names);
                    ?>
                </td>
                <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
                <td><span class="badge <?= $t['status'] ?>"><?= ucfirst($t['status']) ?></span></td>
                <td><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                <td>
                    <a href="?action=detail&id=<?= $t['id'] ?>" class="action-btn btn-detail"><i class="fa-solid fa-eye"></i></a>
                    <a href="?action=edit&id=<?= $t['id'] ?>" class="action-btn btn-detail"><i class="fa-solid fa-pen"></i></a>
                    <a href="?action=hapus&id=<?= $t['id'] ?>" class="action-btn btn-hapus"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>
</div>
</body>
</html>
