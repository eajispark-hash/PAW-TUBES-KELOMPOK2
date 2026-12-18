<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderManagementController extends Controller
{
    /**
     * Tambah data penjualan manual (di luar web atau offline) oleh Admin / Owner.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrderPayload($request);

        $order = DB::transaction(function () use ($validated) {
            $soldAt = ! empty($validated['sold_at'])
                ? Carbon::parse($validated['sold_at'], 'Asia/Jakarta')->utc()
                : now();

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => null,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'order_type' => $validated['order_type'],
                'payment_method' => $validated['payment_method'],
                'source' => $validated['source'] ?? 'Luar Web',
                'notes' => $validated['notes'] ?? null,
                'total_items' => 0,
                'total_price' => 0,
                'status' => $validated['status'] ?? 'Berhasil',
                'sold_at' => $soldAt,
            ]);

            $this->syncOrderItems($order, $validated['items']);

            return $order;
        });

        return back()->with('success', "Penjualan {$order->order_number} berhasil ditambahkan.");
    }

    /**
     * Edit data transaksi yang sudah tercatat oleh Admin / Owner.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrderPayload($request);

        DB::transaction(function () use ($order, $validated) {
            $soldAt = ! empty($validated['sold_at'])
                ? Carbon::parse($validated['sold_at'], 'Asia/Jakarta')->utc()
                : ($order->sold_at ?? $order->created_at);

            $order->update([
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'order_type' => $validated['order_type'],
                'payment_method' => $validated['payment_method'],
                'source' => $validated['source'] ?? $order->source,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? $order->status,
                'sold_at' => $soldAt,
            ]);

            $order->items()->delete();
            $this->syncOrderItems($order, $validated['items']);
        });

        return back()->with('success', "Transaksi {$order->order_number} berhasil diperbarui.");
    }

    /**
     * Hapus data transaksi yang salah.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $orderNumber = $order->order_number;
        $order->delete();

        return back()->with('success', "Transaksi {$orderNumber} berhasil dihapus.");
    }

    private function validateOrderPayload(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'order_type' => ['required', Rule::in(Order::ALLOWED_ORDER_TYPES)],
            'payment_method' => ['required', Rule::in(Order::ALLOWED_PAYMENT_METHODS)],
            'source' => ['nullable', Rule::in(Order::ALLOWED_SOURCES)],
            'status' => ['nullable', Rule::in(Order::ALLOWED_STATUSES)],
            'sold_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.ice' => ['nullable', Rule::in(['Normal Ice', 'Less Ice'])],
            'items.*.sugar' => ['nullable', Rule::in(['Normal Sugar', 'Less Sugar'])],
        ], [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'items.required' => 'Minimal harus ada 1 item menu pada transaksi.',
            'items.min' => 'Minimal harus ada 1 item menu pada transaksi.',
        ]);
    }

    private function syncOrderItems(Order $order, array $rawItems): void
    {
        $menuIds = collect($rawItems)->pluck('menu_id')->unique()->values();
        $menus = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $totalItems = 0;
        $totalPrice = 0;

        foreach ($rawItems as $row) {
            $menu = $menus->get((int) $row['menu_id']);
            if (! $menu) {
                continue;
            }

            $qty = max(1, (int) $row['quantity']);
            $unitPrice = $menu->priceInRupiah();
            $subtotal = $unitPrice * $qty;

            $options = null;
            if ($menu->category === 'drink') {
                $options = array_filter([
                    'ice' => $row['ice'] ?? 'Normal Ice',
                    'sugar' => $row['sugar'] ?? 'Normal Sugar',
                ]);
            }

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'menu_category' => $menu->category,
                'menu_img' => $menu->img,
                'options' => $options ?: null,
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ]);

            $totalItems += $qty;
            $totalPrice += $subtotal;
        }

        $order->update([
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
        ]);
    }
}
