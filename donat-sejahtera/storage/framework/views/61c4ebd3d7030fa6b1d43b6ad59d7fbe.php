<div class="pt-2 border-t border-sejahtera/15 flex flex-wrap items-center gap-2">
    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>" class="px-4 py-1.5 rounded-full border border-sejahtera text-sejahtera text-xs font-semibold">Login</a>
        <a href="<?php echo e(route('signup')); ?>" class="px-4 py-1.5 rounded-full bg-sejahtera text-white text-xs font-semibold">Sign Up</a>
    <?php else: ?>
        <?php if(auth()->user()->role === 'admin'): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera text-xs font-sans font-bold">Page Admin</a>
        <?php elseif(auth()->user()->role === 'owner'): ?>
            <a href="<?php echo e(route('owner.dashboard')); ?>" class="px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera text-xs font-sans font-bold">Page Owner</a>
        <?php else: ?>
            <span class="text-xs font-sans font-bold text-sejahtera"><?php echo e(auth()->user()->name); ?></span>
        <?php endif; ?>
        <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="px-3 py-1 rounded-full border border-red-700/40 text-red-700 text-xs font-semibold">Logout</button>
        </form>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/auth-mobile-links.blade.php ENDPATH**/ ?>