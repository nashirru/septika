<?php
// pages/about/about.php
renderHeader('Tentang Kami');
?>

<!-- Section 1: Hero Story -->
<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            
            <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>

            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left animate-fade-in-up">
                    <span class="inline-block py-1 px-3 rounded-full bg-pink-50 text-primary text-xs font-bold tracking-widest uppercase mb-4">
                        Our Story
                    </span>
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl font-serif leading-tight">
                        Lebih Dari Sekadar <br>
                        <span class="text-primary">Wadah Minum.</span>
                    </h1>
                    <p class="mt-4 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0 leading-relaxed font-light">
                        Di <strong>Septika</strong>, kami percaya bahwa setiap benda memiliki nyawa ketika disentuh dengan ketulusan. Berawal dari keinginan sederhana untuk mengubah benda sehari-hari menjadi memori yang bisa digenggam.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-4 sm:justify-center lg:justify-start">
                        <a href="#our-journey" class="btn-aesthetic flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-primary hover:bg-pink-700 md:py-4 md:text-lg md:px-10 shadow-lg shadow-pink-200">
                            Baca Cerita Kami
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Hero Image -->
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <div class="relative h-56 w-full sm:h-72 md:h-96 lg:h-full">
            <img class="absolute inset-0 w-full h-full object-cover" src="https://images.unsplash.com/photo-1596451190630-186aff535bf2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Aesthetic Tumbler Lifestyle">
            <div class="absolute inset-0 bg-gradient-to-l from-transparent to-white/20"></div>
        </div>
    </div>
</div>

<!-- Section 2: The Philosophy (Storytelling) -->
<div id="our-journey" class="py-24 bg-pink-50 relative overflow-hidden">
    <!-- Decorative Blobs -->
    <div class="absolute top-0 left-0 -ml-20 -mt-20 w-80 h-80 rounded-full bg-white opacity-40 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 -mr-20 -mb-20 w-96 h-96 rounded-full bg-purple-100 opacity-40 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="lg:text-center mb-16">
            <h2 class="text-primary font-bold tracking-wide uppercase text-sm">Filosofi Kami</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 font-serif sm:text-4xl">
                Mengapa Harus "Aesthetic"?
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="prose prose-lg text-gray-500">
                <p class="mb-6">
                    Pernahkah Anda menerima souvenir yang akhirnya hanya tersimpan di gudang? Kami pernah. Dan itu menyedihkan.
                </p>
                <p class="mb-6">
                    Itulah mengapa <strong>Septika</strong> lahir. Kami tidak ingin hanya menjual tumbler atau souvenir massal. Kami ingin menciptakan <em>karya seni fungsional</em>. Bagi kami, "Aesthetic" bukan hanya soal visual yang cantik di Instagram, tapi soal perasaan hangat saat melihat dan menggunakannya.
                </p>
                <blockquote class="border-l-4 border-primary pl-4 italic text-gray-700 font-serif text-xl my-8">
                    "Sebuah tumbler bukan hanya tempat air, ia adalah teman di meja kerja, pendamping saat perjalanan, dan pengingat akan momen spesial."
                </blockquote>
                <p>
                    Setiap desain dikurasi dengan hati-hati. Setiap cetakan diperiksa detailnya. Kami ingin ketika tamu Anda menerimanya, mereka tersenyum dan berkata, <em>"Wah, ini cantik sekali."</em>
                </p>
            </div>
            
            <div class="relative">
                <div class="absolute inset-0 bg-primary transform rotate-3 rounded-3xl opacity-20 blur-lg"></div>
                <img src="https://images.unsplash.com/photo-1577937927133-66ef06acdf18?ixlib=rb-1.2.1&auto=format&fit=crop&w=900&q=80" alt="Crafting Process" class="relative rounded-3xl shadow-2xl transform -rotate-2 hover:rotate-0 transition duration-500 cursor-pointer">
                
                <!-- Floating Card -->
                <div class="absolute -bottom-10 -left-10 bg-white p-6 rounded-2xl shadow-xl max-w-xs border border-pink-100 hidden md:block animate-float">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-full text-green-600">
                            <i class="fas fa-leaf text-2xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">Eco-Friendly</p>
                            <p class="text-xs text-gray-500">Mengurangi sampah plastik dengan gaya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 3: The Tumbler Focus -->
<div class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image Grid -->
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1602143407151-11115cd4e69b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="rounded-2xl shadow-lg w-full h-64 object-cover transform translate-y-8">
                <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="rounded-2xl shadow-lg w-full h-64 object-cover">
            </div>

            <!-- Content -->
            <div>
                <h2 class="text-3xl font-serif font-bold text-gray-900 mb-6">Spesialis Tumbler Premium</h2>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-primary text-xl shadow-sm">
                            <i class="fas fa-temperature-high"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Tahan Panas & Dingin</h3>
                            <p class="text-gray-500 text-sm mt-1">Menggunakan teknologi Double Wall Vacuum Insulation yang menjaga suhu minuman favoritmu hingga 12 jam.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-primary text-xl shadow-sm">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">UV Print Technology</h3>
                            <p class="text-gray-500 text-sm mt-1">Hasil cetak desain yang tajam, detail, timbul, dan tidak mudah pudar. Bukan sekadar stiker.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-primary text-xl shadow-sm">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Desain Eksklusif</h3>
                            <p class="text-gray-500 text-sm mt-1">Tim desain kami siap membantu mewujudkan visual impianmu, dari minimalis hingga floral yang rumit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 4: Team / Founder Note -->
<div class="bg-gradient-to-r from-primary to-pink-600 py-16 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
        <i class="fas fa-quote-left text-4xl text-pink-300 mb-6"></i>
        <h2 class="text-2xl md:text-3xl font-serif font-medium leading-relaxed italic mb-8">
            "Kami tidak mengirimkan paket, kami mengirimkan kebahagiaan. Setiap kotak yang keluar dari studio kami telah melalui proses quality control dengan standar 'apakah saya akan bahagia jika menerima ini?'."
        </h2>
        <div class="flex items-center justify-center gap-4">
            <div class="w-16 h-16 bg-white rounded-full p-1">
                <img src="https://source.unsplash.com/random/100x100/?woman,smile" alt="Founder" class="w-full h-full rounded-full object-cover grayscale">
            </div>
            <div class="text-left">
                <p class="font-bold text-lg">Septika</p>
                <p class="text-pink-200 text-sm">Founder & Creative Director</p>
            </div>
        </div>
    </div>
</div>

<!-- Section 5: CTA -->
<div class="py-20 bg-white text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 font-serif mb-6">Siap Mengukir Kenangan?</h2>
        <p class="text-gray-500 mb-8 text-lg">Konsultasikan kebutuhan souvenir acaramu sekarang. Gratis desain preview untuk pemesanan hari ini.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?= BASE_URL ?>/products" class="btn-aesthetic bg-primary text-white px-8 py-4 rounded-full font-bold shadow-lg shadow-pink-200 hover:bg-pink-700 transition">
                <i class="fas fa-shopping-bag mr-2"></i> Lihat Katalog
            </a>
            <a href="https://wa.me/<?= getSetting('contact_phone') ?>" target="_blank" class="btn-aesthetic bg-white border-2 border-primary text-primary px-8 py-4 rounded-full font-bold hover:bg-pink-50 transition">
                <i class="fab fa-whatsapp mr-2"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</div>

<?php renderFooter(); ?>