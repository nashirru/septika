<?php
// pages/products/products.php
renderHeader('Katalog Produk');
$products = getProducts();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-serif font-bold text-gray-900">Koleksi Pilihan</h2>
        <p class="mt-2 text-gray-500">Klik kartu produk untuk melihat detail lengkap.</p>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach($products as $product): ?>
            <!-- Card Wrapper (Clickable triggers Modal) -->
            <div onclick='openProductModal(<?= json_encode($product) ?>)' 
                 class="cursor-pointer bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group relative">
                
                <!-- Image -->
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= $product['image'] ?? 'https://via.placeholder.com/300' ?>" alt="<?= $product['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <?php if(!empty($product['is_custom'])): ?>
                        <span class="absolute top-4 right-4 bg-white/90 backdrop-blur text-primary text-xs font-bold px-2 py-1 rounded-full shadow-sm">
                            Custom
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Content -->
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex-1">
                        <p class="text-sm text-primary font-medium mb-1"><?= $product['category'] ?? 'General' ?></p>
                        <h3 class="text-lg font-bold text-gray-900 mb-1 font-serif"><?= $product['name'] ?></h3>
                        <p class="text-gray-500 text-sm font-bold mb-3"><?= formatRupiah($product['price']) ?></p>
                    </div>
                    
                    <!-- Direct Add to Cart Button (Stops propagation) -->
                    <button 
                        onclick="quickAddToCart(event, <?= $product['id'] ?>)"
                        class="w-full btn-aesthetic bg-primary text-white border border-transparent hover:bg-pink-700 transition-colors py-2 rounded-xl font-medium text-sm flex items-center justify-center gap-2 shadow-md shadow-pink-200">
                        <span>🛒</span> + Keranjang
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- PRODUCT MODAL (Hidden by default) -->
<div id="productModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm" onclick="closeProductModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-pink-100">
            
            <!-- Close Button -->
            <button onclick="closeProductModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-10 p-2 bg-white/50 rounded-full transition hover:bg-white hover:shadow">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2">
                <!-- Image Section -->
                <div class="relative h-64 md:h-auto bg-gray-100">
                    <img id="modalImage" src="" class="absolute inset-0 w-full h-full object-cover">
                </div>

                <!-- Content Section -->
                <div class="p-8 md:p-10 flex flex-col h-full bg-white">
                    <div class="mb-auto">
                        <span id="modalCategory" class="inline-block px-3 py-1 rounded-full bg-pink-100 text-primary text-xs font-bold mb-3">Category</span>
                        <h3 id="modalName" class="text-3xl font-serif font-bold text-gray-900 mb-2">Product Name</h3>
                        <p id="modalPrice" class="text-2xl font-bold text-primary mb-6">Rp 0</p>
                        
                        <div class="prose prose-sm text-gray-500 mb-8 max-h-40 overflow-y-auto pr-2">
                            <h4 class="text-gray-900 font-bold mb-2">Deskripsi Produk</h4>
                            <p id="modalDesc">Description goes here...</p>
                        </div>
                    </div>

                    <!-- Form inside Modal -->
                    <form id="addToCartForm" onsubmit="submitAddToCart(event)" class="mt-6 pt-6 border-t border-gray-100">
                        <input type="hidden" name="add_to_cart" value="1">
                        <input type="hidden" name="product_id" id="modalProductId">

                        <!-- Custom Fields -->
                        <div id="modalCustomFields" class="hidden space-y-4 mb-4">
                            <div class="bg-pink-50 p-4 rounded-xl space-y-3">
                                <p class="text-xs font-bold text-primary uppercase tracking-wider">✨ Personalisasi Pesanan</p>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Upload Gambar/Desain (Opsional)</label>
                                    <input type="file" name="custom_file" accept="image/*" class="block w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white file:text-primary hover:file:bg-pink-100"/>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Catatan Khusus</label>
                                    <input type="text" name="custom_note" placeholder="Contoh: Nama di souvenir 'Andi & Bunga'" class="w-full text-sm border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-24">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Jumlah</label>
                                <input type="number" name="qty" value="1" min="1" class="w-full border-gray-200 rounded-xl text-center font-bold focus:ring-primary focus:border-primary">
                            </div>
                            <button type="submit" id="btnSubmitModal" class="flex-1 btn-aesthetic bg-primary text-white font-bold py-3 rounded-xl hover:bg-primary-hover shadow-lg shadow-pink-200 flex items-center justify-center gap-2">
                                <span>🛒</span> Masukkan Keranjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });

    function openProductModal(product) {
        document.getElementById('modalProductId').value = product.id;
        document.getElementById('modalImage').src = product.image;
        document.getElementById('modalName').innerText = product.name;
        document.getElementById('modalCategory').innerText = product.category;
        document.getElementById('modalPrice').innerText = formatter.format(product.price);
        document.getElementById('modalDesc').innerText = product.description || product.desc || 'Tidak ada deskripsi.';

        const customSection = document.getElementById('modalCustomFields');
        // Handle loose comparison for boolean/int/string
        if(product.is_custom == 1) {
            customSection.classList.remove('hidden');
        } else {
            customSection.classList.add('hidden');
        }

        document.getElementById('productModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeProductModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Logic 1: Quick Add from Card
    function quickAddToCart(e, productId) {
        e.stopPropagation(); 
        
        const btn = e.currentTarget;
        const originalContent = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '⏳';

        const formData = new FormData();
        formData.append('add_to_cart', '1');
        formData.append('product_id', productId);
        formData.append('qty', '1');

        sendCartRequest(formData, btn, originalContent);
    }

    // Logic 2: Add from Modal Form
    function submitAddToCart(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('btnSubmitModal');
        const originalContent = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '⏳ Memproses...';

        const formData = new FormData(form);
        sendCartRequest(formData, btn, originalContent, () => {
            closeProductModal();
            form.reset();
        });
    }

    // Shared Fetch Logic
    function sendCartRequest(formData, btnElement, originalContent, onSuccessCallback = null) {
        // UPDATE URL: Menggunakan /cart-add
        fetch('<?= BASE_URL ?>/cart-add', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error("Invalid JSON:", text);
                    throw new Error("Respon server tidak valid.");
                }
            });
        })
        .then(data => {
            if(data.status === 'success') {
                showToast(data.message, 'success');
                const badge = document.getElementById('cart-badge');
                if(badge) {
                    badge.innerText = data.total_items;
                    badge.classList.remove('hidden');
                }
                if (onSuccessCallback) onSuccessCallback();
            } else {
                showToast(data.message || 'Gagal menambahkan produk', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal terhubung ke server: ' + error.message, 'error');
        })
        .finally(() => {
            btnElement.disabled = false;
            btnElement.innerHTML = originalContent;
        });
    }
</script>

<?php renderFooter(); ?>