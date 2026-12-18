<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejahtera Doughnut - Freshly Baked & Coffee</title>

    <!-- Google Fonts: Playfair Display (Serif) & Montserrat (Sans untuk OPEN HOUR) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <script>
document.querySelectorAll('[data-menu-grid]').forEach(grid => {
    const cards = Array.from(grid.children);
    let expanded = false;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'mx-auto mt-10 block px-8 py-3 rounded-full border-[1.5px] border-sejahtera text-sejahtera font-semibold hover:bg-sejahtera hover:text-white transition';
    grid.after(btn);

    // jumlah kolom mengikuti breakpoint: 4 (lg), 2 (sm), 1 (HP)
    const perRow = () => window.innerWidth >= 1024 ? 4 : window.innerWidth >= 640 ? 2 : 1;

    const render = () => {
        const limit = perRow() * 2; // 2 baris
        cards.forEach((card, i) => {
            card.style.display = (!expanded && i >= limit) ? 'none' : '';
        });
        btn.style.display = cards.length <= limit ? 'none' : '';
        btn.textContent = expanded ? 'Tampilkan Lebih Sedikit' : 'Tampilkan Lainnya';
    };

    btn.addEventListener('click', () => {
        expanded = !expanded;
        render();
        if (!expanded) grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    window.addEventListener('resize', render);
    render();
});
</script>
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
        'whatsapp'  => 'https://api.whatsapp.com/send/?phone=6282177731151&text&type=phone_number&app_absent=0',
        'instagram' => 'https://www.instagram.com/donatsejahtera_id/',
        'tiktok'    => 'https://www.tiktok.com/@donatsejahtera_id',
        'youtube'   => 'https://www.youtube.com/@donatsejahtera',
        'maps'      => 'https://maps.app.goo.gl/RTR6tMLvEJDB9bpTA',
    ];

    $doughnuts = [
        ['name' => 'Kampoeng', 'price' => '7k', 'desc' => '(Potato donut, icing sugar)', 'img' => 'menu/donat/kampoeng.png'],
        ['name' => 'Keju Parut', 'price' => '10k', 'desc' => '(Potato donut, buttercream, cheddar cheese)', 'img' => 'menu/donat/keju_parut.png'],
        ['name' => 'Meises Coklat', 'price' => '7k', 'desc' => '(Potato donut, buttercream, chocolate meises)', 'img' => 'menu/donat/meises_coklat.png'],
        ['name' => 'Meises Rainbow', 'price' => '7k', 'desc' => '(Potato donut, buttercream, colorful meises)', 'img' => 'menu/donat/meises_rainbow.png'],
        ['name' => 'Meises Pink', 'price' => '7k', 'desc' => '(Potato donut, buttercream, strawberry meises)', 'img' => 'menu/donat/meises_pink.png'],
        ['name' => 'Meises Taro', 'price' => '7k', 'desc' => '(Potato donut, buttercream, taro meises)', 'img' => 'menu/donat/meises_taro.png'],
        ['name' => 'Glaze Choco', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, chocolate meises)', 'img' => 'menu/donat/glaze_choco.png'],
        ['name' => 'Tiramisu', 'price' => '8k', 'desc' => '(Potato donut, glaze tiramisu)', 'img' => 'menu/donat/tiramisu.png'],
        ['name' => 'Crumb Matcha', 'price' => '8k', 'desc' => '(Potato donut, glaze matcha, matcha crumb)', 'img' => 'menu/donat/crumb_matcha.png'],
        ['name' => 'Crumb Velvet', 'price' => '8k', 'desc' => '(Potato donut, glaze white, velvet crumb)', 'img' => 'menu/donat/crumb_velvet.png'],
        ['name' => 'Spikel Choco', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, choco stick, sprinkle)', 'img' => 'menu/donat/spikel_choco.png'],
        ['name' => 'Peanut', 'price' => '8k', 'desc' => '(Potato donut, buttercream, crushed peanut)', 'img' => 'menu/donat/peanut.png'],
        ['name' => 'Choco Mint', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, mint meises)', 'img' => 'menu/donat/choco_mint.png'],
        ['name' => 'Marshmallow', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, marshmallow, sprinkle)', 'img' => 'menu/donat/marshmallow.png'],
        ['name' => 'Glaze Strawberry', 'price' => '8k', 'desc' => '(Potato donut, glaze strawberry, colorful meises)', 'img' => 'menu/donat/glaze_strawberry.png'],
        ['name' => 'Landak', 'price' => '12k', 'desc' => '(Potato donut, glaze dark choco, choco chips)', 'img' => 'menu/donat/landak.png'],
        ['name' => 'Cheezy', 'price' => '12k', 'desc' => '(Potato donut, crunchy cheese spread, cheese slice)', 'img' => 'menu/donat/cheezy.png'],
        ['name' => 'Abon', 'price' => '15k', 'desc' => '(Potato donut, mayonaise, real beef floss)', 'img' => 'menu/donat/abon.png'],
        ['name' => 'Almond', 'price' => '12k', 'desc' => '(Potato donut, glaze white, roasted slice almond)', 'img' => 'menu/donat/almond.png'],
        ['name' => 'Choco Rainbow', 'price' => '12k', 'desc' => '(Potato donut, glaze dark chocolate, roasted slice almond)', 'img' => 'menu/donat/choco_rainbow.png'],
        ['name' => 'Chocolate', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, chocolate filling)', 'img' => 'menu/donat/chocolate.png'],
        ['name' => 'Vanilla', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, vanilla filling)', 'img' => 'menu/donat/vanilla.png'],
        ['name' => 'Matcha', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, matcha filling)', 'img' => 'menu/donat/matcha.png'],
        ['name' => 'Strawberry', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, strawberry filling)', 'img' => 'menu/donat/strawberry.png'],
        ['name' => 'Lotus Crunchy', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, lotus biscuit, choco crunchy filling)', 'img' => 'menu/donat/lotus_crunchy.png'],
        ['name' => 'Blueberry', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, blueberry filling)', 'img' => 'menu/donat/blueberry.png'],
        ['name' => 'Cookies N Cream', 'price' => '15k', 'desc' => '(Potato donut, white chocolate, oreo crumb)', 'img' => 'menu/donat/cookies_n_cream.png'],
        ['name' => 'Nutty Choco', 'price' => '15k', 'desc' => '(Potato donut, milk chocolate, cashew)', 'img' => 'menu/donat/nutty_choco.png'],
        ['name' => 'Creme Brulee', 'price' => '15k', 'desc' => '(Potato donut, burnt caramelize, vanilla filling)', 'img' => 'menu/donat/creme_brulee.png'],
        ['name' => 'Marble Blue', 'price' => '15k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/marble_blue.png'],
        ['name' => 'Choco Almond', 'price' => '15k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/choco_almond.png'],
        ['name' => 'Strawberry Cheesecake', 'price' => '18k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/strawberry_cheesecake.png'],
        ['name' => 'Choco Pistachio', 'price' => '35k', 'desc' => '(Pre order - Potato donut, chocolate kunafa, pistachio)', 'img' => 'menu/donat/choco_pistachio.png'],
    ];

    $drinks = [
        ['name' => 'Kopsu Sejahtera', 'price' => '25k', 'desc' => '(Double espresso, fresh milk, creme sauce)', 'img' => 'menu/minuman/kopsu_sejahtera.png'],
        ['name' => 'Kopsu Nera', 'price' => '23k', 'desc' => '(Single espresso, fresh milk, palm sugar)', 'img' => 'menu/minuman/kopsu_nera.png'],
        ['name' => 'Kopsu Karamel', 'price' => '25k', 'desc' => '(Single espresso, fresh milk, caramel sauce, caramel flavour)', 'img' => 'menu/minuman/kopsu_karamel.png'],
        ['name' => 'Kopsu Kokoa', 'price' => '25k', 'desc' => '(Single espresso, fresh milk, chocolate sauce, vanilla flavour)', 'img' => 'menu/minuman/kopsu_kokoa.png'],
        ['name' => 'Matcha Latte', 'price' => '31k', 'desc' => '(Fresh milk, whisked matcha)', 'img' => 'menu/minuman/matcha_latte.png'],
        ['name' => 'Usucha', 'price' => '27k', 'desc' => '(Water, whisked matcha)', 'img' => 'menu/minuman/usucha.png'],
        ['name' => 'Matcha Berry Pop', 'price' => '37k', 'desc' => '(Fresh milk, whisked matcha powder, strawberry jam)', 'img' => 'menu/minuman/matcha_berry_pop.png'],
        ['name' => 'Salted Strawberry', 'price' => '25k', 'desc' => '(Fresh milk, strawberry jam, salted caramel)', 'img' => 'menu/minuman/salted_strawberry.png'],
        ['name' => 'White O Crumb', 'price' => '27k', 'desc' => '(Fresh milk, oreo crumb, vanilla flavour)', 'img' => 'menu/minuman/white_o_crumb.png'],
        ['name' => 'Nutty Choco', 'price' => '27k', 'desc' => '(Fresh milk, chocolate sauce, hazelnut flavour)', 'img' => 'menu/minuman/nutty_choco.png'],
        ['name' => 'Sun Appears', 'price' => '27k', 'desc' => '(Orange juice, hibiscus tea, soda, mojito flavour)', 'img' => 'menu/minuman/sun_appears.png'],
        ['name' => 'Honey Berrycano', 'price' => '27k', 'desc' => '(Single espresso, strawberry jam, honey flavour)', 'img' => 'menu/minuman/honey_berrycano.png'],
        ['name' => 'Fushion Cocopresso', 'price' => '25k', 'desc' => '(Single espresso, coconut water)', 'img' => 'menu/minuman/fushion_cocopresso.png'],
        ['name' => 'Americano / Longblack', 'price' => '21k', 'desc' => '(Water, espresso)', 'img' => 'menu/minuman/americano.png'],
        ['name' => 'Cafe Latte', 'price' => '23k', 'desc' => '(Fresh milk, single espresso)', 'img' => 'menu/minuman/cafe_latte.png'],
        ['name' => 'Magic', 'price' => '29k', 'desc' => '(Fresh milk, double ristretto)', 'img' => 'menu/minuman/magic.png'],
        ['name' => 'Cappucino', 'price' => '23k', 'desc' => '(Fresh milk, single espresso, milk foam, choco powder)', 'img' => 'menu/minuman/cappucino.png'],
        ['name' => 'Aceh Gayo Wine', 'price' => '31k', 'desc' => '(Grape, citrus, sweet aroma of fermented fruit)', 'img' => 'menu/minuman/aceh_gayo_wine.png'],
        ['name' => 'Sidikalang', 'price' => '31k', 'desc' => '(Chocolate, spices, and nuts, not acidic)', 'img' => 'menu/minuman/sidikalang.png'],
        ['name' => 'Toraja Pulu Pulu', 'price' => '31k', 'desc' => '(Caramel, sweet spices, lime, balanced character)', 'img' => 'menu/minuman/toraja_pulu_pulu.png'],
        ['name' => 'Kopsu Sejahtera 1L', 'price' => '89k', 'desc' => '(1L of Kopsu Sejahtera)', 'img' => 'menu/minuman/kopsu_1L_botol.png'],
        ['name' => 'Mineral Water', 'price' => '10k', 'desc' => '(Water)', 'img' => 'menu/minuman/mineral_water.png'],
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
                <a href="#" class="shrink-0">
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

                    <a href="#menu" class="hover:opacity-75 transition">Menu</a>
                    <a href="#outlet" class="hover:opacity-75 transition">Outlet</a>
                </nav>
            </div>

            <!-- Kanan: Order Now + Mobile Menu Button -->
            <div class="flex items-center gap-4">
                <a href="<?php echo e($links['whatsapp']); ?>" target="_blank" rel="noopener noreferrer"
                   class="bg-sejahtera hover:bg-sejahtera-dark text-white text-base md:text-lg font-semibold px-7 md:px-9 py-2 rounded-full transition shadow-sm">
                    Order Now
                </a>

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
            <a href="#menu" class="block py-1 hover:opacity-75">Menu</a>
            <a href="#our-place" class="block py-1 hover:opacity-75">Our Place</a>
            <a href="#outlet" class="block py-1 hover:opacity-75">Outlet</a>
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

            <a href="<?php echo e($links['whatsapp']); ?>" target="_blank" rel="noopener noreferrer"
               class="mt-10 inline-flex items-center gap-3 bg-sejahtera hover:bg-sejahtera-dark text-white text-lg font-semibold px-7 py-2.5 rounded-full transition shadow-lg">
                <!-- WhatsApp Icon -->
                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1.016-.328-1.75-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.672-1.266-3.188s.797-2.266 1.078-2.578c.281-.313.625-.391.828-.391.203 0 .406 0 .594.016.188.016.438-.078.688.531.25.609.859 2.109.938 2.266.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.328.328-.141.641.188.313.828 1.375 1.781 2.219 1.234 1.094 2.266 1.438 2.578 1.594.313.156.5.141.688-.078.188-.219.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/>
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

    <!-- ==================== MENU SECTION ==================== -->
    <section id="menu" class="max-w-6xl mx-auto px-6 md:px-10 py-10 scroll-mt-24">
        <!-- Header Menu -->
        <div class="text-center mb-10">
            <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mb-5"></div>
            <h2 class="text-4xl md:text-5xl font-bold text-sejahtera">Menu</h2>
            <div class="w-56 md:w-72 h-[2px] bg-sejahtera mx-auto mt-5"></div>
        </div>

        <!-- SUBSECTION: DOUGHNUT -->
        <div class="mb-16">
            <h3 class="text-2xl md:text-3xl font-semibold text-center text-sejahtera mb-10">Doughnut</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <?php $__currentLoopData = $doughnuts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border-[1.5px] border-sejahtera rounded-[28px] px-5 py-6 text-center flex flex-col justify-between select-none">
                        <div class="relative flex items-center justify-center mb-3 pt-1">
                            <img src="<?php echo e(asset('assets/images/' . $item['img'])); ?>" alt="<?php echo e($item['name']); ?>" loading="lazy"
                                 class="w-28 h-28 object-cover rounded-2xl">
                            <span class="absolute right-1 bottom-0 text-2xl md:text-3xl font-bold text-sejahtera rotate-6">
                                <?php echo e($item['price']); ?>

                            </span>
                        </div>

                        <div>
                            <h4 class="text-2xl font-bold text-sejahtera leading-tight"><?php echo e($item['name']); ?></h4>
                            <p class="text-xs md:text-sm text-sejahtera/90 mt-2 leading-snug">
                                <?php echo e($item['desc']); ?>

                            </p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Garis Pemisah Doughnut & Drinks -->
        <div class="w-56 md:w-72 h-[2px] bg-sejahtera mx-auto my-12"></div>

        <!-- SUBSECTION: DRINKS -->
        <div>
            <h3 class="text-2xl md:text-3xl font-semibold text-center text-sejahtera mb-10">Drinks</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <?php $__currentLoopData = $drinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border-[1.5px] border-sejahtera rounded-[28px] px-5 py-6 text-center flex flex-col justify-between select-none">
                        <div class="relative flex items-center justify-center mb-3 pt-1">
                            <img src="<?php echo e(asset('assets/images/' . $item['img'])); ?>" alt="<?php echo e($item['name']); ?>" loading="lazy"
                                 class="w-24 h-32 object-cover rounded-2xl">
                            <span class="absolute right-0 bottom-1 text-2xl md:text-3xl font-bold text-sejahtera rotate-6">
                                <?php echo e($item['price']); ?>

                            </span>
                        </div>

                        <div>
                            <h4 class="text-2xl font-bold text-sejahtera leading-tight"><?php echo e($item['name']); ?></h4>
                            <p class="text-xs md:text-sm text-sejahtera/90 mt-2 leading-snug">
                                <?php echo e($item['desc']); ?>

                            </p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- ==================== OUR PLACE SECTION ==================== -->
    <?php if(count($placePhotos) > 0): ?>
    <section id="our-place" class="w-full py-12 scroll-mt-24 overflow-hidden">
        <!-- Garis Pemisah & Judul -->
        <div class="text-center px-6 mb-10">
            <div class="w-72 md:w-96 h-[2px] bg-sejahtera mx-auto mb-8"></div>
            <h2 class="text-4xl md:text-5xl font-bold text-sejahtera">Our Place</h2>
        </div>

        <!-- Carousel 3 Foto (Kiri redup - Tengah cerah - Kanan redup) -->
        <div class="max-w-[1440px] mx-auto flex items-center justify-center select-none">

            <!-- Foto Kiri (Brightness diturunkan + Tombol Panah Kiri) -->
            <div id="placeLeftWrapper" class="relative w-[20%] sm:w-[27%] h-[230px] sm:h-[300px] md:h-[380px] overflow-hidden cursor-pointer group">
                <img id="placePrevImg" src="" alt="Foto Toko Sebelumnya"
                     class="w-full h-full object-cover brightness-50 transition-all duration-300 group-hover:brightness-[0.65]">

                <button id="placePrevBtn" type="button" aria-label="Foto sebelumnya"
                        class="absolute top-1/2 -translate-y-1/2 right-3 sm:right-6 md:right-8 z-20 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white text-stone-800 shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <!-- Foto Tengah (Aktif / Brightness Normal) -->
            <div class="relative w-[60%] sm:w-[46%] h-[300px] sm:h-[390px] md:h-[490px] overflow-hidden z-10 shadow-xl bg-stone-200">
                <img id="placeCurrentImg" src="" alt="Suasana Sejahtera Doughnut"
                     class="w-full h-full object-cover brightness-100 transition-opacity duration-300">
            </div>

            <!-- Foto Kanan (Brightness diturunkan + Tombol Panah Kanan) -->
            <div id="placeRightWrapper" class="relative w-[20%] sm:w-[27%] h-[230px] sm:h-[300px] md:h-[380px] overflow-hidden cursor-pointer group">
                <img id="placeNextImg" src="" alt="Foto Toko Berikutnya"
                     class="w-full h-full object-cover brightness-50 transition-all duration-300 group-hover:brightness-[0.65]">

                <button id="placeNextBtn" type="button" aria-label="Foto berikutnya"
                        class="absolute top-1/2 -translate-y-1/2 left-3 sm:left-6 md:left-8 z-20 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white text-stone-800 shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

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
                    <a href="<?php echo e($links['whatsapp']); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-cream text-sejahtera text-sm font-semibold px-6 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1.016-.328-1.75-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.672-1.266-3.188s.797-2.266 1.078-2.578c.281-.313.625-.391.828-.391.203 0 .406 0 .594.016.188.016.438-.078.688.531.25.609.859 2.109.938 2.266.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.328.328-.141.641.188.313.828 1.375 1.781 2.219 1.234 1.094 2.266 1.438 2.578 1.594.313.156.5.141.688-.078.188-.219.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/>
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

        // 3. Our Place Carousel Logic
        const placePhotos = <?php echo json_encode($placePhotos, 15, 512) ?>;

        if (placePhotos.length > 0) {
            let currentPlaceIndex = placePhotos.length > 1 ? 1 : 0;

            const prevImg = document.getElementById('placePrevImg');
            const currentImg = document.getElementById('placeCurrentImg');
            const nextImg = document.getElementById('placeNextImg');
            const prevBtn = document.getElementById('placePrevBtn');
            const nextBtn = document.getElementById('placeNextBtn');
            const leftWrapper = document.getElementById('placeLeftWrapper');
            const rightWrapper = document.getElementById('placeRightWrapper');

            function renderPlaceCarousel(withFade = false) {
                const total = placePhotos.length;
                const prevIndex = (currentPlaceIndex - 1 + total) % total;
                const nextIndex = (currentPlaceIndex + 1) % total;

                if (withFade) {
                    currentImg.classList.add('opacity-60');
                    setTimeout(() => {
                        prevImg.src = placePhotos[prevIndex];
                        currentImg.src = placePhotos[currentPlaceIndex];
                        nextImg.src = placePhotos[nextIndex];
                        currentImg.classList.remove('opacity-60');
                    }, 120);
                } else {
                    prevImg.src = placePhotos[prevIndex];
                    currentImg.src = placePhotos[currentPlaceIndex];
                    nextImg.src = placePhotos[nextIndex];
                }
            }

            function showPrevPlace() {
                currentPlaceIndex = (currentPlaceIndex - 1 + placePhotos.length) % placePhotos.length;
                renderPlaceCarousel(true);
            }

            function showNextPlace() {
                currentPlaceIndex = (currentPlaceIndex + 1) % placePhotos.length;
                renderPlaceCarousel(true);
            }

            // Tombol panah & klik foto samping kiri/kanan sama-sama berfungsi
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                showPrevPlace();
            });

            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                showNextPlace();
            });

            leftWrapper.addEventListener('click', showPrevPlace);
            rightWrapper.addEventListener('click', showNextPlace);

            // Render awal saat halaman dibuka
            renderPlaceCarousel(false);
        }
    </script>
</body>
</html><?php /**PATH C:\Users\ELclrfl\Tubes PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/home.blade.php ENDPATH**/ ?>