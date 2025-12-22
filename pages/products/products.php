<?php
// pages/products/products.php
renderHeader('Katalog Produk');
$products = getProducts();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12 animate-fade-in-up">
        <h2 class="text-3xl font-serif font-bold text-gray-900">Koleksi Pilihan</h2>
        <p class="mt-2 text-gray-500">Temukan souvenir unik untuk melengkapi momen spesialmu.</p>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach($products as $product): ?>
            <!-- Card Wrapper -->
            <div onclick='openProductModal(<?= json_encode($product) ?>)' 
                 class="cursor-pointer bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group relative">
                
                <!-- Image -->
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= $product['image'] ?? 'https://via.placeholder.com/300' ?>" alt="<?= $product['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-300"></div>
                    
                    <!-- FITUR PO & CUSTOM LABELS -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        <?php if(!empty($product['is_preorder'])): ?>
                            <span class="bg-orange-500/90 backdrop-blur text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 border border-white/20">
                                <i class="fas fa-clock"></i> PO <?= $product['po_days'] ?? 12 ?> Hari
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if(!empty($product['is_custom'])): ?>
                        <span class="absolute top-4 right-4 bg-white/90 backdrop-blur text-primary text-[10px] font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                            <i class="fas fa-paint-brush"></i> Custom
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Content -->
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex-1">
                        <p class="text-xs text-primary font-bold uppercase tracking-wide mb-1"><?= $product['category'] ?? 'General' ?></p>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 font-serif group-hover:text-primary transition"><?= $product['name'] ?></h3>
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-gray-900 font-bold"><?= formatRupiah($product['price']) ?></p>
                            <?php if(!empty($product['is_preorder'])): ?>
                                <span class="text-[10px] text-orange-600 font-semibold bg-orange-50 px-2 py-0.5 rounded border border-orange-100 italic">Estimasi Ready</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Direct Add to Cart Button -->
                    <button 
                        onclick="quickAddToCart(event, <?= $product['id'] ?>)"
                        class="w-full btn-aesthetic bg-white border-2 border-primary-soft text-primary hover:bg-primary hover:border-primary hover:text-white transition-colors py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 group/btn">
                        <i class="fas fa-cart-plus group-hover/btn:scale-110 transition-transform"></i> 
                        <span>Tambah Keranjang</span>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity backdrop-blur-sm" onclick="closeProductModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-pink-100">
            
            <!-- Close Button -->
            <button onclick="closeProductModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-10 w-10 h-10 flex items-center justify-center bg-white/80 rounded-full hover:bg-white shadow-sm transition">
                <i class="fas fa-times"></i>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2">
                <!-- Image Section -->
                <div class="relative h-64 md:h-auto bg-gray-100">
                    <img id="modalImage" src="" class="absolute inset-0 w-full h-full object-cover">
                    <!-- PO Indicator in Modal Image -->
                    <div id="modalPoBadge" class="hidden absolute bottom-6 left-6 bg-orange-600 text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-xl flex items-center gap-2">
                         <i class="fas fa-hourglass-half animate-pulse"></i> PRE-ORDER: <span id="modalPoDays">12</span> HARI
                    </div>
                </div>

                <!-- Content Section -->
                <div class="p-8 md:p-10 flex flex-col h-full bg-white max-h-[90vh] overflow-y-auto custom-scrollbar">
                    <div class="mb-auto">
                        <span id="modalCategory" class="inline-block px-3 py-1 rounded-full bg-pink-50 text-primary text-xs font-bold mb-4 border border-pink-100">Category</span>
                        <h3 id="modalName" class="text-3xl font-serif font-bold text-gray-900 mb-2">Product Name</h3>
                        <p id="modalPrice" class="text-2xl font-bold text-primary mb-6">Rp 0</p>
                        
                        <!-- PO Alert Box -->
                        <div id="modalPoAlert" class="hidden mb-6 p-4 bg-orange-50 border-l-4 border-orange-400 rounded-r-xl flex items-start gap-3">
                            <i class="fas fa-info-circle text-orange-500 mt-1"></i>
                            <div>
                                <p class="text-xs font-bold text-orange-800 uppercase">Informasi Pre-Order</p>
                                <p class="text-xs text-orange-700">Produk ini dibuat berdasarkan pesanan dengan estimasi waktu pengerjaan <span id="modalPoDaysText" class="font-bold">12</span> hari kerja.</p>
                            </div>
                        </div>

                        <div class="prose prose-sm text-gray-500 mb-8 border-t border-b border-gray-100 py-4">
                            <h4 class="text-gray-900 font-bold mb-2 flex items-center gap-2"><i class="fas fa-info-circle text-gray-400"></i> Deskripsi</h4>
                            <p id="modalDesc">Description goes here...</p>
                        </div>
                    </div>

                    <!-- Form inside Modal -->
                    <form id="addToCartForm" onsubmit="submitAddToCart(event)" class="mt-4">
                        <input type="hidden" name="add_to_cart" value="1">
                        <input type="hidden" name="product_id" id="modalProductId">

                        <!-- Custom Fields -->
                        <div id="modalCustomFields" class="hidden space-y-4 mb-6">
                            <div class="bg-pink-50 p-5 rounded-2xl border border-pink-100">
                                <p class="text-sm font-bold text-primary uppercase tracking-wider mb-4 flex items-center gap-2">
                                    <i class="fas fa-magic"></i> Personalisasi Pesanan
                                </p>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Upload Gambar/Desain (Opsional)</label>
                                        <div class="flex items-center justify-center w-full">
                                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-pink-200 border-dashed rounded-xl cursor-pointer bg-white hover:bg-pink-50 transition">
                                                <div class="flex flex-col items-center justify-center pt-2 pb-3">
                                                    <i class="fas fa-cloud-upload-alt text-2xl text-pink-300 mb-1"></i>
                                                    <p class="text-xs text-gray-500">Klik untuk upload</p>
                                                </div>
                                                <input type="file" name="custom_file" accept="image/*" class="hidden" />
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Khusus</label>
                                        <input type="text" name="custom_note" placeholder="Contoh: Nama di souvenir 'Andi & Bunga'" class="w-full text-sm border-gray-200 rounded-xl focus:ring-primary focus:border-primary p-3">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 items-end">
                            <div class="w-24">
                                <label class="block text-xs font-medium text-gray-500 mb-1 text-center">Jumlah</label>
                                <input type="number" name="qty" value="1" min="1" class="w-full border-gray-200 rounded-xl text-center font-bold text-lg focus:ring-primary focus:border-primary p-2">
                            </div>
                            <button type="submit" id="btnSubmitModal" class="flex-1 btn-aesthetic bg-primary text-white font-bold py-3 rounded-xl hover:bg-pink-700 shadow-lg shadow-pink-200 flex items-center justify-center gap-2 transition">
                                <i class="fas fa-cart-arrow-down"></i> Masukkan Keranjang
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
        document.getElementById('modalDesc').innerText = product.description || 'Tidak ada deskripsi.';

        // Handle PO Info in Modal
        const poBadge = document.getElementById('modalPoBadge');
        const poAlert = document.getElementById('modalPoAlert');
        const poDaysValue = product.po_days || 12;

        if(product.is_preorder == 1) {
            poBadge.classList.remove('hidden');
            poAlert.classList.remove('hidden');
            document.getElementById('modalPoDays').innerText = poDaysValue;
            document.getElementById('modalPoDaysText').innerText = poDaysValue;
        } else {
            poBadge.classList.add('hidden');
            poAlert.classList.add('hidden');
        }

        const customSection = document.getElementById('modalCustomFields');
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
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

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
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        const formData = new FormData(form);
        sendCartRequest(formData, btn, originalContent, () => {
            closeProductModal();
            form.reset();
        });
    }

    // Shared Fetch Logic
    function sendCartRequest(formData, btnElement, originalContent, onSuccessCallback = null) {
        const targetUrl = '<?= BASE_URL ?>/cart-add';
        console.log("Sending request to:", targetUrl); // Debugging Log

        fetch(targetUrl, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            // Cek jika status HTTP bukan 200 OK
            if (!response.ok) {
                throw new Error(`HTTP Error! Status: ${response.status}`);
            }
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error("Invalid JSON:", text);
                    throw new Error("Respon server tidak valid: " + text.substring(0, 50) + "...");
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
            console.error('Fetch Error:', error);
            // Pesan error lebih deskriptif
            if(error.message.includes('HTTP Error')) {
                 showToast('Masalah koneksi server (' + error.message + ')', 'error');
            } else {
                 showToast('Gagal terhubung ke server. Cek console.', 'error');
            }
        })
        .finally(() => {
            btnElement.disabled = false;
            btnElement.innerHTML = originalContent;
        });
    }
</script>

<?php renderFooter(); ?>