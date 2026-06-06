<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminStoreController extends Controller
{
    public function reports(Request $request): View
    {
        $from = ($request->filled('from') ? $request->date('from') : now()->subDays(29))->startOfDay();
        $to = ($request->filled('to') ? $request->date('to') : now())->endOfDay();

        $orders = Order::query()->whereBetween('placed_at', [$from, $to]);
        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->whereNotIn('orders.status', ['cancelled'])
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as sold_quantity'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('sold_quantity')
            ->limit(10)
            ->get();

        return view('admin.store.reports', [
            'from' => $from,
            'to' => $to,
            'orderCount' => (clone $orders)->count(),
            'revenue' => (clone $orders)->whereNotIn('status', ['cancelled'])->sum('total'),
            'discounts' => (clone $orders)->sum('discount_amount'),
            'lowStockProducts' => Product::query()->where('status', true)->where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->limit(20)->get(),
            'topProducts' => $topProducts,
        ]);
    }

    public function customers(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        return view('admin.store.customers', [
            'search' => $search,
            'customers' => User::query()
                ->where('is_admin', false)
                ->withCount(['orders', 'reviews'])
                ->withSum(['orders as total_spent' => fn ($query) => $query->whereNotIn('status', ['cancelled'])], 'total')
                ->when($search, fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function reviews(Request $request): View
    {
        $status = $request->query('status', 'all');

        return view('admin.store.reviews', [
            'status' => $status,
            'reviews' => ProductReview::query()
                ->with(['user', 'product'])
                ->when($status === 'approved', fn ($query) => $query->where('is_approved', true))
                ->when($status === 'pending', fn ($query) => $query->where('is_approved', false))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function updateReview(Request $request, ProductReview $review): RedirectResponse
    {
        $validated = $request->validate(['is_approved' => ['required', 'boolean']]);
        $review->update($validated);

        return back()->with('success', 'Review status updated.');
    }

    public function coupons(): View
    {
        return view('admin.store.coupons', [
            'coupons' => Coupon::query()->latest()->paginate(15),
        ]);
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        Coupon::query()->create($this->couponData($request));

        return back()->with('success', 'Coupon created.');
    }

    public function updateCoupon(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->couponData($request, $coupon));

        return back()->with('success', 'Coupon updated.');
    }

    private function couponData(Request $request, ?Coupon $coupon = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', 'in:fixed,percent'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'minimum_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['nullable', 'boolean'],
        ]);

        return [
            ...$validated,
            'code' => strtoupper(trim($validated['code'])),
            'minimum_order_amount' => $validated['minimum_order_amount'] ?? 0,
            'status' => (bool) ($validated['status'] ?? false),
        ];
    }
}
