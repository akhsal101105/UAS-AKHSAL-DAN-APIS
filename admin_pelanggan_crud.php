<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth_admin_login.php");
    exit;
}

include 'config.php';

// ======================
// PROSES CRUD
// ======================

// Tambah pelanggan
if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "INSERT INTO pelanggan (nama,no_hp,alamat) VALUES ('$nama','$no_hp','$alamat')");
    header("Location: admin_pelanggan_crud.php");
    exit;
}

// Update pelanggan
if (isset($_POST['update'])) {
    $id     = (int) $_POST['id'];
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "UPDATE pelanggan SET nama='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id='$id'");
    header("Location: admin_pelanggan_crud.php");
    exit;
}

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id='$id'");
    header("Location: admin_pelanggan_crud.php");
    exit;
}

// Mode edit
$edit = false;
$row  = null;
if (isset($_GET['edit'])) {
    $edit = true;
    $id_edit = (int) $_GET['edit'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pelanggan WHERE id='$id_edit'"));
}

// Ambil semua pelanggan
$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id DESC");

include __DIR__ . '/partials/admin_sidebar.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* GENERAL */
.content { margin-left:260px; padding:32px; font-family:system-ui; }
h2 { margin-bottom:24px; color:#111827; }

/* FORM */
form { 
    background:#fff; 
    padding:24px; 
    border-radius:12px; 
    box-shadow:0 10px 24px rgba(0,0,0,.08); 
    margin-bottom:24px; 
    max-width:600px; 
}
.form-group { position:relative; margin-bottom:20px; }
.form-group input, .form-group textarea {
    width:100%; 
    padding:12px; 
    border-radius:8px; 
    border:1px solid #ccc; 
    font-size:14px; 
    background:none;
}
.form-group textarea { min-height:80px; resize:none; }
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

/* BUTTONS */
form button, form a { 
    padding:10px 20px; 
    border:none; 
    border-radius:8px; 
    font-size:14px; 
    display:inline-flex; 
    align-items:center; 
    gap:6px; 
    cursor:pointer; 
    transition:0.2s;
}
form button { background:#2563eb; color:#fff; }
form button:hover { background:#1d4ed8; transform:translateY(-2px); }
form a { background:#ef4444; color:#fff; text-decoration:none; }
form a:hover { background:#dc2626; transform:translateY(-2px); }

/* TABLE */
.table-container { overflow-x:auto; }
table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 10px 24px rgba(0,0,0,.08); }
table th, table td { padding:12px 15px; font-size:14px; text-align:left; }
table th { background:#f9fafb; color:#374151; font-weight:600; box-shadow: inset 0 -1px 0 #e5e7eb; }
table tr:nth-child(even) { background:#f9fafb; }
table tr:hover { background:#f1f5f9; }

/* ACTION BUTTONS */
.action-btn { padding:6px 10px; border-radius:6px; text-decoration:none; color:#fff; font-size:13px; display:inline-flex; align-items:center; gap:4px; transition:0.2s; }
.editBtn { background:#0ea5e9; } .editBtn:hover { background:#0284c7; transform:translateY(-2px); }
.deleteBtn { background:#ef4444; } .deleteBtn:hover { background:#dc2626; transform:translateY(-2px); }

/* EMPTY TABLE MESSAGE */
.empty { text-align:center; padding:40px; color:#6b7280; font-size:16px; }
</style>

<div class="content">
    <h2>Manajemen Pelanggan</h2>

    <!-- FORM TAMBAH / EDIT -->
    <form method="POST">
        <input type="hidden" name="id" value="<?= $edit ? $row['id'] : '' ?>">

        <div class="form-group">
            <input type="text" name="nama" placeholder=" " value="<?= $edit ? htmlspecialchars($row['nama']) : '' ?>" required>
            <label>Nama</label>
        </div>

        <div class="form-group">
            <input type="text" name="no_hp" placeholder=" " value="<?= $edit ? htmlspecialchars($row['no_hp']) : '' ?>" required>
            <label>No HP</label>
        </div>

        <div class="form-group">
            <textarea name="alamat" placeholder=" " required><?= $edit ? htmlspecialchars($row['alamat']) : '' ?></textarea>
            <label>Alamat</label>
        </div>

        <?php if ($edit): ?>
            <button type="submit" name="update"><i class="fa-solid fa-pen"></i> Update</button>
            <a href="admin_pelanggan_crud.php"><i class="fa-solid fa-ban"></i> Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah"><i class="fa-solid fa-plus"></i> Tambah</button>
        <?php endif; ?>
    </form>

    <!-- TABEL PELANGGAN -->
    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($data)==0): ?>
            <tr>
                <td colspan="5" class="empty"><i class="fa-solid fa-user"></i> Belum ada pelanggan</td>
            </tr>
        <?php else: $no=1; while($p = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= htmlspecialchars($p['no_hp']) ?></td>
                <td><?= htmlspecialchars($p['alamat']) ?></td>
                <td>
                    <a href="?edit=<?= $p['id'] ?>" class="action-btn editBtn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                    <a href="?hapus=<?= $p['id'] ?>" class="action-btn deleteBtn" title="Hapus" onclick="return confirm('Hapus pelanggan ini?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
    </div>
</div>
