<?php
// config/config.php

// 1. Deteksi protokol (HTTP/HTTPS)
// PERBAIKAN: Tambahkan cek HTTP_X_FORWARDED_PROTO untuk Ngrok/Tunneling
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $protocol = 'https';
} else {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
}

// 2. Ambil host (contoh: uncompiled-thriftless-semaj.ngrok-free.dev)
$host = $_SERVER['HTTP_HOST'];

// 3. Folder Project
// Jika folder project kamu bernama 'septika', tulis '/septika'
// Pastikan diawali slash, dan TIDAK diakhiri slash.
$folder_path = '/septika'; 

// 4. Definisikan BASE_URL
// Hasilnya akan menyesuaikan otomatis: https://uncompiled.../septika
define('BASE_URL', $protocol . "://" . $host . $folder_path);

define('APP_NAME', 'Souvenir Aesthetic');
define('UPLOAD_DIR', __DIR__ . '/../uploads/'); 

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>