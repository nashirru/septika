<?php
// pages/payment/simulate.php
// FILE INI UNTUK MEMAKSA UPDATE STATUS JIKA NGROK DIBLOKIR

require_once __DIR__ . '/../../config/db.php';

$msg = "";
$orderFound = null;

// Jika Form Disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoice = $_POST['invoice'];
    $status  = $_POST['status']; // settlement / pending / expire

    // 1. Cari Order di DB untuk memastikan Invoice benar
    $safeInv = $conn->real_escape_string($invoice);
    $q = $conn->query("SELECT * FROM orders WHERE invoice_number = '$safeInv'");
    
    if ($q && $q->num_rows > 0) {
        $orderFound = $q->fetch_assoc();
        
        // 2. Siapkan Data JSON Palsu (Mirip Midtrans)
        // Kita tambahkan suffix random dummy karena notification.php akan memotongnya
        $dummyOrderId = $invoice . '-' . rand(100,999);
        
        $data = [
            'transaction_status' => $status,
            'payment_type'       => 'simulator_manual',
            'order_id'           => $dummyOrderId,
            'transaction_id'     => 'sim-' . time(),
            'fraud_status'       => 'accept',
            'gross_amount'       => (int)$orderFound['total_amount']
        ];

        // 3. KIRIM KE NOTIFICATION.PHP SENDIRI (CURL LOCALHOST)
        // Kita gunakan localhost agar tidak lewat Ngrok
        $protocol = isset($_SERVER['HTTPS']) ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $path = dirname($_SERVER['PHP_SELF']); // /septika/pages/payment
        $targetUrl = "$protocol://$host$path/notification.php";

        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200 && trim($response) == "OK") {
            $msg = "<div class='bg-green-100 text-green-700 p-4 rounded mb-4 border border-green-300'>
                        <b>SUKSES!</b> Status Invoice <b>$invoice</b> berhasil diupdate menjadi <b>$status</b>.<br>
                        Silakan cek halaman Profile.
                    </div>";
        } else {
            $msg = "<div class='bg-red-100 text-red-700 p-4 rounded mb-4 border border-red-300'>
                        <b>GAGAL!</b> Notification.php merespon: <br>Code: $httpCode<br>Response: $response
                    </div>";
        }
    } else {
        $msg = "<div class='bg-red-100 text-red-700 p-4 rounded mb-4'>Invoice <b>$invoice</b> tidak ditemukan di Database!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Midtrans Local Simulator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border border-gray-200">
        <h1 class="text-xl font-bold mb-4 text-gray-800 flex items-center gap-2">
            <span class="bg-blue-600 text-white rounded p-1 text-xs">DEV</span> 
            Force Update Status
        </h1>
        
        <?= $msg ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-600 mb-1">Nomor Invoice (Database)</label>
                <input type="text" name="invoice" placeholder="Contoh: SPTK251223001" required 
                       class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none font-mono">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-600 mb-1">Status yang Diinginkan</label>
                <select name="status" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="settlement">SETTLEMENT (Lunas / Sukses)</option>
                    <option value="pending">PENDING (Belum Bayar)</option>
                    <option value="expire">EXPIRE (Kadaluarsa)</option>
                    <option value="cancel">CANCEL (Dibatalkan)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-bold hover:bg-gray-800 transition">
                Paksa Update Status
            </button>
        </form>
        
        <div class="mt-6 text-xs text-gray-400 border-t pt-4">
            <p>Gunakan alat ini karena Webhook Midtrans sering terblokir oleh halaman peringatan Ngrok Free Version.</p>
        </div>
    </div>
</body>
</html>