<?php
// functions/functions.php

require_once __DIR__ . '/../config/db.php';

/* =========================================
   IMAGE COMPRESSION FUNCTION (NEW)
   =========================================
*/
function uploadAndCompressImage($file, $targetDir = 'uploads/') {
    // 1. Validasi File
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) return false;
    
    // Cek apakah folder tujuan ada, jika tidak buat baru
    $uploadPath = __DIR__ . '/../' . $targetDir;
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    // 2. Ambil Info Gambar
    $info = getimagesize($file['tmp_name']);
    if (!$info) return false; // Bukan gambar valid

    $mime = $info['mime'];
    $quality = 75; // Kualitas kompresi (0-100)
    
    // Nama file baru (hash unik + .webp)
    $filename = md5(uniqid(rand(), true)) . '.webp';
    $destination = $uploadPath . $filename;
    $publicUrl = BASE_URL . '/' . $targetDir . $filename;

    // 3. Load Gambar ke Memory berdasarkan tipe
    switch ($mime) {
        case 'image/jpeg': 
        case 'image/jpg':
            $image = imagecreatefromjpeg($file['tmp_name']); 
            break;
        case 'image/png': 
            $image = imagecreatefrompng($file['tmp_name']); 
            break;
        case 'image/gif': 
            $image = imagecreatefromgif($file['tmp_name']); 
            break;
        case 'image/webp': 
            $image = imagecreatefromwebp($file['tmp_name']); 
            break;
        case 'image/bmp': 
        case 'image/x-ms-bmp':
            $image = imagecreatefrombmp($file['tmp_name']); 
            break;
        default: 
            return false; // Format tidak didukung
    }

    if (!$image) return false;

    // 4. Resize jika terlalu besar (Max width 1000px)
    $width = imagesx($image);
    $height = imagesy($image);
    $maxWidth = 1000;

    if ($width > $maxWidth) {
        $newWidth = $maxWidth;
        $newHeight = floor($height * ($maxWidth / $width));
        
        $tmpImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Pertahankan Transparansi (untuk PNG/WEBP/GIF)
        imagealphablending($tmpImage, false);
        imagesavealpha($tmpImage, true);
        $transparent = imagecolorallocatealpha($tmpImage, 255, 255, 255, 127);
        imagefilledrectangle($tmpImage, 0, 0, $newWidth, $newHeight, $transparent);

        imagecopyresampled($tmpImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);
        $image = $tmpImage;
    } else {
        // Handle transparansi jika tidak di-resize
        if ($mime == 'image/png' || $mime == 'image/webp') {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }
    }

    // 5. Simpan sebagai WebP (Kompresi)
    // imagewebp($image, $destination, $quality);
    // Note: PHP di beberapa hosting mungkin perlu fallback jika imagewebp tidak ada, 
    // tapi standar XAMPP/Hosting modern sudah support.
    $saved = false;
    if (function_exists('imagewebp')) {
        $saved = imagewebp($image, $destination, $quality);
    } else {
        // Fallback ke JPEG jika WebP tidak support di server
        $destination = str_replace('.webp', '.jpg', $destination);
        $publicUrl = str_replace('.webp', '.jpg', $publicUrl);
        $saved = imagejpeg($image, $destination, $quality);
    }
    
    imagedestroy($image);

    return $saved ? $publicUrl : false;
}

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
   CART FUNCTIONS
   =========================================
*/

function addToCart($productId, $qty, $customNote = '', $customImage = '') {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    foreach ($_SESSION['cart'] as $cartId => $item) {
        if ($item['product_id'] == $productId && 
            $item['custom_note'] === $customNote && 
            $item['custom_image'] === $customImage) {
            
            $_SESSION['cart'][$cartId]['qty'] += $qty;
            return;
        }
    }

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
   ADDRESS FUNCTIONS
   =========================================
*/
function getUserAddresses($userId) {
    global $conn;
    $addresses = [];
    $sql = "SELECT * FROM addresses WHERE user_id = $userId ORDER BY is_default DESC, created_at DESC";
    $result = $conn->query($sql);
    if($result) {
        while($row = $result->fetch_assoc()) {
            $addresses[] = $row;
        }
    }
    return $addresses;
}

function getAddressById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM addresses WHERE id = $id LIMIT 1";
    $result = $conn->query($sql);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
}

function addAddress($userId, $data) {
    global $conn;
    
    $name = $conn->real_escape_string($data['recipient_name']);
    $phone = $conn->real_escape_string($data['phone_number']);
    $prov = $conn->real_escape_string($data['province']);
    $city = $conn->real_escape_string($data['city']);
    $postal = $conn->real_escape_string($data['postal_code']);
    $dist = $conn->real_escape_string($data['district']);
    $addr = $conn->real_escape_string($data['full_address']);
    $note = isset($data['note']) ? $conn->real_escape_string($data['note']) : '';
    $isDefault = isset($data['is_default']) && $data['is_default'] ? 1 : 0;
    
    if ($isDefault) {
        $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $userId");
    } else {
        $check = $conn->query("SELECT id FROM addresses WHERE user_id = $userId");
        if ($check->num_rows == 0) {
            $isDefault = 1;
        }
    }

    $sql = "INSERT INTO addresses (user_id, recipient_name, phone_number, province, city, postal_code, district, full_address, note, is_default) 
            VALUES ($userId, '$name', '$phone', '$prov', '$city', '$postal', '$dist', '$addr', '$note', $isDefault)";
            
    return $conn->query($sql);
}

