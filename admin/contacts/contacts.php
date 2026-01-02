<?php
// admin/contacts/contacts.php
requireAdmin();
if (!function_exists('getAdminContacts')) require_once __DIR__ . '/../../functions/functions.php';

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    if (addAdminContact($name, $phone)) setFlash("Kontak Admin ditambahkan!");
    else setFlash("Gagal menambah kontak.", "error");
    redirect('/admin-contacts');
}

// Delete
if (isset($_GET['delete'])) {
    if (deleteAdminContact($_GET['delete'])) setFlash("Kontak dihapus.");
    else setFlash("Gagal menghapus.", "error");
    redirect('/admin-contacts');
}

$contacts = getAdminContacts();
renderAdminSidebar('Kontak Admin WA', 'contacts');
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fab fa-whatsapp text-green-500"></i> Tambah Admin
            </h3>
            <form action="" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Admin</label>
                    <input type="text" name="name" required class="w-full rounded-xl border-gray-300 p-3 bg-gray-50" placeholder="Misal: Admin Septi">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp</label>
                    <input type="text" name="phone" required class="w-full rounded-xl border-gray-300 p-3 bg-gray-50" placeholder="08123456789">
                    <p class="text-xs text-gray-400 mt-1">Otomatis diubah ke format 62.</p>
                </div>
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-xl font-bold hover:bg-green-600 transition shadow-lg shadow-green-200">
                    Tambah Kontak
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-6">List Admin Aktif</h3>
            <?php if(empty($contacts)): ?>
                <div class="text-center py-10 text-gray-400">Belum ada kontak admin.</div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($contacts as $c): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                    <i class="fab fa-whatsapp text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800"><?= htmlspecialchars($c['name']) ?></p>
                                    <p class="text-sm text-gray-500">+<?= htmlspecialchars($c['phone']) ?></p>
                                </div>
                            </div>
                            <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-400 hover:text-red-600 p-2">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php renderAdminFooter(); ?>