<?php
// admin/products/products.php
requireAdmin();

// 1. Aksi Hapus
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) setFlash("Produk berhasil dihapus!");
    else setFlash("Gagal menghapus produk.", "error");
    redirect('/admin-products');
}

// 2. Aksi Toggle Status (Aktif/Nonaktif)
if (isset($_GET['action']) && $_GET['action'] == 'toggle_status' && isset($_GET['id'])) {
    $currentProduct = getProductById($_GET['id']);
    $newStatus = ($currentProduct['is_active'] == 1) ? 0 : 1;
    
    global $db;
    $stmt = $db->prepare("UPDATE products SET is_active = ? WHERE id = ?");
    if ($stmt->execute([$newStatus, $_GET['id']])) {
        setFlash("Visibilitas produk berhasil diperbarui!");
    } else {
        setFlash("Gagal memperbarui status.", "error");
    }
    redirect('/admin-products');
}

// 3. Aksi Simpan / Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = $_POST;
    
    // Logika Otomatis PO
    if (isset($postData['is_preorder']) && $postData['is_preorder'] == '1') {
        if (empty($postData['po_days']) || (int)$postData['po_days'] <= 0) {
            $postData['po_days'] = 12; // Default 12 hari
        }
    } else {
        $postData['po_days'] = 0;
    }

    // Default Aktif untuk produk baru
    if (!isset($postData['is_active'])) $postData['is_active'] = 1;

    if (isset($_POST['add_product'])) {
        if (addProduct($postData, $_FILES['image'])) setFlash("Produk baru berhasil ditambahkan!");
        else setFlash("Gagal menambah produk.", "error");
    } elseif (isset($_POST['edit_product'])) {
        if (updateProduct($_POST['id'], $postData, $_FILES['image'])) setFlash("Produk berhasil diupdate!");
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
        <p class="text-gray-500">Atur produk, durasi PO, dan visibilitas toko Anda.</p>
    </div>
    <?php if(!$editData): ?>
        <button onclick="document.getElementById('form-container').classList.toggle('hidden')" class="bg-pink-600 text-white px-5 py-2.5 rounded-xl shadow-lg hover:bg-pink-700 transition font-medium flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    <?php endif; ?>
</div>

<!-- Form Tambah/Edit -->
<div id="form-container" class="<?= $editData ? '' : 'hidden' ?> mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">
        <i class="fas <?= $editData ? 'fa-edit' : 'fa-plus-circle' ?> text-pink-600 mr-2"></i>
        <?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?>
    </h3>
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
        <?php if($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <input type="hidden" name="edit_product" value="1">
        <?php else: ?>
            <input type="hidden" name="add_product" value="1">
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                <input type="number" name="price" required value="<?= $editData['price'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <input type="text" name="category" required value="<?= $editData['category'] ?? '' ?>" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500">
            </div>
            
            <!-- Pengaturan Fitur -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <label class="block text-sm font-bold text-gray-700 mb-3">Fitur & Status</label>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_custom" id="is_custom" value="1" <?= (isset($editData['is_custom']) && $editData['is_custom']) ? 'checked' : '' ?> class="rounded text-pink-600 h-5 w-5">
                            <label for="is_custom" class="ml-2 text-sm text-gray-700">Custom Design</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" <?= (!isset($editData) || (isset($editData['is_active']) && $editData['is_active'])) ? 'checked' : '' ?> class="rounded text-green-600 h-5 w-5">
                            <label for="is_active" class="ml-2 text-sm font-bold text-gray-800">Aktif di Web Utama</label>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_preorder" id="is_preorder" value="1" <?= (isset($editData['is_preorder']) && $editData['is_preorder']) ? 'checked' : '' ?> onchange="document.getElementById('po_input_box').classList.toggle('hidden', !this.checked)" class="rounded text-orange-600 h-5 w-5">
                            <label for="is_preorder" class="ml-2 text-sm text-gray-700">Pre-Order</label>
                        </div>
                        <div id="po_input_box" class="<?= (isset($editData['is_preorder']) && $editData['is_preorder']) ? '' : 'hidden' ?> mt-2">
                            <label class="text-[10px] text-orange-600 font-bold uppercase">Durasi PO (Hari)</label>
                            <input type="number" name="po_days" value="<?= $editData['po_days'] ?? '12' ?>" class="w-full text-xs rounded-lg border-orange-200 p-2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk</label>
            <textarea name="desc" rows="3" class="w-full rounded-xl border-gray-300 p-3 bg-gray-50 focus:ring-pink-500"><?= $editData['description'] ?? '' ?></textarea>
        </div>

        <div class="flex items-start gap-6">
            <div class="flex-1">
                <label class="block text-sm font-bold text-gray-700 mb-2">Upload Gambar</label>
                <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pink-50 file:text-pink-700">
            </div>
            <?php if($editData && $editData['image']): ?>
                <img src="<?= $editData['image'] ?>" class="h-20 w-20 object-cover rounded-xl border">
            <?php endif; ?>
        </div>

        <div class="flex justify-end gap-3 pt-6 border-t">
            <?php if($editData): ?>
                <a href="<?= BASE_URL ?>/admin-products" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold">Batal</a>
            <?php endif; ?>
            <button type="submit" class="bg-gray-900 text-white px-10 py-2.5 rounded-xl hover:bg-black font-bold transition">
                <?= $editData ? 'Perbarui Data' : 'Simpan Produk' ?>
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
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase">Produk</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase text-center">Harga</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase">Status Web</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase">Fitur</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($products as $p): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <img class="h-12 w-12 rounded-lg object-cover border" src="<?= $p['image'] ?>">
                            <div>
                                <div class="text-sm font-bold text-gray-900"><?= $p['name'] ?></div>
                                <div class="text-[10px] text-gray-400 uppercase"><?= $p['category'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center text-sm font-bold text-gray-700"><?= formatRupiah($p['price']) ?></td>
                    <td class="px-6 py-4 text-center">
                        <a href="?route=admin-products&action=toggle_status&id=<?= $p['id'] ?>" 
                           class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-bold transition-all <?= ($p['is_active'] ?? 1) ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-400 hover:bg-gray-200' ?>">
                            <i class="fas <?= ($p['is_active'] ?? 1) ? 'fa-eye' : 'fa-eye-slash' ?> mr-2"></i>
                            <?= ($p['is_active'] ?? 1) ? 'AKTIF' : 'OFFLINE' ?>
                        </a>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-1">
                            <?php if($p['is_custom']): ?>
                                <span class="text-[9px] bg-pink-100 text-pink-600 px-2 py-0.5 rounded font-bold">CUSTOM</span>
                            <?php endif; ?>
                            <?php if($p['is_preorder']): ?>
                                <span class="text-[9px] bg-orange-100 text-orange-600 px-2 py-0.5 rounded font-bold">PO (<?= $p['po_days'] ?> Hari)</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right text-sm">
                        <div class="flex justify-end gap-3">
                            <a href="?route=admin-products&action=edit&id=<?= $p['id'] ?>" class="text-indigo-600 hover:scale-110 transition"><i class="fas fa-edit"></i></a>
                            <a href="?route=admin-products&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="text-red-400 hover:text-red-600 hover:scale-110 transition"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderAdminFooter(); ?>