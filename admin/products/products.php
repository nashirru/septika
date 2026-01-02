<?php
// admin/products/products.php
requireAdmin();

// --- KONEKSI & FUNGSI ---
// Pastikan functions.php memuat fungsi uploadAndCompressImage
if (!function_exists('getProducts')) require_once __DIR__ . '/../../functions/functions.php';

// --- LOGIC HANDLER (POST & GET) ---

// 1. Handle Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    // Data Utama
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category']; // Sekarang Input Text
    $description = $_POST['description'];
    
    // Opsi Sistem
    $is_preorder = isset($_POST['is_preorder']) ? 1 : 0;
    $po_days = $_POST['po_days'] ?? 0;
    $is_custom = isset($_POST['is_custom']) ? 1 : 0;

    // Opsi Packaging (Box)
    $has_box = isset($_POST['has_box']) ? 1 : 0;
    $box_price = $_POST['box_price'] ?? 0;
    
    // Opsi Packaging (Kayu)
    $has_wood = isset($_POST['has_wood']) ? 1 : 0;
    $wood_price = $_POST['wood_price'] ?? 0;

    // Folder Upload
    $uploadDir = 'uploads/products/';

    // A. Upload Gambar Utama (Wajib)
    $mainImageUrl = '';
    if (isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $mainImageUrl = uploadAndCompressImage($_FILES['image'], $uploadDir);
        if (!$mainImageUrl) {
            setFlash("Gagal upload gambar utama.", "error");
            redirect('/admin-products?view=add');
            exit;
        }
    } else {
        setFlash("Wajib upload gambar produk.", "error");
        redirect('/admin-products?view=add');
        exit;
    }

    // B. Upload Gambar Box (Opsional)
    $boxImageUrl = '';
    if ($has_box && isset($_FILES['box_image']) && !empty($_FILES['box_image']['tmp_name'])) {
        $boxImageUrl = uploadAndCompressImage($_FILES['box_image'], $uploadDir);
    }

    // C. Upload Gambar Kayu (Opsional)
    $woodImageUrl = '';
    if ($has_wood && isset($_FILES['wood_image']) && !empty($_FILES['wood_image']['tmp_name'])) {
        $woodImageUrl = uploadAndCompressImage($_FILES['wood_image'], $uploadDir);
    }

    // Simpan ke Database
    // Catatan: Pastikan fungsi addProduct di functions.php sudah mendukung parameter baru ini.
    // Jika belum, sesuaikan urutan parameternya.
    // Struktur asumsi: ($name, $category, $price, $desc, $image, $is_po, $po_days, $is_custom, $has_box, $box_price, $box_img, $has_wood, $wood_price, $wood_img)
    
    if (addProduct(
        $name, $category, $price, $description, $mainImageUrl, 
        $is_preorder, $po_days, $is_custom,
        $has_box, $box_price, $boxImageUrl,
        $has_wood, $wood_price, $woodImageUrl
    )) {
        setFlash("Produk berhasil ditambahkan!");
        redirect('/admin-products');
    } else {
        setFlash("Gagal menyimpan ke database.", "error");
    }
}

// 2. Handle Hapus
if (isset($_GET['delete'])) {
    if (deleteProduct($_GET['delete'])) {
        setFlash("Produk berhasil dihapus.");
    } else {
        setFlash("Gagal menghapus produk.", "error");
    }
    redirect('/admin-products');
}

