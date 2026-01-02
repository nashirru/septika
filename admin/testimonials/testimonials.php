<?php
// admin/testimonials/testimonials.php
requireAdmin();

if (!function_exists('getTestimonials')) require_once __DIR__ . '/../../functions/functions.php';

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    if (isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $customerName = $_POST['customer_name'] ?? '';
        if (addTestimonial($customerName, $_FILES['image'])) {
            setFlash("Testimoni berhasil ditambahkan!");
        } else {
            setFlash("Gagal upload gambar.", "error");
        }
    } else {
        setFlash("Pilih gambar screenshot terlebih dahulu.", "error");
    }
    redirect('/admin-testimonials');
}

// Handle Delete
if (isset($_GET['delete'])) {
    if (deleteTestimonial($_GET['delete'])) {
        setFlash("Testimoni dihapus.");
    } else {
        setFlash("Gagal menghapus.", "error");
    }
    redirect('/admin-testimonials');
}

$testis = getTestimonials();
renderAdminSidebar('Testimoni Pelanggan', 'testimonials');
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-star text-yellow-500"></i> Tambah Testimoni
            </h3>
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Akun (Opsional)</label>
                    <input type="text" name="customer_name" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 text-sm" placeholder="Contoh: @septika_s">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Screenshot Shopee/Chat</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition cursor-pointer relative">
                        <input type="file" name="image" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <i class="fas fa-camera text-2xl text-gray-400 mb-2"></i>
                        <p class="text-xs text-gray-500">Klik untuk upload (Persegi 1:1)</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold hover:bg-pink-700 transition shadow-lg shadow-pink-200">
                    Simpan Testimoni
                </button>
            </form>
        </div>
    </div>

    <!-- List -->
    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Galeri Testimoni</h3>
            
            <?php if(empty($testis)): ?>
                <div class="text-center py-10 text-gray-400">Belum ada testimoni.</div>
            <?php else: ?>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach($testis as $t): ?>
                        <div class="group relative aspect-square bg-gray-100 rounded-xl overflow-hidden shadow-sm border border-gray-200">
                            <img src="<?= $t['image'] ?>" class="w-full h-full object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-3">
                                <p class="text-xs text-white truncate"><?= $t['customer_name'] ?: 'Pelanggan' ?></p>
                            </div>
                            <!-- Delete Button -->
                            <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Hapus?')" class="absolute top-2 right-2 bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition shadow-lg">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php renderAdminFooter(); ?>