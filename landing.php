<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Petshop12 | Professional Pet Care</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --primary:#38bdf8;
    --secondary:#0ea5e9;
    --dark:#020617;
    --light:#f8fafc;
    --text-dark:#0f172a;
    --text-light:#e5e7eb;
    --card-dark:rgba(2,6,23,.85);
    --card-light:#ffffff;
}

/* ===== THEME ===== */
body.light{
    background:#f8fafc;
    color:var(--text-dark);
}
body.light .login-card{ background:var(--card-light); color:var(--text-dark); }
body.light .hero{ background:#f1f5f9; }
body.light .hero-overlay{ background:rgba(255,255,255,.75); }

/* ===== RESET ===== */
*{ box-sizing:border-box; margin:0; padding:0; }
body{
    font-family:system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
    min-height:100vh;
    color:var(--text-light);
    background:var(--dark);
    transition:.4s;
}

/* ===== HERO ===== */
.hero{
    min-height:100vh;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

/* VIDEO BACKGROUND */
.hero video{
    position:absolute;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}

/* OVERLAY */
.hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(180deg, rgba(2,6,23,.85), rgba(2,6,23,.9));
    z-index:-1;
    transition:.4s;
}

/* CONTENT */
.hero-container{
    max-width:1100px;
    padding:40px;
    display:grid;
    grid-template-columns:1.1fr .9fr;
    gap:60px;
    align-items:center;
}

/* ===== TEXT ===== */
.hero-text h1{
    font-size:46px;
    line-height:1.2;
    margin-bottom:18px;
    animation:slideLeft .8s ease;
}

.hero-text span{ color:var(--primary); }

.hero-text p{
    font-size:16px;
    max-width:520px;
    margin-bottom:30px;
    color:#cbd5f5;
    animation:slideLeft 1s ease;
}

@keyframes slideLeft{
    from{opacity:0; transform:translateX(-40px);}
    to{opacity:1; transform:none;}
}

/* FEATURES */
.features{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:14px;
}

.feature{
    display:flex;
    gap:10px;
    align-items:center;
    font-size:14px;
    transition:.3s;
}
.feature:hover{
    transform:translateX(6px);
    color:var(--primary);
}
.feature i{ color:var(--primary); }

/* ===== CARD ===== */
.login-card{
    background:var(--card-dark);
    backdrop-filter:blur(12px);
    border-radius:24px;
    padding:36px;
    box-shadow:0 30px 90px rgba(0,0,0,.45);
    animation:fadeUp .8s ease;
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1;}
}

.card-header{
    text-align:center;
    margin-bottom:26px;
}
.logo{
    display:flex;
    justify-content:center;
    gap:8px;
    margin-bottom:12px;
}
.logo i{
    font-size:34px;
    color:var(--primary);
    animation:pulse 2s infinite;
}
@keyframes pulse{
    0%,100%{transform:scale(1);}
    50%{transform:scale(1.15);}
}

/* BUTTONS */
.card-actions{
    display:flex;
    flex-direction:column;
    gap:14px;
}

.card-actions a{
    padding:14px;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:.3s;
}

.admin-btn{
    background:linear-gradient(135deg,#38bdf8,#0ea5e9);
    color:#020617;
}
.user-btn{
    background:#f1f5f9;
    color:#020617;
}

.card-actions a:hover{
    transform:translateY(-4px) scale(1.02);
    box-shadow:0 20px 45px rgba(0,0,0,.35);
}

/* ===== TOGGLE ===== */
.theme-toggle{
    position:absolute;
    top:20px;
    right:20px;
    background:rgba(255,255,255,.15);
    border:none;
    padding:10px 14px;
    border-radius:50px;
    color:white;
    cursor:pointer;
    font-size:14px;
    transition:.3s;
}
.theme-toggle:hover{
    background:rgba(255,255,255,.3);
}

/* FOOTER */
.footer{
    text-align:center;
    padding:18px;
    font-size:13px;
    color:#94a3b8;
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero-container{
        grid-template-columns:1fr;
        text-align:center;
    }
    .features{
        grid-template-columns:1fr;
        justify-items:center;
    }
}
</style>
</head>

<body>

<button class="theme-toggle" onclick="toggleTheme()">
    <i class="fa-solid fa-moon"></i>
</button>

<section class="hero">
    <!-- VIDEO BACKGROUND -->
    <video autoplay muted loop>
        <source src="https://cdn.coverr.co/videos/coverr-dog-at-the-vet-1667/1080p.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>

    <div class="hero-container">

        <div class="hero-text">
            <h1>Petshop<span>12</span><br>Professional Pet Care</h1>
            <p>Sistem modern untuk mengelola produk, pelanggan, dan transaksi petshop secara efisien.</p>

            <div class="features">
                <div class="feature"><i class="fa-solid fa-paw"></i> Produk & Stok</div>
                <div class="feature"><i class="fa-solid fa-users"></i> Pelanggan</div>
                <div class="feature"><i class="fa-solid fa-credit-card"></i> Transaksi</div>
                <div class="feature"><i class="fa-solid fa-shield-halved"></i> Aman</div>
            </div>
        </div>

        <div class="login-card">
            <div class="card-header">
                <div class="logo">
                    <i class="fa-solid fa-paw"></i>
                    <i class="fa-solid fa-paw"></i>
                </div>
                <h2>Masuk Sistem</h2>
                <p>Pilih akses Anda</p>
            </div>

            <div class="card-actions">
                <a href="auth_admin_login.php" class="admin-btn">
                    <i class="fa-solid fa-user-shield"></i> Login Admin
                </a>
                <a href="auth_user_login.php" class="user-btn">
                    <i class="fa-solid fa-user"></i> Login User
                </a>
            </div>
        </div>

    </div>
</section>

<div class="footer">
    © <?= date('Y') ?> Petshop12 • All Rights Reserved
</div>

<script>
function toggleTheme(){
    document.body.classList.toggle('light');
}
</script>

</body>
</html>
