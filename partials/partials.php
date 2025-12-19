<?php
// partials/partials.php

function renderHeader($title = '') {
    // Ambil Data dari Settings
    $siteName = getSetting('site_logo_text') ?: 'Souvenir.';
    $pageTitle = $title ? $title . ' - ' . getSetting('site_name') : getSetting('site_name');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <?php include __DIR__ . '/../assets/assets.php'; ?>
</head>
<body class="flex flex-col min-h-screen bg-pink-50">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-50 border-b border-pink-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= BASE_URL ?>" class="font-serif text-2xl font-bold text-primary tracking-wide">
                        <?= $siteName ?>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <?php if(isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/admin" class="text-primary font-bold">Dashboard</a>
                        <a href="<?= BASE_URL ?>/admin-products" class="text-gray-600 hover:text-primary">Produk</a>
                        <a href="<?= BASE_URL ?>/admin-settings" class="text-gray-600 hover:text-primary">Pengaturan</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>" class="text-gray-600 hover:text-primary font-medium">Home</a>
                        <a href="<?= BASE_URL ?>/products" class="text-gray-600 hover:text-primary font-medium">Katalog</a>
                        <a href="<?= BASE_URL ?>/about" class="text-gray-600 hover:text-primary font-medium">About Us</a>
                    <?php endif; ?>
                </div>

                <!-- Right Icons -->
                <div class="flex items-center space-x-4">
                    
                    <!-- Cart Icon -->
                    <a href="<?= BASE_URL ?>/cart" class="relative p-2 text-gray-600 hover:text-primary transition group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <?php if(getCartCount() > 0): ?>
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-primary rounded-full">
                                <?= getCartCount() ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- User Icon (Login/Profile) -->
                    <a href="<?= isAdmin() ? BASE_URL.'/admin' : BASE_URL.'/login' ?>" class="relative p-2 text-gray-600 hover:text-primary transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>

                    <?php if(isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/logout" class="text-xs text-red-500 font-medium ml-2 hover:underline">Logout</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-grow pt-20">
        <?php 
        $flash = getFlash();
        if ($flash): ?>
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="p-4 rounded-lg <?= $flash['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?> mb-4 text-center shadow-sm">
                    <?= $flash['msg'] ?>
                </div>
            </div>
        <?php endif; ?>
<?php
}

function renderFooter() {
    $email = getSetting('contact_email');
    $phone = getSetting('contact_phone');
    $siteName = getSetting('site_name');
?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-pink-200 mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <div>
                    <h3 class="font-serif text-xl font-bold text-primary mb-4"><?= getSetting('site_logo_text') ?></h3>
                    <p class="text-gray-500 text-sm"><?= getSetting('site_tagline') ?></p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700 mb-4">Link Cepat</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="<?= BASE_URL ?>/products" class="hover:text-primary">Katalog Produk</a></li>
                        <li><a href="<?= BASE_URL ?>/cart" class="hover:text-primary">Keranjang Belanja</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700 mb-4">Kontak</h4>
                    <p class="text-gray-500 text-sm"><?= $email ?></p>
                    <p class="text-gray-500 text-sm"><?= $phone ?></p>
                    <p class="text-gray-500 text-sm mt-2"><?= getSetting('address') ?></p>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-100 pt-8 text-center">
                <p class="text-xs text-gray-400">&copy; <?= date('Y') ?> <?= $siteName ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
<?php
}
?>