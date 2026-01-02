<?php
// api/admin-api.php
// Header agar bisa diakses oleh frontend JS (CORS handling jika beda domain, tapi aman untuk same-origin)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle Preflight Request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Load Functions yang sudah ada (Pastikan path functions.php benar)
require_once __DIR__ . '/../functions.php';

// Start Session jika belum dimulai oleh functions.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Pastikan yang akses adalah Admin
// Kita bypass redirect requireAdmin() dan buat respon JSON 401 jika gagal
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please login as admin.']);
    exit();
}

// Router Sederhana berdasarkan Parameter 'endpoint'
$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

$response = ['status' => 'success', 'data' => []];

try {
    switch ($endpoint) {
        case 'stats':
            // Endpoint untuk Ringkasan Dashboard
            if ($method === 'GET') {
                $products = getProducts();
                $orders = getAllOrders();
                
                $response['data'] = [
                    'product_count' => count($products),
                    'order_count' => count($orders),
                    'pending_count' => count(array_filter($orders, fn($o) => $o['status'] === 'pending')),
                    'revenue' => array_sum(array_column(array_filter($orders, fn($o) => $o['status'] === 'completed'), 'total_amount'))
                ];
            }
            break;

        case 'products':
            if ($method === 'GET') {
                $response['data'] = getProducts();
            }
            break;

        case 'orders':
            if ($method === 'GET') {
                $orders = getAllOrders();
                // Format ulang data agar lebih enak dikonsumsi JS
                $formattedOrders = array_map(function($o) {
                    $details = getOrderDetails($o['id']); // Ambil detail item
                    return $details; 
                }, $orders);
                $response['data'] = $formattedOrders;
            }
            break;

        case 'update-order-status':
            if ($method === 'POST') {
                // Menerima JSON Body
                $input = json_decode(file_get_contents('php://input'), true);
                $orderId = $input['order_id'] ?? null;
                $status = $input['status'] ?? null;

                if ($orderId && $status) {
                    $result = updateOrderStatus($orderId, $status);
                    if ($result) {
                        $response['message'] = "Order #$orderId updated to $status";
                    } else {
                        throw new Exception("Failed to update database.");
                    }
                } else {
                    throw new Exception("Invalid parameters.");
                }
            }
            break;

        case 'hero':
            if ($method === 'GET') {
                $response['data'] = getHeroSlides();
            } elseif ($method === 'POST') {
                // Handle Upload Image untuk Hero
                if (isset($_FILES['image'])) {
                    $title = $_POST['title'] ?? '';
                    $subtitle = $_POST['subtitle'] ?? '';
                    $link = $_POST['link'] ?? '';
                    
                    $res = addHeroSlide($title, $subtitle, $link, $_FILES['image']);
                    if ($res) {
                        $response['message'] = "Hero slide added successfully.";
                    } else {
                        throw new Exception("Failed to upload image.");
                    }
                } else {
                    throw new Exception("No image file uploaded.");
                }
            } elseif ($method === 'DELETE') {
                 // Ambil ID dari URL params atau Body
                 $id = $_GET['id'] ?? null;
                 if ($id) {
                     if (deleteHeroSlide($id)) {
                         $response['message'] = "Slide deleted.";
                     } else {
                         throw new Exception("Failed to delete slide.");
                     }
                 }
            }
            break;

        default:
            http_response_code(404);
            $response = ['status' => 'error', 'message' => 'Endpoint not found'];
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

echo json_encode($response);
exit();
?>