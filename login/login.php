<?php
// septika/login/login.php

// MENGATASI ERROR JALUR:
// Karena file ini ada di dalam folder 'login', kita harus MUNDUR satu langkah (..) 
// untuk keluar ke folder 'septika', lalu masuk ke 'config'.
// dirname(__DIR__) sama artinya dengan mundur satu folder.

require_once dirname(__DIR__) . '/config/config.php'; 
// Atau bisa ditulis: require_once __DIR__ . '/../config/config.php';

// Sekarang fungsi isAdmin() sudah bisa dipanggil tanpa error "undefined function"
if (isAdmin()) {
    // Jika sudah jadi admin, redirect ke index
    header("Location: ../index.php");
    exit;
}

// Logika Login Sederhana (Contoh)
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Contoh validasi hardcode (Ganti dengan query database Anda nanti)
    if ($username === 'admin' && $password === '123') {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = 'admin';
        header("Location: ../index.php"); // Kembali ke folder utama
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input { display: block; margin-bottom: 10px; padding: 8px; width: 100%; box-sizing: border-box;}
        button { width: 100%; padding: 10px; background: blue; color: white; border: none; cursor: pointer;}
    </style>
</head>
<body>
    <form method="POST">
        <h3>Login</h3>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        
        <label>Username</label>
        <input type="text" name="username" placeholder="admin">
        
        <label>Password</label>
        <input type="password" name="password" placeholder="123">
        
        <button type="submit" name="login">Masuk</button>
    </form>
</body>
</html>