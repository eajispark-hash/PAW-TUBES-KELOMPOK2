<header class="bg-cream/95 backdrop-blur-sm sticky top-0 z-50 border-b border-sejahtera/15">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 flex items-center justify-between">
        <div class="flex items-center gap-6 md:gap-12">
            <a href="<?php echo e(route('home')); ?>" class="shrink-0">
                <img src="<?php echo e(asset('assets/images/logo-sejahtera.png')); ?>" alt="Sejahtera Doughnut Logo" class="h-10 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm md:text-base font-bold text-sejahtera">
                <a href="<?php echo e(route('home')); ?>" class="hover:opacity-75 transition">Home</a>
                <a href="<?php echo e(route('menu')); ?>" class="hover:opacity-75 transition">Menu</a>
                <span class="underline underline-offset-4 decoration-2"><?php echo e($pageTitle); ?></span>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs md:text-sm font-sans font-bold px-3.5 py-1.5 rounded-full bg-sejahtera/10 text-sejahtera">
                <?php echo e(auth()->user()->name); ?> (<?php echo e($roleLabel); ?>)
            </span>

            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="text-xs md:text-sm px-4 py-1.5 rounded-full border border-red-700/40 text-red-700 hover:bg-red-700 hover:text-white font-semibold transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/dashboard-header.blade.php ENDPATH**/ ?>