<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth_admin_login.php");
    exit;
}

include 'config.php';

/* =======================
   PROSES CRUD
======================= */

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = str_replace('.', '', $_POST['harga']); // hapus titik
    $harga = str_replace('Rp', '', $harga); // hapus Rp
    $harga = (int) trim($harga);
    $stok  = (int) $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk (nama,harga,stok) VALUES ('$nama','$harga','$stok')");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Update produk
if (isset($_POST['update'])) {
    $id    = (int) $_POST['id'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = str_replace('.', '', $_POST['harga']); // hapus titik
    $harga = str_replace('Rp', '', $harga);
    $harga = (int) trim($harga);
    $stok  = (int) $_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok' WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Mode edit
$edit = false;
$row  = null;
if (isset($_GET['edit'])) {
    $edit = true;
    $id_edit = (int) $_GET['edit'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id='$id_edit'"));
}

// Ambil semua produk
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Produk | PetShop</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body{font-family:system-ui;background:#f3f4f6;margin:0;}
.content{margin-left:260px;padding:32px;}
form{background:#fff;padding:20px;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.08);margin-bottom:20px;}
form input{padding:10px;margin-bottom:10px;width:100%;border-radius:8px;border:1px solid #ccc;font-size:14px;}
form button{padding:10px 20px;border:none;border-radius:8px;background:#2563eb;color:#fff;cursor:pointer;font-size:14px;}
form button:hover{background:#1d4ed8;}
form a{margin-left:10px;text-decoration:none;color:#ef4444;font-weight:bold;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 10px 24px rgba(0,0,0,.08);}
table th, table td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
table th{background:#f9fafb;}
.action-btn{color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none;font-size:13px;}
.edit-btn{background:#0ea5e9;}
.edit-btn:hover{background:#0284c7;}
.delete-btn{background:#ef4444;}
.delete-btn:hover{background:#dc2626;}
</style>
</head>
<body>

<?php include __DIR__ . '/partials/admin_sidebar.php'; ?>

<div class="content">
    <h2>Manajemen Produk</h2>

    <!-- FORM TAMBAH / EDIT -->
    <form method="POST">
        <input type="hidden" name="id" value="<?= $edit ? $row['id'] : '' ?>">

        <input type="text" name="nama" placeholder="Nama Produk" value="<?= $edit ? htmlspecialchars($row['nama']) : '' ?>" required>

        <input type="text" name="harga" id="harga" placeholder="0" value="<?= $edit ? 'Rp '.number_format($row['harga'],0,',','.') : '' ?>" required>

        <input type="number" name="stok" placeholder="Stok" value="<?= $edit ? $row['stok'] : '' ?>" required>

        <?php if ($edit): ?>
            <button type="submit" name="update"><i class="fa-solid fa-pen"></i> Update</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>"><i class="fa-solid fa-ban"></i> Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah"><i class="fa-solid fa-plus"></i> Tambah</button>
        <?php endif; ?>
    </form>

    <script>
// Input harga otomatis format Rupiah saat mengetik
const hargaInput = document.getElementById('harga');

function formatRupiah(value){
    if(!value) return '';
    value = value.toString().replace(/\D/g,'');
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
}

// Set value awal saat edit
if(hargaInput.value){
    hargaInput.value = formatRupiah(hargaInput.value.replace(/\D/g,''));
}

// Event listener
hargaInput.addEventListener('input', function(){
    let cursorPos = this.selectionStart;
    let originalLength = this.value.length;

    let numeric = this.value.replace(/\D/g,'');
    if(numeric.length>0){
        this.value = formatRupiah(numeric);
    } else {
        this.value = '';
    }

    let newLength = this.value.length;
    this.selectionStart = this.selectionEnd = cursorPos + (newLength - originalLength);
});
    </script>

    <!-- TABEL PRODUK -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama']) ?></td>
            <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
            <td><?= $p['stok'] ?></td>
            <td>
                <a href="?edit=<?= $p['id'] ?>" class="action-btn edit-btn"><i class="fa-solid fa-pen"></i> Edit</a>
                <a href="?hapus=<?= $p['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Hapus produk ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
