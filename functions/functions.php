<?php
// functions/functions.php

require_once __DIR__ . '/../config/db.php';

/* =========================================
   IMAGE COMPRESSION FUNCTION (TETAP)
   =========================================
*/
function uploadAndCompressImage($file, $targetDir = 'uploads/') {
    if (!isset($file['tmp_name']) || empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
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
    // Fix: Pastikan BASE_URL tidak double slash jika user config salah
    $publicUrl = rtrim(BASE_URL, '/') . '/' . $targetDir . $filename;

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
   DATABASE FUNCTIONS (PRODUCTS) - UPDATED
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
            $row['is_preorder'] = (bool)($row['is_preorder'] ?? false);
            $row['has_box'] = (bool)($row['has_box'] ?? false);
            $row['has_wood_packing'] = (bool)($row['has_wood_packing'] ?? false);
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
        $product['is_preorder'] = (bool)($product['is_preorder'] ?? false);
        $product['has_box'] = (bool)($product['has_box'] ?? false);
        $product['has_wood_packing'] = (bool)($product['has_wood_packing'] ?? false);
        return $product;
    }
    return null;
}

function addProduct($data, $files) {
    global $conn;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    $is_preorder = isset($data['is_preorder']) ? 1 : 0;
    $po_days = isset($data['po_days']) ? (int)$data['po_days'] : 0;
    $has_box = isset($data['has_box']) ? 1 : 0;
    $box_price = isset($data['box_price']) ? (int)$data['box_price'] : 0;
    $has_wood = isset($data['has_wood_packing']) ? 1 : 0;
    $wood_price = isset($data['wood_price']) ? (int)$data['wood_price'] : 0;
    $wood_capacity = isset($data['wood_capacity']) ? (int)$data['wood_capacity'] : 10;
    
    $imagePath = 'https://via.placeholder.com/500?text=No+Image';
    if (isset($files['image']) && !empty($files['image']['tmp_name'])) {
        $uploaded = uploadAndCompressImage($files['image'], 'uploads/products/');
        if ($uploaded) $imagePath = $uploaded;
    }

    $boxImagePath = '';
    if ($has_box && isset($files['box_image']) && !empty($files['box_image']['tmp_name'])) {
        $uploadedBox = uploadAndCompressImage($files['box_image'], 'uploads/products/extras/');
        if ($uploadedBox) $boxImagePath = $uploadedBox;
    }

    $woodImagePath = '';
    if ($has_wood && isset($files['wood_image']) && !empty($files['wood_image']['tmp_name'])) {
        $uploadedWood = uploadAndCompressImage($files['wood_image'], 'uploads/products/extras/');
        if ($uploadedWood) $woodImagePath = $uploadedWood;
    }

    $sql = "INSERT INTO products 
            (name, price, description, category, is_custom, is_preorder, po_days, image, 
             has_box, box_price, box_image, 
             has_wood_packing, wood_price, wood_capacity, wood_image) 
            VALUES 
            ('$name', $price, '$desc', '$category', $is_custom, $is_preorder, $po_days, '$imagePath', 
             $has_box, $box_price, '$boxImagePath', 
             $has_wood, $wood_price, $wood_capacity, '$woodImagePath')";
    return $conn->query($sql);
}

