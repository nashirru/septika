<?php
// pages/payment/unfinish.php
requireLogin();

setFlash("Pembayaran tertunda. Silakan selesaikan pembayaran Anda.", "warning");
redirect('/profile');
?>