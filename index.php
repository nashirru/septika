<?php
// index.php
// Main Entry Point Website

// 1. Load Config (Wajib paling duluan)
require_once __DIR__ . '/config/config.php';

// 2. Load System (Session & Router)
require_once __DIR__ . '/system/system.php';

// 3. Load Functions (Helper & Logic Database)
require_once __DIR__ . '/functions/functions.php';

// 4. Load UI Partials (Header/Footer functions)
require_once __DIR__ . '/partials/partials.php';

// 5. Eksekusi Routing
$pagePath = System::getRoute();
$fullPath = __DIR__ . '/' . $pagePath;

// 6. Cek Keberadaan File
if (file_exists($fullPath)) {
    require_once $fullPath;
} else {
    // Handling 404 (Halaman Tidak Ditemukan)
    http_response_code(404);
    renderHeader('404 Not Found');
    ?>
    <div class="max-w-7xl mx-auto px-4 py-20 text-center">
        <h1 class="text-6xl mb-4">404</h1>
        <p class="text-xl text-gray-500 mb-8">Halaman yang kamu cari tidak ditemukan.</p>
        <a href="<?= BASE_URL ?>" class="bg-primary text-white px-6 py-2 rounded-full">Kembali ke Home</a>
        
        <!-- Debugging (Hapus saat live) -->
        <p class="text-xs text-gray-400 mt-10">System Route: <?= htmlspecialchars($pagePath) ?></p>
    </div>
    <?php
    renderFooter();
}
?>