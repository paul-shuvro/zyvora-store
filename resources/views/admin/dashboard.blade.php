@extends('layouts.admin')

@section('admin_content')

<div class="zyvora-admin-overview-head">
    <div>
        <span class="zyvora-admin-kicker">Live Store Overview</span>
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p>Products, customers, orders, and storefront tools are now together in one workspace.</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-dark px-4">Review Orders</a>
</div>

<div class="zyvora-admin-overview-grid">
    <a href="{{ route('admin.products.edit') }}" class="zyvora-admin-overview-card">
        <span><span>Total Products</span><strong>{{ $totalProducts }}</strong><small>{{ $activeProducts }} active / {{ $outOfStockProducts }} out of stock</small></span>
        <i class="bi bi-box-seam-fill zyvora-admin-overview-icon"></i>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="zyvora-admin-overview-card">
        <span><span>Total Orders</span><strong>{{ $totalOrders }}</strong><small>{{ $pendingOrders }} waiting for action</small></span>
        <i class="bi bi-bag-check-fill zyvora-admin-overview-icon"></i>
    </a>
    <div class="zyvora-admin-overview-card">
        <span><span>Store Revenue</span><strong>${{ number_format((float) $totalRevenue, 2) }}</strong><small>Excluding cancelled orders</small></span>
        <i class="bi bi-graph-up-arrow zyvora-admin-overview-icon"></i>
    </div>
    <div class="zyvora-admin-overview-card">
        <span><span>Customers</span><strong>{{ $totalCustomers }}</strong><small>{{ $trendingProducts }} trending products</small></span>
        <i class="bi bi-people-fill zyvora-admin-overview-icon"></i>
    </div>
</div>

<div class="zyvora-admin-dashboard-columns">
    <section class="zyvora-admin-panel">
        <div class="zyvora-admin-panel-head">
            <h2>Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}">View All</a>
        </div>
        @forelse ($recentOrders as $order)
            <a href="{{ route('admin.orders.show', $order) }}" class="zyvora-admin-recent-row">
                <span><strong>{{ $order->order_number }}</strong><small>{{ $order->placed_at->format('M d, Y / h:i A') }}</small></span>
                <span><strong>{{ $order->customer_name }}</strong><small>{{ $order->phone }}</small></span>
                <span class="zyvora-admin-status">{{ $order->status }}</span>
                <strong>${{ number_format((float) $order->total, 2) }}</strong>
            </a>
        @empty
            <div class="zyvora-admin-empty">No orders have been placed yet.</div>
        @endforelse
    </section>

    <section class="zyvora-admin-panel">
        <div class="zyvora-admin-panel-head">
            <h2>Low Stock</h2>
            <a href="{{ route('admin.products.edit') }}">Manage</a>
        </div>
        @forelse ($lowStockProducts as $product)
            <a href="{{ route('admin.products.item.edit', $product) }}" class="zyvora-admin-stock-row">
                <span><strong>{{ $product->name }}</strong><small>{{ $product->sku ?: $product->category_name }}</small></span>
                <span class="zyvora-admin-status">{{ $product->stock_quantity }} left</span>
            </a>
        @empty
            <div class="zyvora-admin-empty">All active products have healthy stock.</div>
        @endforelse
    </section>
</div>
@endsection
