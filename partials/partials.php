<?php
// partials/partials.php

function renderHeader($title = '') {
    $siteName = function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Souvenir.') : 'Souvenir.';
    $fullSiteName = function_exists('getSetting') ? getSetting('site_name') : 'Souvenir Aesthetic';
    $pageTitle = $title ? $title . ' - ' . $fullSiteName : $fullSiteName;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <?php include __DIR__ . '/../assets/assets.php'; ?>
    
    <!-- Toast Animation Style -->
    <style>
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        .toast-enter { animation: slideInRight 0.3s ease-out forwards; }
        .toast-exit { animation: fadeOut 0.3s ease-out forwards; }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-pink-50 font-sans">

    <!-- Toast Container (Fixed) -->
    <div id="toast-container" class="fixed top-24 right-4 z-[60] space-y-4"></div>

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-50 border-b border-pink-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= BASE_URL ?>" class="font-serif text-2xl font-bold text-primary tracking-wide hover:opacity-80 transition">
                        <?= $siteName ?>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <?php if(function_exists('isAdmin') && isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/admin" class="text-primary font-bold">Dashboard</a>
                        <a href="<?= BASE_URL ?>/admin-products" class="text-gray-600 hover:text-primary transition">Produk</a>
                        <a href="<?= BASE_URL ?>/admin-settings" class="text-gray-600 hover:text-primary transition">Pengaturan</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>" class="text-gray-600 hover:text-primary font-medium transition">Home</a>
                        <a href="<?= BASE_URL ?>/products" class="text-gray-600 hover:text-primary font-medium transition">Katalog</a>
                        <a href="<?= BASE_URL ?>/about" class="text-gray-600 hover:text-primary font-medium transition">About Us</a>
                    <?php endif; ?>
                </div>

                <!-- Right Icons -->
                <div class="flex items-center space-x-4">
                    
                    <!-- Cart Icon -->
                    <a href="<?= BASE_URL ?>/cart" class="relative p-2 text-gray-600 hover:text-primary transition group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        
                        <!-- Cart Badge dengan ID agar bisa diupdate JS -->
                        <span id="cart-badge" class="<?= (function_exists('getCartCount') && getCartCount() > 0) ? '' : 'hidden' ?> absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-primary rounded-full shadow-sm transition-all duration-300">
                            <?= function_exists('getCartCount') ? getCartCount() : 0 ?>
                        </span>
                    </a>

                    <!-- User Icon -->
                    <a href="<?= (function_exists('isAdmin') && isAdmin()) ? BASE_URL.'/admin' : BASE_URL.'/login' ?>" class="relative p-2 text-gray-600 hover:text-primary transition transform hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>

                    <?php if(function_exists('isAdmin') && isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/logout" class="text-xs text-red-500 font-medium ml-2 hover:text-red-700 transition border border-red-200 px-3 py-1 rounded-full">Logout</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-grow pt-24 pb-12">
        <?php 
        if (function_exists('getFlash')):
            $flash = getFlash();
            if ($flash): ?>
                <div class="max-w-7xl mx-auto px-4 mt-4 animate-fade-in-down">
                    <div class="p-4 rounded-xl border <?= $flash['type'] == 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> mb-6 text-center shadow-sm flex items-center justify-center gap-2">
                        <span><?= $flash['type'] == 'success' ? '✅' : '⚠️' ?></span>
                        <?= $flash['msg'] ?>
                    </div>
                </div>
            <?php endif; 
        endif;
        ?>
<?php
}

function renderFooter() {
    $email = function_exists('getSetting') ? getSetting('contact_email') : 'contact@septika.com';
    $phone = function_exists('getSetting') ? getSetting('contact_phone') : '08123456789';
    $siteName = function_exists('getSetting') ? getSetting('site_name') : 'Septika';
    $address = function_exists('getSetting') ? getSetting('address') : 'Indonesia';
?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-pink-200 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left">
                <div>
                    <h3 class="font-serif text-2xl font-bold text-primary mb-4">Septika.</h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?= function_exists('getSetting') ? getSetting('site_tagline') : 'Kenangan indah di setiap momen.' ?></p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-6 uppercase text-xs tracking-wider">Navigasi</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li><a href="<?= BASE_URL ?>/products" class="hover:text-primary transition">Katalog Produk</a></li>
                        <li><a href="<?= BASE_URL ?>/cart" class="hover:text-primary transition">Keranjang Belanja</a></li>
                        <li><a href="<?= BASE_URL ?>/about" class="hover:text-primary transition">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-6 uppercase text-xs tracking-wider">Kontak</h4>
                    <div class="space-y-3 text-gray-500 text-sm">
                        <p>📧 <?= $email ?></p>
                        <p>📱 <?= $phone ?></p>
                        <p>📍 <?= $address ?></p>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-gray-100 pt-8 text-center">
                <p class="text-xs text-gray-400">&copy; <?= date('Y') ?> <?= $siteName ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Generic Toast Script -->
    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            // Icon based on type
            const icon = type === 'success' ? 
                '<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
                '<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            
            const bgColor = 'bg-white';
            const borderColor = type === 'success' ? 'border-green-100' : 'border-red-100';

            toast.className = `flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 ${bgColor} rounded-xl shadow-lg border ${borderColor} toast-enter`;
            toast.innerHTML = `
                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg ${type === 'success' ? 'bg-green-100' : 'bg-red-100'}">
                    ${icon}
                </div>
                <div class="ml-3 text-sm font-medium text-gray-700">${message}</div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8" onclick="this.parentElement.remove()">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            `;

            container.appendChild(toast);

            // Auto remove after 3s
            setTimeout(() => {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                toast.addEventListener('animationend', () => toast.remove());
            }, 3000);
        }
    </script>
</body>
</html>
<?php
}
?>