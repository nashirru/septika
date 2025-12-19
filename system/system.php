<?php
// system/system.php

session_start();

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
            // Public Routes (Tetap di folder pages/)
            case 'home': return 'pages/home/home.php';
            case 'products': return 'pages/products/products.php';
            case 'cart': return 'pages/cart/cart.php';
            case 'about': return 'pages/about/about.php';
            case 'upload': return 'upload/upload.php';
            
            // Auth Routes
            case 'login': return 'pages/login/login.php';
            case 'logout': 
                require_once __DIR__ . '/../functions/functions.php';
                logoutUser();
                header("Location: " . BASE_URL . "/login");
                exit();

            // Admin Routes (Pindah ke folder root admin/)
            case 'admin': return 'admin/dashboard.php';
            case 'admin-products': return 'admin/products/products.php';
            case 'admin-settings': return 'admin/settings/settings.php';

            default: return 'pages/home/home.php';
        }
    }
}

System::init();
?>