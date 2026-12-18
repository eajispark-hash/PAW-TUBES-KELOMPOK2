<?php
    $isCompact = $compact ?? false;
    $btnText = $isCompact ? 'text-xs' : 'text-xs md:text-sm';
    $padBtn = $isCompact ? 'px-3.5 py-1.5' : 'px-4 py-1.5';
?>

<?php if(auth()->guard()->guest()): ?>
    <div class="hidden sm:inline-flex items-center gap-1.5">
        <a href="<?php echo e(route('login')); ?>"
           class="<?php echo e($btnText); ?> <?php echo e($padBtn); ?> rounded-full border border-sejahtera text-sejahtera hover:bg-sejahtera hover:text-white font-semibold transition">
            Login
        </a>
        <a href="<?php echo e(route('signup')); ?>"
           class="<?php echo e($btnText); ?> <?php echo e($padBtn); ?> rounded-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold transition shadow-sm">
            Sign Up
        </a>
    </div>
<?php else: ?>
    <?php
        $user = auth()->user();
    ?>
    <div class="hidden sm:inline-flex items-center gap-2">
        <?php if($user->role === 'admin'): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="<?php echo e($btnText); ?> px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold hover:bg-sejahtera hover:text-white transition">
                Page Admin
            </a>
        <?php elseif($user->role === 'owner'): ?>
            <a href="<?php echo e(route('owner.dashboard')); ?>"
               class="<?php echo e($btnText); ?> px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold hover:bg-sejahtera hover:text-white transition">
                Page Owner
            </a>
        <?php else: ?>
            <span class="<?php echo e($btnText); ?> px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold">
                <?php echo e($user->name); ?>

            </span>
        <?php endif; ?>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
            <?php echo csrf_field(); ?>
            <button type="submit"
                    class="<?php echo e($btnText); ?> px-3 py-1.5 rounded-full border border-red-700/40 text-red-700 hover:bg-red-700 hover:text-white font-semibold transition">
                Logout
            </button>
        </form>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/auth-nav-buttons.blade.php ENDPATH**/ ?>