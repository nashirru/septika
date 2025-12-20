<?php
// pages/profile/profile.php
requireLogin();

$user = $_SESSION['user'];
$addresses = getUserAddresses($user['id']);
$orders = getUserOrders($user['id']);

if (isset($_GET['action']) && isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];
    $orderDetails = getOrderDetails($orderId);
    if ($orderDetails && $orderDetails['user_id'] == $user['id']) {
        if ($_GET['action'] == 'pay' && $orderDetails['status'] == 'pending') {
            updateOrderStatus($orderId, 'paid');
            setFlash("Pembayaran Berhasil! Pesanan diproses.", "success");
            redirect('/profile');
        } elseif ($_GET['action'] == 'complete' && $orderDetails['status'] == 'shipped') {
            updateOrderStatus($orderId, 'completed');
            setFlash("Terima kasih! Pesanan selesai.", "success");
            redirect('/profile');
        }
    }
}

renderHeader('Profil Saya');
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Header Profile -->
    <div class="flex items-center gap-6 mb-12">
        <div class="w-24 h-24 bg-gradient-to-br from-primary to-pink-400 rounded-full flex items-center justify-center text-white text-4xl font-bold shadow-xl shadow-pink-200 border-4 border-white">
            <i class="fas fa-user"></i>
        </div>
        <div>
            <h1 class="text-3xl font-serif font-bold text-gray-900">Halo, <?= $user['username'] ?>!</h1>
            <p class="text-gray-500 flex items-center gap-2 mt-1">
                <i class="fas fa-calendar-alt text-pink-400"></i> Member Setia Septika
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Kiri -->
        <div class="lg:col-span-1 space-y-8">
            <!-- Info Akun -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2 border-b pb-2">
                    <i class="fas fa-id-card text-primary"></i> Detail Akun
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-xs text-gray-400 uppercase font-bold tracking-wider">Username</label>
                        <p class="text-gray-800 font-medium bg-gray-50 p-2 rounded-lg mt-1"><?= $user['username'] ?></p>
                    </div>
                    <div>
                        <label class="text-xs text-gray-400 uppercase font-bold tracking-wider">Status</label>
                        <div class="mt-1">
                             <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold">
                                <i class="fas fa-check-circle"></i> Active Member
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Alamat -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2 border-b pb-2">
                    <i class="fas fa-map-marker-alt text-primary"></i> Alamat Tersimpan
                </h3>
                
                <?php if(empty($addresses)): ?>
                    <p class="text-sm text-gray-400 italic text-center py-4">Belum ada alamat tersimpan.</p>
                <?php else: ?>
                    <div class="space-y-4 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach($addresses as $addr): ?>
                            <div class="p-4 border rounded-xl relative <?= $addr['is_default'] ? 'border-primary bg-pink-50' : 'border-gray-100 hover:border-pink-200' ?>">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="font-bold text-sm text-gray-900"><?= $addr['recipient_name'] ?></p>
                                    <?php if($addr['is_default']): ?>
                                        <span class="text-[10px] bg-primary text-white px-2 py-0.5 rounded-full font-bold shadow-sm">Utama</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs text-gray-500 mb-2 flex items-center gap-1"><i class="fas fa-phone"></i> <?= $addr['phone_number'] ?></p>
                                <p class="text-xs text-gray-600 leading-relaxed border-t border-dashed border-gray-200 pt-2 mt-2">
                                    <?= $addr['full_address'] ?>, <?= $addr['district'] ?>, <?= $addr['city'] ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Riwayat Pesanan -->
        <div class="lg:col-span-2">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 min-h-[500px]">
                <h3 class="font-bold text-lg text-gray-800 mb-6 flex items-center gap-2 border-b pb-2">
                    <i class="fas fa-history text-primary"></i> Riwayat Pesanan
                </h3>

                <?php if(empty($orders)): ?>
                    <div class="text-center py-16 border-2 border-dashed border-gray-100 rounded-2xl">
                        <div class="text-5xl text-gray-200 mb-4"><i class="fas fa-shopping-bag"></i></div>
                        <p class="text-gray-400 mb-6 font-medium">Kamu belum pernah berbelanja.</p>
                        <a href="<?= BASE_URL ?>/products" class="btn-aesthetic bg-primary text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-pink-200 hover:bg-pink-700 transition">
                            <i class="fas fa-plus mr-1"></i> Mulai Belanja
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach($orders as $order): 
                            $details = getOrderDetails($order['id']);
                            
                            // Badge Logic
                            $statusColor = 'bg-gray-100 text-gray-600';
                            $statusIcon = 'fa-clock';
                            $statusLabel = ucfirst($order['status']);
                            
                            switch($order['status']) {
                                case 'pending': $statusColor = 'bg-yellow-100 text-yellow-700'; $statusIcon = 'fa-hourglass-half'; $statusLabel = 'Belum Dibayar'; break;
                                case 'paid': case 'printed': $statusColor = 'bg-blue-100 text-blue-700'; $statusIcon = 'fa-cogs'; $statusLabel = 'Diproses'; break;
                                case 'packed': $statusColor = 'bg-indigo-100 text-indigo-700'; $statusIcon = 'fa-box'; $statusLabel = 'Dikemas'; break;
                                case 'shipped': $statusColor = 'bg-purple-100 text-purple-700'; $statusIcon = 'fa-truck'; $statusLabel = 'Dikirim'; break;
                                case 'completed': $statusColor = 'bg-green-100 text-green-700'; $statusIcon = 'fa-check-circle'; $statusLabel = 'Selesai'; break;
                                case 'cancelled': $statusColor = 'bg-red-100 text-red-700'; $statusIcon = 'fa-times-circle'; $statusLabel = 'Dibatalkan'; break;
                            }
                        ?>
                            <div class="border border-gray-100 rounded-xl overflow-hidden hover:shadow-md transition bg-white">
                                <!-- Order Header -->
                                <div class="bg-gray-50 px-5 py-4 flex flex-wrap justify-between items-center gap-3">
                                    <div class="flex items-center gap-6">
                                        <div>
                                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Invoice</p>
                                            <p class="text-sm font-mono font-bold text-gray-800">#<?= $order['invoice_number'] ?></p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Tanggal</p>
                                            <p class="text-sm text-gray-600 font-medium"><?= date('d M Y', strtotime($order['created_at'])) ?></p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColor ?> flex items-center gap-1.5">
                                        <i class="fas <?= $statusIcon ?>"></i> <?= $statusLabel ?>
                                    </span>
                                </div>

                                <!-- Order Items Preview -->
                                <div class="p-5">
                                    <div class="space-y-3 mb-5">
                                        <?php foreach($details['items'] as $item): ?>
                                            <div class="flex justify-between items-center">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-2 h-2 rounded-full bg-pink-300"></div>
                                                    <div>
                                                        <p class="text-sm font-bold text-gray-800"><?= $item['product_name'] ?></p>
                                                        <p class="text-xs text-gray-500"><?= $item['qty'] ?> x <?= formatRupiah($item['product_price']) ?></p>
                                                    </div>
                                                </div>
                                                <p class="text-sm font-medium text-gray-900"><?= formatRupiah($item['product_price'] * $item['qty']) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                                        <div>
                                            <p class="text-xs text-gray-500 font-bold uppercase">Total Belanja</p>
                                            <p class="text-lg font-bold text-primary"><?= formatRupiah($order['total_amount']) ?></p>
                                        </div>
                                        
                                        <!-- Actions -->
                                        <div>
                                            <?php if($order['status'] == 'pending'): ?>
                                                <a href="<?= BASE_URL ?>/profile?action=pay&order_id=<?= $order['id'] ?>" onclick="return confirm('Bayar pesanan ini?')" class="btn-aesthetic bg-primary text-white text-xs px-5 py-2.5 rounded-full font-bold hover:bg-pink-700 shadow-lg shadow-pink-200 transition">
                                                    <i class="fas fa-wallet mr-1"></i> Bayar Sekarang
                                                </a>
                                            <?php elseif($order['status'] == 'shipped'): ?>
                                                <a href="<?= BASE_URL ?>/profile?action=complete&order_id=<?= $order['id'] ?>" onclick="return confirm('Pesanan diterima?')" class="btn-aesthetic bg-green-500 text-white text-xs px-5 py-2.5 rounded-full font-bold hover:bg-green-600 shadow-lg shadow-green-200 transition">
                                                    <i class="fas fa-check mr-1"></i> Pesanan Diterima
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php renderFooter(); ?>