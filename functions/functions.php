<?php
// functions/functions.php

// Load koneksi database
require_once __DIR__ . '/../config/db.php';

/* =========================================
   DATABASE FUNCTIONS (MySQL Based)
   =========================================
*/

function getProducts() {
    global $conn;
    $products = [];
    
    // Query ambil semua produk, urutkan dari yang terbaru
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Pastikan tipe data sesuai (terutama boolean/integer)
            $row['is_custom'] = (bool)$row['is_custom']; 
            $products[] = $row;
        }
    }
    
    return $products;
}

function getProductById($id) {
    global $conn;
    
    // Prevent SQL Injection sederhana dengan intval karena ID pasti integer
    $id = intval($id);
    
    $sql = "SELECT * FROM products WHERE id = $id LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product['is_custom'] = (bool)$product['is_custom'];
        return $product;
    }
    
    return null;
}

/* =========================================
   CART FUNCTIONS
   =========================================
*/

function addToCart($productId, $qty, $customNote = '', $customImage = '') {
    // Generate Unique ID untuk item cart (karena produk sama bisa punya custom beda)
    $cartId = uniqid();
    
    // Pastikan session cart ada
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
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
   HELPER FUNCTIONS
   =========================================
*/

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function dd($data) {
    echo '<pre>'; var_dump($data); echo '</pre>'; die;
}

// Flash Message System Sederhana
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

/* =========================================
   NEW: SETTINGS & AUTH FUNCTIONS
   =========================================
*/

// Ambil Setting berdasarkan Key
function getSetting($key) {
    global $conn;
    $sql = "SELECT setting_value FROM settings WHERE setting_key = '$key' LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['setting_value'];
    }
    return '';
}

// Update Setting
function updateSetting($key, $value) {
    global $conn;
    $value = $conn->real_escape_string($value);
    $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
    return $conn->query($sql);
}

// Auth: Login
function loginUser($username, $password) {
    global $conn;
    $username = $conn->real_escape_string($username);
    
    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verifikasi password (gunakan password_verify)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];
            return true;
        }
    }
    return false;
}

// Auth: Logout
function logoutUser() {
    unset($_SESSION['user']);
    session_destroy();
}

// Auth: Cek apakah Admin
function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

// Auth: Middleware (Redirect jika bukan admin)
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: " . BASE_URL . "/login");
        exit();
    }
}

/* =========================================
   NEW: CRUD PRODUCTS (ADMIN)
   =========================================
*/

function addProduct($data, $file) {
    global $conn;
    
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    
    // Upload Image Logic
    $imagePath = ''; // Default placeholder or handle upload
    if ($file['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_' . $file['name'];
        // Note: Pastikan folder 'uploads/products' ada dan writable. 
        // Untuk demo, kita simpan nama file saja, asumsikan di upload ke root/uploads
        // Real implementation: move_uploaded_file($file['tmp_name'], '../uploads/' . $fileName);
        
        // Disini kita pakai Unsplash random agar aesthetic utk demo jika tidak upload real file
        // Namun logic 'real'nya seperti ini:
        // $imagePath = BASE_URL . '/uploads/' . $fileName; 
        
        // Fallback demo agar tampilan tetap bagus:
        $imagePath = 'https://source.unsplash.com/random/500x500/?' . urlencode($name);
    } else {
        $imagePath = 'https://source.unsplash.com/random/500x500/?product';
    }

    $sql = "INSERT INTO products (name, price, description, category, is_custom, image) 
            VALUES ('$name', $price, '$desc', '$category', $is_custom, '$imagePath')";
            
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

    $sql = "UPDATE products SET 
            name='$name', price=$price, description='$desc', 
            category='$category', is_custom=$is_custom 
            WHERE id=$id";
            
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    return $conn->query("DELETE FROM products WHERE id=$id");
}
?>