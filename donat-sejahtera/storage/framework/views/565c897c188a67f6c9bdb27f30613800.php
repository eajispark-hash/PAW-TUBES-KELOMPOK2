<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login &amp; Sign Up - Sejahtera Doughnut</title>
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

            <div class="flex items-center gap-2.5">
                <a href="<?php echo e(route('menu')); ?>"
                   class="bg-sejahtera hover:bg-sejahtera-dark text-white text-xs md:text-sm font-semibold px-5 md:px-6 py-1.5 rounded-full transition shadow-sm">
                    Order Now
                </a>

                <?php echo $__env->make('partials.cart-nav-button', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.auth-nav-buttons', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </header>

    <!-- ==================== HEADER BIRU & TAB LOGIN / SIGN UP ==================== -->
    <section class="bg-sejahtera text-white py-8 px-6">
        <div class="max-w-xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold tracking-wide">Akun Sejahtera</h1>
            <div class="w-56 md:w-72 h-[2px] bg-white/90 mx-auto mt-3 mb-6"></div>

            <div class="inline-flex items-center bg-white/15 p-1.5 rounded-full gap-2">
                <button id="tabBtnLogin" type="button" data-auth-tab="login"
                        class="auth-tab-btn px-7 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'login' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>">
                    Login
                </button>
                <button id="tabBtnSignup" type="button" data-auth-tab="signup"
                        class="auth-tab-btn px-7 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'signup' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>">
                    Sign Up
                </button>
            </div>
        </div>
    </section>

    <!-- ==================== KONTEN FORM LOGIN / SIGN UP ==================== -->
    <main class="flex-1 max-w-lg w-full mx-auto px-6 py-10">
        <?php if($errors->any()): ?>
            <div class="mb-6 bg-red-50 border border-red-300 text-red-800 rounded-2xl px-5 py-3.5 text-sm font-sans">
                <ul class="list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- PANEL LOGIN (OTOMATIS DETEKSI ROLE DARI DATABASE) -->
        <section id="panelLogin" class="<?php echo e($activeTab === 'login' ? '' : 'hidden'); ?> border-[1.5px] border-sejahtera rounded-[28px] p-6 md:p-8 bg-white/75 shadow-sm">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-2">Login</h2>
            <p class="text-xs md:text-sm font-sans text-center text-sejahtera/75 mb-6">
                Masuk dengan email dan password akunmu.
            </p>

            <form action="<?php echo e(route('login.post')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="login_email" class="block text-sm font-sans font-bold mb-1.5">Email</label>
                    <input id="login_email" name="email" type="email" required
                           value="<?php echo e(old('email')); ?>"
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <div>
                    <label for="login_password" class="block text-sm font-sans font-bold mb-1.5">Password</label>
                    <input id="login_password" name="password" type="password" required
                           placeholder="Masukkan password"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-sans text-sejahtera/80 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-sejahtera text-sejahtera">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold py-2.5 rounded-full transition shadow-md">
                    Login Sekarang
                </button>
            </form>
        </section>

        <!-- PANEL SIGN UP (USER / CUSTOMER) -->
        <section id="panelSignup" class="<?php echo e($activeTab === 'signup' ? '' : 'hidden'); ?> border-[1.5px] border-sejahtera rounded-[28px] p-6 md:p-8 bg-white/75 shadow-sm">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-2">Sign Up Customer</h2>
            <p class="text-xs md:text-sm font-sans text-center text-sejahtera/75 mb-6">
                Daftar akun User / Customer untuk memesan donat dan minuman favoritmu.
            </p>

            <form action="<?php echo e(route('signup.post')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="signup_name" class="block text-sm font-sans font-bold mb-1.5">Nama Lengkap</label>
                    <input id="signup_name" name="name" type="text" required
                           value="<?php echo e(old('name')); ?>"
                           placeholder="Masukkan nama lengkap"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <div>
                    <label for="signup_email" class="block text-sm font-sans font-bold mb-1.5">Email</label>
                    <input id="signup_email" name="email" type="email" required
                           value="<?php echo e(old('email')); ?>"
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <div>
                    <label for="signup_password" class="block text-sm font-sans font-bold mb-1.5">Password</label>
                    <input id="signup_password" name="password" type="password" required minlength="6"
                           placeholder="Minimal 6 karakter"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <div>
                    <label for="signup_password_confirmation" class="block text-sm font-sans font-bold mb-1.5">Konfirmasi Password</label>
                    <input id="signup_password_confirmation" name="password_confirmation" type="password" required minlength="6"
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-sejahtera/40 bg-cream/60 px-4 py-2.5 text-sm font-sans focus:outline-none focus:border-sejahtera">
                </div>

                <button type="submit"
                        class="w-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold py-2.5 rounded-full transition shadow-md mt-2">
                    Daftar &amp; Masuk
                </button>
            </form>
        </section>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-sejahtera text-white py-8 mt-10">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <img src="<?php echo e(asset('assets/images/logo-sejahtera-darkmode.png')); ?>" alt="Sejahtera Darkmode Logo" class="h-10 w-auto object-contain">
            <p class="text-center sm:text-right text-white/90">
                &copy; <?php echo e(date('Y')); ?> Sejahtera Doughnut. Freshly Baked &amp; Coffee.
            </p>
        </div>
    </footer>

    <script>
        const tabBtnLogin = document.getElementById('tabBtnLogin');
        const tabBtnSignup = document.getElementById('tabBtnSignup');
        const panelLogin = document.getElementById('panelLogin');
        const panelSignup = document.getElementById('panelSignup');

        function switchAuthTab(target) {
            const isSignup = target === 'signup';
            panelLogin.classList.toggle('hidden', isSignup);
            panelSignup.classList.toggle('hidden', !isSignup);

            tabBtnLogin.classList.toggle('bg-white', !isSignup);
            tabBtnLogin.classList.toggle('text-sejahtera', !isSignup);
            tabBtnLogin.classList.toggle('shadow', !isSignup);
            tabBtnLogin.classList.toggle('text-white', isSignup);

            tabBtnSignup.classList.toggle('bg-white', isSignup);
            tabBtnSignup.classList.toggle('text-sejahtera', isSignup);
            tabBtnSignup.classList.toggle('shadow', isSignup);
            tabBtnSignup.classList.toggle('text-white', !isSignup);

            const targetPath = isSignup ? <?php echo json_encode(route('signup'), 15, 512) ?> : <?php echo json_encode(route('login'), 15, 512) ?>;
            window.history.replaceState({}, '', targetPath);
        }

        document.querySelectorAll('.auth-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                switchAuthTab(btn.dataset.authTab);
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/auth.blade.php ENDPATH**/ ?>