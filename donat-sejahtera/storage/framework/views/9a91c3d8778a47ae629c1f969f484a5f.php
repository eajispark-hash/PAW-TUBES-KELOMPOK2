<?php
    $formatRupiah = fn (int $amount) => 'Rp ' . number_format($amount, 0, ',', '.');
    $menusJson = $menus->map(fn ($m) => [
        'id' => $m->id,
        'name' => $m->name,
        'category' => $m->category,
        'price' => $m->price,
        'unit_price' => $m->priceInRupiah(),
    ])->values();
?>

<div id="transactionsPanel" data-menus='<?php echo json_encode($menusJson, 15, 512) ?>'>
    <!-- Bar Kontrol & Tombol Tambah Penjualan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="relative w-full sm:w-80">
            <input id="txSearchInput" type="text" placeholder="Cari no. pesanan, nama, no. HP..."
                   class="w-full rounded-full border border-sejahtera/40 bg-white/80 pl-4 pr-10 py-2 text-sm font-sans focus:outline-none focus:border-sejahtera">
        </div>

        <button id="openAddOrderBtn" type="button"
                class="inline-flex items-center justify-center gap-2 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm font-sans font-bold px-5 py-2.5 rounded-full transition shadow-sm shrink-0">
            <span>+ Tambah Penjualan (Luar Web / Manual)</span>
        </button>
    </div>

    <!-- Tabel Data Transaksi -->
    <?php if($orders->isEmpty()): ?>
        <div class="border-[1.5px] border-sejahtera rounded-[24px] py-14 px-6 text-center bg-white/60">
            <p class="text-xl font-bold text-sejahtera">Belum ada data transaksi pada periode ini.</p>
            <p class="text-sm font-sans text-sejahtera/75 mt-1">
                Transaksi dari web maupun penjualan manual yang ditambahkan akan tampil di sini.
            </p>
        </div>
    <?php else: ?>
        <div class="border-[1.5px] border-sejahtera rounded-[24px] bg-white/80 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm font-sans">
                    <thead>
                        <tr class="bg-sejahtera text-white text-xs uppercase tracking-wider">
                            <th class="px-4 py-3.5">No. Pesanan &amp; Waktu</th>
                            <th class="px-4 py-3.5">Pemesan &amp; No. Telp</th>
                            <th class="px-4 py-3.5">Jenis, Bayar &amp; Sumber</th>
                            <th class="px-4 py-3.5">Item Pesanan</th>
                            <th class="px-4 py-3.5 text-right">Total</th>
                            <th class="px-4 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="txTableBody" class="divide-y divide-sejahtera/15">
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $soldAtWib = ($order->sold_at ?? $order->created_at)->timezone('Asia/Jakarta');
                                $orderPayload = [
                                    'id' => $order->id,
                                    'order_number' => $order->order_number,
                                    'customer_name' => $order->customer_name,
                                    'customer_phone' => $order->customer_phone ?? '',
                                    'order_type' => $order->order_type,
                                    'payment_method' => $order->payment_method,
                                    'source' => $order->source ?? 'Web',
                                    'status' => $order->status,
                                    'notes' => $order->notes ?? '',
                                    'sold_at_local' => $soldAtWib->format('Y-m-d\TH:i'),
                                    'sold_at_display' => $soldAtWib->format('d M Y, H:i') . ' WIB',
                                    'total_items' => $order->total_items,
                                    'total_price' => $order->total_price,
                                    'receipt_url' => route('order.success', ['orderNumber' => $order->order_number]),
                                    'items' => $order->items->map(fn ($i) => [
                                        'menu_id' => $i->menu_id,
                                        'menu_name' => $i->menu_name,
                                        'menu_category' => $i->menu_category,
                                        'quantity' => $i->quantity,
                                        'unit_price' => $i->unit_price,
                                        'subtotal' => $i->subtotal,
                                        'ice' => $i->options['ice'] ?? 'Normal Ice',
                                        'sugar' => $i->options['sugar'] ?? 'Normal Sugar',
                                        'options' => array_values($i->options ?? []),
                                    ])->values(),
                                ];
                                $statusBadge = match ($order->status) {
                                    'Dibatalkan' => 'bg-red-100 text-red-800',
                                    'Diproses' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-green-100 text-green-800',
                                };
                            ?>
                            <tr class="tx-row hover:bg-cream/60 transition align-top"
                                data-search="<?php echo e(strtolower($order->order_number . ' ' . $order->customer_name . ' ' . ($order->customer_phone ?? '') . ' ' . $order->payment_method . ' ' . ($order->source ?? 'Web'))); ?>"
                                data-order='<?php echo json_encode($orderPayload, 15, 512) ?>'>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="font-bold text-sejahtera"><?php echo e($order->order_number); ?></div>
                                    <div class="text-xs text-sejahtera/70 mt-0.5"><?php echo e($soldAtWib->format('d M Y, H:i')); ?> WIB</div>
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold <?php echo e($statusBadge); ?>">
                                        <?php echo e($order->status); ?>

                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-sejahtera"><?php echo e($order->customer_name); ?></div>
                                    <div class="text-xs text-sejahtera/75 mt-0.5">
                                        Telp: <?php echo e($order->customer_phone ?: '-'); ?>

                                    </div>
                                    <?php if($order->notes): ?>
                                        <div class="text-xs text-sejahtera/70 italic mt-1 max-w-[200px] truncate" title="<?php echo e($order->notes); ?>">
                                            Catatan: <?php echo e($order->notes); ?>

                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="font-semibold"><?php echo e($order->order_type); ?></div>
                                    <div class="text-xs text-sejahtera/80 mt-0.5">Bayar: <?php echo e($order->payment_method); ?></div>
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold <?php echo e(($order->source ?? 'Web') === 'Web' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'); ?>">
                                        <?php echo e($order->source ?? 'Web'); ?>

                                    </span>
                                </td>

                                <td class="px-4 py-3.5 min-w-[220px]">
                                    <ul class="space-y-1 text-xs">
                                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <span class="font-bold"><?php echo e($item->quantity); ?>x</span> <?php echo e($item->menu_name); ?>

                                                <span class="text-sejahtera/70">(<?php echo e($formatRupiah($item->subtotal)); ?>)</span>
                                                <?php if(!empty($item->options)): ?>
                                                    <span class="text-[10px] text-sejahtera/75 block pl-4">
                                                        <?php echo e(implode(' • ', $item->options)); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </td>

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="font-extrabold text-sejahtera"><?php echo e($formatRupiah($order->total_price)); ?></div>
                                    <div class="text-xs text-sejahtera/70"><?php echo e($order->total_items); ?> item</div>
                                </td>

                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" class="tx-detail-btn px-2.5 py-1 rounded-full border border-sejahtera/40 text-xs font-bold hover:bg-sejahtera hover:text-white transition">
                                            Detail
                                        </button>
                                        <button type="button" class="tx-edit-btn px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold hover:bg-amber-200 transition">
                                            Edit
                                        </button>
                                        <form action="<?php echo e(route('orders.destroy', $order)); ?>" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi <?php echo e($order->order_number); ?>?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold hover:bg-red-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ==================== MODAL DETAIL TRANSAKSI ==================== -->
<div id="txDetailModal" class="hidden fixed inset-0 z-[100] bg-black/50 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-cream border-2 border-sejahtera rounded-[28px] max-w-xl w-full p-6 shadow-2xl text-sejahtera relative max-h-[90vh] overflow-y-auto">
        <button id="closeTxDetailBtn" type="button" class="absolute top-4 right-4 w-8 h-8 rounded-full hover:bg-sejahtera/10 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <h3 class="text-2xl font-bold mb-1">Detail Transaksi</h3>
        <p id="detailOrderNumber" class="text-sm font-sans font-bold text-sejahtera/75 mb-4"></p>

        <div class="grid grid-cols-2 gap-3 text-xs font-sans border-y border-sejahtera/15 py-4 mb-4">
            <div><span class="text-sejahtera/60 block uppercase font-bold">Pemesan</span><span id="detailCustomerName" class="font-bold text-sm"></span></div>
            <div><span class="text-sejahtera/60 block uppercase font-bold">No. Telepon</span><span id="detailCustomerPhone" class="font-bold text-sm"></span></div>
            <div><span class="text-sejahtera/60 block uppercase font-bold">Jenis Pesanan</span><span id="detailOrderType" class="font-bold text-sm"></span></div>
            <div><span class="text-sejahtera/60 block uppercase font-bold">Pembayaran</span><span id="detailPaymentMethod" class="font-bold text-sm"></span></div>
            <div><span class="text-sejahtera/60 block uppercase font-bold">Sumber</span><span id="detailSource" class="font-bold text-sm"></span></div>
            <div><span class="text-sejahtera/60 block uppercase font-bold">Waktu</span><span id="detailSoldAt" class="font-bold text-sm"></span></div>
        </div>

        <div id="detailNotesWrap" class="hidden mb-4 bg-white/70 border border-sejahtera/15 rounded-xl p-3 text-xs font-sans">
            <span class="font-bold uppercase text-sejahtera/65">Catatan:</span>
            <span id="detailNotes" class="ml-1"></span>
        </div>

        <h4 class="font-bold text-base mb-2">Daftar Item</h4>
        <div id="detailItemsList" class="space-y-2 mb-4 text-xs font-sans"></div>

        <div class="flex items-center justify-between border-t border-sejahtera/20 pt-3 mb-5">
            <span class="font-bold text-base">Total Pembayaran</span>
            <span id="detailTotalPrice" class="font-sans font-extrabold text-xl"></span>
        </div>

        <div class="flex justify-end gap-2">
            <a id="detailReceiptLink" href="#" target="_blank"
               class="px-5 py-2 rounded-full bg-sejahtera text-white text-xs font-sans font-bold hover:bg-sejahtera-dark transition">
                Lihat Halaman Receipt
            </a>
        </div>
    </div>
</div>

<!-- ==================== MODAL TAMBAH / EDIT PENJUALAN ==================== -->
<div id="orderFormModal" class="hidden fixed inset-0 z-[100] bg-black/50 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-cream border-2 border-sejahtera rounded-[28px] max-w-2xl w-full p-6 md:p-7 shadow-2xl text-sejahtera relative max-h-[92vh] overflow-y-auto">
        <button id="closeOrderFormBtn" type="button" class="absolute top-4 right-4 w-8 h-8 rounded-full hover:bg-sejahtera/10 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <h3 id="orderFormTitle" class="text-2xl font-bold mb-1">Tambah Penjualan Manual</h3>
        <p class="text-xs font-sans text-sejahtera/75 mb-5">Catat atau perbaiki transaksi pesanan yang masuk di luar web maupun dari web.</p>

        <form id="orderForm" action="<?php echo e(route('orders.store')); ?>" method="POST" class="space-y-4 font-sans text-sm">
            <?php echo csrf_field(); ?>
            <input id="orderFormMethod" type="hidden" name="_method" value="POST">

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Pemesan <span class="text-red-600">*</span></label>
                    <input id="ofCustomerName" name="customer_name" type="text" required
                           class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-sejahtera">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Nomor Telepon / WA</label>
                    <input id="ofCustomerPhone" name="customer_phone" type="text"
                           class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-sejahtera">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Jenis Pesanan</label>
                    <select id="ofOrderType" name="order_type" class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm">
                        <?php $__currentLoopData = \App\Models\Order::ALLOWED_ORDER_TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Metode Pembayaran</label>
                    <select id="ofPaymentMethod" name="payment_method" class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm">
                        <?php $__currentLoopData = \App\Models\Order::ALLOWED_PAYMENT_METHODS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($method); ?>"><?php echo e($method); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Sumber Penjualan</label>
                    <select id="ofSource" name="source" class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm">
                        <?php $__currentLoopData = \App\Models\Order::ALLOWED_SOURCES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($src); ?>"><?php echo e($src); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Status Transaksi</label>
                    <select id="ofStatus" name="status" class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm">
                        <?php $__currentLoopData = \App\Models\Order::ALLOWED_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Tanggal &amp; Waktu Penjualan</label>
                    <input id="ofSoldAt" name="sold_at" type="datetime-local"
                           class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Catatan (Opsional)</label>
                <input id="ofNotes" name="notes" type="text" placeholder="Misal: Pesan lewat kasir / GrabFood / GoFood"
                       class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm">
            </div>

            <!-- Item Pesanan Dinamis -->
            <div class="border-t border-sejahtera/20 pt-4">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-bold uppercase tracking-wider">Daftar Menu yang Dibeli</label>
                    <button id="addOrderItemRowBtn" type="button"
                            class="text-xs font-bold px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera hover:bg-sejahtera hover:text-white transition">
                        + Tambah Item
                    </button>
                </div>

                <div id="orderItemsContainer" class="space-y-2.5"></div>

                <div class="flex items-center justify-between mt-3 pt-3 border-t border-sejahtera/15">
                    <span class="text-xs font-bold text-sejahtera/75">Perkiraan Total</span>
                    <span id="ofTotalPreview" class="text-lg font-extrabold text-sejahtera">Rp 0</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button id="cancelOrderFormBtn" type="button"
                        class="px-5 py-2 rounded-full border border-sejahtera text-sejahtera font-semibold text-sm hover:bg-sejahtera/10 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-6 py-2 rounded-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold text-sm transition shadow-sm">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (() => {
        const panel = document.getElementById('transactionsPanel');
        if (!panel) return;

        const menus = JSON.parse(panel.dataset.menus || '[]');
        const menuMap = new Map(menus.map(m => [String(m.id), m]));
        const storeUrl = <?php echo json_encode(route('orders.store'), 15, 512) ?>;
        const updateUrlTemplate = <?php echo json_encode(route('orders.update', ['order' => '__ORDER_ID__']), 512) ?>;

        const formatRupiah = (amount) => 'Rp ' + Number(amount || 0).toLocaleString('id-ID');

        // Pencarian cepat di tabel transaksi
        const txSearchInput = document.getElementById('txSearchInput');
        txSearchInput?.addEventListener('input', () => {
            const q = txSearchInput.value.trim().toLowerCase();
            document.querySelectorAll('.tx-row').forEach(row => {
                const hay = row.dataset.search || '';
                row.classList.toggle('hidden', q !== '' && !hay.includes(q));
            });
        });

        // Modal Detail
        const detailModal = document.getElementById('txDetailModal');
        const closeDetailBtn = document.getElementById('closeTxDetailBtn');

        function openDetailModal(order) {
            document.getElementById('detailOrderNumber').textContent = `${order.order_number} • ${order.status}`;
            document.getElementById('detailCustomerName').textContent = order.customer_name;
            document.getElementById('detailCustomerPhone').textContent = order.customer_phone || '-';
            document.getElementById('detailOrderType').textContent = order.order_type;
            document.getElementById('detailPaymentMethod').textContent = order.payment_method;
            document.getElementById('detailSource').textContent = order.source;
            document.getElementById('detailSoldAt').textContent = order.sold_at_display;
            document.getElementById('detailTotalPrice').textContent = formatRupiah(order.total_price);
            document.getElementById('detailReceiptLink').href = order.receipt_url;

            const notesWrap = document.getElementById('detailNotesWrap');
            if (order.notes) {
                document.getElementById('detailNotes').textContent = order.notes;
                notesWrap.classList.remove('hidden');
            } else {
                notesWrap.classList.add('hidden');
            }

            const listEl = document.getElementById('detailItemsList');
            listEl.innerHTML = (order.items || []).map(item => `
                <div class="flex items-center justify-between bg-white/80 border border-sejahtera/15 rounded-xl px-3 py-2">
                    <div>
                        <div class="font-bold">${item.menu_name}</div>
                        <div class="text-sejahtera/70">${item.quantity}x &times; ${formatRupiah(item.unit_price)}</div>
                        ${item.options && item.options.length ? `<div class="text-[11px] text-sejahtera/80">${item.options.join(' • ')}</div>` : ''}
                    </div>
                    <div class="font-bold">${formatRupiah(item.subtotal)}</div>
                </div>
            `).join('');

            detailModal.classList.remove('hidden');
        }

        closeDetailBtn?.addEventListener('click', () => detailModal.classList.add('hidden'));
        detailModal?.addEventListener('click', (e) => {
            if (e.target === detailModal) detailModal.classList.add('hidden');
        });

        // Modal Tambah / Edit Penjualan
        const orderModal = document.getElementById('orderFormModal');
        const orderForm = document.getElementById('orderForm');
        const orderFormMethod = document.getElementById('orderFormMethod');
        const orderFormTitle = document.getElementById('orderFormTitle');
        const orderItemsContainer = document.getElementById('orderItemsContainer');
        const ofTotalPreview = document.getElementById('ofTotalPreview');
        let itemRowIndex = 0;

        function buildMenuOptionsHtml(selectedId) {
            return menus.map(m => `
                <option value="${m.id}" ${String(m.id) === String(selectedId) ? 'selected' : ''}>
                    [${m.category === 'drink' ? 'Minuman' : 'Donat'}] ${m.name} - ${m.price}
                </option>
            `).join('');
        }

        function refreshOrderTotalPreview() {
            let total = 0;
            orderItemsContainer.querySelectorAll('.order-item-row').forEach(row => {
                const select = row.querySelector('.oi-menu-select');
                const qtyInput = row.querySelector('.oi-qty-input');
                const menu = menuMap.get(String(select.value));
                const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
                if (menu) {
                    total += menu.unit_price * qty;
                }
            });
            ofTotalPreview.textContent = formatRupiah(total);
        }

        function addItemRow(initial = null) {
            const idx = itemRowIndex++;
            const defaultMenuId = initial?.menu_id || (menus[0]?.id ?? '');
            const defaultQty = initial?.quantity || 1;
            const defaultIce = initial?.ice || 'Normal Ice';
            const defaultSugar = initial?.sugar || 'Normal Sugar';

            const row = document.createElement('div');
            row.className = 'order-item-row bg-white/85 border border-sejahtera/25 rounded-2xl p-3 space-y-2';
            row.innerHTML = `
                <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                    <select name="items[${idx}][menu_id]" class="oi-menu-select flex-1 rounded-xl border border-sejahtera/40 bg-cream/40 px-3 py-1.5 text-xs font-semibold">
                        ${buildMenuOptionsHtml(defaultMenuId)}
                    </select>
                    <div class="flex items-center gap-2">
                        <input name="items[${idx}][quantity]" type="number" min="1" max="999" value="${defaultQty}"
                               class="oi-qty-input w-20 rounded-xl border border-sejahtera/40 bg-cream/40 px-2.5 py-1.5 text-xs font-bold text-center">
                        <button type="button" class="oi-remove-btn px-2.5 py-1.5 rounded-xl bg-red-100 text-red-800 text-xs font-bold hover:bg-red-200">
                            Hapus
                        </button>
                    </div>
                </div>
                <div class="oi-drink-options hidden grid grid-cols-2 gap-2">
                    <select name="items[${idx}][ice]" class="rounded-xl border border-sejahtera/30 bg-cream/40 px-2.5 py-1 text-xs">
                        <option value="Normal Ice" ${defaultIce === 'Normal Ice' ? 'selected' : ''}>Normal Ice</option>
                        <option value="Less Ice" ${defaultIce === 'Less Ice' ? 'selected' : ''}>Less Ice</option>
                    </select>
                    <select name="items[${idx}][sugar]" class="rounded-xl border border-sejahtera/30 bg-cream/40 px-2.5 py-1 text-xs">
                        <option value="Normal Sugar" ${defaultSugar === 'Normal Sugar' ? 'selected' : ''}>Normal Sugar</option>
                        <option value="Less Sugar" ${defaultSugar === 'Less Sugar' ? 'selected' : ''}>Less Sugar</option>
                    </select>
                </div>
            `;

            const selectEl = row.querySelector('.oi-menu-select');
            const qtyEl = row.querySelector('.oi-qty-input');
            const drinkOptsEl = row.querySelector('.oi-drink-options');
            const removeBtn = row.querySelector('.oi-remove-btn');

            function syncRowCategory() {
                const menu = menuMap.get(String(selectEl.value));
                const isDrink = menu?.category === 'drink';
                drinkOptsEl.classList.toggle('hidden', !isDrink);
                drinkOptsEl.querySelectorAll('select').forEach(s => {
                    s.disabled = !isDrink;
                });
                refreshOrderTotalPreview();
            }

            selectEl.addEventListener('change', syncRowCategory);
            qtyEl.addEventListener('input', refreshOrderTotalPreview);
            removeBtn.addEventListener('click', () => {
                if (orderItemsContainer.querySelectorAll('.order-item-row').length > 1) {
                    row.remove();
                    refreshOrderTotalPreview();
                }
            });

            orderItemsContainer.appendChild(row);
            syncRowCategory();
        }

        function currentJakartaDatetimeLocal() {
            const now = new Date();
            const offsetMs = now.getTimezoneOffset() * 60000;
            const local = new Date(now.getTime() - offsetMs);
            return local.toISOString().slice(0, 16);
        }

        function openAddOrderModal() {
            orderFormTitle.textContent = 'Tambah Penjualan Manual';
            orderForm.action = storeUrl;
            orderFormMethod.value = 'POST';

            document.getElementById('ofCustomerName').value = '';
            document.getElementById('ofCustomerPhone').value = '';
            document.getElementById('ofOrderType').value = 'Take Away';
            document.getElementById('ofPaymentMethod').value = 'Tunai';
            document.getElementById('ofSource').value = 'Luar Web';
            document.getElementById('ofStatus').value = 'Berhasil';
            document.getElementById('ofSoldAt').value = currentJakartaDatetimeLocal();
            document.getElementById('ofNotes').value = '';

            orderItemsContainer.innerHTML = '';
            itemRowIndex = 0;
            addItemRow();
            orderModal.classList.remove('hidden');
        }

        function openEditOrderModal(order) {
            orderFormTitle.textContent = `Edit Transaksi ${order.order_number}`;
            orderForm.action = updateUrlTemplate.replace('__ORDER_ID__', order.id);
            orderFormMethod.value = 'PUT';

            document.getElementById('ofCustomerName').value = order.customer_name || '';
            document.getElementById('ofCustomerPhone').value = order.customer_phone || '';
            document.getElementById('ofOrderType').value = order.order_type || 'Take Away';
            document.getElementById('ofPaymentMethod').value = order.payment_method || 'Tunai';
            document.getElementById('ofSource').value = order.source || 'Web';
            document.getElementById('ofStatus').value = order.status || 'Berhasil';
            document.getElementById('ofSoldAt').value = order.sold_at_local || currentJakartaDatetimeLocal();
            document.getElementById('ofNotes').value = order.notes || '';

            orderItemsContainer.innerHTML = '';
            itemRowIndex = 0;
            if (order.items && order.items.length > 0) {
                order.items.forEach(item => addItemRow(item));
            } else {
                addItemRow();
            }
            orderModal.classList.remove('hidden');
        }

        document.getElementById('openAddOrderBtn')?.addEventListener('click', openAddOrderModal);
        document.getElementById('addOrderItemRowBtn')?.addEventListener('click', () => addItemRow());
        document.getElementById('closeOrderFormBtn')?.addEventListener('click', () => orderModal.classList.add('hidden'));
        document.getElementById('cancelOrderFormBtn')?.addEventListener('click', () => orderModal.classList.add('hidden'));
        orderModal?.addEventListener('click', (e) => {
            if (e.target === orderModal) orderModal.classList.add('hidden');
        });

        document.getElementById('txTableBody')?.addEventListener('click', (e) => {
            const row = e.target.closest('.tx-row');
            if (!row) return;
            const order = JSON.parse(row.dataset.order || '{}');

            if (e.target.closest('.tx-detail-btn')) {
                openDetailModal(order);
            } else if (e.target.closest('.tx-edit-btn')) {
                openEditOrderModal(order);
            }
        });
    })();
</script>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/partials/transactions-panel.blade.php ENDPATH**/ ?>