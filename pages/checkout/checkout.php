<?php
// pages/checkout/checkout.php

// UPDATE: Hapus requireLogin() agar guest bisa masuk
// requireLogin(); 

// Jika keranjang kosong
if (getCartCount() == 0) {
    setFlash("Keranjangmu kosong, yuk belanja dulu!", "error");
    redirect('/products');
}

// Cek status login
$isLoggedIn = isset($_SESSION['user']);
$userId = $isLoggedIn ? $_SESSION['user']['id'] : null;
$savedAddresses = $isLoggedIn ? getUserAddresses($userId) : [];

// Logic Submit Order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingData = [];
    $orderNote = isset($_POST['order_note']) ? trim($_POST['order_note']) : '';
    $errors = [];

    // --- VALIDASI FORMAT EMAIL & TELEPON ---
    
    // Ambil data kontak tergantung login atau guest
    $inputEmail = isset($_POST['guest_email']) ? trim($_POST['guest_email']) : ($isLoggedIn ? ($_SESSION['user']['email'] ?? 'customer@example.com') : '');
    $inputPhone = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : ''; // Untuk alamat baru
    
    // Jika pakai alamat tersimpan, ambil phone dari alamat itu nanti
    // Tapi validasi email tetap jalan
    if (!$isLoggedIn) {
        if (empty($inputEmail)) {
            $errors[] = "Email wajib diisi.";
        } elseif (!filter_var($inputEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email tidak valid.";
        }
    }

    // Skenario 1: Pakai Alamat Tersimpan (Hanya User Login)
    if ($isLoggedIn && isset($_POST['selected_address_id']) && $_POST['selected_address_id'] != 'new') {
        $addr = getAddressById($_POST['selected_address_id']);
        if ($addr && $addr['user_id'] == $userId) {
            $fullAddrString = $addr['full_address'] . ", Kec. " . $addr['district'] . ", " . $addr['city'] . ", " . $addr['province'] . " " . $addr['postal_code'];
            if($addr['note']) $fullAddrString .= " [Patokan: " . $addr['note'] . "]";
            
            $shippingData = [
                'name' => $addr['recipient_name'],
                'phone' => $addr['phone_number'],
                'address' => $fullAddrString,
                'email' => $inputEmail 
            ];
        }
    } 
    // Skenario 2: Alamat Baru / Guest Checkout
    else {
        // Validasi Telepon untuk input manual
        $inputPhone = trim($_POST['phone_number']);
        // Regex HP Indonesia: 08xx atau 628xx, panjang 9-14 digit
        if (!preg_match('/^(\+62|62|0)8[1-9][0-9]{6,11}$/', $inputPhone)) {
             $errors[] = "Format nomor telepon tidak valid (Gunakan format 08xx atau 628xx).";
        }

        // Data Mentah
        $newData = [
            'recipient_name' => $_POST['recipient_name'],
            'phone_number' => $inputPhone,
            'province' => $_POST['province'],
            'city' => $_POST['city'],
            'postal_code' => $_POST['postal_code'],
            'district' => $_POST['district'],
            'full_address' => $_POST['full_address'],
            'note' => $_POST['note'],
            'is_default' => isset($_POST['save_address']) ? 1 : 0
        ];

        // Format string
        $fullAddrString = $newData['full_address'] . ", Kec. " . $newData['district'] . ", " . $newData['city'] . ", " . $newData['province'] . " " . $newData['postal_code'];
        if($newData['note']) $fullAddrString .= " [Patokan: " . $newData['note'] . "]";

        $shippingData = [
            'name' => $newData['recipient_name'],
            'phone' => $newData['phone_number'],
            'address' => $fullAddrString,
            'email' => $inputEmail // Email guest atau user login
        ];

        // Simpan ke DB hanya jika User Login & checkbox dicentang
        if ($isLoggedIn && isset($_POST['save_address']) && empty($errors)) {
            addAddress($userId, $newData);
        }
    }
    
    // Append Note Pesanan
    if (!empty($shippingData) && !empty($orderNote)) {
        $shippingData['address'] .= " [Catatan Pesanan: " . htmlspecialchars($orderNote) . "]";
    }

    // --- PROSES FINAL ---
    if (!empty($errors)) {
        setFlash(implode('<br>', $errors), "error");
    } elseif (!empty($shippingData)) {
        // Kirim NULL jika guest ($userId null saat guest)
        $orderId = createOrder($userId, $shippingData);
        if ($orderId) {
            setFlash("Pesanan berhasil dibuat! Silakan lakukan pembayaran.", "success");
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
        <p class="text-gray-500">
            <?php if(!$isLoggedIn): ?>
                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">MODE TAMU</span>
                Silakan isi detail pengiriman Anda. <a href="<?= BASE_URL ?>/login" class="text-primary hover:underline">Sudah punya akun? Login disini</a>
            <?php else: ?>
                Pastikan alamat pengiriman sudah benar.
            <?php endif; ?>
        </p>
    </div>

    <form action="" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Kiri: Form Alamat & Opsi -->
        <div class="lg:col-span-2 space-y-6">
            
            <?php if($isLoggedIn && !empty($savedAddresses)): ?>
            <!-- Pilihan Alamat Tersimpan (Hanya User Login) -->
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
                <!-- Hidden input untuk memicu logika 'new' jika tidak ada alamat/guest -->
                <input type="hidden" name="selected_address_id" value="new">
            <?php endif; ?>

            <!-- Form Alamat Baru / Guest Form -->
            <div id="newAddressForm" class="<?= ($isLoggedIn && !empty($savedAddresses)) ? 'hidden' : '' ?> bg-white p-6 rounded-2xl shadow-sm border border-pink-100 animate-fade-in-down">
                <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">
                    <?= $isLoggedIn ? 'Detail Alamat Baru' : 'Data Pengiriman (Guest)' ?>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- UPDATE: Kolom Email untuk Guest -->
                    <?php if(!$isLoggedIn): ?>
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email <span class="text-red-500">*</span> (Untuk bukti transaksi)</label>
                        <input type="email" name="guest_email" required placeholder="contoh@email.com" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <?php endif; ?>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                        <input type="text" name="recipient_name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor Telepon / WA <span class="text-red-500">*</span></label>
                        <input type="text" name="phone_number" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Provinsi <span class="text-red-500">*</span></label>
                        <input type="text" name="province" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kota/Kabupaten <span class="text-red-500">*</span></label>
                        <input type="text" name="city" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kecamatan <span class="text-red-500">*</span></label>
                        <input type="text" name="district" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode Pos <span class="text-red-500">*</span></label>
                        <input type="text" name="postal_code" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alamat Lengkap (Jalan, No. Rumah, RT/RW) <span class="text-red-500">*</span></label>
                        <textarea name="full_address" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Patokan / Catatan Alamat (Opsional)</label>
                        <input type="text" name="note" placeholder="Contoh: Pagar warna hitam, titip di pos satpam" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm p-2.5 border">
                    </div>

                    <!-- Pilihan Simpan Alamat hanya untuk User Login -->
                    <?php if($isLoggedIn): ?>
                    <div class="md:col-span-2 pt-2 border-t mt-2">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 w-5 h-5">
                            <span class="ml-2 text-sm text-gray-700 font-medium">Jadikan alamat favorit / utama</span>
                        </label>
                        <p class="text-xs text-gray-400 ml-7">Alamat ini akan disimpan agar bisa digunakan lagi nanti.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Catatan Pesanan -->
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
        // Select required inputs only inside the new form, excluding the checkbox
        const inputs = form.querySelectorAll('input:not([type="checkbox"]), textarea');
        
        if (show) {
            form.classList.remove('hidden');
            // Secara manual set required jika form ditampilkan
            inputs.forEach(input => {
                if(input.name !== 'note' && input.name !== 'order_note') { // Note biasanya opsional
                    input.required = true;
                }
            });
        } else {
            form.classList.add('hidden');
            inputs.forEach(input => input.required = false);
        }
    }
    
    // Init state check
    document.addEventListener('DOMContentLoaded', () => {
        const newRadio = document.querySelector('input[name="selected_address_id"][value="new"]');
        const hasSaved = <?= ($isLoggedIn && !empty($savedAddresses)) ? 'true' : 'false' ?>;
        
        if (!hasSaved) {
             // Jika tidak ada alamat tersimpan (atau guest), paksa form baru muncul
             if(newRadio) newRadio.checked = true;
             toggleNewAddressForm(true);
        } else {
            // Jika ada alamat, cek apakah user memilih 'new'
            if(newRadio && newRadio.checked) {
                toggleNewAddressForm(true);
            }
        }
    });
</script>

<?php renderFooter(); ?>