// --- VIEW CONTROLLER ---
$view = $_GET['view'] ?? 'list';
$activePage = 'products';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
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
        
        <!-- PANGGIL SIDEBAR -->
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <main class="flex-1 ml-64 overflow-x-hidden overflow-y-auto bg-[#F9FAFB] p-8">
            
            <!-- Notifikasi -->
            <?php if (function_exists('getFlash') && ($flash = getFlash())): ?>
                <div class="mb-6 p-4 rounded-lg border <?= $flash['type'] == 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> flex items-center gap-3 shadow-sm font-medium">
                    <i class="fas <?= $flash['type'] == 'success' ? 'fa-check' : 'fa-exclamation' ?>"></i> <?= $flash['msg'] ?>
                </div>
            <?php endif; ?>

            <!-- ================= VIEW: LIST PRODUK ================= -->
            <?php if ($view == 'list'): ?>
                <div class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Produk</h2>
                        <p class="text-xs text-gray-500">Kelola katalog barang yang dijual.</p>
                    </div>
                    <a href="?view=add" class="bg-[#DB2777] text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-[#BE185D] transition">
                        <i class="fas fa-plus mr-1"></i> Tambah Produk
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-3">Produk</th>
                                    <th class="px-6 py-3">Kategori</th>
                                    <th class="px-6 py-3">Harga</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $products = getProducts();
                                if(empty($products)): 
                                ?>
                                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada produk. Silakan tambah baru.</td></tr>
                                <?php else: ?>
                                    <?php foreach($products as $p): ?>
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900 flex items-center gap-3">
                                            <img src="<?= $p['image'] ?>" class="w-10 h-10 rounded object-cover border">
                                            <div class="truncate max-w-xs" title="<?= htmlspecialchars($p['name']) ?>">
                                                <?= htmlspecialchars($p['name']) ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-bold uppercase"><?= htmlspecialchars($p['category']) ?></span>
                                        </td>
                                        <td class="px-6 py-4 font-mono text-[#DB2777] font-bold"><?= formatRupiah($p['price']) ?></td>
                                        <td class="px-6 py-4">
                                            <?php if($p['is_preorder']): ?>
                                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded border border-yellow-200">PO <?= $p['po_days'] ?> Hari</span>
                                            <?php else: ?>
                                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded border border-green-200">Ready</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus produk ini?')" class="text-red-600 hover:text-red-900 mx-1 p-2 bg-red-50 rounded-full hover:bg-red-100 transition"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- ================= VIEW: TAMBAH PRODUK ================= -->
            <?php elseif ($view == 'add'): ?>
                <div class="max-w-5xl mx-auto">
                    <div class="flex items-center gap-4 mb-6">
                        <a href="?view=list" class="bg-white border border-gray-200 text-gray-600 px-3 py-2 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <h2 class="text-xl font-bold text-gray-800">Tambah Produk Baru</h2>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            
                            <!-- KOLOM KIRI: Upload Gambar Utama -->
                            <div class="lg:col-span-1 space-y-6">
                                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Utama (Wajib)</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center hover:bg-gray-50 transition cursor-pointer relative group h-64 flex flex-col justify-center items-center bg-gray-50">
                                        <input type="file" name="image" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(this, 'imgPreview')">
                                        <img id="imgPreview" class="absolute inset-0 w-full h-full object-contain p-2 hidden rounded-xl">
                                        <div class="text-gray-400 group-hover:text-[#DB2777]">
                                            <i class="fas fa-cloud-upload-alt text-4xl mb-2"></i>
                                            <p class="text-xs">Klik upload (Max 2MB)</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2 text-center">*Otomatis dikompres ke WebP</p>
                                </div>

                                <!-- Opsi Custom -->
                                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                                    <h3 class="font-bold text-gray-800 mb-3 border-b pb-2">Fitur Produk</h3>
                                    
                                    <div class="space-y-4">
                                        <label class="flex items-center cursor-pointer justify-between p-3 border rounded-lg hover:bg-gray-50">
                                            <span class="text-sm font-medium text-gray-700">Pre-Order System?</span>
                                            <div class="flex items-center gap-2">
                                                <input type="number" name="po_days" id="poInput" class="w-16 p-1 border rounded text-xs text-center hidden" placeholder="Hari">
                                                <input type="checkbox" name="is_preorder" class="w-5 h-5 text-[#DB2777] rounded focus:ring-[#DB2777]" onchange="document.getElementById('poInput').classList.toggle('hidden')">
                                            </div>
                                        </label>

                                        <label class="flex items-center cursor-pointer justify-between p-3 border rounded-lg hover:bg-gray-50">
                                            <span class="text-sm font-medium text-gray-700">Bisa Custom Nama?</span>
                                            <input type="checkbox" name="is_custom" class="w-5 h-5 text-[#DB2777] rounded focus:ring-[#DB2777]" checked>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- KOLOM KANAN: Detail & Packaging -->
                            <div class="lg:col-span-2 space-y-6">
                                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                                    <h3 class="font-bold text-gray-800 border-b pb-2">Informasi Produk</h3>
                                    
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Produk</label>
                                        <input type="text" name="name" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50 focus:ring-[#DB2777] focus:border-[#DB2777]" placeholder="Contoh: Mug Keramik Aesthetic">
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Harga (Rp)</label>
                                            <input type="number" name="price" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50" placeholder="50000">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori (Ketik Manual)</label>
                                            <input type="text" name="category" required class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50" placeholder="Contoh: Wedding, Hampers..." list="catList">
                                            <datalist id="catList">
                                                <option value="Wedding">
                                                <option value="Birthday">
                                                <option value="Hampers">
                                                <option value="Corporate">
                                            </datalist>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Deskripsi Lengkap</label>
                                        <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300 p-2.5 bg-gray-50" placeholder="Jelaskan detail produk..."></textarea>
                                    </div>
                                </div>

                                <!-- PACKAGING OPTIONS -->
                                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                                        <i class="fas fa-box-open text-orange-500"></i> Opsi Tambahan (Packaging)
                                    </h3>
                                    
                                    <div class="space-y-6">
                                        <!-- BOX EKSKLUSIF -->
                                        <div class="border rounded-xl p-4 hover:border-orange-300 transition bg-orange-50/30">
                                            <label class="flex items-center gap-2 cursor-pointer mb-3">
                                                <input type="checkbox" name="has_box" class="w-5 h-5 text-orange-500 rounded focus:ring-orange-500" onchange="togglePack('boxOpts')">
                                                <span class="font-bold text-gray-700">Sediakan Box Eksklusif?</span>
                                            </label>
                                            
                                            <div id="boxOpts" class="hidden pl-7 space-y-3">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-500 mb-1">Harga Tambahan Box</label>
                                                        <input type="number" name="box_price" class="w-full rounded border-gray-300 p-2 text-sm" placeholder="Contoh: 15000">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-500 mb-1">Foto Box (Opsional)</label>
                                                        <input type="file" name="box_image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-full file:bg-white file:border file:border-gray-300">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PACKING KAYU -->
                                        <div class="border rounded-xl p-4 hover:border-brown-400 transition bg-stone-50">
                                            <label class="flex items-center gap-2 cursor-pointer mb-3">
                                                <input type="checkbox" name="has_wood" class="w-5 h-5 text-[#5C504D] rounded focus:ring-[#5C504D]" onchange="togglePack('woodOpts')">
                                                <span class="font-bold text-gray-700">Sediakan Packing Kayu?</span>
                                            </label>
                                            
                                            <div id="woodOpts" class="hidden pl-7 space-y-3">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-500 mb-1">Biaya Packing Kayu</label>
                                                        <input type="number" name="wood_price" class="w-full rounded border-gray-300 p-2 text-sm" placeholder="Contoh: 25000">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-500 mb-1">Foto Packing (Opsional)</label>
                                                        <input type="file" name="wood_image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-full file:bg-white file:border file:border-gray-300">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end pt-4">
                                    <button type="submit" class="bg-[#DB2777] text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:bg-[#BE185D] transition transform hover:scale-105 flex items-center gap-2 w-full justify-center md:w-auto">
                                        <i class="fas fa-save"></i> Simpan Produk
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <script>
                    function previewImage(input, targetId) {
                        const preview = document.getElementById(targetId);
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                preview.src = e.target.result;
                                preview.classList.remove('hidden');
                            }
                            reader.readAsDataURL(input.files[0]);
                        }
                    }

                    function togglePack(id) {
                        const el = document.getElementById(id);
                        if (el.classList.contains('hidden')) {
                            el.classList.remove('hidden');
                        } else {
                            el.classList.add('hidden');
                        }
                    }
                </script>
            <?php endif; ?>

        </main>
    </div>
</body>
</html>