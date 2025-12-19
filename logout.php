<?php
// septika/logout.php

session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Redirect kembali ke halaman login
header("Location: login/login.php");
exit;
?>