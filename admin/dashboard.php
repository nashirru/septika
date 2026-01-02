<?php
// admin/dashboard.php
requireAdmin();

$activePage = 'dashboard'; // Penanda sidebar

$productCount = 0;
$products = getProducts();
if($products) $productCount = count($products);

$orderCount = 0;
$orders = getAllOrders();
if($orders) $orderCount = count($orders);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <?php include __DIR__ . '/../assets/assets.php'; ?>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #111827; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #DB2777; }
        .dashboard-card { transition: all 0.3s ease; border: 1px solid #F3F4F6; }
        .dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border-color: #FBCFE8; }
    </style>
</head>
<body class="bg-[#F9FAFB] font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- PANGGIL SIDEBAR PARTIAL DI SINI -->
        <!-- Perhatikan pathnya berbeda sedikit karena ini di root admin -->
        <?php include __DIR__ . '/layout/sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <main class="flex-1 ml-64 overflow-x-hidden overflow-y-auto bg-[#F9FAFB] p-8">
            
            <div class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        Dashboard Ringkasan
                    </h2>
                    <p class="text-xs text-gray-500">Selamat datang kembali, Admin.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FFF0F5] flex items-center justify-center text-[#DB2777] font-bold shadow-sm border border-[#FBCFE8]">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="text-sm">
                        <p class="font-bold text-gray-700">Administrator</p>
                        <p class="text-xs text-green-500 flex items-center gap-1"><i class="fas fa-circle text-[6px]"></i> Online</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Produk -->
                <a href="<?= BASE_URL ?>/admin-products" class="dashboard-card bg-white p-6 rounded-2xl shadow-sm flex flex-col justify-between group h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Produk</p>
                            <p class="text-4xl font-bold text-gray-800 mt-2"><?= $productCount ?></p>
                        </div>
                        <div class="p-3 bg-pink-50 rounded-xl text-[#DB2777]">
                            <i class="fas fa-box text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex justify-between items-center text-xs font-bold text-gray-400 group-hover:text-[#DB2777] transition">
                        <span>KELOLA KATALOG</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <!-- Card Orders -->
                <a href="<?= BASE_URL ?>/admin-orders" class="dashboard-card bg-white p-6 rounded-2xl shadow-sm flex flex-col justify-between group h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pesanan Masuk</p>
                            <p class="text-4xl font-bold text-gray-800 mt-2"><?= $orderCount ?></p>
                        </div>
                        <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                            <i class="fas fa-shopping-bag text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex justify-between items-center text-xs font-bold text-gray-400 group-hover:text-purple-600 transition">
                        <span>LIHAT PESANAN</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <!-- Card Hero -->
                <a href="<?= BASE_URL ?>/admin-hero" class="dashboard-card bg-white p-6 rounded-2xl shadow-sm flex flex-col justify-between group h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tampilan Depan</p>
                            <p class="text-lg font-bold text-gray-800 mt-2">Hero & Banner</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                            <i class="fas fa-image text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex justify-between items-center text-xs font-bold text-gray-400 group-hover:text-blue-600 transition">
                        <span>UBAH HERO</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>

        </main>
    </div>
</body>
</html>