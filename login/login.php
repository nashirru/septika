<?php
// login/login.php

// Cek apakah user sudah login? Kalau ya, lempar ke dashboard/home
if (isset($_SESSION['user'])) {
    if (isAdmin()) {
        redirect('/admin');
    } else {
        redirect('/home');
    }
}

// Logic Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (loginUser($username, $password)) {
        if (isAdmin()) {
            redirect('/admin');
        } else {
            redirect('/home');
        }
    } else {
        setFlash('Username atau Password salah!', 'error');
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
    <!-- Include Assets -->
    <?php include __DIR__ . '/../assets/assets.php'; ?>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Decoration (Blobs) -->
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="relative w-full max-w-md px-6">
        
        <!-- Logo / Branding -->
        <div class="text-center mb-8">
            <h1 class="font-serif text-4xl font-bold text-primary mb-2"><?= function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Septika.') : 'Septika.' ?></h1>
            <p class="text-gray-500 text-sm">Welcome back! Please login to your account.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-xl border border-white/50 p-8 aesthetic-shadow">
            
            <!-- Flash Message -->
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
                
                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" name="username" required 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                            placeholder="Enter your username">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="password" name="password" required 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Action Button -->
                <div>
                    <button type="submit" name="login" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-primary hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                        Sign In
                    </button>
                </div>

                <!-- Register Link (NEW) -->
                <div class="relative flex items-center justify-center mt-4">
                    <span class="absolute px-2 bg-white/0 text-xs text-gray-400">atau</span>
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                
                <div>
                    <a href="<?= BASE_URL ?>/register" class="w-full flex justify-center py-3 px-4 border border-primary text-primary bg-transparent rounded-xl shadow-sm text-sm font-bold hover:bg-pink-50 transition-all duration-300">
                        Buat Akun Baru
                    </a>
                </div>

            </form>
        </div>

        <!-- Footer Link -->
        <p class="mt-8 text-center text-sm text-gray-500">
            Kembali ke <a href="<?= BASE_URL ?>" class="font-medium text-primary hover:text-pink-700 transition">Halaman Utama</a>
        </p>
    </div>

    <!-- Animation Keyframes -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
</body>
</html>