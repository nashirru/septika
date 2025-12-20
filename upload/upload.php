<?php
// upload/upload.php

// Mulai Output Buffering untuk menangkap whitespace/error tak terduga
ob_start();

// Load Config & Systems
// Gunakan require_once agar aman jika file ini di-include dari index.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../system/system.php';
require_once __DIR__ . '/../functions/functions.php';

// Deteksi AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    
    $productId = $_POST['product_id'];
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    $customNote = isset($_POST['custom_note']) ? htmlspecialchars($_POST['custom_note']) : '';
    $uploadedFile = '';

    // Handle File Upload (Jika ada)
    if (isset($_FILES['custom_file']) && $_FILES['custom_file']['error'] === UPLOAD_ERR_OK) {
        $fileName = $_FILES['custom_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $allowed = ['jpg', 'gif', 'png', 'jpeg', 'webp'];
        
        if (in_array($fileExtension, $allowed)) {
            // Simulasi upload (untuk demo)
            // Real implementation: move_uploaded_file(...)
            $uploadedFile = $newFileName; 
        } else {
            if ($isAjax) {
                // Bersihkan buffer sebelum kirim JSON error
                ob_end_clean();
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Format file harus Gambar (JPG/PNG)!']);
                exit;
            } else {
                setFlash("Format file tidak didukung.", "error");
                redirect('/products');
            }
        }
    }

    // Add to Cart
    addToCart($productId, $qty, $customNote, $uploadedFile);
    
    // Kirim Response
    if ($isAjax) {
        // PENTING: Bersihkan semua output sebelumnya (termasuk spasi/warning)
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
    // Jika akses langsung tanpa POST
    if ($isAjax) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
    } else {
        redirect('/products');
    }
}
?>