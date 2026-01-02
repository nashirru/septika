<?php
// pages/about/about.php
// Full Script Update - Dynamic Image & Smart Admin Routing
// Programmer Note: Script ini menangani rendering halaman About Us secara dinamis
// mengambil data dari tabel 'settings' yang dikelola via Admin Panel.

renderHeader('Tentang Kami');

// --- 1. FETCH DYNAMIC CONTENT & IMAGES ---
// Mengambil data dari database dengan fallback value jika data belum diisi admin.
// Ini mencegah error visual jika settings masih kosong.

// Text Content
$aboutTitle   = getSetting('about_title') ?: 'Lebih Dari Sekadar<br>Wadah Minum.';
$aboutDesc    = getSetting('about_desc') ?: 'Di Septika, kami percaya bahwa setiap benda memiliki nyawa ketika disentuh dengan ketulusan. Berawal dari keinginan sederhana untuk mengubah benda sehari-hari menjadi memori yang bisa digenggam.';
$aboutStory   = getSetting('about_story') ?: 'Pernahkah Anda menerima souvenir yang akhirnya hanya tersimpan di gudang? Kami pernah. Dan itu menyedihkan.<br><br>Itulah mengapa <strong>Septika</strong> lahir. Kami tidak ingin hanya menjual barang massal. Kami ingin menciptakan <em>karya seni fungsional</em>.';
$founderQuote = getSetting('about_quote') ?: 'Kami tidak mengirimkan paket, kami mengirimkan kebahagiaan.';
$founderName  = getSetting('about_founder') ?: 'Septika';

// Image Content (URL dari Database)
// Default menggunakan Unsplash jika database kosong
$img1         = getSetting('about_img_1') ?: 'https://images.unsplash.com/photo-1596451190630-186aff535bf2?w=500&q=80';
$img2         = getSetting('about_img_2') ?: 'https://images.unsplash.com/photo-1602143407151-11115cd4e69b?w=500&q=80';
$gallery1     = getSetting('about_gallery_1') ?: 'https://images.unsplash.com/photo-1577937927133-66ef06acdf18?w=400&q=80';
$gallery2     = getSetting('about_gallery_2') ?: 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?w=400&q=80';
$founderImg   = getSetting('about_founder_img') ?: 'https://source.unsplash.com/random/100x100/?woman,portrait';

// Admin Contact Data (Untuk Routing JS)
$admin1Name   = getSetting('admin_1_name') ?: 'Admin Sales';
$admin1Phone  = getSetting('admin_1_phone') ?: '';
$admin2Name   = getSetting('admin_2_name') ?: 'Admin Support';
$admin2Phone  = getSetting('admin_2_phone') ?: '';

// Encode ke JSON agar bisa dibaca JavaScript untuk Modal Selector
$adminData = json_encode([
    'admin1' => ['name' => $admin1Name, 'phone' => $admin1Phone],
    'admin2' => ['name' => $admin2Name, 'phone' => $admin2Phone]
]);

?>

