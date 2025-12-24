<?php
// config/config.php
// Konfigurasi Cerdas: Otomatis mendeteksi Folder & Protocol

// 1. Deteksi Protokol (HTTP/HTTPS) support Ngrok & Cloudflare
$protocol = 'http';
if (
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
) {
    $protocol = 'https';
}

// 2. Ambil Host (Domain/IP/Ngrok URL)
$host = $_SERVER['HTTP_HOST'];

// 3. Deteksi Folder Project secara Otomatis (Dynamic)
// Script ini akan otomatis tahu apakah dia di '/septika', '/toko', atau root '/'
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$folder_path = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

// Normalisasi slash (mengubah backslash Windows "\" menjadi forward slash "/")
$folder_path = str_replace('\\', '/', $folder_path);

// 4. Definisikan BASE_URL
define('BASE_URL', $protocol . "://" . $host . $folder_path);

// 5. Setup Path & Constants Lainnya
define('APP_NAME', 'Souvenir Aesthetic');
define('ROOT_PATH', dirname(__DIR__)); // Path absolut ke root folder project
define('UPLOAD_DIR', ROOT_PATH . '/uploads/');

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>