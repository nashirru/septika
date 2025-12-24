<?php
// partials/partials.php

/* ==========================
   LAYOUT USER (NAVBAR)
   ========================== */
function renderHeader($title = '') {
    $siteName = function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Souvenir.') : 'Souvenir.';
    $fullSiteName = function_exists('getSetting') ? getSetting('site_name') : 'Septika';
    $pageTitle = $title ? $title . ' - ' . $fullSiteName : $fullSiteName;
    
    // Load Logo & Favicon Images
    $logoImg = function_exists('getSetting') ? getSetting('site_logo') : '';
    $faviconImg = function_exists('getSetting') ? getSetting('site_favicon') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    
    <!-- Dynamic Favicon (Ganti Logo XAMPP) -->
    <?php if($faviconImg): ?>
        <link rel="icon" type="image/png" href="<?= $faviconImg ?>">
    <?php else: ?>
        <link rel="icon" href="data:,"> <!-- Blank icon to prevent XAMPP default -->
    <?php endif; ?>

    <?php include __DIR__ . '/../assets/assets.php'; ?>
    
    <style>
        /* Toast Animation */
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        .toast-enter { animation: slideInRight 0.3s ease-out forwards; }
        .toast-exit { animation: fadeOut 0.3s ease-out forwards; }
        
        /* Mobile Menu Transition */
        #mobile-menu {
            transition: max-height 0.4s ease-in-out, opacity 0.4s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        #mobile-menu.open {
            max-height: 500px; /* Cukup tinggi untuk konten menu */
            opacity: 1;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-pink-50 font-sans">
    <div id="toast-container" class="fixed top-24 right-4 z-[70] space-y-4"></div>
    
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-50 border-b border-pink-100 transition-all duration-300 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo Section -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Hamburger Button (Mobile Only) -->
                    <button onclick="toggleMobileMenu()" class="md:hidden text-gray-600 hover:text-primary focus:outline-none p-2 rounded-lg hover:bg-pink-50 mr-2">
                        <i class="fas fa-bars text-xl" id="hamburger-icon"></i>
                    </button>

                    <a href="<?= BASE_URL ?>" class="flex items-center gap-2 group">
                        <?php if($logoImg): ?>
                            <!-- Logo Image -->
                            <img src="<?= $logoImg ?>" alt="Logo" class="h-10 w-auto object-contain group-hover:opacity-90 transition">
                        <?php else: ?>
                            <!-- Logo Text (Fallback) -->
                            <span class="font-serif text-2xl font-bold text-primary tracking-wide group-hover:opacity-80 transition"><?= $siteName ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="<?= BASE_URL ?>" class="text-gray-600 hover:text-primary font-medium transition relative group">
                        Home
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary transition-all group-hover:w-full"></span>
                    </a>
                    <a href="<?= BASE_URL ?>/products" class="text-gray-600 hover:text-primary font-medium transition relative group">
                        Katalog
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary transition-all group-hover:w-full"></span>
                    </a>
                    <a href="<?= BASE_URL ?>/about" class="text-gray-600 hover:text-primary font-medium transition relative group">
                        About Us
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary transition-all group-hover:w-full"></span>
                    </a>
                    
                    <?php if(isset($_SESSION['user'])): ?>
                        <a href="<?= BASE_URL ?>/profile" class="text-gray-600 hover:text-primary font-medium transition relative group">
                            Profil Saya
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary transition-all group-hover:w-full"></span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Right Icons (Cart & Auth) -->
                <div class="flex items-center space-x-3">
                    <a href="<?= BASE_URL ?>/cart" class="relative p-2 text-gray-600 hover:text-primary transition group">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-badge" class="<?= (function_exists('getCartCount') && getCartCount() > 0) ? '' : 'hidden' ?> absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-primary rounded-full shadow-sm">
                            <?= function_exists('getCartCount') ? getCartCount() : 0 ?>
                        </span>
                    </a>
                    
                    <div class="hidden md:block">
                        <?php if(isset($_SESSION['user'])): ?>
                            <a href="<?= BASE_URL ?>/logout" class="text-xs text-red-500 font-bold ml-2 border border-red-200 px-4 py-2 rounded-full hover:bg-red-50 transition flex items-center gap-2">
                                Logout <i class="fas fa-sign-out-alt"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/login" class="text-sm font-bold bg-primary text-white px-5 py-2 rounded-full hover:bg-pink-700 transition shadow-lg shadow-pink-200">
                                Login <i class="fas fa-sign-in-alt ml-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="md:hidden bg-white border-b border-pink-100 shadow-lg">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="<?= BASE_URL ?>" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-primary hover:bg-pink-50 transition">
                    <i class="fas fa-home w-6 text-center mr-2 text-pink-300"></i> Home
                </a>
                <a href="<?= BASE_URL ?>/products" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-primary hover:bg-pink-50 transition">
                    <i class="fas fa-box-open w-6 text-center mr-2 text-pink-300"></i> Katalog Produk
                </a>
                <a href="<?= BASE_URL ?>/about" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-primary hover:bg-pink-50 transition">
                    <i class="fas fa-info-circle w-6 text-center mr-2 text-pink-300"></i> About Us
                </a>
                
                <?php if(isset($_SESSION['user'])): ?>
                    <a href="<?= BASE_URL ?>/profile" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-primary hover:bg-pink-50 transition">
                        <i class="fas fa-user w-6 text-center mr-2 text-pink-300"></i> Profil Saya
                    </a>
                    <div class="border-t border-gray-100 my-2 pt-2"></div>
                    <a href="<?= BASE_URL ?>/logout" class="block px-3 py-3 rounded-lg text-base font-medium text-red-500 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt w-6 text-center mr-2"></i> Logout
                    </a>
                <?php else: ?>
                    <div class="border-t border-gray-100 my-2 pt-2"></div>
                    <a href="<?= BASE_URL ?>/login" class="block px-3 py-3 rounded-lg text-base font-bold text-center bg-primary text-white shadow-md hover:bg-pink-700 transition">
                        Login Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <main class="flex-grow pt-24 pb-12">
    
    <!-- JavaScript Toggle Mobile Menu -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('hamburger-icon');
            
            if (menu.classList.contains('open')) {
                menu.classList.remove('open');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                menu.classList.add('open');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        }
    </script>

    <!-- Flash Message Logic User -->
    <?php if (function_exists('getFlash') && ($flash = getFlash())): ?>
        <div class="max-w-7xl mx-auto px-4 mt-4 animate-fade-in-down">
            <div class="p-4 rounded-xl border <?= $flash['type'] == 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> text-center shadow-sm font-medium flex items-center justify-center gap-2">
                <i class="fas <?= $flash['type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <?= $flash['msg'] ?>
            </div>
        </div>
    <?php endif; ?>
<?php
}

