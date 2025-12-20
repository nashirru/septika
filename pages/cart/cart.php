<?php
// pages/cart/cart.php

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    removeFromCart($_GET['id']);
    setFlash("Item dihapus dari keranjang.", "success");
    redirect('/cart');
}

renderHeader('Keranjang Belanja');

$cartItems = $_SESSION['cart'] ?? [];
$total = getCartTotal();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-serif font-bold text-gray-900 mb-8 flex items-center gap-3">
        <i class="fas fa-shopping-cart text-primary"></i> Keranjang Belanja
    </h1>

    <?php if(empty($cartItems)): ?>
        <div class="text-center py-20 bg-white rounded-2xl border-2 border-dashed border-gray-200">
            <div class="text-6xl text-gray-300 mb-6">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <p class="text-gray-500 mb-6 font-medium">Keranjangmu masih kosong nih.</p>
            <a href="<?= BASE_URL ?>/products" class="btn-aesthetic inline-block bg-primary text-white px-8 py-3 rounded-full font-bold shadow-lg shadow-pink-200 hover:bg-pink-700">
                <i class="fas fa-plus mr-2"></i> Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- List Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php foreach($cartItems as $cartId => $item): 
                    $product = getProductById($item['product_id']);
                    if(!$product) continue;
                    $subtotal = $product['price'] * $item['qty'];
                ?>
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 items-start hover:shadow-md transition">
                        <!-- Image -->
                        <div class="w-24 h-24 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100 relative">
                            <img src="<?= $product['image'] ?>" class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-1">
                            <h3 class="font-serif font-bold text-gray-900 text-lg"><?= $product['name'] ?></h3>
                            <p class="text-primary font-bold"><?= formatRupiah($product['price']) ?></p>
                            
                            <?php if($item['custom_note'] || $item['custom_image']): ?>
                                <div class="mt-2 bg-pink-50 p-3 rounded-lg text-xs text-gray-600 border border-pink-100">
                                    <?php if($item['custom_note']): ?>
                                        <p class="flex items-start gap-2 mb-1">
                                            <i class="fas fa-sticky-note text-pink-400 mt-0.5"></i> 
                                            <span><?= $item['custom_note'] ?></span>
                                        </p>
                                    <?php endif; ?>
                                    <?php if($item['custom_image']): ?>
                                        <p class="flex items-center gap-2">
                                            <i class="fas fa-image text-pink-400"></i>
                                            <span class="truncate max-w-[150px] font-medium"><?= $item['custom_image'] ?></span>
                                            <span class="text-[10px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded font-bold">Uploaded</span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col items-end justify-between h-24">
                            <a href="<?= BASE_URL ?>/cart?action=remove&id=<?= $cartId ?>" class="text-gray-400 hover:text-red-500 transition" onclick="return confirm('Hapus item ini?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 mb-1">Qty: <?= $item['qty'] ?></p>
                                <p class="font-bold text-gray-900"><?= formatRupiah($subtotal) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-pink-100 sticky top-24">
                    <h3 class="font-serif font-bold text-xl mb-4 text-gray-900 flex items-center gap-2">
                        <i class="fas fa-receipt text-gray-400"></i> Ringkasan
                    </h3>
                    <div class="flex justify-between mb-2 text-gray-600 text-sm">
                        <span>Total Item</span>
                        <span><?= getCartCount() ?> pcs</span>
                    </div>
                    <div class="border-t border-dashed border-gray-200 my-4"></div>
                    <div class="flex justify-between mb-6 text-xl font-bold text-primary">
                        <span>Total</span>
                        <span><?= formatRupiah($total) ?></span>
                    </div>
                    
                    <a href="<?= BASE_URL ?>/checkout" class="btn-aesthetic block w-full bg-primary text-white text-center py-3 rounded-xl font-bold shadow-lg shadow-pink-200 hover:bg-pink-700 transition flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i> Checkout Sekarang
                    </a>
                    <p class="text-xs text-center text-gray-400 mt-4 flex items-center justify-center gap-1">
                        <i class="fas fa-lock text-green-500"></i> Pembayaran aman & terpercaya
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>