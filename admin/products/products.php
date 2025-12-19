<?php
// admin/products/products.php
// Lokasi baru: /admin/products/products.php

requireAdmin();

// --- LOGIC HANDLER ---

// 1. Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) setFlash("Produk berhasil dihapus!");
    else setFlash("Gagal menghapus produk.", "error");
    redirect('/admin-products');
}

// 2. Add / Edit Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        if (addProduct($_POST, $_FILES['image'])) setFlash("Produk berhasil ditambahkan!");
        else setFlash("Gagal menambah produk.", "error");
    } elseif (isset($_POST['edit_product'])) {
        if (updateProduct($_POST['id'], $_POST)) setFlash("Produk berhasil diupdate!");
        else setFlash("Gagal update produk.", "error");
    }
    redirect('/admin-products');
}

// 3. Get Data for Edit
$editData = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $editData = getProductById($_GET['id']);
}

$products = getProducts();
renderHeader('Kelola Produk');
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-serif font-bold text-gray-900">Kelola Produk</h1>
        <?php if(!$editData): ?>
            <!-- Toggle Form Add -->
            <button onclick="document.getElementById('form-container').classList.toggle('hidden')" class="btn-aesthetic bg-primary text-white px-6 py-2 rounded-full shadow-lg text-sm font-medium">
                + Tambah Produk
            </button>
        <?php endif; ?>
    </div>

    <!-- Form Section (Add/Edit) -->
    <div id="form-container" class="<?= $editData ? '' : 'hidden' ?> mb-10 bg-white p-6 rounded-2xl shadow-sm border border-pink-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4"><?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?php if($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <input type="hidden" name="edit_product" value="1">
            <?php else: ?>
                <input type="hidden" name="add_product" value="1">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="price" required value="<?= $editData['price'] ?? '' ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text" name="category" required value="<?= $editData['category'] ?? '' ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2 border">
                </div>
                <div class="flex items-center pt-6">
                    <input type="checkbox" name="is_custom" id="is_custom" value="1" <?= (isset($editData['is_custom']) && $editData['is_custom']) ? 'checked' : '' ?> class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    <label for="is_custom" class="ml-2 block text-sm text-gray-900">Bisa Custom Gambar?</label>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="desc" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2 border"><?= $editData['description'] ?? '' ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar Produk</label>
                <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-primary hover:file:bg-pink-100">
                <?php if($editData): ?>
                    <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                <?php endif; ?>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <?php if($editData): ?>
                    <a href="<?= BASE_URL ?>/admin-products" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">Batal</a>
                <?php endif; ?>
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-pink-700 shadow-md transition">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-pink-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Custom</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($products as $p): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded-full object-cover" src="<?= $p['image'] ?>" alt="">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900"><?= $p['name'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900"><?= formatRupiah($p['price']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?= $p['category'] ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php if($p['is_custom']): ?>
                            <span class="text-green-500 text-lg">✓</span>
                        <?php else: ?>
                            <span class="text-gray-300">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="?route=admin-products&action=edit&id=<?= $p['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                        <a href="?route=admin-products&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600 hover:text-red-900">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderFooter(); ?>