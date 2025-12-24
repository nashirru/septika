<?php
// admin/products/products.php
requireAdmin();

// 1. Aksi Hapus
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) setFlash("Produk berhasil dihapus!");
    else setFlash("Gagal menghapus produk.", "error");
    redirect('/admin-products');
}

// 2. Aksi Toggle Status
if (isset($_GET['action']) && $_GET['action'] == 'toggle_status' && isset($_GET['id'])) {
    $currentProduct = getProductById($_GET['id']);
    $newStatus = ($currentProduct['is_active'] == 1) ? 0 : 1;
    
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $newStatus, $_GET['id']);
    if ($stmt->execute()) {
        setFlash("Visibilitas produk diperbarui!");
    } else {
        setFlash("Gagal update status.", "error");
    }
    redirect('/admin-products');
}

// 3. Aksi Simpan / Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = $_POST;
    
    // Handle Checkbox Values (jika tidak dicentang, browser tidak kirim apa2)
    $postData['is_active'] = isset($postData['is_active']) ? 1 : 0;
    $postData['is_custom'] = isset($postData['is_custom']) ? 1 : 0;
    $postData['is_preorder'] = isset($postData['is_preorder']) ? 1 : 0;
    $postData['has_box'] = isset($postData['has_box']) ? 1 : 0;
    $postData['has_wood_packing'] = isset($postData['has_wood_packing']) ? 1 : 0;

    if (isset($_POST['add_product'])) {
        // Pass $_FILES agar bisa handle multiple uploads
        if (addProduct($postData, $_FILES)) setFlash("Produk berhasil ditambahkan!");
        else setFlash("Gagal menambah produk.", "error");
    } elseif (isset($_POST['edit_product'])) {
        if (updateProduct($_POST['id'], $postData, $_FILES)) setFlash("Produk berhasil diupdate!");
        else setFlash("Gagal update produk.", "error");
    }
    redirect('/admin-products');
}

$editData = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $editData = getProductById($_GET['id']);
}

$products = getProducts();
renderAdminSidebar('Kelola Produk', 'products'); 
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Katalog Produk</h2>
        <p class="text-gray-500">Manajemen souvenir, packaging, dan harga.</p>
    </div>
    <?php if(!$editData): ?>
        <button onclick="document.getElementById('form-container').classList.toggle('hidden')" class="bg-pink-600 text-white px-5 py-2.5 rounded-xl shadow-lg hover:bg-pink-700 transition font-medium flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    <?php endif; ?>
</div>

