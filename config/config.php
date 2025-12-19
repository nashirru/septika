<?php
// config/config.php

// Deteksi protokol (HTTP/HTTPS) dan host untuk Base URL otomatis
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
// Sesuaikan folder project jika tidak di root (misal: /website-souvenir)
// Jika di root, kosongkan string path-nya
$path = '/septika'; 

define('BASE_URL', $protocol . "://" . $host . $path);
define('APP_NAME', 'Souvenir Aesthetic');
define('UPLOAD_DIR', __DIR__ . '/../uploads/'); // Pastikan folder ini ada dan writable

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>