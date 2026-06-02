<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
        ]);
    }
}
