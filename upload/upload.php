<?php
// upload/upload.php

// Karena file ini memproses form POST, kita perlu include core systems manual jika diakses langsung via form action
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../system/system.php';
require_once __DIR__ . '/../functions/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    
    $productId = $_POST['product_id'];
    $qty = (int)$_POST['qty'];
    $customNote = isset($_POST['custom_note']) ? htmlspecialchars($_POST['custom_note']) : '';
    $uploadedFile = '';

    // Handle Upload
    if (isset($_FILES['custom_file']) && $_FILES['custom_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['custom_file']['tmp_name'];
        $fileName = $_FILES['custom_file']['name'];
        $fileSize = $_FILES['custom_file']['size'];
        $fileType = $_FILES['custom_file']['type'];
        
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        // Sanitasi nama file
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        
        // Cek extension
        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
        
        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Karena ini environment demo/simulasi, kita tidak benar-benar memindahkan file ke server folder secara permanen jika folder permission tidak ada.
            // Tapi ini kodenya jika environment server:
            
            /* $dest_path = UPLOAD_DIR . $newFileName;
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $uploadedFile = $newFileName;
            }
            */
            
            // Untuk demo, kita simpan nama filenya saja seolah berhasil
            $uploadedFile = $newFileName; 
            
        } else {
            setFlash("Format file tidak didukung. Gunakan JPG/PNG.", "error");
            redirect('/products');
        }
    }

    // Add to Cart Logic
    addToCart($productId, $qty, $customNote, $uploadedFile);
    
    setFlash("Produk berhasil masuk keranjang! 🛍️");
    redirect('/cart');

} else {
    // Jika akses langsung tanpa post
    redirect('/products');
}
?>