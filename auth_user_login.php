<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login User | PetShop</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --accent:#38bdf8;
    --dark:#020617;
    --card:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
}

*{ box-sizing:border-box; }

body{
    margin:0;
    min-height:100vh;
    font-family:system-ui,sans-serif;
    background:
        linear-gradient(180deg, rgba(2,6,23,.8), rgba(2,6,23,.8)),
        url("https://images.unsplash.com/photo-1592194996308-7b43878e84a6?auto=format&fit=crop&w=1200&q=60");
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CARD */
.login-card{
    width:380px;
    background:var(--card);
    border-radius:18px;
    padding:34px;
    box-shadow:0 30px 80px rgba(0,0,0,.45);
    animation:fade .6s ease;
}

@keyframes fade{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:none;}
}

/* HEADER */
.login-header{
    text-align:center;
    margin-bottom:28px;
}

.logo-paw{
    display:flex;
    justify-content:center;
    gap:8px;
    margin-bottom:10px;
}

.logo-paw i{
    font-size:32px;
    color:var(--accent);
}

.login-header h2{
    margin:0;
    color:var(--text);
}

.login-header p{
    margin-top:6px;
    font-size:13px;
    color:var(--muted);
}

/* FORM */
.form-group{
    position:relative;
    margin-bottom:18px;
}

.icon-left{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:#94a3b8;
}

.form-group input{
    width:100%;
    padding:13px 44px 13px 42px;
    border-radius:10px;
    border:1px solid #e5e7eb;
    font-size:14px;
}

.form-group input:focus{
    border-color:var(--accent);
    outline:none;
    box-shadow:0 0 0 3px rgba(56,189,248,.25);
}

/* SHOW PASSWORD */
.toggle-password{
    position:absolute;
    right:14px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#94a3b8;
}

/* BUTTON */
button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#38bdf8,#0ea5e9);
    color:#020617;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

/* ERROR */
.error{
    margin-top:16px;
    padding:11px;
    border-radius:10px;
    background:#fee2e2;
    color:#991b1b;
    font-size:13px;
    text-align:center;
}

/* ===== LOGIN SUCCESS OVERLAY ===== */
.success-overlay{
    position:fixed;
    inset:0;
    background:rgba(2,6,23,.9);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}

.success-box{
    background:#fff;
    padding:40px;
    border-radius:18px;
    text-align:center;
    animation:pop .5s ease;
}

@keyframes pop{
    from{transform:scale(.8); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

.success-box i{
    font-size:54px;
    color:#22c55e;
    margin-bottom:14px;
}

.success-box p{
    margin:0;
    font-weight:600;
    color:#0f172a;
}
</style>
</head>

<body>

<div class="login-card">
    <div class="login-header">
        <div class="logo-paw">
            <i class="fa-solid fa-paw"></i>
            <i class="fa-solid fa-paw"></i>
        </div>
        <h2>Login User</h2>
        <p>PetShop Customer Area</p>
    </div>

    <form method="post" action="auth_login_process.php" id="loginForm">
        <input type="hidden" name="role" value="user">

        <div class="form-group">
            <i class="fa-solid fa-user icon-left"></i>
            <input type="text" name="username" required placeholder="Username">
        </div>

        <div class="form-group">
            <i class="fa-solid fa-lock icon-left"></i>
            <input type="password" name="password" id="password" required placeholder="Password">
            <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <button type="submit">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
    </form>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error']; ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
</div>

<!-- SUCCESS ANIMATION -->
<div class="success-overlay" id="successOverlay">
    <div class="success-box">
        <i class="fa-solid fa-circle-check"></i>
        <p>Login Berhasil</p>
    </div>
</div>

<script>
/* SHOW / HIDE PASSWORD */
const toggle = document.getElementById('togglePassword');
const password = document.getElementById('password');

toggle.onclick = () => {
    password.type = password.type === 'password' ? 'text' : 'password';
    toggle.classList.toggle('fa-eye');
    toggle.classList.toggle('fa-eye-slash');
};

/* LOGIN SUCCESS ANIMATION */
document.getElementById('loginForm').addEventListener('submit', function(e){
    e.preventDefault();
    document.getElementById('successOverlay').style.display = 'flex';

    setTimeout(() => {
        this.submit();
    }, 1200);
});
</script>

</body>
</html>