function renderFooter() {
    $siteName = function_exists('getSetting') ? getSetting('site_name') : 'Septika';
    // Fallback Logo untuk Footer jika ingin pakai logo gambar juga (opsional)
    $logoImg = function_exists('getSetting') ? getSetting('site_logo') : '';
?>
    </main>
    <footer class="bg-white border-t border-pink-100 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto py-10 px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8 text-center md:text-left">
                <div>
                    <!-- Logo di Footer -->
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-3">
                        <?php if($logoImg): ?>
                            <img src="<?= $logoImg ?>" alt="Logo" class="h-8 w-auto">
                        <?php endif; ?>
                        <h3 class="font-serif text-xl font-bold text-primary"><?= $siteName ?></h3>
                    </div>
                    <p class="text-sm text-gray-500">Menyediakan souvenir aesthetic terbaik untuk momen spesial Anda.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-3">Links</h4>
                    <div class="flex flex-col gap-2 text-sm text-gray-500">
                        <a href="<?= BASE_URL ?>/products" class="hover:text-primary"><i class="fas fa-angle-right"></i> Katalog</a>
                        <a href="<?= BASE_URL ?>/about" class="hover:text-primary"><i class="fas fa-angle-right"></i> About Us</a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-3">Social</h4>
                    <div class="flex gap-4 justify-center md:justify-start">
                        <a href="#" class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-100 pt-6 text-center">
                <p class="text-xs text-gray-400">&copy; <?= date('Y') ?> <?= $siteName ?>. Made with <i class="fas fa-heart text-pink-400"></i></p>
            </div>
        </div>
    </footer>
    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const iconClass = type === 'success' ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500';
            const bgClass = type === 'success' ? 'bg-green-50 border-green-100' : 'bg-red-50 border-red-100';
            
            toast.className = `flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-xl shadow-xl border ${bgClass} toast-enter`;
            toast.innerHTML = `
                <div class="text-xl mr-3">
                    <i class="fas ${iconClass}"></i>
                </div>
                <div class="text-sm font-medium text-gray-700">${message}</div>
            `;
            container.appendChild(toast);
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

/* ==========================
   LAYOUT ADMIN (SIDEBAR)
   ========================== */
function renderAdminSidebar($title = '', $activePage = 'dashboard') {
    $siteName = function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Septika Admin') : 'Septika Admin';
    // Admin juga butuh favicon yang benar
    $faviconImg = function_exists('getSetting') ? getSetting('site_favicon') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
    
    <!-- Admin Favicon -->
    <?php if($faviconImg): ?>
        <link rel="icon" type="image/png" href="<?= $faviconImg ?>">
    <?php else: ?>
        <link rel="icon" href="data:,">
    <?php endif; ?>

    <?php include __DIR__ . '/../assets/assets.php'; ?>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 flex flex-col transition-all duration-300">
            <!-- Logo Area -->
            <div class="h-20 flex items-center justify-center border-b border-gray-800">
                <a href="<?= BASE_URL ?>/admin" class="font-serif text-xl font-bold tracking-wider text-white hover:text-pink-400 flex items-center gap-2">
                    <i class="fas fa-crown text-pink-500"></i> <?= $siteName ?>
                </a>
            </div>

            <!-- Menu Items -->
            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                
                <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Main Menu</p>
                
                <a href="<?= BASE_URL ?>/admin" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= $activePage == 'dashboard' ? 'bg-primary text-white shadow-lg shadow-pink-900/50' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <a href="<?= BASE_URL ?>/admin-orders" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= $activePage == 'orders' ? 'bg-primary text-white shadow-lg shadow-pink-900/50' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
                    <i class="fas fa-shopping-bag w-5 text-center"></i>
                    <span class="font-medium text-sm">Pesanan</span>
                </a>

                <a href="<?= BASE_URL ?>/admin-products" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= $activePage == 'products' ? 'bg-primary text-white shadow-lg shadow-pink-900/50' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
                    <i class="fas fa-box-open w-5 text-center"></i>
                    <span class="font-medium text-sm">Produk</span>
                </a>

                <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 mt-6">System</p>

                <a href="<?= BASE_URL ?>/admin-settings" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= $activePage == 'settings' ? 'bg-primary text-white shadow-lg shadow-pink-900/50' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
                    <i class="fas fa-cog w-5 text-center"></i>
                    <span class="font-medium text-sm">Pengaturan</span>
                </a>
                
                <a href="<?= BASE_URL ?>" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-external-link-alt w-5 text-center"></i>
                    <span class="font-medium text-sm">Lihat Website</span>
                </a>
            </div>

            <!-- Footer Sidebar -->
            <div class="p-4 border-t border-gray-800">
                <a href="<?= BASE_URL ?>/logout" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-800 text-red-400 hover:bg-red-600 hover:text-white transition-all group shadow-inner">
                    <i class="fas fa-sign-out-alt group-hover:rotate-180 transition-transform"></i>
                    <span class="font-bold text-sm">Logout</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
            <!-- Top Bar Admin -->
            <div class="flex justify-between items-center mb-8 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <?= $title ?>
                    </h2>
                    <p class="text-xs text-gray-500">Administrator Panel</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center text-primary font-bold shadow-sm">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="text-sm">
                        <p class="font-bold text-gray-700">Admin</p>
                        <p class="text-xs text-green-500 flex items-center gap-1"><i class="fas fa-circle text-[8px]"></i> Online</p>
                    </div>
                </div>
            </div>

            <!-- Flash Message Logic Admin -->
            <?php if (function_exists('getFlash') && ($flash = getFlash())): ?>
                <div class="mb-6 p-4 rounded-xl border <?= $flash['type'] == 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> flex items-center gap-3 shadow-sm font-medium">
                    <i class="fas <?= $flash['type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
                    <?= $flash['msg'] ?>
                </div>
            <?php endif; ?>
<?php
}

function renderAdminFooter() {
?>
        </main>
    </div> <!-- End Flex Container -->
</body>
</html>
<?php
}
?>