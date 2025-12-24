<?php
// config/db.php

// =========================================================
// 1. DATABASE CREDENTIALS (SESUAIKAN DENGAN CPANEL)
// =========================================================

// Di cPanel, buat user & database baru. 
// User biasanya formatnya: usernamecpanel_namauserdb
$host = 'localhost'; 
$user = 'u1234567_septika_user'; // GANTI INI
$pass = 'PasswordKuat123!';      // GANTI INI
$db   = 'u1234567_septika_db';   // GANTI INI

// Membuat Koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek Koneksi
if ($conn->connect_error) {
    // Jangan tampilkan error detail di production demi keamanan
    die("Koneksi Database Gagal. Silakan hubungi admin.");
}

// =========================================================
// 2. BASE URL CONFIGURATION
// =========================================================

// OPSI A: Otomatis mendeteksi domain (Recomended)
// Ini akan otomatis jadi https://namadomain.com tanpa edit manual
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$domain = $_SERVER['HTTP_HOST'];
// define('BASE_URL', $protocol . "://" . $domain); 

// OPSI B: Manual (Gunakan ini jika Opsi A bermasalah atau instal di subfolder)
// Contoh jika di public_html: 'https://namatoko.com'
// Contoh jika di folder: 'https://namatoko.com/app'
define('BASE_URL', 'https://domainkamu.com'); 

// Set Timezone Indonesia
date_default_timezone_set('Asia/Jakarta');
?>