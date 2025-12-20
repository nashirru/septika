<?php
// admin/orders/orders.php
requireAdmin();

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $act = $_GET['action'];
    $statusMap = [
        'mark_printed' => 'printed',
        'mark_packed'  => 'packed',
        'mark_shipped' => 'shipped',
        'cancel'       => 'cancelled'
    ];
    if (isset($statusMap[$act])) {
        if (updateOrderStatus($id, $statusMap[$act])) setFlash("Status diperbarui!", "success");
        else setFlash("Gagal update.", "error");
    }
    redirect('/admin-orders');
}

renderAdminSidebar('Kelola Pesanan', 'orders'); // Layout Baru
$orders = getAllOrders();
?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Invoice</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Data Pengiriman</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($orders as $o): 
                    $statusBadge = ''; $actionBtn = '';
                    switch($o['status']) {
                        case 'pending':
                            $statusBadge = '<span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold">Belum Dibayar</span>';
                            $actionBtn = '<span class="text-xs text-gray-400 font-medium">Menunggu Pembayaran</span>';
                            break;
                        case 'paid':
                            $statusBadge = '<span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold">Belum Dicetak</span>';
                            $actionBtn = '<a href="?route=admin-orders&action=mark_printed&id='.$o['id'].'" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-500/30">Cetak & Proses</a>';
                            break;
                        case 'printed':
                            $statusBadge = '<span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-bold">Diproses</span>';
                            $actionBtn = '<a href="?route=admin-orders&action=mark_packed&id='.$o['id'].'" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-purple-700 shadow-lg shadow-purple-500/30">Kemas Barang</a>';
                            break;
                        case 'packed':
                            $statusBadge = '<span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-bold">Dikemas</span>';
                            $actionBtn = '<a href="?route=admin-orders&action=mark_shipped&id='.$o['id'].'" class="bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-green-700 shadow-lg shadow-green-500/30">Kirim Barang</a>';
                            break;
                        case 'shipped':
                            $statusBadge = '<span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">Dikirim</span>';
                            $actionBtn = '<span class="text-xs text-gray-400 font-medium">Menunggu User</span>';
                            break;
                        case 'completed':
                            $statusBadge = '<span class="bg-green-50 text-green-700 border border-green-200 px-3 py-1 rounded-full text-xs font-bold">Selesai</span>';
                            $actionBtn = '<span class="text-xs text-green-600 font-bold">✔ Completed</span>';
                            break;
                        case 'cancelled':
                            $statusBadge = '<span class="bg-red-50 text-red-700 border border-red-200 px-3 py-1 rounded-full text-xs font-bold">Batal</span>';
                            break;
                    }
                ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900"><?= $o['invoice_number'] ?></div>
                        <div class="text-xs text-gray-500">User: <?= $o['username'] ?></div>
                        <div class="text-xs text-gray-400 mt-1"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900 font-bold"><?= formatRupiah($o['total_amount']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?= $statusBadge ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs text-gray-600">
                            <span class="font-bold text-gray-800"><?= $o['shipping_name'] ?></span><br>
                            <?= $o['shipping_phone'] ?><br>
                            <span class="truncate block max-w-xs text-gray-500" title="<?= $o['shipping_address'] ?>"><?= substr($o['shipping_address'], 0, 30) ?>...</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <?= $actionBtn ?>
                        <?php if(!in_array($o['status'], ['completed', 'cancelled', 'shipped'])): ?>
                            <a href="?route=admin-orders&action=cancel&id=<?= $o['id'] ?>" onclick="return confirm('Batalkan pesanan ini?')" class="ml-2 text-red-500 hover:text-red-700 text-xs font-bold">Batal</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderAdminFooter(); ?>