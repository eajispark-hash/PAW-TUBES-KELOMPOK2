<!-- ==================== MODAL TAMBAH KE KERANJANG (JUMLAH & OPSI MINUMAN) ==================== -->
<div id="addToCartModal" class="hidden fixed inset-0 z-[100] bg-black/50 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-cream border-2 border-sejahtera rounded-[28px] max-w-md w-full p-6 md:p-7 shadow-2xl text-sejahtera relative">
        <button id="closeCartModalBtn" type="button" aria-label="Tutup"
                class="absolute top-4 right-4 w-8 h-8 rounded-full hover:bg-sejahtera/10 flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex items-center gap-4 mb-5">
            <img id="modalItemImg" src="" alt="" class="w-16 h-20 object-cover rounded-2xl border border-sejahtera/20 bg-white shrink-0">
            <div>
                <span id="modalItemBadge" class="text-[11px] font-sans font-bold uppercase tracking-wider text-sejahtera/70"></span>
                <h3 id="modalItemName" class="text-2xl font-bold leading-tight"></h3>
                <p id="modalItemPrice" class="text-base font-bold mt-0.5"></p>
            </div>
        </div>

        <form id="addToCartForm" class="space-y-4">
            <input type="hidden" id="modalItemId">
            <input type="hidden" id="modalItemCategory">

            <!-- Opsi Khusus Minuman -->
            <div id="drinkOptionsSection" class="hidden space-y-4">
                <!-- Pilihan Es -->
                <div>
                    <label class="block text-sm font-sans font-bold mb-2">Pilihan Es (Ice)</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="ice_option" value="Normal Ice" class="peer hidden" checked>
                            <div class="text-center py-2 px-3 rounded-xl border border-sejahtera/40 text-sm font-semibold peer-checked:bg-sejahtera peer-checked:text-white peer-checked:border-sejahtera transition">
                                Normal Ice
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="ice_option" value="Less Ice" class="peer hidden">
                            <div class="text-center py-2 px-3 rounded-xl border border-sejahtera/40 text-sm font-semibold peer-checked:bg-sejahtera peer-checked:text-white peer-checked:border-sejahtera transition">
                                Less Ice
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Pilihan Gula -->
                <div>
                    <label class="block text-sm font-sans font-bold mb-2">Pilihan Gula (Sugar)</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="sugar_option" value="Normal Sugar" class="peer hidden" checked>
                            <div class="text-center py-2 px-3 rounded-xl border border-sejahtera/40 text-sm font-semibold peer-checked:bg-sejahtera peer-checked:text-white peer-checked:border-sejahtera transition">
                                Normal Sugar
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="sugar_option" value="Less Sugar" class="peer hidden">
                            <div class="text-center py-2 px-3 rounded-xl border border-sejahtera/40 text-sm font-semibold peer-checked:bg-sejahtera peer-checked:text-white peer-checked:border-sejahtera transition">
                                Less Sugar
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Jumlah -->
            <div class="flex items-center justify-between pt-1">
                <div>
                    <span class="block text-sm font-sans font-bold">Jumlah</span>
                    <span id="modalSubtotalPreview" class="text-xs font-sans text-sejahtera/75"></span>
                </div>
                <div class="inline-flex items-center gap-2 border border-sejahtera rounded-full px-3 py-1 bg-white/60">
                    <button id="modalQtyMinus" type="button" class="w-7 h-7 font-bold text-lg leading-none hover:opacity-70" aria-label="Kurangi jumlah">-</button>
                    <input id="modalQtyInput" type="number" min="1" max="99" value="1"
                           class="w-12 text-center bg-transparent font-sans font-bold text-sm focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    <button id="modalQtyPlus" type="button" class="w-7 h-7 font-bold text-lg leading-none hover:opacity-70" aria-label="Tambah jumlah">+</button>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button id="cancelCartModalBtn" type="button"
                        class="w-1/3 py-2.5 rounded-full border border-sejahtera text-sejahtera font-semibold text-sm hover:bg-sejahtera/10 transition">
                    Batal
                </button>
                <button id="submitCartModalBtn" type="submit"
                        class="w-2/3 py-2.5 rounded-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold text-sm transition shadow-sm">
                    Tambah ke Keranjang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== TOAST NOTIFIKASI KERANJANG ==================== -->
<div id="cartToast"
     class="hidden fixed bottom-5 right-5 z-[110] bg-sejahtera text-white px-5 py-3.5 rounded-2xl shadow-xl border border-white/20 flex items-center gap-4 max-w-sm">
    <div class="flex-1 text-sm">
        <p id="cartToastText" class="font-semibold"></p>
    </div>
    <a href="<?php echo e(route('cart.index')); ?>"
       class="shrink-0 bg-white text-sejahtera text-xs font-sans font-bold px-3.5 py-1.5 rounded-full hover:bg-cream transition">
        Lihat Keranjang
    </a>
</div>

