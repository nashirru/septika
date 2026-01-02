<?php
// admin/layout/sidebar.php
// Sidebar Terpusat untuk semua halaman Admin

// Pastikan variabel $siteName dan $activePage tersedia
$siteName = function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Septika Admin') : 'Septika Admin';
$activePage = isset($activePage) ? $activePage : '';
?>

<!-- SIDEBAR DARK -->
<aside class="w-64 bg-[#111827] text-white flex-shrink-0 flex flex-col transition-all duration-300 h-full fixed left-0 top-0 z-30">
    
    <!-- Logo Header -->
    <div class="h-20 flex items-center justify-center border-b border-gray-800 bg-[#1F2937]">
        <a href="<?= BASE_URL ?>/admin" class="font-serif text-lg font-bold tracking-wider text-white hover:text-[#DB2777] flex items-center gap-2 transition">
            <i class="fas fa-crown text-[#DB2777]"></i> <?= $siteName ?>
        </a>
    </div>

    <!-- Menu Items -->
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar">
        
        <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Utama</p>
        
        <a href="<?= BASE_URL ?>/admin" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'dashboard' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-chart-line w-5 text-center"></i>
            <span class="font-medium text-sm">Dashboard</span>
        </a>

        <a href="<?= BASE_URL ?>/admin-orders" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'orders' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-shopping-bag w-5 text-center"></i>
            <span class="font-medium text-sm">Pesanan</span>
        </a>

        <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 mt-6">Tampilan Website</p>
        
        <!-- FITUR-FITUR BARU -->
        <a href="<?= BASE_URL ?>/admin-hero" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'hero' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-images w-5 text-center"></i>
            <span class="font-medium text-sm">Hero Banner</span>
        </a>
        
        <a href="<?= BASE_URL ?>/admin-testimonials" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'testimonials' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-star w-5 text-center"></i>
            <span class="font-medium text-sm">Testimoni</span>
        </a>

        <a href="<?= BASE_URL ?>/admin-custom" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'custom' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-magic w-5 text-center"></i>
            <span class="font-medium text-sm">Custom Showcase</span>
        </a>

        <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 mt-6">Sistem</p>

        <a href="<?= BASE_URL ?>/admin-products" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'products' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-box w-5 text-center"></i>
            <span class="font-medium text-sm">Produk</span>
        </a>

        <a href="<?= BASE_URL ?>/admin-contacts" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'contacts' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fab fa-whatsapp w-5 text-center"></i>
            <span class="font-medium text-sm">Kontak Admin</span>
        </a>

        <a href="<?= BASE_URL ?>/admin-settings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all <?= $activePage == 'settings' ? 'bg-[#DB2777] text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-cog w-5 text-center"></i>
            <span class="font-medium text-sm">Pengaturan</span>
        </a>
    </div>

    <!-- Logout -->
    <div class="p-4 border-t border-gray-800 bg-[#1F2937]">
        <a href="<?= BASE_URL ?>/logout" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-red-900/20 text-red-400 hover:bg-red-600 hover:text-white transition-all group shadow-inner">
            <i class="fas fa-sign-out-alt"></i>
            <span class="font-bold text-sm">Logout</span>
        </a>
    </div>
</aside>