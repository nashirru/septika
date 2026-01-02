<?php
// pages/products/products.php
renderHeader('Katalog Produk');
$products = getProducts();

// Array Label Manual
$humanLabels = [
    '✦ Sering Dipesan', 
    '★ Pilihan Admin', 
    '✂ Stok Menipis', 
    '❤ Favorit',
    '✎ Custom Nama',
    '✈ Siap Kirim'
];
?>

<!-- Shared Styles -->
<style>
    :root {
        --bg-paper: #F9F7F2;      
        --bg-card: #FFFDF9;       
        --text-dark: #2B2520;     
        --text-muted: #8C8279;    
        --accent-dusty: #DB2777; 
        --accent-soil: #A89F91;   
        --border-soft: #E5E0D6;   
        --border-strong: #5C504D; 
    }

    body {
        background-color: var(--bg-paper);
        color: var(--text-dark);
        line-height: 1.8;
    }

    .font-hand {
        font-family: 'Courier New', Courier, monospace; 
        letter-spacing: -0.05em;
        color: var(--text-muted);
    }

    /* Grid Layout Custom */
    .product-grid-layout {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 2rem;
    }
    @media (min-width: 640px) {
        .product-grid-layout {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (min-width: 1024px) {
        .product-grid-layout {
            grid-template-columns: repeat(4, 1fr);
            gap: 2.5rem;
        }
    }

    /* Button Styles */
    .btn-natural {
        background-color: var(--text-dark);
        color: #FDFBF7;
        border: 1px solid var(--text-dark);
        transition: all 0.3s ease;
        box-shadow: 3px 3px 0px 0px rgba(92, 80, 77, 0.2);
    }
    .btn-natural:hover {
        background-color: #5C504D;
        transform: translate(1px, 1px);
        box-shadow: 1px 1px 0px 0px rgba(92, 80, 77, 0.3);
    }
    
    /* Modal Animation */
    .modal-enter {
        opacity: 0;
        transform: scale(0.95);
    }
    .modal-enter-active {
        opacity: 1;
        transform: scale(1);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    .modal-leave-active {
        opacity: 0;
        transform: scale(0.95);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
</style>

<div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-end justify-between gap-6 mb-16 border-b border-[#E5E0D6] pb-8 animate-fade-in-up">
        <div class="max-w-2xl">
            <span class="text-[#DB2777] font-hand text-xs mb-2 block tracking-widest uppercase">Full Catalogue</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#2B2520] leading-tight">
                Koleksi Lengkap.
            </h2>
            <p class="mt-4 text-[#8C8279] text-lg leading-relaxed font-light">
                Setiap produk dibuat dengan cerita. Temukan yang paling pas untuk momenmu.
            </p>
        </div>
        
        <div class="hidden md:flex gap-4">
            <span class="px-4 py-2 border border-[#E5E0D6] rounded-full text-xs font-bold text-[#A89F91] bg-white cursor-not-allowed opacity-50">
                Filter: Semua
            </span>
            <span class="px-4 py-2 border border-[#E5E0D6] rounded-full text-xs font-bold text-[#A89F91] bg-white cursor-not-allowed opacity-50">
                Sort: Terbaru
            </span>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="product-grid-layout">
        <?php foreach($products as $index => $product): ?>
            <?php 
                $labelIndex = $index % count($humanLabels);
                $currentLabel = $humanLabels[$labelIndex];
                
                // [FIX ROOT CAUSE]: Encode JSON dengan aman untuk atribut HTML 'data-product'
                $safeJson = htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8');
            ?>

            <!-- Card Wrapper -->
            <div class="group relative bg-white cursor-pointer transition-all duration-500 flex flex-col hover:-translate-y-2 shadow-sm hover:shadow-md border border-transparent hover:border-[#E5E0D6]"
                 data-product="<?= $safeJson ?>"
                 onclick="handleProductClick(this)">
                
                <!-- Image Container: FIX 1:1 ASPECT RATIO -->
                <div class="relative w-full aspect-square overflow-hidden bg-[#F2EFE5] border-b border-[#E5E0D6]">
                    <img src="<?= $product['image'] ?? 'https://via.placeholder.com/300' ?>" 
                         alt="<?= $product['name'] ?>" 
                         class="w-full h-full object-cover transition-transform duration-[1.2s] ease-in-out group-hover:scale-110 filter brightness-95 contrast-[0.95] group-hover:brightness-100 group-hover:contrast-100">
                    
                    <div class="absolute inset-0 bg-[#2B2520]/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    
                    <div class="absolute top-3 left-3 flex flex-col gap-2 items-start z-10">
                        <?php if(!empty($product['is_preorder'])): ?>
                            <span class="bg-white/95 backdrop-blur text-[#2B2520] border border-[#E5E0D6] text-[10px] px-2 py-1 shadow-sm font-hand tracking-tight">
                                <i class="fas fa-clock text-[#DB2777]"></i> PO
                            </span>
                        <?php elseif($index % 3 == 0): ?>
                            <span class="bg-[#FFF0F5] text-[#DB2777] border border-[#FBCFE8] text-[10px] px-2 py-1 shadow-sm font-bold tracking-tight">
                                <?= $currentLabel ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-5 flex flex-col justify-between flex-1 relative bg-white">
                    <div>
                        <p class="text-[10px] text-[#A89F91] font-bold uppercase tracking-widest mb-1.5 font-hand"><?= $product['category'] ?? 'General' ?></p>
                        <h3 class="text-lg font-serif font-bold text-[#2B2520] leading-tight mb-1 group-hover:text-[#DB2777] transition-colors">
                            <?= $product['name'] ?>
                        </h3>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-dashed border-[#E5E0D6]">
                        <p class="text-[#433835] font-medium text-base">
                            <?= formatRupiah($product['price']) ?>
                        </p>
                        <span class="text-[#DB2777] opacity-0 group-hover:opacity-100 transition-all transform translate-x-[-10px] group-hover:translate-x-0 duration-300">
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-[#2B2520]/80 transition-opacity backdrop-blur-sm" onclick="closeProductModal()"></div>

    <div class="fixed inset-0 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            
            <!-- Modal Card -->
            <div id="modalContent" class="relative transform overflow-hidden rounded-sm bg-[#FFFDF9] text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-[#E5E0D6] modal-enter">
                
                <!-- Close Button -->
                <button onclick="closeProductModal()" class="absolute top-4 right-4 z-20 w-10 h-10 flex items-center justify-center bg-white hover:bg-[#FFF0F5] text-[#433835] transition rounded-full shadow-sm border border-[#E5E0D6]">
                    <i class="fas fa-times"></i>
                </button>

                <div class="grid grid-cols-1 md:grid-cols-2">
                    <!-- Image Section -->
                    <div class="relative h-64 md:h-auto bg-[#F2EFE5] group">
                        <img id="modalImage" src="" class="absolute inset-0 w-full h-full object-cover">
                        <div id="modalPoBadge" class="hidden absolute bottom-0 left-0 right-0 bg-[#DB2777]/90 text-white px-6 py-2 text-xs font-bold text-center tracking-widest uppercase">
                             <i class="fas fa-hourglass-half"></i> Pre-Order Item
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-8 md:p-10 flex flex-col h-full bg-[#FFFDF9] max-h-[90vh] overflow-y-auto custom-scrollbar">
                        <form id="addToCartForm" onsubmit="submitAddToCart(event)">
                            <input type="hidden" name="add_to_cart" value="1">
                            <input type="hidden" name="product_id" id="modalProductId">

                            <div class="mb-8 border-b border-dashed border-[#E5E0D6] pb-6">
                                <span id="modalCategory" class="inline-block text-[#A89F91] font-hand text-xs font-bold mb-2 tracking-widest uppercase">Category</span>
                                <h3 id="modalName" class="text-3xl md:text-4xl font-serif font-bold text-[#2B2520] mb-3 leading-none">Product Name</h3>
                                <p id="modalDisplayPrice" class="text-2xl font-bold text-[#DB2777] font-hand">Rp 0</p>
                                
                                <div class="mt-4 prose prose-sm text-[#8C8279] font-light leading-relaxed">
                                    <p id="modalDesc">Description goes here...</p>
                                </div>
                            </div>

                            <!-- Custom Fields -->
                            <div id="modalCustomWrapper" class="hidden mb-6">
                                <button type="button" onclick="toggleCustomSection()" class="w-full bg-[#F2EFE5] hover:bg-[#FFF0F5] text-[#2B2520] px-4 py-3 border border-[#E5E0D6] flex items-center justify-between transition group rounded">
                                    <span class="font-bold text-sm flex items-center gap-2 font-serif">
                                        <i class="fas fa-pen-nib text-[#DB2777]"></i> Personalisasi Pesanan?
                                    </span>
                                    <i id="btnCustomArrow" class="fas fa-chevron-down transition-transform duration-300"></i>
                                </button>
                                <div id="modalCustomInputs" class="hidden mt-2 p-4 border border-[#E5E0D6] bg-white rounded">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-[#2B2520] mb-1 font-hand">Upload Desain (Opsional)</label>
                                            <input type="file" name="custom_file" accept="image/*" class="w-full text-xs text-[#8C8279] file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-[#2B2520] file:text-white cursor-pointer hover:file:bg-[#5C504D]">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-[#2B2520] mb-1 font-hand">Catatan Khusus</label>
                                            <textarea name="custom_note" rows="2" placeholder="Tulis request nama/warna di sini..." class="w-full text-sm border-[#E5E0D6] focus:ring-[#DB2777] focus:border-[#DB2777] p-3 bg-[#F9F7F2] rounded"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Packaging Options -->
                            <div id="packagingSection" class="mb-8 space-y-3">
                                <h4 class="font-bold text-[#A89F91] text-[10px] uppercase tracking-widest mb-3">Extras & Packaging</h4>
                                
                                <div id="optionBox" class="hidden relative border border-[#E5E0D6] p-3 bg-white hover:border-[#DB2777] transition cursor-pointer rounded" onclick="toggleCheckbox('extra_box')">
                                    <div class="flex items-start gap-3">
                                        <div class="flex items-center h-5 mt-1">
                                            <input type="checkbox" id="extra_box" name="extra_box" class="h-4 w-4 text-[#2B2520] focus:ring-[#DB2777] border-gray-300 rounded cursor-pointer" onclick="event.stopPropagation()">
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex justify-between">
                                                <label for="extra_box" class="font-bold text-[#2B2520] text-sm cursor-pointer">Exclusive Box</label>
                                                <span class="text-[#DB2777] font-bold text-sm font-hand" id="labelBoxPrice">+Rp 0</span>
                                            </div>
                                            <p class="text-xs text-[#8C8279]">Kemasan kado premium agar lebih berkesan.</p>
                                        </div>
                                    </div>
                                </div>

                                <div id="optionWood" class="hidden relative border border-[#E5E0D6] p-3 bg-white hover:border-[#A89F91] transition cursor-pointer rounded" onclick="toggleCheckbox('extra_wood')">
                                    <div class="flex items-start gap-3">
                                        <div class="flex items-center h-5 mt-1">
                                            <input type="checkbox" id="extra_wood" name="extra_wood" class="h-4 w-4 text-[#2B2520] focus:ring-[#A89F91] border-gray-300 rounded cursor-pointer" onclick="event.stopPropagation()">
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex justify-between">
                                                <label for="extra_wood" class="font-bold text-[#2B2520] text-sm cursor-pointer">Packing Kayu</label>
                                                <span class="text-[#A89F91] font-bold text-sm font-hand" id="labelWoodPrice">+Rp 0</span>
                                            </div>
                                            <p class="text-xs text-[#8C8279]">Wajib untuk pengiriman luar pulau.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Bar -->
                            <div class="flex gap-4 items-end mt-auto pt-4 border-t border-[#E5E0D6] sticky bottom-0 bg-[#FFFDF9] pb-2">
                                <div class="w-24">
                                    <label class="block text-[10px] font-bold text-[#A89F91] mb-1 text-center font-hand">JUMLAH</label>
                                    <div class="relative">
                                        <button type="button" onclick="updateQty(-1)" class="absolute left-0 top-0 w-8 h-full bg-[#F2EFE5] hover:bg-[#E5E0D6] text-[#2B2520] font-bold rounded-l">-</button>
                                        <input type="number" id="inputQty" name="qty" value="1" min="1" class="w-full border-[#E5E0D6] text-center font-bold text-lg text-[#2B2520] py-2 px-8 bg-white" readonly>
                                        <button type="button" onclick="updateQty(1)" class="absolute right-0 top-0 w-8 h-full bg-[#F2EFE5] hover:bg-[#E5E0D6] text-[#2B2520] font-bold rounded-r">+</button>
                                    </div>
                                </div>
                                <button type="submit" id="btnSubmitModal" class="flex-1 btn-natural py-3 font-bold flex items-center justify-center gap-2 transition flex-col leading-tight shadow-md hover:shadow-lg rounded">
                                    <span class="text-sm uppercase tracking-wide">Masukkan Keranjang</span>
                                    <span id="btnTotalPrice" class="text-xs font-hand opacity-80 border-t border-white/20 pt-0.5 mt-0.5">Total: Rp 0</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
    
    let currentProduct = {};
    let currentQty = 1;

    function handleProductClick(element) {
        try {
            const rawData = element.getAttribute('data-product');
            if (!rawData) {
                console.error("Data product tidak ditemukan");
                return;
            }
            const product = JSON.parse(rawData);
            openProductModal(product);
        } catch (error) {
            console.error("Gagal membuka produk:", error);
            showToast("Terjadi kesalahan teknis.", 'error');
        }
    }

    function openProductModal(product) {
        currentProduct = product; 
        currentQty = 1;
        document.getElementById('modalProductId').value = product.id;
        document.getElementById('modalImage').src = product.image;
        document.getElementById('modalName').innerText = product.name;
        document.getElementById('modalCategory').innerText = product.category;
        document.getElementById('modalDisplayPrice').innerText = formatter.format(product.price);
        document.getElementById('modalDesc').innerText = product.description || 'Tidak ada deskripsi.';
        document.getElementById('inputQty').value = 1;

        const poBadge = document.getElementById('modalPoBadge');
        if(product.is_preorder == 1) {
            poBadge.classList.remove('hidden');
            if(document.getElementById('modalPoDays')) {
                document.getElementById('modalPoDays').innerText = product.po_days || 12;
            }
        } else {
            poBadge.classList.add('hidden');
        }

        const customWrapper = document.getElementById('modalCustomWrapper');
        const customInputs = document.getElementById('modalCustomInputs');
        const btnArrow = document.getElementById('btnCustomArrow');

        if(product.is_custom == 1) {
            customWrapper.classList.remove('hidden');
            customInputs.classList.add('hidden');
            if(btnArrow) btnArrow.style.transform = 'rotate(0deg)';
        } else {
            customWrapper.classList.add('hidden');
            customInputs.classList.add('hidden');
        }

        const optBox = document.getElementById('optionBox');
        const chkBox = document.getElementById('extra_box');
        if(product.has_box == 1) {
            optBox.classList.remove('hidden');
            chkBox.checked = false; 
            document.getElementById('labelBoxPrice').innerText = "+" + formatter.format(product.box_price);
        } else {
            optBox.classList.add('hidden');
            chkBox.checked = false;
        }

        const optWood = document.getElementById('optionWood');
        const chkWood = document.getElementById('extra_wood');
        if(product.has_wood_packing == 1) {
            optWood.classList.remove('hidden');
            chkWood.checked = false; 
            document.getElementById('labelWoodPrice').innerText = "+" + formatter.format(product.wood_price);
        } else {
            optWood.classList.add('hidden');
            chkWood.checked = false;
        }

        calculateTotal();

        const modal = document.getElementById('productModal');
        modal.classList.remove('hidden');
        const content = document.getElementById('modalContent');
        content.classList.remove('modal-enter');
        content.classList.add('modal-enter-active');
        document.body.style.overflow = 'hidden';
    }

    function closeProductModal() {
        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        content.classList.remove('modal-enter-active');
        content.classList.add('modal-enter'); 
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 200); 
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
        let basePrice = parseInt(currentProduct.price) || 0;
        let qty = currentQty;
        let total = basePrice * qty;

        const useBox = document.getElementById('extra_box').checked;
        if (useBox && currentProduct.has_box) {
            total += (parseInt(currentProduct.box_price) || 0) * qty;
        }

        const useWood = document.getElementById('extra_wood').checked;
        if (useWood && currentProduct.has_wood_packing) {
            let cap = parseInt(currentProduct.wood_capacity) || 10;
            if(cap < 1) cap = 1;
            let packs = Math.ceil(qty / cap);
            total += packs * (parseInt(currentProduct.wood_price) || 0);
        }

        document.getElementById('btnTotalPrice').innerText = "Total: " + formatter.format(total);
    }

    function submitAddToCart(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('btnSubmitModal');
        const originalContent = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ...';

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
                
                // [FIX]: Menggunakan showToast dari partials.php alih-alih alert
                if (typeof showToast === 'function') {
                    showToast("Berhasil masuk keranjang!", 'success');
                } else {
                    alert("Berhasil masuk keranjang!");
                }
                
                closeProductModal();
                form.reset();
            } else {
                if (typeof showToast === 'function') {
                    showToast(data.message || 'Gagal menambahkan produk', 'error');
                } else {
                    alert(data.message || 'Gagal menambahkan produk');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof showToast === 'function') {
                showToast('Terjadi kesalahan koneksi.', 'error');
            } else {
                alert('Terjadi kesalahan koneksi.');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        });
    }
</script>

<style>
    /* Smooth rotation */
    #btnCustomArrow { transition: transform 0.3s ease; }
    
    /* Input Reset */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
    
    /* Scrollbar for modal content */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #F2EFE5; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E0D6; border-radius: 3px; }
</style>

<?php renderFooter(); ?>