<script>
    window.SejahteraCart = (() => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const addUrl = <?php echo json_encode(route('cart.add'), 15, 512) ?>;

        const modal = document.getElementById('addToCartModal');
        const form = document.getElementById('addToCartForm');
        const modalItemId = document.getElementById('modalItemId');
        const modalItemCategory = document.getElementById('modalItemCategory');
        const modalItemBadge = document.getElementById('modalItemBadge');
        const modalItemImg = document.getElementById('modalItemImg');
        const modalItemName = document.getElementById('modalItemName');
        const modalItemPrice = document.getElementById('modalItemPrice');
        const drinkOptionsSection = document.getElementById('drinkOptionsSection');
        const modalQtyInput = document.getElementById('modalQtyInput');
        const modalSubtotalPreview = document.getElementById('modalSubtotalPreview');
        const submitBtn = document.getElementById('submitCartModalBtn');
        const closeBtn = document.getElementById('closeCartModalBtn');
        const cancelBtn = document.getElementById('cancelCartModalBtn');
        const qtyMinus = document.getElementById('modalQtyMinus');
        const qtyPlus = document.getElementById('modalQtyPlus');

        const cartBadge = document.getElementById('cartBadge');
        const toast = document.getElementById('cartToast');
        const toastText = document.getElementById('cartToastText');

        let currentUnitPrice = 0;
        let toastTimer = null;

        function parseRupiah(priceLabel) {
            const raw = String(priceLabel || '').trim().toLowerCase();
            const num = parseInt(raw.replace(/\D/g, ''), 10) || 0;
            return raw.includes('k') ? num * 1000 : num;
        }

        function formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function clampQty(val) {
            const parsed = parseInt(val, 10);
            if (Number.isNaN(parsed) || parsed < 1) return 1;
            if (parsed > 99) return 99;
            return parsed;
        }

        function updateSubtotalPreview() {
            const qty = clampQty(modalQtyInput.value);
            modalSubtotalPreview.textContent = currentUnitPrice > 0
                ? 'Subtotal: ' + formatRupiah(currentUnitPrice * qty)
                : '';
        }

        function updateBadge(totalQty) {
            if (!cartBadge) return;
            const qty = Number(totalQty || 0);
            cartBadge.textContent = qty;
            cartBadge.classList.toggle('hidden', qty <= 0);
        }

        function showToast(message) {
            if (!toast || !toastText) return;
            toastText.textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
            }, 3500);
        }

        function openAddModal(item) {
            const isDrink = item.category === 'drink';
            currentUnitPrice = parseRupiah(item.price);

            modalItemId.value = item.id;
            modalItemCategory.value = item.category;
            modalItemBadge.textContent = isDrink ? 'Kustomisasi Minuman' : 'Jumlah Pesanan Donat';
            modalItemImg.src = item.img;
            modalItemImg.alt = item.name;
            modalItemImg.className = isDrink
                ? 'w-16 h-20 object-cover rounded-2xl border border-sejahtera/20 bg-white shrink-0'
                : 'w-16 h-16 object-cover rounded-2xl border border-sejahtera/20 bg-white shrink-0';
            modalItemName.textContent = item.name;
            modalItemPrice.textContent = item.price + ' (' + formatRupiah(currentUnitPrice) + ')';

            drinkOptionsSection.classList.toggle('hidden', !isDrink);

            modalQtyInput.value = '1';
            updateSubtotalPreview();

            if (isDrink) {
                form.querySelector('input[name="ice_option"][value="Normal Ice"]').checked = true;
                form.querySelector('input[name="sugar_option"][value="Normal Sugar"]').checked = true;
            }

            modal.classList.remove('hidden');
        }

        function closeAddModal() {
            modal.classList.add('hidden');
        }

        async function postAddToCart(payload) {
            const response = await fetch(addUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });

            if (!response.ok) {
                throw new Error('Gagal menambahkan menu ke keranjang.');
            }

            const data = await response.json();
            updateBadge(data.total_qty);
            showToast(data.message);
            return data;
        }

        qtyMinus?.addEventListener('click', () => {
            const current = clampQty(modalQtyInput.value);
            if (current > 1) {
                modalQtyInput.value = String(current - 1);
                updateSubtotalPreview();
            }
        });

        qtyPlus?.addEventListener('click', () => {
            const current = clampQty(modalQtyInput.value);
            if (current < 99) {
                modalQtyInput.value = String(current + 1);
                updateSubtotalPreview();
            }
        });

        modalQtyInput?.addEventListener('input', updateSubtotalPreview);
        modalQtyInput?.addEventListener('blur', () => {
            modalQtyInput.value = String(clampQty(modalQtyInput.value));
            updateSubtotalPreview();
        });

        closeBtn?.addEventListener('click', closeAddModal);
        cancelBtn?.addEventListener('click', closeAddModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeAddModal();
        });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();

            const menuId = Number(modalItemId.value);
            const category = modalItemCategory.value;
            const quantity = clampQty(modalQtyInput.value);
            const payload = { menu_id: menuId, quantity };

            if (category === 'drink') {
                payload.ice = form.querySelector('input[name="ice_option"]:checked')?.value || 'Normal Ice';
                payload.sugar = form.querySelector('input[name="sugar_option"]:checked')?.value || 'Normal Sugar';
            }

            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menambahkan...';

            try {
                await postAddToCart(payload);
                closeAddModal();
            } catch (err) {
                alert(err.message);
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });

        function handleAddClick(item) {
            openAddModal(item);
        }

        return {
            handleAddClick,
            updateBadge,
        };
    })();
</script>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/cart-ui.blade.php ENDPATH**/ ?>