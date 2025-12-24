<?php
// midtrans_config.php

// Pastikan path vendor autoload benar. 
// Di cPanel biasanya struktur folder tidak berubah, jadi ini aman.
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// =========================================================================
// MODE PRODUKSI VS SANDBOX
// Ubah ke 'true' jika sudah siap menerima pembayaran asli
// =========================================================================
$isProduction = false; // Ubah jadi true saat deploy live!

if ($isProduction) {
    // --- KUNCI PRODUCTION (LIVE) ---
    // Ambil dari Dashboard Midtrans (Environment: Production)
    define('MIDTRANS_SERVER_KEY', 'Mid-server-XXXXXXXXXXXXXXXXX'); 
    define('MIDTRANS_CLIENT_KEY', 'Mid-client-XXXXXXXXXXXXXXXXX'); 
} else {
    // --- KUNCI SANDBOX (TESTING) ---
    define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-wA9dt79tj6Jya04smb5b6rO9'); 
    define('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-iCXLs0gPXRQQFSAp'); 
}

// =========================================================================
// SETUP LIBRARY MIDTRANS
// =========================================================================

\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
\Midtrans\Config::$isProduction = $isProduction;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;
?>