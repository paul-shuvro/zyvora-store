<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $dayExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('%d', placed_at) AS INTEGER)",
            'pgsql' => 'EXTRACT(DAY FROM placed_at)',
            default => 'DAY(placed_at)',
        };

        $salesByDay = Order::query()
            ->whereNotIn('status', ['cancelled'])
            ->whereBetween('placed_at', [$monthStart, $monthEnd])
            ->selectRaw("{$dayExpression} as day, SUM(total) as revenue")
            ->groupByRaw($dayExpression)
            ->pluck('revenue', 'day')
            ->map(fn ($total) => (float) $total);

        $salesChart = collect(range(1, $monthStart->daysInMonth))
            ->map(fn (int $day) => [
                'day' => $day,
                'value' => $salesByDay->get($day, 0),
            ]);

        $topCategories = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select('products.category_name', DB::raw('SUM(order_items.quantity) as sold_quantity'))
            ->groupBy('products.category_name')
            ->orderByDesc('sold_quantity')
            ->limit(3)
            ->get();

        $topCategoryTotal = max(1, (int) $topCategories->sum('sold_quantity'));
        $categoryColors = ['#ff6600', '#ffad42', '#384b73'];

        $topCategories->each(function (OrderItem $category, int $index) use ($topCategoryTotal, $categoryColors): void {
            $category->percentage = round(((int) $category->sold_quantity / $topCategoryTotal) * 100);
            $category->chart_color = $categoryColors[$index] ?? '#8994a5';
        });

        return view('admin.dashboard', [
            'totalProducts' => Product::query()->count(),
            'activeProducts' => Product::query()->where('status', true)->count(),
            'outOfStockProducts' => Product::query()->where('stock_quantity', '<=', 0)->count(),
            'trendingProducts' => Product::query()->where('is_trending', true)->count(),
            'totalOrders' => Order::query()->count(),
            'pendingOrders' => Order::query()->where('status', 'pending')->count(),
            'totalRevenue' => Order::query()->whereNotIn('status', ['cancelled'])->sum('total'),
            'totalCustomers' => User::query()->where('is_admin', false)->count(),
            'recentOrders' => Order::query()->latest('placed_at')->limit(6)->get(),
            'lowStockProducts' => Product::query()
                ->where('status', true)
                ->where('stock_quantity', '<=', 5)
                ->orderBy('stock_quantity')
                ->limit(6)
                ->get(),
            'salesChart' => $salesChart,
            'salesMonth' => $monthStart->format('F Y'),
            'topCategories' => $topCategories,
        ]);
    }
}
