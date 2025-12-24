<?php
// admin/settings/settings.php
requireAdmin();

// Load functions helper jika belum ada
if (!function_exists('uploadAndCompressImage')) {
    require_once __DIR__ . '/../../functions/functions.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Handle Text Settings
    $keys = ['site_name', 'site_tagline', 'site_logo_text', 'contact_email', 'contact_phone', 'address', 'wa_template', 'wa_btn_label'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) updateSetting($key, $_POST[$key]);
    }

    // 2. Handle File Uploads (Logo & Favicon)
    $uploadDir = 'uploads/settings/';
    
    // Logo Utama
    if (isset($_FILES['site_logo']) && !empty($_FILES['site_logo']['tmp_name'])) {
        $logoUrl = uploadAndCompressImage($_FILES['site_logo'], $uploadDir);
        if ($logoUrl) updateSetting('site_logo', $logoUrl);
    }

    // Favicon (Ikon Tab Browser)
    if (isset($_FILES['site_favicon']) && !empty($_FILES['site_favicon']['tmp_name'])) {
        // Gunakan fungsi upload yg sama
        $iconUrl = uploadAndCompressImage($_FILES['site_favicon'], $uploadDir);
        if ($iconUrl) updateSetting('site_favicon', $iconUrl);
    }

    setFlash("Pengaturan & Identitas visual berhasil disimpan!");
    redirect('/admin-settings');
}

renderAdminSidebar('Pengaturan', 'settings');
?>

<form action="" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-8 animate-fade-in-up">
    
    <!-- Branding Visual (LOGO & ICON) -->
    <div class="bg-pink-50/50 p-6 rounded-2xl border border-pink-100">
        <h3 class="text-lg font-bold text-gray-900 border-b border-pink-200 pb-4 mb-6 flex items-center gap-2">
            <i class="fas fa-paint-brush text-pink-500"></i> Visual Branding
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Upload Logo -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Logo Website (Navbar)</label>
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 bg-white rounded-xl border border-gray-200 flex items-center justify-center overflow-hidden shadow-sm">
                        <?php if($logo = getSetting('site_logo')): ?>
                            <img src="<?= $logo ?>" class="w-full h-full object-contain p-1">
                        <?php else: ?>
                            <span class="text-xs text-gray-400 text-center">No Logo</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="site_logo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 transition mb-1"/>
                        <p class="text-[10px] text-gray-500">Format: PNG/JPG. Jika kosong, akan menampilkan Teks Logo.</p>
                    </div>
                </div>
            </div>

            <!-- Upload Favicon -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Favicon (Ikon Tab Browser)</label>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-lg border border-gray-200 flex items-center justify-center overflow-hidden shadow-sm">
                        <?php if($icon = getSetting('site_favicon')): ?>
                            <img src="<?= $icon ?>" class="w-8 h-8 object-contain">
                        <?php else: ?>
                            <i class="fas fa-globe text-gray-300"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="site_favicon" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 transition mb-1"/>
                        <p class="text-[10px] text-gray-500">Mengganti logo default XAMPP/Browser.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Identitas Teks -->
    <div>
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6">Identitas Teks</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Website (Title Bar)</label>
                <input type="text" name="site_name" value="<?= getSetting('site_name') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Teks Logo (Cadangan)</label>
                <input type="text" name="site_logo_text" value="<?= getSetting('site_logo_text') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Tagline</label>
                <input type="text" name="site_tagline" value="<?= getSetting('site_tagline') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition">
            </div>
        </div>
    </div>

    <!-- Kontak & Integrasi WA -->
    <div>
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6">Kontak & Admin WhatsApp</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Kontak</label>
                <input type="email" name="contact_email" value="<?= getSetting('contact_email') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">No. WhatsApp Admin</label>
                <input type="text" name="contact_phone" value="<?= getSetting('contact_phone') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition" placeholder="Contoh: 08123456789">
                <p class="text-xs text-gray-400 mt-1">Nomor tujuan untuk tombol hubungi admin.</p>
            </div>

            <!-- Pengaturan Template Pesan -->
            <div class="md:col-span-2 bg-pink-50 p-6 rounded-xl border border-pink-100">
                <h4 class="font-bold text-pink-700 mb-4 flex items-center gap-2">
                    <i class="fab fa-whatsapp"></i> Konfigurasi Chat WhatsApp
                </h4>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Label Tombol</label>
                        <input type="text" name="wa_btn_label" value="<?= getSetting('wa_btn_label') ?: 'Hubungi Admin' ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-white" placeholder="Misal: Hubungi Admin">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Template Pesan</label>
                        <textarea name="wa_template" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-white"><?= getSetting('wa_template') ?: 'Halo Admin, saya ingin bertanya mengenai pesanan {invoice}.' ?></textarea>
                        <div class="flex items-start gap-2 mt-2 text-xs text-gray-500">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <p>Gunakan kode <strong class="text-pink-600 bg-pink-100 px-1 rounded">{invoice}</strong> di dalam teks. Sistem akan otomatis menggantinya dengan nomor invoice pesanan user saat tombol diklik.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Toko</label>
                <textarea name="address" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 transition"><?= getSetting('address') ?></textarea>
            </div>
        </div>
    </div>

    <div class="pt-4 flex justify-end">
        <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-xl hover:bg-black shadow-lg transition font-bold flex items-center gap-2">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </div>
</form>

<?php renderAdminFooter(); ?>