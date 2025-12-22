<?php
// pages/checkout/checkout.php
requireLogin();

// Jika keranjang kosong
if (getCartCount() == 0) {
    setFlash("Keranjangmu kosong, yuk belanja dulu!", "error");
    redirect('/products');
}

$userId = $_SESSION['user']['id'];
$savedAddresses = getUserAddresses($userId);

// Logic Submit Order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingData = [];
    $orderNote = isset($_POST['order_note']) ? trim($_POST['order_note']) : '';
    
    // Skenario 1: Pakai Alamat Tersimpan
    if (isset($_POST['selected_address_id']) && $_POST['selected_address_id'] != 'new') {
        $addr = getAddressById($_POST['selected_address_id']);
        if ($addr && $addr['user_id'] == $userId) {
            // Format string alamat gabungan
            $fullAddrString = $addr['full_address'] . ", Kec. " . $addr['district'] . ", " . $addr['city'] . ", " . $addr['province'] . " " . $addr['postal_code'];
            
            // Note bawaan alamat (misal: patokan rumah)
            if($addr['note']) $fullAddrString .= " [Patokan: " . $addr['note'] . "]";
            
            $shippingData = [
                'name' => $addr['recipient_name'],
                'phone' => $addr['phone_number'],
                'address' => $fullAddrString,
                'email' => isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : 'customer@example.com' // Midtrans butuh email
            ];
        }
    } 
    // Skenario 2: Pakai Alamat Baru (Input Manual)
    else {
        // Data Mentah untuk Form
        $newData = [
            'recipient_name' => $_POST['recipient_name'],
            'phone_number' => $_POST['phone_number'],
            'province' => $_POST['province'],
            'city' => $_POST['city'],
            'postal_code' => $_POST['postal_code'],
            'district' => $_POST['district'],
            'full_address' => $_POST['full_address'],
            'note' => $_POST['note'], // Note patokan alamat baru
            'is_default' => isset($_POST['save_address']) ? 1 : 0
        ];

        // Format string untuk tabel Orders
        $fullAddrString = $newData['full_address'] . ", Kec. " . $newData['district'] . ", " . $newData['city'] . ", " . $newData['province'] . " " . $newData['postal_code'];
        if($newData['note']) $fullAddrString .= " [Patokan: " . $newData['note'] . "]";

        $shippingData = [
            'name' => $newData['recipient_name'],
            'phone' => $newData['phone_number'],
            'address' => $fullAddrString,
            'email' => 'customer@example.com'
        ];

        // Simpan ke Database jika dicentang
        if (isset($_POST['save_address'])) {
            addAddress($userId, $newData);
        }
    }
    
    // Gabungkan Catatan Pesanan (Opsional) ke dalam string alamat agar tersimpan di DB
    if (!empty($shippingData) && !empty($orderNote)) {
        $shippingData['address'] .= " [Catatan Pesanan: " . htmlspecialchars($orderNote) . "]";
    }

    // Proses Buat Order
    if (!empty($shippingData)) {
        $orderId = createOrder($userId, $shippingData);
        if ($orderId) {
            setFlash("Pesanan berhasil dibuat! Silakan lakukan pembayaran.", "success");
            // --- FIX: Redirect ke Halaman Pembayaran ---
            redirect('/pay?order_id=' . $orderId); 
        } else {
            setFlash("Gagal membuat pesanan. Silakan coba lagi.", "error");
        }
    } else {
        setFlash("Data alamat tidak valid.", "error");
    }
}

