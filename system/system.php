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
            case 'cart-add': return 'pages/cart/add.php'; 
            
            // User Features
            case 'checkout': return 'pages/checkout/checkout.php';
            case 'profile': return 'pages/profile/profile.php'; 
            
            // Payment Routes
            case 'pay': return 'pages/payment/pay.php';
            case 'payment-finish': return 'pages/payment/finish.php';
            case 'payment-unfinish': return 'pages/payment/unfinish.php';
            case 'payment-error': return 'pages/payment/error.php';
            case 'payment-notification': return 'pages/payment/notification.php';

            // Admin Routes - Main
            case 'admin': return 'admin/dashboard.php';
            case 'admin-settings': return 'admin/settings/settings.php';
            
            // Admin Routes - Features (Folder Terpisah)
            case 'admin-products': return 'admin/products/products.php';       // Produk
            case 'admin-hero': return 'admin/hero/hero.php';                   // Hero Image Slider
            case 'admin-testimonials': return 'admin/testimonials/testimonials.php'; // Testimoni
            case 'admin-contacts': return 'admin/contacts/contacts.php';       // Kontak WA Admin
            case 'admin-orders': return 'admin/orders/orders.php';             // Orderan
            case 'admin-print-resi': return 'admin/orders/print_resi.php';

            // Auth Routes
            case 'login': return 'login/login.php';
            case 'register': return 'login/register.php';
            case 'logout': return 'logout.php';

            default: return 'pages/home/home.php';
        }
    }
}

System::init();
?>