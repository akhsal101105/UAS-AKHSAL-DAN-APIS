<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: auth_user_login.php");
    exit;
}

include 'config.php';

/* ======================
   PROSES TAMBAH TRANSAKSI
====================== */
if (isset($_POST['pesan'])) {
    $pelanggan_id = (int) $_POST['pelanggan_id'];
    $produk_id    = (int) $_POST['produk_id'];
    $jumlah       = (int) $_POST['jumlah'];
    $keterangan   = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Ambil harga produk (VALIDASI SERVER)
    $produk = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT harga FROM produk WHERE id='$produk_id'")
    );

    if (!$produk) {
        die("Produk tidak ditemukan");
    }

    $total = $produk['harga'] * $jumlah;

    mysqli_query($conn, "
        INSERT INTO transaksi 
        (pelanggan_id, produk_id, total, created_at, status, admin_id, keterangan)
        VALUES 
        ('$pelanggan_id','$produk_id','$total',NOW(),'pending',NULL,'$keterangan')
    ");

    header("Location: user_transaksi_view.php?success=1");
    exit;
}

/* ======================
   DATA UNTUK FORM
====================== */
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama ASC");
$produk    = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama ASC");

include __DIR__ . '/partials/user_sidebar.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.content { margin-left:260px; padding:32px; font-family:system-ui; }
h2 { margin-bottom:20px; color:#111827; }

form {
    background:#fff;
    padding:24px;
    border-radius:14px;
    box-shadow:0 10px 24px rgba(0,0,0,.08);
    max-width:600px;
}

.form-group { margin-bottom:18px; }
.form-group label {
    font-size:14px;
    color:#374151;
    margin-bottom:6px;
    display:block;
}

.form-group input,
.form-group select,
.form-group textarea {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
}

textarea { resize:none; min-height:80px; }

.total-box {
    background:#f1f5f9;
    padding:14px;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    color:#0f172a;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

button {
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    font-size:14px;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    gap:8px;
}
button:hover { background:#1d4ed8; }

.success {
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:8px;
    margin-bottom:16px;
}
</style>

<div class="content">
    <h2>Buat Pesanan</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">
            <i class="fa-solid fa-check"></i>
            Pesanan berhasil dikirim, menunggu konfirmasi admin.
        </div>
    <?php endif; ?>

    <form method="POST" id="formTransaksi">

        <!-- PELANGGAN -->
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <select name="pelanggan_id" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php while($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= $p['id']; ?>">
                        <?= htmlspecialchars($p['nama']); ?> (<?= $p['no_hp']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- PRODUK -->
        <div class="form-group">
            <label>Produk</label>
            <select name="produk_id" id="produk" required>
                <option value="">-- Pilih Produk --</option>
                <?php while($pr = mysqli_fetch_assoc($produk)): ?>
                    <option value="<?= $pr['id']; ?>" data-harga="<?= $pr['harga']; ?>">
                        <?= htmlspecialchars($pr['nama']); ?> - Rp<?= number_format($pr['harga'],0,',','.'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- JUMLAH -->
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" min="1" value="1" required>
        </div>

        <!-- TOTAL -->
        <div class="form-group">
            <label>Total Harga</label>
            <div class="total-box">
                <span>Total</span>
                <span id="totalText">Rp 0</span>
            </div>
        </div>

        <!-- KETERANGAN -->
        <div class="form-group">
            <label>Keterangan (opsional)</label>
            <textarea name="keterangan" placeholder="Catatan untuk penjual..."></textarea>
        </div>

        <button type="submit" name="pesan">
            <i class="fa-solid fa-paper-plane"></i> Kirim Pesanan
        </button>

    </form>
</div>

<script>
const produkSelect = document.getElementById('produk');
const jumlahInput  = document.getElementById('jumlah');
const totalText    = document.getElementById('totalText');

function hitungTotal() {
    const harga = produkSelect.selectedOptions[0]?.dataset.harga || 0;
    const jumlah = jumlahInput.value || 0;
    const total = harga * jumlah;

    totalText.textContent = 'Rp ' + Number(total).toLocaleString('id-ID');
}

produkSelect.addEventListener('change', hitungTotal);
jumlahInput.addEventListener('input', hitungTotal);
</script>
