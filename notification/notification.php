<?php
// notification/notification.php
// File ini diakses langsung oleh Server Midtrans via HTTP POST

require_once __DIR__ . '/../config/midtrans_config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/functions.php';

try {
    $notif = new \Midtrans\Notification();

    $transaction = $notif->transaction_status;
    $type = $notif->payment_type;
    $order_id_full = $notif->order_id; // Format: SPTK251221001-999
    $fraud = $notif->fraud_status;
    $midtrans_id = $notif->transaction_id;

    // Pecah invoice asli dari order_id (karena kita tambah random string di pay.php)
    $parts = explode('-', $order_id_full);
    $invoice_number = $parts[0];

    // Cari Order ID berdasarkan Invoice
    $sql = "SELECT id FROM orders WHERE invoice_number = '$invoice_number' LIMIT 1";
    $result = $conn->query($sql);
    
    if (!$result || $result->num_rows == 0) {
        die("Order not found");
    }

    $orderData = $result->fetch_assoc();
    $orderId = $orderData['id'];

    if ($transaction == 'capture') {
        if ($type == 'credit_card') {
            if ($fraud == 'challenge') {
                updateOrderStatusMidtrans($orderId, 'pending', $type, $midtrans_id);
            } else {
                updateOrderStatusMidtrans($orderId, 'paid', $type, $midtrans_id);
            }
        }
    } else if ($transaction == 'settlement') {
        updateOrderStatusMidtrans($orderId, 'paid', $type, $midtrans_id);
    } else if ($transaction == 'pending') {
        updateOrderStatusMidtrans($orderId, 'pending', $type, $midtrans_id);
    } else if ($transaction == 'deny') {
        updateOrderStatusMidtrans($orderId, 'cancelled', $type, $midtrans_id);
    } else if ($transaction == 'expire') {
        updateOrderStatusMidtrans($orderId, 'cancelled', $type, $midtrans_id);
    } else if ($transaction == 'cancel') {
        updateOrderStatusMidtrans($orderId, 'cancelled', $type, $midtrans_id);
    }

    // Kirim response 200 OK ke Midtrans
    http_response_code(200);
    echo "Notification processed";

} catch (Exception $e) {
    http_response_code(500);
    echo "Error: " . $e->getMessage();
}
?>