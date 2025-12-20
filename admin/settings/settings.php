<?php
// admin/settings/settings.php
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keys = ['site_name', 'site_tagline', 'site_logo_text', 'contact_email', 'contact_phone', 'address'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) updateSetting($key, $_POST[$key]);
    }
    setFlash("Pengaturan disimpan!");
    redirect('/admin-settings');
}

renderAdminSidebar('Pengaturan', 'settings');
?>

<form action="" method="POST" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-8">
    
    <!-- Identitas -->
    <div>
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6">Identitas Web</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Website (Title)</label>
                <input type="text" name="site_name" value="<?= getSetting('site_name') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Teks Logo (Navbar)</label>
                <input type="text" name="site_logo_text" value="<?= getSetting('site_logo_text') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Tagline</label>
                <input type="text" name="site_tagline" value="<?= getSetting('site_tagline') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50">
            </div>
        </div>
    </div>

    <!-- Kontak -->
    <div>
        <h3 class="text-lg font-bold text-gray-900 border-b pb-4 mb-6">Kontak & Alamat</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Kontak</label>
                <input type="email" name="contact_email" value="<?= getSetting('contact_email') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">No. WhatsApp / Telepon</label>
                <input type="text" name="contact_phone" value="<?= getSetting('contact_phone') ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50"><?= getSetting('address') ?></textarea>
            </div>
        </div>
    </div>

    <div class="pt-4 flex justify-end">
        <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-xl hover:bg-black shadow-lg transition font-bold">
            Simpan Perubahan
        </button>
    </div>
</form>

<?php renderAdminFooter(); ?>