<?php
// admin/dashboard.php
requireAdmin();
renderAdminSidebar('Dashboard', 'dashboard'); // Panggil layout sidebar

$productCount = 0;
$products = getProducts();
if($products) $productCount = count($products);

$orderCount = 0;
$orders = getAllOrders();
if($orders) $orderCount = count($orders);
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Card Produk -->
    <a href="<?= BASE_URL ?>/admin-products" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Produk</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= $productCount ?></p>
            </div>
            <div class="p-4 bg-pink-50 rounded-2xl text-primary group-hover:bg-primary group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-50 flex justify-between items-center">
            <span class="text-sm font-medium text-gray-600">Lihat Semua</span>
            <span class="text-primary text-xl">&rarr;</span>
        </div>
    </a>

    <!-- Card Orders -->
    <a href="<?= BASE_URL ?>/admin-orders" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Pesanan Masuk</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= $orderCount ?></p>
            </div>
            <div class="p-4 bg-purple-50 rounded-2xl text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-50 flex justify-between items-center">
            <span class="text-sm font-medium text-gray-600">Proses Pesanan</span>
            <span class="text-purple-600 text-xl">&rarr;</span>
        </div>
    </a>

    <!-- Card Settings -->
    <a href="<?= BASE_URL ?>/admin-settings" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Pengaturan</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">Config</p>
            </div>
            <div class="p-4 bg-blue-50 rounded-2xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-50 flex justify-between items-center">
            <span class="text-sm font-medium text-gray-600">Ubah Konfigurasi</span>
            <span class="text-blue-600 text-xl">&rarr;</span>
        </div>
    </a>
</div>

<?php renderAdminFooter(); ?>