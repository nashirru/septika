<?php
// config/db.php

$db_host = 'localhost';
$db_user = 'root';      // Sesuaikan username database (default xampp: root)
$db_pass = '';          // Sesuaikan password database (default xampp: kosong)
$db_name = 'septika';

// Membuat koneksi menggunakan MySQLi Object-Oriented
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}
?>