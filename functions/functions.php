<?php
// functions/functions.php

require_once __DIR__ . '/../config/db.php';

/* =========================================
   DATABASE FUNCTIONS
   =========================================
*/

function getProducts() {
    global $conn;
    $products = [];
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $row['is_custom'] = (bool)$row['is_custom']; 
            $row['description'] = $row['description'] ?? '';
            $products[] = $row;
        }
    }
    return $products;
}

function getProductById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM products WHERE id = $id LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product['is_custom'] = (bool)$product['is_custom'];
        $product['description'] = $product['description'] ?? '';
        return $product;
    }
    return null;
}

/* =========================================
   CART FUNCTIONS (UPDATED)
   =========================================
*/

function addToCart($productId, $qty, $customNote = '', $customImage = '') {
    // Pastikan session cart ada
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // 1. Cek apakah produk persis sama (ID, Note, & Image) sudah ada di keranjang?
    foreach ($_SESSION['cart'] as $cartId => $item) {
        // Kita cek custom_note dan custom_image juga. 
        // Mengapa? Karena jika note beda (misal: "Untuk Budi" vs "Untuk Siti"), 
        // itu dianggap item berbeda meski produknya sama.
        if ($item['product_id'] == $productId && 
            $item['custom_note'] === $customNote && 
            $item['custom_image'] === $customImage) {
            
            // JIKA KETEMU: Update Quantity saja
            $_SESSION['cart'][$cartId]['qty'] += $qty;
            return; // Selesai, keluar dari fungsi
        }
    }

    // 2. JIKA TIDAK KETEMU: Buat Item Baru
    $cartId = uniqid();
    $_SESSION['cart'][$cartId] = [
        'product_id' => $productId,
        'qty' => $qty,
        'custom_note' => $customNote,
        'custom_image' => $customImage
    ];
}

function removeFromCart($cartId) {
    if (isset($_SESSION['cart'][$cartId])) {
        unset($_SESSION['cart'][$cartId]);
    }
}

// Menghitung TOTAL PRODUCT (Jenis Item)
function getCartCount() {
    return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
}

function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($item['product_id']);
            if ($product) {
                $total += $product['price'] * $item['qty'];
            }
        }
    }
    return $total;
}

/* =========================================
   HELPER & AUTH
   =========================================
*/
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $message, 'type' => $type];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function getSetting($key) {
    global $conn;
    $sql = "SELECT setting_value FROM settings WHERE setting_key = '$key' LIMIT 1";
    $result = $conn->query($sql);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['setting_value'] : '';
}

function updateSetting($key, $value) {
    global $conn;
    $value = $conn->real_escape_string($value);
    $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
    return $conn->query($sql);
}

function registerUser($username, $password) {
    global $conn;
    $username = $conn->real_escape_string(trim($username));
    
    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check && $check->num_rows > 0) return ['status' => false, 'msg' => 'Username sudah ada!'];

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed', 'user')";
    
    return $conn->query($sql) ? 
        ['status' => true, 'msg' => 'Registrasi sukses!'] : 
        ['status' => false, 'msg' => 'Gagal registrasi'];
}

function loginUser($username, $password) {
    global $conn;
    $username = $conn->real_escape_string($username);
    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
            return true;
        }
    }
    return false;
}

function logoutUser() {
    unset($_SESSION['user']);
    session_destroy();
}

function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) { header("Location: " . BASE_URL . "/login"); exit(); }
}

// Admin Products CRUD
function addProduct($data, $file) {
    global $conn;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    
    $imagePath = ($file['error'] === UPLOAD_ERR_OK) ? 
        'https://source.unsplash.com/random/500x500/?' . urlencode($name) : 
        'https://source.unsplash.com/random/500x500/?product';

    $sql = "INSERT INTO products (name, price, description, category, is_custom, image) VALUES ('$name', $price, '$desc', '$category', $is_custom, '$imagePath')";
    return $conn->query($sql);
}

function updateProduct($id, $data) {
    global $conn;
    $id = (int)$id;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;

    $sql = "UPDATE products SET name='$name', price=$price, description='$desc', category='$category', is_custom=$is_custom WHERE id=$id";
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    return $conn->query("DELETE FROM products WHERE id=$id");
}
?>