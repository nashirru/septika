<?php
// functions/functions.php

require_once __DIR__ . '/../config/db.php';

/* =========================================
   IMAGE COMPRESSION FUNCTION
   =========================================
*/
function uploadAndCompressImage($file, $targetDir = 'uploads/') {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) return false;
    
    $uploadPath = __DIR__ . '/../' . $targetDir;
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $info = getimagesize($file['tmp_name']);
    if (!$info) return false;

    $mime = $info['mime'];
    $quality = 75;
    
    $filename = md5(uniqid(rand(), true)) . '.webp';
    $destination = $uploadPath . $filename;
    $publicUrl = BASE_URL . '/' . $targetDir . $filename;

    switch ($mime) {
        case 'image/jpeg': case 'image/jpg': $image = imagecreatefromjpeg($file['tmp_name']); break;
        case 'image/png': $image = imagecreatefrompng($file['tmp_name']); break;
        case 'image/gif': $image = imagecreatefromgif($file['tmp_name']); break;
        case 'image/webp': $image = imagecreatefromwebp($file['tmp_name']); break;
        case 'image/bmp': case 'image/x-ms-bmp': $image = imagecreatefrombmp($file['tmp_name']); break;
        default: return false;
    }

    if (!$image) return false;

    $width = imagesx($image);
    $height = imagesy($image);
    $maxWidth = 1000;

    if ($width > $maxWidth) {
        $newWidth = $maxWidth;
        $newHeight = floor($height * ($maxWidth / $width));
        $tmpImage = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($tmpImage, false);
        imagesavealpha($tmpImage, true);
        $transparent = imagecolorallocatealpha($tmpImage, 255, 255, 255, 127);
        imagefilledrectangle($tmpImage, 0, 0, $newWidth, $newHeight, $transparent);
        imagecopyresampled($tmpImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);
        $image = $tmpImage;
    } else {
        if ($mime == 'image/png' || $mime == 'image/webp') {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }
    }

    $saved = false;
    if (function_exists('imagewebp')) {
        $saved = imagewebp($image, $destination, $quality);
    } else {
        $destination = str_replace('.webp', '.jpg', $destination);
        $publicUrl = str_replace('.webp', '.jpg', $publicUrl);
        $saved = imagejpeg($image, $destination, $quality);
    }
    
    imagedestroy($image);
    return $saved ? $publicUrl : false;
}

/* =========================================
   DATABASE FUNCTIONS (PRODUCTS)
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
            // Handle Pre-Order
            $row['is_preorder'] = isset($row['is_preorder']) ? (bool)$row['is_preorder'] : false;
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
        $product['is_preorder'] = isset($product['is_preorder']) ? (bool)$product['is_preorder'] : false;
        $product['description'] = $product['description'] ?? '';
        return $product;
    }
    return null;
}

// Admin Products CRUD
function addProduct($data, $file) {
    global $conn;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    $is_preorder = isset($data['is_preorder']) ? 1 : 0; // Pre-Order Logic
    
    $imagePath = 'https://via.placeholder.com/500?text=No+Image';

    if (isset($file['tmp_name']) && !empty($file['tmp_name'])) {
        $uploaded = uploadAndCompressImage($file, 'uploads/products/');
        if ($uploaded) {
            $imagePath = $uploaded;
        }
    }

    $sql = "INSERT INTO products (name, price, description, category, is_custom, is_preorder, image) VALUES ('$name', $price, '$desc', '$category', $is_custom, $is_preorder, '$imagePath')";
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
    $is_preorder = isset($data['is_preorder']) ? 1 : 0; // Pre-Order Logic

    $imageQueryPart = "";
    if ($file && isset($file['tmp_name']) && !empty($file['tmp_name'])) {
        $uploaded = uploadAndCompressImage($file, 'uploads/products/');
        if ($uploaded) {
            $imageQueryPart = ", image='$uploaded'";
        }
    }

    $sql = "UPDATE products SET name='$name', price=$price, description='$desc', category='$category', is_custom=$is_custom, is_preorder=$is_preorder $imageQueryPart WHERE id=$id";
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    return $conn->query("DELETE FROM products WHERE id=$id");
}

/* =========================================
   CART & CHECKOUT
   =========================================
*/
function addToCart($productId, $qty, $customNote = '', $customImage = '') {
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    foreach ($_SESSION['cart'] as $cartId => $item) {
        if ($item['product_id'] == $productId && $item['custom_note'] === $customNote && $item['custom_image'] === $customImage) {
            $_SESSION['cart'][$cartId]['qty'] += $qty; return;
        }
    }
    $cartId = uniqid();
    $_SESSION['cart'][$cartId] = ['product_id' => $productId, 'qty' => $qty, 'custom_note' => $customNote, 'custom_image' => $customImage];
}
function removeFromCart($cartId) { if (isset($_SESSION['cart'][$cartId])) unset($_SESSION['cart'][$cartId]); }
function clearCart() { if (isset($_SESSION['cart'])) $_SESSION['cart'] = []; }
function getCartCount() { return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; }
function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($item['product_id']);
            if ($product) $total += $product['price'] * $item['qty'];
        }
    }
    return $total;
}

