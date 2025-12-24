<?php
// admin/orders/orders.php
requireAdmin();

// --- 1. Handle Update Status Action ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $act = $_GET['action'];
    
    $statusMap = [
        'mark_printed' => 'printed',
        'mark_packed'  => 'packed',
        'mark_shipped' => 'shipped',
        'mark_paid'    => 'paid',
        'mark_complete'=> 'completed',
        'cancel'       => 'cancelled'
    ];
    
    if (isset($statusMap[$act])) {
        $orderInfo = getOrderDetails($id);
        if($orderInfo) {
            updateOrderStatus($id, $statusMap[$act]);
            setFlash("Status pesanan #{$orderInfo['invoice_number']} diperbarui!", "success");
        }
    }
    
    $redirectUrl = "/admin-orders";
    $queryParams = [];
    if(isset($_GET['page'])) $queryParams['page'] = $_GET['page'];
    if(isset($_GET['status'])) $queryParams['status'] = $_GET['status'];
    if(isset($_GET['search'])) $queryParams['search'] = $_GET['search'];
    
    if(!empty($queryParams)) {
        $redirectUrl .= "?" . http_build_query($queryParams);
    }
    
    redirect($redirectUrl);
}

// --- 2. Filter Parameters ---
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// --- 3. Fetch Data Advanced ---
$result = getAdminOrdersAdvanced($page, $limit, $search, $status, $startDate, $endDate);
$orders = $result['data'];
$totalData = $result['total_data'];
$totalPages = $result['total_pages'];

renderAdminSidebar('Kelola Pesanan', 'orders');
?>

<!-- FILTER & TOOLBAR -->
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="<?= BASE_URL ?>/admin-orders" class="space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            
            <!-- Kiri: Search & Limit -->
            <div class="flex flex-1 w-full gap-4">
                <div class="relative w-full md:w-64">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari invoice, nama, hp..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 focus:ring-primary focus:border-primary text-sm shadow-sm">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                
                <select name="limit" onchange="this.form.submit()" class="w-20 py-2.5 rounded-xl border border-gray-300 focus:ring-primary focus:border-primary text-sm shadow-sm bg-white">
                    <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                    <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                    <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                    <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                </select>
            </div>

            <!-- Kanan: Date Filter & Reset -->
            <div class="flex items-center gap-2 w-full md:w-auto">
                <input type="date" name="start_date" value="<?= $startDate ?>" class="py-2.5 px-3 rounded-xl border border-gray-300 text-sm focus:ring-primary focus:border-primary shadow-sm">
                <span class="text-gray-400">-</span>
                <input type="date" name="end_date" value="<?= $endDate ?>" class="py-2.5 px-3 rounded-xl border border-gray-300 text-sm focus:ring-primary focus:border-primary shadow-sm">
                
                <button type="submit" class="bg-gray-900 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow hover:bg-black transition">
                    <i class="fas fa-filter"></i>
                </button>
                
                <a href="<?= BASE_URL ?>/admin-orders" class="bg-white border border-gray-300 text-gray-600 px-4 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-gray-50 transition" title="Reset Filter">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </div>

        <!-- Status Tabs -->
        <div class="flex overflow-x-auto pb-2 border-b border-gray-200 gap-1 pt-2">
            <?php 
            $statuses = [
                'all' => 'Semua', 
                'pending' => 'Belum Bayar', 
                'paid' => 'Belum Dicetak', // Admin sees "Belum Dicetak" instead of Paid
                'printed' => 'Sudah Dicetak', 
                'packed' => 'Dikemas', 
                'shipped' => 'Dikirim', 
                'completed' => 'Selesai', 
                'cancelled' => 'Batal'
            ];
            foreach($statuses as $k => $label): 
                $isActive = $status === $k;
            ?>
                <button type="submit" name="status" value="<?= $k ?>" class="whitespace-nowrap px-4 py-2 rounded-lg text-sm font-bold transition-all <?= $isActive ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:bg-gray-100' ?>">
                    <?= $label ?>
                </button>
            <?php endforeach; ?>
        </div>
    </form>
</div>

