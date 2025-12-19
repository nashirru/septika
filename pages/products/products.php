<?php
// pages/products/products.php
renderHeader('Katalog Produk');
$products = getProducts();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-serif font-bold text-gray-900">Koleksi Pilihan</h2>
        <p class="mt-2 text-gray-500">Pilih souvenir yang sesuai dengan tema acaramu.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach($products as $product): ?>
            <!-- Product Card -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col">
                <div class="relative h-64 overflow-hidden group">
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <?php if($product['is_custom']): ?>
                        <span class="absolute top-4 right-4 bg-white/90 backdrop-blur text-primary text-xs font-bold px-2 py-1 rounded-full shadow-sm">
                            Bisa Custom
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex-1">
                        <p class="text-sm text-primary font-medium mb-1"><?= $product['category'] ?></p>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 font-serif"><?= $product['name'] ?></h3>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4"><?= $product['desc'] ?></p>
                    </div>
                    
                    <div class="mt-4 flex items-end justify-between">
                        <span class="text-xl font-bold text-gray-900"><?= formatRupiah($product['price']) ?></span>
                    </div>

                    <!-- Form Add to Cart -->
                    <form action="<?= BASE_URL ?>/upload" method="POST" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-gray-100">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        
                        <?php if($product['is_custom']): ?>
                            <div class="mb-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Custom Gambar (Opsional)</label>
                                <input type="file" name="custom_file" accept="image/*" class="block w-full text-xs text-gray-500
                                  file:mr-2 file:py-1 file:px-2
                                  file:rounded-full file:border-0
                                  file:text-xs file:font-semibold
                                  file:bg-primary-soft file:text-primary
                                  hover:file:bg-pink-200
                                " />
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Catatan</label>
                                <input type="text" name="custom_note" placeholder="Contoh: Nama 'Andi & Bunga'" class="w-full text-sm border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                        <?php endif; ?>

                        <div class="flex space-x-2">
                            <input type="number" name="qty" value="1" min="1" class="w-16 text-center border-gray-200 rounded-lg text-sm focus:ring-primary focus:border-primary">
                            <button type="submit" name="add_to_cart" class="flex-1 btn-aesthetic bg-primary text-white text-sm font-medium py-2 rounded-lg hover:bg-primary-hover shadow-lg shadow-pink-200">
                                + Keranjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php renderFooter(); ?>