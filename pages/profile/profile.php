<?php
// pages/profile/profile.php
requireLogin();

// Load Config
if (file_exists(__DIR__ . '/../../config/midtrans_config.php')) {
    require_once __DIR__ . '/../../config/midtrans_config.php';
} elseif (file_exists(__DIR__ . '/../../midtrans_config.php')) {
    require_once __DIR__ . '/../../midtrans_config.php';
}

$user = $_SESSION['user'];
$userId = $user['id'];

// --- Settings WA ---
$adminPhone = getSetting('contact_phone'); 
$waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $adminPhone));
$waTemplateRaw = getSetting('wa_template') ?: 'Halo Admin, pesanan {invoice} statusnya bagaimana?';
$waLabel = getSetting('wa_btn_label') ?: 'Hubungi Admin';

// --- AJAX HANDLER FOR SILENT CHECK ---
if (isset($_GET['action']) && $_GET['action'] == 'silent_check' && isset($_GET['order_id'])) {
    // Ini endpoint rahasia untuk JS mengecek status tanpa reload halaman penuh
    header('Content-Type: application/json');
    $oId = (int)$_GET['order_id'];
    $o = getOrderDetails($oId);
    echo json_encode(['status' => $o['status']]);
    exit;
}

// --- LOGIC: Handle Actions ---
if (isset($_GET['action']) && isset($_GET['order_id'])) {
    $orderId = (int)$_GET['order_id'];
    $orderDetails = getOrderDetails($orderId);
    
    if ($orderDetails && $orderDetails['user_id'] == $userId) {
        
        // A. Batalkan Pesanan
        if ($_GET['action'] == 'cancel' && $orderDetails['status'] == 'pending') {
            updateOrderStatus($orderId, 'cancelled');
            setFlash("Pesanan berhasil dibatalkan.", "success");
            redirect('/profile');
        }

        // B. Terima Pesanan
        if ($_GET['action'] == 'complete' && $orderDetails['status'] == 'shipped') {
            updateOrderStatus($orderId, 'completed');
            setFlash("Terima kasih! Pesanan selesai.", "success");
            redirect('/profile');
        }
    }
}

// Update Password Logic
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

// Delete Address
if (isset($_GET['del_addr'])) {
    global $conn;
    $addrId = (int)$_GET['del_addr'];
    $conn->query("DELETE FROM addresses WHERE id = $addrId AND user_id = $userId");
    setFlash("Alamat dihapus.", "success");
    redirect('/profile');
}

$addresses = getUserAddresses($userId);
$orders = getUserOrders($userId);

// Cek order pending untuk JS
$pendingOrderIds = [];
foreach($orders as $o) {
    if($o['status'] == 'pending') {
        $pendingOrderIds[] = $o['id'];
    }
}

