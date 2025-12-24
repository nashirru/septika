<?php
requireLogin();

// 1. Load Config
// Gunakan path relatif yang aman
if (file_exists(__DIR__ . '/../../midtrans_config.php')) {
    require_once __DIR__ . '/../../midtrans_config.php';
} else {
    require_once __DIR__ . '/../../config/midtrans_config.php';
}

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = getOrderDetails($orderId);

if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
    setFlash("Order tidak ditemukan.", "error");
    redirect('/products');
}

if ($order['status'] == 'paid' || $order['status'] == 'completed') {
    setFlash("Order ini sudah dibayar.", "success");
    redirect('/profile');
}

// 2. Setup Snap Token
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
    foreach($order['items'] as $item) {
        $item_details[] = [
            'id' => (string)$item['product_id'],
            'price' => (int)$item['product_price'],
            'quantity' => (int)$item['qty'],
            'name' => substr($item['product_name'], 0, 48)
        ];
    }

    $customer_details = [
        'first_name'    => $order['shipping_name'],
        'email'         => $_SESSION['user']['email'] ?? 'guest@septika.com',
        'phone'         => $order['shipping_phone'],
    ];

    $params = [
        'transaction_details' => $transaction_details,
        'item_details' => $item_details,
        'customer_details' => $customer_details,
        // HAPUS forced notification_url NGROK disini.
        // Biarkan Midtrans membaca settingan dashboard atau default domain.
        'callbacks' => [
            'finish' => BASE_URL . '/profile'
        ]
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        updateOrderSnapToken($orderId, $snapToken);
    } catch (Exception $e) {
        echo "<h3>Error Midtrans</h3><p>" . $e->getMessage() . "</p>";
        exit;
    }
}

renderHeader('Pembayaran');
?>

<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-3xl shadow-xl p-8 border border-pink-100 relative overflow-hidden">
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
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<script type="text/javascript">
  document.getElementById('pay-button').onclick = function(){
    snap.pay('<?= $snapToken ?>', {
      onSuccess: function(result){ window.location.href = "<?= BASE_URL ?>/profile"; },
      onPending: function(result){ window.location.href = "<?= BASE_URL ?>/profile"; },
      onError: function(result){ window.location.href = "<?= BASE_URL ?>/profile"; },
      onClose: function(){ alert('Pembayaran ditutup.'); }
    });
  };
</script>

<?php renderFooter(); ?>