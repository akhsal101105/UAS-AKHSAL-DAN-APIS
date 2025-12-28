<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --primary:#2563eb;
    --bg:#020617;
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
        radial-gradient(circle at top left, #1e3a8a, transparent 40%),
        radial-gradient(circle at bottom right, #020617, transparent 40%),
        var(--bg);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CARD */
.login-card{
    width:380px;
    background:#fff;
    border-radius:18px;
    padding:34px;
    box-shadow:0 30px 80px rgba(0,0,0,.35);
}

/* HEADER */
.login-header{
    text-align:center;
    margin-bottom:28px;
}

.logo-paw{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-bottom:12px;
}

.logo-paw i{
    font-size:36px;
    color:var(--primary);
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

.form-group .icon-left{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:#94a3b8;
}

.form-group input{
    width:100%;
    padding:13px 44px;       /* ruang kanan untuk eye */
    padding-left:42px;       /* ruang kiri untuk lock/user */
    border-radius:10px;
    border:1px solid #e5e7eb;
    font-size:14px;
}

.form-group input:focus{
    border-color:var(--primary);
    outline:none;
    box-shadow:0 0 0 3px rgba(37,99,235,.18);
}

/* TOGGLE PASSWORD – KANAN */
.toggle-password{
    position:absolute;
    right:14px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#94a3b8;
    z-index:2;
}

.toggle-password:hover{
    color:var(--primary);
}

/* BUTTON */
button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    justify-content:center;
    gap:8px;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 30px rgba(37,99,235,.45);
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
</style>
</head>

<body>

<div class="login-card">

    <div class="login-header">
        <div class="logo-paw">
            <i class="fa-solid fa-paw"></i>
            <i class="fa-solid fa-paw"></i>
        </div>
        <h2>Admin Panel</h2>
        <p>Petshop Management System</p>
    </div>

    <form method="post" action="auth_login_process.php">
        <input type="hidden" name="role" value="admin">

        <div class="form-group">
            <i class="fa-solid fa-user icon-left"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <i class="fa-solid fa-lock icon-left"></i>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <button type="submit">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
    </form>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="error">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

</div>

<script>
const toggle = document.getElementById('togglePassword');
const password = document.getElementById('password');

toggle.addEventListener('click', () => {
    const type = password.type === 'password' ? 'text' : 'password';
    password.type = type;

    toggle.classList.toggle('fa-eye');
    toggle.classList.toggle('fa-eye-slash');
});
</script>

</body>
</html>