function updateProduct($id, $data, $files = []) {
    global $conn;
    $id = (int)$id;
    $name = $conn->real_escape_string($data['name']);
    $price = (int)$data['price'];
    $desc = $conn->real_escape_string($data['desc']);
    $category = $conn->real_escape_string($data['category']);
    $is_custom = isset($data['is_custom']) ? 1 : 0;
    $is_preorder = isset($data['is_preorder']) ? 1 : 0;
    $po_days = isset($data['po_days']) ? (int)$data['po_days'] : 0;
    $has_box = isset($data['has_box']) ? 1 : 0;
    $box_price = isset($data['box_price']) ? (int)$data['box_price'] : 0;
    $has_wood = isset($data['has_wood_packing']) ? 1 : 0;
    $wood_price = isset($data['wood_price']) ? (int)$data['wood_price'] : 0;
    $wood_capacity = isset($data['wood_capacity']) ? (int)$data['wood_capacity'] : 10;

    $updates = [
        "name='$name'", "price=$price", "description='$desc'", "category='$category'",
        "is_custom=$is_custom", "is_preorder=$is_preorder", "po_days=$po_days",
        "has_box=$has_box", "box_price=$box_price",
        "has_wood_packing=$has_wood", "wood_price=$wood_price", "wood_capacity=$wood_capacity"
    ];

    if (isset($files['image']) && !empty($files['image']['tmp_name'])) {
        $up = uploadAndCompressImage($files['image'], 'uploads/products/');
        if ($up) $updates[] = "image='$up'";
    }
    if ($has_box && isset($files['box_image']) && !empty($files['box_image']['tmp_name'])) {
        $upBox = uploadAndCompressImage($files['box_image'], 'uploads/products/extras/');
        if ($upBox) $updates[] = "box_image='$upBox'";
    }
    if ($has_wood && isset($files['wood_image']) && !empty($files['wood_image']['tmp_name'])) {
        $upWood = uploadAndCompressImage($files['wood_image'], 'uploads/products/extras/');
        if ($upWood) $updates[] = "wood_image='$upWood'";
    }

    $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id=$id";
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    return $conn->query("DELETE FROM products WHERE id=$id");
}

/* =========================================
   CART FUNCTIONS - UPDATED FOR EXTRAS
   =========================================
*/

// Update: Menambahkan parameter $extras
function addToCart($productId, $qty, $customNote = '', $customImage = '', $extras = []) {
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    
    // Generate Unique ID berdasarkan variasi (termasuk extras)
    $extrasKey = json_encode($extras); 
    
    foreach ($_SESSION['cart'] as $cartId => $item) {
        $existingExtras = isset($item['extras']) ? json_encode($item['extras']) : '[]';
        
        if ($item['product_id'] == $productId && 
            $item['custom_note'] === $customNote && 
            $item['custom_image'] === $customImage &&
            $existingExtras === $extrasKey) {
            
            $_SESSION['cart'][$cartId]['qty'] += $qty; 
            return;
        }
    }
    
    $cartId = uniqid();
    $_SESSION['cart'][$cartId] = [
        'product_id' => $productId, 
        'qty' => $qty, 
        'custom_note' => $customNote, 
        'custom_image' => $customImage,
        'extras' => $extras // Simpan extras ['box'=>true, 'wood'=>true]
    ];
}

function removeFromCart($cartId) { if (isset($_SESSION['cart'][$cartId])) unset($_SESSION['cart'][$cartId]); }
function clearCart() { if (isset($_SESSION['cart'])) $_SESSION['cart'] = []; }
function getCartCount() { return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; }

// Update: Kalkulasi Total dengan Logic Wood & Box
function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($item['product_id']);
            if ($product) {
                // Base Price
                $lineTotal = $product['price'] * $item['qty'];
                
                // Add Box Price
                if (isset($item['extras']['box']) && $item['extras']['box'] == 'true' && $product['has_box']) {
                    $lineTotal += $product['box_price'] * $item['qty'];
                }
                
                // Add Wood Price (Logic: Ceil(Qty / Capacity) * Price)
                if (isset($item['extras']['wood']) && $item['extras']['wood'] == 'true' && $product['has_wood_packing']) {
                    $capacity = $product['wood_capacity'] > 0 ? $product['wood_capacity'] : 1;
                    $packsNeeded = ceil($item['qty'] / $capacity);
                    $lineTotal += $packsNeeded * $product['wood_price'];
                }
                
                $total += $lineTotal;
            }
        }
    }
    return $total;
}

