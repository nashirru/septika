<?php
// admin/settings/settings.php
// Lokasi baru: /admin/settings/settings.php

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keys = ['site_name', 'site_tagline', 'site_logo_text', 'contact_email', 'contact_phone', 'address'];
    
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            updateSetting($key, $_POST[$key]);
        }
    }
    
    setFlash("Pengaturan berhasil disimpan! ⚙️");
    redirect('/admin-settings');
}

renderHeader('Pengaturan Website');
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-gray-900">Pengaturan Website</h1>
        <p class="text-gray-500">Ubah identitas dan informasi kontak website.</p>
    </div>

    <form action="" method="POST" class="bg-white p-8 rounded-2xl shadow-sm border border-pink-100 space-y-6">
        
        <!-- Identitas -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Identitas Web</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Website (Title)</label>
                    <input type="text" name="site_name" value="<?= getSetting('site_name') ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Teks Logo (Navbar)</label>
                    <input type="text" name="site_logo_text" value="<?= getSetting('site_logo_text') ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Tagline (Hero Section Footer)</label>
                    <input type="text" name="site_tagline" value="<?= getSetting('site_tagline') ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border">
                </div>
            </div>
        </div>

        <!-- Kontak -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 mt-8">Kontak & Alamat</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Kontak</label>
                    <input type="email" name="contact_email" value="<?= getSetting('contact_email') ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">No. WhatsApp / Telepon</label>
                    <input type="text" name="contact_phone" value="<?= getSetting('contact_phone') ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"><?= getSetting('address') ?></textarea>
                </div>
            </div>
        </div>

        <div class="pt-6 flex justify-end">
            <button type="submit" class="bg-primary text-white px-8 py-3 rounded-full hover:bg-pink-700 shadow-lg shadow-pink-200 transition font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php renderFooter(); ?>