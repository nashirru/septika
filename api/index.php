<?php
// api/index.php - FULL COMPLETE VERSION (SEPTIKA ADMIN PRO)
// Features: Dashboard Analytics, Settings, Orders, Products, Hero, Showcase, Print PDF
// All features included. No code removed.

error_reporting(E_ALL); 
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// --- 1. CORS & HEADERS ---
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');
}

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE, PUT");         
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
        header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}, ngrok-skip-browser-warning, Authorization, Content-Type");
    exit(0);
}

// Default Header JSON (Kecuali Print PDF)
if (!isset($_GET['endpoint']) || $_GET['endpoint'] !== 'print-resi') {
    header("Content-Type: application/json; charset=UTF-8");
}

ob_start();

// --- 2. BASE CONFIG ---
if (!defined('BASE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $baseUrl = str_replace('/api', '', $scriptDir);
    $baseUrl = rtrim($baseUrl, '/');
    define('BASE_URL', $protocol . "://" . $host . $baseUrl);
}

function sendJson($status, $msg, $data = null) {
    ob_end_clean(); 
    echo json_encode(['status' => $status, 'message' => $msg, 'data' => $data]);
    exit();
}

// --- 3. DATABASE CONNECTION ---
try {
    // Auto-detect connection file
    $possiblePaths = [
        __DIR__ . '/../functions/functions.php',
        __DIR__ . '/../functions.php',
        $_SERVER['DOCUMENT_ROOT'] . '/septika/functions/functions.php',
        __DIR__ . '/../config/db.php'
    ];

    $conn = null;

    foreach ($possiblePaths as $path) { 
        if (file_exists($path)) { 
            require_once $path;
            if(isset($conn)) break; 
        } 
    }

    // Fallback connection
    if (!$conn) {
        $db_host = 'localhost'; 
        $db_user = 'root'; 
        $db_pass = ''; 
        $db_name = 'septika';
        
        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    }
    
    if ($conn->connect_error) throw new Exception("Koneksi Database Gagal: " . $conn->connect_error);
    
    // Set charset
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    sendJson('error', 'Server Error: ' . $e->getMessage());
}

// --- 4. AUTH HELPER ---
function checkAuth() {
    global $conn;
    $token = '';

    $headers = apache_request_headers();
    $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '');
    
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $token = $matches[1];
    }
    
    // Fallback: URL Parameter (for PDF)
    if (empty($token) && isset($_GET['token'])) {
        $token = $_GET['token'];
    }

    if (!empty($token)) {
        $decoded = base64_decode($token);
        $parts = explode(':', $decoded);
        if(count($parts) === 2) {
            $userId = $parts[0];
            $signature = $parts[1];
            
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'admin' LIMIT 1");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result && $row = $result->fetch_assoc()) {
                if($signature === substr($row['password'], 0, 10)) return $row;
            }
        }
    }
    
    http_response_code(401);
    if(isset($_GET['endpoint']) && $_GET['endpoint'] === 'print-resi') {
        die("Unauthorized Access. Token Invalid or Expired.");
    }
    sendJson('error', 'Sesi kadaluarsa, silakan login ulang.');
}

// --- 5. UPLOAD HELPER ---
function handleUpload($fileInputName, $targetDir = '../uploads/products/') {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] != 0) return null;
    
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($_FILES[$fileInputName]['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowedExts)) return null;

    $filename = time() . '_' . uniqid() . '.' . $ext;
    $targetFile = $targetDir . $filename;
    
    $check = getimagesize($_FILES[$fileInputName]['tmp_name']);
    if($check === false) return null;

    if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetFile)) {
        return str_replace('../', '', $targetFile);
    }
    return null;
}

// --- 6. ROUTER ---
$method = $_SERVER['REQUEST_METHOD'];
$endpoint = isset($_GET['endpoint']) ? $_GET['endpoint'] : '';