<!-- Style Override (Konsisten dengan tema Earth Tone / Pink) -->
<style>
    :root {
        --bg-paper: #F9F7F2;      
        --text-dark: #433835;     
        --text-muted: #8C8279;    
        --accent-dusty: #D4808D;  
        --accent-soil: #A89F91;   
        --border-soft: #E5E0D6;   
    }

    body {
        background-color: var(--bg-paper);
        color: var(--text-dark);
        line-height: 1.9; /* Sangat longgar untuk kenyamanan baca */
    }

    .font-hand {
        font-family: 'Courier New', Courier, monospace; 
        letter-spacing: -0.05em;
        color: var(--text-muted);
    }

    /* Efek Kertas/Foto */
    .paper-photo {
        background: #FFFDF9;
        padding: 12px;
        padding-bottom: 40px;
        box-shadow: 0 4px 15px rgba(67, 56, 53, 0.08);
        border: 1px solid var(--border-soft);
        transition: transform 0.5s ease;
    }
    .paper-photo:hover {
        transform: scale(1.02) rotate(0deg) !important;
        z-index: 10;
    }

    /* Efek Selotip (Tape) */
    .tape-strip {
        position: absolute;
        width: 100px;
        height: 30px;
        background-color: rgba(255, 255, 255, 0.4);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        backdrop-filter: blur(2px);
        transform: rotate(-5deg);
        z-index: 20;
        border-left: 1px dashed rgba(0,0,0,0.1);
        border-right: 1px dashed rgba(0,0,0,0.1);
    }
    
    /* Tombol Sapa Admin Custom */
    .btn-contact {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 32px;
        border: 1px solid #433835;
        color: #433835;
        border-radius: 4px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-contact:hover {
        background-color: #E5E0D6;
        transform: translateY(-2px);
    }
</style>

<!-- SECTION 1: INTRO (Overlap Layout - Dynamic Images) -->
<div class="relative overflow-hidden py-24 lg:py-32">
    <!-- Abstract BG -->
    <div class="absolute top-0 right-0 w-3/4 h-full bg-[#F5F2EA] rounded-l-[100px] -z-10 transform translate-x-20"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Text (Left) -->
            <div class="order-2 lg:order-1 relative">
                <span class="font-hand text-xs font-bold tracking-widest text-[#D4808D] mb-4 block">/// CHAPTER 01</span>
                
                <h1 class="text-5xl lg:text-7xl font-serif font-bold text-[#433835] leading-[1.1] mb-8">
                    <?= $aboutTitle ?>
                </h1>
                
                <div class="prose prose-lg text-[#8C8279] font-light border-l-2 border-[#D4808D] pl-6">
                    <p><?= $aboutDesc ?></p>
                </div>

                <!-- Signature / Small Note -->
                <div class="mt-12 flex items-center gap-4">
                    <div class="h-px w-12 bg-[#433835]"></div>
                    <p class="font-hand text-sm italic">Ditulis dengan cinta, <?= date('Y') ?>.</p>
                </div>
            </div>

            <!-- Image (Right) - Scrapbook Style - Dynamic Sources -->
            <div class="order-1 lg:order-2 relative h-[500px] w-full flex items-center justify-center">
                <!-- Foto 1 (Miring Kiri) - Dynamic -->
                <div class="absolute top-0 left-4 w-64 paper-photo transform -rotate-6 z-10">
                    <div class="tape-strip -top-4 left-1/2 -translate-x-1/2"></div>
                    <img src="<?= $img1 ?>" class="w-full aspect-[3/4] object-cover grayscale-[20%] sepia-[10%]">
                    <p class="font-hand text-[10px] text-center mt-3 text-[#A89F91]">fig 1. studio corner</p>
                </div>

                <!-- Foto 2 (Miring Kanan - Overlap) - Dynamic -->
                <div class="absolute bottom-0 right-4 w-60 paper-photo transform rotate-3 z-20 bg-white">
                    <div class="tape-strip -top-3 left-10 rotate-12"></div>
                    <img src="<?= $img2 ?>" class="w-full aspect-square object-cover grayscale-[10%]">
                    <p class="font-hand text-[10px] text-center mt-3 text-[#A89F91]">fig 2. detail matters</p>
                </div>
                
                <!-- Decorative Circle -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 border border-[#E5E0D6] rounded-full -z-10 animate-spin-slow" style="animation-duration: 30s;"></div>
            </div>

        </div>
    </div>
</div>

<!-- SECTION 2: THE STORY (Text Heavy but Readable) -->
<div class="py-24 bg-[#FFFDF9] border-t border-b border-[#E5E0D6] relative">
    <div class="max-w-4xl mx-auto px-6 text-center lg:text-left">
        <div class="flex flex-col lg:flex-row gap-12 items-start">
            
            <div class="lg:w-1/3 sticky top-24">
                <h2 class="text-4xl font-serif text-[#433835] mb-2">Sebuah Cerita.</h2>
                <p class="font-hand text-xs text-[#A89F91]">Tentang bagaimana kami memulai.</p>
                <div class="mt-8 hidden lg:block">
                    <i class="fas fa-asterisk text-4xl text-[#E5E0D6] animate-spin-slow"></i>
                </div>
            </div>

            <div class="lg:w-2/3">
                <div class="space-y-6 text-[#5C504D] text-lg font-light leading-loose">
                    <?= $aboutStory ?>
                </div>
                
                <!-- Polaroid Gallery Inline - Dynamic Sources -->
                <div class="mt-12 grid grid-cols-2 gap-4">
                    <div class="bg-[#F2EFE5] p-2 rotate-2 shadow-sm transform transition hover:scale-105 duration-300">
                        <img src="<?= $gallery1 ?>" class="w-full h-32 object-cover">
                    </div>
                    <div class="bg-[#F2EFE5] p-2 -rotate-1 shadow-sm mt-8 transform transition hover:scale-105 duration-300">
                        <img src="<?= $gallery2 ?>" class="w-full h-32 object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SECTION 3: VALUES (Sticky Notes Style) -->
<div class="py-24 bg-[#F9F7F2]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-serif text-[#433835]">Janji Kecil Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Note 1 -->
            <div class="bg-[#FFFDF9] p-8 shadow-[4px_4px_0px_0px_rgba(229,224,214,1)] border border-[#E5E0D6] hover:-translate-y-1 transition duration-300">
                <div class="w-10 h-10 bg-[#F2EFE5] rounded-full flex items-center justify-center text-[#D4808D] mb-6">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="font-serif text-xl text-[#433835] mb-3">Ketulusan</h3>
                <p class="text-sm text-[#8C8279] font-hand">Kami tidak membuat asal jadi. Setiap pesanan dikerjakan seolah untuk diri kami sendiri.</p>
            </div>

            <!-- Note 2 -->
            <div class="bg-[#FFFDF9] p-8 shadow-[4px_4px_0px_0px_rgba(212,128,141,0.2)] border border-[#E5E0D6] hover:-translate-y-1 transition duration-300 md:mt-8">
                <div class="w-10 h-10 bg-[#F2EFE5] rounded-full flex items-center justify-center text-[#A89F91] mb-6">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="font-serif text-xl text-[#433835] mb-3">Kualitas</h3>
                <p class="text-sm text-[#8C8279] font-hand">Bukan sekadar cetak. Kami memastikan detail tajam, warna pas, dan material awet.</p>
            </div>

            <!-- Note 3 -->
            <div class="bg-[#FFFDF9] p-8 shadow-[4px_4px_0px_0px_rgba(229,224,214,1)] border border-[#E5E0D6] hover:-translate-y-1 transition duration-300">
                <div class="w-10 h-10 bg-[#F2EFE5] rounded-full flex items-center justify-center text-[#D4808D] mb-6">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="font-serif text-xl text-[#433835] mb-3">Tepat Waktu</h3>
                <p class="text-sm text-[#8C8279] font-hand">Kami menghargai momen spesialmu. Keterlambatan bukan opsi bagi kami.</p>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 4: FOUNDER LETTER (Personal Touch) -->
<div class="py-24 bg-[#433835] text-[#F9F7F2] relative overflow-hidden">
    <!-- Texture overlay -->
    <div class="absolute inset-0 opacity-5" style="background-image: url('https://www.transparenttextures.com/patterns/stardust.png');"></div>
    
    <div class="max-w-3xl mx-auto px-6 relative z-10 text-center">
        <i class="fas fa-quote-left text-4xl text-[#A89F91] mb-8 opacity-50"></i>
        
        <h3 class="text-2xl md:text-3xl font-serif leading-relaxed italic font-light mb-10 text-[#F2EFE5]">
            "<?= $founderQuote ?>"
        </h3>

        <div class="flex flex-col items-center gap-4">
            <!-- Dynamic Founder Image -->
            <div class="w-16 h-16 rounded-full border-2 border-[#A89F91] p-1">
                <img src="<?= $founderImg ?>" class="w-full h-full rounded-full object-cover grayscale">
            </div>
            <div>
                <p class="font-hand font-bold text-lg tracking-widest uppercase"><?= $founderName ?></p>
                <p class="text-xs text-[#A89F91]">Founder & Creative</p>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 5: CTA (Updated Logic) -->
<div class="py-20 text-center bg-[#F9F7F2]">
    <p class="font-hand text-[#8C8279] text-xs mb-4">SUDAH KENAL KAMI?</p>
    <h2 class="text-3xl font-serif text-[#433835] mb-8">Sekarang giliran kami mengenalmu.</h2>
    <div class="flex justify-center gap-4">
        <a href="<?= BASE_URL ?>/products" class="px-8 py-3 bg-[#433835] text-[#F9F7F2] rounded hover:bg-[#5C504D] transition shadow-md">
            Lihat Katalog
        </a>
        
        <!-- NEW SAPA ADMIN BUTTON: Font Awesome Only, No Emoji, with JS Action -->
        <button onclick="contactAdminModal()" class="btn-contact">
            <i class="fab fa-whatsapp text-xl"></i>
            <span>Hubungi Admin</span>
        </button>
    </div>
</div>

<!-- SCRIPT: Admin Contact Routing Logic -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Load Admin Data dari PHP
    const adminData = <?= $adminData ?>;

    function contactAdminModal() {
        // Cek jika nomor admin belum disetting
        if(!adminData.admin1.phone && !adminData.admin2.phone) {
            Swal.fire({
                icon: 'info',
                title: 'Maaf',
                text: 'Kontak admin belum tersedia saat ini.',
                confirmButtonColor: '#433835'
            });
            return;
        }

        // Jika hanya ada 1 admin, langsung redirect
        if(adminData.admin1.phone && !adminData.admin2.phone) {
            window.open(`https://wa.me/${adminData.admin1.phone}`, '_blank');
            return;
        }

        // Jika ada 2 admin, munculkan pilihan
        Swal.fire({
            title: 'Sapa Admin Septika',
            html: `
                <p class="text-sm text-gray-500 mb-6">Pilih admin yang ingin kamu hubungi:</p>
                <div class="grid grid-cols-1 gap-3">
                    <a href="https://wa.me/${adminData.admin1.phone}" target="_blank" class="flex items-center gap-4 p-4 border rounded-lg hover:bg-green-50 hover:border-green-200 transition group text-left">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 group-hover:scale-110 transition">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-800">${adminData.admin1.name}</div>
                            <div class="text-xs text-gray-500">Tanya Produk & Pemesanan</div>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </a>

                    <a href="https://wa.me/${adminData.admin2.phone}" target="_blank" class="flex items-center gap-4 p-4 border rounded-lg hover:bg-blue-50 hover:border-blue-200 transition group text-left">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 group-hover:scale-110 transition">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-800">${adminData.admin2.name}</div>
                            <div class="text-xs text-gray-500">Komplain & Bantuan</div>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </a>
                </div>
            `,
            showConfirmButton: false,
            showCloseButton: true,
            background: '#fff',
            customClass: {
                popup: 'rounded-xl shadow-xl'
            }
        });
    }
</script>

<?php renderFooter(); ?>