renderHeader('Profil Saya');
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Header Profile -->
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
                    <button onclick="switchTab('orders')" class="tab-btn active w-full text-left px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 border-b lg:border-l-4 border-transparent flex gap-3 items-center transition-all">
                        <i class="fas fa-shopping-bag w-5 text-center"></i> Pesanan Saya
                    </button>
                    <button onclick="switchTab('addresses')" class="tab-btn w-full text-left px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 border-b lg:border-l-4 border-transparent flex gap-3 items-center transition-all">
                        <i class="fas fa-map-marker-alt w-5 text-center"></i> Atur Alamat
                    </button>
                    <button onclick="switchTab('credentials')" class="tab-btn w-full text-left px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 border-b lg:border-l-4 border-transparent flex gap-3 items-center transition-all">
                        <i class="fas fa-key w-5 text-center"></i> Kredensial
                    </button>
                    <a href="https://wa.me/<?= $waNumber ?>" target="_blank" class="w-full text-left px-6 py-4 text-sm font-bold text-gray-600 hover:bg-green-50 flex gap-3 items-center transition-all">
                        <i class="fab fa-whatsapp w-5 text-center text-lg"></i> <?= $waLabel ?>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="flex-1 min-h-[500px]">
            
            <!-- TAB 1: PESANAN SAYA -->
            <div id="tab-orders" class="tab-content block space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-box-open text-primary"></i> Riwayat Pesanan
                </h2>
                
                <!-- NOTE: Banner loading "Sistem sedang mengecek..." SUDAH DIHAPUS sesuai permintaan -->

                <?php if(empty($orders)): ?>
                    <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-200">
                        <p class="text-gray-500 font-medium">Belum ada pesanan aktif.</p>
                        <a href="<?= BASE_URL ?>/products" class="mt-4 inline-block text-primary font-bold hover:underline">Mulai Belanja &rarr;</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach($orders as $order): 
                            $details = getOrderDetails($order['id']);
                            $isPO = $details['has_preorder'];
                            
                            // LOGIKA STATUS USER
                            // Jika paid: Cek apakah PO atau Bukan
                            $labelStatus = '';
                            $bgStatus = '';
                            $textStatus = '';

                            switch($order['status']) {
                                case 'pending': 
                                    $labelStatus = 'Belum Dibayar'; $bgStatus = 'bg-orange-50'; $textStatus = 'text-orange-600'; break;
                                case 'paid': 
                                    if ($isPO) {
                                        $labelStatus = 'Pre-Order Diproses'; $bgStatus = 'bg-indigo-50'; $textStatus = 'text-indigo-600'; 
                                    } else {
                                        $labelStatus = 'Diproses'; $bgStatus = 'bg-blue-50'; $textStatus = 'text-blue-600';
                                    }
                                    break;
                                case 'printed':
                                    if ($isPO) {
                                        $labelStatus = 'Pre-Order Diproses'; $bgStatus = 'bg-indigo-50'; $textStatus = 'text-indigo-600'; 
                                    } else {
                                        $labelStatus = 'Diproses'; $bgStatus = 'bg-blue-50'; $textStatus = 'text-blue-600';
                                    }
                                    break;
                                case 'packed': $labelStatus = 'Dikemas'; $bgStatus = 'bg-purple-50'; $textStatus = 'text-purple-600'; break;
                                case 'shipped': $labelStatus = 'Dikirim'; $bgStatus = 'bg-green-50'; $textStatus = 'text-green-600'; break;
                                case 'completed': $labelStatus = 'Selesai'; $bgStatus = 'bg-gray-100'; $textStatus = 'text-gray-600'; break;
                                case 'cancelled': $labelStatus = 'Dibatalkan'; $bgStatus = 'bg-red-50'; $textStatus = 'text-red-600'; break;
                                default: $labelStatus = $order['status']; $bgStatus = 'bg-gray-50'; $textStatus = 'text-gray-600';
                            }
                            
                            $waLink = "https://wa.me/{$waNumber}?text=" . urlencode(str_replace('{invoice}', $order['invoice_number'], $waTemplateRaw));
                        ?>
                            <!-- Order Card -->
                            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition relative">
                                <div class="flex justify-between items-start mb-4 border-b border-gray-50 pb-3">
                                    <div class="flex gap-3">
                                        <div class="p-2 bg-gray-50 rounded-lg text-gray-500 h-fit">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></p>
                                            <p class="text-sm font-bold text-gray-900"><?= $order['invoice_number'] ?></p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold <?= $bgStatus ?> <?= $textStatus ?>">
                                        <?= $labelStatus ?>
                                    </span>
                                </div>

                                <div class="space-y-4 mb-4">
                                    <?php foreach($details['items'] as $item): ?>
                                        <div class="flex gap-4 items-start">
                                            <!-- FOTO PRODUK DITAMPILKAN -->
                                            <div class="w-16 h-16 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                                                <img src="<?= $item['image'] ?? 'https://via.placeholder.com/150' ?>" alt="Product" class="w-full h-full object-cover">
                                            </div>

                                            <div class="flex-1">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h4 class="text-sm font-bold text-gray-800 line-clamp-2"><?= $item['product_name'] ?></h4>
                                                        <p class="text-xs text-gray-500 mt-1"><?= $item['qty'] ?> x <?= formatRupiah($item['product_price']) ?></p>
                                                    </div>
                                                    <span class="font-medium text-gray-900 text-sm"><?= formatRupiah($item['product_price'] * $item['qty']) ?></span>
                                                </div>

                                                <!-- NOTE PESANAN DITAMPILKAN (Hanya Note Produk) -->
                                                <?php if(!empty($item['custom_note'])): ?>
                                                    <div class="mt-2 text-xs bg-yellow-50 text-yellow-700 p-2 rounded border border-yellow-100 inline-block">
                                                        <i class="fas fa-pen mr-1"></i> Catatan: <?= htmlspecialchars($item['custom_note']) ?>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if(!empty($item['custom_image'])): ?>
                                                    <div class="mt-1">
                                                        <a href="<?= BASE_URL ?>/uploads/custom/<?= $item['custom_image'] ?>" target="_blank" class="text-xs text-blue-500 hover:underline"><i class="fas fa-image"></i> Lihat Gambar Custom</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="flex flex-col sm:flex-row justify-between items-center pt-3 border-t border-gray-100 gap-4 sm:gap-0">
                                    <div class="w-full sm:w-auto">
                                        <p class="text-xs text-gray-400">Total Tagihan</p>
                                        <p class="text-lg font-bold text-gray-900"><?= formatRupiah($order['total_amount']) ?></p>
                                    </div>
                                    
                                    <div class="flex gap-2 w-full sm:w-auto justify-end">
                                        <?php if($order['status'] == 'pending'): ?>
                                            <a href="?action=cancel&order_id=<?= $order['id'] ?>" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')" class="px-4 py-2 text-xs font-bold text-red-500 hover:bg-red-50 rounded-xl transition border border-transparent hover:border-red-100">
                                                Batalkan
                                            </a>
                                            <a href="<?= BASE_URL ?>/pay?order_id=<?= $order['id'] ?>" class="bg-primary text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-pink-700 flex items-center gap-2 shadow-lg shadow-pink-200 transition">
                                                <i class="fas fa-wallet"></i> Bayar
                                            </a>
                                        <?php elseif($order['status'] == 'shipped'): ?>
                                            <a href="?action=complete&order_id=<?= $order['id'] ?>" onclick="return confirm('Pesanan sudah diterima dengan baik?')" class="bg-green-500 text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-green-600 flex items-center gap-2 shadow-lg shadow-green-200 transition">
                                                <i class="fas fa-check-circle"></i> Pesanan Diterima
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= $waLink ?>" target="_blank" class="text-gray-400 hover:text-green-600 text-xs font-bold flex items-center gap-1 transition">
                                                <i class="fab fa-whatsapp"></i> Hubungi Admin
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB 2: ALAMAT -->
            <div id="tab-addresses" class="hidden tab-content space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-map-marked-alt text-primary"></i> Buku Alamat
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($addresses as $addr): ?>
                        <div class="bg-white border border-gray-200 rounded-xl p-5 hover:border-primary transition group">
                            <div class="flex justify-between">
                                <p class="font-bold text-gray-900"><?= $addr['recipient_name'] ?></p>
                                <?php if($addr['is_default']): ?>
                                    <span class="text-[10px] bg-primary/10 text-primary px-2 py-0.5 rounded font-bold">Utama</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-gray-500 mb-2"><?= $addr['phone_number'] ?></p>
                            <p class="text-sm text-gray-600 leading-relaxed h-16 overflow-hidden">
                                <?= $addr['full_address'] ?>, <?= $addr['district'] ?>, <?= $addr['city'] ?> <?= $addr['postal_code'] ?>
                            </p>
                            <div class="pt-3 border-t border-gray-50 flex justify-end">
                                <a href="?del_addr=<?= $addr['id'] ?>" onclick="return confirm('Hapus alamat?')" class="text-red-400 hover:text-red-600 text-xs font-bold">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 3: KREDENSIAL -->
            <div id="tab-credentials" class="hidden tab-content space-y-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-primary"></i> Keamanan Akun
                </h2>
                <div class="bg-white border border-gray-100 rounded-2xl p-6 max-w-lg shadow-sm">
                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="update_password" value="1">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                            <input type="text" value="<?= $user['username'] ?>" disabled class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-gray-500 cursor-not-allowed">
                        </div>
                        <hr class="border-dashed border-gray-200 my-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password Lama</label>
                            <input type="password" name="old_password" required class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-primary focus:border-primary transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password Baru</label>
                            <input type="password" name="new_password" required minlength="6" class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-primary focus:border-primary transition">
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-black transition shadow-lg w-full sm:w-auto">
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
            btn.classList.remove('text-primary', 'bg-pink-50', 'border-primary', 'lg:border-l-4');
            btn.classList.add('text-gray-600', 'border-transparent');
        });
        
        const activeBtn = event.currentTarget;
        activeBtn.classList.remove('text-gray-600', 'border-transparent');
        activeBtn.classList.add('text-primary', 'bg-pink-50', 'border-primary', 'lg:border-l-4');
    }

    // NINJA SILENT CHECKER (IQ 180 Logic)
    // Script ini akan berjalan diam-diam mengecek status pesanan pending.
    // HANYA reload jika status berubah menjadi 'paid' atau 'cancelled'.
    // Tidak ada loading bar, tidak ada refresh annoying.
    
    <?php if(!empty($pendingOrderIds)): ?>
    const pendingOrders = <?= json_encode($pendingOrderIds) ?>;
    
    function checkStatus() {
        pendingOrders.forEach(oid => {
            fetch(`<?= BASE_URL ?>/index.php?route=profile&action=silent_check&order_id=${oid}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'paid' || data.status === 'cancelled') {
                    // Status berubah! Reload halaman sekali saja.
                    window.location.reload();
                }
            })
            .catch(err => console.log('Silent check error', err));
        });
    }

    // Cek setiap 5 detik
    setInterval(checkStatus, 5000);
    <?php endif; ?>
</script>

<style>
    .tab-btn i { width: 20px; text-align: center; }
</style>

<?php renderFooter(); ?>