/* =========================================
   ORDER FUNCTIONS (ADVANCED)
   =========================================
*/

// Fetch Orders khusus Admin dengan Filter, Sort, Pagination
function getAdminOrdersAdvanced($page = 1, $limit = 10, $search = '', $status = '', $startDate = '', $endDate = '') {
    global $conn;
    
    $offset = ($page - 1) * $limit;
    $whereClauses = ["1=1"]; // Default true

    // 1. Filter Search
    if (!empty($search)) {
        $s = $conn->real_escape_string($search);
        $whereClauses[] = "(invoice_number LIKE '%$s%' OR shipping_name LIKE '%$s%' OR shipping_phone LIKE '%$s%')";
    }

    // 2. Filter Status
    if (!empty($status) && $status !== 'all') {
        $s = $conn->real_escape_string($status);
        $whereClauses[] = "status = '$s'";
    }

    // 3. Filter Tanggal
    if (!empty($startDate)) {
        $d = $conn->real_escape_string($startDate);
        $whereClauses[] = "DATE(created_at) >= '$d'";
    }
    if (!empty($endDate)) {
        $d = $conn->real_escape_string($endDate);
        $whereClauses[] = "DATE(created_at) <= '$d'";
    }

    $whereSql = implode(' AND ', $whereClauses);

    // Query Utama
    $sql = "SELECT * FROM orders WHERE $whereSql ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);
    
    $orders = [];
    if($result) {
        while($row = $result->fetch_assoc()) {
            // Cek apakah order ini mengandung item Pre-Order
            $row['has_preorder'] = false;
            $items = [];
            
            // Fetch Items sekalian agar efisien di tampilan
            $sqlItems = "SELECT oi.*, p.image, p.is_preorder 
                         FROM order_items oi 
                         LEFT JOIN products p ON oi.product_id = p.id 
                         WHERE oi.order_id = " . $row['id'];
            $resItems = $conn->query($sqlItems);
            
            while($item = $resItems->fetch_assoc()) {
                if($item['is_preorder']) {
                    $row['has_preorder'] = true;
                }
                $items[] = $item;
            }
            $row['items'] = $items;
            $orders[] = $row;
        }
    }

    // Hitung Total Data untuk Pagination
    $sqlCount = "SELECT COUNT(*) as total FROM orders WHERE $whereSql";
    $resCount = $conn->query($sqlCount);
    $totalData = $resCount->fetch_assoc()['total'];
    $totalPages = ceil($totalData / $limit);

    return [
        'data' => $orders,
        'total_data' => $totalData,
        'total_pages' => $totalPages,
        'current_page' => $page
    ];
}