<!-- ACTION BAR: CETAK RESI BATCH -->
<?php if($status === 'paid' && !empty($orders)): ?>
<div class="mb-6 animate-fade-in-up">
    <div class="bg-indigo-50 border border-indigo-100 p-4 rounded-xl flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
                <i class="fas fa-print text-xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-indigo-900">Siap Cetak Resi</h4>
                <p class="text-xs text-indigo-600">Ada <?= count($orders) ?> pesanan yang belum dicetak resinya.</p>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/index.php?route=admin-print-resi&action=print_batch" target="_blank" onclick="setTimeout(function(){ location.reload(); }, 3000);" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak Semua & Proses
        </a>
    </div>
</div>
<?php endif; ?>

<!-- ORDERS LIST -->
<div class="space-y-6">
    <?php if(empty($orders)): ?>
        <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
            <div class="text-6xl text-gray-200 mb-4"><i class="fas fa-folder-open"></i></div>
            <p class="text-gray-500 font-medium">Tidak ada pesanan ditemukan dengan filter ini.</p>
        </div>
    <?php else: ?>
        <?php foreach($orders as $o): 
            $hasPO = $o['has_preorder'];
            
            // Status Logic ADMIN FLOW
            $statusBadge = '';
            $bgColor = 'bg-white';
            
            switch($o['status']) {
                case 'pending':
                    $statusBadge = '<span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-clock"></i> Belum Dibayar</span>';
                    break;
                case 'paid':
                    // Status Paid di Admin = Belum Dicetak
                    $statusBadge = '<span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-bold animate-pulse"><i class="fas fa-print"></i> Belum Dicetak</span>';
                    if($hasPO) $statusBadge .= ' <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-bold ml-1">Barang PO</span>';
                    break;
                case 'printed':
                    $statusBadge = '<span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-check"></i> Sudah Dicetak</span>';
                    if($hasPO) $statusBadge .= ' <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-bold ml-1">PO</span>';
                    break;
                case 'packed':
                    $statusBadge = '<span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-box"></i> Dikemas</span>';
                    break;
                case 'shipped':
                    $statusBadge = '<span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-shipping-fast"></i> Dikirim</span>';
                    break;
                case 'completed':
                    $statusBadge = '<span class="bg-green-50 text-green-700 border border-green-200 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-check-circle"></i> Selesai</span>';
                    $bgColor = 'bg-gray-50/50';
                    break;
                case 'cancelled':
                    $statusBadge = '<span class="bg-red-50 text-red-700 border border-red-200 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-times"></i> Batal</span>';
                    $bgColor = 'bg-red-50/10';
                    break;
            }
        ?>
            <!-- Order Card -->
            <div class="<?= $bgColor ?> rounded-2xl shadow-sm border border-gray-200 overflow-hidden transition hover:shadow-md">
                
                <!-- Card Header -->
                <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap justify-between items-center gap-4 bg-gray-50/80">
                    <div class="flex items-center gap-4">
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Invoice</p>
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-gray-800 text-lg"><?= $o['invoice_number'] ?></span>
                                <button onclick="navigator.clipboard.writeText('<?= $o['invoice_number'] ?>')" class="text-gray-400 hover:text-primary transition" title="Copy"><i class="fas fa-copy"></i></button>
                            </div>
                        </div>
                        <div class="hidden md:block h-8 w-px bg-gray-300"></div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Tanggal</p>
                            <p class="text-sm font-medium text-gray-600"><?= date('d M Y H:i', strtotime($o['created_at'])) ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <?= $statusBadge ?>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Column 1: Items -->
                    <div class="lg:col-span-2 space-y-4">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Item Pesanan</p>
                        <?php foreach($o['items'] as $item): ?>
                            <div class="flex items-start gap-4 p-3 rounded-xl border border-gray-100 bg-white hover:border-pink-100 transition">
                                <!-- Product Image -->
                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                    <img src="<?= $item['image'] ?? 'https://via.placeholder.com/100' ?>" class="w-full h-full object-cover">
                                </div>
                                
                                <div class="flex-1">
                                    <div class="flex justify-between">
                                        <h4 class="font-bold text-gray-800 text-sm">
                                            <?= $item['product_name'] ?>
                                            <?php if($item['is_preorder']): ?>
                                                <span class="text-[10px] bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded ml-1 font-bold">PO</span>
                                            <?php endif; ?>
                                        </h4>
                                        <span class="text-sm font-medium text-gray-900"><?= formatRupiah($item['product_price'] * $item['qty']) ?></span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1"><?= $item['qty'] ?> x <?= formatRupiah($item['product_price']) ?></p>
                                    
                                    <!-- Custom Notes Display -->
                                    <?php if($item['custom_note'] || $item['custom_image']): ?>
                                        <div class="mt-2 bg-yellow-50 p-2 rounded text-[11px] text-yellow-800 border border-yellow-100">
                                            <?php if($item['custom_note']): ?>
                                                <div class="flex gap-1 mb-1"><i class="fas fa-sticky-note mt-0.5"></i> <span><strong>Note:</strong> <?= $item['custom_note'] ?></span></div>
                                            <?php endif; ?>
                                            <?php if($item['custom_image']): ?>
                                                <div class="flex gap-1">
                                                    <i class="fas fa-image mt-0.5"></i> 
                                                    <span><strong>Custom File:</strong> <a href="<?= BASE_URL ?>/uploads/custom/<?= $item['custom_image'] ?>" target="_blank" class="underline text-blue-600">Lihat Gambar</a></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 2: Shipping & Total & Actions -->
                    <div class="space-y-6 border-l border-gray-100 lg:pl-6">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Info Pengiriman</p>
                            <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                                <p class="font-bold text-gray-900 mb-1"><?= $o['shipping_name'] ?></p>
                                <p class="mb-1 flex items-center gap-2"><i class="fas fa-phone text-xs"></i> <?= $o['shipping_phone'] ?></p>
                                <p class="leading-relaxed text-xs"><?= $o['shipping_address'] ?></p>
                            </div>
                        </div>
                        
                        <div class="border-t border-dashed border-gray-200 pt-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-500">Total Tagihan</span>
                                <span class="text-xl font-bold text-primary"><?= formatRupiah($o['total_amount']) ?></span>
                            </div>
                            <div class="text-right mb-4">
                                <span class="text-xs text-gray-400">Termasuk pajak & biaya admin</span>
                            </div>

                            <!-- DIRECT ACTION BUTTONS -->
                            <div class="flex flex-col gap-2">
                                <?php if($o['status'] == 'pending'): ?>
                                    <a href="?action=mark_paid&id=<?= $o['id'] ?>" onclick="return confirm('Konfirmasi pembayaran manual?')" class="w-full bg-green-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-600 text-center transition shadow-sm">
                                        Konfirmasi Bayar
                                    </a>
                                <?php endif; ?>
                                
                                <!-- TOMBOL ADMIN UNTUK STATUS PAID (BELUM DICETAK) -->
                                <?php if($o['status'] == 'paid'): ?>
                                    <!-- Aksi Individual -->
                                    <a href="<?= BASE_URL ?>/index.php?route=admin-print-resi&action=print_single&order_id=<?= $o['id'] ?>" target="_blank" onclick="setTimeout(function(){ location.reload(); }, 2000);" class="w-full bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-indigo-600 text-center transition shadow-sm flex items-center justify-center gap-2">
                                        <i class="fas fa-print"></i> Cetak & Proses
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($o['status'] == 'printed'): ?>
                                    <a href="?action=mark_packed&id=<?= $o['id'] ?>" class="w-full bg-purple-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-purple-600 text-center transition shadow-sm">
                                        Mulai Packing
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($o['status'] == 'packed'): ?>
                                    <a href="?action=mark_shipped&id=<?= $o['id'] ?>" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 text-center transition shadow-sm">
                                        Kirim Barang
                                    </a>
                                <?php endif; ?>
                                
                                <?php if(!in_array($o['status'], ['cancelled', 'completed', 'shipped'])): ?>
                                    <a href="?action=cancel&id=<?= $o['id'] ?>" onclick="return confirm('Yakin batalkan pesanan ini?')" class="w-full border border-red-200 text-red-500 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-50 text-center transition">
                                        Batalkan
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- PAGINATION -->
<?php if($totalPages > 1): ?>
<div class="mt-8 flex justify-center">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-2 flex items-center gap-2">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page-1 ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-600 transition">
                <i class="fas fa-chevron-left"></i>
            </a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>" 
               class="w-8 h-8 flex items-center justify-center rounded-lg text-sm font-bold transition <?= $i == $page ? 'bg-primary text-white shadow-lg shadow-pink-200' : 'text-gray-600 hover:bg-gray-100' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if($page < $totalPages): ?>
            <a href="?page=<?= $page+1 ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-600 transition">
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="text-center mt-4 text-xs text-gray-400">
    Menampilkan <?= count($orders) ?> dari <?= $totalData ?> total pesanan.
</div>

<?php renderAdminFooter(); ?>