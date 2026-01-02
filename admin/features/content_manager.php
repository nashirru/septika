<?php
// admin/features/content_manager.php
// FILE KHUSUS UNTUK FITUR MANAJEMEN KONTEN
// Styling dibedakan sesuai request

requireAdmin();

// Ambil Tab Aktif
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'hero';
$tabTitle = '';

// Set Title berdasarkan Tab
switch($activeTab) {
    case 'hero': $tabTitle = 'Hero Banner Home'; break;
    case 'testi': $tabTitle = 'Testimoni Pelanggan'; break;
    case 'custom': $tabTitle = 'Showcase Custom'; break;
    case 'admin_contact': $tabTitle = 'Kontak Admin'; break;
    default: $tabTitle = 'Manajemen Konten';
}

// Styling Spesifik untuk Halaman Fitur Ini
?>
<style>
    /* Feature-Specific Styling */
    .content-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
    }
    .content-header {
        background: #F9FAFB;
        padding: 16px 24px;
        border-bottom: 1px solid #E5E7EB;
    }
    .tab-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
    }
    .tab-btn.active {
        background: #DB2777;
        color: white;
        box-shadow: 0 4px 6px -1px rgba(219, 39, 119, 0.2);
    }
    .tab-btn.inactive {
        background: white;
        color: #6B7280;
        border: 1px solid #E5E7EB;
    }
    .tab-btn.inactive:hover {
        background: #F3F4F6;
        color: #374151;
    }
    
    /* Input Styling override */
    .form-input-admin {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    .form-input-admin:focus {
        border-color: #DB2777;
        outline: none;
        box-shadow: 0 0 0 2px rgba(219, 39, 119, 0.1);
    }
</style>

<?php renderAdminSidebar($tabTitle, $activeTab); ?>

<!-- Tab Navigation -->
<div class="flex flex-wrap gap-4 mb-8">
    <a href="?tab=hero" class="tab-btn <?= $activeTab == 'hero' ? 'active' : 'inactive' ?>">
        <i class="fas fa-image mr-2"></i> Hero Banner
    </a>
    <a href="?tab=testi" class="tab-btn <?= $activeTab == 'testi' ? 'active' : 'inactive' ?>">
        <i class="fas fa-comment-alt mr-2"></i> Testimoni
    </a>
    <a href="?tab=custom" class="tab-btn <?= $activeTab == 'custom' ? 'active' : 'inactive' ?>">
        <i class="fas fa-magic mr-2"></i> Custom Showcase
    </a>
    <a href="?tab=admin_contact" class="tab-btn <?= $activeTab == 'admin_contact' ? 'active' : 'inactive' ?>">
        <i class="fas fa-headset mr-2"></i> Kontak Admin
    </a>
</div>

<div class="content-card shadow-sm">
    
    <!-- 1. HERO BANNER MANAGER -->
    <?php if($activeTab == 'hero'): ?>
        <div class="content-header flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Daftar Banner Hero</h3>
            <button onclick="document.getElementById('addHeroForm').classList.toggle('hidden')" class="bg-gray-800 text-white text-xs px-3 py-2 rounded hover:bg-gray-700 transition">
                <i class="fas fa-plus"></i> Tambah Baru
            </button>
        </div>
        <div class="p-6">
            <!-- Add Form (Hidden by default) -->
            <div id="addHeroForm" class="hidden mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <form method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Upload Gambar (Rasio 1:1 disarankan)</label>
                            <input type="file" name="hero_image" class="form-input-admin bg-white" required>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" name="save_hero" class="bg-[#DB2777] text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-[#BE185D] w-full">Simpan Banner</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- List Hero -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php 
                $heroes = function_exists('getHeroSlides') ? getHeroSlides() : []; 
                foreach($heroes as $h): 
                ?>
                <div class="relative group aspect-square rounded-lg overflow-hidden border border-gray-200">
                    <img src="<?= $h['image'] ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <a href="?tab=hero&delete=<?= $h['id'] ?>" class="text-white bg-red-600 p-2 rounded-full hover:bg-red-700" onclick="return confirm('Hapus banner ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <!-- 2. TESTIMONI MANAGER -->
    <?php elseif($activeTab == 'testi'): ?>
        <div class="content-header flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Galeri Testimoni (Polaroid)</h3>
            <button onclick="document.getElementById('addTestiForm').classList.toggle('hidden')" class="bg-gray-800 text-white text-xs px-3 py-2 rounded hover:bg-gray-700 transition">
                <i class="fas fa-plus"></i> Tambah Testi
            </button>
        </div>
        <div class="p-6">
            <!-- Add Form -->
            <div id="addTestiForm" class="hidden mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <form method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Upload Foto Testi</label>
                            <input type="file" name="testi_image" class="form-input-admin bg-white" required>
                        </div>
                        <div>
                             <label class="block text-xs font-bold text-gray-600 mb-1">Nama Customer (Opsional)</label>
                             <input type="text" name="customer_name" class="form-input-admin" placeholder="Contoh: Kak Dinda">
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" name="save_testi" class="bg-[#DB2777] text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-[#BE185D]">Simpan Testimoni</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- List Testi -->
            <div class="grid grid-cols-3 md:grid-cols-5 gap-4">
                <?php 
                $testis = function_exists('getTestimonials') ? getTestimonials() : []; 
                foreach($testis as $t): 
                ?>
                <div class="relative group bg-white p-2 pb-6 shadow-sm border border-gray-200 rotate-1 hover:rotate-0 transition">
                    <img src="<?= $t['image'] ?>" class="w-full aspect-square object-cover filter sepia-[.2]">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-10">
                        <a href="?tab=testi&delete=<?= $t['id'] ?>" class="text-white bg-red-600 p-2 rounded-full hover:bg-red-700" onclick="return confirm('Hapus testi ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <!-- 3. CUSTOM SHOWCASE MANAGER -->
    <?php elseif($activeTab == 'custom'): ?>
        <div class="content-header">
            <h3 class="font-bold text-gray-800">Edit Section "Bespoke & Custom"</h3>
        </div>
        <div class="p-6">
            <?php 
            // Mock data fetch (replace with getCustomShowcase() in production)
            $showcase = [
                ['id'=>1, 'title'=>'Wedding Essentials', 'desc'=>'Momen sakral, detail sempurna.', 'image'=>'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=2070&auto=format&fit=crop'],
                ['id'=>2, 'title'=>'Corporate Gifting', 'desc'=>'Kesan profesional yang personal.', 'image'=>'https://images.unsplash.com/photo-1629196914375-f7e48f477b6d?q=80&w=2053&auto=format&fit=crop']
            ];
            ?>
            <div class="grid grid-cols-1 gap-8">
                <?php foreach($showcase as $idx => $item): ?>
                <form method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-6 border-b border-gray-100 pb-6 last:border-0">
                    <div class="w-full md:w-1/4">
                        <img src="<?= $item['image'] ?>" class="w-full aspect-square object-cover rounded-lg border border-gray-200 mb-2">
                        <input type="file" name="custom_image_<?= $item['id'] ?>" class="text-xs text-gray-500">
                    </div>
                    <div class="w-full md:w-3/4 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul Kategori</label>
                            <input type="text" name="title" value="<?= $item['title'] ?>" class="form-input-admin font-serif text-lg">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Deskripsi Singkat</label>
                            <input type="text" name="desc" value="<?= $item['desc'] ?>" class="form-input-admin text-gray-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Link Target</label>
                            <input type="text" name="link" value="custom-wedding" class="form-input-admin bg-gray-50 font-mono text-xs">
                        </div>
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded text-xs font-bold uppercase tracking-wider hover:bg-[#DB2777] transition">Update Item #<?= $idx+1 ?></button>
                    </div>
                </form>
                <?php endforeach; ?>
            </div>
        </div>

    <!-- 4. ADMIN CONTACT MANAGER -->
    <?php elseif($activeTab == 'admin_contact'): ?>
        <div class="content-header">
            <h3 class="font-bold text-gray-800">Pengaturan Kontak Admin (WhatsApp)</h3>
        </div>
        <div class="p-6 max-w-2xl">
            <form method="POST" class="space-y-6">
                <!-- Admin 1 -->
                <div class="bg-green-50 p-6 rounded-xl border border-green-100 relative">
                    <div class="absolute top-4 right-4 text-green-600 opacity-20 text-4xl">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4 class="font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Admin Utama (Order)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Nama Admin</label>
                            <input type="text" name="admin_1_name" value="<?= getSetting('admin_1_name') ?: 'Admin 1' ?>" class="form-input-admin">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WA (62...)</label>
                            <input type="text" name="admin_1_wa" value="<?= getSetting('admin_1_wa') ?: '628123456789' ?>" class="form-input-admin font-mono">
                        </div>
                    </div>
                </div>

                <!-- Admin 2 -->
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 relative">
                    <div class="absolute top-4 right-4 text-blue-600 opacity-20 text-4xl">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4 class="font-bold text-blue-800 mb-4 border-b border-blue-200 pb-2">Admin Kedua (Info/Komplain)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Nama Admin</label>
                            <input type="text" name="admin_2_name" value="<?= getSetting('admin_2_name') ?: 'Admin 2' ?>" class="form-input-admin">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WA (62...)</label>
                            <input type="text" name="admin_2_wa" value="<?= getSetting('admin_2_wa') ?: '628987654321' ?>" class="form-input-admin font-mono">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" name="save_contacts" class="bg-[#DB2777] text-white px-8 py-3 rounded-lg font-bold shadow-lg hover:bg-[#BE185D] transition transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>

</div>

<?php renderAdminFooter(); ?>