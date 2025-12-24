<?php
// index.php
// Main Entry Point Website (Fixed Version)

// --- DEBUGGER AWAL (Bisa dihapus nanti) ---
// Ini untuk memastikan file config benar-benar ada sebelum di-load
$configFile = __DIR__ . '/config/config.php';

if (!file_exists($configFile)) {
    die("<div style='font-family:sans-serif; padding:20px; background:#ffebee; border:1px solid red; color:#c62828;'>
        <strong>Critical Error:</strong> File Config tidak ditemukan!<br><br>
        Sistem mencoba mencari di: <code>" . $configFile . "</code><br>
        Posisi file index.php saat ini: <code>" . __FILE__ . "</code><br><br>
        <strong>Solusi:</strong> Pastikan folder 'config' berada satu level dengan file 'index.php'.
    </div>");
}

// 1. Load Config (Wajib paling duluan)
require_once $configFile;

// 2. Load System (Session & Router)
// Menggunakan constant ROOT_PATH agar lebih aman
require_once ROOT_PATH . '/system/system.php';

// 3. Load Functions (Helper & Logic Database)
require_once ROOT_PATH . '/functions/functions.php';

// 4. Load UI Partials (Header/Footer functions)
require_once ROOT_PATH . '/partials/partials.php';

// 5. Eksekusi Routing
$pagePath = System::getRoute();
$fullPath = ROOT_PATH . '/' . $pagePath;

// 6. Cek Keberadaan File Halaman
if (file_exists($fullPath)) {
    require_once $fullPath;
} else {
    // Handling 404 (Halaman Tidak Ditemukan)
    http_response_code(404);
    
    // Cek apakah fungsi renderHeader sudah ada (dari partials)
    if (function_exists('renderHeader')) {
        renderHeader('404 Not Found');
        ?>
        <div class="max-w-7xl mx-auto px-4 py-20 text-center">
            <h1 class="text-6xl mb-4 font-bold text-gray-800">404</h1>
            <p class="text-xl text-gray-500 mb-8">Oops! Halaman yang kamu cari tidak ditemukan.</p>
            <a href="<?= BASE_URL ?>" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">Kembali ke Home</a>
            
            <!-- Debug Info -->
            <div class="mt-10 p-4 bg-gray-100 rounded text-xs text-gray-400 text-left inline-block">
                <p><strong>Debug Info:</strong></p>
                <p>Route Request: <?= htmlspecialchars($_GET['route'] ?? 'home') ?></p>
                <p>Target File: <?= htmlspecialchars($pagePath) ?></p>
            </div>
        </div>
        <?php
        renderFooter();
    } else {
        echo "<h1>404 Not Found</h1><p>Halaman tidak ditemukan dan sistem UI gagal dimuat.</p>";
    }
}
?>