<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sejahtera Doughnut - Freshly Baked & Coffee</title>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Google Fonts: Playfair Display (Serif) & Montserrat (Sans untuk OPEN HOUR) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FBF2E6',
                        sejahtera: '#243F8E',
                        'sejahtera-dark': '#1B3170',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Montserrat"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<?php
    $links = [
        'instagram' => 'https://www.instagram.com/donatsejahtera_id/',
        'tiktok'    => 'https://www.tiktok.com/@donatsejahtera_id',
        'youtube'   => 'https://www.youtube.com/@donatsejahtera',
        'maps'      => 'https://maps.app.goo.gl/RTR6tMLvEJDB9bpTA',
    ];

    // Otomatis ambil HANYA file foto yang berawalan IMG2026 dari public/assets/images
    $placeFiles = glob(public_path('assets/images/IMG2026*')) ?: [];
    sort($placeFiles);
    $placePhotos = array_values(array_map(
        fn ($file) => asset('assets/images/' . basename($file)),
        $placeFiles
    ));
?>

<body class="bg-cream text-sejahtera font-serif antialiased selection:bg-sejahtera selection:text-white">

    <!-- ==================== NAVBAR ==================== -->
    <header class="bg-cream/95 backdrop-blur-sm sticky top-0 z-50 border-b border-sejahtera/10">
        <div class="max-w-7xl mx-auto px-6 md:px-10 h-20 flex items-center justify-between">
            <!-- Kiri: Logo + Navigasi -->
            <div class="flex items-center gap-8 md:gap-16">
                <a href="<?php echo e(route('home')); ?>" class="shrink-0">
                    <img src="<?php echo e(asset('assets/images/logo-sejahtera.png')); ?>" alt="Sejahtera Doughnut Logo" class="h-12 md:h-14 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-12 lg:gap-16 text-lg font-bold text-sejahtera">
                    <!-- Dropdown About Us -->
                    <div class="relative">
                        <button id="aboutBtn" type="button" class="flex items-center gap-1.5 hover:opacity-75 transition focus:outline-none">
                            <span>About Us</span>
                            <svg id="aboutChevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="aboutDropdown" class="hidden absolute left-0 mt-3 w-48 bg-cream border border-sejahtera/20 rounded-2xl shadow-lg py-2 z-50 text-base font-medium">
                            <a href="#open-hour" class="block px-5 py-2.5 hover:bg-sejahtera hover:text-white transition">Open Hour</a>
                            <a href="#our-place" class="block px-5 py-2.5 hover:bg-sejahtera hover:text-white transition">Our Place</a>
                            <a href="#socials" class="block px-5 py-2.5 hover:bg-sejahtera hover:text-white transition">Social Media</a>
                            <a href="#outlet" class="block px-5 py-2.5 hover:bg-sejahtera hover:text-white transition">Lokasi Outlet</a>
                        </div>
                    </div>

                    <!-- Klik Menu -> Pindah ke halaman All Menu di tab yang sama -->
                    <a href="<?php echo e(route('menu')); ?>" class="hover:opacity-75 transition">Menu</a>
                    <a href="#outlet" class="hover:opacity-75 transition">Outlet</a>
                </nav>
            </div>

            <!-- Kanan: Order Now + Mobile Menu Button -->
            <div class="flex items-center gap-4">
                <a href="<?php echo e(route('menu')); ?>"
                   class="bg-sejahtera hover:bg-sejahtera-dark text-white text-base md:text-lg font-semibold px-7 md:px-9 py-2 rounded-full transition shadow-sm">
                    Order Now
                </a>

                <?php echo $__env->make('partials.cart-nav-button', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.auth-nav-buttons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <!-- Hamburger Mobile -->
                <button id="mobileMenuBtn" type="button" class="md:hidden p-2 text-sejahtera focus:outline-none" aria-label="Menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobileMenu" class="hidden md:hidden bg-cream border-t border-sejahtera/15 px-6 py-4 space-y-3 text-lg font-bold">
            <a href="#open-hour" class="block py-1 hover:opacity-75">About Us (Open Hour)</a>
            <a href="<?php echo e(route('menu')); ?>" class="block py-1 hover:opacity-75">Menu</a>
            <a href="#our-place" class="block py-1 hover:opacity-75">Our Place</a>
            <a href="#outlet" class="block py-1 hover:opacity-75">Outlet</a>
            <?php echo $__env->make('partials.auth-mobile-links', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </header>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative w-full h-[500px] md:h-[580px] overflow-hidden">
        <img src="<?php echo e(asset('assets/images/photo-main.jpg')); ?>" alt="Sejahtera Doughnut Store"
             class="w-full h-full object-cover object-center">

        <!-- Overlay tipis agar teks putih terbaca tajam -->
        <div class="absolute inset-0 bg-black/30"></div>

        <!-- Teks & Tombol di Tengah -->
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <h1 class="text-white text-5xl sm:text-6xl md:text-7xl font-bold tracking-wider uppercase drop-shadow-md leading-tight">
                SEJAHTERA
            </h1>
            <p class="text-white text-3xl sm:text-4xl md:text-5xl font-semibold tracking-widest uppercase drop-shadow-md mt-1">
                DOUGHNUT
            </p>

            <a href="<?php echo e(route('menu')); ?>"
               class="mt-10 inline-flex items-center gap-3 bg-sejahtera hover:bg-sejahtera-dark text-white text-lg font-semibold px-7 py-2.5 rounded-full transition shadow-lg">
                <!-- Shopping Bag Icon -->
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Order Now</span>
            </a>
        </div>
    </section>

    <!-- ==================== SOCIAL MEDIA BUTTONS ==================== -->
    <section id="socials" class="max-w-5xl mx-auto px-6 py-12">
        <div class="flex flex-wrap items-center justify-center gap-4 md:gap-6">
            <!-- Instagram -->
            <a href="<?php echo e($links['instagram']); ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-3 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm md:text-base font-medium w-48 py-2.5 rounded-full transition shadow-sm">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <span>Our Instagram</span>
            </a>

            <!-- TikTok -->
            <a href="<?php echo e($links['tiktok']); ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-3 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm md:text-base font-medium w-48 py-2.5 rounded-full transition shadow-sm">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                </svg>
                <span>Our Tiktok</span>
            </a>

            <!-- YouTube -->
            <a href="<?php echo e($links['youtube']); ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-3 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm md:text-base font-medium w-48 py-2.5 rounded-full transition shadow-sm">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
                <span>Our Youtube</span>
            </a>
        </div>
    </section>

    <!-- ==================== OPEN HOUR & QUOTE ==================== -->
    <section id="open-hour" class="max-w-6xl mx-auto px-6 md:px-10 pt-8 pb-16 scroll-mt-24">
        <div class="grid md:grid-cols-12 gap-10 items-center">
            <!-- Kiri: Open Hour & Quote -->
            <div class="md:col-span-7 space-y-12">
                <div class="flex flex-col sm:flex-row sm:items-start gap-6 sm:gap-12">
                    <div class="font-sans font-bold text-5xl md:text-6xl tracking-wide leading-tight text-sejahtera">
                        <div>OPEN</div>
                        <div class="pl-8 sm:pl-12">HOUR</div>
                    </div>

                    <div class="font-serif text-3xl md:text-4xl font-semibold leading-snug text-sejahtera pt-1">
                        <div>Selasa - Minggu</div>
                        <div class="mt-1">05:30 - 22.00</div>
                    </div>
                </div>

                <p class="font-serif text-xl md:text-2xl leading-relaxed text-sejahtera max-w-xl">
                    diantara hari penuh cerita, kami hadir dan menyapa. rawat jeda, rangkul bahagia, selangkah menuju sejahtera
                </p>
            </div>

            <!-- Kanan: Logo Sejahtera 2 -->
            <div class="md:col-span-5 flex justify-center md:justify-end">
                <img src="<?php echo e(asset('assets/images/logo-sejahtera2.png')); ?>" alt="Sejahtera Han'ei Logo"
                     class="w-72 md:w-96 h-auto object-contain">
            </div>
        </div>
    </section>

    <!-- ==================== MENU HIGHLIGHT SECTION ==================== -->
    <section id="menu" class="max-w-6xl mx-auto px-6 md:px-10 py-10 scroll-mt-24">
        <!-- Header Menu -->
        <div class="text-center mb-12">
            <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mb-5"></div>
            <h2 class="text-4xl md:text-5xl font-bold text-sejahtera">Menu</h2>
        </div>

        <!-- Baris 1: 4 Doughnut Highlight -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 mb-8">
            <?php $__currentLoopData = $doughnuts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-[#F3E4CE] border-[1.5px] border-sejahtera rounded-[28px] px-5 py-6 text-center flex flex-col justify-between select-none shadow-[0_6px_14px_-4px_rgba(36,63,142,0.18)] hover:shadow-[0_10px_20px_-4px_rgba(36,63,142,0.24)] transition-shadow">
                    <div class="relative flex items-center justify-center mb-3 pt-1">
                        <img src="<?php echo e(asset('assets/images/' . $item->img)); ?>" alt="<?php echo e($item->name); ?>" loading="lazy"
                             class="w-28 h-28 object-cover rounded-2xl">
                        <span class="absolute right-1 bottom-0 text-2xl md:text-3xl font-bold text-sejahtera rotate-6">
                            <?php echo e($item->price); ?>

                        </span>
                    </div>

                    <div>
                        <h4 class="text-2xl font-bold text-sejahtera leading-tight"><?php echo e($item->name); ?></h4>
                        <p class="text-xs md:text-sm text-sejahtera/90 mt-2 leading-snug">
                            <?php echo e($item->desc); ?>

                        </p>
                    </div>

                    <button type="button"
                            class="add-to-cart-btn mt-4 w-full bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold py-2 px-4 rounded-full transition shadow-sm"
                            data-id="<?php echo e($item->id); ?>"
                            data-name="<?php echo e($item->name); ?>"
                            data-category="<?php echo e($item->category); ?>"
                            data-price="<?php echo e($item->price); ?>"
                            data-img="<?php echo e(asset('assets/images/' . $item->img)); ?>">
                        + Tambah ke Keranjang
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Baris 2: 4 Drinks Highlight -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
            <?php $__currentLoopData = $drinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-[#F3E4CE] border-[1.5px] border-sejahtera rounded-[28px] px-5 py-6 text-center flex flex-col justify-between select-none shadow-[0_6px_14px_-4px_rgba(36,63,142,0.18)] hover:shadow-[0_10px_20px_-4px_rgba(36,63,142,0.24)] transition-shadow">
                    <div class="relative flex items-center justify-center mb-3 pt-1">
                        <img src="<?php echo e(asset('assets/images/' . $item->img)); ?>" alt="<?php echo e($item->name); ?>" loading="lazy"
                             class="w-24 h-32 object-cover rounded-2xl">
                        <span class="absolute right-0 bottom-1 text-2xl md:text-3xl font-bold text-sejahtera rotate-6">
                            <?php echo e($item->price); ?>

                        </span>
                    </div>

                    <div>
                        <h4 class="text-2xl font-bold text-sejahtera leading-tight"><?php echo e($item->name); ?></h4>
                        <p class="text-xs md:text-sm text-sejahtera/90 mt-2 leading-snug">
                            <?php echo e($item->desc); ?>

                        </p>
                    </div>

                    <button type="button"
                            class="add-to-cart-btn mt-4 w-full bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold py-2 px-4 rounded-full transition shadow-sm"
                            data-id="<?php echo e($item->id); ?>"
                            data-name="<?php echo e($item->name); ?>"
                            data-category="<?php echo e($item->category); ?>"
                            data-price="<?php echo e($item->price); ?>"
                            data-img="<?php echo e(asset('assets/images/' . $item->img)); ?>">
                        + Tambah ke Keranjang
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Tombol More -> Pindah ke halaman All Menu di tab yang sama -->
        <div class="text-center mt-12">
            <a href="<?php echo e(route('menu')); ?>"
               class="inline-flex items-center gap-2.5 text-2xl md:text-3xl font-bold text-sejahtera hover:opacity-75 transition group">
                <svg class="w-6 h-6 transition-transform group-hover:translate-y-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-7 7-7-7M19 13l-7 7-7-7" />
                </svg>
                <span>More</span>
                <svg class="w-6 h-6 transition-transform group-hover:translate-y-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-7 7-7-7M19 13l-7 7-7-7" />
                </svg>
            </a>
        </div>
    </section>

    <!-- ==================== OUR PLACE SECTION ==================== -->
    <?php if(count($placePhotos) > 0): ?>
    <section id="our-place" data-photos='<?php echo json_encode($placePhotos, 15, 512) ?>' class="w-full py-12 scroll-mt-24 overflow-hidden">
        <!-- Garis Pemisah & Judul -->
        <div class="text-center px-6 mb-10">
            <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mb-8"></div>
            <h2 class="text-4xl md:text-5xl font-bold text-sejahtera">Our Place</h2>
        </div>

        <!-- Carousel 3 Foto (Kiri redup - Tengah cerah - Kanan redup, 60fps GPU Compositor Glide) -->
        <div id="placeCarouselStage"
             class="relative max-w-[1440px] mx-auto h-[300px] sm:h-[390px] md:h-[490px] overflow-hidden select-none">

            <?php $__currentLoopData = $placePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $photoUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="place-slide absolute top-1/2 left-1/2 w-[60%] sm:w-[46%] h-full overflow-hidden bg-stone-200 shadow-xl"
                     data-index="<?php echo e($idx); ?>">
                    <img src="<?php echo e($photoUrl); ?>" alt="Suasana Sejahtera Doughnut <?php echo e($idx + 1); ?>"
                         decoding="async"
                         class="w-full h-full object-cover pointer-events-none select-none">
                    <div class="place-dim absolute inset-0 bg-black pointer-events-none"></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- Tombol Panah Kiri -->
            <button id="placePrevBtn" type="button" aria-label="Foto sebelumnya"
                    class="absolute top-1/2 -translate-y-1/2 left-[12%] sm:left-[21%] z-30 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white text-stone-800 shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Tombol Panah Kanan -->
            <button id="placeNextBtn" type="button" aria-label="Foto berikutnya"
                    class="absolute top-1/2 -translate-y-1/2 right-[12%] sm:right-[21%] z-30 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white text-stone-800 shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </section>
    <?php endif; ?>

    <!-- ==================== FIND US ON MAPS (OUTLET) ==================== -->
    <section id="outlet" class="max-w-5xl mx-auto px-6 md:px-10 py-14 scroll-mt-24 text-center">
        <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mb-8"></div>

        <h2 class="text-4xl md:text-5xl font-bold text-sejahtera mb-6">Find Us On Maps</h2>

        <p class="text-lg md:text-xl text-sejahtera leading-relaxed max-w-2xl mx-auto mb-10">
            Jl. Menteng Wadas Timur No.4B, RT.4/RW.1, Ps. Manggis, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12970
        </p>

        <!-- Google Maps Asli Interaktif -->
        <div class="max-w-3xl mx-auto rounded-xl overflow-hidden shadow-md border border-sejahtera/20 bg-white">
            <iframe
                title="Lokasi Donat & Kopi Sejahtera"
                src="https://maps.google.com/maps?q=Donat+%26+Kopi+Sejahtera,+Jl.+Menteng+Wadas+Timur+No.4B,+Ps.+Manggis,+Setiabudi,+Jakarta+Selatan&t=&z=16&ie=UTF8&iwloc=&output=embed"
                class="w-full h-[380px] md:h-[440px] border-0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <!-- Tombol Direct ke Aplikasi Google Maps -->
        <div class="mt-6">
            <a href="<?php echo e($links['maps']); ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm md:text-base font-medium px-6 py-2.5 rounded-full transition shadow-sm">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                <span>Buka di Google Maps</span>
            </a>
        </div>

        <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mt-14"></div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-sejahtera text-white py-14 md:py-16 mt-6">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <!-- Kiri: Logo Darkmode -->
            <div class="shrink-0">
                <img src="<?php echo e(asset('assets/images/logo-sejahtera-darkmode.png')); ?>" alt="Sejahtera Darkmode Logo"
                     class="w-56 md:w-64 h-auto object-contain">
            </div>

            <!-- Kanan: Quote + 4 Tombol Putih -->
            <div class="flex flex-col items-center text-center max-w-3xl">
                <p class="font-serif text-2xl sm:text-3xl md:text-4xl leading-relaxed mb-10">
                    &ldquo;diantara hari penuh cerita, kami hadir dan menyapa. rawat jeda, rangkul bahagia, selangkah menuju sejahtera&rdquo;
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <!-- Instagram -->
                    <a href="<?php echo e($links['instagram']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>Our Instagram</span>
                    </a>

                    <!-- TikTok -->
                    <a href="<?php echo e($links['tiktok']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                        <span>Our Tiktok</span>
                    </a>

                    <!-- YouTube -->
                    <a href="<?php echo e($links['youtube']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                        <span>Our Youtube</span>
                    </a>

                    <!-- Order Now -->
                    <a href="<?php echo e(route('menu')); ?>"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-6 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span>Order Now</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== INTERACTIVE SCRIPT ==================== -->
    <script>
        // 1. Dropdown "About Us"
        const aboutBtn = document.getElementById('aboutBtn');
        const aboutDropdown = document.getElementById('aboutDropdown');
        const aboutChevron = document.getElementById('aboutChevron');

        aboutBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            aboutDropdown.classList.toggle('hidden');
            aboutChevron.classList.toggle('rotate-180');
        });

        document.addEventListener('click', () => {
            aboutDropdown.classList.add('hidden');
            aboutChevron.classList.remove('rotate-180');
        });

        // 2. Mobile Hamburger Menu
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // 3. Our Place Carousel Logic (60fps GPU Compositor Glide: Transform & Opacity Only)
        const placeStage = document.getElementById('placeCarouselStage');
        const placeSlides = placeStage ? Array.from(placeStage.querySelectorAll('.place-slide')) : [];

        if (placeSlides.length > 0) {
            const total = placeSlides.length;
            let currentPlaceIndex = total > 1 ? 1 : 0;
            const prevBtn = document.getElementById('placePrevBtn');
            const nextBtn = document.getElementById('placeNextBtn');
            const previousDiffs = new Map();

            const SLIDE_TRANSITION = 'transform 720ms cubic-bezier(0.16, 1, 0.3, 1), opacity 600ms cubic-bezier(0.16, 1, 0.3, 1)';
            const DIM_TRANSITION = 'opacity 720ms cubic-bezier(0.16, 1, 0.3, 1)';

            function signedOffset(index) {
                let diff = index - currentPlaceIndex;
                const half = Math.floor(total / 2);
                if (diff > half) diff -= total;
                if (diff < -half) diff += total;
                return diff;
            }

            function applySlidePose(slide, diff, animate) {
                const dimLayer = slide.querySelector('.place-dim');
                const oldDiff = previousDiffs.get(slide);
                const jumpedAcrossBack = oldDiff !== undefined && Math.abs(diff - oldDiff) > 2;
                const shouldAnimate = animate && !jumpedAcrossBack;

                slide.style.transition = shouldAnimate ? SLIDE_TRANSITION : 'none';
                if (dimLayer) {
                    dimLayer.style.transition = shouldAnimate ? DIM_TRANSITION : 'none';
                }
                previousDiffs.set(slide, diff);

                if (diff === 0) {
                    slide.style.visibility = 'visible';
                    slide.style.transform = 'translate3d(-50%, -50%, 0) scale(1)';
                    slide.style.opacity = '1';
                    slide.style.zIndex = '20';
                    slide.style.cursor = 'default';
                    slide.style.pointerEvents = 'auto';
                    if (dimLayer) dimLayer.style.opacity = '0';
                } else if (diff === -1 || diff === 1) {
                    const shift = diff === -1 ? '-86%' : '86%';
                    slide.style.visibility = 'visible';
                    slide.style.transform = `translate3d(calc(-50% + ${shift}), -50%, 0) scale(0.78)`;
                    slide.style.opacity = '1';
                    slide.style.zIndex = '10';
                    slide.style.cursor = 'pointer';
                    slide.style.pointerEvents = 'auto';
                    if (dimLayer) dimLayer.style.opacity = '0.5';
                } else if (diff === -2 || diff === 2) {
                    const shift = diff === -2 ? '-165%' : '165%';
                    slide.style.visibility = 'visible';
                    slide.style.transform = `translate3d(calc(-50% + ${shift}), -50%, 0) scale(0.68)`;
                    slide.style.opacity = '0';
                    slide.style.zIndex = '5';
                    slide.style.pointerEvents = 'none';
                    if (dimLayer) dimLayer.style.opacity = '0.55';
                } else {
                    const shift = diff < 0 ? '-175%' : '175%';
                    slide.style.visibility = 'hidden';
                    slide.style.transform = `translate3d(calc(-50% + ${shift}), -50%, 0) scale(0.65)`;
                    slide.style.opacity = '0';
                    slide.style.zIndex = '1';
                    slide.style.pointerEvents = 'none';
                    if (dimLayer) dimLayer.style.opacity = '0.55';
                }
            }

            function renderPlaceCarousel(animate = true) {
                placeSlides.forEach((slide, index) => {
                    applySlidePose(slide, signedOffset(index), animate);
                });
            }

            function showPrevPlace() {
                currentPlaceIndex = (currentPlaceIndex - 1 + total) % total;
                renderPlaceCarousel(true);
            }

            function showNextPlace() {
                currentPlaceIndex = (currentPlaceIndex + 1) % total;
                renderPlaceCarousel(true);
            }

            prevBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                showPrevPlace();
            });

            nextBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                showNextPlace();
            });

            placeSlides.forEach((slide, index) => {
                slide.addEventListener('click', () => {
                    const diff = signedOffset(index);
                    if (diff === -1) showPrevPlace();
                    else if (diff === 1) showNextPlace();
                });
            });

            // Dukungan swipe sentuh di HP/tablet
            let touchStartX = null;
            placeStage.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0]?.clientX ?? null;
            }, { passive: true });
            placeStage.addEventListener('touchend', (e) => {
                if (touchStartX === null) return;
                const diff = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
                if (Math.abs(diff) > 40) {
                    diff < 0 ? showNextPlace() : showPrevPlace();
                }
                touchStartX = null;
            }, { passive: true });

            renderPlaceCarousel(false);
        }
    </script>

    <?php echo $__env->make('partials.cart-ui', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                window.SejahteraCart.handleAddClick({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    category: btn.dataset.category,
                    price: btn.dataset.price,
                    img: btn.dataset.img,
                }, btn);
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/home.blade.php ENDPATH**/ ?>