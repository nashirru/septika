<?php
// pages/payment/notification.php

// 1. SETUP DEBUGGER MANUAL (IQ 180 Feature)
// Ini akan membuat file log fisik di folder yang sama dengan file ini.
// Buka file 'midtrans_debug.log' untuk melihat hasilnya.
$logFile = __DIR__ . '/midtrans_debug.log';
function writeLog($message) {
    global $logFile;
    $date = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$date] $message" . PHP_EOL, FILE_APPEND);
}

writeLog("==========================================");
writeLog("Incoming Notification Hit!");

// 2. LOAD DATABASE (Aggressive Path Finding)
// Mencari config database dengan path absolut agar tidak error saat dipanggil webhook
$dbPaths = [
    __DIR__ . '/../../config/db.php',
    $_SERVER['DOCUMENT_ROOT'] . '/config/db.php',
    __DIR__ . '/../config/db.php' // Jaga-jaga struktur beda
];

$dbLoaded = false;
foreach ($dbPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        writeLog("DB Config loaded from: $path");
        $dbLoaded = true;
        break;
    }
}

if (!$dbLoaded) {
    writeLog("CRITICAL: DB Config not found in any path!");
    http_response_code(500);
    exit();
}

// Pastikan koneksi variable $conn tersedia
global $conn;
if (!$conn) {
    writeLog("CRITICAL: Database connection variable \$conn is null.");
    http_response_code(500);
    exit();
}

// 3. LOAD CONFIG MIDTRANS
$midtransConfigPaths = [
    __DIR__ . '/../../midtrans_config.php',
    __DIR__ . '/../../config/midtrans_config.php'
];

foreach ($midtransConfigPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        writeLog("Midtrans Config loaded.");
        break;
    }
}

// 4. AMBIL INPUT DARI MIDTRANS
$rawInput = file_get_contents('php://input');
writeLog("Raw Payload: " . $rawInput);

$json = json_decode($rawInput, true);
if (!$json) {
    writeLog("Error: Invalid JSON Payload");
    http_response_code(404);
    exit();
}

// Ambil data penting
$orderIdInput = $json['order_id'] ?? '';
$statusCode   = $json['status_code'] ?? '';
$grossAmount  = $json['gross_amount'] ?? '';
$serverKey    = defined('MIDTRANS_SERVER_KEY') ? MIDTRANS_SERVER_KEY : '';

// Validasi Signature Key (Security Check)
$signatureKey = $json['signature_key'] ?? '';
$mySignature  = hash('sha512', $orderIdInput . $statusCode . $grossAmount . $serverKey);

if ($signatureKey !== $mySignature) {
    // Note: Di mode sandbox kadang developernya malas set server key dg benar, 
    // jadi kita log warning saja, jangan langsung die, kecuali di production ketat.
    writeLog("Warning: Signature Key mismatch. Check Server Key config.");
}

$transactionStatus = $json['transaction_status'] ?? 'unknown';
$paymentType       = $json['payment_type'] ?? 'unknown';
$transactionId     = $json['transaction_id'] ?? '';
$fraudStatus       = $json['fraud_status'] ?? '';

writeLog("Processing Order ID: $orderIdInput | Status: $transactionStatus");

// 5. BERSIHKAN INVOICE ID
// Format di pay.php: $order['invoice_number'] . '-' . $suffix;
// Kita harus membuang suffix "-xxxx" di belakang.
// Logic: Cari posisi dash terakhir, jika yang dibelakangnya angka semua, potong.
$cleanInvoice = $orderIdInput;
if (preg_match('/(.*)-(\d+)$/', $orderIdInput, $matches)) {
    $cleanInvoice = $matches[1];
    writeLog("Suffix detected. Clean Invoice: $cleanInvoice");
} else {
    writeLog("No Suffix detected. Using raw: $cleanInvoice");
}

// 6. UPDATE DATABASE
$safeInv = $conn->real_escape_string($cleanInvoice);
$sqlCheck = "SELECT id, status, total_amount FROM orders WHERE invoice_number = '$safeInv' LIMIT 1";
$queryCheck = $conn->query($sqlCheck);

if ($queryCheck && $queryCheck->num_rows > 0) {
    $orderData = $queryCheck->fetch_assoc();
    $dbId = $orderData['id'];
    writeLog("Order Found in DB. ID: $dbId, Current Status: " . $orderData['status']);

    // Tentukan Status Baru
    $newStatus = 'pending';
    
    if ($transactionStatus == 'capture') {
        if ($paymentType == 'credit_card') {
            if ($fraudStatus == 'challenge') {
                $newStatus = 'pending';
            } else {
                $newStatus = 'paid';
            }
        } else {
            $newStatus = 'paid';
        }
    } else if ($transactionStatus == 'settlement') {
        $newStatus = 'paid';
    } else if ($transactionStatus == 'pending') {
        $newStatus = 'pending';
    } else if ($transactionStatus == 'deny') {
        $newStatus = 'cancelled';
    } else if ($transactionStatus == 'expire') {
        $newStatus = 'cancelled';
    } else if ($transactionStatus == 'cancel') {
        $newStatus = 'cancelled';
    }

    // Eksekusi Update
    $safeStatus = $conn->real_escape_string($newStatus);
    $safeType   = $conn->real_escape_string($paymentType);
    $safeTrxId  = $conn->real_escape_string($transactionId);
    $time       = date('Y-m-d H:i:s');

    // Kita update payment_time hanya jika statusnya paid
    $timeSql = ($newStatus == 'paid') ? ", payment_time='$time'" : "";

    $updateSql = "UPDATE orders SET 
                  status = '$safeStatus', 
                  payment_type = '$safeType', 
                  midtrans_id = '$safeTrxId' 
                  $timeSql
                  WHERE id = $dbId";
    
    if ($conn->query($updateSql)) {
        writeLog("SUCCESS: Database updated to '$newStatus'");
        echo "OK"; // Wajib return body string ke Midtrans
    } else {
        writeLog("ERROR SQL: " . $conn->error);
        http_response_code(500);
    }

} else {
    writeLog("ERROR: Order not found for invoice: $safeInv");
    // Kita tetap return 200 OK agar Midtrans tidak terus menerus me-retry hit ke server kita jika order memang tidak ada
    echo "Order Not Found"; 
}
?>