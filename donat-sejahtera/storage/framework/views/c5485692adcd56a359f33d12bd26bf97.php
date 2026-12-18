<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Sejahtera Doughnut</title>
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

<body class="bg-cream text-sejahtera font-serif antialiased min-h-screen flex flex-col">

    <!-- ==================== BAR ATAS ==================== -->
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

    <!-- ==================== KONTEN SEMENTARA ==================== -->
    <main class="flex-1 flex items-center justify-center px-6 py-16">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-sejahtera tracking-wide"><?php echo e($pageTitle); ?></h1>
        </div>
    </main>

</body>
</html>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/role-dashboard.blade.php ENDPATH**/ ?>