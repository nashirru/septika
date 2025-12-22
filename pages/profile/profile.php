<?php
// pages/profile/profile.php
requireLogin();

// --- PERBAIKAN PATH CONFIG MIDTRANS ---
// Script akan mencari midtrans_config.php di folder 'config/' dulu, baru di root.
if (file_exists(__DIR__ . '/../../config/midtrans_config.php')) {
    require_once __DIR__ . '/../../config/midtrans_config.php';
} elseif (file_exists(__DIR__ . '/../../midtrans_config.php')) {
    require_once __DIR__ . '/../../midtrans_config.php';
} else {
    // Stop jika file benar-benar tidak ada
    die("Error Critical: File midtrans_config.php tidak ditemukan. Pastikan file ada di folder 'config/'.");
}

$user = $_SESSION['user'];
$userId = $user['id'];

// --- Get Settings for WA ---
$adminPhone = getSetting('contact_phone'); 
$waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $adminPhone));
$waTemplateRaw = getSetting('wa_template') ?: 'Halo Admin, saya ingin bertanya mengenai pesanan {invoice}.';
$waLabel = getSetting('wa_btn_label') ?: 'Hubungi Admin';

// --- LOGIC: Handle Actions (Check Status, Complete Order, etc) ---

if (isset($_GET['action']) && isset($_GET['order_id'])) {
    $orderId = (int)$_GET['order_id'];
    $orderDetails = getOrderDetails($orderId);
    
    if ($orderDetails && $orderDetails['user_id'] == $userId) {
        
        // A. LOGIKA BARU: CEK STATUS KE MIDTRANS (Manual Trigger)
        if ($_GET['action'] == 'check_status') {
            try {
                // Panggil API Midtrans untuk cek status transaksi real-time
                $status = \Midtrans\Transaction::status($orderId);
                $transaction = $status->transaction_status;
                $type = $status->payment_type;
                $midtransId = $status->transaction_id;
                
                // Update Database menggunakan fungsi yang sama dengan notifikasi
                // (Pastikan fungsi updateOrderStatusMidtrans ada di functions.php)
                updateOrderStatusMidtrans($orderId, $transaction, $type, $midtransId);
                
                setFlash("Status pembayaran berhasil diperbarui: " . strtoupper($transaction), "success");
            } catch (\Exception $e) {
                // Jika error (misal belum ada transaksi di Midtrans), biarkan saja
                setFlash("Belum ada data transaksi atau status tidak berubah.", "warning");
            }
            redirect('/profile');
        }

        // B. Logika Selesaikan Pesanan (Diterima)
        if ($_GET['action'] == 'complete' && $orderDetails['status'] == 'shipped') {
            updateOrderStatus($orderId, 'completed');
            setFlash("Terima kasih! Pesanan selesai.", "success");
            redirect('/profile');
        }
    }
}

// 2. Update Password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $oldPass = $_POST['old_password'];
    $newPass = $_POST['new_password'];
    
    global $conn;
    $q = $conn->query("SELECT password FROM users WHERE id = $userId");
    $currUser = $q->fetch_assoc();
    
    if (password_verify($oldPass, $currUser['password'])) {
        $newHash = password_hash($newPass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$newHash' WHERE id = $userId");
        setFlash("Password berhasil diperbarui!", "success");
    } else {
        setFlash("Password lama salah.", "error");
    }
    redirect('/profile');
}

// 3. Delete Address
if (isset($_GET['del_addr'])) {
    global $conn;
    $addrId = (int)$_GET['del_addr'];
    $conn->query("DELETE FROM addresses WHERE id = $addrId AND user_id = $userId");
    setFlash("Alamat dihapus.", "success");
    redirect('/profile');
}

// --- Fetch Data ---
$addresses = getUserAddresses($userId);
$orders = getUserOrders($userId);