renderHeader('Checkout');
$total = getCartTotal();
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-serif font-bold text-gray-900">Checkout</h1>
        <p class="text-gray-500">Pastikan alamat pengiriman sudah benar.</p>
    </div>

    <form action="" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Kiri: Form Alamat & Opsi -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Pilihan Alamat Tersimpan -->
            <?php if(!empty($savedAddresses)): ?>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-pink-100">
                <h3 class="font-bold text-lg mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-primary"></i> Pilih Alamat Pengiriman
                </h3>
                <div class="grid gap-4">
                    <?php foreach($savedAddresses as $addr): ?>
                    <label class="relative flex cursor-pointer rounded-xl border p-4 shadow-sm hover:border-primary focus:outline-none transition-all <?= $addr['is_default'] ? 'border-primary ring-1 ring-primary bg-pink-50' : 'border-gray-200' ?>">
                        <input type="radio" name="selected_address_id" value="<?= $addr['id'] ?>" class="sr-only peer" <?= $addr['is_default'] ? 'checked' : '' ?> onclick="toggleNewAddressForm(false)">
                        <div class="flex flex-1">
                            <div class="flex flex-col">
                                <span class="block text-sm font-bold text-gray-900 mb-1">
                                    <?= $addr['recipient_name'] ?> 
                                    <?php if($addr['is_default']): ?><span class="ml-2 text-[10px] bg-primary text-white px-2 py-0.5 rounded-full">Utama</span><?php endif; ?>
                                </span>
                                <span class="block text-sm text-gray-500 mb-1"><?= $addr['phone_number'] ?></span>
                                <span class="block text-sm text-gray-500">
                                    <?= $addr['full_address'] ?>, Kec. <?= $addr['district'] ?>, <?= $addr['city'] ?>, <?= $addr['province'] ?> <?= $addr['postal_code'] ?>
                                </span>
                                <?php if($addr['note']): ?>
                                    <span class="block text-xs text-gray-400 mt-2 italic"><i class="fas fa-info-circle text-[10px]"></i> <?= $addr['note'] ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="peer-checked:block hidden absolute top-4 right-4 text-primary">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                    </label>
                    <?php endforeach; ?>

                    <!-- Opsi Input Baru -->
                    <label class="relative flex cursor-pointer rounded-xl border border-gray-200 p-4 shadow-sm hover:border-primary focus:outline-none transition-all border-dashed group">
                        <input type="radio" name="selected_address_id" value="new" class="sr-only peer" onclick="toggleNewAddressForm(true)" <?= empty($savedAddresses) ? 'checked' : '' ?>>
                        <div class="flex flex-1 items-center justify-center py-2 text-gray-500 font-medium gap-2 group-hover:text-primary transition-colors">
                            <i class="fas fa-plus-circle text-lg"></i> Gunakan Alamat Baru
                        </div>
                    </label>
                </div>
            </div>
            <?php else: ?>
                <!-- Hidden input untuk memicu logika 'new' jika tidak ada alamat -->
                <input type="hidden" name="selected_address_id" value="new">
            <?php endif; ?>

            <!-- Form Alamat Baru (Toggleable) -->
            <div id="newAddressForm" class="<?= empty($savedAddresses) ? '' : 'hidden' ?> bg-white p-6 rounded-2xl shadow-sm border border-pink-100 animate-fade-in-down">
                <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">Detail Alamat Baru</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="recipient_name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor Telepon</label>
                        <input type="text" name="phone_number" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Provinsi</label>
                        <input type="text" name="province" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kota/Kabupaten</label>
                        <input type="text" name="city" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kecamatan</label>
                        <input type="text" name="district" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode Pos</label>
                        <input type="text" name="postal_code" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alamat Lengkap (Jalan, No. Rumah, RT/RW)</label>
                        <textarea name="full_address" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Patokan / Catatan Alamat (Opsional)</label>
                        <input type="text" name="note" placeholder="Contoh: Pagar warna hitam, titip di pos satpam" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>

                    <div class="md:col-span-2 pt-2 border-t mt-2">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 w-5 h-5">
                            <span class="ml-2 text-sm text-gray-700 font-medium">Jadikan alamat favorit / utama</span>
                        </label>
                        <p class="text-xs text-gray-400 ml-7">Alamat ini akan disimpan agar bisa digunakan lagi nanti.</p>
                    </div>
                </div>
            </div>

            <!-- NEW: Catatan Pesanan -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-pink-100">
                <h3 class="font-bold text-lg mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-sticky-note text-primary"></i> Catatan Pesanan (Opsional)
                </h3>
                <div>
                    <textarea name="order_note" rows="3" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-primary focus:ring-primary text-sm p-3 border placeholder-gray-400" placeholder="Tulis pesan untuk penjual (misal: Dropship a.n. Budi, tolong dipacking kado, dll)..."></textarea>
                    <p class="text-xs text-gray-400 mt-2 italic">*Catatan ini akan disertakan dalam detail pesanan.</p>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Ringkasan -->
        <div class="lg:col-span-1">
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 sticky top-24">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Ringkasan Pesanan</h3>
                <div class="space-y-3 mb-6 max-h-60 overflow-y-auto pr-1 custom-scrollbar">
                    <?php foreach ($_SESSION['cart'] as $item): 
                        $product = getProductById($item['product_id']);
                        if(!$product) continue;
                    ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 truncate w-32" title="<?= $product['name'] ?>"><?= $item['qty'] ?>x <?= $product['name'] ?></span>
                            <span class="font-bold text-gray-800"><?= formatRupiah($product['price'] * $item['qty']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="border-t border-dashed border-gray-300 pt-4 space-y-2">
                    <div class="flex justify-between text-lg font-bold text-primary pt-2">
                        <span>Total Tagihan</span>
                        <span><?= formatRupiah($total) ?></span>
                    </div>
                </div>

                <button type="submit" class="w-full mt-6 btn-aesthetic bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-200 hover:bg-primary-hover transition flex justify-center items-center gap-2">
                    <i class="fas fa-credit-card"></i> <span>Lanjut Pembayaran</span>
                </button>
                <p class="text-xs text-center text-gray-400 mt-3">Pastikan data pengiriman sudah benar.</p>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleNewAddressForm(show) {
        const form = document.getElementById('newAddressForm');
        const inputs = form.querySelectorAll('input:not([type="checkbox"]), textarea');
        
        if (show) {
            form.classList.remove('hidden');
            // Enable inputs required attribute logic if needed, or just visual toggle
            inputs.forEach(input => input.required = true);
        } else {
            form.classList.add('hidden');
            inputs.forEach(input => input.required = false);
        }
    }
    
    // Init state check on load (if validation fails and page reloads)
    document.addEventListener('DOMContentLoaded', () => {
        const newRadio = document.querySelector('input[name="selected_address_id"][value="new"]');
        if(newRadio && newRadio.checked) {
            toggleNewAddressForm(true);
        } else if (!document.querySelector('input[name="selected_address_id"]:checked')) {
             // If nothing checked (first load, no addresses), select new
             if(newRadio) {
                 newRadio.checked = true;
                 toggleNewAddressForm(true);
             }
        }
    });
</script>

<?php renderFooter(); ?>