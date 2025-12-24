<?php
// admin/orders/print_resi.php
requireAdmin();

// Load Dompdf
// Asumsi: vendor/autoload.php ada di root project
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
} else {
    die("Error: Vendor Autoload tidak ditemukan. Jalankan 'composer require dompdf/dompdf'.");
}

use Dompdf\Dompdf;
use Dompdf\Options;

$action = $_GET['action'] ?? null;
$ordersToPrint = [];

// A. LOGIC: FETCH ORDERS
if ($action === 'print_batch') {
    // Ambil semua yang status 'paid' (Belum Dicetak)
    // Gunakan fungsi existing di functions.php tapi dimodifikasi sedikit query manual disini untuk kecepatan
    $sql = "SELECT * FROM orders WHERE status = 'paid' ORDER BY created_at ASC";
    $result = $conn->query($sql);
    
    if ($result) {
        while($row = $result->fetch_assoc()) {
            // Fetch items
            $row['items'] = [];
            $hasPO = false;
            
            $qItems = $conn->query("SELECT oi.*, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE order_id = " . $row['id']);
            while($item = $qItems->fetch_assoc()) {
                if($item['is_preorder']) $hasPO = true;
                $row['items'][] = $item;
            }
            $row['has_preorder'] = $hasPO;
            
            $ordersToPrint[] = $row;
        }
    }
} elseif ($action === 'print_single' && isset($_GET['order_id'])) {
    $order = getOrderDetails($_GET['order_id']);
    if ($order && ($order['status'] == 'paid' || $order['status'] == 'printed')) {
        $ordersToPrint[] = $order;
    }
} else {
    die("Aksi tidak valid atau tidak ada data.");
}

if (empty($ordersToPrint)) {
    die("Tidak ada resi yang bisa dicetak.");
}

// B. LOGIC: GENERATE HTML
$templatePath = __DIR__ . '/resi_template.html';
if (!file_exists($templatePath)) die("Template Resi tidak ditemukan.");

$templateHtml = file_get_contents($templatePath);
$allReceiptsHtml = '';
$storeName = getSetting('site_name') ?: 'Septika Shop';
$storePhone = getSetting('contact_phone') ?: '-';

foreach ($ordersToPrint as $order) {
    // 1. Build Items HTML
    $itemsHtml = '';
    $no = 1;
    foreach ($order['items'] as $item) {
        $productName = htmlspecialchars($item['product_name']);
        if(!empty($item['custom_note'])) {
            $productName .= "<br><small><i>Note: " . htmlspecialchars($item['custom_note']) . "</i></small>";
        }
        
        $itemsHtml .= '<tr>
            <td style="text-align: left; padding: 4px; font-size: 9pt; border-top: 1px solid #eee;">' . $no++ . '</td>
            <td style="text-align: left; padding: 4px; font-size: 9pt; border-top: 1px solid #eee; word-wrap: break-word;">' . $productName . '</td>
            <td style="text-align: center; padding: 4px; font-size: 9pt; border-top: 1px solid #eee;">' . $item['qty'] . '</td>
        </tr>';
    }

    // 2. Prepare Data
    $fullAddress = htmlspecialchars($order['shipping_address']);
    $placeholders = [
        '{{NAMA_PENGIRIM}}'    => htmlspecialchars($storeName),
        '{{HP_PENGIRIM}}'      => htmlspecialchars($storePhone),
        '{{PENERIMA_NAMA}}'    => htmlspecialchars(strtoupper($order['shipping_name'])),
        '{{PENERIMA_HP}}'      => htmlspecialchars($order['shipping_phone']),
        '{{PENERIMA_ALAMAT}}'  => $fullAddress,
        '{{ORDER_NUMBER}}'     => htmlspecialchars($order['invoice_number']),
        '{{PRODUK_ITEMS}}'     => $itemsHtml,
    ];

    // 3. Append to main HTML
    $allReceiptsHtml .= '<div class="receipt-wrapper">' . str_replace(array_keys($placeholders), array_values($placeholders), $templateHtml) . '</div>';

    // C. LOGIC: UPDATE STATUS (The IQ 180 Part)
    // Logic: 
    // - Jika PO -> Status jadi 'printed' (User lihat: Pre-Order Diproses, Admin: Sudah Dicetak)
    // - Jika NON-PO -> Status jadi 'packed' (User lihat: Dikemas, Admin: Dikemas)
    
    $newStatus = ($order['has_preorder']) ? 'printed' : 'packed';
    
    // Hanya update jika status sekarang masih 'paid' (belum dicetak)
    // Kalau 'print_single' dan statusnya sudah printed/packed, jangan ubah status lagi
    if ($order['status'] == 'paid') {
        updateOrderStatus($order['id'], $newStatus);
    }
}

// D. LOGIC: RENDER PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);

$finalHtml = '
<style>
    .receipt-wrapper { page-break-before: auto; }
    .receipt-wrapper + .receipt-wrapper { page-break-before: always; }
</style>
' . $allReceiptsHtml;

$dompdf->loadHtml($finalHtml);
// Ukuran Kertas Resi (10cm x 15cm approx)
$customPaper = array(0, 0, 283.465, 425.197); // point (100mm x 150mm)
$dompdf->setPaper($customPaper);

$dompdf->render();

$pdfName = ($action === 'print_single') 
    ? 'resi_' . $ordersToPrint[0]['invoice_number'] . '.pdf'
    : 'batch_resi_' . date('Ymd_His') . '.pdf';

$dompdf->stream($pdfName, ["Attachment" => false]);
exit;
?>