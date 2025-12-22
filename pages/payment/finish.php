<?php
// pages/payment/finish.php
requireLogin();

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Opsional: Cek parameter result_data dari JS Snap jika butuh detail instant
setFlash("Pembayaran berhasil diproses! Terima kasih.", "success");
redirect('/profile');
?>