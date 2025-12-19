<?php
// pages/home/home.php
renderHeader('Home');
?>

<!-- Hero Section -->
<div class="relative overflow-hidden bg-secondary">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-secondary sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl font-serif">
                        <span class="block xl:inline">Kenangan Indah</span>
                        <span class="block text-primary xl:inline">Dalam Genggaman</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Temukan koleksi souvenir aesthetic yang dikurasi khusus untuk pernikahan, ulang tahun, dan acara spesialmu. Buat tamu terkesan.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-full shadow aesthetic-shadow">
                            <a href="<?= BASE_URL ?>/products" class="btn-aesthetic w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-primary hover:bg-primary-hover md:py-4 md:text-lg md:px-10">
                                Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <!-- Hero Image -->
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full opacity-90" src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Souvenir Aesthetic">
        <div class="absolute inset-0 bg-primary mix-blend-multiply opacity-20 lg:hidden"></div>
    </div>
</div>

<!-- Features -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-base text-primary font-semibold tracking-wide uppercase">Kenapa Kami?</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 font-serif sm:text-4xl">
                Detail yang Memikat Hati
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 bg-secondary rounded-2xl text-center hover:shadow-lg transition duration-300">
                <div class="text-4xl mb-4">🎨</div>
                <h3 class="text-lg font-medium text-gray-900">Custom Design</h3>
                <p class="mt-2 text-gray-500">Upload desainmu sendiri untuk souvenir yang benar-benar personal.</p>
            </div>
            <div class="p-6 bg-secondary rounded-2xl text-center hover:shadow-lg transition duration-300">
                <div class="text-4xl mb-4">✨</div>
                <h3 class="text-lg font-medium text-gray-900">Premium Quality</h3>
                <p class="mt-2 text-gray-500">Bahan pilihan berkualitas tinggi dengan finishing yang rapi.</p>
            </div>
            <div class="p-6 bg-secondary rounded-2xl text-center hover:shadow-lg transition duration-300">
                <div class="text-4xl mb-4">🎁</div>
                <h3 class="text-lg font-medium text-gray-900">Beautiful Packaging</h3>
                <p class="mt-2 text-gray-500">Dikemas cantik siap dibagikan kepada tamu undangan.</p>
            </div>
        </div>
    </div>
</div>

<?php renderFooter(); ?>