/* =========================================
   ORDER FUNCTIONS - UPDATED
   =========================================
*/
// Logic lain tetap, Create Order yang berubah perhitungan harganya
function getAdminOrdersAdvanced($page = 1, $limit = 10, $search = '', $status = '', $startDate = '', $endDate = '') {
    global $conn;
    $offset = ($page - 1) * $limit;
    $whereClauses = ["1=1"];
    if (!empty($search)) { $s = $conn->real_escape_string($search); $whereClauses[] = "(invoice_number LIKE '%$s%' OR shipping_name LIKE '%$s%' OR shipping_phone LIKE '%$s%')"; }
    if (!empty($status) && $status !== 'all') { $s = $conn->real_escape_string($status); $whereClauses[] = "status = '$s'"; }
    if (!empty($startDate)) { $d = $conn->real_escape_string($startDate); $whereClauses[] = "DATE(created_at) >= '$d'"; }
    if (!empty($endDate)) { $d = $conn->real_escape_string($endDate); $whereClauses[] = "DATE(created_at) <= '$d'"; }
    $whereSql = implode(' AND ', $whereClauses);
    $sql = "SELECT * FROM orders WHERE $whereSql ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);
    $orders = [];
    if($result) {
        while($row = $result->fetch_assoc()) {
            $row['has_preorder'] = false;
            $items = [];
            $sqlItems = "SELECT oi.*, p.image, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $row['id'];
            $resItems = $conn->query($sqlItems);
            while($item = $resItems->fetch_assoc()) {
                if($item['is_preorder']) { $row['has_preorder'] = true; }
                $items[] = $item;
            }
            $row['items'] = $items;
            $orders[] = $row;
        }
    }
    $sqlCount = "SELECT COUNT(*) as total FROM orders WHERE $whereSql";
    $resCount = $conn->query($sqlCount);
    $totalData = $resCount->fetch_assoc()['total'];
    $totalPages = ceil($totalData / $limit);
    return ['data' => $orders, 'total_data' => $totalData, 'total_pages' => $totalPages, 'current_page' => $page];
}

function createOrder($userId, $shippingData) {
    global $conn;
    $totalAmount = getCartTotal(); // Menggunakan fungsi updated di atas
    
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
                // HITUNG HARGA SATUAN EFEKTIF
                // Agar total di DB valid, kita harus mendistribusikan biaya packing ke harga satuan item
                // Atau, cara simpel: simpan harga total item tsb dibagi qty.
                
                $baseTotal = $product['price'] * $item['qty'];
                $labels = [];
                
                // Box
                if (isset($item['extras']['box']) && $item['extras']['box'] == 'true' && $product['has_box']) {
                    $baseTotal += $product['box_price'] * $item['qty'];
                    $labels[] = "+ Box";
                }
                
                // Wood
                if (isset($item['extras']['wood']) && $item['extras']['wood'] == 'true' && $product['has_wood_packing']) {
                    $capacity = $product['wood_capacity'] > 0 ? $product['wood_capacity'] : 1;
                    $packsNeeded = ceil($item['qty'] / $capacity);
                    $woodCost = $packsNeeded * $product['wood_price'];
                    $baseTotal += $woodCost;
                    $labels[] = "+ Packing Kayu ($packsNeeded pack)";
                }

                // Harga Satuan yang disimpan di DB = Total Line / Qty
                // Ini mungkin menghasilkan desimal, tapi DECIMAL(10,0) di DB akan membulatkan.
                $finalUnitPrice = ceil($baseTotal / $item['qty']);
                
                $pName = $conn->real_escape_string($product['name']);
                if(!empty($labels)) {
                    $pName .= " (" . implode(', ', $labels) . ")";
                }

                $qty = $item['qty'];
                $note = $conn->real_escape_string($item['custom_note']);
                $img = $conn->real_escape_string($item['custom_image']);
                
                $sqlItem = "INSERT INTO order_items (order_id, product_id, product_name, product_price, qty, custom_note, custom_image)
                            VALUES ($orderId, {$item['product_id']}, '$pName', $finalUnitPrice, $qty, '$note', '$img')";
                $conn->query($sqlItem);
            }
        }
        clearCart();
        return $orderId;
    }
    return false;
}

