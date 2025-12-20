<?php
// system/system.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class System {
    public static function init() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public static function getRoute() {
        $route = isset($_GET['route']) ? $_GET['route'] : 'home';
        $route = rtrim($route, '/');
        
        if (empty($route)) $route = 'home';

        switch ($route) {
            // Public Routes
            case 'home': return 'pages/home/home.php';
            case 'products': return 'pages/products/products.php';
            case 'cart': return 'pages/cart/cart.php';
            case 'about': return 'pages/about/about.php';
            
            // ACTION ROUTE (Diubah dari 'upload' ke 'cart-add' untuk hindari konflik folder)
            case 'cart-add': return 'upload/upload.php';
            
            // Auth Routes
            case 'login': return 'login/login.php';
            case 'register': return 'login/register.php';
            case 'logout': return 'logout.php';

            // Admin Routes
            case 'admin': return 'admin/dashboard.php';
            case 'admin-products': return 'admin/products/products.php';
            case 'admin-settings': return 'admin/settings/settings.php';

            default: return 'pages/home/home.php';
        }
    }
}

System::init();
?>