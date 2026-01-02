<?php
// pages/payment/pay.php

// UPDATE: HAPUS requireLogin() agar Guest bisa bayar
// requireLogin();

// 1. Load Config
// Gunakan path relatif yang aman
if (file_exists(__DIR__ . '/../../midtrans_config.php')) {
    require_once __DIR__ . '/../../midtrans_config.php';
} else {
    require_once __DIR__ . '/../../config/midtrans_config.php';
}

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = getOrderDetails($orderId);

// --- UPDATE: VALIDASI KEPEMILIKAN ORDER ---
$isLoggedIn = isset($_SESSION['user']);
$currentUserId = $isLoggedIn ? $_SESSION['user']['id'] : null;

// 1. Cek keberadaan order
if (!$order) {
    setFlash("Order tidak ditemukan.", "error");
    redirect('/products');
}

// 2. Cek Hak Akses
if ($isLoggedIn) {
    // Jika User Login: Order harus milik user tersebut
    if ($order['user_id'] != $currentUserId) {
        setFlash("Anda tidak memiliki akses ke pesanan ini.", "error");
        redirect('/products');
    }
} else {
    // Jika Tamu (Guest): Pastikan order ini memang order tamu (user_id NULL)
    // Jika order punya user_id tapi yang akses tamu, suruh login
    if ($order['user_id'] !== null) {
        setFlash("Silakan login untuk melanjutkan pembayaran pesanan ini.", "info");
        redirect('/login');
    }
}

// 3. Cek Status Pembayaran
if ($order['status'] == 'paid' || $order['status'] == 'completed') {
    setFlash("Order ini sudah dibayar.", "success");
    // Jika guest, redirect ke home saja karena tidak punya profile
    if ($isLoggedIn) {
        redirect('/profile');
    } else {
        redirect('/');
    }
}

// 4. Tentukan Email Pelanggan (Penting untuk Midtrans)
$customerEmail = 'guest@example.com'; // Default fallback
if ($isLoggedIn) {
    $customerEmail = $_SESSION['user']['email'] ?? 'user@example.com';
} elseif (!empty($order['guest_email'])) {
    $customerEmail = $order['guest_email'];
}

// 5. Setup Snap Token
$snapToken = $order['snap_token'];

if (empty($snapToken)) {
    // Suffix Unik (Opsional, biar aman kalau user cancel dan bayar lagi)
    $suffix = rand(1000, 9999);
    $uniqueOrderId = $order['invoice_number'] . '-' . $suffix;

    $transaction_details = [
        'order_id' => $uniqueOrderId, 
        'gross_amount' => (int)$order['total_amount'], 
    ];

    $item_details = [];
    // Pastikan $order['items'] ada datanya
    if (isset($order['items']) && is_array($order['items'])) {
        foreach($order['items'] as $item) {
            $item_details[] = [
                'id' => (string)$item['product_id'],
                'price' => (int)$item['product_price'],
                'quantity' => (int)$item['qty'],
                'name' => substr($item['product_name'], 0, 48)
            ];
        }
    }

    $customer_details = [
        'first_name'    => $order['shipping_name'],
        'email'         => $customerEmail, // UPDATE: Gunakan email yang sudah dideteksi di atas
        'phone'         => $order['shipping_phone'],
    ];

    $params = [
        'transaction_details' => $transaction_details,
        'item_details' => $item_details,
        'customer_details' => $customer_details,
        'callbacks' => [
            'finish' => BASE_URL . ($isLoggedIn ? '/profile' : '/') // Redirect beda untuk guest
        ]
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        updateOrderSnapToken($orderId, $snapToken);
    } catch (Exception $e) {
        echo "<h3>Error Midtrans</h3><p>" . $e->getMessage() . "</p>";
        // Opsional: Log error
        exit;
    }
}

renderHeader('Pembayaran');
?>

<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-3xl shadow-xl p-8 border border-pink-100 relative overflow-hidden">
        
        <?php if(!$isLoggedIn): ?>
            <div class="bg-yellow-50 text-yellow-700 px-4 py-2 rounded-lg mb-6 text-sm">
                <i class="fas fa-info-circle"></i> Mode Tamu: Silakan selesaikan pembayaran. Resi akan dikirim ke email: <b><?= htmlspecialchars($customerEmail) ?></b>
            </div>
        <?php endif; ?>

        <h2 class="text-2xl font-serif font-bold text-gray-800 mb-2">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 mb-6">ID: <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded"><?= $order['invoice_number'] ?></span></p>
        
        <div class="py-6 border-y border-dashed border-gray-200 mb-8">
            <div class="text-4xl font-bold text-primary">
                <?= formatRupiah($order['total_amount']) ?>
            </div>
        </div>
        
        <button id="pay-button" class="w-full btn-aesthetic bg-primary text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-pink-200 hover:bg-primary-hover transition transform hover:-translate-y-1">
            Bayar Sekarang
        </button>

        <?php if(!$isLoggedIn): ?>
            <p class="mt-4 text-xs text-gray-400">
                Sudah bayar? Cek email Anda untuk konfirmasi atau <a href="<?= BASE_URL ?>/register" class="text-primary hover:underline">Daftar Akun</a> dengan email yang sama untuk melihat riwayat.
            </p>
        <?php endif; ?>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<script type="text/javascript">
  var redirectUrl = "<?= BASE_URL . ($isLoggedIn ? '/profile' : '/') ?>"; // Redirect URL dinamis
  
  document.getElementById('pay-button').onclick = function(){
    snap.pay('<?= $snapToken ?>', {
      onSuccess: function(result){ window.location.href = redirectUrl; },
      onPending: function(result){ window.location.href = redirectUrl; },
      onError: function(result){ window.location.href = redirectUrl; },
      onClose: function(){ alert('Pembayaran ditutup. Silakan klik Bayar Sekarang untuk mengulang.'); }
    });
  };
</script>

<?php renderFooter(); ?>