<?php
// admin/settings/settings.php
requireAdmin();

if (!function_exists('uploadAndCompressImage')) {
    require_once __DIR__ . '/../../functions/functions.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // List setting keys
    $keys = [
        'site_name', 'site_tagline', 'site_logo_text', 'address', 'shopee_link',
        'hero_title', 'hero_subtitle', 'hero_btn_text', 'hero_btn_link'
    ];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) updateSetting($key, $_POST[$key]);
    }

    // Handle File Uploads (Logo & Favicon)
    $uploadDir = 'uploads/settings/';
    if (isset($_FILES['site_logo']) && !empty($_FILES['site_logo']['tmp_name'])) {
        $logoUrl = uploadAndCompressImage($_FILES['site_logo'], $uploadDir);
        if ($logoUrl) updateSetting('site_logo', $logoUrl);
    }
    if (isset($_FILES['site_favicon']) && !empty($_FILES['site_favicon']['tmp_name'])) {
        $iconUrl = uploadAndCompressImage($_FILES['site_favicon'], $uploadDir);
        if ($iconUrl) updateSetting('site_favicon', $iconUrl);
    }

    setFlash("Pengaturan berhasil disimpan!");
    redirect('/admin-settings');
}

renderAdminSidebar('Pengaturan', 'settings');
?>

<form action="" method="POST" enctype="multipart/form-data" class="space-y-8 animate-fade-in-up">
    
    <!-- 1. PENGATURAN HERO SECTION (STATIS) -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6 flex items-center gap-2">
            <i class="fas fa-heading text-primary"></i> Hero Section (Halaman Depan)
        </h3>
        <p class="text-sm text-gray-500 mb-6">Atur teks utama yang muncul di halaman depan. Gambar background diatur di menu <b>Hero Slider</b>.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Utama (Headline)</label>
                <input type="text" name="hero_title" value="<?= getSetting('hero_title') ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 text-xl font-serif">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Sub-Judul (Deskripsi)</label>
                <textarea name="hero_subtitle" rows="2" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50"><?= getSetting('hero_subtitle') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Teks Tombol</label>
                <input type="text" name="hero_btn_text" value="<?= getSetting('hero_btn_text') ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Link Tombol</label>
                <select name="hero_btn_link" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50">
                    <option value="products" <?= getSetting('hero_btn_link') == 'products' ? 'selected' : '' ?>>Katalog Produk</option>
                    <option value="about" <?= getSetting('hero_btn_link') == 'about' ? 'selected' : '' ?>>Tentang Kami</option>
                    <option value="contact" <?= getSetting('hero_btn_link') == 'contact' ? 'selected' : '' ?>>Kontak</option>
                </select>
            </div>
        </div>
    </div>

    <!-- 2. IDENTITAS & LOGO -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6">Identitas Website</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Logo Website</label>
                <input type="file" name="site_logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 transition"/>
                <?php if($logo = getSetting('site_logo')): ?>
                    <img src="<?= $logo ?>" class="h-12 mt-3 object-contain border p-1 rounded">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Favicon</label>
                <input type="file" name="site_favicon" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 transition"/>
                <?php if($icon = getSetting('site_favicon')): ?>
                    <img src="<?= $icon ?>" class="h-8 mt-3 object-contain border p-1 rounded">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Website</label>
                <input type="text" name="site_name" value="<?= getSetting('site_name') ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Link Toko Shopee</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-gray-300 bg-orange-100 text-orange-600">
                        <i class="fas fa-shopping-bag"></i>
                    </span>
                    <input type="text" name="shopee_link" value="<?= getSetting('shopee_link') ?>" class="w-full rounded-r-xl border-gray-300 p-3 bg-gray-50" placeholder="https://shopee.co.id/...">
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-xl hover:bg-black shadow-lg transition font-bold flex items-center gap-2">
            <i class="fas fa-save"></i> Simpan Semua Perubahan
        </button>
    </div>
</form>

<?php renderAdminFooter(); ?>