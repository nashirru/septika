<?php
// admin/dashboard.php
// Lokasi baru: /admin/dashboard.php (sejajar dengan folder pages)

requireAdmin();
renderHeader('Dashboard Admin');

$productCount = 0;
$products = getProducts();
if($products) $productCount = count($products);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500">Selamat datang di panel admin.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card Produk -->
        <a href="<?= BASE_URL ?>/admin-products" class="bg-white p-6 rounded-2xl shadow-sm border border-pink-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?= $productCount ?></p>
                </div>
                <div class="p-3 bg-pink-100 rounded-full text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-sm text-primary font-medium">Kelola Produk &rarr;</div>
        </a>

        <!-- Card Settings -->
        <a href="<?= BASE_URL ?>/admin-settings" class="bg-white p-6 rounded-2xl shadow-sm border border-pink-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pengaturan Web</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">Config</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-sm text-blue-600 font-medium">Ubah Info Web &rarr;</div>
        </a>
    </div>
</div>

<?php renderFooter(); ?>