try {
    // --- PUBLIC ENDPOINTS ---
    
    if ($endpoint === 'check_connection') sendJson('success', 'Connected', ['base_url' => BASE_URL]);
    
    if ($endpoint === 'login' && $method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $conn->real_escape_string($input['username'] ?? '');
        $password = $input['password'] ?? '';
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                if ($user['role'] !== 'admin') sendJson('error', 'Bukan akun Admin.');
                
                $token = base64_encode($user['id'] . ':' . substr($user['password'], 0, 10));
                sendJson('success', 'Login OK', ['token' => $token, 'user' => $user['username']]);
            } else sendJson('error', 'Password salah.');
        }
        sendJson('error', 'Username tidak ditemukan.');
    }

    // --- PROTECTED ENDPOINTS ---
    $user = checkAuth();

    switch ($endpoint) {
        
        // --- 1. DASHBOARD ANALYTICS (NEW & IMPROVED) ---
        case 'dashboard-stats':
            if ($method === 'GET') {
                $period = $_GET['period'] ?? '30days'; 
                
                // Set Date Range
                $endDate = date('Y-m-d');
                if ($period === 'today') {
                    $startDate = date('Y-m-d');
                    $prevEndDate = date('Y-m-d', strtotime('-1 day'));
                    $prevStartDate = date('Y-m-d', strtotime('-1 day'));
                } elseif ($period === '7days') {
                    $startDate = date('Y-m-d', strtotime('-6 days'));
                    $prevEndDate = date('Y-m-d', strtotime('-7 days'));
                    $prevStartDate = date('Y-m-d', strtotime('-13 days'));
                } else { // 30days default
                    $startDate = date('Y-m-d', strtotime('-29 days'));
                    $prevEndDate = date('Y-m-d', strtotime('-30 days'));
                    $prevStartDate = date('Y-m-d', strtotime('-59 days'));
                }

                // Helper to fetch stats
                function getStats($conn, $start, $end) {
                    $s = $conn->real_escape_string($start);
                    $e = $conn->real_escape_string($end);
                    
                    // Revenue (Completed/Shipped)
                    $sqlRev = "SELECT SUM(total_amount) as rev, COUNT(*) as orders FROM orders 
                               WHERE DATE(created_at) >= '$s' AND DATE(created_at) <= '$e' 
                               AND status != 'cancelled' AND status != 'pending'";
                    $resRev = $conn->query($sqlRev)->fetch_assoc();
                    
                    // All Orders count
                    $sqlAllOrd = "SELECT COUNT(*) as total_ord FROM orders WHERE DATE(created_at) >= '$s' AND DATE(created_at) <= '$e'";
                    $resAllOrd = $conn->query($sqlAllOrd)->fetch_assoc();

                    // Unique Customers
                    $sqlCust = "SELECT COUNT(DISTINCT shipping_phone) as cust FROM orders WHERE DATE(created_at) >= '$s' AND DATE(created_at) <= '$e'";
                    $resCust = $conn->query($sqlCust)->fetch_assoc();

                    // Total Products (Static)
                    $pCount = $conn->query("SELECT COUNT(*) as t FROM products")->fetch_assoc()['t'];

                    return [
                        'revenue' => (float)$resRev['rev'],
                        'valid_orders' => (int)$resRev['orders'],
                        'total_orders' => (int)$resAllOrd['total_ord'],
                        'customers' => (int)$resCust['cust'],
                        'products' => $pCount
                    ];
                }

                $current = getStats($conn, $startDate, $endDate);
                $previous = getStats($conn, $prevStartDate, $prevEndDate);

                // Growth Calculator
                function calcGrowth($curr, $prev) {
                    if ($prev == 0) return $curr > 0 ? 100 : 0;
                    return round((($curr - $prev) / $prev) * 100, 1);
                }

                $kpi = [
                    'revenue' => [
                        'value' => $current['revenue'],
                        'growth' => calcGrowth($current['revenue'], $previous['revenue'])
                    ],
                    'orders' => [
                        'value' => $current['total_orders'],
                        'growth' => calcGrowth($current['total_orders'], $previous['total_orders'])
                    ],
                    'customers' => [
                        'value' => $current['customers'],
                        'growth' => calcGrowth($current['customers'], $previous['customers'])
                    ],
                    'conversion' => [
                        'value' => $current['total_orders'] > 0 ? round(($current['valid_orders'] / $current['total_orders']) * 100, 1) : 0,
                        'growth' => 0 
                    ]
                ];

                // Chart Data (Daily)
                $chartData = [];
                $start = new DateTime($startDate);
                $end = new DateTime($endDate);
                $end->modify('+1 day');
                $interval = new DateInterval('P1D');
                $periodRange = new DatePeriod($start, $interval, $end);

                foreach ($periodRange as $dt) {
                    $d = $dt->format('Y-m-d');
                    $chartData[$d] = ['date' => $d, 'revenue' => 0, 'orders' => 0];
                }

                $s = $conn->real_escape_string($startDate);
                $e = $conn->real_escape_string($endDate);
                
                $sqlChart = "SELECT DATE(created_at) as d, SUM(total_amount) as rev, COUNT(*) as ord 
                             FROM orders 
                             WHERE DATE(created_at) >= '$s' AND DATE(created_at) <= '$e' 
                             AND status != 'cancelled' 
                             GROUP BY DATE(created_at)";
                $resChart = $conn->query($sqlChart);
                while($row = $resChart->fetch_assoc()) {
                    if(isset($chartData[$row['d']])) {
                        $chartData[$row['d']]['revenue'] = (float)$row['rev'];
                        $chartData[$row['d']]['orders'] = (int)$row['ord'];
                    }
                }

                // Status Distribution
                $statusCounts = [
                    'pending' => 0, 'paid' => 0, 'printed' => 0, 
                    'packed' => 0, 'shipped' => 0, 'completed' => 0, 'cancelled' => 0
                ];
                $sqlStatus = "SELECT status, COUNT(*) as c FROM orders WHERE DATE(created_at) >= '$s' AND DATE(created_at) <= '$e' GROUP BY status";
                $resStatus = $conn->query($sqlStatus);
                while($row = $resStatus->fetch_assoc()) {
                    $statusCounts[$row['status']] = (int)$row['c'];
                }

                sendJson('success', 'Dashboard Data', [
                    'period' => $period,
                    'kpi' => $kpi,
                    'chart' => array_values($chartData),
                    'status_distribution' => $statusCounts,
                    'debug' => ['start' => $startDate, 'end' => $endDate]
                ]);
            }
            break;

        // --- 2. SETTINGS (MERGED: TEXT + FILES) ---
        case 'settings':
            if ($method === 'GET') {
                $res = $conn->query("SELECT * FROM settings");
                $settings = [];
                while($row = $res->fetch_assoc()) {
                    $val = $row['setting_value'];
                    // Add Base URL for image paths
                    if ((str_contains($row['setting_key'], 'img') || str_contains($row['setting_key'], 'gallery')) && $val && !str_starts_with($val, 'http')) {
                         $val = BASE_URL . '/' . $val;
                    }
                    $settings[$row['setting_key']] = $val;
                }
                sendJson('success', 'All Settings', $settings);
            }
            elseif ($method === 'POST') {
                $conn->begin_transaction();
                try {
                    // 1. Handle JSON/POST Data (Text)
                    $dataToUpdate = [];
                    if (strpos($_SERVER["CONTENT_TYPE"] ?? '', 'application/json') !== false) {
                        $dataToUpdate = json_decode(file_get_contents('php://input'), true);
                    } else {
                        $dataToUpdate = $_POST;
                    }

                    if (!empty($dataToUpdate)) {
                        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                        foreach ($dataToUpdate as $key => $value) {
                            if ($value === null) continue;
                            $stmt->bind_param("sss", $key, $value, $value);
                            $stmt->execute();
                        }
                    }

                    // 2. Handle File Uploads (Images)
                    if (!empty($_FILES)) {
                        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                        foreach ($_FILES as $key => $fileData) {
                            if ($fileData['error'] === 0) {
                                $uploadedPath = handleUpload($key, '../uploads/settings/');
                                if ($uploadedPath) {
                                    $stmt->bind_param("sss", $key, $uploadedPath, $uploadedPath);
                                    $stmt->execute();
                                }
                            }
                        }
                    }

                    $conn->commit();
                    sendJson('success', 'Pengaturan berhasil disimpan.');
                } catch (Exception $e) {
                    $conn->rollback();
                    sendJson('error', 'Gagal menyimpan: ' . $e->getMessage());
                }
            }
            break;

        // --- 3. TESTIMONIALS ---
        case 'testimonials':
            if ($method === 'GET') {
                $res = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
                $data = [];
                while($row = $res->fetch_assoc()) {
                    if($row['image'] && !str_starts_with($row['image'], 'http')) $row['image'] = BASE_URL . '/' . $row['image'];
                    $data[] = $row;
                }
                sendJson('success', 'List Testimoni', $data);
            } 
            elseif ($method === 'POST') {
                $id = isset($_POST['id']) ? intval($_POST['id']) : null;
                $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '-';
                $imagePath = handleUpload('image', '../uploads/testimonials/');
                
                if ($id) {
                    if ($imagePath) {
                        $conn->query("UPDATE testimonials SET image = '$imagePath', customer_name='$name' WHERE id = $id");
                        sendJson('success', 'Testimoni update');
                    } else {
                        $conn->query("UPDATE testimonials SET customer_name='$name' WHERE id = $id");
                         sendJson('success', 'Testimoni info update');
                    }
                } else {
                    if (!$imagePath) sendJson('error', 'Gambar wajib diupload');
                    $stmt = $conn->prepare("INSERT INTO testimonials (customer_name, image) VALUES (?, ?)");
                    $stmt->bind_param("ss", $name, $imagePath);
                    if($stmt->execute()) sendJson('success', 'Testimoni ditambahkan');
                }
                sendJson('error', 'Gagal menyimpan testimoni');
            } 
            elseif ($method === 'DELETE') {
                $id = intval($_GET['id']);
                $conn->query("DELETE FROM testimonials WHERE id=$id");
                sendJson('success', 'Testimoni dihapus');
            }
            break;

        // --- 4. CUSTOM SHOWCASE ---
        case 'custom-showcase':
            if ($method === 'GET') {
                $res = $conn->query("SELECT * FROM custom_showcases ORDER BY sort_order ASC, id DESC");
                $data = [];
                while($row = $res->fetch_assoc()) {
                    if($row['image'] && !str_starts_with($row['image'], 'http')) $row['image'] = BASE_URL . '/' . $row['image'];
                    $data[] = $row;
                }
                sendJson('success', 'List Showcase', $data);
            } 
            elseif ($method === 'POST') {
                $id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;
                $title = $conn->real_escape_string($_POST['title']);
                $link = $conn->real_escape_string($_POST['link']);
                $desc = $conn->real_escape_string($_POST['desc']);
                
                $imagePath = handleUpload('image', '../uploads/showcase/');

                if ($id) {
                    $sql = "UPDATE custom_showcases SET title='$title', link='$link', description='$desc'";
                    if ($imagePath) $sql .= ", image='$imagePath'"; 
                    $sql .= " WHERE id=$id";
                    if($conn->query($sql)) sendJson('success', 'Showcase diupdate');
                } else {
                    if (!$imagePath) $imagePath = 'assets/default-showcase.jpg';
                    $sql = "INSERT INTO custom_showcases (title, link, description, image) VALUES ('$title', '$link', '$desc', '$imagePath')";
                    if($conn->query($sql)) sendJson('success', 'Showcase baru disimpan');
                }
                sendJson('error', 'Gagal database: ' . $conn->error);
            } 
            elseif ($method === 'DELETE') {
                $id = intval($_GET['id']);
                $conn->query("DELETE FROM custom_showcases WHERE id=$id");
                sendJson('success', 'Showcase dihapus');
            }
            break;

        // --- 5. ORDERS ---
        case 'orders':
            if ($method === 'GET') {
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $status = isset($_GET['status']) ? $_GET['status'] : 'all';
                $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';

                $offset = ($page - 1) * $limit;
                $where = "1=1";
                
                if($search) { 
                    $s = $conn->real_escape_string($search); 
                    $where .= " AND (invoice_number LIKE '%$s%' OR shipping_name LIKE '%$s%')"; 
                }
                if($status && $status !== 'all') { 
                    $s = $conn->real_escape_string($status); 
                    $where .= " AND status = '$s'"; 
                }
                if($startDate) $where .= " AND DATE(created_at) >= '$startDate'";
                if($endDate) $where .= " AND DATE(created_at) <= '$endDate'";

                $sql = "SELECT * FROM orders WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
                $res = $conn->query($sql);
                $orders = [];
                while($row = $res->fetch_assoc()) {
                    $row['items'] = [];
                    $qItems = $conn->query("SELECT oi.*, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE order_id=".$row['id']);
                    $hasPO = false;
                    while($item = $qItems->fetch_assoc()){
                        if($item['is_preorder']) $hasPO = true;
                        $row['items'][] = $item;
                    }
                    $row['has_preorder'] = $hasPO;
                    $orders[] = $row;
                }
                
                $total = $conn->query("SELECT COUNT(*) as t FROM orders WHERE $where")->fetch_assoc()['t'];
                $totalPages = ceil($total / $limit);
                
                sendJson('success', 'List orders', [
                    'data' => $orders, 
                    'total_data' => $total, 
                    'total_pages' => $totalPages, 
                    'current_page' => $page
                ]);
            }
            break;

        case 'update-order':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $oid = intval($input['id']);
                $ostatus = $conn->real_escape_string($input['status']);
                if($conn->query("UPDATE orders SET status='$ostatus' WHERE id=$oid")) sendJson('success', 'Updated');
                sendJson('error', 'Update Failed');
            }
            break;

        // --- 6. PRODUCTS ---
        case 'products':
             if ($method === 'GET') {
                if(isset($_GET['id'])) {
                    $id = intval($_GET['id']);
                    $res = $conn->query("SELECT * FROM products WHERE id=$id");
                    if($res && $row = $res->fetch_assoc()) {
                        foreach(['image', 'box_image', 'wood_image'] as $f) {
                            if($row[$f] && !str_starts_with($row[$f], 'http')) $row[$f] = BASE_URL . '/' . $row[$f];
                        }
                        sendJson('success', 'Detail', $row);
                    }
                    else sendJson('error', 'Not found');
                } else {
                    $adminView = isset($_GET['admin_view']) ? true : false;
                    $where = $adminView ? "1=1" : "is_active=1";
                    
                    $res = $conn->query("SELECT * FROM products WHERE $where ORDER BY is_featured DESC, id DESC");
                    $products = [];
                    while($row = $res->fetch_assoc()) {
                        if($row['image'] && !str_starts_with($row['image'], 'http')) $row['image'] = BASE_URL . '/' . $row['image'];
                        $products[] = $row;
                    }
                    sendJson('success', 'Products', $products);
                }
             }

             if ($method === 'POST') {
                 $name = $conn->real_escape_string($_POST['name']);
                 $price = floatval($_POST['price']);
                 $min_order = isset($_POST['min_order']) ? intval($_POST['min_order']) : 1;
                 $category = $conn->real_escape_string($_POST['category']);
                 $desc = $conn->real_escape_string($_POST['desc']);
                 $is_preorder = isset($_POST['is_preorder']) ? intval($_POST['is_preorder']) : 0;
                 $po_days = intval($_POST['po_days'] ?? 0);
                 $has_box = isset($_POST['has_box']) ? intval($_POST['has_box']) : 0;
                 $box_price = floatval($_POST['box_price'] ?? 0);
                 $has_wood = isset($_POST['has_wood_packing']) ? intval($_POST['has_wood_packing']) : 0;
                 $wood_price = floatval($_POST['wood_price'] ?? 0);

                 $imgSqlPart = ""; 
                 $boxImgSqlPart = ""; 
                 $woodImgSqlPart = "";
                 
                 $mainImg = handleUpload('image');
                 if($mainImg) $imgSqlPart = ", image='$mainImg'";
                 
                 $boxImg = handleUpload('box_image');
                 if($boxImg) $boxImgSqlPart = ", box_image='$boxImg'";

                 $woodImg = handleUpload('wood_image');
                 if($woodImg) $woodImgSqlPart = ", wood_image='$woodImg'";

                 if(isset($_POST['id']) && !empty($_POST['id'])) {
                     $id = intval($_POST['id']);
                     $sql = "UPDATE products SET 
                            name='$name', price=$price, min_order=$min_order, category='$category', description='$desc',
                            is_preorder=$is_preorder, po_days=$po_days,
                            has_box=$has_box, box_price=$box_price $boxImgSqlPart,
                            has_wood_packing=$has_wood, wood_price=$wood_price $woodImgSqlPart
                            $imgSqlPart
                            WHERE id=$id";
                     
                     if($conn->query($sql)) sendJson('success', 'Produk berhasil diupdate');
                 } else {
                     $mainImgPath = $mainImg ?? 'assets/default.jpg';
                     $boxImgPath = $boxImg ?? '';
                     $woodImgPath = $woodImg ?? '';

                     $sql = "INSERT INTO products 
                            (name, price, min_order, category, description, image, is_preorder, po_days, has_box, box_price, has_wood_packing, wood_price, box_image, wood_image, is_active)
                            VALUES 
                            ('$name', $price, $min_order, '$category', '$desc', '$mainImgPath', $is_preorder, $po_days, $has_box, $box_price, $has_wood, $wood_price, '$boxImgPath', '$woodImgPath', 1)";
                     
                     if($conn->query($sql)) sendJson('success', 'Produk baru berhasil ditambahkan');
                 }
                 sendJson('error', 'Gagal menyimpan ke Database: ' . $conn->error);
             }

             if ($method === 'DELETE') {
                 $id = intval($_GET['id']);
                 if($conn->query("DELETE FROM products WHERE id=$id")) sendJson('success', 'Produk dihapus');
                 else sendJson('error', 'Gagal hapus DB');
             }
             break;

        case 'product-toggle':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $id = intval($input['id']);
                $type = $conn->real_escape_string($input['type']);
                if(!in_array($type, ['is_active', 'is_featured'])) sendJson('error', 'Tipe toggle tidak valid');

                $curr = $conn->query("SELECT $type FROM products WHERE id=$id")->fetch_assoc()[$type];
                $newVal = ($curr == 1) ? 0 : 1;

                if($conn->query("UPDATE products SET $type=$newVal WHERE id=$id")) {
                    sendJson('success', 'Status updated', ['new_value' => $newVal]);
                } else {
                    sendJson('error', 'Database update failed');
                }
            }
            break;

        // --- 7. HERO SLIDES ---
        case 'hero':
            if ($method === 'GET') {
                $slides = []; 
                $res = $conn->query("SELECT * FROM hero_slides ORDER BY sort_order ASC");
                while($r = $res->fetch_assoc()) {
                    if($r['image'] && !str_starts_with($r['image'], 'http')) $r['image'] = BASE_URL . '/' . $r['image'];
                    $slides[] = $r;
                }
                sendJson('success', 'Hero', $slides);
            }
            if ($method === 'POST') {
                 $img = handleUpload('image', '../uploads/hero/');
                 if($img && $conn->query("INSERT INTO hero_slides (image) VALUES ('$img')")) sendJson('success', 'Uploaded');
                 sendJson('error', 'Failed');
            }
            if ($method === 'DELETE') {
                if($conn->query("DELETE FROM hero_slides WHERE id=".intval($_GET['id']))) sendJson('success', 'Deleted');
                sendJson('error', 'Failed');
            }
            break;

        // --- 8. DOMPDF PRINT ENGINE ---
        case 'print-resi':
            if ($method === 'GET') {
                $autoloadPaths = [
                    __DIR__ . '/../vendor/autoload.php',
                    __DIR__ . '/../../vendor/autoload.php',
                    $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php',
                    $_SERVER['DOCUMENT_ROOT'] . '/septika/vendor/autoload.php'
                ];
                
                $dompdfLoaded = false;
                foreach($autoloadPaths as $file) {
                    if(file_exists($file)) {
                        require_once $file;
                        $dompdfLoaded = true;
                        break;
                    }
                }

                if(!$dompdfLoaded) die("Error: DomPDF Library tidak ditemukan.");

                $orderId = $_GET['order_id'] ?? null;
                $batchStatus = $_GET['batch_status'] ?? null;
                $ordersToPrint = [];

                if ($orderId) {
                    $order = $conn->query("SELECT * FROM orders WHERE id=$orderId")->fetch_assoc();
                    if($order) {
                        $items = [];
                        $q = $conn->query("SELECT oi.*, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE order_id=$orderId");
                        while($i = $q->fetch_assoc()) $items[] = $i;
                        $order['items'] = $items;
                        $ordersToPrint[] = $order;
                    }
                } elseif ($batchStatus) {
                    $s = $conn->real_escape_string($batchStatus);
                    $res = $conn->query("SELECT * FROM orders WHERE status = '$s' ORDER BY created_at ASC");
                    while($row = $res->fetch_assoc()) {
                         $items = [];
                         $q = $conn->query("SELECT oi.*, p.is_preorder FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE order_id=".$row['id']);
                         while($i = $q->fetch_assoc()) $items[] = $i;
                         $row['items'] = $items;
                         $ordersToPrint[] = $row;
                    }
                }

                if (empty($ordersToPrint)) die("Tidak ada data resi untuk dicetak.");

                $storeName = 'Septika Shop'; 
                $storePhone = '08123456789'; 
                $allReceiptsHtml = "";
                $css = "@page { margin: 2mm; } body { font-family: sans-serif; font-size: 10pt; margin: 0; padding: 5px; } table { width: 100%; border-collapse: collapse; } td { vertical-align: top; } .border-box { border: 2px solid #000; padding: 5px; margin-bottom: 20px; } .divider { border-bottom: 1px solid #000; margin: 5px 0; } .page-break { page-break-after: always; }";

                foreach ($ordersToPrint as $idx => $order) {
                    $itemsHtml = ''; $no = 1;
                    foreach ($order['items'] as $item) {
                        $pName = htmlspecialchars($item['product_name']);
                        if(!empty($item['custom_note'])) $pName .= "<br><small><i>Note: " . htmlspecialchars($item['custom_note']) . "</i></small>";
                        $itemsHtml .= "<tr><td style='border-top:1px solid #eee;padding:3px;'>{$no}</td><td style='border-top:1px solid #eee;padding:3px;'>{$pName}</td><td style='border-top:1px solid #eee;padding:3px;text-align:center'>{$item['qty']}</td></tr>";
                        $no++;
                    }
                    $pageBreak = ($idx < count($ordersToPrint) - 1) ? "<div class='page-break'></div>" : "";
                    $allReceiptsHtml .= "<div class='border-box'><div><strong>From: {$storeName}</strong><br>{$storePhone}</div><div class='divider'></div><table cellpadding='2'><tr><td width='20%'><strong>To:</strong></td><td width='80%'><b>" . strtoupper($order['shipping_name']) . "</b></td></tr><tr><td><strong>Telp:</strong></td><td>{$order['shipping_phone']}</td></tr><tr><td><strong>Addr:</strong></td><td>{$order['shipping_address']}</td></tr></table><div class='divider'></div><div style='text-align:right'><strong>INV: {$order['invoice_number']}</strong></div><table style='width:100%;border:1px solid #eee'><thead><tr style='background:#f0f0f0'><th>No</th><th>Produk</th><th>Qty</th></tr></thead><tbody>{$itemsHtml}</tbody></table></div>{$pageBreak}";
                    
                    if ($order['status'] == 'paid') {
                        $newStatus = 'packed'; // Auto update status
                        $conn->query("UPDATE orders SET status='$newStatus' WHERE id=".$order['id']);
                    }
                }

                $finalHtml = "<html><head><style>{$css}</style></head><body>{$allReceiptsHtml}</body></html>";

                ob_clean(); 
                $options = new \Dompdf\Options();
                $options->set('isRemoteEnabled', true);
                $dompdf = new \Dompdf\Dompdf($options);
                $dompdf->loadHtml($finalHtml);
                $dompdf->setPaper(array(0, 0, 283.465, 425.197), 'portrait');
                $dompdf->render();
                $dompdf->stream("resi_print.pdf", ["Attachment" => false]);
                exit; 
            }
            break;

        default: sendJson('error', 'Unknown Endpoint');
    }

} catch (Exception $e) {
    sendJson('error', 'Error: ' . $e->getMessage());
}
?>