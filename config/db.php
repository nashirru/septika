<?php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; 
$db_name = 'septika';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Mohon maaf, terjadi kesalahan koneksi sistem. Silakan coba beberapa saat lagi.");
}
?>