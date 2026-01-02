<?php
// admin/custom/custom.php
requireAdmin();

// --- LOGIC PHP ---
if (!function_exists('getCustomShowcase')) require_once __DIR__ . '/../../functions/functions.php';

// 1. Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $link = $_POST['link'];
    
    if (isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        // Asumsi fungsi addCustomShowcase ada di functions.php
        // Jika belum ada, kamu bisa membuatnya mirip dengan addHeroSlide
        if (addCustomShowcase($title, $desc, $link, $_FILES['image'])) {
            setFlash("Item Custom berhasil ditambahkan!");
        } else {
            setFlash("Gagal upload gambar.", "error");
        }
    } else {
        setFlash("Wajib upload gambar.", "error");
    }
    redirect('/admin-custom');
}

// 2. Handle Delete
if (isset($_GET['delete'])) {
    if (deleteCustomShowcase($_GET['delete'])) {
        setFlash("Item dihapus.");
    } else {
        setFlash("Gagal menghapus.", "error");
    }
    redirect('/admin-custom');
}

$items = getCustomShowcase();
$siteName = function_exists('getSetting') ? (getSetting('site_logo_text') ?: 'Septika Admin') : 'Septika Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Showcase - Admin</title>
    <?php include __DIR__ . '/../../assets/assets.php'; ?>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #111827; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #DB2777; }
    </style>
</head>
<body class="bg-[#F9FAFB] font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR (Manual Copy untuk konsistensi di file ini) -->
        <aside class="w-64 bg-[#111827] text-white flex-shrink-0 flex flex-col transition-all duration-300">
            <div class="h-20 flex items-center justify-center border-b border-gray-800 bg-[#1F2937]">
                <a href="<?= BASE_URL ?>/admin" class="font-serif text-lg font-bold tracking-wider text-white hover:text-[#DB2777] flex items-center gap-2 transition">
                    <i class="fas fa-crown text-[#DB2777]"></i> <?= $siteName ?>
                </a>
            </div>
            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar">
                <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Utama</p>
                <a href="<?= BASE_URL ?>/admin" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-chart-line w-5 text-center"></i> <span class="font-medium text-sm">Dashboard</span>
                </a>
                <a href="<?= BASE_URL ?>/admin-orders" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-shopping-bag w-5 text-center"></i> <span class="font-medium text-sm">Pesanan</span>
                </a>
                <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 mt-6">Konten & Tampilan</p>
                <a href="<?= BASE_URL ?>/admin-hero" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-images w-5 text-center"></i> <span class="font-medium text-sm">Hero Banner</span>
                </a>
                <a href="<?= BASE_URL ?>/admin-testimonials" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-star w-5 text-center"></i> <span class="font-medium text-sm">Testimoni</span>
                </a>
                <!-- Active State -->
                <a href="<?= BASE_URL ?>/admin-custom" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#DB2777] text-white shadow-lg transition-all">
                    <i class="fas fa-magic w-5 text-center"></i> <span class="font-medium text-sm">Custom Showcase</span>
                </a>
                <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 mt-6">Data & Sistem</p>
                <a href="<?= BASE_URL ?>/admin-products" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-box w-5 text-center"></i> <span class="font-medium text-sm">Produk</span>
                </a>
                <a href="<?= BASE_URL ?>/admin-contacts" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fab fa-whatsapp w-5 text-center"></i> <span class="font-medium text-sm">Kontak Admin</span>
                </a>
                <a href="<?= BASE_URL ?>/admin-settings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-cog w-5 text-center"></i> <span class="font-medium text-sm">Pengaturan</span>
                </a>
            </div>
            <div class="p-4 border-t border-gray-800 bg-[#1F2937]">
                <a href="<?= BASE_URL ?>/logout" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-red-900/20 text-red-400 hover:bg-red-600 hover:text-white transition-all group shadow-inner">
                    <i class="fas fa-sign-out-alt"></i> <span class="font-bold text-sm">Logout</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#F9FAFB] p-8">
            
            <div class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Custom Showcase</h2>
                    <p class="text-xs text-gray-500">Kelola tampilan section "Bespoke & Custom".</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FFF0F5] flex items-center justify-center text-[#DB2777] font-bold shadow-sm">
                        <i class="fas fa-magic"></i>
                    </div>
                </div>
            </div>

            <?php if (function_exists('getFlash') && ($flash = getFlash())): ?>
                <div class="mb-6 p-4 rounded-lg border <?= $flash['type'] == 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> flex items-center gap-3 shadow-sm font-medium">
                    <i class="fas <?= $flash['type'] == 'success' ? 'fa-check' : 'fa-exclamation' ?>"></i> <?= $flash['msg'] ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Form Input -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Tambah Baru</h3>
                        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <input type="hidden" name="action" value="add">
                            
                            <!-- Image -->
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Gambar (Wajib 1:1)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition cursor-pointer relative group">
                                    <input type="file" name="image" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    <i class="fas fa-camera text-2xl text-gray-400 mb-2 group-hover:text-[#DB2777] transition"></i>
                                    <p class="text-xs text-gray-500">Klik upload gambar</p>
                                </div>
                            </div>

                            <!-- Judul -->
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Judul Utama</label>
                                <input type="text" name="title" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50 text-sm font-bold" placeholder="Wedding Essentials">
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi Singkat</label>
                                <textarea name="desc" rows="2" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50 text-sm" placeholder="Momen sakral..."></textarea>
                            </div>

                            <!-- Link -->
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Target Link (Slug)</label>
                                <input type="text" name="link" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50 text-sm font-mono" placeholder="custom-wedding">
                            </div>

                            <button type="submit" class="w-full bg-[#DB2777] text-white py-2.5 rounded-lg font-bold hover:bg-[#BE185D] transition shadow-lg shadow-pink-200 text-sm">
                                Simpan Konten
                            </button>
                        </form>
                    </div>
                </div>

                <!-- List Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">List Showcase Aktif</h3>
                        
                        <?php if(empty($items)): ?>
                            <div class="text-center py-12 text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                                <i class="fas fa-layer-group text-3xl mb-2 opacity-30"></i>
                                <p class="text-sm">Belum ada konten custom showcase.</p>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <?php foreach($items as $item): ?>
                                    <div class="group relative aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-200 bg-gray-100">
                                        <img src="<?= $item['image'] ?>" class="w-full h-full object-cover">
                                        
                                        <!-- Overlay Info -->
                                        <div class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center text-center p-4 opacity-0 group-hover:opacity-100 transition duration-300">
                                            <h4 class="text-white font-serif text-xl font-bold mb-1"><?= htmlspecialchars($item['title']) ?></h4>
                                            <p class="text-gray-300 text-xs mb-4 line-clamp-2"><?= htmlspecialchars($item['desc']) ?></p>
                                            <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Hapus item ini?')" class="bg-red-600 text-white px-4 py-2 rounded-full text-xs font-bold hover:bg-red-700 transition">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </a>
                                        </div>
                                        
                                        <!-- Label Static -->
                                        <div class="absolute bottom-0 left-0 right-0 bg-white/90 backdrop-blur p-3 border-t border-gray-200 group-hover:opacity-0 transition">
                                            <p class="text-xs font-bold text-gray-800 truncate"><?= htmlspecialchars($item['title']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>