function createOrder($userId, $shippingData) {
    global $conn;
    $totalAmount = getCartTotal();
    
    // Generate Invoice
    $dateCode = date('ymd'); 
    $prefix = "SPTK" . $dateCode; 
    $sqlCount = "SELECT invoice_number FROM orders WHERE invoice_number LIKE '$prefix%' ORDER BY id DESC LIMIT 1";
    $resCount = $conn->query($sqlCount);
    $nextNumber = 1;
    if ($resCount && $resCount->num_rows > 0) {
        $lastInvoice = $resCount->fetch_assoc()['invoice_number'];
        $lastSequence = intval(substr($lastInvoice, -3));
        $nextNumber = $lastSequence + 1;
    }
    $sequenceStr = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    $invoice = $prefix . $sequenceStr;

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

// Get All Orders (Simple - for dashboard count only)
function getAllOrders() {
    global $conn;
    $orders = [];
    $sql = "SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC";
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
        // Updated query to include product details for images
        $sqlItems = "SELECT oi.*, p.image, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $orderId";
        $resItems = $conn->query($sqlItems);
        $hasPreorder = false;
        while($row = $resItems->fetch_assoc()) {
            if($row['is_preorder']) $hasPreorder = true;
            $items[] = $row;
        }
        $order['items'] = $items;
        $order['has_preorder'] = $hasPreorder;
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
   HELPER & ADDRESS & USER
   =========================================
*/
function getUserAddresses($userId) {
    global $conn;
    $addresses = [];
    $sql = "SELECT * FROM addresses WHERE user_id = $userId ORDER BY is_default DESC, created_at DESC";
    $result = $conn->query($sql);
    if($result) { while($row = $result->fetch_assoc()) { $addresses[] = $row; } }
    return $addresses;
}
function getAddressById($id) {
    global $conn; $id = intval($id);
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
    
    if ($isDefault) { $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $userId"); } 
    else { $check = $conn->query("SELECT id FROM addresses WHERE user_id = $userId"); if ($check->num_rows == 0) $isDefault = 1; }

    $sql = "INSERT INTO addresses (user_id, recipient_name, phone_number, province, city, postal_code, district, full_address, note, is_default) VALUES ($userId, '$name', '$phone', '$prov', '$city', '$postal', '$dist', '$addr', '$note', $isDefault)";
    return $conn->query($sql);
}
function formatRupiah($angka) { return "Rp " . number_format($angka, 0, ',', '.'); }
function redirect($url) { header("Location: " . BASE_URL . $url); exit(); }
function setFlash($message, $type = 'success') { $_SESSION['flash'] = ['msg' => $message, 'type' => $type]; }
function getFlash() { if (isset($_SESSION['flash'])) { $flash = $_SESSION['flash']; unset($_SESSION['flash']); return $flash; } return null; }
function getSetting($key) { global $conn; $sql = "SELECT setting_value FROM settings WHERE setting_key = '$key' LIMIT 1"; $result = $conn->query($sql); return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['setting_value'] : ''; }
function updateSetting($key, $value) { global $conn; $value = $conn->real_escape_string($value); $check = $conn->query("SELECT id FROM settings WHERE setting_key = '$key'"); if($check->num_rows > 0) { $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'"; } else { $sql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')"; } return $conn->query($sql); }
function registerUser($username, $password) { global $conn; $username = $conn->real_escape_string(trim($username)); $check = $conn->query("SELECT id FROM users WHERE username = '$username'"); if ($check && $check->num_rows > 0) return ['status' => false, 'msg' => 'Username sudah ada!']; $hashed = password_hash($password, PASSWORD_DEFAULT); $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed', 'user')"; return $conn->query($sql) ? ['status' => true, 'msg' => 'Registrasi sukses!'] : ['status' => false, 'msg' => 'Gagal registrasi']; }
function loginUser($username, $password) { global $conn; $username = $conn->real_escape_string($username); $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1"; $result = $conn->query($sql); if ($result && $result->num_rows > 0) { $user = $result->fetch_assoc(); if (password_verify($password, $user['password'])) { $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']]; return true; } } return false; }
function logoutUser() { unset($_SESSION['user']); session_destroy(); }
function isAdmin() { return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'; }
function requireAdmin() { if (!isAdmin()) { header("Location: " . BASE_URL . "/login"); exit(); } }
function requireLogin() { if (!isset($_SESSION['user'])) { $currentRoute = isset($_GET['route']) ? '/' . $_GET['route'] : '/home'; $_SESSION['login_redirect'] = $currentRoute; setFlash("Silakan login untuk melanjutkan checkout."); header("Location: " . BASE_URL . "/login"); exit(); } }

/* =========================================
   MIDTRANS FUNCTIONS (ADDED)
   =========================================
*/

// Update Order dengan Snap Token
function updateOrderSnapToken($orderId, $snapToken) {
    global $conn;
    $orderId = intval($orderId);
    $snapToken = $conn->real_escape_string($snapToken);
    return $conn->query("UPDATE orders SET snap_token = '$snapToken' WHERE id = $orderId");
}

// Update Status Order Berdasarkan Notifikasi Midtrans
function updateOrderStatusMidtrans($orderId, $status, $paymentType, $midtransId) {
    global $conn;
    $orderId = intval($orderId);
    $status = $conn->real_escape_string($status);
    $paymentType = $conn->real_escape_string($paymentType);
    $midtransId = $conn->real_escape_string($midtransId);
    $time = date('Y-m-d H:i:s');
    
    // Mapping status Midtrans ke status Database Septika
    // Enum DB: 'pending','paid','printed','packed','shipped','completed','cancelled'
    $dbStatus = 'pending';
    
    switch ($status) {
        case 'capture':
        case 'settlement':
            $dbStatus = 'paid';
            break;
        case 'pending':
            $dbStatus = 'pending';
            break;
        case 'deny':
        case 'expire':
        case 'cancel':
        case 'failure':
            $dbStatus = 'cancelled';
            break;
        default:
            $dbStatus = 'pending';
            break;
    }

    $sql = "UPDATE orders SET 
            status = '$dbStatus', 
            payment_type = '$paymentType', 
            midtrans_id = '$midtransId',
            payment_time = '$time'
            WHERE id = $orderId";
            
    return $conn->query($sql);
}
?>