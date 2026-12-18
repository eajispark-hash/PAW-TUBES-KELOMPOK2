<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Page Admin - Sejahtera Doughnut</title>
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

    <?php echo $__env->make('partials.dashboard-header', ['pageTitle' => 'Page Admin', 'roleLabel' => 'Admin'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- ==================== HEADER BIRU ADMIN & TAB ==================== -->
    <section class="bg-sejahtera text-white py-8 px-6">
        <div class="max-w-6xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold tracking-wide">Page Admin</h1>
            <div class="w-56 md:w-72 h-[2px] bg-white/90 mx-auto mt-3 mb-6"></div>

            <div class="inline-flex items-center bg-white/15 p-1.5 rounded-full gap-2">
                <button id="adminTabMenuBtn" type="button" data-admin-tab="menu"
                        class="admin-tab-btn px-6 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'menu' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>">
                    Kelola Menu (<?php echo e($menus->count()); ?>)
                </button>
                <button id="adminTabTxBtn" type="button" data-admin-tab="transaksi"
                        class="admin-tab-btn px-6 py-2 rounded-full text-sm font-sans font-bold transition <?php echo e($activeTab === 'transaksi' ? 'bg-white text-sejahtera shadow' : 'text-white hover:bg-white/10'); ?>">
                    Data Transaksi (<?php echo e($orders->count()); ?>)
                </button>
            </div>
        </div>
    </section>

    <!-- ==================== KONTEN UTAMA ADMIN ==================== -->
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

        <!-- ==================== TAB 1: KELOLA MENU ==================== -->
        <section id="adminPanelMenu" class="<?php echo e($activeTab === 'menu' ? '' : 'hidden'); ?>">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <input id="adminMenuSearch" type="text" placeholder="Cari nama menu..."
                           class="w-full sm:w-64 rounded-full border border-sejahtera/40 bg-white/80 px-4 py-2 text-sm font-sans focus:outline-none focus:border-sejahtera">

                    <div class="inline-flex items-center gap-1.5 font-sans text-xs font-bold">
                        <button type="button" data-cat-filter="all" class="admin-cat-btn px-3.5 py-2 rounded-full bg-sejahtera text-white transition">Semua</button>
                        <button type="button" data-cat-filter="doughnut" class="admin-cat-btn px-3.5 py-2 rounded-full border border-sejahtera/40 text-sejahtera hover:bg-sejahtera/10 transition">Donat</button>
                        <button type="button" data-cat-filter="drink" class="admin-cat-btn px-3.5 py-2 rounded-full border border-sejahtera/40 text-sejahtera hover:bg-sejahtera/10 transition">Minuman</button>
                    </div>
                </div>

                <button id="openAddMenuBtn" type="button"
                        class="inline-flex items-center justify-center gap-2 bg-sejahtera hover:bg-sejahtera-dark text-white text-sm font-sans font-bold px-6 py-2.5 rounded-full transition shadow-sm shrink-0">
                    <span>+ Tambah Menu Baru</span>
                </button>
            </div>

            <div class="border-[1.5px] border-sejahtera rounded-[24px] bg-white/80 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm font-sans">
                        <thead>
                            <tr class="bg-sejahtera text-white text-xs uppercase tracking-wider">
                                <th class="px-4 py-3.5">Foto</th>
                                <th class="px-4 py-3.5">Menu &amp; Deskripsi</th>
                                <th class="px-4 py-3.5">Kategori</th>
                                <th class="px-4 py-3.5">Edit Harga Cepat</th>
                                <th class="px-4 py-3.5 text-center">Aksi Menu</th>
                            </tr>
                        </thead>
                        <tbody id="adminMenuTableBody" class="divide-y divide-sejahtera/15">
                            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $menuPayload = [
                                        'id' => $menu->id,
                                        'name' => $menu->name,
                                        'category' => $menu->category,
                                        'price' => $menu->price,
                                        'desc' => $menu->desc,
                                        'img_url' => asset('assets/images/' . $menu->img),
                                    ];
                                ?>
                                <tr class="admin-menu-row hover:bg-cream/60 transition align-middle"
                                    data-name="<?php echo e(strtolower($menu->name)); ?>"
                                    data-category="<?php echo e($menu->category); ?>"
                                    data-menu='<?php echo json_encode($menuPayload, 15, 512) ?>'>
                                    <td class="px-4 py-3">
                                        <img src="<?php echo e(asset('assets/images/' . $menu->img)); ?>" alt="<?php echo e($menu->name); ?>"
                                             class="w-14 h-14 object-cover rounded-xl border border-sejahtera/20 bg-white">
                                    </td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <div class="font-bold text-base text-sejahtera font-serif"><?php echo e($menu->name); ?></div>
                                        <div class="text-xs text-sejahtera/75 mt-0.5"><?php echo e($menu->desc); ?></div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?php echo e($menu->category === 'drink' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-900'); ?>">
                                            <?php echo e($menu->category === 'drink' ? 'Minuman' : 'Donat'); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <form action="<?php echo e(route('admin.menus.updatePrice', $menu)); ?>" method="POST" class="inline-flex items-center gap-2">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <input type="text" name="price" value="<?php echo e($menu->price); ?>" required
                                                   aria-label="Harga <?php echo e($menu->name); ?>"
                                                   class="w-24 rounded-xl border border-sejahtera/40 bg-cream/60 px-2.5 py-1.5 text-xs font-bold text-sejahtera focus:outline-none focus:border-sejahtera">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-sejahtera/10 text-sejahtera hover:bg-sejahtera hover:text-white text-xs font-bold transition">
                                                Simpan Harga
                                            </button>
                                        </form>
                                        <div class="text-[11px] text-sejahtera/65 mt-1">
                                            Nilai saat ini: <?php echo e($formatRupiah($menu->priceInRupiah())); ?>

                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    class="edit-menu-btn px-3 py-1.5 rounded-full bg-amber-100 text-amber-900 text-xs font-bold hover:bg-amber-200 transition">
                                                Edit Menu &amp; Foto
                                            </button>
                                            <form action="<?php echo e(route('admin.menus.destroy', $menu)); ?>" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus menu <?php echo e($menu->name); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-full bg-red-100 text-red-800 text-xs font-bold hover:bg-red-200 transition">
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
        </section>

        <!-- ==================== TAB 2: DATA TRANSAKSI & PENJUALAN ==================== -->
        <section id="adminPanelTx" class="<?php echo e($activeTab === 'transaksi' ? '' : 'hidden'); ?>">
            <?php echo $__env->make('partials.transactions-panel', ['orders' => $orders, 'menus' => $menus], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    </main>

    <!-- ==================== MODAL TAMBAH / EDIT MENU (+ UPLOAD FOTO) ==================== -->
    <div id="menuFormModal" class="hidden fixed inset-0 z-[100] bg-black/50 backdrop-blur-[2px] flex items-center justify-center p-4">
        <div class="bg-cream border-2 border-sejahtera rounded-[28px] max-w-lg w-full p-6 md:p-7 shadow-2xl text-sejahtera relative max-h-[92vh] overflow-y-auto">
            <button id="closeMenuModalBtn" type="button" class="absolute top-4 right-4 w-8 h-8 rounded-full hover:bg-sejahtera/10 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <h3 id="menuModalTitle" class="text-2xl font-bold mb-1">Tambah Menu Baru</h3>
            <p class="text-xs font-sans text-sejahtera/75 mb-5">Lengkapi detail menu dan upload foto produk.</p>

            <form id="menuForm" action="<?php echo e(route('admin.menus.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4 font-sans text-sm">
                <?php echo csrf_field(); ?>
                <input id="menuFormMethod" type="hidden" name="_method" value="POST">

                <div>
                    <label for="mfName" class="block text-xs font-bold mb-1">Nama Menu <span class="text-red-600">*</span></label>
                    <input id="mfName" name="name" type="text" required placeholder="Contoh: Donat Coklat Hazelnut"
                           class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-sejahtera">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="mfCategory" class="block text-xs font-bold mb-1">Kategori <span class="text-red-600">*</span></label>
                        <select id="mfCategory" name="category" required
                                class="w-full rounded-xl border border-sejahtera/40 bg-white px-3 py-2 text-sm focus:outline-none focus:border-sejahtera">
                            <option value="doughnut">Donat (Doughnut)</option>
                            <option value="drink">Minuman (Drink)</option>
                        </select>
                    </div>
                    <div>
                        <label for="mfPrice" class="block text-xs font-bold mb-1">Harga <span class="text-red-600">*</span></label>
                        <input id="mfPrice" name="price" type="text" required placeholder="Contoh: 15k atau 15000"
                               class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-sejahtera">
                    </div>
                </div>

                <div>
                    <label for="mfDesc" class="block text-xs font-bold mb-1">Deskripsi / Komposisi <span class="text-red-600">*</span></label>
                    <textarea id="mfDesc" name="desc" rows="2" required placeholder="Contoh: (Potato donut, dark chocolate glaze, hazelnut)"
                              class="w-full rounded-xl border border-sejahtera/40 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-sejahtera"></textarea>
                </div>

                <div>
                    <label for="mfPhoto" class="block text-xs font-bold mb-1">
                        Upload Foto Menu <span id="mfPhotoRequiredMark" class="text-red-600">*</span>
                    </label>
                    <div class="flex items-center gap-4">
                        <img id="mfPhotoPreview" src="" alt="Preview Foto Menu"
                             class="hidden w-16 h-16 object-cover rounded-xl border border-sejahtera/25 bg-white shrink-0">
                        <div class="flex-1">
                            <input id="mfPhoto" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp"
                                   class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-sejahtera file:text-white hover:file:bg-sejahtera-dark">
                            <p id="mfPhotoHelp" class="text-[11px] text-sejahtera/70 mt-1">Format: JPG, PNG, WEBP (maks. 4MB).</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button id="cancelMenuModalBtn" type="button"
                            class="px-5 py-2 rounded-full border border-sejahtera text-sejahtera font-semibold text-sm hover:bg-sejahtera/10 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-6 py-2 rounded-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold text-sm transition shadow-sm">
                        Simpan Menu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switcher Kelola Menu <-> Data Transaksi
        const adminPanelMenu = document.getElementById('adminPanelMenu');
        const adminPanelTx = document.getElementById('adminPanelTx');
        const adminTabMenuBtn = document.getElementById('adminTabMenuBtn');
        const adminTabTxBtn = document.getElementById('adminTabTxBtn');

        function switchAdminTab(tab) {
            const isTx = tab === 'transaksi';
            adminPanelMenu.classList.toggle('hidden', isTx);
            adminPanelTx.classList.toggle('hidden', !isTx);

            adminTabMenuBtn.classList.toggle('bg-white', !isTx);
            adminTabMenuBtn.classList.toggle('text-sejahtera', !isTx);
            adminTabMenuBtn.classList.toggle('shadow', !isTx);
            adminTabMenuBtn.classList.toggle('text-white', isTx);

            adminTabTxBtn.classList.toggle('bg-white', isTx);
            adminTabTxBtn.classList.toggle('text-sejahtera', isTx);
            adminTabTxBtn.classList.toggle('shadow', isTx);
            adminTabTxBtn.classList.toggle('text-white', !isTx);

            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url);
        }

        document.querySelectorAll('.admin-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => switchAdminTab(btn.dataset.adminTab));
        });

        // Filter search & kategori menu di tabel Admin
        let activeCatFilter = 'all';
        const adminMenuSearch = document.getElementById('adminMenuSearch');

        function filterAdminMenus() {
            const q = (adminMenuSearch?.value || '').trim().toLowerCase();
            document.querySelectorAll('.admin-menu-row').forEach(row => {
                const matchName = q === '' || (row.dataset.name || '').includes(q);
                const matchCat = activeCatFilter === 'all' || row.dataset.category === activeCatFilter;
                row.classList.toggle('hidden', !(matchName && matchCat));
            });
        }

        adminMenuSearch?.addEventListener('input', filterAdminMenus);
        document.querySelectorAll('.admin-cat-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                activeCatFilter = btn.dataset.catFilter;
                document.querySelectorAll('.admin-cat-btn').forEach(b => {
                    const active = b.dataset.catFilter === activeCatFilter;
                    b.classList.toggle('bg-sejahtera', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border', !active);
                    b.classList.toggle('border-sejahtera/40', !active);
                    b.classList.toggle('text-sejahtera', !active);
                });
                filterAdminMenus();
            });
        });

        // Modal Tambah / Edit Menu
        const menuModal = document.getElementById('menuFormModal');
        const menuForm = document.getElementById('menuForm');
        const menuFormMethod = document.getElementById('menuFormMethod');
        const menuModalTitle = document.getElementById('menuModalTitle');
        const mfPhoto = document.getElementById('mfPhoto');
        const mfPhotoPreview = document.getElementById('mfPhotoPreview');
        const mfPhotoRequiredMark = document.getElementById('mfPhotoRequiredMark');
        const mfPhotoHelp = document.getElementById('mfPhotoHelp');

        const storeMenuUrl = <?php echo json_encode(route('admin.menus.store'), 15, 512) ?>;
        const updateMenuUrlTemplate = <?php echo json_encode(route('admin.menus.update', ['menu' => '__MENU_ID__']), 512) ?>;

        function openAddMenuModal() {
            menuModalTitle.textContent = 'Tambah Menu Baru';
            menuForm.action = storeMenuUrl;
            menuFormMethod.value = 'POST';

            document.getElementById('mfName').value = '';
            document.getElementById('mfCategory').value = 'doughnut';
            document.getElementById('mfPrice').value = '';
            document.getElementById('mfDesc').value = '';

            mfPhoto.value = '';
            mfPhoto.required = true;
            mfPhotoRequiredMark.classList.remove('hidden');
            mfPhotoPreview.classList.add('hidden');
            mfPhotoPreview.src = '';
            mfPhotoHelp.textContent = 'Wajib upload foto untuk menu baru (JPG, PNG, WEBP, maks. 4MB).';

            menuModal.classList.remove('hidden');
        }

        function openEditMenuModal(menu) {
            menuModalTitle.textContent = `Edit Menu: ${menu.name}`;
            menuForm.action = updateMenuUrlTemplate.replace('__MENU_ID__', menu.id);
            menuFormMethod.value = 'PUT';

            document.getElementById('mfName').value = menu.name || '';
            document.getElementById('mfCategory').value = menu.category || 'doughnut';
            document.getElementById('mfPrice').value = menu.price || '';
            document.getElementById('mfDesc').value = menu.desc || '';

            mfPhoto.value = '';
            mfPhoto.required = false;
            mfPhotoRequiredMark.classList.add('hidden');
            mfPhotoPreview.src = menu.img_url || '';
            mfPhotoPreview.classList.toggle('hidden', !menu.img_url);
            mfPhotoHelp.textContent = 'Kosongkan jika tidak ingin mengganti foto. Upload file baru untuk mengubah foto.';

            menuModal.classList.remove('hidden');
        }

        mfPhoto?.addEventListener('change', () => {
            const file = mfPhoto.files?.[0];
            if (file) {
                mfPhotoPreview.src = URL.createObjectURL(file);
                mfPhotoPreview.classList.remove('hidden');
            }
        });

        document.getElementById('openAddMenuBtn')?.addEventListener('click', openAddMenuModal);
        document.getElementById('closeMenuModalBtn')?.addEventListener('click', () => menuModal.classList.add('hidden'));
        document.getElementById('cancelMenuModalBtn')?.addEventListener('click', () => menuModal.classList.add('hidden'));
        menuModal?.addEventListener('click', (e) => {
            if (e.target === menuModal) menuModal.classList.add('hidden');
        });

        document.getElementById('adminMenuTableBody')?.addEventListener('click', (e) => {
            const btn = e.target.closest('.edit-menu-btn');
            if (!btn) return;
            const row = btn.closest('.admin-menu-row');
            const menu = JSON.parse(row?.dataset.menu || '{}');
            openEditMenuModal(menu);
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Karzael\Documents\TUGAS COOLYEAH\SMT3\PAW\PAW-TUBES-KELOMPOK2\donat-sejahtera\resources\views/admin.blade.php ENDPATH**/ ?>