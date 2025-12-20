<?php
// upload/upload.php

ob_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../system/system.php';
require_once __DIR__ . '/../functions/functions.php';

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    
    $productId = $_POST['product_id'];
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    $customNote = isset($_POST['custom_note']) ? htmlspecialchars($_POST['custom_note']) : '';
    $uploadedFile = '';

    // Handle File Upload dengan Kompresi
    if (isset($_FILES['custom_file']) && $_FILES['custom_file']['error'] === UPLOAD_ERR_OK) {
        
        // Menggunakan fungsi baru dari functions.php
        $resultUrl = uploadAndCompressImage($_FILES['custom_file'], 'uploads/custom/');
        
        if ($resultUrl) {
            // Ambil nama file dari URL lengkap untuk disimpan di session cart (biar tidak kepanjangan)
            // Atau simpan full URL jika lebih mudah
            $uploadedFile = basename($resultUrl); 
        } else {
            if ($isAjax) {
                ob_end_clean();
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Gagal upload. Format file tidak didukung atau rusak.']);
                exit;
            } else {
                setFlash("Format file tidak didukung.", "error");
                redirect('/products');
            }
        }
    }

    addToCart($productId, $qty, $customNote, $uploadedFile);
    
    if ($isAjax) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success', 
            'message' => 'Produk berhasil masuk keranjang! 🛍️',
            'total_items' => getCartCount()
        ]);
        exit;
    } else {
        setFlash("Produk berhasil masuk keranjang! 🛍️");
        redirect('/cart');
    }

} else {
    if ($isAjax) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
    } else {
        redirect('/products');
    }
}
?>