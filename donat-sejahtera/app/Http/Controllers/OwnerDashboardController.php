<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    /**
     * Halaman Owner: ringkasan penjualan Seminggu, Sebulan, Setahun & kelola transaksi.
     */
    public function index(Request $request): View
    {
        $period = in_array($request->query('period'), ['week', 'month', 'year', 'all'], true)
            ? $request->query('period')
            : 'week';

        $summaries = [
            'week' => $this->buildPeriodSummary('week', 'Minggu Ini'),
            'month' => $this->buildPeriodSummary('month', 'Bulan Ini'),
            'year' => $this->buildPeriodSummary('year', 'Tahun Ini'),
        ];

        $orders = Order::with('items')
            ->inPeriod($period)
            ->orderByRaw('COALESCE(sold_at, created_at) DESC')
            ->orderByDesc('id')
            ->get();

        $selectedSummary = $period === 'all'
            ? $this->buildPeriodSummary('all', 'Semua Waktu')
            : $summaries[$period];

        $topMenus = $this->getTopSellingMenus($period);
        $menus = Menu::orderBy('category')->orderBy('name')->get();

        return view('owner', [
            'period' => $period,
            'summaries' => $summaries,
            'selectedSummary' => $selectedSummary,
            'topMenus' => $topMenus,
            'orders' => $orders,
            'menus' => $menus,
        ]);
    }

    private function buildPeriodSummary(string $period, string $label): array
    {
        $validOrdersQuery = Order::query()
            ->inPeriod($period)
            ->where('status', '!=', 'Dibatalkan');

        $totalOrders = (clone $validOrdersQuery)->count();
        $totalRevenue = (int) (clone $validOrdersQuery)->sum('total_price');
        $totalItemsSold = (int) (clone $validOrdersQuery)->sum('total_items');

        $range = Order::periodRange($period);

        $categoryBreakdown = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->when($range, fn ($query) => $query->whereBetween(DB::raw('COALESCE(orders.sold_at, orders.created_at)'), $range))
            ->selectRaw("
                SUM(CASE WHEN order_items.menu_category = 'doughnut' THEN order_items.quantity ELSE 0 END) as doughnut_qty,
                SUM(CASE WHEN order_items.menu_category = 'drink' THEN order_items.quantity ELSE 0 END) as drink_qty
            ")
            ->first();

        return [
            'label' => $label,
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'total_items_sold' => $totalItemsSold,
            'doughnut_qty' => (int) ($categoryBreakdown->doughnut_qty ?? 0),
            'drink_qty' => (int) ($categoryBreakdown->drink_qty ?? 0),
        ];
    }

    private function getTopSellingMenus(string $period)
    {
        $range = Order::periodRange($period);

        return OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->when($range, fn ($query) => $query->whereBetween(DB::raw('COALESCE(orders.sold_at, orders.created_at)'), $range))
            ->groupBy('order_items.menu_name', 'order_items.menu_category')
            ->selectRaw('order_items.menu_name, order_items.menu_category, SUM(order_items.quantity) as total_qty, SUM(order_items.subtotal) as total_revenue')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();
    }
}
