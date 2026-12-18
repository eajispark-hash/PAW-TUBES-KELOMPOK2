<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Keranjang &amp; Check Out - Sejahtera Doughnut</title>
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
    $formatRupiah = fn (int $amount) => 'Rp ' . number_format($amount, 0, ',', '.');
?>

<body class="bg-cream text-sejahtera font-serif antialiased selection:bg-sejahtera selection:text-white min-h-screen flex flex-col">

    <!-- ==================== NAVBAR ==================== -->
    <header class="bg-cream/95 backdrop-blur-sm sticky top-0 z-50 border-b border-sejahtera/10">
        <div class="max-w-7xl mx-auto px-6 md:px-10 h-14 flex items-center justify-between">
            <div class="flex items-center gap-6 md:gap-12">
                <a href="<?php echo e(route('home')); ?>" class="shrink-0">
                    <img src="<?php echo e(asset('assets/images/logo-sejahtera.png')); ?>" alt="Sejahtera Doughnut Logo" class="h-9 md:h-10 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-10 lg:gap-12 text-sm md:text-base font-bold text-sejahtera">
                    <a href="<?php echo e(route('home')); ?>" class="hover:opacity-75 transition">Home</a>
                    <a href="<?php echo e(route('menu')); ?>" class="hover:opacity-75 transition">Menu</a>
                    <a href="<?php echo e(route('home')); ?>#outlet" class="hover:opacity-75 transition">Outlet</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('menu')); ?>"
                   class="bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold px-5 md:px-6 py-1.5 rounded-full transition shadow-sm">
                    Order Now
                </a>

                <?php echo $__env->make('partials.cart-nav-button', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.auth-nav-buttons', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <button id="mobileMenuBtn" type="button" class="md:hidden p-1.5 text-sejahtera focus:outline-none" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden md:hidden bg-cream border-t border-sejahtera/15 px-6 py-3 space-y-2 text-sm font-bold">
            <a href="<?php echo e(route('home')); ?>" class="block py-1 hover:opacity-75">Home</a>
            <a href="<?php echo e(route('menu')); ?>" class="block py-1 hover:opacity-75">Menu</a>
            <a href="<?php echo e(route('home')); ?>#outlet" class="block py-1 hover:opacity-75">Outlet</a>
            <?php echo $__env->make('partials.auth-mobile-links', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </header>

    <!-- ==================== HEADER BIRU & TAB TRANSAKSI ==================== -->
    <section class="bg-sejahtera text-white py-8 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold tracking-wide">
                <?php echo e($activeTab === 'success' ? 'Konfirmasi Pesanan' : 'Transaksi Pesanan'); ?>

            </h1>
            <div class="w-64 md:w-80 h-[2px] bg-white/90 mx-auto mt-3 mb-6"></div>

            <?php if($activeTab !== 'success'): ?>
                <div class="inline-flex items-center bg-white/15 p-1.5 rounded-full gap-2">
                    <button id="tabBtnKeranjang" type="button"
                            class="tab-switch-btn px-6 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'keranjang' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>"
                            data-tab="keranjang">
                        Keranjang (<?php echo e($cart['total_qty']); ?>)
                    </button>
                    <button id="tabBtnCheckout" type="button"
                            class="tab-switch-btn px-6 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'checkout' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>"
                            data-tab="checkout">
                        Check Out
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-6 md:px-10 py-10">

        <?php if(session('error')): ?>
            <div class="mb-6 bg-red-50 border border-red-300 text-red-800 rounded-2xl px-5 py-3.5 text-sm font-sans font-semibold">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-6 bg-red-50 border border-red-300 text-red-800 rounded-2xl px-5 py-3.5 text-sm font-sans">
                <ul class="list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($activeTab === 'success' && $order): ?>
            <?php
                $receiptData = [
                    'order_number' => $order->order_number,
                    'created_at' => $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone ?: '-',
                    'order_type' => $order->order_type,
                    'payment_method' => $order->payment_method,
                    'notes' => $order->notes,
                    'status' => $order->status,
                    'total_items' => $order->total_items,
                    'total_price' => $order->total_price,
                    'logo_url' => asset('assets/images/logo-sejahtera.png'),
                    'items' => $order->items->map(fn ($item) => [
                        'name' => $item->menu_name,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'subtotal' => $item->subtotal,
                        'options' => array_values($item->options ?? []),
                    ])->values(),
                ];
            ?>
            <!-- ==================== PANEL 3: PESANAN BERHASIL ==================== -->
            <div id="orderReceiptContainer"
                 data-order='<?php echo json_encode($receiptData, 15, 512) ?>'
                 class="border-2 border-sejahtera rounded-[28px] p-6 md:p-10 bg-white/70 shadow-sm">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <div class="w-16 h-16 rounded-full bg-green-100 text-green-700 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span class="inline-block px-4 py-1 rounded-full bg-green-100 text-green-800 text-xs font-sans font-bold uppercase tracking-wider mb-3">
                        Pesanan Berhasil
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-sejahtera">Terima Kasih, <?php echo e($order->customer_name); ?>!</h2>
                    <p class="text-sm md:text-base text-sejahtera/80 mt-2">
                        Pesanan kamu telah tercatat dan sedang kami proses.
                    </p>

                    <div class="mt-6 bg-sejahtera text-white rounded-2xl py-4 px-6 inline-block shadow-md">
                        <div class="text-xs font-sans uppercase tracking-widest text-white/80">Nomor Pesanan</div>
                        <div id="orderNumberDisplay" class="text-2xl md:text-3xl font-sans font-extrabold tracking-wider mt-1">
                            <?php echo e($order->order_number); ?>

                        </div>
                    </div>
                </div>

                <!-- Info Pemesan -->
                <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4 border-y border-sejahtera/15 py-5 mb-7 text-sm">
                    <div>
                        <div class="text-xs font-sans text-sejahtera/60 uppercase font-bold">Nama Pemesan</div>
                        <div class="font-bold mt-0.5"><?php echo e($order->customer_name); ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-sans text-sejahtera/60 uppercase font-bold">No. WhatsApp / HP</div>
                        <div class="font-bold mt-0.5"><?php echo e($order->customer_phone ?: '-'); ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-sans text-sejahtera/60 uppercase font-bold">Jenis Pesanan</div>
                        <div class="font-bold mt-0.5"><?php echo e($order->order_type); ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-sans text-sejahtera/60 uppercase font-bold">Metode Pembayaran</div>
                        <div class="font-bold mt-0.5"><?php echo e($order->payment_method); ?></div>
                    </div>
                </div>

                <?php if($order->notes): ?>
                    <div class="mb-6 bg-cream border border-sejahtera/20 rounded-2xl px-4 py-3 text-sm">
                        <span class="font-sans font-bold text-xs uppercase text-sejahtera/70">Catatan:</span>
                        <span class="ml-1"><?php echo e($order->notes); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Daftar Item Pesanan -->
                <h3 class="text-xl font-bold mb-4">Pesanan yang Dipesan</h3>
                <div class="space-y-3 mb-6">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between gap-4 border border-sejahtera/20 rounded-2xl p-3.5 bg-cream/60">
                            <div class="flex items-center gap-4">
                                <img src="<?php echo e(asset('assets/images/' . $item->menu_img)); ?>" alt="<?php echo e($item->menu_name); ?>"
                                     class="w-14 h-14 object-cover rounded-xl border border-sejahtera/15 bg-white shrink-0">
                                <div>
                                    <div class="font-bold text-lg leading-tight"><?php echo e($item->menu_name); ?></div>
                                    <div class="text-xs font-sans text-sejahtera/75 mt-0.5">
                                        <?php echo e($item->quantity); ?>x &times; <?php echo e($formatRupiah($item->unit_price)); ?>

                                    </div>
                                    <?php if(!empty($item->options)): ?>
                                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                                            <?php $__currentLoopData = $item->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="inline-block bg-sejahtera/10 text-sejahtera text-[11px] font-sans font-semibold px-2.5 py-0.5 rounded-full">
                                                    <?php echo e($opt); ?>

                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="font-sans font-bold text-base shrink-0">
                                <?php echo e($formatRupiah($item->subtotal)); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Total -->
                <div class="flex items-center justify-between border-t-2 border-sejahtera pt-4 mb-8">
                    <div>
                        <div class="text-sm font-sans text-sejahtera/70">Total (<?php echo e($order->total_items); ?> item)</div>
                        <div class="text-2xl font-bold">Total Pembayaran</div>
                    </div>
                    <div class="text-2xl md:text-3xl font-sans font-extrabold text-sejahtera">
                        <?php echo e($formatRupiah($order->total_price)); ?>

                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">
                    <button id="downloadReceiptBtn" type="button"
                            class="inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white font-semibold px-6 py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                        </svg>
                        <span>Download Receipt (PNG)</span>
                    </button>
                    <button id="previewReceiptBtn" type="button"
                            class="inline-flex items-center gap-2 border border-sejahtera text-sejahtera hover:bg-sejahtera/10 font-semibold px-6 py-2.5 rounded-full transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Preview Receipt</span>
                    </button>
                    <a href="<?php echo e(route('menu')); ?>"
                       class="bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold px-6 py-2.5 rounded-full transition shadow-sm">
                        Pesan Menu Lagi
                    </a>
                    <a href="<?php echo e(route('home')); ?>"
                       class="border border-sejahtera text-sejahtera hover:bg-sejahtera/10 font-semibold px-6 py-2.5 rounded-full transition">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Modal Preview Receipt -->
            <div id="receiptPreviewModal" class="hidden fixed inset-0 z-[100] bg-black/55 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-cream border-2 border-sejahtera rounded-[28px] max-w-lg w-full p-5 md:p-6 shadow-2xl relative max-h-[90vh] flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-sejahtera">Preview Receipt</h3>
                        <button id="closeReceiptPreviewBtn" type="button" aria-label="Tutup preview"
                                class="w-8 h-8 rounded-full hover:bg-sejahtera/10 flex items-center justify-center text-sejahtera transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="overflow-y-auto rounded-2xl border border-sejahtera/20 bg-white p-2 mb-4 flex justify-center">
                        <img id="receiptPreviewImg" src="" alt="Receipt Pesanan" class="max-w-full h-auto rounded-xl">
                    </div>
                    <button id="modalDownloadReceiptBtn" type="button"
                            class="w-full inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white font-semibold py-2.5 rounded-full transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                        </svg>
                        <span>Download PNG</span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <!-- ==================== PANEL 1: TAB KERANJANG ==================== -->
            <section id="panelKeranjang" class="<?php echo e($activeTab === 'keranjang' ? '' : 'hidden'); ?>">
                <!-- Empty State Keranjang Kosong -->
                <div id="keranjangEmptyState" class="<?php echo e(count($cart['items']) === 0 ? '' : 'hidden'); ?> border-[1.5px] border-sejahtera rounded-[28px] py-16 px-6 text-center bg-white/50">
                    <div class="w-20 h-20 rounded-full bg-sejahtera/10 text-sejahtera flex items-center justify-center mx-auto mb-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-sejahtera">Keranjang Kamu Masih Kosong</h2>
                    <p class="text-sm md:text-base text-sejahtera/80 mt-2 max-w-md mx-auto">
                        Belum ada donat atau minuman yang dipilih. Yuk pilih menu favoritmu terlebih dahulu!
                    </p>
                    <a href="<?php echo e(route('menu')); ?>"
                       class="mt-6 inline-block bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold px-8 py-2.5 rounded-full transition shadow-sm">
                        Lihat Semua Menu
                    </a>
                </div>

                <div id="keranjangContentGrid" class="<?php echo e(count($cart['items']) > 0 ? '' : 'hidden'); ?> grid lg:grid-cols-12 gap-8 items-start">
                    <!-- Daftar Produk di Keranjang -->
                    <div id="keranjangItemsList" class="lg:col-span-8 space-y-4">
                        <?php $__currentLoopData = $cart['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="cart-item-row border-[1.5px] border-sejahtera rounded-[24px] p-4 md:p-5 bg-white/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                                 data-key="<?php echo e($item['key']); ?>">
                                <div class="flex items-center gap-4">
                                    <img src="<?php echo e(asset('assets/images/' . $item['img'])); ?>" alt="<?php echo e($item['name']); ?>"
                                         class="w-20 h-20 object-cover rounded-2xl border border-sejahtera/15 bg-white shrink-0">
                                    <div>
                                        <span class="text-[11px] font-sans font-bold uppercase tracking-wider text-sejahtera/60">
                                            <?php echo e($item['category'] === 'drink' ? 'Drink' : 'Doughnut'); ?>

                                        </span>
                                        <h3 class="text-xl font-bold leading-tight"><?php echo e($item['name']); ?></h3>
                                        <p class="text-sm font-sans font-semibold text-sejahtera/85 mt-0.5">
                                            <?php echo e($formatRupiah($item['unit_price'])); ?> (<?php echo e($item['price_label']); ?>)
                                        </p>

                                        <?php if($item['category'] === 'drink'): ?>
                                            <div class="flex flex-wrap gap-1.5 mt-2">
                                                <?php if($item['ice']): ?>
                                                    <span class="inline-block bg-sejahtera/10 text-sejahtera text-xs font-sans font-semibold px-2.5 py-0.5 rounded-full">
                                                        <?php echo e($item['ice']); ?>

                                                    </span>
                                                <?php endif; ?>
                                                <?php if($item['sugar']): ?>
                                                    <span class="inline-block bg-sejahtera/10 text-sejahtera text-xs font-sans font-semibold px-2.5 py-0.5 rounded-full">
                                                        <?php echo e($item['sugar']); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3">
                                    <div class="cart-item-subtotal text-lg font-sans font-extrabold">
                                        <?php echo e($formatRupiah($item['subtotal'])); ?>

                                    </div>

                                    <div class="flex items-center gap-2">
                                        <form action="<?php echo e(route('cart.update')); ?>" method="POST" class="cart-update-form inline-flex items-center border border-sejahtera rounded-full px-2 py-0.5 gap-2 bg-cream">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="key" value="<?php echo e($item['key']); ?>">
                                            <button type="submit" name="quantity" value="<?php echo e($item['quantity'] - 1); ?>"
                                                    class="cart-qty-minus w-6 h-6 font-bold text-base hover:opacity-70" aria-label="Kurangi jumlah">
                                                -
                                            </button>
                                            <span class="cart-qty-text font-sans font-bold text-sm min-w-[18px] text-center"><?php echo e($item['quantity']); ?></span>
                                            <button type="submit" name="quantity" value="<?php echo e($item['quantity'] + 1); ?>"
                                                    class="cart-qty-plus w-6 h-6 font-bold text-base hover:opacity-70" aria-label="Tambah jumlah">
                                                +
                                            </button>
                                        </form>

                                        <form action="<?php echo e(route('cart.remove')); ?>" method="POST" class="cart-remove-form">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <input type="hidden" name="key" value="<?php echo e($item['key']); ?>">
                                            <button type="submit" title="Hapus item"
                                                    class="p-1.5 text-red-700 hover:bg-red-50 rounded-full transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Ringkasan Keranjang -->
                    <div class="lg:col-span-4 border-[1.5px] border-sejahtera rounded-[24px] p-6 bg-white/75 sticky top-20">
                        <h2 class="text-2xl font-bold mb-4">Ringkasan</h2>
                        <div class="space-y-2.5 text-sm border-b border-sejahtera/15 pb-4 mb-4">
                            <div class="flex justify-between">
                                <span class="text-sejahtera/80">Total Item</span>
                                <span id="keranjangTotalQty" class="font-sans font-bold"><?php echo e($cart['total_qty']); ?> pcs</span>
                            </div>
                            <div class="flex justify-between text-base">
                                <span class="font-bold">Total Harga</span>
                                <span id="keranjangTotalPrice" class="font-sans font-extrabold text-lg"><?php echo e($formatRupiah($cart['total_price'])); ?></span>
                            </div>
                        </div>

                        <button type="button" data-go-tab="checkout"
                                class="go-tab-btn w-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold py-2.5 rounded-full transition shadow-sm mb-3">
                            Lanjut ke Check Out
                        </button>

                        <a href="<?php echo e(route('menu')); ?>"
                           class="block text-center w-full border border-sejahtera text-sejahtera hover:bg-sejahtera/10 font-semibold py-2 rounded-full transition text-sm mb-3">
                            + Tambah Menu Lain
                        </a>

                        <form action="<?php echo e(route('cart.clear')); ?>" method="POST" class="cart-clear-form">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="w-full text-center text-xs font-sans font-bold text-red-700 hover:underline py-1">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- ==================== PANEL 2: TAB CHECK OUT ==================== -->
            <section id="panelCheckout" class="<?php echo e($activeTab === 'checkout' ? '' : 'hidden'); ?>">
                <div id="checkoutEmptyState" class="<?php echo e(count($cart['items']) === 0 ? '' : 'hidden'); ?> border-[1.5px] border-sejahtera rounded-[28px] py-14 px-6 text-center bg-white/50">
                    <h2 class="text-2xl md:text-3xl font-bold text-sejahtera">Belum Ada Item untuk Check Out</h2>
                    <p class="text-sm md:text-base text-sejahtera/80 mt-2">
                        Tambahkan menu ke keranjang terlebih dahulu sebelum melakukan check out.
                    </p>
                    <a href="<?php echo e(route('menu')); ?>"
                       class="mt-6 inline-block bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold px-8 py-2.5 rounded-full transition shadow-sm">
                        Pilih Menu
                    </a>
                </div>

                <div id="checkoutContentGrid" class="<?php echo e(count($cart['items']) > 0 ? '' : 'hidden'); ?> grid lg:grid-cols-12 gap-8 items-start">
                        <!-- Form Check Out -->
                        <div class="lg:col-span-7 border-[1.5px] border-sejahtera rounded-[28px] p-6 md:p-8 bg-white/75">
                            <h2 class="text-2xl md:text-3xl font-bold mb-6">Data Pemesan</h2>

                            <form action="<?php echo e(route('cart.checkout')); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>

                                <div>
                                    <label for="customer_name" class="block text-sm font-sans font-bold mb-1.5">
                                        Nama Pemesan <span class="text-red-600">*</span>
                                    </label>
                                    <input id="customer_name" name="customer_name" type="text" required
                                           value="<?php echo e(old('customer_name', auth()->user()?->name)); ?>"
                                           placeholder="Masukkan nama kamu"
                                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                                </div>

                                <div>
                                    <label for="customer_phone" class="block text-sm font-sans font-bold mb-1.5">
                                        Nomor WhatsApp / HP
                                    </label>
                                    <input id="customer_phone" name="customer_phone" type="text"
                                           value="<?php echo e(old('customer_phone')); ?>"
                                           placeholder="Contoh: 08123456789"
                                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="order_type" class="block text-sm font-sans font-bold mb-1.5">
                                            Jenis Pesanan
                                        </label>
                                        <select id="order_type" name="order_type"
                                                class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                                            <option value="Take Away" <?php echo e(old('order_type') === 'Take Away' ? 'selected' : ''); ?>>Take Away</option>
                                            <option value="Dine In" <?php echo e(old('order_type') === 'Dine In' ? 'selected' : ''); ?>>Dine In</option>
                                            <option value="Delivery" <?php echo e(old('order_type') === 'Delivery' ? 'selected' : ''); ?>>Delivery</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="payment_method" class="block text-sm font-sans font-bold mb-1.5">
                                            Metode Pembayaran
                                        </label>
                                        <select id="payment_method" name="payment_method"
                                                class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                                            <option value="Tunai" <?php echo e(old('payment_method') === 'Tunai' ? 'selected' : ''); ?>>Tunai</option>
                                            <option value="QRIS" <?php echo e(old('payment_method') === 'QRIS' ? 'selected' : ''); ?>>QRIS</option>
                                            <option value="Transfer Bank" <?php echo e(old('payment_method') === 'Transfer Bank' ? 'selected' : ''); ?>>Transfer Bank</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-sans font-bold mb-1.5">
                                        Catatan (Opsional)
                                    </label>
                                    <textarea id="notes" name="notes" rows="3"
                                              placeholder="Tambahkan catatan pesanan bila ada..."
                                              class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera"><?php echo e(old('notes')); ?></textarea>
                                </div>

                                <div class="pt-3 flex flex-wrap gap-3">
                                    <button type="button" data-go-tab="keranjang"
                                            class="go-tab-btn px-6 py-2.5 rounded-full border border-sejahtera text-sejahtera font-semibold text-sm hover:bg-sejahtera/10 transition">
                                        Kembali ke Keranjang
                                    </button>
                                    <button type="submit"
                                            class="flex-1 bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold py-2.5 px-6 rounded-full transition shadow-md">
                                        Konfirmasi &amp; Check Out
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Ringkasan Pesanan di Check Out -->
                        <div class="lg:col-span-5 border-[1.5px] border-sejahtera rounded-[28px] p-6 bg-white/75 sticky top-20">
                            <h3 class="text-2xl font-bold mb-4">Pesanan Kamu</h3>
                            <div id="checkoutItemsList" class="space-y-3 max-h-96 overflow-y-auto pr-1 mb-4">
                                <?php $__currentLoopData = $cart['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-start justify-between gap-3 border-b border-sejahtera/10 pb-3">
                                        <div class="flex items-start gap-3">
                                            <img src="<?php echo e(asset('assets/images/' . $item['img'])); ?>" alt="<?php echo e($item['name']); ?>"
                                                 class="w-12 h-12 object-cover rounded-xl border border-sejahtera/15 bg-white shrink-0">
                                            <div>
                                                <div class="font-bold leading-tight"><?php echo e($item['name']); ?></div>
                                                <div class="text-xs font-sans text-sejahtera/75">
                                                    <?php echo e($item['quantity']); ?>x &times; <?php echo e($formatRupiah($item['unit_price'])); ?>

                                                </div>
                                                <?php if($item['category'] === 'drink'): ?>
                                                    <div class="flex flex-wrap gap-1 mt-1">
                                                        <?php if($item['ice']): ?>
                                                            <span class="bg-sejahtera/10 text-sejahtera text-[10px] font-sans font-semibold px-2 py-0.5 rounded-full">
                                                                <?php echo e($item['ice']); ?>

                                                            </span>
                                                        <?php endif; ?>
                                                        <?php if($item['sugar']): ?>
                                                            <span class="bg-sejahtera/10 text-sejahtera text-[10px] font-sans font-semibold px-2 py-0.5 rounded-full">
                                                                <?php echo e($item['sugar']); ?>

                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="font-sans font-bold text-sm shrink-0">
                                            <?php echo e($formatRupiah($item['subtotal'])); ?>

                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t-2 border-sejahtera">
                                <div>
                                    <div id="checkoutTotalQty" class="text-xs font-sans text-sejahtera/70"><?php echo e($cart['total_qty']); ?> item</div>
                                    <div class="font-bold text-lg">Total Bayar</div>
                                </div>
                                <div id="checkoutTotalPrice" class="text-2xl font-sans font-extrabold">
                                    <?php echo e($formatRupiah($cart['total_price'])); ?>

                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        <?php endif; ?>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-sejahtera text-white py-10 mt-10">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <img src="<?php echo e(asset('assets/images/logo-sejahtera-darkmode.png')); ?>" alt="Sejahtera Darkmode Logo" class="h-12 w-auto object-contain">
            <p class="text-center sm:text-right text-white/90">
                &copy; <?php echo e(date('Y')); ?> Sejahtera Doughnut. Freshly Baked &amp; Coffee.
            </p>
        </div>
    </footer>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Switch tab Keranjang <-> Check Out
        const panelKeranjang = document.getElementById('panelKeranjang');
        const panelCheckout = document.getElementById('panelCheckout');
        const tabBtnKeranjang = document.getElementById('tabBtnKeranjang');
        const tabBtnCheckout = document.getElementById('tabBtnCheckout');

        function switchTab(targetTab) {
            if (!panelKeranjang || !panelCheckout) return;

            const isCheckout = targetTab === 'checkout';
            panelKeranjang.classList.toggle('hidden', isCheckout);
            panelCheckout.classList.toggle('hidden', !isCheckout);

            if (tabBtnKeranjang && tabBtnCheckout) {
                tabBtnKeranjang.classList.toggle('bg-white', !isCheckout);
                tabBtnKeranjang.classList.toggle('text-sejahtera', !isCheckout);
                tabBtnKeranjang.classList.toggle('shadow', !isCheckout);
                tabBtnKeranjang.classList.toggle('text-white', isCheckout);

                tabBtnCheckout.classList.toggle('bg-white', isCheckout);
                tabBtnCheckout.classList.toggle('text-sejahtera', isCheckout);
                tabBtnCheckout.classList.toggle('shadow', isCheckout);
                tabBtnCheckout.classList.toggle('text-white', !isCheckout);
            }

            const url = new URL(window.location.href);
            url.searchParams.set('tab', targetTab);
            window.history.replaceState({}, '', url);
        }

        document.querySelectorAll('.tab-switch-btn, .go-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab || btn.dataset.goTab;
                if (target) {
                    switchTab(target);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        // Update Keranjang tanpa refresh halaman (AJAX)
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const assetImagesBase = <?php echo json_encode(asset('assets/images'), 15, 512) ?> + '/';
        const updateUrl = <?php echo json_encode(route('cart.update'), 15, 512) ?>;
        const removeUrl = <?php echo json_encode(route('cart.remove'), 15, 512) ?>;
        const clearUrl = <?php echo json_encode(route('cart.clear'), 15, 512) ?>;

        const cartBadge = document.getElementById('cartBadge');
        const keranjangEmptyState = document.getElementById('keranjangEmptyState');
        const keranjangContentGrid = document.getElementById('keranjangContentGrid');
        const keranjangItemsList = document.getElementById('keranjangItemsList');
        const keranjangTotalQty = document.getElementById('keranjangTotalQty');
        const keranjangTotalPrice = document.getElementById('keranjangTotalPrice');

        const checkoutEmptyState = document.getElementById('checkoutEmptyState');
        const checkoutContentGrid = document.getElementById('checkoutContentGrid');
        const checkoutItemsList = document.getElementById('checkoutItemsList');
        const checkoutTotalQty = document.getElementById('checkoutTotalQty');
        const checkoutTotalPrice = document.getElementById('checkoutTotalPrice');

        function formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function escapeHTML(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderDrinkBadges(item, small = false) {
            if (item.category !== 'drink') return '';
            const cls = small
                ? 'bg-sejahtera/10 text-sejahtera text-[10px] font-sans font-semibold px-2 py-0.5 rounded-full'
                : 'inline-block bg-sejahtera/10 text-sejahtera text-xs font-sans font-semibold px-2.5 py-0.5 rounded-full';
            const wrapperCls = small ? 'flex flex-wrap gap-1 mt-1' : 'flex flex-wrap gap-1.5 mt-2';
            const badges = [];
            if (item.ice) badges.push(`<span class="${cls}">${escapeHTML(item.ice)}</span>`);
            if (item.sugar) badges.push(`<span class="${cls}">${escapeHTML(item.sugar)}</span>`);
            return badges.length ? `<div class="${wrapperCls}">${badges.join('')}</div>` : '';
        }

        function renderCartState(cart) {
            const items = cart?.items || [];
            const totalQty = Number(cart?.total_qty || 0);
            const totalPrice = Number(cart?.total_price || 0);
            const isEmpty = items.length === 0;

            if (cartBadge) {
                cartBadge.textContent = String(totalQty);
                cartBadge.classList.toggle('hidden', totalQty <= 0);
            }
            if (tabBtnKeranjang) {
                tabBtnKeranjang.textContent = `Keranjang (${totalQty})`;
            }

            keranjangEmptyState?.classList.toggle('hidden', !isEmpty);
            keranjangContentGrid?.classList.toggle('hidden', isEmpty);
            checkoutEmptyState?.classList.toggle('hidden', !isEmpty);
            checkoutContentGrid?.classList.toggle('hidden', isEmpty);

            if (keranjangTotalQty) keranjangTotalQty.textContent = `${totalQty} pcs`;
            if (keranjangTotalPrice) keranjangTotalPrice.textContent = formatRupiah(totalPrice);
            if (checkoutTotalQty) checkoutTotalQty.textContent = `${totalQty} item`;
            if (checkoutTotalPrice) checkoutTotalPrice.textContent = formatRupiah(totalPrice);

            if (keranjangItemsList) {
                keranjangItemsList.innerHTML = items.map(item => `
                    <div class="cart-item-row border-[1.5px] border-sejahtera rounded-[24px] p-4 md:p-5 bg-white/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                         data-key="${escapeHTML(item.key)}">
                        <div class="flex items-center gap-4">
                            <img src="${assetImagesBase}${escapeHTML(item.img)}" alt="${escapeHTML(item.name)}"
                                 class="w-20 h-20 object-cover rounded-2xl border border-sejahtera/15 bg-white shrink-0">
                            <div>
                                <span class="text-[11px] font-sans font-bold uppercase tracking-wider text-sejahtera/60">
                                    ${item.category === 'drink' ? 'Drink' : 'Doughnut'}
                                </span>
                                <h3 class="text-xl font-bold leading-tight">${escapeHTML(item.name)}</h3>
                                <p class="text-sm font-sans font-semibold text-sejahtera/85 mt-0.5">
                                    ${formatRupiah(item.unit_price)} (${escapeHTML(item.price_label)})
                                </p>
                                ${renderDrinkBadges(item, false)}
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3">
                            <div class="cart-item-subtotal text-lg font-sans font-extrabold">
                                ${formatRupiah(item.subtotal)}
                            </div>

                            <div class="flex items-center gap-2">
                                <form action="${updateUrl}" method="POST" class="cart-update-form inline-flex items-center border border-sejahtera rounded-full px-2 py-0.5 gap-2 bg-cream">
                                    <input type="hidden" name="key" value="${escapeHTML(item.key)}">
                                    <button type="submit" name="quantity" value="${item.quantity - 1}"
                                            class="cart-qty-minus w-6 h-6 font-bold text-base hover:opacity-70" aria-label="Kurangi jumlah">
                                        -
                                    </button>
                                    <span class="cart-qty-text font-sans font-bold text-sm min-w-[18px] text-center">${item.quantity}</span>
                                    <button type="submit" name="quantity" value="${item.quantity + 1}"
                                            class="cart-qty-plus w-6 h-6 font-bold text-base hover:opacity-70" aria-label="Tambah jumlah">
                                        +
                                    </button>
                                </form>

                                <form action="${removeUrl}" method="POST" class="cart-remove-form">
                                    <input type="hidden" name="key" value="${escapeHTML(item.key)}">
                                    <button type="submit" title="Hapus item"
                                            class="p-1.5 text-red-700 hover:bg-red-50 rounded-full transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            if (checkoutItemsList) {
                checkoutItemsList.innerHTML = items.map(item => `
                    <div class="flex items-start justify-between gap-3 border-b border-sejahtera/10 pb-3">
                        <div class="flex items-start gap-3">
                            <img src="${assetImagesBase}${escapeHTML(item.img)}" alt="${escapeHTML(item.name)}"
                                 class="w-12 h-12 object-cover rounded-xl border border-sejahtera/15 bg-white shrink-0">
                            <div>
                                <div class="font-bold leading-tight">${escapeHTML(item.name)}</div>
                                <div class="text-xs font-sans text-sejahtera/75">
                                    ${item.quantity}x &times; ${formatRupiah(item.unit_price)}
                                </div>
                                ${renderDrinkBadges(item, true)}
                            </div>
                        </div>
                        <div class="font-sans font-bold text-sm shrink-0">
                            ${formatRupiah(item.subtotal)}
                        </div>
                    </div>
                `).join('');
            }
        }

        async function sendCartMutation(url, method, payload = {}) {
            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });

            if (!response.ok) {
                throw new Error('Gagal memperbarui keranjang.');
            }

            const data = await response.json();
            renderCartState(data.cart);
        }

        document.addEventListener('submit', async (e) => {
            const form = e.target;
            if (!form.matches('.cart-update-form, .cart-remove-form, .cart-clear-form')) {
                return;
            }
            e.preventDefault();

            const submitter = e.submitter;
            if (submitter) submitter.disabled = true;

            try {
                if (form.classList.contains('cart-update-form')) {
                    const key = form.querySelector('input[name="key"]')?.value;
                    const quantity = Number(submitter?.value ?? 1);
                    await sendCartMutation(updateUrl, 'PATCH', { key, quantity });
                } else if (form.classList.contains('cart-remove-form')) {
                    const key = form.querySelector('input[name="key"]')?.value;
                    await sendCartMutation(removeUrl, 'DELETE', { key });
                } else if (form.classList.contains('cart-clear-form')) {
                    await sendCartMutation(clearUrl, 'DELETE');
                }
            } catch (err) {
                alert(err.message);
            } finally {
                if (submitter) submitter.disabled = false;
            }
        });

        // Generator Receipt PNG berbasis HTML5 Canvas (tanpa ketergantungan library luar)
        const orderReceiptContainer = document.getElementById('orderReceiptContainer');
        if (orderReceiptContainer) {
            const orderData = JSON.parse(orderReceiptContainer.dataset.order || '{}');
            const downloadReceiptBtn = document.getElementById('downloadReceiptBtn');
            const previewReceiptBtn = document.getElementById('previewReceiptBtn');
            const receiptPreviewModal = document.getElementById('receiptPreviewModal');
            const receiptPreviewImg = document.getElementById('receiptPreviewImg');
            const closeReceiptPreviewBtn = document.getElementById('closeReceiptPreviewBtn');
            const modalDownloadReceiptBtn = document.getElementById('modalDownloadReceiptBtn');

            function loadImageSafe(src) {
                return new Promise((resolve) => {
                    if (!src) return resolve(null);
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = () => resolve(img);
                    img.onerror = () => resolve(null);
                    img.src = src;
                });
            }

            function wrapCanvasText(ctx, text, maxWidth) {
                const words = String(text || '').split(/\s+/);
                const lines = [];
                let current = '';
                for (const word of words) {
                    const candidate = current ? `${current} ${word}` : word;
                    if (ctx.measureText(candidate).width > maxWidth && current) {
                        lines.push(current);
                        current = word;
                    } else {
                        current = candidate;
                    }
                }
                if (current) lines.push(current);
                return lines.length ? lines : [''];
            }

            function drawDashedLine(ctx, x1, x2, y) {
                ctx.save();
                ctx.strokeStyle = 'rgba(36, 63, 142, 0.35)';
                ctx.lineWidth = 1.5;
                ctx.setLineDash([6, 5]);
                ctx.beginPath();
                ctx.moveTo(x1, y);
                ctx.lineTo(x2, y);
                ctx.stroke();
                ctx.restore();
            }

            async function generateReceiptPngUrl() {
                const width = 620;
                const padX = 44;
                const innerW = width - padX * 2;
                const scale = 2;

                const measureCanvas = document.createElement('canvas');
                const mCtx = measureCanvas.getContext('2d');
                mCtx.font = '600 15px "Montserrat", Arial, sans-serif';

                // Hitung tinggi dinamis sesuai jumlah item & catatan
                let itemsHeight = 0;
                const preparedItems = (orderData.items || []).map(item => {
                    mCtx.font = '700 17px Georgia, serif';
                    const nameLines = wrapCanvasText(mCtx, item.name, innerW - 140);
                    const hasOptions = Array.isArray(item.options) && item.options.length > 0;
                    const blockH = nameLines.length * 22 + 22 + (hasOptions ? 22 : 0) + 14;
                    itemsHeight += blockH;
                    return { ...item, nameLines, hasOptions, blockH };
                });

                let notesLines = [];
                let notesHeight = 0;
                if (orderData.notes) {
                    mCtx.font = '400 14px "Montserrat", Arial, sans-serif';
                    notesLines = wrapCanvasText(mCtx, `Catatan: ${orderData.notes}`, innerW - 24);
                    notesHeight = notesLines.length * 20 + 28;
                }

                const logoImg = await loadImageSafe(orderData.logo_url);
                const headerHeight = logoImg ? 240 : 195;
                const metaHeight = 165;
                const totalHeightBlock = 95;
                const footerHeight = 95;
                const height = headerHeight + metaHeight + itemsHeight + notesHeight + totalHeightBlock + footerHeight;

                const canvas = document.createElement('canvas');
                canvas.width = width * scale;
                canvas.height = height * scale;
                const ctx = canvas.getContext('2d');
                ctx.scale(scale, scale);

                // Background krem & bingkai biru Sejahtera
                ctx.fillStyle = '#FBF2E6';
                ctx.fillRect(0, 0, width, height);

                ctx.strokeStyle = '#243F8E';
                ctx.lineWidth = 3;
                ctx.strokeRect(16, 16, width - 32, height - 32);

                let y = 44;

                // Logo
                if (logoImg) {
                    const maxLogoH = 54;
                    const logoW = (logoImg.width / logoImg.height) * maxLogoH;
                    ctx.drawImage(logoImg, (width - logoW) / 2, y, logoW, maxLogoH);
                    y += maxLogoH + 14;
                }

                // Judul toko
                ctx.fillStyle = '#243F8E';
                ctx.textAlign = 'center';
                ctx.font = '700 24px Georgia, serif';
                ctx.fillText('SEJAHTERA DOUGHNUT', width / 2, y + 18);
                y += 30;

                ctx.font = '400 12px "Montserrat", Arial, sans-serif';
                ctx.fillStyle = 'rgba(36, 63, 142, 0.8)';
                ctx.fillText('Jl. Menteng Wadas Timur No.4B, Setiabudi, Jakarta Selatan', width / 2, y + 12);
                y += 28;

                // Badge Nomor Pesanan
                ctx.fillStyle = '#243F8E';
                const badgeW = 300;
                const badgeH = 54;
                const badgeX = (width - badgeW) / 2;
                ctx.beginPath();
                ctx.roundRect(badgeX, y, badgeW, badgeH, 14);
                ctx.fill();

                ctx.fillStyle = 'rgba(255,255,255,0.82)';
                ctx.font = '700 11px "Montserrat", Arial, sans-serif';
                ctx.fillText('NOMOR PESANAN', width / 2, y + 19);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '800 20px "Montserrat", Arial, sans-serif';
                ctx.fillText(orderData.order_number || '-', width / 2, y + 43);
                y += badgeH + 22;

                drawDashedLine(ctx, padX, width - padX, y);
                y += 24;

                // Metadata Transaksi
                const metaRows = [
                    ['Tanggal', orderData.created_at || '-'],
                    ['Nama Pemesan', orderData.customer_name || '-'],
                    ['No. HP / WA', orderData.customer_phone || '-'],
                    ['Jenis Pesanan', orderData.order_type || '-'],
                    ['Pembayaran', `${orderData.payment_method || '-'} (${orderData.status || 'Berhasil'})`],
                ];

                metaRows.forEach(([label, val]) => {
                    ctx.textAlign = 'left';
                    ctx.fillStyle = 'rgba(36, 63, 142, 0.72)';
                    ctx.font = '600 13px "Montserrat", Arial, sans-serif';
                    ctx.fillText(label, padX, y);

                    ctx.textAlign = 'right';
                    ctx.fillStyle = '#243F8E';
                    ctx.font = '700 13px "Montserrat", Arial, sans-serif';
                    ctx.fillText(String(val), width - padX, y);
                    y += 24;
                });

                y += 6;
                drawDashedLine(ctx, padX, width - padX, y);
                y += 26;

                // Header Item
                ctx.textAlign = 'left';
                ctx.fillStyle = '#243F8E';
                ctx.font = '700 13px "Montserrat", Arial, sans-serif';
                ctx.fillText('RINCIAN PESANAN', padX, y);
                y += 22;

                // Daftar Item
                preparedItems.forEach(item => {
                    ctx.textAlign = 'left';
                    ctx.fillStyle = '#243F8E';
                    ctx.font = '700 17px Georgia, serif';

                    item.nameLines.forEach((line, idx) => {
                        ctx.fillText(line, padX, y + idx * 22);
                    });

                    // Subtotal kanan sejajar baris pertama nama item
                    ctx.textAlign = 'right';
                    ctx.font = '700 15px "Montserrat", Arial, sans-serif';
                    ctx.fillText(formatRupiah(item.subtotal), width - padX, y);

                    y += item.nameLines.length * 22;

                    ctx.textAlign = 'left';
                    ctx.fillStyle = 'rgba(36, 63, 142, 0.75)';
                    ctx.font = '600 13px "Montserrat", Arial, sans-serif';
                    ctx.fillText(`${item.quantity}x × ${formatRupiah(item.unit_price)}`, padX, y);
                    y += 20;

                    if (item.hasOptions) {
                        ctx.fillStyle = '#1B3170';
                        ctx.font = '600 12px "Montserrat", Arial, sans-serif';
                        ctx.fillText(`Opsi: ${item.options.join(' • ')}`, padX, y);
                        y += 20;
                    }

                    y += 10;
                });

                // Catatan jika ada
                if (notesLines.length > 0) {
                    ctx.fillStyle = 'rgba(36, 63, 142, 0.08)';
                    ctx.beginPath();
                    ctx.roundRect(padX, y, innerW, notesLines.length * 20 + 18, 10);
                    ctx.fill();

                    ctx.textAlign = 'left';
                    ctx.fillStyle = '#243F8E';
                    ctx.font = '400 13px "Montserrat", Arial, sans-serif';
                    notesLines.forEach((line, idx) => {
                        ctx.fillText(line, padX + 12, y + 22 + idx * 20);
                    });
                    y += notesLines.length * 20 + 28;
                }

                drawDashedLine(ctx, padX, width - padX, y);
                y += 30;

                // Total Pembayaran
                ctx.textAlign = 'left';
                ctx.fillStyle = 'rgba(36, 63, 142, 0.75)';
                ctx.font = '600 13px "Montserrat", Arial, sans-serif';
                ctx.fillText(`Total (${orderData.total_items || 0} item)`, padX, y);

                ctx.fillStyle = '#243F8E';
                ctx.font = '700 20px Georgia, serif';
                ctx.fillText('TOTAL PEMBAYARAN', padX, y + 26);

                ctx.textAlign = 'right';
                ctx.font = '800 24px "Montserrat", Arial, sans-serif';
                ctx.fillText(formatRupiah(orderData.total_price), width - padX, y + 24);
                y += 58;

                drawDashedLine(ctx, padX, width - padX, y);
                y += 28;

                // Footer Struk
                ctx.textAlign = 'center';
                ctx.fillStyle = '#243F8E';
                ctx.font = 'italic 15px Georgia, serif';
                ctx.fillText('Terima kasih telah memesan di Sejahtera Doughnut!', width / 2, y);
                y += 22;
                ctx.font = '600 12px "Montserrat", Arial, sans-serif';
                ctx.fillStyle = 'rgba(36, 63, 142, 0.75)';
                ctx.fillText('Instagram: @donatsejahtera_id', width / 2, y);

                return canvas.toDataURL('image/png');
            }

            async function triggerReceiptDownload() {
                const dataUrl = await generateReceiptPngUrl();
                const link = document.createElement('a');
                link.href = dataUrl;
                link.download = `receipt-${orderData.order_number || 'sejahtera'}.png`;
                document.body.appendChild(link);
                link.click();
                link.remove();
            }

            downloadReceiptBtn?.addEventListener('click', triggerReceiptDownload);
            modalDownloadReceiptBtn?.addEventListener('click', triggerReceiptDownload);

            previewReceiptBtn?.addEventListener('click', async () => {
                receiptPreviewImg.src = await generateReceiptPngUrl();
                receiptPreviewModal.classList.remove('hidden');
            });

            closeReceiptPreviewBtn?.addEventListener('click', () => {
                receiptPreviewModal.classList.add('hidden');
            });

            receiptPreviewModal?.addEventListener('click', (e) => {
                if (e.target === receiptPreviewModal) {
                    receiptPreviewModal.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/cart.blade.php ENDPATH**/ ?>