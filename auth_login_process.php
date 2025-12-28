<?php
session_start();

// daftar akun hardcode
$accounts = [
    'admin' => [
        'admin' => 'admin123'
    ],
    'user' => [
        'user' => 'user123'
    ]
];

$role = $_POST['role'];
$username = $_POST['username'];
$password = $_POST['password'];

if(isset($accounts[$role][$username]) && $accounts[$role][$username] === $password){
    $_SESSION['login'] = true;
    $_SESSION['role'] = $role;
    $_SESSION['user'] = ['username'=>$username, 'nama'=>$username];

    header("Location: ".($role=='admin'?'admin_dashboard.php':'user_dashboard.php'));
    exit;
}else{
    $_SESSION['error'] = "Username atau password salah";
    header("Location: ".($role=='admin'?'auth_admin_login.php':'auth_user_login.php'));
}
