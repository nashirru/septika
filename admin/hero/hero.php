<?php
// admin/hero/hero.php
requireAdmin();

if (!function_exists('getHeroSlides')) require_once __DIR__ . '/../../functions/functions.php';

// Handle Add Slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    if (isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        
        // Cek Error Upload Server
        if ($_FILES['image']['error'] === UPLOAD_ERR_INI_SIZE) {
            setFlash("Gagal: Ukuran file terlalu besar (Melebihi batas upload server).", "error");
        } 
        elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            setFlash("Gagal: Terjadi kesalahan upload (Kode Error: " . $_FILES['image']['error'] . ")", "error");
        }
        else {
            // Proses Upload
            if (addHeroSlide('', '', '', $_FILES['image'])) {
                setFlash("Gambar slide berhasil ditambahkan & dikompres otomatis!");
            } else {
                setFlash("Gagal memproses gambar. Pastikan format didukung (JPG, PNG, WEBP).", "error");
            }
        }
    } else {
        setFlash("Pilih gambar terlebih dahulu.", "error");
    }
    redirect('/admin-hero');
}

// Handle Delete
if (isset($_GET['delete'])) {
    if (deleteHeroSlide($_GET['delete'])) {
        setFlash("Slide berhasil dihapus.");
    } else {
        setFlash("Gagal menghapus slide.", "error");
    }
    redirect('/admin-hero');
}

$slides = getHeroSlides();
renderAdminSidebar('Hero Slider', 'hero');
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form Upload -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-primary"></i> Tambah Slide
            </h3>
            <p class="text-xs text-gray-500 mb-6">
                Upload gambar untuk Hero Section. <br>
                Sistem akan otomatis <strong>mengompres</strong> gambar menjadi format WebP agar website tetap ringan.
            </p>
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add">
                
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition cursor-pointer relative group">
                    <input type="file" name="image" required accept="image/png, image/jpeg, image/jpg, image/webp, image/bmp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 group-hover:text-primary transition"></i>
                    <p class="text-sm font-medium text-gray-600">Klik untuk upload gambar</p>
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. <br> Disarankan rasio Landscape (16:9).</p>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold hover:bg-pink-700 transition shadow-lg shadow-pink-200">
                    Upload & Kompres
                </button>
            </form>
        </div>

        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 mt-6">
            <h4 class="font-bold text-blue-800 text-sm mb-1"><i class="fas fa-info-circle"></i> Info Teknis</h4>
            <ul class="text-xs text-blue-600 list-disc list-inside space-y-1">
                <li>Resolusi maksimal otomatis diubah ke <strong>1920px</strong> (Full HD).</li>
                <li>Format otomatis diubah ke <strong>.webp</strong> (Lebih cepat).</li>
                <li>Jika gagal upload, coba gunakan gambar di bawah 2MB.</li>
            </ul>
        </div>
    </div>

    <!-- List Slides -->
    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Galeri Hero Aktif</h3>
            
            <?php if(empty($slides)): ?>
                <div class="text-center py-10 text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                    <i class="fas fa-images text-4xl mb-3 opacity-30"></i>
                    <p>Belum ada slide gambar.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach($slides as $slide): ?>
                        <div class="group relative aspect-video bg-gray-100 rounded-xl overflow-hidden shadow-sm border border-gray-200">
                            <img src="<?= $slide['image'] ?>" class="w-full h-full object-cover">
                            
                            <!-- Delete Overlay -->
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                                <a href="?delete=<?= $slide['id'] ?>" onclick="return confirm('Hapus gambar ini?')" class="bg-white text-red-500 w-10 h-10 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white transition shadow-lg transform hover:scale-110">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php renderAdminFooter(); ?>