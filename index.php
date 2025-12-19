<?php
// index.php
// Main Entry Point

// Menggunakan __DIR__ untuk memastikan path selalu benar (Absolute Path)
// Ini memperbaiki error "Failed to open stream"

// 1. Load Config
require_once __DIR__ . '/config/config.php';

// 2. Load System (Session, Router)
require_once __DIR__ . '/system/system.php';

// 3. Load Functions (Logic)
require_once __DIR__ . '/functions/functions.php';

// 4. Load UI Partials
require_once __DIR__ . '/partials/partials.php';

// 5. Execute Routing
$pagePath = System::getRoute();

// Gunakan __DIR__ juga saat meload halaman untuk konsistensi
$fullPath = __DIR__ . '/' . $pagePath;

if (file_exists($fullPath)) {
    require_once $fullPath;
} else {
    // Debugging info jika file tidak ketemu (bisa dihapus saat production)
    echo "<h1>404 Not Found</h1>";
    echo "<p>File halaman tidak ditemukan di: " . htmlspecialchars($pagePath) . "</p>";
}
?>