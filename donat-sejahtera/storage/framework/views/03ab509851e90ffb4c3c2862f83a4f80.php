<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>All Menu - Sejahtera Doughnut</title>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Google Fonts -->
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

    // Siapkan data dari database untuk Search & Filter real-time
    $doughnutsData = $doughnuts->map(fn($item) => [
        'id'       => $item->id,
        'name'     => $item->name,
        'category' => 'doughnut',
        'price'    => $item->price,
        'priceNum' => (int) preg_replace('/\D/', '', $item->price),
        'desc'     => $item->desc,
        'img'      => asset('assets/images/' . $item->img),
    ])->values();

    $drinksData = $drinks->map(fn($item) => [
        'id'       => $item->id,
        'name'     => $item->name,
        'category' => 'drink',
        'price'    => $item->price,
        'priceNum' => (int) preg_replace('/\D/', '', $item->price),
        'desc'     => $item->desc,
        'img'      => asset('assets/images/' . $item->img),
    ])->values();
?>

<body class="bg-cream text-sejahtera font-serif antialiased selection:bg-sejahtera selection:text-white min-h-screen flex flex-col">

    <!-- ==================== NAVBAR (DIPERKECIL) ==================== -->
    <header class="bg-cream/95 backdrop-blur-sm sticky top-0 z-50 border-b border-sejahtera/10">
        <div class="max-w-7xl mx-auto px-6 md:px-10 h-14 flex items-center justify-between">
            <!-- Kiri: Logo + Navigasi -->
            <div class="flex items-center gap-6 md:gap-12">
                <a href="<?php echo e(route('home')); ?>" class="shrink-0">
                    <img src="<?php echo e(asset('assets/images/logo-sejahtera.png')); ?>" alt="Sejahtera Doughnut Logo" class="h-9 md:h-10 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-10 lg:gap-12 text-sm md:text-base font-bold text-sejahtera">
                    <!-- Dropdown About Us -->
                    <div class="relative">
                        <button id="aboutBtn" type="button" class="flex items-center gap-1 hover:opacity-75 transition focus:outline-none">
                            <span>About Us</span>
                            <svg id="aboutChevron" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="aboutDropdown" class="hidden absolute left-0 mt-2.5 w-44 bg-cream border border-sejahtera/20 rounded-2xl shadow-lg py-1.5 z-50 text-sm font-medium">
                            <a href="<?php echo e(route('home')); ?>#open-hour" class="block px-4 py-2 hover:bg-sejahtera hover:text-white transition">Open Hour</a>
                            <a href="<?php echo e(route('home')); ?>#our-place" class="block px-4 py-2 hover:bg-sejahtera hover:text-white transition">Our Place</a>
                            <a href="<?php echo e(route('home')); ?>#socials" class="block px-4 py-2 hover:bg-sejahtera hover:text-white transition">Social Media</a>
                            <a href="<?php echo e(route('home')); ?>#outlet" class="block px-4 py-2 hover:bg-sejahtera hover:text-white transition">Lokasi Outlet</a>
                        </div>
                    </div>

                    <a href="<?php echo e(route('menu')); ?>" class="underline underline-offset-4 decoration-2">Menu</a>
                    <a href="<?php echo e(route('home')); ?>#outlet" class="hover:opacity-75 transition">Outlet</a>
                </nav>
            </div>

            <!-- Kanan: Order Now + Mobile Menu Button -->
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('menu')); ?>"
                   class="bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold px-5 md:px-6 py-1.5 rounded-full transition shadow-sm">
                    Order Now
                </a>

                <?php echo $__env->make('partials.cart-nav-button', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.auth-nav-buttons', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <!-- Hamburger Mobile -->
                <button id="mobileMenuBtn" type="button" class="md:hidden p-1.5 text-sejahtera focus:outline-none" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobileMenu" class="hidden md:hidden bg-cream border-t border-sejahtera/15 px-6 py-3 space-y-2 text-sm font-bold">
            <a href="<?php echo e(route('home')); ?>#open-hour" class="block py-1 hover:opacity-75">About Us (Open Hour)</a>
            <a href="<?php echo e(route('menu')); ?>" class="block py-1 underline">Menu</a>
            <a href="<?php echo e(route('home')); ?>#our-place" class="block py-1 hover:opacity-75">Our Place</a>
            <a href="<?php echo e(route('home')); ?>#outlet" class="block py-1 hover:opacity-75">Outlet</a>
            <?php echo $__env->make('partials.auth-mobile-links', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </header>

    <!-- ==================== HEADER MENU BIRU (SEARCH & FILTER) ==================== -->
    <section class="bg-sejahtera text-white py-9 px-6">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold tracking-wide">Menu</h1>
            <div class="w-72 md:w-[420px] h-[2px] bg-white/90 mx-auto mt-3 mb-7"></div>

            <!-- Baris Search + Icon Strip 3 (Filter) -->
            <div class="flex items-center justify-center gap-4 relative">
                <!-- Input Search -->
                <div class="relative w-60 sm:w-72">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                        </svg>
                    </span>
                    <input id="searchInput" type="text" placeholder="Search" autocomplete="off"
                           class="w-full bg-transparent border-[1.8px] border-white rounded-full pl-11 pr-9 py-1.5 text-center text-white placeholder-white/90 font-semibold text-base focus:outline-none focus:bg-white/10 transition">
                    <!-- Tombol Clear Search (muncul saat ada teks) -->
                    <button id="clearSearchBtn" type="button" aria-label="Hapus pencarian"
                            class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-white/80 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Tombol Strip 3 (Filter Menu) -->
                <div class="relative">
                    <button id="filterBtn" type="button" aria-label="Filter Menu"
                            class="p-2 text-white hover:bg-white/15 rounded-lg transition focus:outline-none">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Dropdown Pilihan Filter -->
                    <div id="filterDropdown" class="hidden absolute right-0 mt-3 w-56 bg-cream text-sejahtera border border-sejahtera/25 rounded-2xl shadow-xl py-2 z-50 text-left text-sm">
                        <div class="px-4 py-1.5 text-[11px] font-sans font-bold uppercase tracking-wider text-sejahtera/60">Sort By</div>
                        <button type="button" data-sort="price" data-dir="desc" class="filter-sort-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition flex items-center justify-between">
                            <span>Price (High - Low)</span>
                        </button>
                        <button type="button" data-sort="price" data-dir="asc" class="filter-sort-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition flex items-center justify-between">
                            <span>Price (Low - High)</span>
                        </button>
                        <button type="button" data-sort="alphabet" data-dir="asc" class="filter-sort-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition flex items-center justify-between">
                            <span>Alphabet (A - Z)</span>
                        </button>
                        <button type="button" data-sort="alphabet" data-dir="desc" class="filter-sort-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition flex items-center justify-between">
                            <span>Alphabet (Z - A)</span>
                        </button>

                        <div class="my-1.5 border-t border-sejahtera/15"></div>
                        <div class="px-4 py-1.5 text-[11px] font-sans font-bold uppercase tracking-wider text-sejahtera/60">Category</div>
                        <button type="button" data-cat="all" class="filter-cat-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition">All Category</button>
                        <button type="button" data-cat="doughnut" class="filter-cat-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition">Doughnut Only</button>
                        <button type="button" data-cat="drink" class="filter-cat-opt w-full text-left px-4 py-2 hover:bg-sejahtera hover:text-white transition">Drinks Only</button>

                        <div class="my-1.5 border-t border-sejahtera/15"></div>
                        <button id="resetFilterBtn" type="button" class="w-full text-left px-4 py-2 font-bold text-red-700 hover:bg-red-50 transition">
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-56 md:w-72 h-[2px] bg-white/90 mx-auto mt-7"></div>
        </div>
    </section>

    <!-- ==================== KONTEN MENU ==================== -->
    <main id="menuApp"
          data-doughnuts='<?php echo json_encode($doughnutsData, 15, 512) ?>'
          data-drinks='<?php echo json_encode($drinksData, 15, 512) ?>'
          class="flex-1 max-w-6xl w-full mx-auto px-6 md:px-10 py-10">

        <!-- Indikator "Filtering by : ..." (HANYA muncul kalau ada filter aktif) -->
        <div id="filterStatusBar" class="hidden text-center mb-10">
            <div class="inline-flex items-center justify-center gap-2 text-xl md:text-2xl font-bold text-sejahtera">
                <span id="filterStatusText">Filtering by : Price</span>

                <!-- Tombol Arrow Up/Down (muncul jika filter Price atau Alphabet aktif) -->
                <button id="toggleDirBtn" type="button" title="Balikkan urutan"
                        class="hidden inline-flex items-center justify-center p-1 rounded-full hover:bg-sejahtera/10 transition focus:outline-none">
                    <!-- Double Chevron Up (Default: High-Low / A-Z) -->
                    <svg id="dirIconUp" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l7-7 7 7M5 18l7-7 7 7" />
                    </svg>
                    <!-- Double Chevron Down (Dibalik: Low-High / Z-A) -->
                    <svg id="dirIconDown" class="hidden w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-7 7-7-7M19 13l-7 7-7-7" />
                    </svg>
                </button>
            </div>
            <div class="w-56 md:w-72 h-[2px] bg-sejahtera mx-auto mt-3"></div>
        </div>

        <!-- EMPTY STATE: "Menu Doesnt Exists" (Seperti foto 3) -->
        <div id="emptyState" class="hidden text-center py-16">
            <div class="w-56 md:w-72 h-[2px] bg-sejahtera mx-auto mb-20"></div>
            <p class="text-3xl md:text-4xl font-bold text-sejahtera">Menu Doesnt Exists</p>
        </div>

        <!-- SUBSECTION: DOUGHNUT -->
        <div id="doughnutSection" class="mb-14 scroll-mt-24">
            <h2 class="text-2xl md:text-3xl font-semibold text-center text-sejahtera mb-10">Doughnut</h2>
            <div id="doughnutGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8"></div>
        </div>

        <!-- Garis Pemisah Doughnut & Drinks -->
        <div id="sectionDivider" class="w-56 md:w-72 h-[2px] bg-sejahtera mx-auto my-12"></div>

        <!-- SUBSECTION: DRINKS -->
        <div id="drinkSection" class="scroll-mt-24">
            <h2 class="text-2xl md:text-3xl font-semibold text-center text-sejahtera mb-10">Drinks</h2>
            <div id="drinkGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8"></div>
        </div>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-sejahtera text-white py-14 md:py-16 mt-10">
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
                    <a href="<?php echo e($links['instagram']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>Our Instagram</span>
                    </a>

                    <a href="<?php echo e($links['tiktok']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                        <span>Our Tiktok</span>
                    </a>

                    <a href="<?php echo e($links['youtube']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                        <span>Our Youtube</span>
                    </a>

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

    <!-- ==================== INTERACTIVE SCRIPT (SEARCH & FILTER) ==================== -->
    <script>
        // 1. Navbar Dropdown & Mobile Menu
        const aboutBtn = document.getElementById('aboutBtn');
        const aboutDropdown = document.getElementById('aboutDropdown');
        const aboutChevron = document.getElementById('aboutChevron');

        aboutBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            aboutDropdown.classList.toggle('hidden');
            aboutChevron.classList.toggle('rotate-180');
            filterDropdown.classList.add('hidden');
        });

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // 2. Filter Dropdown Toggle
        const filterBtn = document.getElementById('filterBtn');
        const filterDropdown = document.getElementById('filterDropdown');

        filterBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            filterDropdown.classList.toggle('hidden');
            aboutDropdown.classList.add('hidden');
            aboutChevron.classList.remove('rotate-180');
        });

        document.addEventListener('click', () => {
            aboutDropdown.classList.add('hidden');
            aboutChevron.classList.remove('rotate-180');
            filterDropdown.classList.add('hidden');
        });

        // 3. Data Menu dari Database
        const menuApp = document.getElementById('menuApp');
        const allDoughnuts = JSON.parse(menuApp.dataset.doughnuts || '[]');
        const allDrinks = JSON.parse(menuApp.dataset.drinks || '[]');

        // State Filter & Search
        let state = {
            search: '',
            sortBy: null,       // null | 'price' | 'alphabet'
            sortDir: 'desc',    // 'desc' (High-Low / Z-A) | 'asc' (Low-High / A-Z)
            category: 'all',    // 'all' | 'doughnut' | 'drink'
        };

        // Elemen DOM
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const filterStatusBar = document.getElementById('filterStatusBar');
        const filterStatusText = document.getElementById('filterStatusText');
        const toggleDirBtn = document.getElementById('toggleDirBtn');
        const dirIconUp = document.getElementById('dirIconUp');
        const dirIconDown = document.getElementById('dirIconDown');
        const emptyState = document.getElementById('emptyState');
        const doughnutSection = document.getElementById('doughnutSection');
        const drinkSection = document.getElementById('drinkSection');
        const sectionDivider = document.getElementById('sectionDivider');
        const doughnutGrid = document.getElementById('doughnutGrid');
        const drinkGrid = document.getElementById('drinkGrid');

        function createCardHTML(item, isDrink) {
            const imgClass = isDrink
                ? 'w-24 h-32 object-cover rounded-2xl'
                : 'w-28 h-28 object-cover rounded-2xl';
            const pricePos = isDrink ? 'right-0 bottom-1' : 'right-1 bottom-0';

            return `
                <div class="bg-[#F3E4CE] border-[1.5px] border-sejahtera rounded-[28px] px-5 py-6 text-center flex flex-col justify-between select-none shadow-[0_6px_14px_-4px_rgba(36,63,142,0.18)] hover:shadow-[0_10px_20px_-4px_rgba(36,63,142,0.24)] transition-shadow">
                    <div class="relative flex items-center justify-center mb-3 pt-1">
                        <img src="${item.img}" alt="${item.name}" loading="lazy" class="${imgClass}">
                        <span class="absolute ${pricePos} text-2xl md:text-3xl font-bold text-sejahtera rotate-6">
                            ${item.price}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-sejahtera leading-tight">${item.name}</h3>
                        <p class="text-xs md:text-sm text-sejahtera/90 mt-2 leading-snug">
                            ${item.desc}
                        </p>
                    </div>
                    <button type="button"
                            class="add-to-cart-btn mt-4 w-full bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold py-2 px-4 rounded-full transition shadow-sm"
                            data-id="${item.id}"
                            data-category="${item.category}">
                        + Tambah ke Keranjang
                    </button>
                </div>
            `;
        }

        function sortList(list) {
            const copy = [...list];
            if (state.sortBy === 'price') {
                copy.sort((a, b) => state.sortDir === 'desc' ? b.priceNum - a.priceNum : a.priceNum - b.priceNum);
            } else if (state.sortBy === 'alphabet') {
                copy.sort((a, b) => state.sortDir === 'asc'
                    ? a.name.localeCompare(b.name)
                    : b.name.localeCompare(a.name));
            }
            return copy;
        }

        function renderMenu() {
            const query = state.search.trim().toLowerCase();

            // Filter berdasarkan nama menu (bukan ID/index)
            let filteredDoughnuts = state.category === 'drink'
                ? []
                : allDoughnuts.filter(item => item.name.toLowerCase().includes(query));

            let filteredDrinks = state.category === 'doughnut'
                ? []
                : allDrinks.filter(item => item.name.toLowerCase().includes(query));

            // Terapkan Sorting jika ada filter aktif
            filteredDoughnuts = sortList(filteredDoughnuts);
            filteredDrinks = sortList(filteredDrinks);

            // Atur tampilan "Filtering by : ..." (HANYA muncul jika user memilih filter, BUKAN saat search saja)
            const hasFilter = state.sortBy !== null || state.category !== 'all';
            if (hasFilter) {
                const labels = [];
                if (state.category === 'doughnut') labels.push('Doughnut');
                if (state.category === 'drink') labels.push('Drinks');
                if (state.sortBy === 'price') labels.push('Price');
                if (state.sortBy === 'alphabet') labels.push('Alphabet');

                filterStatusText.textContent = 'Filtering by : ' + labels.join(' • ');
                filterStatusBar.classList.remove('hidden');

                // Tampilkan arrow toggle hanya jika sort Price / Alphabet aktif
                if (state.sortBy === 'price' || state.sortBy === 'alphabet') {
                    toggleDirBtn.classList.remove('hidden');
                    const isUp = (state.sortBy === 'price' && state.sortDir === 'desc') ||
                                 (state.sortBy === 'alphabet' && state.sortDir === 'asc');
                    dirIconUp.classList.toggle('hidden', !isUp);
                    dirIconDown.classList.toggle('hidden', isUp);
                } else {
                    toggleDirBtn.classList.add('hidden');
                }
            } else {
                filterStatusBar.classList.add('hidden');
            }

            // Cek jika hasil kosong -> tampilkan "Menu Doesnt Exists"
            const totalFound = filteredDoughnuts.length + filteredDrinks.length;
            if (totalFound === 0) {
                emptyState.classList.remove('hidden');
                doughnutSection.classList.add('hidden');
                drinkSection.classList.add('hidden');
                sectionDivider.classList.add('hidden');
                return;
            }

            emptyState.classList.add('hidden');

            // Render Doughnut
            if (filteredDoughnuts.length > 0) {
                doughnutSection.classList.remove('hidden');
                doughnutGrid.innerHTML = filteredDoughnuts.map(item => createCardHTML(item, false)).join('');
            } else {
                doughnutSection.classList.add('hidden');
            }

            // Render Drinks
            if (filteredDrinks.length > 0) {
                drinkSection.classList.remove('hidden');
                drinkGrid.innerHTML = filteredDrinks.map(item => createCardHTML(item, true)).join('');
            } else {
                drinkSection.classList.add('hidden');
            }

            // Tampilkan garis pemisah hanya jika kedua kategori tampil
            sectionDivider.classList.toggle('hidden', !(filteredDoughnuts.length > 0 && filteredDrinks.length > 0));
        }

        // Event: Ketik di Search Bar
        searchInput.addEventListener('input', (e) => {
            state.search = e.target.value;
            clearSearchBtn.classList.toggle('hidden', state.search.length === 0);
            renderMenu();
        });

        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            state.search = '';
            clearSearchBtn.classList.add('hidden');
            renderMenu();
            searchInput.focus();
        });

        // Event: Pilih Sort dari Strip 3
        document.querySelectorAll('.filter-sort-opt').forEach(btn => {
            btn.addEventListener('click', () => {
                state.sortBy = btn.dataset.sort;
                state.sortDir = btn.dataset.dir;
                filterDropdown.classList.add('hidden');
                renderMenu();
            });
        });

        // Event: Pilih Category dari Strip 3
        document.querySelectorAll('.filter-cat-opt').forEach(btn => {
            btn.addEventListener('click', () => {
                state.category = btn.dataset.cat;
                filterDropdown.classList.add('hidden');
                renderMenu();
            });
        });

        // Event: Klik Arrow Up/Down di "Filtering by : ..." untuk membalik urutan
        toggleDirBtn.addEventListener('click', () => {
            state.sortDir = state.sortDir === 'desc' ? 'asc' : 'desc';
            renderMenu();
        });

        // Event: Reset Filter
        document.getElementById('resetFilterBtn').addEventListener('click', () => {
            state.sortBy = null;
            state.sortDir = 'desc';
            state.category = 'all';
            filterDropdown.classList.add('hidden');
            renderMenu();
        });

        // Render pertama kali saat halaman dibuka
        renderMenu();

        // Event delegation untuk tombol Tambah ke Keranjang
        const allMenuById = new Map([...allDoughnuts, ...allDrinks].map(item => [String(item.id), item]));
        menuApp.addEventListener('click', (e) => {
            const btn = e.target.closest('.add-to-cart-btn');
            if (!btn) return;
            const item = allMenuById.get(btn.dataset.id);
            if (!item) return;
            window.SejahteraCart.handleAddClick(item, btn);
        });
    </script>

    <?php echo $__env->make('partials.cart-ui', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html><?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/menu.blade.php ENDPATH**/ ?>