<!-- Form Tambah/Edit -->
<div id="form-container" class="<?= $editData ? '' : 'hidden' ?> mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 animate-fade-in-up">
    <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">
        <i class="fas <?= $editData ? 'fa-edit' : 'fa-plus-circle' ?> text-pink-600 mr-2"></i>
        <?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?>
    </h3>
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?php if($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <input type="hidden" name="edit_product" value="1">
        <?php else: ?>
            <input type="hidden" name="add_product" value="1">
        <?php endif; ?>

        <!-- INFORMASI DASAR -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga Utama (Rp)</label>
                <input type="number" name="price" required value="<?= $editData['price'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <input type="text" name="category" required value="<?= $editData['category'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            
            <!-- GAMBAR UTAMA -->
            <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Produk Utama</label>
                <div class="flex items-center gap-4">
                    <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200">
                    <?php if($editData && $editData['image']): ?>
                        <img src="<?= $editData['image'] ?>" class="h-16 w-16 object-cover rounded-lg border shadow-sm">
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- PENGATURAN FITUR (Status, PO, Custom) -->
        <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-cogs"></i> Pengaturan Dasar</h4>
            <div class="flex flex-wrap gap-6">
                <!-- Toggle Aktif -->
                <label class="flex items-center cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" name="is_active" class="sr-only" <?= (!isset($editData) || $editData['is_active']) ? 'checked' : '' ?>>
                        <div class="w-10 h-6 bg-gray-300 rounded-full shadow-inner toggle-bg"></div>
                        <div class="dot absolute w-4 h-4 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                    </div>
                    <div class="ml-3 text-sm font-medium text-gray-700">Tampil di Web</div>
                </label>

                <!-- Toggle Custom -->
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_custom" class="rounded text-pink-600 h-5 w-5 focus:ring-pink-500" <?= ($editData['is_custom'] ?? false) ? 'checked' : '' ?>>
                    <span class="ml-2 text-sm text-gray-700">Bisa Custom Design</span>
                </label>

                <!-- Toggle PO -->
                <div class="flex items-center gap-3">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_preorder" id="is_preorder" class="rounded text-orange-600 h-5 w-5 focus:ring-orange-500" <?= ($editData['is_preorder'] ?? false) ? 'checked' : '' ?> onchange="toggleInput('po_input_box', this.checked)">
                        <span class="ml-2 text-sm text-gray-700">Pre-Order</span>
                    </label>
                    <div id="po_input_box" class="<?= ($editData['is_preorder'] ?? false) ? '' : 'hidden' ?> flex items-center gap-2">
                        <input type="number" name="po_days" value="<?= $editData['po_days'] ?? '12' ?>" class="w-16 text-sm rounded-lg border-gray-300 p-1.5 focus:ring-orange-500">
                        <span class="text-xs text-gray-500">Hari</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- PACKAGING EXTRA (BOX & KAYU) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- 1. PENGATURAN BOX -->
            <div class="border border-indigo-100 rounded-xl p-5 bg-indigo-50/30">
                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center cursor-pointer font-bold text-indigo-900">
                        <input type="checkbox" name="has_box" class="rounded text-indigo-600 h-5 w-5 focus:ring-indigo-500" <?= ($editData['has_box'] ?? false) ? 'checked' : '' ?> onchange="toggleInput('box_config', this.checked)">
                        <span class="ml-2">Tawarkan Include Box</span>
                    </label>
                    <i class="fas fa-gift text-indigo-200 text-2xl"></i>
                </div>
                
                <div id="box_config" class="<?= ($editData['has_box'] ?? false) ? '' : 'hidden' ?> space-y-3 pl-7 border-l-2 border-indigo-200">
                    <div>
                        <label class="block text-xs font-bold text-indigo-700 uppercase mb-1">Harga Box (Per Item)</label>
                        <input type="number" name="box_price" value="<?= $editData['box_price'] ?? 0 ?>" class="w-full rounded-lg border-indigo-200 p-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-indigo-700 uppercase mb-1">Foto Box</label>
                        <input type="file" name="box_image" class="w-full text-xs text-gray-500">
                        <?php if($editData && !empty($editData['box_image'])): ?>
                            <div class="mt-2">
                                <span class="text-[10px] text-gray-400">Gambar saat ini:</span>
                                <img src="<?= $editData['box_image'] ?>" class="h-12 w-12 object-cover rounded border">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- 2. PENGATURAN KEMASAN KAYU -->
            <div class="border border-amber-100 rounded-xl p-5 bg-amber-50/30">
                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center cursor-pointer font-bold text-amber-900">
                        <input type="checkbox" name="has_wood_packing" class="rounded text-amber-600 h-5 w-5 focus:ring-amber-500" <?= ($editData['has_wood_packing'] ?? false) ? 'checked' : '' ?> onchange="toggleInput('wood_config', this.checked)">
                        <span class="ml-2">Tawarkan Kemasan Kayu</span>
                    </label>
                    <i class="fas fa-cube text-amber-200 text-2xl"></i>
                </div>
                
                <div id="wood_config" class="<?= ($editData['has_wood_packing'] ?? false) ? '' : 'hidden' ?> space-y-3 pl-7 border-l-2 border-amber-200">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-amber-800 uppercase mb-1">Harga Packing</label>
                            <input type="number" name="wood_price" value="<?= $editData['wood_price'] ?? 0 ?>" class="w-full rounded-lg border-amber-200 p-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-amber-800 uppercase mb-1">Kapasitas (Qty/Pack)</label>
                            <input type="number" name="wood_capacity" value="<?= $editData['wood_capacity'] ?? 10 ?>" class="w-full rounded-lg border-amber-200 p-2 text-sm" placeholder="Contoh: 10">
                        </div>
                    </div>
                    <p class="text-[10px] text-amber-600 italic leading-tight">
                        *Logika: Jika diisi 10, maka pembelian 1-10 pcs butuh 1 pack, 11-20 butuh 2 pack, dst.
                    </p>
                    <div>
                        <label class="block text-xs font-bold text-amber-800 uppercase mb-1">Foto Packing Kayu</label>
                        <input type="file" name="wood_image" class="w-full text-xs text-gray-500">
                        <?php if($editData && !empty($editData['wood_image'])): ?>
                            <div class="mt-2">
                                <span class="text-[10px] text-gray-400">Gambar saat ini:</span>
                                <img src="<?= $editData['wood_image'] ?>" class="h-12 w-12 object-cover rounded border">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Lengkap</label>
            <textarea name="desc" rows="4" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500"><?= $editData['description'] ?? '' ?></textarea>
        </div>

        <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
            <?php if($editData): ?>
                <a href="<?= BASE_URL ?>/admin-products" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition">Batal</a>
            <?php endif; ?>
            <button type="submit" class="bg-gray-900 text-white px-10 py-2.5 rounded-xl hover:bg-black font-bold transition shadow-lg">
                <?= $editData ? 'Simpan Perubahan' : 'Terbitkan Produk' ?>
            </button>
        </div>
    </form>
</div>

<!-- Tabel Daftar Produk -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase">Info Produk</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase">Harga Dasar</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase">Add-ons</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($products as $p): ?>
                <tr class="hover:bg-gray-50 transition group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <img class="h-12 w-12 rounded-lg object-cover border border-gray-200 group-hover:scale-110 transition" src="<?= $p['image'] ?>">
                                <?php if($p['is_preorder']): ?>
                                    <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full shadow-sm">PO</span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900"><?= $p['name'] ?></div>
                                <div class="text-[10px] text-gray-400 uppercase tracking-wide"><?= $p['category'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center text-sm font-bold text-gray-700"><?= formatRupiah($p['price']) ?></td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex flex-col gap-1">
                            <?php if($p['has_box']): ?>
                                <span class="text-[10px] flex items-center gap-1 text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded w-fit">
                                    <i class="fas fa-gift"></i> Box (+<?= formatRupiah($p['box_price']) ?>)
                                </span>
                            <?php endif; ?>
                            <?php if($p['has_wood_packing']): ?>
                                <span class="text-[10px] flex items-center gap-1 text-amber-700 bg-amber-50 px-2 py-0.5 rounded w-fit">
                                    <i class="fas fa-cube"></i> Kayu (+<?= formatRupiah($p['wood_price']) ?>/<?= $p['wood_capacity'] ?>pcs)
                                </span>
                            <?php endif; ?>
                            <?php if(!$p['has_box'] && !$p['has_wood_packing']): ?>
                                <span class="text-[10px] text-gray-400 italic">- Standard -</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="?route=admin-products&action=toggle_status&id=<?= $p['id'] ?>" 
                           class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold transition-all border <?= ($p['is_active'] ?? 1) ? 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100' : 'bg-gray-50 text-gray-400 border-gray-200 hover:bg-gray-100' ?>">
                            <div class="w-1.5 h-1.5 rounded-full mr-1.5 <?= ($p['is_active'] ?? 1) ? 'bg-green-500' : 'bg-gray-400' ?>"></div>
                            <?= ($p['is_active'] ?? 1) ? 'Aktif' : 'Non-Aktif' ?>
                        </a>
                    </td>
                    <td class="px-6 py-4 text-right text-sm">
                        <div class="flex justify-end gap-3">
                            <a href="?route=admin-products&action=edit&id=<?= $p['id'] ?>" class="text-gray-400 hover:text-indigo-600 transition" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?route=admin-products&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="text-gray-400 hover:text-red-500 transition" title="Hapus"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleInput(id, isChecked) {
    const el = document.getElementById(id);
    if(isChecked) {
        el.classList.remove('hidden');
        el.classList.add('animate-fade-in');
    } else {
        el.classList.add('hidden');
    }
}
</script>

<style>
/* Custom Toggle Style */
.toggle-bg { transition: background-color 0.2s; }
input:checked + .toggle-bg { background-color: #10B981; }
input:checked + .toggle-bg + .dot { transform: translateX(100%); }
</style>

<?php renderAdminFooter(); ?>