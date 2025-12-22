<?php
// pages/payment/notification.php

// ================================================================
// DEBUGGING MODE: ON
// ================================================================

// 1. SETUP LOGGING (Simpan di folder yang sama)
$logFile = __DIR__ . '/log_midtrans.txt'; 

function debugMsg($msg) {
    global $logFile;
    $time = date('H:i:s');
    
    // Tulis ke file (jika bisa)
    @file_put_contents($logFile, "[$time] $msg" . PHP_EOL, FILE_APPEND);
    
    // Tampilkan ke Output (Agar terlihat di Ngrok Response)
    echo "[$time] LOG: $msg <br>\n";
}

debugMsg("=== START NOTIFICATION HANDLER ===");

// 2. LOAD DEPENDENCIES
// Gunakan path relatif sederhana
$pathsToCheck = [
    __DIR__ . '/../../midtrans_config.php',
    __DIR__ . '/../../config/midtrans_config.php'
];

$configLoaded = false;
foreach ($pathsToCheck as $path) {
    if (file_exists($path)) {
        require_once $path;
        debugMsg("Config loaded from: $path");
        $configLoaded = true;
        break;
    }
}

if (!$configLoaded) {
    debugMsg("CRITICAL: Config Midtrans tidak ditemukan!");
    die("Config Not Found");
}

$funcPath = __DIR__ . '/../../functions/functions.php';
if (file_exists($funcPath)) {
    require_once $funcPath;
    debugMsg("Functions loaded.");
} else {
    debugMsg("CRITICAL: Functions.php not found at $funcPath");
    die("Functions Not Found");
}

// Cek Koneksi Database
global $conn;
if (!$conn) {
    debugMsg("CRITICAL: \$conn variable is null/false. Check db.php connection.");
    die("DB Connection Failed");
} else {
    debugMsg("Database Connected.");
}

// 3. AMBIL DATA DARI MIDTRANS
// Cek apakah ada POST body
$rawInput = file_get_contents('php://input');
debugMsg("Raw Input Length: " . strlen($rawInput));

$jsonData = json_decode($rawInput, true);

if (!$jsonData) {
    debugMsg("No JSON Data detected. Checking POST array...");
    // Fallback jika Midtrans kirim sebagai form-data (jarang, tapi mungkin)
    if (!empty($_POST)) {
        $jsonData = $_POST;
        debugMsg("Data found in \$_POST");
    } else {
        debugMsg("No Data Received. Are you opening this in browser directly?");
        die("No Data");
    }
}

// Ambil variabel penting
$transaction = $jsonData['transaction_status'] ?? 'unknown';
$type = $jsonData['payment_type'] ?? 'unknown';
$orderIdInput = $jsonData['order_id'] ?? 'unknown';
$midtransId = $jsonData['transaction_id'] ?? '';

debugMsg("------------------------------------------------");
debugMsg("INCOMING ORDER ID: $orderIdInput");
debugMsg("STATUS: $transaction");
debugMsg("------------------------------------------------");

// 4. BERSIHKAN ID (SUFFIX REMOVAL)
$cleanId = $orderIdInput;
if (strpos($orderIdInput, '-') !== false) {
    $parts = explode('-', $orderIdInput);
    $cleanId = $parts[0];
    debugMsg("Suffix Detected. Clean ID: $cleanId");
}

// 5. UPDATE DATABASE
$safeInv = $conn->real_escape_string($cleanId);

// Cari Order
$sql = "SELECT * FROM orders WHERE invoice_number = '$safeInv' LIMIT 1";
debugMsg("Searching DB: $sql");

$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $order = $res->fetch_assoc();
    $dbId = $order['id'];
    debugMsg("ORDER FOUND! ID: $dbId | Current Status: " . $order['status']);

    // Tentukan Status Baru
    $newStatus = 'pending';
    if ($transaction == 'capture' || $transaction == 'settlement') {
        $newStatus = 'paid';
    } elseif ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
        $newStatus = 'cancelled';
    }

    // Eksekusi Update
    $time = date('Y-m-d H:i:s');
    $safeStatus = $conn->real_escape_string($newStatus);
    $safePaymentType = $conn->real_escape_string($type);
    $safeMidId = $conn->real_escape_string($midtransId);

    $updateSql = "UPDATE orders SET 
                  status = '$safeStatus', 
                  payment_type = '$safePaymentType', 
                  midtrans_id = '$safeMidId',
                  payment_time = '$time'
                  WHERE id = $dbId";

    debugMsg("Executing Update...");
    
    if ($conn->query($updateSql)) {
        debugMsg("SUCCESS: Database Updated. Rows Affected: " . $conn->affected_rows);
        if ($conn->affected_rows == 0) {
            debugMsg("WARNING: Affected rows is 0. Maybe status was ALREADY '$newStatus'?");
        }
        echo "OK";
    } else {
        debugMsg("SQL ERROR: " . $conn->error);
        http_response_code(500);
    }

} else {
    debugMsg("ORDER NOT FOUND in Database for invoice: $safeInv");
    http_response_code(404);
}

debugMsg("=== END HANDLER ===");
?>