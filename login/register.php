<?php
// login/register.php

// Jika sudah login, lempar keluar
if (isset($_SESSION['user'])) {
    redirect('/home');
}

// Logic Register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']); // UPDATE: Tangkap input email
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        setFlash('Konfirmasi password tidak cocok!', 'error');
    } else {
        // UPDATE: Panggil fungsi dengan 3 parameter (Username, Password, Email)
        // Fungsi ini ada di functions.php yang sudah kita update sebelumnya
        $result = registerUser($username, $password, $email);
        
        if ($result['status']) {
            setFlash($result['msg'], 'success');
            redirect('/login');
        } else {
            setFlash($result['msg'], 'error');
        }
    }
}

$siteName = defined('APP_NAME') ? APP_NAME : 'Septika';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= $siteName ?></title>
    <!-- Include Assets -->
    <?php include __DIR__ . '/../assets/assets.php'; ?>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Decoration -->
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="relative w-full max-w-md px-6">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="font-serif text-4xl font-bold text-primary mb-2">Join Us!</h1>
            <p class="text-gray-500 text-sm">Buat akun agar riwayat pesananmu tersimpan.</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-xl border border-white/50 p-8 aesthetic-shadow">
            
            <?php 
            $flash = getFlash();
            if ($flash): 
            ?>
                <div class="mb-6 p-4 rounded-xl text-sm font-medium text-center animate-pulse <?= $flash['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' ?>">
                    <?= $flash['msg'] ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-5">
                
                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                        placeholder="Pilih username unik">
                </div>

                <!-- UPDATE: Input Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                        placeholder="nama@email.com (Gunakan email yang sama saat checkout)">
                    <p class="text-[10px] text-gray-500 mt-1 italic ml-1">Gunakan email yang sama dengan pesanan tamu agar riwayat muncul otomatis.</p>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                        placeholder="••••••••">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" required 
                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/50" 
                        placeholder="••••••••">
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <button type="submit" name="register" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-primary hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                        Daftar & Gabung Pesanan
                    </button>
                </div>

            </form>
        </div>

        <!-- Login Link -->
        <p class="mt-8 text-center text-sm text-gray-500">
            Sudah punya akun? <a href="<?= BASE_URL ?>/login" class="font-bold text-primary hover:text-pink-700 transition">Login disini</a>
        </p>
    </div>

    <!-- Animation Styles -->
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