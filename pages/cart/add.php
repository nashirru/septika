<?php
// pages/cart/add.php
// Endpoint khusus untuk handle Add to Cart via AJAX

// FIX: Hapus requireLogin() agar user tamu (guest) bisa memasukkan barang ke keranjang
// Session cart disimpan di browser, jadi aman meskipun belum login.
// requireLogin(); 

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_to_cart'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
    exit;
}

$productId = (int)$_POST['product_id'];
$qty = (int)$_POST['qty'];
$customNote = isset($_POST['custom_note']) ? trim($_POST['custom_note']) : '';

// Handle Image Upload (Custom Design)
$customImage = '';
if (isset($_FILES['custom_file']) && !empty($_FILES['custom_file']['tmp_name'])) {
    // Pastikan fungsi uploadAndCompressImage ada di functions.php
    $uploaded = uploadAndCompressImage($_FILES['custom_file'], 'uploads/custom/');
    if ($uploaded) {
        $customImage = basename($uploaded);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal upload gambar custom']);
        exit;
    }
}

// Handle Extras (Box & Wood)
// Kita simpan string 'true'/'false' agar konsisten dengan cara POST form HTML
$extras = [
    'box' => isset($_POST['extra_box']) ? 'true' : 'false',
    'wood' => isset($_POST['extra_wood']) ? 'true' : 'false'
];

// Add to Cart (Fungsi ini ada di functions.php)
// Fungsi addToCart menggunakan $_SESSION['cart'], jadi bisa berjalan tanpa User ID database
addToCart($productId, $qty, $customNote, $customImage, $extras);

// Response JSON ke Javascript
echo json_encode([
    'status' => 'success',
    'message' => 'Produk berhasil ditambahkan!',
    'total_items' => getCartCount()
]);
?>