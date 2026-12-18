<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Page Owner - Sejahtera Doughnut</title>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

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

<body class="bg-cream text-sejahtera font-serif antialiased min-h-screen flex flex-col">

    <?php echo $__env->make('partials.dashboard-header', ['pageTitle' => 'Page Owner', 'roleLabel' => 'Owner'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- ==================== HEADER BIRU OWNER & FILTER PERIODE ==================== -->
    <section class="bg-sejahtera text-white py-8 px-6">
        <div class="max-w-6xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold tracking-wide">Page Owner</h1>
            <p class="text-xs md:text-sm font-sans text-white/80 mt-1">Laporan Penjualan &amp; Data Transaksi Sejahtera Doughnut</p>
            <div class="w-56 md:w-72 h-[2px] bg-white/90 mx-auto mt-3 mb-6"></div>

            <div class="inline-flex flex-wrap items-center justify-center bg-white/15 p-1.5 rounded-full gap-1.5">
                <?php $__currentLoopData = ['week' => 'Seminggu', 'month' => 'Sebulan', 'year' => 'Setahun', 'all' => 'Semua']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('owner.dashboard', ['period' => $key])); ?>"
                       class="px-5 py-2 rounded-full text-xs sm:text-sm font-sans font-bold transition <?php echo e($period === $key ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>">
                        <?php echo e($label); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- ==================== KONTEN UTAMA OWNER ==================== -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 md:px-10 py-8">

        <?php if(session('success')): ?>
            <div class="mb-6 bg-green-50 border border-green-300 text-green-800 rounded-2xl px-5 py-3.5 text-sm font-sans font-semibold">
                <?php echo e(session('success')); ?>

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

        <!-- 3 KARTU RINGKASAN PENJUALAN (SEMINGGU, SEBULAN, SETAHUN) -->
        <section class="grid md:grid-cols-3 gap-6 mb-8">
            <?php $__currentLoopData = $summaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isSelected = $period === $key;
                ?>
                <a href="<?php echo e(route('owner.dashboard', ['period' => $key])); ?>"
                   class="block border-2 <?php echo e($isSelected ? 'border-sejahtera bg-white shadow-md' : 'border-sejahtera/40 bg-white/65 hover:border-sejahtera'); ?> rounded-[24px] p-6 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-sans font-extrabold uppercase tracking-wider px-3 py-1 rounded-full <?php echo e($isSelected ? 'bg-sejahtera text-white' : 'bg-sejahtera/10 text-sejahtera'); ?>">
                            <?php echo e($card['label']); ?>

                        </span>
                        <span class="text-xs font-sans font-bold text-sejahtera/70">
                            <?php echo e($card['total_orders']); ?> transaksi
                        </span>
                    </div>

                    <div class="text-xs font-sans font-semibold text-sejahtera/70">Total Pemasukan</div>
                    <div class="text-2xl md:text-3xl font-sans font-extrabold text-sejahtera mt-0.5 mb-4">
                        <?php echo e($formatRupiah($card['total_revenue'])); ?>

                    </div>

                    <div class="grid grid-cols-3 gap-2 border-t border-sejahtera/15 pt-3 text-xs font-sans">
                        <div>
                            <div class="text-sejahtera/65">Terjual</div>
                            <div class="font-bold text-sm"><?php echo e($card['total_items_sold']); ?> pcs</div>
                        </div>
                        <div>
                            <div class="text-sejahtera/65">Donat</div>
                            <div class="font-bold text-sm"><?php echo e($card['doughnut_qty']); ?> pcs</div>
                        </div>
                        <div>
                            <div class="text-sejahtera/65">Minuman</div>
                            <div class="font-bold text-sm"><?php echo e($card['drink_qty']); ?> pcs</div>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <!-- MENU TERLARIS PERIODE TERPILIH -->
        <section class="mb-8 border-[1.5px] border-sejahtera rounded-[24px] p-6 bg-white/75">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-2xl font-bold">Menu Terlaris (<?php echo e($selectedSummary['label']); ?>)</h2>
                    <p class="text-xs font-sans text-sejahtera/75">
                        Total terjual <?php echo e($selectedSummary['total_items_sold']); ?> pcs dengan pemasukan <?php echo e($formatRupiah($selectedSummary['total_revenue'])); ?>

                    </p>
                </div>
            </div>

            <?php if($topMenus->isEmpty()): ?>
                <p class="text-sm font-sans text-sejahtera/70">Belum ada penjualan pada periode ini.</p>
            <?php else: ?>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 font-sans">
                    <?php $__currentLoopData = $topMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between rounded-2xl border border-sejahtera/20 bg-cream/60 px-4 py-3">
                            <div>
                                <div class="font-bold text-sm text-sejahtera"><?php echo e($top->menu_name); ?></div>
                                <div class="text-[11px] text-sejahtera/70">
                                    <?php echo e($top->menu_category === 'drink' ? 'Minuman' : 'Donat'); ?>

                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-extrabold text-sm text-sejahtera"><?php echo e($top->total_qty); ?> pcs</div>
                                <div class="text-[11px] text-sejahtera/75"><?php echo e($formatRupiah((int) $top->total_revenue)); ?></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- TABEL DATA TRANSAKSI & KELOLA PENJUALAN -->
        <section>
            <h2 class="text-2xl font-bold mb-4">Data Transaksi (<?php echo e($selectedSummary['label']); ?>)</h2>
            <?php echo $__env->make('partials.transactions-panel', ['orders' => $orders, 'menus' => $menus], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    </main>

</body>
</html>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/owner.blade.php ENDPATH**/ ?>