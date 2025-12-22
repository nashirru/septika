<?php
require_once __DIR__ . '/../vendor/autoload.php';

// =========================================================================
// KONFIGURASI KUNCI MIDTRANS
// Silakan ambil dari Dashboard Midtrans > Settings > Access Keys
// =========================================================================

// GANTI DENGAN SERVER KEY ANDA (Format: SB-Mid-server-...)
define('MIDTRANS_SERVER_KEY', ''); 

// GANTI DENGAN CLIENT KEY ANDA (Format: SB-Mid-client-...)
define('MIDTRANS_CLIENT_KEY', ''); 

// =========================================================================
// SETUP LIBRARY MIDTRANS
// =========================================================================

// Set Merchant Server Key dari konstanta di atas
\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;

// Set Environment: false untuk Sandbox (Test), true untuk Production (Live)
\Midtrans\Config::$isProduction = false;

// Set sanitization on (default)
\Midtrans\Config::$isSanitized = true;

// Set 3DS transaction for credit card to true
\Midtrans\Config::$is3ds = true;
?>