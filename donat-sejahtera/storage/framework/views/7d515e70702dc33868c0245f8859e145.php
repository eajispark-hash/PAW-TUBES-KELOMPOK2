<?php
    $isCompact = $compact ?? false;
    $count = $cartCount ?? 0;
?>
<a href="<?php echo e(route('cart.index')); ?>"
   aria-label="Keranjang Belanja"
   title="Lihat Keranjang"
   class="relative inline-flex items-center justify-center <?php echo e($isCompact ? 'w-9 h-9' : 'w-11 h-11'); ?> rounded-full border-[1.5px] border-sejahtera text-sejahtera hover:bg-sejahtera hover:text-white transition shadow-sm">
    <svg class="<?php echo e($isCompact ? 'w-4 h-4' : 'w-5 h-5'); ?>" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
    </svg>
    <span id="cartBadge"
          class="<?php echo e($count > 0 ? '' : 'hidden'); ?> absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-red-600 text-white text-[11px] font-sans font-bold flex items-center justify-center shadow">
        <?php echo e($count); ?>

    </span>
</a>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/cart-nav-button.blade.php ENDPATH**/ ?>