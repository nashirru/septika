<?php
// pages/payment/error.php
requireLogin();

setFlash("Terjadi kesalahan pada pembayaran.", "error");
redirect('/profile');
?>