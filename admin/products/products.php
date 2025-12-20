<?php
// admin/products/products.php
requireAdmin();

// 1. Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) setFlash("Produk berhasil dihapus!");
    else setFlash("Gagal menghapus produk.", "error");
    redirect('/admin-products');
}

// 2. Add / Edit Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        // Upload Handle sudah di dalam function addProduct
        if (addProduct($_POST, $_FILES['image'])) setFlash("Produk berhasil ditambahkan!");
        else setFlash("Gagal menambah produk.", "error");
    } elseif (isset($_POST['edit_product'])) {
        // Update handling image juga
        if (updateProduct($_POST['id'], $_POST, $_FILES['image'])) setFlash("Produk berhasil diupdate!");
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
    <p class="text-gray-500">Manajemen katalog barang.</p>
    <?php if(!$editData): ?>
        <button onclick="document.getElementById('form-container').classList.toggle('hidden')" class="bg-pink-600 text-white px-5 py-2.5 rounded-xl shadow-lg shadow-pink-600/30 hover:bg-pink-700 transition font-medium flex items-center gap-2">
            <span>+</span> Tambah Produk
        </button>
    <?php endif; ?>
</div>

<!-- Form Section -->
<div id="form-container" class="<?= $editData ? '' : 'hidden' ?> mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2"><?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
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
                <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                <input type="number" name="price" required value="<?= $editData['price'] ?? '' ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 p-3 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <input type="text" name="category" required value="<?= $editData['category'] ?? '' ?>" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 p-3 bg-gray-50">
            </div>
            <div class="flex items-center pt-8">
                <input type="checkbox" name="is_custom" id="is_custom" value="1" <?= (isset($editData['is_custom']) && $editData['is_custom']) ? 'checked' : '' ?> class="rounded border-gray-300 text-pink-600 shadow-sm focus:ring-pink-500 h-5 w-5">
                <label for="is_custom" class="ml-3 block text-sm font-medium text-gray-700">Produk Custom?</label>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
            <textarea name="desc" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 p-3 bg-gray-50"><?= $editData['description'] ?? '' ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Gambar</label>
            <?php if($editData && $editData['image']): ?>
                <div class="mb-2">
                    <img src="<?= $editData['image'] ?>" class="h-20 w-20 object-cover rounded-lg border border-gray-200">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 transition">
            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, GIF, BMP, WEBP. Otomatis dikompres ke WebP.</p>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <?php if($editData): ?>
                <a href="<?= BASE_URL ?>/admin-products" class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-xl font-medium">Batal</a>
            <?php endif; ?>
            <button type="submit" class="bg-gray-900 text-white px-8 py-2.5 rounded-xl hover:bg-black shadow-lg transition font-bold">Simpan</button>
        </div>
    </form>
</div>

<!-- Table Section -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Info Produk</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Custom</th>
                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach($products as $p): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded-lg overflow-hidden border border-gray-100">
                            <img class="h-12 w-12 object-cover" src="<?= $p['image'] ?>" alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-bold text-gray-900"><?= $p['name'] ?></div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-600"><?= formatRupiah($p['price']) ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700">
                        <?= $p['category'] ?>
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <?php if($p['is_custom']): ?>
                        <span class="text-green-500 font-bold">✔</span>
                    <?php else: ?>
                        <span class="text-gray-300">-</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="?route=admin-products&action=edit&id=<?= $p['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-4 font-bold">Edit</a>
                    <a href="?route=admin-products&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600 hover:text-red-900 font-bold">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php renderAdminFooter(); ?>