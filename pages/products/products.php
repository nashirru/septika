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

                    <div class="absolute top-4 right-4 flex flex-col items-end gap-1">
                        <?php if(!empty($product['is_custom'])): ?>
                            <span class="bg-white/90 backdrop-blur text-pink-600 text-[10px] font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                <i class="fas fa-paint-brush"></i> Custom
                            </span>
                        <?php endif; ?>
                        <?php if(!empty($product['has_box'])): ?>
                            <span class="bg-indigo-50/90 backdrop-blur text-indigo-600 text-[10px] font-bold px-2 py-1 rounded-full shadow-sm flex items-center gap-1">
                                <i class="fas fa-gift"></i> Box Avail.
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex-1">
                        <p class="text-xs text-pink-500 font-bold uppercase tracking-wide mb-1"><?= $product['category'] ?? 'General' ?></p>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 font-serif group-hover:text-pink-600 transition"><?= $product['name'] ?></h3>
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-gray-900 font-bold"><?= formatRupiah($product['price']) ?></p>
                            <?php if(!empty($product['is_preorder'])): ?>
                                <span class="text-[10px] text-orange-600 font-semibold bg-orange-50 px-2 py-0.5 rounded border border-orange-100 italic">Pre-Order</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Direct Add to Cart Button -->
                    <button 
                        class="w-full btn-aesthetic bg-white border-2 border-pink-100 text-pink-600 hover:bg-pink-600 hover:border-pink-600 hover:text-white transition-colors py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 group/btn">
                        <i class="fas fa-cart-plus group-hover/btn:scale-110 transition-transform"></i> 
                        <span>Lihat Detail</span>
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
                <div class="relative h-64 md:h-auto bg-gray-100 group">
                    <img id="modalImage" src="" class="absolute inset-0 w-full h-full object-cover transition duration-500">
                    
                    <!-- PO Indicator -->
                    <div id="modalPoBadge" class="hidden absolute bottom-6 left-6 bg-orange-600 text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-xl flex items-center gap-2">
                         <i class="fas fa-hourglass-half animate-pulse"></i> PRE-ORDER: <span id="modalPoDays">12</span> HARI
                    </div>
                </div>

                <!-- Content Section -->
                <div class="p-8 md:p-10 flex flex-col h-full bg-white max-h-[90vh] overflow-y-auto custom-scrollbar">
                    <form id="addToCartForm" onsubmit="submitAddToCart(event)">
                        <input type="hidden" name="add_to_cart" value="1">
                        <input type="hidden" name="product_id" id="modalProductId">

                        <div class="mb-6">
                            <span id="modalCategory" class="inline-block px-3 py-1 rounded-full bg-pink-50 text-pink-600 text-xs font-bold mb-4 border border-pink-100">Category</span>
                            <h3 id="modalName" class="text-3xl font-serif font-bold text-gray-900 mb-2">Product Name</h3>
                            <p id="modalDisplayPrice" class="text-2xl font-bold text-pink-600 mb-4">Rp 0</p>
                            
                            <div class="prose prose-sm text-gray-500 mb-4">
                                <p id="modalDesc">Description goes here...</p>
                            </div>
                        </div>

                        <!-- CUSTOM FIELDS TOGGLE (MODIFIKASI DISINI) -->
                        <div id="modalCustomWrapper" class="hidden mb-6">
                            <button type="button" onclick="toggleCustomSection()" class="w-full bg-pink-50 hover:bg-pink-100 text-pink-700 px-4 py-3 rounded-xl flex items-center justify-between transition group border border-pink-100">
                                <span class="font-bold text-sm flex items-center gap-2">
                                    <i class="fas fa-magic"></i> Ingin Tambah Personalisasi / Custom?
                                </span>
                                <i id="btnCustomArrow" class="fas fa-chevron-down transition-transform duration-300"></i>
                            </button>

                            <div id="modalCustomInputs" class="hidden mt-2 p-4 border border-pink-100 rounded-xl bg-white shadow-sm animate-fade-in">
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Upload Desain / Referensi (Opsional)</label>
                                        <input type="file" name="custom_file" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 transition cursor-pointer">
                                        <p class="text-[10px] text-gray-400 mt-1">*Format: JPG, PNG, WEBP. Maks 2MB.</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Khusus</label>
                                        <textarea name="custom_note" rows="2" placeholder="Contoh: Tolong tulis nama 'Andi & Bunga' dengan font sambung." class="w-full text-sm border-gray-200 rounded-xl focus:ring-pink-500 focus:border-pink-500 p-3 bg-gray-50 focus:bg-white transition"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PACKAGING OPTIONS SECTION -->
                        <div id="packagingSection" class="mb-6 space-y-4">
                            <h4 class="font-bold text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100 pb-2">Proteksi & Packaging</h4>
                            
                            <!-- BOX OPTION -->
                            <div id="optionBox" class="hidden relative border border-indigo-100 rounded-xl p-3 bg-indigo-50/30 hover:bg-indigo-50 transition cursor-pointer group" onclick="toggleCheckbox('extra_box')">
                                <div class="flex items-start gap-3">
                                    <div class="flex items-center h-5 mt-1">
                                        <input type="checkbox" id="extra_box" name="extra_box" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded cursor-pointer" onclick="event.stopPropagation()">
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <label for="extra_box" class="font-bold text-indigo-900 text-sm cursor-pointer">Include Exclusive Box</label>
                                            <span class="text-indigo-600 font-bold text-sm" id="labelBoxPrice">+Rp 0</span>
                                        </div>
                                        <p class="text-xs text-indigo-500/80">Box premium untuk tampilan lebih elegan.</p>
                                    </div>
                                    <!-- Thumbnail Box -->
                                    <div class="w-12 h-12 rounded-lg overflow-hidden border border-indigo-200 bg-white group-hover:scale-105 transition">
                                        <img id="imgBox" src="" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </div>

                            <!-- WOOD PACKING OPTION -->
                            <div id="optionWood" class="hidden relative border border-amber-100 rounded-xl p-3 bg-amber-50/30 hover:bg-amber-50 transition cursor-pointer group" onclick="toggleCheckbox('extra_wood')">
                                <div class="flex items-start gap-3">
                                    <div class="flex items-center h-5 mt-1">
                                        <input type="checkbox" id="extra_wood" name="extra_wood" class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300 rounded cursor-pointer" onclick="event.stopPropagation()">
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <label for="extra_wood" class="font-bold text-amber-900 text-sm cursor-pointer">Packing Kayu Aman</label>
                                            <span class="text-amber-700 font-bold text-sm" id="labelWoodPrice">+Rp 0</span>
                                        </div>
                                        <p class="text-xs text-amber-600/80">Wajib untuk luar kota. <span id="labelWoodCap" class="font-bold bg-amber-100 px-1 rounded text-[10px]">Isi 10/pack</span></p>
                                    </div>
                                    <!-- Thumbnail Wood -->
                                    <div class="w-12 h-12 rounded-lg overflow-hidden border border-amber-200 bg-white group-hover:scale-105 transition">
                                        <img id="imgWood" src="" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Bar -->
                        <div class="flex gap-4 items-end mt-auto pt-4 border-t border-gray-100 sticky bottom-0 bg-white pb-2">
                            <div class="w-24">
                                <label class="block text-xs font-bold text-gray-400 mb-1 text-center">Jumlah</label>
                                <div class="relative">
                                    <button type="button" onclick="updateQty(-1)" class="absolute left-1 top-1 w-8 h-8 bg-gray-100 rounded-lg hover:bg-gray-200 text-gray-600 font-bold">-</button>
                                    <input type="number" id="inputQty" name="qty" value="1" min="1" class="w-full border-gray-200 rounded-xl text-center font-bold text-lg focus:ring-pink-500 focus:border-pink-500 py-2 px-8" readonly>
                                    <button type="button" onclick="updateQty(1)" class="absolute right-1 top-1 w-8 h-8 bg-gray-100 rounded-lg hover:bg-gray-200 text-gray-600 font-bold">+</button>
                                </div>
                            </div>
                            <button type="submit" id="btnSubmitModal" class="flex-1 btn-aesthetic bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-black shadow-lg shadow-gray-300 flex items-center justify-center gap-2 transition flex-col leading-tight">
                                <span class="text-sm"><i class="fas fa-cart-arrow-down"></i> Masukkan Keranjang</span>
                                <span id="btnTotalPrice" class="text-xs opacity-80 font-normal">Total: Rp 0</span>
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
    
    // Global vars for calculation
    let currentProduct = {};
    let currentQty = 1;

    function openProductModal(product) {
        currentProduct = product; 
        currentQty = 1;

        // Basic Info
        document.getElementById('modalProductId').value = product.id;
        document.getElementById('modalImage').src = product.image;
        document.getElementById('modalName').innerText = product.name;
        document.getElementById('modalCategory').innerText = product.category;
        document.getElementById('modalDisplayPrice').innerText = formatter.format(product.price);
        document.getElementById('modalDesc').innerText = product.description || 'Tidak ada deskripsi.';
        document.getElementById('inputQty').value = 1;

        // PO Logic
        const poBadge = document.getElementById('modalPoBadge');
        if(product.is_preorder == 1) {
            poBadge.classList.remove('hidden');
            document.getElementById('modalPoDays').innerText = product.po_days || 12;
        } else {
            poBadge.classList.add('hidden');
        }

        // --- CUSTOM LOGIC (UPDATED) ---
        const customWrapper = document.getElementById('modalCustomWrapper');
        const customInputs = document.getElementById('modalCustomInputs');
        const btnArrow = document.getElementById('btnCustomArrow');

        if(product.is_custom == 1) {
            customWrapper.classList.remove('hidden');
            // Reset to closed state every time modal opens
            customInputs.classList.add('hidden');
            btnArrow.style.transform = 'rotate(0deg)';
        } else {
            customWrapper.classList.add('hidden');
            customInputs.classList.add('hidden');
        }

        // --- PACKAGING LOGIC ---
        
        // 1. Box
        const optBox = document.getElementById('optionBox');
        const chkBox = document.getElementById('extra_box');
        if(product.has_box == 1) {
            optBox.classList.remove('hidden');
            chkBox.checked = false; // Reset
            document.getElementById('labelBoxPrice').innerText = "+" + formatter.format(product.box_price);
            document.getElementById('imgBox').src = product.box_image || 'https://via.placeholder.com/50';
        } else {
            optBox.classList.add('hidden');
            chkBox.checked = false;
        }

        // 2. Wood
        const optWood = document.getElementById('optionWood');
        const chkWood = document.getElementById('extra_wood');
        if(product.has_wood_packing == 1) {
            optWood.classList.remove('hidden');
            chkWood.checked = false; // Reset
            document.getElementById('labelWoodPrice').innerText = "+" + formatter.format(product.wood_price);
            document.getElementById('labelWoodCap').innerText = "Isi " + (product.wood_capacity || 10) + "/pack";
            document.getElementById('imgWood').src = product.wood_image || 'https://via.placeholder.com/50';
        } else {
            optWood.classList.add('hidden');
            chkWood.checked = false;
        }

        calculateTotal();

        document.getElementById('productModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeProductModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function toggleCustomSection() {
        const inputs = document.getElementById('modalCustomInputs');
        const arrow = document.getElementById('btnCustomArrow');
        
        if (inputs.classList.contains('hidden')) {
            inputs.classList.remove('hidden');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            inputs.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function toggleCheckbox(id) {
        const el = document.getElementById(id);
        el.checked = !el.checked;
        calculateTotal();
    }

    function updateQty(change) {
        let newQty = currentQty + change;
        if(newQty < 1) newQty = 1;
        currentQty = newQty;
        document.getElementById('inputQty').value = newQty;
        calculateTotal();
    }

    function calculateTotal() {
        let basePrice = parseInt(currentProduct.price);
        let qty = currentQty;
        let total = basePrice * qty;

        // Add Box
        const useBox = document.getElementById('extra_box').checked;
        if (useBox && currentProduct.has_box) {
            total += parseInt(currentProduct.box_price) * qty;
        }

        // Add Wood
        const useWood = document.getElementById('extra_wood').checked;
        if (useWood && currentProduct.has_wood_packing) {
            let cap = parseInt(currentProduct.wood_capacity) || 10;
            if(cap < 1) cap = 1;
            let packs = Math.ceil(qty / cap);
            total += packs * parseInt(currentProduct.wood_price);
        }

        document.getElementById('btnTotalPrice').innerText = "Total: " + formatter.format(total);
    }

    function submitAddToCart(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('btnSubmitModal');
        const originalContent = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        const formData = new FormData(form);
        
        fetch('<?= BASE_URL ?>/cart-add', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                const badge = document.getElementById('cart-badge');
                if(badge) {
                    badge.innerText = data.total_items;
                    badge.classList.remove('hidden');
                }
                alert("Berhasil masuk keranjang!"); 
                closeProductModal();
                form.reset();
            } else {
                alert(data.message || 'Gagal menambahkan produk');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan koneksi.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        });
    }
</script>

<style>
    /* Smooth rotation for arrow */
    #btnCustomArrow { transition: transform 0.3s ease; }
    
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
</style>

<?php renderFooter(); ?>