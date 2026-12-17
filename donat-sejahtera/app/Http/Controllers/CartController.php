<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    private const ALLOWED_ICE = ['Normal Ice', 'Less Ice'];
    private const ALLOWED_SUGAR = ['Normal Sugar', 'Less Sugar'];

    /**
     * Halaman keranjang & tab check out.
     */
    public function index(Request $request): View
    {
        $cart = $this->buildCartPayload();
        $activeTab = $request->query('tab') === 'checkout' ? 'checkout' : 'keranjang';

        return view('cart', [
            'cart' => $cart,
            'activeTab' => $activeTab,
            'order' => null,
        ]);
    }

    /**
     * Tambah item menu dari database ke keranjang (session).
     */
    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'ice' => ['nullable', 'string'],
            'sugar' => ['nullable', 'string'],
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $ice = null;
        $sugar = null;
        if ($menu->category === 'drink') {
            $ice = in_array($validated['ice'] ?? '', self::ALLOWED_ICE, true)
                ? $validated['ice']
                : 'Normal Ice';
            $sugar = in_array($validated['sugar'] ?? '', self::ALLOWED_SUGAR, true)
                ? $validated['sugar']
                : 'Normal Sugar';
        }

        $key = $this->makeCartKey($menu->id, $ice, $sugar);
        $sessionCart = session('cart', []);

        if (isset($sessionCart[$key])) {
            $sessionCart[$key]['quantity'] = min(99, $sessionCart[$key]['quantity'] + $quantity);
        } else {
            $sessionCart[$key] = [
                'key' => $key,
                'menu_id' => $menu->id,
                'quantity' => $quantity,
                'ice' => $ice,
                'sugar' => $sugar,
            ];
        }

        session(['cart' => $sessionCart]);
        $cart = $this->buildCartPayload();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$menu->name} berhasil ditambahkan ke keranjang.",
                'total_qty' => $cart['total_qty'],
                'cart' => $cart,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$menu->name} berhasil ditambahkan ke keranjang.");
    }

    /**
     * Ubah jumlah item di keranjang.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $sessionCart = session('cart', []);
        $key = $validated['key'];

        if (isset($sessionCart[$key])) {
            if ($validated['quantity'] <= 0) {
                unset($sessionCart[$key]);
            } else {
                $sessionCart[$key]['quantity'] = (int) $validated['quantity'];
            }
            session(['cart' => $sessionCart]);
        }

        $cart = $this->buildCartPayload();

        if ($request->expectsJson()) {
            return response()->json([
                'total_qty' => $cart['total_qty'],
                'cart' => $cart,
            ]);
        }

        return redirect()->route('cart.index');
    }

    /**
     * Hapus satu item dari keranjang.
     */
    public function remove(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
        ]);

        $sessionCart = session('cart', []);
        unset($sessionCart[$validated['key']]);
        session(['cart' => $sessionCart]);

        $cart = $this->buildCartPayload();

        if ($request->expectsJson()) {
            return response()->json([
                'total_qty' => $cart['total_qty'],
                'cart' => $cart,
            ]);
        }

        return redirect()->route('cart.index');
    }

    /**
     * Kosongkan seluruh keranjang.
     */
    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget('cart');

        if ($request->expectsJson()) {
            return response()->json([
                'total_qty' => 0,
                'cart' => ['items' => [], 'total_qty' => 0, 'total_price' => 0],
            ]);
        }

        return redirect()->route('cart.index');
    }

    /**
     * Proses check out, simpan pesanan ke database, dan tampilkan nomor pesanan.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $cart = $this->buildCartPayload();

        if (count($cart['items']) === 0) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong. Silakan pilih menu terlebih dahulu.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'order_type' => ['required', 'in:Take Away,Dine In,Delivery'],
            'payment_method' => ['required', 'in:Tunai,QRIS,Transfer Bank'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
        ]);

        $order = DB::transaction(function () use ($cart, $validated) {
            $orderNumber = $this->generateOrderNumber();

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'order_type' => $validated['order_type'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'total_items' => $cart['total_qty'],
                'total_price' => $cart['total_price'],
                'status' => 'Berhasil',
            ]);

            foreach ($cart['items'] as $item) {
                $options = $item['category'] === 'drink'
                    ? array_filter([
                        'ice' => $item['ice'] ?? null,
                        'sugar' => $item['sugar'] ?? null,
                    ])
                    : null;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['name'],
                    'menu_category' => $item['category'],
                    'menu_img' => $item['img'],
                    'options' => $options ?: null,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.success', ['orderNumber' => $order->order_number]);
    }

    /**
     * Halaman rincian pesanan berhasil beserta nomor pesanan.
     */
    public function success(string $orderNumber): View
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('cart', [
            'cart' => $this->buildCartPayload(),
            'activeTab' => 'success',
            'order' => $order,
        ]);
    }

    /**
     * Susun data keranjang dengan mengambil harga & detail terbaru langsung dari tabel menus.
     */
    private function buildCartPayload(): array
    {
        $sessionCart = session('cart', []);
        if (empty($sessionCart)) {
            return [
                'items' => [],
                'total_qty' => 0,
                'total_price' => 0,
            ];
        }

        $menuIds = collect($sessionCart)->pluck('menu_id')->unique()->values();
        $menus = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $items = [];
        $validSessionCart = [];
        $totalQty = 0;
        $totalPrice = 0;

        foreach ($sessionCart as $key => $entry) {
            $menu = $menus->get($entry['menu_id'] ?? null);
            if (! $menu) {
                continue;
            }

            $qty = max(1, (int) ($entry['quantity'] ?? 1));
            $unitPrice = $menu->priceInRupiah();
            $subtotal = $unitPrice * $qty;

            $validSessionCart[$key] = $entry;
            $items[] = [
                'key' => $key,
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'category' => $menu->category,
                'price_label' => $menu->price,
                'unit_price' => $unitPrice,
                'desc' => $menu->desc,
                'img' => $menu->img,
                'quantity' => $qty,
                'ice' => $entry['ice'] ?? null,
                'sugar' => $entry['sugar'] ?? null,
                'subtotal' => $subtotal,
            ];

            $totalQty += $qty;
            $totalPrice += $subtotal;
        }

        if (count($validSessionCart) !== count($sessionCart)) {
            session(['cart' => $validSessionCart]);
        }

        return [
            'items' => $items,
            'total_qty' => $totalQty,
            'total_price' => $totalPrice,
        ];
    }

    private function makeCartKey(int $menuId, ?string $ice, ?string $sugar): string
    {
        if ($ice === null && $sugar === null) {
            return "menu:{$menuId}";
        }

        return "menu:{$menuId}|{$ice}|{$sugar}";
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'SD-' . now()->format('Ymd');

        do {
            $candidate = $prefix . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