/* =========================================
   ORDER FUNCTIONS
   =========================================
*/

function createOrder($userId, $shippingData) {
    global $conn;
    
    $totalAmount = getCartTotal();
    $invoice = 'INV-' . time() . '-' . rand(100,999);
    $name = $conn->real_escape_string($shippingData['name']);
    $phone = $conn->real_escape_string($shippingData['phone']);
    $address = $conn->real_escape_string($shippingData['address']);
    
    $sqlOrder = "INSERT INTO orders (user_id, invoice_number, total_amount, shipping_name, shipping_phone, shipping_address) 
                 VALUES ($userId, '$invoice', $totalAmount, '$name', '$phone', '$address')";
    
    if ($conn->query($sqlOrder)) {
        $orderId = $conn->insert_id;
        
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($item['product_id']);
            if ($product) {
                $pName = $conn->real_escape_string($product['name']);
                $pPrice = $product['price'];
                $qty = $item['qty'];
                $note = $conn->real_escape_string($item['custom_note']);
                $img = $conn->real_escape_string($item['custom_image']);
                
                $sqlItem = "INSERT INTO order_items (order_id, product_id, product_name, product_price, qty, custom_note, custom_image)
                            VALUES ($orderId, {$item['product_id']}, '$pName', $pPrice, $qty, '$note', '$img')";
                $conn->query($sqlItem);
            }
        }
        
        clearCart();
        return $orderId;
    }
    return false;
}

function getUserOrders($userId) {
    global $conn;
    $orders = [];
    $sql = "SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC";
    $result = $conn->query($sql);
    if($result) {
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    return $orders;
}

function getAllOrders() {
    global $conn;
    $orders = [];
    $sql = "SELECT orders.*, users.username FROM orders 
            JOIN users ON orders.user_id = users.id 
            ORDER BY orders.created_at DESC";
    $result = $conn->query($sql);
    if($result) {
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    return $orders;
}

function getOrderDetails($orderId) {
    global $conn;
    $orderId = intval($orderId);
    
    $sql = "SELECT * FROM orders WHERE id = $orderId";
    $orderResult = $conn->query($sql);
    
    if ($orderResult && $orderResult->num_rows > 0) {
        $order = $orderResult->fetch_assoc();
        $items = [];
        $sqlItems = "SELECT * FROM order_items WHERE order_id = $orderId";
        $resItems = $conn->query($sqlItems);
        while($row = $resItems->fetch_assoc()) {
            $items[] = $row;
        }
        $order['items'] = $items;
        return $order;
    }
    return null;
}

function updateOrderStatus($orderId, $status) {
    global $conn;
    $orderId = intval($orderId);
    $status = $conn->real_escape_string($status);
    return $conn->query("UPDATE orders SET status = '$status' WHERE id = $orderId");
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
    
    $check = $conn->query("SELECT id FROM settings WHERE setting_key = '$key'");
    if($check->num_rows > 0) {
        $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
    } else {
        $sql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')";
    }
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

function requireLogin() {
    if (!isset($_SESSION['user'])) { 
        setFlash("Silakan login untuk melanjutkan.");
        header("Location: " . BASE_URL . "/login"); 
        exit(); 
    }
}

// Admin Products CRUD (UPDATED: Use Real Upload)
function addProduct($data, $file) {
    global $conn;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    
    // Default image jika tidak ada upload
    $imagePath = 'https://via.placeholder.com/500?text=No+Image';

    // Proses Upload
    if (isset($file['tmp_name']) && !empty($file['tmp_name'])) {
        $uploaded = uploadAndCompressImage($file, 'uploads/products/');
        if ($uploaded) {
            $imagePath = $uploaded;
        }
    }

    $sql = "INSERT INTO products (name, price, description, category, is_custom, image) VALUES ('$name', $price, '$desc', '$category', $is_custom, '$imagePath')";
    return $conn->query($sql);
}

function updateProduct($id, $data, $file = null) {
    global $conn;
    $id = (int)$id;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;

    $imageQueryPart = "";
    if ($file && isset($file['tmp_name']) && !empty($file['tmp_name'])) {
        $uploaded = uploadAndCompressImage($file, 'uploads/products/');
        if ($uploaded) {
            $imageQueryPart = ", image='$uploaded'";
        }
    }

    $sql = "UPDATE products SET name='$name', price=$price, description='$desc', category='$category', is_custom=$is_custom $imageQueryPart WHERE id=$id";
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    // Optional: Delete file fisik jika perlu
    return $conn->query("DELETE FROM products WHERE id=$id");
}
?>