<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: auth_user_login.php");
    exit;
}

include 'config.php';

// ======================
// SIMPAN DATA PELANGGAN
// ======================
if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "INSERT INTO pelanggan (nama,no_hp,alamat)
                         VALUES ('$nama','$no_hp','$alamat')");

    header("Location: user_pelanggan_view.php?success=1");
    exit;
}

include __DIR__ . '/partials/user_sidebar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pelanggan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.content {
    margin-left:260px;
    padding:32px;
    font-family:system-ui;
}
h2 {
    margin-bottom:20px;
    color:#111827;
}

/* NOTIFIKASI */
.saved-indicator {
    background:#ecfdf5;
    border:1px solid #34d399;
    color:#065f46;
    padding:12px 16px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:10px;
}

/* FORM */
form {
    background:#fff;
    padding:24px;
    border-radius:12px;
    box-shadow:0 10px 24px rgba(0,0,0,.08);
    max-width:600px;
}

.form-group {
    position:relative;
    margin-bottom:20px;
}

.form-group input,
.form-group textarea {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
    background:none;
}

.form-group textarea {
    min-height:90px;
    resize:none;
}

.form-group label {
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    background:#fff;
    padding:0 4px;
    color:#6b7280;
    font-size:14px;
    pointer-events:none;
    transition:0.2s;
}

.form-group input:focus + label,
.form-group input:not(:placeholder-shown) + label,
.form-group textarea:focus + label,
.form-group textarea:not(:placeholder-shown) + label {
    top:-8px;
    font-size:12px;
    color:#2563eb;
}

/* BUTTON */
form button {
    padding:12px 22px;
    border:none;
    border-radius:8px;
    font-size:14px;
    cursor:pointer;
    background:#2563eb;
    color:#fff;
    display:inline-flex;
    align-items:center;
    gap:8px;
    transition:0.2s;
}
form button:hover {
    background:#1d4ed8;
    transform:translateY(-2px);
}
</style>
</head>

<body>

<div class="content">
    <h2>Data Pelanggan</h2>

    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['success'])): ?>
        <div class="saved-indicator">
            <i class="fa-solid fa-circle-check"></i>
            Data pelanggan berhasil disimpan
        </div>
    <?php endif; ?>

    <!-- FORM PELANGGAN -->
    <form method="POST">
        <div class="form-group">
            <input type="text" name="nama" placeholder=" " required>
            <label>Nama Lengkap</label>
        </div>

        <div class="form-group">
            <input type="text" name="no_hp" placeholder=" " required>
            <label>No HP</label>
        </div>

        <div class="form-group">
            <textarea name="alamat" placeholder=" " required></textarea>
            <label>Alamat</label>
        </div>

        <button type="submit" name="simpan">
            <i class="fa-solid fa-save"></i> Simpan Data
        </button>
    </form>
</div>

</body>
</html>
