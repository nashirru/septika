<?php
// pages/home/home.php
// Brand Identity: Pink-Accented Boutique Studio
// Design Philosophy: Human-First, Editorial, Intentionally Imperfect

renderHeader('Studio');

// =================================================================================
// DATA LOGIC (DATABASE INTEGRATION)
// =================================================================================

// 1. Hero Slides (Ambil dari DB, jika kosong pakai array kosong)
$heroSlides = function_exists('getHeroSlides') ? getHeroSlides() : [];

// 2. Featured Products (Hanya yang is_active=1 dan is_featured=1)
$featuredProducts = function_exists('getFeaturedProducts') ? getFeaturedProducts(8) : [];

// 3. Testimonials
$testimonials = function_exists('getTestimonials') ? getTestimonials() : [];

// 4. Custom Showcase (Ambil dari DB, jika kosong pakai Default/Mock agar tidak rusak)
$customShowcase = function_exists('getCustomShowcase') ? getCustomShowcase() : [];

// Fallback jika Custom Showcase di DB kosong (agar tampilan awal tetap bagus)
if (empty($customShowcase)) {
    $customShowcase = [
        [
            'title' => 'Wedding Essentials',
            'image' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=2070&auto=format&fit=crop',
            'description' => 'Momen sakral, detail sempurna.',
            'link' => 'products?category=wedding' // Disesuaikan ke search/category
        ],
        [
            'title' => 'Corporate Gifting',
            'image' => 'https://images.unsplash.com/photo-1629196914375-f7e48f477b6d?q=80&w=2053&auto=format&fit=crop',
            'description' => 'Kesan profesional yang personal.',
            'link' => 'products?category=corporate'
        ]
    ];
}

// Settings dari Database (jika ada tabel settings)
$heroTitle = getSetting('hero_title') ?: 'Made by Hand,<br>Loved by Heart.';
$heroSubtitle = getSetting('hero_subtitle') ?: 'Kami tidak menjual produk massal. Kami menjual momen yang bisa digenggam.';
$heroBtnText = getSetting('hero_btn_text') ?: 'Explore Collection';
$heroBtnLink = getSetting('hero_btn_link') ?: 'products';
$contactPhone = getSetting('contact_phone') ?: '6281234567890'; // Default phone

$humanLabels = ['Most Loved', 'Limited Batch', 'New Arrival', 'Custom Ready', 'Repeat Order'];
?>

<!-- Typefaces: Editorial Mix -->
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,700;1,300&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* ====================================
   BRAND COLOR SYSTEM
   Pink is emotional punctuation, not paint
   ==================================== */
:root {
    /* Neutrals: The Canvas (90% of the page) */
    --cream: #FBF9F6;
    --paper: #F5F2ED;
    --ink: #2B2520;
    --charcoal: #4A423D;
    --ash: #9B8F85;
    
    /* Pink: The Accent (10% — used strategically) */
    --pink-soft: #F7DDE3;      /* Backgrounds, subtle touches */
    --pink-main: #E8A5B8;      /* Primary accent */
    --pink-vivid: #D97691;     /* Hover states, CTAs */
    --pink-deep: #C25571;      /* Active states */
    
    /* Borders */
    --line-faint: #E8E3DB;
    --line-medium: #D4CEC3;
}

* { box-sizing: border-box; }

body {
    background: var(--cream);
    color: var(--ink);
    font-family: 'Inter', sans-serif;
    font-weight: 300;
    line-height: 1.7;
}

/* Typography System */
.font-display {
    font-family: 'Fraunces', serif;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.font-display-light {
    font-family: 'Fraunces', serif;
    font-weight: 300;
    font-style: italic;
}

.font-body { font-family: 'Inter', sans-serif; }

.font-label {
    font-family: 'Inter', sans-serif;
    font-size: 10px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    font-weight: 600;
}

/* Pink Application Rules */
.accent-pink { color: var(--pink-main); }
.bg-pink-soft { background: var(--pink-soft); }
.border-pink { border-color: var(--pink-main); }

/* Button System: Minimal, Human */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 32px;
    background: var(--ink);
    color: var(--cream);
    font-size: 13px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 600;
    border: none;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    cursor: pointer;
}

