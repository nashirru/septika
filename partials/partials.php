<?php
// partials/partials.php - FULL UPDATED VERSION
// Updated: Dynamic Footer fetching data from Settings Table

// --- HELPER: GET SETTING (Fallback if not in functions.php) ---
if (!function_exists('getSetting')) {
    function getSetting($key) {
        global $conn; 
        // Jika conn tidak tersedia (karena include flow), coba cari cara lain atau return default kosong
        if (!isset($conn) || !$conn) return '';
        
        $key = $conn->real_escape_string($key);
        $res = $conn->query("SELECT setting_value FROM settings WHERE setting_key = '$key' LIMIT 1");
        if ($res && $row = $res->fetch_assoc()) return $row['setting_value'];
        return '';
    }
}

/* ==========================
   LAYOUT USER (NAVBAR)
   ========================== */
function renderHeader($title = '') {
    $siteName = getSetting('site_logo_text') ?: 'Souvenir.';
    $fullSiteName = getSetting('site_name') ?: 'Septika';
    $pageTitle = $title ? $title . ' - ' . $fullSiteName : $fullSiteName;
    $logoImg = getSetting('site_logo') ?: '';
    $faviconImg = getSetting('site_favicon') ?: '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    
    <?php if($faviconImg): ?><link rel="icon" type="image/png" href="<?= $faviconImg ?>"><?php endif; ?>
    <?php include __DIR__ . '/../assets/assets.php'; ?>
    
    <style>
        :root { --bg-paper: #F9F7F2; --bg-soft-pink: #FFF0F5; --pink-accent: #DB2777; --text-charcoal: #433835; --text-muted: #8C8279; --border-soft: #E5E0D6; }
        body { background-color: var(--bg-paper); color: var(--text-charcoal); font-family: 'Poppins', sans-serif; }
        .nav-link { color: var(--text-muted); transition: color 0.3s ease; font-weight: 500; font-size: 0.95rem; }
        .nav-link:hover, .nav-link.active { color: var(--pink-accent); }
        .badge-pink { background-color: var(--pink-accent); color: white; }
        #mobile-menu { transition: max-height 0.4s ease-in-out, opacity 0.4s ease-in-out; max-height: 0; opacity: 0; overflow: hidden; background-color: var(--bg-paper); border-bottom: 1px solid var(--border-soft); }
        #mobile-menu.open { max-height: 500px; opacity: 1; }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        .toast-enter { animation: slideInRight 0.3s ease-out forwards; }
        .toast-exit { animation: fadeOut 0.3s ease-out forwards; }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <div id="toast-container" class="fixed top-24 right-4 z-[70] space-y-4"></div>
    <nav class="bg-[#F9F7F2]/90 backdrop-blur-md fixed w-full z-50 border-b border-[#E5E0D6] transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <button onclick="toggleMobileMenu()" class="md:hidden text-[#433835] hover:text-[#DB2777] focus:outline-none p-2 rounded-lg hover:bg-[#FFF0F5] mr-2 transition"><i class="fas fa-bars text-xl" id="hamburger-icon"></i></button>
                    <a href="<?= BASE_URL ?>" class="flex items-center gap-2 group">
                        <?php if($logoImg): ?><img src="<?= $logoImg ?>" alt="Logo" class="h-10 w-auto object-contain group-hover:opacity-90 transition"><?php else: ?><span class="font-serif text-2xl font-bold text-[#DB2777] tracking-wide group-hover:opacity-80 transition"><?= $siteName ?></span><?php endif; ?>
                    </a>
                </div>
                <div class="hidden md:flex space-x-10 items-center">
                    <a href="<?= BASE_URL ?>" class="nav-link relative group">Home <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#DB2777] transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="<?= BASE_URL ?>/products" class="nav-link relative group">Katalog <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#DB2777] transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="<?= BASE_URL ?>/about" class="nav-link relative group">About Us <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#DB2777] transition-all duration-300 group-hover:w-full"></span></a>
                    <?php if(isset($_SESSION['user'])): ?>
                        <a href="<?= BASE_URL ?>/profile" class="nav-link relative group">Akun Saya <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#DB2777] transition-all duration-300 group-hover:w-full"></span></a>
                    <?php endif; ?>
                </div>
                <div class="flex items-center space-x-5">
                    <a href="<?= BASE_URL ?>/cart" class="relative p-2 text-[#433835] hover:text-[#DB2777] transition group">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        <span id="cart-badge" class="<?= (function_exists('getCartCount') && getCartCount() > 0) ? '' : 'hidden' ?> absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-[#DB2777] rounded-full shadow-sm"><?= function_exists('getCartCount') ? getCartCount() : 0 ?></span>
                    </a>
                    <div class="hidden md:block pl-2 border-l border-[#E5E0D6]">
                        <?php if(isset($_SESSION['user'])): ?>
                            <a href="<?= BASE_URL ?>/logout" class="text-xs text-[#DB2777] font-bold px-4 py-2 rounded-full border border-[#DB2777] hover:bg-[#DB2777] hover:text-white transition">Logout</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/login" class="text-sm font-bold bg-[#DB2777] text-white px-6 py-2.5 rounded-full hover:bg-[#BE185D] transition shadow-md shadow-pink-200">Login</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="md:hidden shadow-lg">
            <div class="px-6 pt-4 pb-8 space-y-3">
                <a href="<?= BASE_URL ?>" class="block text-base font-medium text-[#433835] hover:text-[#DB2777] py-2">Home</a>
                <a href="<?= BASE_URL ?>/products" class="block text-base font-medium text-[#433835] hover:text-[#DB2777] py-2">Katalog Produk</a>
                <a href="<?= BASE_URL ?>/about" class="block text-base font-medium text-[#433835] hover:text-[#DB2777] py-2">About Us</a>
                <div class="border-t border-[#E5E0D6] my-2"></div>
                <?php if(isset($_SESSION['user'])): ?>
                    <a href="<?= BASE_URL ?>/profile" class="block text-base font-medium text-[#433835] py-2">Profil Saya</a>
                    <a href="<?= BASE_URL ?>/logout" class="block text-base font-bold text-[#DB2777] py-2">Logout</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="block w-full text-center bg-[#DB2777] text-white py-3 rounded-xl font-bold shadow-sm mt-4">Login Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="flex-grow pt-24 pb-12">
    <script>
        function toggleMobileMenu() { const menu = document.getElementById('mobile-menu'); const icon = document.getElementById('hamburger-icon'); menu.classList.toggle('open'); icon.classList.toggle('fa-bars'); icon.classList.toggle('fa-times'); }
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container'); const toast = document.createElement('div');
            const iconClass = type === 'success' ? 'fa-check text-green-600' : 'fa-times text-red-600';
            const bgClass = type === 'success' ? 'bg-[#E8F5E9] border-[#C8E6C9]' : 'bg-[#FFF0F5] border-[#FBCFE8]';
            const textClass = type === 'success' ? 'text-green-800' : 'text-[#BE185D]';
            toast.className = `flex items-center w-full max-w-xs p-4 mb-4 ${bgClass} rounded-xl shadow-md border toast-enter`;
            toast.innerHTML = `<div class=\"text-lg mr-3\"><i class=\"fas ${iconClass}\"></i></div><div class=\"text-sm font-medium ${textClass}\">${message}</div>`;
            container.appendChild(toast);
            setTimeout(() => { toast.classList.remove('toast-enter'); toast.classList.add('toast-exit'); toast.addEventListener('animationend', () => toast.remove()); }, 3000);
        }
    </script>
    <?php if (function_exists('getFlash') && ($flash = getFlash())): ?>
        <div class="max-w-7xl mx-auto px-6 mt-6 animate-fade-in-down">
            <div class="p-4 rounded-xl border <?= $flash['type'] == 'success' ? 'bg-[#E8F5E9] border-[#C8E6C9] text-[#2E7D32]' : 'bg-[#FFF0F5] border-[#FBCFE8] text-[#BE185D]' ?> text-center shadow-sm font-medium flex items-center justify-center gap-2">
                <i class="fas <?= $flash['type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i> <?= $flash['msg'] ?>
            </div>
        </div>
    <?php endif; ?>
<?php }

function renderFooter() {
    // 1. FETCH SETTINGS DINAMIS
    $siteName = getSetting('site_name') ?: 'Septika';
    $logoImg = getSetting('site_logo') ?: '';
    
    // Tagline & Status
    $footerNote = getSetting('site_tagline') ?: "Momen spesial dimulai dari sini.";
    $adminStatus = getSetting('admin_status') ?: "Online";
    $statusColorKey = getSetting('admin_status_color') ?: 'success'; // success, warning, danger
    
    // Mapping Color
    $colors = [
        'success' => ['bg' => '#DB2777', 'pulse' => '#DB2777'], // Pink
        'warning' => ['bg' => '#F59E0B', 'pulse' => '#FCD34D'], // Yellow
        'danger'  => ['bg' => '#EF4444', 'pulse' => '#F87171'], // Red
    ];
    $currentColor = $colors[$statusColorKey] ?? $colors['success'];

    // Alamat & Jam
    $address = getSetting('address_full') ?: "Jalan Kenangan No. 12,\nKota Harapan, Jawa Timur.";
    $hoursWeekday = getSetting('op_hours_weekdays') ?: "09:00 - 17:00";
    $hoursWeekend = getSetting('op_hours_weekend') ?: "Libur (Slow Respon)";

    // Social Media Links
    $shopee = getSetting('social_shopee') ?: '#';
    $instagram = getSetting('social_instagram') ?: '#';
    $tiktok = getSetting('social_tiktok') ?: '#';

    // Admin Contacts
    $admins = [
        ['name' => getSetting('admin_1_name') ?: 'Admin Sales', 'role' => 'Order & Custom', 'phone' => getSetting('admin_1_phone')],
        ['name' => getSetting('admin_2_name') ?: 'Admin Komplain', 'role' => 'Bantuan', 'phone' => getSetting('admin_2_phone')]
    ];
?>
    </main>
    <footer class="bg-[#FFF0F5] border-t border-[#FBCFE8] pt-16 pb-10 relative overflow-hidden">
        <div class="absolute top-0 right-10 transform -translate-y-1/2 rotate-6 hidden md:block opacity-50">
            <div class="border-2 border-dashed border-[#DB2777] p-2 rounded-lg"><span class="text-[10px] font-bold text-[#DB2777] tracking-widest uppercase font-mono px-2">MADE WITH LOVE</span></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 md:gap-8 items-start">
                
                <!-- KOLOM 1: BRAND IDENTITY -->
                <div class="md:col-span-5 space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <?php if($logoImg): ?><img src="<?= $logoImg ?>" alt="Logo" class="h-8 w-auto opacity-90"><?php endif; ?>
                        <h3 class="font-serif text-2xl md:text-3xl text-[#433835] leading-tight">Sampai jumpa di <br><span class="italic text-[#DB2777] decoration-wavy underline decoration-[#FBCFE8] underline-offset-4">momen bahagiamu.</span></h3>
                    </div>
                    <p class="text-[#8C8279] text-sm leading-loose font-light max-w-sm"><?= htmlspecialchars($footerNote) ?></p>
                    
                    <!-- DYNAMIC ADMIN STATUS -->
                    <div class="inline-flex items-center gap-3 bg-white border border-[#FBCFE8] px-4 py-2 rounded-full shadow-sm mt-4">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background-color: <?= $currentColor['pulse'] ?>"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2" style="background-color: <?= $currentColor['bg'] ?>"></span>
                        </span>
                        <div class="text-[10px] font-mono text-[#433835]"><strong>Status Admin:</strong> <span class="italic text-[#8C8279]"><?= htmlspecialchars($adminStatus) ?></span></div>
                    </div>
                </div>

                <!-- KOLOM 2: MENU PINTAS -->
                <div class="md:col-span-3 md:pl-8 pt-2">
                    <h4 class="font-mono text-[10px] font-bold text-[#DB2777] tracking-widest uppercase mb-6">Menu Pintas</h4>
                    <ul class="space-y-3 text-sm font-medium text-[#433835]">
                        <li><a href="<?= BASE_URL ?>/products" class="hover:text-[#DB2777] transition inline-block hover:translate-x-1">Lihat Katalog</a></li>
                        <li><a href="<?= BASE_URL ?>/about" class="hover:text-[#DB2777] transition inline-block hover:translate-x-1">About Us</a></li>
                        <li><a href="<?= BASE_URL ?>/login" class="hover:text-[#DB2777] transition inline-block hover:translate-x-1">Login Member</a></li>
                    </ul>
                </div>

                <!-- KOLOM 3: JAM OPERASIONAL & ALAMAT -->
                <div class="md:col-span-4 bg-white p-6 rounded-2xl border border-[#FBCFE8] shadow-sm transform rotate-1 hover:rotate-0 transition duration-500 relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 w-3 h-3 rounded-full bg-[#DB2777] border-2 border-white shadow-sm z-10"></div>
                    <h4 class="font-serif text-lg text-[#433835] mb-3">Mampir ke Studio?</h4>
                    <p class="text-[#8C8279] text-xs leading-relaxed whitespace-pre-line font-mono mb-4"><?= htmlspecialchars($address) ?></p>
                    
                    <div class="border-t border-dashed border-[#FBCFE8] my-4"></div>
                    
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between text-[10px] font-mono text-[#433835] uppercase tracking-wide">
                            <span>Senin - Jumat</span>
                            <span><?= htmlspecialchars($hoursWeekday) ?></span>
                        </div>
                        <div class="flex justify-between text-[10px] font-mono text-[#DB2777] font-bold uppercase tracking-wide">
                            <span>Weekend</span>
                            <span><?= htmlspecialchars($hoursWeekend) ?></span>
                        </div>
                    </div>
                    
                    <!-- Main CTA (Default ke Admin 1) -->
                    <a href="https://wa.me/<?= $admins[0]['phone'] ?>" target="_blank" class="block w-full bg-[#DB2777] text-white py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-[#BE185D] transition shadow-md shadow-pink-200 text-center"><i class="fab fa-whatsapp mr-1"></i> Hubungi Admin</a>
                </div>
            </div>

            <!-- FOOTER BOTTOM: SOSMED & COPYRIGHT -->
            <div class="mt-20 pt-8 border-t border-[#FBCFE8] flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] font-mono text-[#8C8279] tracking-wide">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>.</p>
                <div class="flex gap-6 items-center">
                    <?php if($instagram && $instagram != '#'): ?>
                        <a href="<?= $instagram ?>" target="_blank" class="hover:text-[#DB2777] transition transform hover:scale-110"><i class="fab fa-instagram text-lg"></i></a>
                    <?php endif; ?>
                    
                    <?php if($tiktok && $tiktok != '#'): ?>
                        <a href="<?= $tiktok ?>" target="_blank" class="hover:text-[#DB2777] transition transform hover:scale-110"><i class="fab fa-tiktok text-lg"></i></a>
                    <?php endif; ?>
                    
                    <?php if($shopee && $shopee != '#'): ?>
                        <a href="<?= $shopee ?>" target="_blank" class="hover:text-[#DB2777] transition transform hover:scale-110 group flex items-center gap-1">
                            <i class="fas fa-shopping-bag text-lg"></i>
                            <span class="opacity-0 group-hover:opacity-100 transition-opacity">Shopee</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Widget WA Floating -->
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2 font-sans">
        <div id="wa-menu" class="hidden bg-white rounded-xl shadow-xl border border-pink-100 p-3 mb-2 min-w-[220px] animate-fade-in-up">
            <div class="flex justify-between items-center mb-3 px-2">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pilih Admin</div>
                <button onclick="document.getElementById('wa-menu').classList.add('hidden')" class="text-gray-400 hover:text-red-500"><i class="fas fa-times"></i></button>
            </div>
            <div class="space-y-2">
                <?php foreach($admins as $admin): ?>
                    <?php if(!empty($admin['phone'])): ?>
                    <a href="https://wa.me/<?= $admin['phone'] ?>" target="_blank" class="flex items-center gap-3 p-2.5 hover:bg-[#F0FDF4] rounded-lg group transition border border-transparent hover:border-green-100">
                        <div class="w-9 h-9 rounded-full bg-[#DCFCE7] text-[#16A34A] flex items-center justify-center flex-shrink-0"><i class="fab fa-whatsapp text-lg"></i></div>
                        <div><div class="text-sm font-bold text-gray-700 group-hover:text-[#16A34A]"><?= htmlspecialchars($admin['name']) ?></div><div class="text-[10px] text-gray-500"><?= htmlspecialchars($admin['role']) ?></div></div>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <button onclick="document.getElementById('wa-menu').classList.toggle('hidden')" class="bg-[#25D366] hover:bg-[#20bd5a] text-white p-0 w-14 h-14 rounded-full shadow-lg shadow-green-200 transition-transform transform hover:scale-110 flex items-center justify-center relative group">
            <i class="fab fa-whatsapp text-3xl"></i>
            <span class="absolute top-0 right-0 flex h-3.5 w-3.5 -mt-1 -mr-1"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-red-500 border-2 border-white"></span></span>
        </button>
    </div>
</body>
</html>
<?php } ?>