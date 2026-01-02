<?php
// login/login.php

// --- Load Dependencies Manual ---
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/functions.php';
require_once __DIR__ . '/../system/system.php';
// ------------------------------------------------

// Cek apakah user sudah login?
if (isset($_SESSION['user'])) {
    if (isAdmin()) {
        redirect('/admin');
    } else {
        redirect('/home');
    }
}

// Logic Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // Variabel ini sekarang bisa berisi Username ATAU Email
    $identifier = $_POST['username']; 
    $password = $_POST['password'];

    if (loginUser($identifier, $password)) {
        if (isAdmin()) {
            redirect('/admin');
        } else {
            // --- Cek Redirect Back ---
            if (isset($_SESSION['login_redirect'])) {
                $target = $_SESSION['login_redirect'];
                unset($_SESSION['login_redirect']); 
                redirect($target);
            } else {
                redirect('/home');
            }
        }
    } else {
        setFlash('Username/Email atau Password salah!', 'error');
    }
}

$siteName = defined('APP_NAME') ? APP_NAME : 'Septika';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= $siteName ?></title>
    <?php include __DIR__ . '/../assets/assets.php'; ?>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Decoration -->
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="relative w-full max-w-md px-6">
        <div class="text-center mb-8">
            <h1 class="font-serif text-4xl font-bold text-primary mb-2">Admin / Member</h1>
            <p class="text-gray-500 text-sm">Masuk menggunakan Username atau Email.</p>
        </div>

        <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-xl border border-white/50 p-8 aesthetic-shadow">
            <?php 
            if (function_exists('getFlash')):
                $flash = getFlash();
                if ($flash): 
                ?>
                    <div class="mb-6 p-4 rounded-xl text-sm font-medium text-center animate-pulse <?= $flash['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' ?>">
                        <?= $flash['msg'] ?>
                    </div>
                <?php endif; 
            endif;
            ?>

            <form method="POST" action="" class="space-y-6">
                <!-- UPDATE: Label dan Placeholder -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username / Email</label>
                    <input type="text" name="username" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:outline-none transition bg-white/50" 
                        placeholder="Masukkan Username atau Email Anda">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:outline-none transition bg-white/50" 
                        placeholder="••••••••">
                </div>
                
                <button type="submit" name="login" class="w-full py-3 px-4 rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-pink-700 transition transform hover:-translate-y-1">
                    Sign In
                </button>
                
                <div class="text-center mt-4">
                    <a href="<?= BASE_URL ?>/register" class="text-sm text-primary hover:underline font-medium">Belum punya akun? Daftar</a>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .aesthetic-shadow { box-shadow: 0 10px 30px -10px rgba(236, 72, 153, 0.3); }
    </style>
</body>
</html>