.btn-primary::after {
    content: '';
    position: absolute;
    bottom: -4px;
    right: -4px;
    width: 100%;
    height: 100%;
    background: var(--pink-soft);
    z-index: -1;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translate(2px, 2px);
    background: var(--pink-deep);
}

.btn-primary:hover::after {
    bottom: -2px;
    right: -2px;
}

.btn-text {
    color: var(--charcoal);
    font-size: 14px;
    font-weight: 400;
    border-bottom: 1px solid transparent;
    padding-bottom: 2px;
    transition: border-color 0.3s ease;
}

.btn-text:hover {
    color: var(--pink-vivid);
    border-bottom-color: var(--pink-vivid);
}

/* Image Treatment: Human Imperfection */
.img-editorial {
    filter: contrast(0.95) saturate(0.9);
    transition: filter 0.6s ease;
}

.img-editorial:hover {
    filter: contrast(1) saturate(1);
}

/* Layout Rhythm: Asymmetric by Design */
.offset-left { transform: translateX(-8%); }
.offset-right { transform: translateX(8%); }
.rotate-slight { transform: rotate(-1.5deg); }

/* =========================================
   HERO PHOTO FRAME STYLE (UPDATED)
   Looks like a printed photo on a table
   ========================================= */
.hero-frame {
    position: relative;
    aspect-ratio: 1/1;
    background: #ffffff; /* Kertas Foto Putih */
    padding: 12px 12px 45px 12px; 
    box-shadow: 
        0 1px 2px rgba(0,0,0,0.05), /* Contact shadow */
        0 10px 15px -3px rgba(0,0,0,0.1), /* Lift shadow */
        0 4px 6px -2px rgba(0,0,0,0.05); /* Soft diffusion */
        
    transform: rotate(-2.5deg) scale(0.98);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1); 
    z-index: 10;
    width: 100%;
}

@media (min-width: 1024px) {
    .hero-frame {
        max-width: 500px;
        margin-left: auto;
        margin-right: 20px;
    }
}

.hero-frame:hover {
    transform: rotate(0deg) scale(1);
    box-shadow: 
        0 20px 25px -5px rgba(0,0,0,0.1), 
        0 10px 10px -5px rgba(0,0,0,0.04);
    z-index: 20;
}

.hero-frame::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 40%);
    pointer-events: none;
    opacity: 0.6;
}

.hero-image-stack {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background: var(--paper);
}

.hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-img.active { opacity: 1; }

.hero-nav {
    display: flex;
    gap: 8px;
    position: absolute;
    bottom: 15px; 
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
}

.hero-nav button {
    width: 6px;
    height: 6px;
    background: #E5E5E5;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}

.hero-nav button.active {
    background: var(--pink-main);
    transform: scale(1.5);
}

/* Product Cards: Editorial Grid */
.product-card {
    display: flex;
    flex-direction: column;
    background: white;
    border: 1px solid var(--line-faint);
    transition: border-color 0.3s ease, transform 0.3s ease;
}

.product-card:hover {
    border-color: var(--pink-main);
    transform: translateY(-4px);
}

.product-img-wrap {
    position: relative;
    aspect-ratio: 1/1; 
    overflow: hidden;
    background: var(--paper);
}

.product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-label {
    position: absolute;
    top: 12px;
    left: 12px;
    background: white;
    padding: 4px 12px;
    font-size: 9px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 600;
    border: 1px solid var(--line-medium);
}

.product-label.featured {
    background: var(--pink-soft);
    color: var(--pink-deep);
    border-color: var(--pink-main);
}

.product-info {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    font-size: 10px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ash);
}

.product-name {
    font-family: 'Fraunces', serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.3;
}

.product-price {
    font-size: 16px;
    font-weight: 600;
    color: var(--charcoal);
    margin-top: 4px;
}

