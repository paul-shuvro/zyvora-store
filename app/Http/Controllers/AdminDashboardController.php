<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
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
        ]);
    }
}
