<?php
session_start();
include 'config.php';

// Pastikan hanya user yang bisa mengakses
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: auth_user_login.php");
    exit;
}

// Sidebar
$current = basename($_SERVER['PHP_SELF']);

// Data manual untuk gambar, kategori, deskripsi
$manualData = [
    'Kalung Kucing' => [
        'gambar' => 'images/produk/kalung_kucing.jpg',
        'kategori' => 'Aksesoris',
        'deskripsi' => 'Kalung lucu untuk kucing kesayangan Anda, nyaman dipakai, dan aman untuk bulu.'
    ],
    'Makanan Kucing' => [
        'gambar' => 'images/produk/makanan_kucing.jpg',
        'kategori' => 'Makanan',
        'deskripsi' => 'Makanan kucing bergizi tinggi, kaya protein, membuat kucing sehat dan aktif.'
    ],
    'Tempat Tidur Kucing' => [
        'gambar' => 'images/produk/tempat_tidur_kucing.jpg',
        'kategori' => 'Aksesoris',
        'deskripsi' => 'Tempat tidur empuk untuk kucing, nyaman dan hangat, cocok untuk semua ukuran kucing.'
    ],
    'Shampo Kucing' => [
        'gambar' => 'images/produk/shampo_kucing.jpg',
        'kategori' => 'Perawatan',
        'deskripsi' => 'Shampo kucing lembut, membersihkan bulu dan kulit tanpa membuat iritasi.'
    ],
    'Mainan Bola Kucing' => [
        'gambar' => 'images/produk/mainan_bola_kucing.jpg',
        'kategori' => 'Mainan',
        'deskripsi' => 'Mainan interaktif untuk kucing, merangsang insting bermain dan olahraga ringan.'
    ],
    'Makanan Anjing' => [
        'gambar' => 'images/produk/makanan_anjing.jpg',
        'kategori' => 'Makanan',
        'deskripsi' => 'Makanan anjing bergizi lengkap, menjaga kesehatan dan energi anjing Anda.'
    ],
    'Tempat Makan Anjing' => [
        'gambar' => 'images/produk/tempat_makan_anjing.jpg',
        'kategori' => 'Aksesoris',
        'deskripsi' => 'Tempat makan anjing anti licin, mudah dibersihkan, cocok untuk rumah.'
    ],
    'Sisir Anjing' => [
        'gambar' => 'images/produk/sisir_anjing.jpg',
        'kategori' => 'Perawatan',
        'deskripsi' => 'Sisir khusus anjing untuk merapikan bulu dan mengurangi rambut rontok.'
    ],
    'Kalung Anjing' => [
        'gambar' => 'images/produk/kalung_anjing.jpg',
        'kategori' => 'Aksesoris',
        'deskripsi' => 'Kalung stylish untuk anjing, aman dipakai, tersedia berbagai ukuran.'
    ],
];

// Ambil data harga dan stok dari database
$products = [];
foreach($manualData as $nama => $data){
    $query = mysqli_query($conn, "SELECT harga, stok FROM produk WHERE nama = '".mysqli_real_escape_string($conn,$nama)."' LIMIT 1");
    $row = mysqli_fetch_assoc($query);

    $products[] = [
        'nama' => $nama,
        'harga' => $row['harga'] ?? 0,
        'stok' => $row['stok'] ?? 0,
        'kategori' => $data['kategori'],
        'gambar' => file_exists($data['gambar']) ? $data['gambar'] : 'images/produk/default.jpg',
        'deskripsi' => $data['deskripsi'],
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Produk</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { margin:0; font-family: 'Poppins', sans-serif; background:#f4f6f8; }
.content { margin-left: 260px; padding:24px; max-width: 1200px; margin-right:auto; }
h2 { color:#333; margin-bottom:20px; }
.product-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:20px; }
.product-card { background:white; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow:hidden; transition: transform 0.3s, box-shadow 0.3s; display:flex; flex-direction:column; }
.product-card:hover { transform: translateY(-5px) scale(1.03); box-shadow:0 8px 20px rgba(0,0,0,0.2); }
.product-image { height:140px; background-size:cover; background-position:center; position:relative; }
.product-info { padding:16px; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.product-info h3 { margin:0 0 4px 0; font-size:16px; color:#333; }
.product-info p { margin:2px 0; font-size:14px; color:#555; }
.product-price { font-weight:bold; color:#38bdf8; margin-top:6px; }
.product-stock { font-size:12px; color:#888; }
.product-category { font-size:12px; color:#999; margin-bottom:6px; }
.btn-detail { background:#38bdf8; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-size:14px; margin-top:8px; text-decoration:none; transition: background 0.2s; }
.btn-detail:hover { background:#0ea5e9; }
.modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background: rgba(0,0,0,0.6); }
.modal-content { background:#fff; margin:10% auto; padding:20px; border-radius:12px; max-width:500px; position:relative; }
.close { position:absolute; top:10px; right:15px; font-size:24px; font-weight:bold; color:#333; cursor:pointer; }
.modal-content img { width:100%; border-radius:8px; margin-bottom:12px; }
.modal-content h3 { margin:0 0 6px 0; }
.modal-content p { margin:4px 0; color:#555; }
.modal-content p.deskripsi { font-style:italic; color:#444; }
</style>
</head>
<body>

<?php include 'partials/user_sidebar.php'; ?>

<div class="content">
<h2>Daftar Produk</h2>
<div class="product-grid">
    <?php foreach($products as $index => $row): ?>
    <div class="product-card">
        <div class="product-image" style="background-image: url('<?= $row['gambar']; ?>');"></div>
        <div class="product-info">
            <div>
                <h3><?= htmlspecialchars($row['nama']); ?></h3>
                <p class="product-category"><?= htmlspecialchars($row['kategori']); ?></p>
                <p class="product-price">Rp <?= number_format($row['harga'],0,",","."); ?></p>
                <p class="product-stock">Stok: <?= $row['stok']; ?></p>
            </div>
            <button class="btn-detail" onclick="openModal(<?= $index; ?>)">Lihat Detail</button>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</div>

<div class="modal" id="productModal">
<div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <img id="modalImage" src="" alt="">
    <h3 id="modalName"></h3>
    <p id="modalCategory"></p>
    <p id="modalPrice"></p>
    <p id="modalStock"></p>
    <p id="modalDescription" class="deskripsi"></p>
</div>
</div>

<script>
const products = <?= json_encode($products); ?>;
const modal = document.getElementById('productModal');
const modalImage = document.getElementById('modalImage');
const modalName = document.getElementById('modalName');
const modalCategory = document.getElementById('modalCategory');
const modalPrice = document.getElementById('modalPrice');
const modalStock = document.getElementById('modalStock');
const modalDescription = document.getElementById('modalDescription');

function openModal(index){
    const product = products[index];
    modalImage.src = product.gambar;
    modalName.textContent = product.nama;
    modalCategory.textContent = "Kategori: " + product.kategori;
    modalPrice.textContent = "Harga: Rp " + product.harga.toLocaleString('id-ID');
    modalStock.textContent = "Stok: " + product.stok;
    modalDescription.textContent = product.deskripsi;
    modal.style.display = "block";
}

function closeModal(){ modal.style.display = "none"; }
window.onclick = function(event){ if(event.target == modal){ modal.style.display = "none"; } }
</script>

</body>
</html>