renderHeader('Profil Saya');
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    
    <!-- Profile Header -->
    <div class="flex flex-col md:flex-row items-center gap-6 mb-10 animate-fade-in-up">
        <div class="relative group">
            <div class="w-20 h-20 md:w-24 md:h-24 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 text-3xl md:text-4xl border-4 border-white shadow-lg overflow-hidden">
                <i class="fas fa-user"></i>
            </div>
            <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-500 border-2 border-white rounded-full"></div>
        </div>
        <div class="text-center md:text-left">
            <h1 class="text-2xl md:text-3xl font-serif font-bold text-gray-900"><?= htmlspecialchars($user['username']) ?></h1>
            <p class="text-gray-500 text-sm mt-1">Member sejak <?= date('Y') ?></p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Navigation -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                <nav class="flex lg:flex-col overflow-x-auto lg:overflow-visible" id="profileTabs">
                    <button onclick="switchTab('orders')" class="tab-btn active flex items-center gap-3 px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 hover:text-primary transition-all whitespace-nowrap border-b lg:border-b-0 lg:border-l-4 border-transparent w-full text-left">
                        <i class="fas fa-shopping-bag w-5 text-center"></i>
                        Pesanan Saya
                    </button>
                    <button onclick="switchTab('addresses')" class="tab-btn flex items-center gap-3 px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 hover:text-primary transition-all whitespace-nowrap border-b lg:border-b-0 lg:border-l-4 border-transparent w-full text-left">
                        <i class="fas fa-map-marker-alt w-5 text-center"></i>
                        Atur Alamat
                    </button>
                    <button onclick="switchTab('credentials')" class="tab-btn flex items-center gap-3 px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 hover:text-primary transition-all whitespace-nowrap border-b lg:border-b-0 lg:border-l-4 border-transparent w-full text-left">
                        <i class="fas fa-key w-5 text-center"></i>
                        Kredensial
                    </button>
                    
                    <!-- Link WA Umum -->
                    <a href="https://wa.me/<?= $waNumber ?>" target="_blank" class="flex items-center gap-3 px-6 py-4 text-sm font-bold text-gray-600 hover:bg-green-50 hover:text-green-600 transition-all whitespace-nowrap border-b lg:border-b-0 lg:border-l-4 border-transparent w-full text-left">
                        <i class="fab fa-whatsapp w-5 text-center text-lg"></i>
                        <?= $waLabel ?>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="flex-1 min-h-[500px]">
            
            <!-- SECTION 1: PESANAN SAYA -->
            <div id="tab-orders" class="tab-content block space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-box-open text-primary"></i> Riwayat Pesanan
                </h2>

                <?php if(empty($orders)): ?>
                    <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-200">
                        <div class="text-gray-200 text-5xl mb-4"><i class="fas fa-shopping-basket"></i></div>
                        <p class="text-gray-500 font-medium">Belum ada pesanan aktif.</p>
                        <a href="<?= BASE_URL ?>/products" class="mt-4 inline-block text-primary font-bold hover:underline">Mulai Belanja &rarr;</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach($orders as $order): 
                            $details = getOrderDetails($order['id']);
                            
                            // Status Config
                            $statusConfig = [
                                'pending' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'label' => 'Belum Dibayar'],
                                'paid' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'Diproses'],
                                'printed' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'Diproses'],
                                'packed' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'label' => 'Dikemas'],
                                'shipped' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'label' => 'Dikirim'],
                                'completed' => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'label' => 'Selesai'],
                                'cancelled' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'label' => 'Dibatalkan'],
                            ];
                            $s = $statusConfig[$order['status']] ?? $statusConfig['pending'];
                            
                            // Generate WA Link
                            $msg = str_replace('{invoice}', $order['invoice_number'], $waTemplateRaw);
                            $waMsg = urlencode($msg);
                            $waLink = "https://wa.me/{$waNumber}?text={$waMsg}";

                            // Extract Note Logic
                            $addrString = $order['shipping_address'];
                            $noteDisplay = null;
                            if (preg_match('/\[Catatan Pesanan: (.*?)\]/', $addrString, $matches)) {
                                $noteDisplay = $matches[1];
                            }
                        ?>
                            <!-- Order Card -->
                            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition relative group">
                                
                                <!-- Header Card -->
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-gray-50 rounded-lg text-gray-500">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider"><?= date('d M Y', strtotime($order['created_at'])) ?></p>
                                            <p class="text-sm font-bold text-gray-900"><?= $order['invoice_number'] ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $s['bg'] ?> <?= $s['text'] ?>">
                                            <?= $s['label'] ?>
                                        </span>
                                        
                                        <!-- Three Dots Menu -->
                                        <div class="relative" x-data="{ open: false }">
                                            <button onclick="toggleMenu('menu-<?= $order['id'] ?>')" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div id="menu-<?= $order['id'] ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-10 py-1 overflow-hidden animate-fade-in-up">
                                                <a href="<?= $waLink ?>" target="_blank" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-600 hover:bg-gray-50 hover:text-green-600 transition">
                                                    <i class="fab fa-whatsapp"></i> <?= $waLabel ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Note -->
                                <?php if($noteDisplay): ?>
                                <div class="mb-4 text-xs text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                    <p class="font-bold text-primary mb-1"><i class="fas fa-sticky-note"></i> Catatan:</p>
                                    <p class="font-medium text-gray-800">"<?= htmlspecialchars($noteDisplay) ?>"</p>
                                </div>
                                <?php endif; ?>

                                <!-- Items List -->
                                <div class="border-t border-dashed border-gray-100 py-4 space-y-4">
                                    <?php foreach($details['items'] as $item): 
                                        $prodData = getProductById($item['product_id']);
                                        $imgSrc = $prodData['image'] ?? 'https://via.placeholder.com/100';
                                    ?>
                                        <div class="flex gap-4 items-start">
                                            <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                                <img src="<?= $imgSrc ?>" alt="<?= $item['product_name'] ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start">
                                                    <h4 class="text-sm font-bold text-gray-800 line-clamp-2"><?= $item['product_name'] ?></h4>
                                                    <p class="text-sm font-medium text-gray-900 whitespace-nowrap"><?= formatRupiah($item['product_price'] * $item['qty']) ?></p>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1"><?= $item['qty'] ?> x <?= formatRupiah($item['product_price']) ?></p>
                                                <?php if($item['custom_note']): ?>
                                                    <p class="text-xs text-primary mt-1 flex items-start gap-1">
                                                        <i class="fas fa-sticky-note mt-0.5"></i> <?= $item['custom_note'] ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Footer: Total & Actions -->
                                <div class="flex justify-between items-center pt-4 mt-2 border-t border-gray-100">
                                    <div>
                                        <p class="text-xs text-gray-400">Total Tagihan</p>
                                        <p class="text-lg font-bold text-gray-900"><?= formatRupiah($order['total_amount']) ?></p>
                                    </div>
                                    
                                    <div class="flex gap-2">
                                        <?php if($order['status'] == 'pending'): ?>
                                            <!-- TOMBOL REFRESH STATUS (BARU) -->
                                            <a href="?action=check_status&order_id=<?= $order['id'] ?>" class="bg-gray-100 text-gray-600 text-sm px-4 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition flex items-center gap-2" title="Cek Status Pembayaran">
                                                <i class="fas fa-sync-alt"></i> 
                                            </a>

                                            <!-- TOMBOL BAYAR -->
                                            <a href="<?= BASE_URL ?>/pay?order_id=<?= $order['id'] ?>" class="bg-primary text-white text-sm px-5 py-2.5 rounded-xl font-bold hover:bg-pink-700 transition shadow-lg shadow-pink-200 flex items-center gap-2">
                                                <i class="fas fa-wallet"></i> Bayar
                                            </a>
                                        <?php elseif($order['status'] == 'shipped'): ?>
                                            <a href="?action=complete&order_id=<?= $order['id'] ?>" onclick="return confirm('Pesanan diterima?')" class="bg-green-500 text-white text-sm px-5 py-2.5 rounded-xl font-bold hover:bg-green-600 transition shadow-lg shadow-green-200 flex items-center gap-2">
                                                <i class="fas fa-check-circle"></i> Pesanan Diterima
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- SECTION 2: ALAMAT (Sama seperti sebelumnya) -->
            <div id="tab-addresses" class="hidden tab-content space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-map-marked-alt text-primary"></i> Buku Alamat
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($addresses as $addr): ?>
                        <div class="bg-white border border-gray-200 rounded-xl p-5 relative group hover:border-primary transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-gray-900"><?= $addr['recipient_name'] ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?= $addr['phone_number'] ?></p>
                                </div>
                                <?php if($addr['is_default']): ?>
                                    <span class="bg-primary/10 text-primary text-[10px] px-2 py-1 rounded font-bold">UTAMA</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-600 mt-3 leading-relaxed">
                                <?= $addr['full_address'] ?><br>
                                <span class="text-gray-400 text-xs">
                                    <?= $addr['district'] ?>, <?= $addr['city'] ?>, <?= $addr['province'] ?> <?= $addr['postal_code'] ?>
                                </span>
                            </p>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex gap-4 text-xs font-bold">
                                <a href="?del_addr=<?= $addr['id'] ?>" onclick="return confirm('Hapus alamat ini?')" class="text-red-400 hover:text-red-600">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($addresses)): ?>
                        <div class="col-span-full text-center py-10 text-gray-400 italic">
                            Belum ada alamat tersimpan.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SECTION 3: KREDENSIAL (Sama seperti sebelumnya) -->
            <div id="tab-credentials" class="hidden tab-content space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-primary"></i> Keamanan Akun
                </h2>
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm max-w-lg">
                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="update_password" value="1">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                            <input type="text" value="<?= $user['username'] ?>" disabled class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-gray-500 cursor-not-allowed">
                        </div>
                        <hr class="border-dashed border-gray-200 my-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password Lama</label>
                            <input type="password" name="old_password" required class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password Baru</label>
                            <input type="password" name="new_password" required minlength="6" class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-primary focus:border-primary">
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-black transition shadow-lg">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('tab-' + tabId).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('text-primary', 'bg-pink-50', 'border-primary', 'lg:border-primary');
            btn.classList.add('text-gray-600', 'border-transparent');
        });
        const activeBtn = event.currentTarget;
        activeBtn.classList.remove('text-gray-600', 'border-transparent');
        activeBtn.classList.add('text-primary', 'bg-pink-50', 'border-primary', 'lg:border-primary');
    }

    function toggleMenu(menuId) {
        const menu = document.getElementById(menuId);
        document.querySelectorAll('[id^="menu-"]').forEach(el => {
            if(el.id !== menuId) el.classList.add('hidden');
        });
        menu.classList.toggle('hidden');
    }

    window.onclick = function(event) {
        if (!event.target.matches('.fa-ellipsis-v') && !event.target.closest('button')) {
            document.querySelectorAll('[id^="menu-"]').forEach(el => {
                el.classList.add('hidden');
            });
        }
    }
</script>

<style>
    .tab-btn.active {
        color: #DB2777;
        background-color: #FDF2F8;
        border-color: #DB2777;
    }
</style>

<?php renderFooter(); ?>