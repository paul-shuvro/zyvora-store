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

@php
    $chartWidth = 720;
    $chartHeight = 220;
    $chartLeft = 48;
    $chartRight = 18;
    $chartTop = 18;
    $chartBottom = 36;
    $plotWidth = $chartWidth - $chartLeft - $chartRight;
    $plotHeight = $chartHeight - $chartTop - $chartBottom;
    $chartMaximum = max(100, (float) $salesChart->max('value'));
    $linePoints = $salesChart->values()->map(function ($sale, $index) use ($salesChart, $chartLeft, $chartTop, $plotWidth, $plotHeight, $chartMaximum) {
        $x = $chartLeft + ($index * ($plotWidth / max(1, $salesChart->count() - 1)));
        $y = $chartTop + $plotHeight - (((float) $sale['value'] / $chartMaximum) * $plotHeight);

        return round($x, 2).','.round($y, 2);
    })->implode(' ');
    $areaPoints = $chartLeft.','.($chartTop + $plotHeight).' '.$linePoints.' '.($chartLeft + $plotWidth).','.($chartTop + $plotHeight);
    $donutStart = 0;
    $donutSegments = $topCategories->map(function ($category) use (&$donutStart) {
        $segmentStart = $donutStart;
        $donutStart += $category->percentage;

        return "{$category->chart_color} {$segmentStart}% {$donutStart}%";
    })->implode(', ');
@endphp

<div class="zyvora-admin-analytics-grid">
    <section class="zyvora-admin-panel zyvora-admin-sales-panel">
        <div class="zyvora-admin-panel-head">
            <div>
                <h2>Sales Overview</h2>
                <p>Revenue from completed and active orders</p>
            </div>
            <span class="zyvora-admin-period"><i class="bi bi-calendar3"></i> {{ $salesMonth }}</span>
        </div>

        <div class="zyvora-admin-chart-wrap">
            <svg class="zyvora-admin-sales-chart" viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Sales overview for {{ $salesMonth }}">
                <defs>
                    <linearGradient id="zyvoraSalesFill" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="#ff6600" stop-opacity=".24"/>
                        <stop offset="100%" stop-color="#ff6600" stop-opacity="0"/>
                    </linearGradient>
                </defs>

                @for ($line = 0; $line <= 4; $line++)
                    @php
                        $gridY = $chartTop + (($plotHeight / 4) * $line);
                        $gridValue = $chartMaximum - (($chartMaximum / 4) * $line);
                    @endphp
                    <line x1="{{ $chartLeft }}" y1="{{ $gridY }}" x2="{{ $chartLeft + $plotWidth }}" y2="{{ $gridY }}" class="zyvora-chart-grid-line"/>
                    <text x="0" y="{{ $gridY + 4 }}" class="zyvora-chart-axis-label">${{ number_format($gridValue, 0) }}</text>
                @endfor

                <polygon points="{{ $areaPoints }}" fill="url(#zyvoraSalesFill)"/>
                <polyline points="{{ $linePoints }}" class="zyvora-chart-sales-line"/>

                @foreach ($salesChart as $index => $sale)
                    @if ($sale['value'] > 0)
                        @php
                            $pointX = $chartLeft + ($index * ($plotWidth / max(1, $salesChart->count() - 1)));
                            $pointY = $chartTop + $plotHeight - (((float) $sale['value'] / $chartMaximum) * $plotHeight);
                        @endphp
                        <circle cx="{{ $pointX }}" cy="{{ $pointY }}" r="3.5" class="zyvora-chart-sales-point">
                            <title>Day {{ $sale['day'] }}: ${{ number_format((float) $sale['value'], 2) }}</title>
                        </circle>
                    @endif

                    @if ($sale['day'] === 1 || $sale['day'] % 5 === 0 || $sale['day'] === $salesChart->count())
                        @php
                            $labelX = $chartLeft + ($index * ($plotWidth / max(1, $salesChart->count() - 1)));
                        @endphp
                        <text x="{{ $labelX }}" y="{{ $chartHeight - 8 }}" text-anchor="middle" class="zyvora-chart-axis-label">{{ $sale['day'] }}</text>
                    @endif
                @endforeach
            </svg>
        </div>
    </section>

    <section class="zyvora-admin-panel zyvora-admin-category-panel">
        <div class="zyvora-admin-panel-head">
            <div>
                <h2>Top Categories</h2>
                <p>Best-performing categories by sold items</p>
            </div>
        </div>

        <div class="zyvora-admin-category-chart">
            <div class="zyvora-admin-donut" style="background: conic-gradient({{ $donutSegments ?: '#e7eaed 0% 100%' }});">
                <div><strong>{{ $topCategories->sum('sold_quantity') }}</strong><span>Items Sold</span></div>
            </div>

            <div class="zyvora-admin-category-legend">
                @forelse ($topCategories as $category)
                    <div>
                        <span class="zyvora-admin-legend-dot" style="background: {{ $category->chart_color }};"></span>
                        <strong>{{ $category->category_name }}</strong>
                        <span>{{ $category->percentage }}%</span>
                    </div>
                @empty
                    <p>No category sales yet. New orders will appear here automatically.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