/* Testimonial Cards: Polaroid Style */
.testimonial-card {
    background: white;
    padding: 12px; 
    padding-bottom: 40px; 
    border: 1px solid #E5E5E5;
    box-shadow: 
        0 4px 6px -1px rgba(0, 0, 0, 0.05), 
        0 2px 4px -1px rgba(0, 0, 0, 0.03);
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    width: 280px; /* Fixed width for consistent look */
}

.testimonial-card:hover {
    transform: scale(1.05) rotate(0deg) !important; 
    z-index: 20;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.testimonial-img {
    width: 100%;
    aspect-ratio: 1/1; 
    object-fit: cover;
    filter: sepia(10%) contrast(1.05); 
}

/* Custom Showcase Grid */
.custom-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0;
}

@media (min-width: 1024px) {
    .custom-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.custom-card {
    position: relative;
    aspect-ratio: 1/1;
    overflow: hidden;
    group: relative;
}

.custom-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.custom-card:hover img {
    transform: scale(1.05);
}

.custom-overlay {
    position: absolute;
    inset: 0;
    background: rgba(43, 37, 32, 0.3);
    opacity: 0;
    transition: opacity 0.5s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
}

.custom-card:hover .custom-overlay {
    opacity: 1;
}

/* Spacing System */
.section { padding: 120px 0; }
.section-tight { padding: 80px 0; }
.gap-human { gap: 48px; }

@media (max-width: 768px) {
    .section { padding: 80px 0; }
    .section-tight { padding: 60px 0; }
}

/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-in {
    animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.animate-marquee {
    animation: marquee 30s linear infinite;
}
</style>

<main>

<!-- HERO: Editorial Layout with Manual Switching -->
<section class="section">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
            
            <!-- Text Column: Left -->
            <div class="lg:col-span-5 space-y-8 offset-left animate-in">
                
                <div class="inline-flex items-center gap-2 text-[var(--ash)] font-label">
                    <div class="w-8 h-[1px] bg-[var(--pink-main)]"></div>
                    <span>Est. 2024</span>
                </div>
                
                <h1 class="font-display text-5xl md:text-6xl lg:text-7xl leading-[0.95] text-[var(--ink)]">
                    <?= $heroTitle ?>
                </h1>
                
                <div class="w-20 h-1 bg-[var(--pink-main)]"></div>
                
                <p class="font-body text-lg md:text-xl text-[var(--charcoal)] max-w-md leading-relaxed">
                    <?= htmlspecialchars($heroSubtitle) ?>
                </p>
                
                <div class="flex flex-wrap items-center gap-6">
                    <a href="<?= BASE_URL ?>/<?= $heroBtnLink ?>" class="btn-primary">
                        <?= htmlspecialchars($heroBtnText) ?>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8H13M13 8L8 3M13 8L8 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </a>
                    <a href="<?= BASE_URL ?>/about" class="btn-text font-display-light">
                        About Us
                    </a>
                </div>
            </div>
            
            <!-- Image Column: Right -->
            <div class="lg:col-span-7 relative animate-in" style="animation-delay: 0.2s;">
                <div class="absolute -top-12 -right-12 w-64 h-64 bg-[var(--pink-soft)] rounded-full blur-3xl opacity-40 -z-10"></div>
                
                <div id="heroFrame" class="hero-frame">
                    <div class="hero-image-stack">
                        <?php if (!empty($heroSlides)): ?>
                            <?php foreach($heroSlides as $index => $slide): ?>
                                <img src="<?= $slide['image'] ?>" 
                                     class="hero-img img-editorial <?= $index === 0 ? 'active' : '' ?>" 
                                     alt="Hero <?= $index + 1 ?>">
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default Placeholder jika DB Kosong -->
                            <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?q=80&w=2070&auto=format&fit=crop" class="hero-img active">
                        <?php endif; ?>
                    </div>
                    
                    <?php if (count($heroSlides) > 1): ?>
                        <div class="hero-nav">
                            <?php foreach($heroSlides as $index => $slide): ?>
                                <button onclick="switchHero(<?= $index ?>); stopAutoSlide(); startAutoSlide();" 
                                        class="hero-nav-btn <?= $index === 0 ? 'active' : '' ?>"
                                        data-index="<?= $index ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-8 pl-4 border-l-2 border-[var(--line-medium)] lg:ml-auto lg:w-[500px] lg:mr-5">
                    <p class="text-xs text-[var(--ash)] font-label">
                        Figure 01 — Studio Essentials
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DIVIDER: Subtle Text Marquee -->
<div class="border-y border-[var(--line-faint)] bg-[var(--paper)] py-4 overflow-hidden">
    <div class="whitespace-nowrap flex gap-16 animate-marquee opacity-50">
        <?php for($i=0; $i<8; $i++): ?>
            <span class="font-label text-[var(--ash)]">HANDCRAFTED IN INDONESIA</span>
            <span class="text-[var(--pink-main)]">✦</span>
        <?php endfor; ?>
    </div>
</div>

<!-- PRODUCTS: Asymmetric Editorial Grid -->
<section class="section">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-8">
            <div class="space-y-3">
                <h2 class="font-display text-4xl md:text-5xl text-[var(--ink)]">
                    Current Collection
                </h2>
                <p class="font-display-light text-xl text-[var(--pink-vivid)]">
                    Dipilih dengan hati.
                </p>
            </div>
            <a href="<?= BASE_URL ?>/products" class="btn-text hidden md:inline-block">
                View All →
            </a>
        </div>
        
        <?php if (!empty($featuredProducts)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                <?php foreach($featuredProducts as $index => $product): ?>
                    <?php 
                        $labelIndex = $index % count($humanLabels);
                        $rotationClass = ($index % 3 == 0) ? 'rotate-slight' : '';
                    ?>
                    
                    <div class="product-card <?= $rotationClass ?> animate-in" style="animation-delay: <?= $index * 0.1 ?>s;">
                        <div class="product-img-wrap">
                            <a href="<?= BASE_URL ?>/products?id=<?= $product['id'] ?>">
                                <img src="<?= $product['image'] ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                     class="img-editorial">
                            </a>
                            
                            <?php if($product['is_preorder']): ?>
                                <span class="product-label">Pre-Order</span>
                            <?php elseif($index == 0 || $index == 4): ?>
                                <span class="product-label featured"><?= $humanLabels[$labelIndex] ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <div class="product-meta">
                                <span><?= $product['category'] ?? 'General' ?></span>
                                <span class="accent-pink">→</span>
                            </div>
                            <a href="<?= BASE_URL ?>/products?id=<?= $product['id'] ?>" 
                               class="product-name">
                                <?= htmlspecialchars($product['name']) ?>
                            </a>
                            <div class="product-price">
                                <?= formatRupiah($product['price']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-12 text-center md:hidden">
                <a href="<?= BASE_URL ?>/products" class="btn-primary">
                    View All Collection
                </a>
            </div>
        <?php else: ?>
            <div class="py-20 text-center border border-dashed border-[var(--line-medium)]">
                <p class="font-display-light text-lg text-[var(--ash)]">
                    Collection coming soon.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- TESTIMONIALS: Polaroid Gallery -->
<section class="section-tight bg-[var(--paper)] border-y border-[var(--line-faint)] overflow-hidden">
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="text-center mb-20 space-y-3">
            <p class="font-label text-[var(--pink-vivid)]">Love Notes</p>
            <h2 class="font-display text-3xl md:text-4xl text-[var(--ink)]">
                Captured Moments
            </h2>
        </div>
        
        <?php if (!empty($testimonials)): ?>
            <div class="flex flex-wrap justify-center gap-8 md:gap-16">
                <?php foreach($testimonials as $index => $testi): ?>
                    <?php 
                        $rot = rand(-6, 6); 
                        $offsetY = rand(-20, 30); 
                        $zIndex = rand(1, 10);
                    ?>
                    
                    <div class="testimonial-card cursor-pointer" 
                         style="transform: rotate(<?= $rot ?>deg) translateY(<?= $offsetY ?>px); z-index: <?= $zIndex ?>;"
                         onclick="openModal('<?= $testi['image'] ?>')">
                        
                        <img src="<?= $testi['image'] ?>" 
                             alt="Customer Photo" 
                             class="testimonial-img">
                        
                        <?php if(!empty($testi['customer_name'])): ?>
                            <div class="mt-4 text-center font-display-light text-sm text-[var(--ash)]">
                                - <?= htmlspecialchars($testi['customer_name']) ?>
                            </div>
                        <?php endif; ?>
                             
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <p class="font-display-light text-[var(--ash)]">
                    No moments captured yet.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CUSTOM SOUVENIR SHOWCASE -->
<section class="section-tight bg-white border-b border-[var(--line-faint)]">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12 px-6">
            <h2 class="font-display text-3xl md:text-4xl text-[var(--ink)]">
                Bespoke & Custom
            </h2>
            <p class="mt-2 text-[var(--ash)] font-light">Untuk momen yang tak terulang.</p>
        </div>

        <div class="custom-grid">
            <?php foreach($customShowcase as $item): ?>
                <div class="custom-card group">
                    <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    
                    <div class="custom-overlay">
                        <div class="text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <h3 class="font-display text-2xl md:text-3xl mb-2"><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="font-body text-sm md:text-base opacity-90 mb-6"><?= htmlspecialchars($item['description']) ?></p>
                            <a href="<?= BASE_URL ?>/<?= $item['link'] ?>" class="inline-block border border-white px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-[var(--ink)] transition-colors">
                                Discover
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA: Soft, Personal -->
<section class="section text-center">
    <div class="max-w-2xl mx-auto px-6 space-y-8">
        <h2 class="font-display text-4xl md:text-5xl text-[var(--ink)]">
            Have Something Special in Mind?
        </h2>
        <p class="font-body text-lg text-[var(--charcoal)] leading-relaxed">
            Kami menerima pesanan custom untuk pernikahan, acara kantor, dan momen spesial lainnya. 
            Mari berdiskusi — kami tidak menggigit.
        </p>
        <a href="https://wa.me/<?= $contactPhone ?>" target="_blank"
           class="btn-primary inline-flex">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Chat with Admin
        </a>
    </div>
</section>

</main>

<!-- SCRIPTS -->
<script>
let currentHero = 0;
const heroImages = document.querySelectorAll('.hero-img');
const heroButtons = document.querySelectorAll('.hero-nav-btn');
let slideInterval;

function switchHero(index) {
    if (heroImages.length === 0) return;
    
    heroImages[currentHero].classList.remove('active');
    if(heroButtons[currentHero]) heroButtons[currentHero].classList.remove('active');
    
    currentHero = index;
    heroImages[currentHero].classList.add('active');
    if(heroButtons[currentHero]) heroButtons[currentHero].classList.add('active');
}

function startAutoSlide() {
    if (heroImages.length > 1) {
        slideInterval = setInterval(() => {
            let nextIndex = (currentHero + 1) % heroImages.length;
            switchHero(nextIndex);
        }, 4000);
    }
}

function stopAutoSlide() {
    clearInterval(slideInterval);
}

document.addEventListener('DOMContentLoaded', () => {
    startAutoSlide();
    
    const heroFrame = document.getElementById('heroFrame');
    if (heroFrame) {
        heroFrame.addEventListener('mouseenter', stopAutoSlide);
        heroFrame.addEventListener('mouseleave', startAutoSlide);
    }
});

function openModal(src) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-[100] bg-[var(--ink)]/90 flex items-center justify-center p-8 backdrop-blur-sm';
    modal.onclick = (e) => { if(e.target === modal) modal.remove(); };
    
    modal.innerHTML = `
        <div class="relative max-w-3xl w-full">
            <button class="absolute -top-12 right-0 text-[var(--cream)] hover:text-[var(--pink-main)] transition" onclick="this.parentElement.parentElement.remove()">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
            <img src="${src}" class="w-full h-auto border-8 border-white shadow-2xl">
        </div>
    `;
    
    document.body.appendChild(modal);
}

const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

document.querySelectorAll('.product-card').forEach(card => {
    observer.observe(card);
});
document.querySelectorAll('.animate-in').forEach(el => {
    observer.observe(el);
});
</script>

<?php renderFooter(); ?>