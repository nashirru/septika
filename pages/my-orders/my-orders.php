<?php
// pages/my-orders/my-orders.php
requireLogin();

// Handle Actions (Pay Dummy & Complete Order)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $orderId = $_GET['id'];
    $order = getOrderDetails($orderId);
    
    // Validasi kepemilikan
    if ($order && $order['user_id'] == $_SESSION['user']['id']) {
        if ($_GET['action'] == 'pay' && $order['status'] == 'pending') {
            // Dummy Payment Logic
            updateOrderStatus($orderId, 'paid');
            setFlash("Pembayaran Berhasil! Pesanan sedang diproses.", "success");
            redirect('/my-orders');
        } 
        elseif ($_GET['action'] == 'complete' && $order['status'] == 'shipped') {
            // User Finish Order
            updateOrderStatus($orderId, 'completed');
            setFlash("Terima kasih! Pesanan selesai.", "success");
            redirect('/my-orders');
        }
    }
}

renderHeader('Pesanan Saya');
$orders = getUserOrders($_SESSION['user']['id']);
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-serif font-bold text-gray-900 mb-8">Riwayat Pesanan</h1>

    <?php if(empty($orders)): ?>
        <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-gray-300">
            <p class="text-gray-500">Belum ada pesanan.</p>
            <a href="<?= BASE_URL ?>/products" class="text-primary font-bold hover:underline mt-2 inline-block">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach($orders as $order): 
                $details = getOrderDetails($order['id']);
                
                // Status Badge Logic
                $statusColor = 'bg-gray-100 text-gray-600';
                $statusLabel = ucfirst($order['status']);
                
                switch($order['status']) {
                    case 'pending': 
                        $statusColor = 'bg-yellow-100 text-yellow-700'; 
                        $statusLabel = 'Belum Dibayar';
                        break;
                    case 'paid': 
                    case 'printed': 
                        $statusColor = 'bg-blue-100 text-blue-700'; 
                        $statusLabel = 'Diproses'; // User melihat "Diproses"
                        break;
                    case 'packed': 
                        $statusColor = 'bg-indigo-100 text-indigo-700'; 
                        $statusLabel = 'Dikemas';
                        break;
                    case 'shipped': 
                        $statusColor = 'bg-purple-100 text-purple-700'; 
                        $statusLabel = 'Dikirim';
                        break;
                    case 'completed': 
                        $statusColor = 'bg-green-100 text-green-700'; 
                        $statusLabel = 'Selesai';
                        break;
                    case 'cancelled': 
                        $statusColor = 'bg-red-100 text-red-700'; 
                        $statusLabel = 'Dibatalkan';
                        break;
                }
            ?>
                <div class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden">
                    <!-- Header Card -->
                    <div class="bg-pink-50/50 px-6 py-4 flex flex-wrap justify-between items-center gap-4 border-b border-pink-100">
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Nomor Invoice</p>
                            <p class="font-mono text-gray-900 font-bold"><?= $order['invoice_number'] ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Tanggal</p>
                            <p class="text-gray-900"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></p>
                        </div>
                        <div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColor ?>">
                                <?= $statusLabel ?>
                            </span>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="p-6">
                        <div class="space-y-4 mb-6">
                            <?php foreach($details['items'] as $item): ?>
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-bold text-gray-800"><?= $item['product_name'] ?></h4>
                                        <p class="text-sm text-gray-500"><?= $item['qty'] ?> x <?= formatRupiah($item['product_price']) ?></p>
                                        <?php if($item['custom_note']): ?>
                                            <p class="text-xs text-primary mt-1">Note: <?= $item['custom_note'] ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="font-medium text-gray-900">
                                        <?= formatRupiah($item['product_price'] * $item['qty']) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 pt-4">
                            <div>
                                <p class="text-sm text-gray-500">Total Pembayaran</p>
                                <p class="text-xl font-bold text-primary"><?= formatRupiah($order['total_amount']) ?></p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-3">
                                <?php if($order['status'] == 'pending'): ?>
                                    <a href="<?= BASE_URL ?>/my-orders?action=pay&id=<?= $order['id'] ?>" onclick="return confirm('Simulasi: Anda akan membayar pesanan ini?')" class="btn-aesthetic bg-primary text-white px-6 py-2 rounded-lg font-bold shadow-md hover:bg-primary-hover">
                                        Bayar Sekarang
                                    </a>
                                <?php elseif($order['status'] == 'shipped'): ?>
                                    <a href="<?= BASE_URL ?>/my-orders?action=complete&id=<?= $order['id'] ?>" onclick="return confirm('Pesanan sudah diterima dengan baik?')" class="btn-aesthetic bg-green-500 text-white px-6 py-2 rounded-lg font-bold shadow-md hover:bg-green-600">
                                        Pesanan Diterima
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

<?php renderFooter(); ?>