// ... (Sisa fungsi Helper & Midtrans tetap sama) ...
function getUserOrders($userId) { global $conn; $orders = []; $sql = "SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC"; $result = $conn->query($sql); if($result) { while($row = $result->fetch_assoc()) { $orders[] = $row; } } return $orders; }
function getAllOrders() { global $conn; $orders = []; $sql = "SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC"; $result = $conn->query($sql); if($result) { while($row = $result->fetch_assoc()) { $orders[] = $row; } } return $orders; }
function getOrderDetails($orderId) { global $conn; $orderId = intval($orderId); $sql = "SELECT * FROM orders WHERE id = $orderId"; $orderResult = $conn->query($sql); if ($orderResult && $orderResult->num_rows > 0) { $order = $orderResult->fetch_assoc(); $items = []; $sqlItems = "SELECT oi.*, p.image, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $orderId"; $resItems = $conn->query($sqlItems); $hasPreorder = false; while($row = $resItems->fetch_assoc()) { if($row['is_preorder']) $hasPreorder = true; $items[] = $row; } $order['items'] = $items; $order['has_preorder'] = $hasPreorder; return $order; } return null; }
function updateOrderStatus($orderId, $status) { global $conn; $orderId = intval($orderId); $status = $conn->real_escape_string($status); return $conn->query("UPDATE orders SET status = '$status' WHERE id = $orderId"); }
function getUserAddresses($userId) { global $conn; $addresses = []; $sql = "SELECT * FROM addresses WHERE user_id = $userId ORDER BY is_default DESC, created_at DESC"; $result = $conn->query($sql); if($result) { while($row = $result->fetch_assoc()) { $addresses[] = $row; } } return $addresses; }
function getAddressById($id) { global $conn; $id = intval($id); $sql = "SELECT * FROM addresses WHERE id = $id LIMIT 1"; $result = $conn->query($sql); return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null; }
function addAddress($userId, $data) { global $conn; $name = $conn->real_escape_string($data['recipient_name']); $phone = $conn->real_escape_string($data['phone_number']); $prov = $conn->real_escape_string($data['province']); $city = $conn->real_escape_string($data['city']); $postal = $conn->real_escape_string($data['postal_code']); $dist = $conn->real_escape_string($data['district']); $addr = $conn->real_escape_string($data['full_address']); $note = isset($data['note']) ? $conn->real_escape_string($data['note']) : ''; $isDefault = isset($data['is_default']) && $data['is_default'] ? 1 : 0; if ($isDefault) { $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $userId"); } else { $check = $conn->query("SELECT id FROM addresses WHERE user_id = $userId"); if ($check->num_rows == 0) $isDefault = 1; } $sql = "INSERT INTO addresses (user_id, recipient_name, phone_number, province, city, postal_code, district, full_address, note, is_default) VALUES ($userId, '$name', '$phone', '$prov', '$city', '$postal', '$dist', '$addr', '$note', $isDefault)"; return $conn->query($sql); }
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
function updateOrderSnapToken($orderId, $snapToken) { global $conn; $orderId = intval($orderId); $snapToken = $conn->real_escape_string($snapToken); return $conn->query("UPDATE orders SET snap_token = '$snapToken' WHERE id = $orderId"); }
function updateOrderStatusMidtrans($orderId, $status, $paymentType, $midtransId) { global $conn; $orderId = intval($orderId); $status = $conn->real_escape_string($status); $paymentType = $conn->real_escape_string($paymentType); $midtransId = $conn->real_escape_string($midtransId); $time = date('Y-m-d H:i:s'); $dbStatus = 'pending'; if ($status == 'settlement' || $status == 'capture') { $dbStatus = 'paid'; } else if ($status == 'expire' || $status == 'cancel' || $status == 'deny' || $status == 'failure') { $dbStatus = 'cancelled'; } else if ($status == 'pending') { $dbStatus = 'pending'; } else { return true; } $sql = "UPDATE orders SET status = '$dbStatus', payment_type = '$paymentType', midtrans_id = '$midtransId', payment_time = '$time' WHERE id = $orderId"; return $conn->query($sql); }
?>