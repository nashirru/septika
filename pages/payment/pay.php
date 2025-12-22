<?php
requireLogin();
require_once __DIR__ . '/../../config/midtrans_config.php';

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = getOrderDetails($orderId);

// Validasi Order
if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
    setFlash("Order tidak ditemukan.", "error");
    redirect('/products');
}

if ($order['status'] == 'paid' || $order['status'] == 'completed') {
    setFlash("Order ini sudah dibayar.", "success");
    redirect('/profile');
}

// Generate Snap Token jika belum ada
$snapToken = $order['snap_token'];

if (empty($snapToken)) {
    // Buat Transaction Details untuk Midtrans
    $transaction_details = array(
        'order_id' => $order['invoice_number'] . '-' . rand(100,999), // Hack agar invoice unique jika di-cancel user lalu order ulang
        'gross_amount' => (int)$order['total_amount'], 
    );

    // Buat Item Details
    $item_details = [];
    foreach($order['items'] as $item) {
        $item_details[] = [
            'id' => $item['product_id'],
            'price' => (int)$item['product_price'],
            'quantity' => (int)$item['qty'],
            'name' => substr($item['product_name'], 0, 50) // Max 50 chars
        ];
    }

    // Customer Details
    $customer_details = array(
        'first_name'    => $order['shipping_name'],
        'email'         => isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : 'customer@septika.com', // Replace with real email if available
        'phone'         => $order['shipping_phone'],
    );

    $params = array(
        'transaction_details' => $transaction_details,
        'item_details' => $item_details,
        'customer_details' => $customer_details,
        // Override Notification URL agar masuk ke file webhook kita
        // Note: Untuk localhost, kamu perlu pakai Ngrok agar URL ini bisa diakses Midtrans
        // 'callbacks' => [ 'finish' => BASE_URL . '/payment/finish' ] 
    );

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        updateOrderSnapToken($orderId, $snapToken);
    } catch (Exception $e) {
        echo "Error Midtrans: " . $e->getMessage();
        exit;
    }
}

renderHeader('Pembayaran');
?>

<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-3xl shadow-xl p-8 border border-pink-100">
        <div class="mb-6">
            <i class="fas fa-shopping-bag text-6xl text-primary animate-bounce"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 mb-6">Order ID: <span class="font-mono font-bold text-gray-700"><?= $order['invoice_number'] ?></span></p>
        
        <div class="text-4xl font-bold text-primary mb-8">
            <?= formatRupiah($order['total_amount']) ?>
        </div>

        <button id="pay-button" class="w-full btn-aesthetic bg-primary text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-pink-200 hover:bg-primary-hover transition transform hover:-translate-y-1">
            Bayar Sekarang
        </button>
        
        <div class="mt-6 text-sm text-gray-400">
            <p>Pembayaran aman didukung oleh Midtrans.</p>
        </div>
    </div>
</div>

<!-- Midtrans Snap JS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<script type="text/javascript">
  document.getElementById('pay-button').onclick = function(){
    snap.pay('<?= $snapToken ?>', {
      onSuccess: function(result){
        window.location.href = "<?= BASE_URL ?>/?route=payment-finish&order_id=<?= $orderId ?>&result_data=" + JSON.stringify(result);
      },
      onPending: function(result){
        window.location.href = "<?= BASE_URL ?>/?route=payment-unfinish&order_id=<?= $orderId ?>";
      },
      onError: function(result){
        window.location.href = "<?= BASE_URL ?>/?route=payment-error&order_id=<?= $orderId ?>";
      }
    });
  };
</script>

<?php renderFooter(); ?>