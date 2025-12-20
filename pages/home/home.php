<?php
// pages/home/home.php
renderHeader('Home');
?>

<!-- Hero Section Modern -->
<div class="relative overflow-hidden bg-gradient-to-br from-white via-pink-50 to-pink-100 min-h-[90vh] flex items-center">
    <!-- Blob Decoration -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-pink-200 opacity-20 filter blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-purple-200 opacity-20 filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Text Content -->
            <div class="text-center lg:text-left order-2 lg:order-1 animate-fade-in-up">
                <span class="inline-block py-1 px-3 rounded-full bg-white border border-pink-200 text-primary text-xs font-bold tracking-widest uppercase mb-6 shadow-sm">
                    Premium Souvenir
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-gray-900 leading-tight mb-6">
                    Abadikan Momen <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-purple-600">Penuh Makna.</span>
                </h1>
                <p class="mt-4 text-lg text-gray-600 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0">
                    Koleksi souvenir eksklusif dengan sentuhan estetika modern. Sempurna untuk pernikahan, ulang tahun, dan perayaan spesialmu.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="<?= BASE_URL ?>/products" class="btn-aesthetic inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-bold rounded-full text-white bg-primary hover:bg-pink-700 md:text-lg shadow-lg shadow-pink-300/50 gap-2">
                        <span>Belanja Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?= BASE_URL ?>/about" class="inline-flex items-center justify-center px-8 py-4 border-2 border-primary-soft text-base font-bold rounded-full text-primary hover:bg-white hover:border-primary transition md:text-lg gap-2">
                        <span>Tentang Kami</span>
                        <i class="fas fa-play-circle"></i>
                    </a>
                </div>

                <!-- Stats -->
                <div class="mt-12 flex items-center justify-center lg:justify-start gap-8 text-gray-500 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i> Kualitas Premium
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shipping-fast text-blue-500"></i> Pengiriman Cepat
                    </div>
                </div>
            </div>

            <!-- Image Content -->
            <div class="relative order-1 lg:order-2 flex justify-center lg:justify-end animate-float">
                <div class="relative w-full max-w-lg">
                    <!-- Main Image with Frame -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-pink-400 to-purple-400 rounded-[2rem] transform rotate-6 scale-105 opacity-20 blur-lg"></div>
                    <img class="relative rounded-[2rem] shadow-2xl w-full object-cover h-[500px] border-4 border-white" 
                         src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" 
                         alt="Aesthetic Gift">
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-pink-50 flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                        <div class="bg-pink-100 p-3 rounded-full text-primary">
                            <i class="fas fa-heart text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase">Customer Favorite</p>
                            <p class="text-gray-900 font-bold">Best Seller 2024</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-2">Kenapa Memilih Kami?</h2>
            <p class="text-3xl md:text-4xl font-serif font-bold text-gray-900">
                Detail yang Memikat Hati
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Feature 1 -->
            <div class="group p-8 bg-pink-50/50 rounded-3xl border border-pink-100 hover:bg-white hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 mx-auto bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl text-primary mb-6 group-hover:scale-110 transition duration-300">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Custom Design</h3>
                <p class="text-gray-500 leading-relaxed">Ekspresikan gayamu. Upload desain sendiri atau konsultasikan dengan tim kreatif kami.</p>
            </div>

            <!-- Feature 2 -->
            <div class="group p-8 bg-pink-50/50 rounded-3xl border border-pink-100 hover:bg-white hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 mx-auto bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl text-purple-500 mb-6 group-hover:scale-110 transition duration-300">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Premium Quality</h3>
                <p class="text-gray-500 leading-relaxed">Kami hanya menggunakan bahan terbaik untuk memastikan souvenirmu tahan lama.</p>
            </div>

            <!-- Feature 3 -->
            <div class="group p-8 bg-pink-50/50 rounded-3xl border border-pink-100 hover:bg-white hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 mx-auto bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl text-pink-500 mb-6 group-hover:scale-110 transition duration-300">
                    <i class="fas fa-gift"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Beautiful Packaging</h3>
                <p class="text-gray-500 leading-relaxed">Dikemas dengan rapi dan cantik, siap untuk langsung dibagikan ke tamu undangan.</p>
            </div>
        </div>
    </div>
</div>

<?php renderFooter(); ?>